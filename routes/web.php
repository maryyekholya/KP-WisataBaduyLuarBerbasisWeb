<?php

use App\Models\Package;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Schedule;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// ======================================================
// HOME & AUTH
// ======================================================
Route::get('/', function () {
    return view('welcome');
})->name('home');

require __DIR__ . '/auth.php';

// ======================================================
// ROUTES DENGAN AUTENTIKASI
// ======================================================
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        $user = Auth::user();
        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');

    // ==================== USER ROUTES ====================
    Route::prefix('user')->name('user.')->group(function () {

        Route::get('/dashboard', function () {
            $user = Auth::user();

            $packages = Package::latest()->get();
            $schedules = Schedule::with('package')
                ->where('visit_date', '>=', now()->startOfDay())
                ->orderBy('visit_date')
                ->get();

            $myReservations = Reservation::where('user_id', $user->id)
                ->with(['package', 'schedule', 'ticket', 'latestPayment'])
                ->latest()
                ->get();

            $myPayments = Payment::whereHas('reservation', fn($q) => $q->where('user_id', $user->id))
                ->with('reservation.package')
                ->latest()
                ->get();

            $myTickets = Ticket::whereHas('reservation', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->with(['reservation.package', 'reservation.schedule', 'reservation.user'])
                ->latest()
                ->get();

            return view('user.dashboard', compact('user', 'packages', 'myPayments', 'schedules', 'myReservations', 'myTickets'));
        })->name('dashboard');

        Route::put('/profile/update', function (Request $request) {
            $user = Auth::user();
            $request->validate([
                'name'     => 'required|string|max:255',
                'phone'    => 'nullable|string|max:20',
                'password' => 'nullable|min:8|confirmed',
            ]);
            $user->name  = $request->name;
            $user->phone = $request->phone;
            if ($request->filled('password')) {
                $user->password = bcrypt($request->password);
            }
            $user->save();
            return back()->with('success', 'Profil berhasil diperbarui.');
        })->name('profile.update');

        Route::post('/reservations/store', function (Request $request) {
            $user = Auth::user();

            $request->validate([
                'schedule_id'     => 'required|exists:schedules,id',
                'num_persons'     => 'required|integer|min:1',
                'contact_name'    => 'required|string|max:255',
                'contact_phone'   => 'required|string|max:20',
                'contact_email'   => 'required|email|max:255',
                'institution'     => 'nullable|string|max:255',
                'special_request' => 'nullable|string',
            ]);

            $schedule = Schedule::with('package')->findOrFail($request->schedule_id);

            if (!$schedule->isAvailable($request->num_persons)) {
                return back()->with('error', 'Slot tidak tersedia untuk jumlah peserta tersebut.');
            }

            $pricePerPerson = $schedule->package->price_per_person;
            $subtotal       = $pricePerPerson * $request->num_persons;
            $taxAmount      = round($subtotal * 0.11);
            $totalAmount    = $subtotal + $taxAmount;

            DB::transaction(function () use ($request, $schedule, $user, $subtotal, $taxAmount, $totalAmount) {
                $reservation = Reservation::create([
                    'booking_code'    => Reservation::generateBookingCode(),
                    'user_id'         => $user->id,
                    'package_id'      => $schedule->package_id,
                    'schedule_id'     => $schedule->id,
                    'num_persons'     => $request->num_persons,
                    'contact_name'    => $request->contact_name,
                    'contact_phone'   => $request->contact_phone,
                    'contact_email'   => $request->contact_email,
                    'institution'     => $request->institution,
                    'special_request' => $request->special_request,
                    'subtotal'        => $subtotal,
                    'tax_amount'      => $taxAmount,
                    'total_amount'    => $totalAmount,
                    'status'          => 'pending',
                    'expires_at'      => now()->addHours(24),
                ]);

                Payment::create([
                    'reservation_id' => $reservation->id,
                    'payment_code'   => Payment::generatePaymentCode(),
                    'amount'         => $totalAmount,
                    'status'         => 'pending',
                    'expired_at'     => now()->addHours(24),
                ]);

                $schedule->increment('booked_slots', $request->num_persons);
                if ($schedule->getRemainingSlots() <= 0) {
                    $schedule->update(['status' => 'full']);
                }
            });

            return redirect()->route('user.dashboard', ['#pembayaran'])
                ->with('success', 'Reservasi berhasil! Silakan lakukan pembayaran dalam 24 jam.');
        })->name('reservations.store');

        Route::put('/reservations/{id}/cancel', function ($id) {
            $user        = Auth::user();
            $reservation = Reservation::where('user_id', $user->id)->findOrFail($id);

            if (!in_array($reservation->status, ['pending', 'paid'])) {
                return back()->with('error', 'Reservasi tidak dapat dibatalkan.');
            }

            DB::transaction(function () use ($reservation) {
                $reservation->update(['status' => 'cancelled']);
                $reservation->schedule->decrement('booked_slots', $reservation->num_persons);
                $schedule = $reservation->schedule;
                if ($schedule->status === 'full' && $schedule->getRemainingSlots() > 0) {
                    $schedule->update(['status' => 'open']);
                }
                if ($reservation->ticket) {
                    $reservation->ticket->update(['status' => 'cancelled']);
                }
            });

            return back()->with('success', 'Reservasi dibatalkan.');
        })->name('reservations.cancel');

        Route::post('/payments/confirm', function (Request $request) {
            $user = Auth::user();

            $request->validate([
                'payment_id'  => 'required|exists:payments,id',
                'proof_image' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            ]);

            $payment     = Payment::findOrFail($request->payment_id);
            $reservation = $payment->reservation;

            if ($reservation->user_id !== $user->id) {
                abort(403, 'Akses tidak diizinkan.');
            }

            if ($payment->status !== 'pending' || !empty($payment->proof_image)) {
                return back()->with('error', 'Pembayaran sudah diproses sebelumnya.');
            }

            if (!$request->hasFile('proof_image') || !$request->file('proof_image')->isValid()) {
                return back()->with('error', 'File tidak valid atau gagal diupload. Silakan coba lagi.');
            }

            $path = $request->file('proof_image')->store('payment_proofs', 'public');

            if (!$path) {
                return back()->with('error', 'Gagal menyimpan file. Periksa konfigurasi storage.');
            }

            $payment->update([
                'proof_image' => $path,
                'status'      => 'pending',
            ]);

            return back()->with('success', 'Bukti pembayaran berhasil diupload. Silakan tunggu verifikasi admin maksimal 1×24 jam.');
        })->name('payments.confirm');

        Route::get('/tickets/{id}/print', function ($id) {
            $ticket = Ticket::with('reservation.package', 'reservation.schedule', 'reservation.user')
                ->findOrFail($id);

            if ($ticket->reservation->user_id !== auth()->id()) {
                abort(403, 'Tiket bukan milik Anda.');
            }

            return view('user.tickets.print', compact('ticket'));
        })->name('tickets.print');
    }); // end user routes

    // ==================================================
    // ADMIN ROUTES
    // ==================================================
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard', [
                'totalPackages'     => Package::count(),
                'totalSchedules'    => Schedule::count(),
                'upcomingSchedules' => Schedule::with('package')
                    ->orderByRaw("ABS(DATEDIFF(visit_date, CURDATE()))")
                    ->limit(5)
                    ->get(),
            ]);
        })->name('dashboard');

        // ── PAKET WISATA ───────────────────────────────
        Route::get('/packages', function () {
            $packages = Package::latest()->get();
            return view('admin.packages', compact('packages'));
        })->name('packages.index');

        Route::post('/packages', function (Request $request) {
            $request->validate([
                'name'             => 'required|string|max:255',
                'slug'             => 'required|string|unique:packages,slug|max:255',
                'description'      => 'required|string',
                'price_per_person' => 'required|numeric|min:0',
                'min_persons'      => 'required|integer|min:1',
                'max_persons'      => 'required|integer|min:1',
                'duration_hours'   => 'required|integer|min:1',
                'category'         => 'required|in:edukasi,petualangan,keluarga,budaya,premium',
                'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'facilities'       => 'nullable|array',
                'itinerary'        => 'nullable|array',
            ]);

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('packages', 'public');
            }

            Package::create([
                'name'             => $request->name,
                'slug'             => $request->slug,
                'description'      => $request->description,
                'facilities'       => $request->facilities ?? [],
                'itinerary'        => $request->itinerary ?? [],
                'price_per_person' => $request->price_per_person,
                'min_persons'      => $request->min_persons,
                'max_persons'      => $request->max_persons,
                'duration_hours'   => $request->duration_hours,
                'category'         => $request->category,
                'image'            => $imagePath,
                'is_active'        => true,
            ]);

            return back()->with('success', 'Paket wisata berhasil ditambahkan.');
        })->name('packages.store');

        Route::put('/packages/{id}', function (Request $request, $id) {
            $package = Package::findOrFail($id);
            $request->validate([
                'name'             => 'required|string|max:255',
                'slug'             => 'required|string|unique:packages,slug,' . $id,
                'description'      => 'required|string',
                'price_per_person' => 'required|numeric|min:0',
                'min_persons'      => 'required|integer|min:1',
                'max_persons'      => 'required|integer|min:1',
                'duration_hours'   => 'required|integer|min:1',
                'category'         => 'required|in:edukasi,petualangan,keluarga,budaya,premium',
                'is_active'        => 'nullable|in:0,1',
                'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'facilities'       => 'nullable|array',
                'itinerary'        => 'nullable|array',
            ]);

            $data = [
                'name'             => $request->name,
                'slug'             => $request->slug,
                'description'      => $request->description,
                'facilities'       => $request->facilities ?? [],
                'itinerary'        => $request->itinerary ?? [],
                'price_per_person' => $request->price_per_person,
                'min_persons'      => $request->min_persons,
                'max_persons'      => $request->max_persons,
                'duration_hours'   => $request->duration_hours,
                'category'         => $request->category,
                'is_active'        => $request->input('is_active', $package->is_active),
            ];

            if ($request->hasFile('image')) {
                if ($package->image && Storage::disk('public')->exists($package->image)) {
                    Storage::disk('public')->delete($package->image);
                }
                $data['image'] = $request->file('image')->store('packages', 'public');
            }

            $package->update($data);
            return back()->with('success', 'Paket wisata berhasil diperbarui.');
        })->name('packages.update');

        Route::delete('/packages/{id}', function ($id) {
            $package = Package::findOrFail($id);
            if ($package->schedules()->count() > 0) {
                return back()->with('error', 'Paket tidak dapat dihapus karena masih memiliki jadwal terkait.');
            }
            $package->delete();
            return back()->with('success', 'Paket wisata berhasil dihapus.');
        })->name('packages.destroy');

        // ── JADWAL ─────────────────────────────────────
        Route::get('/schedules', function () {
            $schedules = Schedule::with('package')->latest()->get();
            $packages  = Package::where('is_active', true)->get();
            return view('admin.schedules', compact('schedules', 'packages'));
        })->name('schedules.index');

        Route::post('/schedules', function (Request $request) {
            $request->validate([
                'package_id'      => 'required|exists:packages,id',
                'visit_date'      => 'required|date|after_or_equal:today',
                'start_time'      => 'required',
                'end_time'        => 'required|after:start_time',
                'available_slots' => 'required|integer|min:1',
                'notes'           => 'nullable|string',
            ]);

            Schedule::create([
                'package_id'      => $request->package_id,
                'visit_date'      => $request->visit_date,
                'start_time'      => $request->start_time,
                'end_time'        => $request->end_time,
                'available_slots' => $request->available_slots,
                'booked_slots'    => 0,
                'status'          => 'open',
                'notes'           => $request->notes,
            ]);

            return back()->with('success', 'Jadwal wisata berhasil ditambahkan.');
        })->name('schedules.store');

        Route::put('/schedules/{id}', function (Request $request, $id) {
            $schedule = Schedule::findOrFail($id);
            $request->validate([
                'status'       => 'nullable|in:open,full,closed',
                'notes'        => 'nullable|string',
                'booked_slots' => 'nullable|integer|min:0',
            ]);

            $dataUpdate = [];
            if ($request->has('status')) $dataUpdate['status'] = $request->status;
            if ($request->has('notes')) $dataUpdate['notes'] = $request->notes;
            if ($request->has('booked_slots')) {
                $dataUpdate['booked_slots'] = $request->booked_slots;
                $remaining = $schedule->available_slots - $request->booked_slots;
                if (!$request->has('status')) {
                    $dataUpdate['status'] = ($remaining > 0) ? 'open' : 'full';
                }
            }
            $schedule->update($dataUpdate);
            return back()->with('success', 'Jadwal wisata berhasil diperbarui.');
        })->name('schedules.update');

        Route::delete('/schedules/{id}', function ($id) {
            $schedule = Schedule::findOrFail($id);
            if ($schedule->reservations()->whereIn('status', ['pending', 'confirmed'])->count() > 0) {
                return back()->with('error', 'Jadwal tidak dapat dihapus karena masih memiliki reservasi aktif.');
            }
            $schedule->delete();
            return back()->with('success', 'Jadwal wisata berhasil dihapus.');
        })->name('schedules.destroy');

        // ── RESERVASI ──────────────────────────────────
        Route::get('/reservations', function () {
            $reservations = Reservation::with(['user', 'package', 'schedule'])->latest()->get();
            return view('admin.reservations', compact('reservations'));
        })->name('reservations.index');

        Route::put('/reservations/{id}', function (Request $request, $id) {
            $reservation = Reservation::findOrFail($id);
            $request->validate([
                'status'      => 'required|in:pending,confirmed,cancelled',
                'num_persons' => 'required|integer|min:1',
                'admin_notes' => 'nullable|string',
            ]);

            $reservation->update([
                'status'      => $request->status,
                'num_persons' => $request->num_persons,
                'admin_notes' => $request->admin_notes,
            ]);

            $schedule = $reservation->schedule;
            if ($schedule) {
                $totalBooked = Reservation::where('schedule_id', $schedule->id)
                    ->where('status', 'confirmed')
                    ->sum('num_persons');
                $schedule->update(['booked_slots' => $totalBooked]);

                if ($schedule->available_slots - $totalBooked <= 0) {
                    $schedule->update(['status' => 'full']);
                } elseif ($schedule->available_slots - $totalBooked <= 5) {
                    $schedule->update(['status' => 'available']);
                } else {
                    $schedule->update(['status' => 'open']);
                }
            }

            return back()->with('success', 'Reservasi berhasil diperbarui.');
        })->name('reservations.update');

        // ── PEMBAYARAN ─────────────────────────────────
        Route::get('/payments', function () {
            $payments = Payment::with('reservation.user')->latest()->get();
            return view('admin.payments', compact('payments'));
        })->name('payments.index');

        Route::put('/payments/{id}', function (Request $request, $id) {
            $payment = Payment::findOrFail($id);
            $request->validate([
                'status' => 'required|in:pending,success,failed,cancelled,expired',
            ]);

            $oldStatus = $payment->status;
            $dataUpdate = ['status' => $request->status];

            if ($request->status === 'success') {
                $dataUpdate['payment_date'] = now();
            }

            $payment->update($dataUpdate);
            $reservation = $payment->reservation;

            if ($request->status === 'success' && $oldStatus !== 'success') {
                if ($reservation) {
                    if ($reservation->status !== 'confirmed') {
                        $reservation->update(['status' => 'confirmed']);
                        if ($reservation->schedule) {
                            $totalBooked = Reservation::where('schedule_id', $reservation->schedule_id)
                                ->where('status', 'confirmed')
                                ->sum('num_persons');
                            $reservation->schedule->update(['booked_slots' => $totalBooked]);
                        }
                    }
                    if (!$reservation->ticket) {
                        Ticket::create([
                            'reservation_id' => $reservation->id,
                            'ticket_code'    => Ticket::generateTicketCode(),
                            'qr_code_path'   => null,
                            'status'         => 'active',
                            'used_at'        => null,
                        ]);
                    }
                }
            }

            if ($oldStatus === 'success' && $request->status !== 'success') {
                if ($reservation && $reservation->ticket) {
                    $reservation->ticket->update(['status' => 'cancelled']);
                }
            }

            return back()->with('success', 'Status pembayaran berhasil diperbarui.');
        })->name('payments.update');

        // ── TIKET ──────────────────────────────────────
        Route::get('/tickets', function () {
            $tickets = Ticket::with('reservation.user', 'reservation.package')->latest()->get();
            return view('admin.tickets', compact('tickets'));
        })->name('tickets.index');

        Route::delete('/tickets/{id}', function ($id) {
            $ticket = Ticket::findOrFail($id);
            if ($ticket->status === 'used') {
                return back()->with('error', 'Tiket yang sudah digunakan tidak dapat dihapus.');
            }
            $ticket->delete();
            return back()->with('success', 'Tiket berhasil dihapus.');
        })->name('tickets.destroy');

        Route::post('/tickets/validate', function (Request $request) {
            $request->validate([
                'ticket_code' => 'required|string|exists:tickets,ticket_code',
            ]);

            $ticket = Ticket::where('ticket_code', $request->ticket_code)->first();

            if ($ticket->status === 'used') {
                return back()->with('error', 'Tiket sudah digunakan pada ' . ($ticket->used_at ? $ticket->used_at->format('d M Y H:i') : 'waktu tidak diketahui'));
            }

            if ($ticket->status === 'cancelled') {
                return back()->with('error', 'Tiket sudah dibatalkan, tidak dapat digunakan.');
            }

            $ticket->update([
                'status'  => 'used',
                'used_at' => now(),
            ]);

            return back()->with('success', "Tiket {$ticket->ticket_code} berhasil divalidasi.");
        })->name('tickets.validate');
    }); // end admin routes
}); // end auth group