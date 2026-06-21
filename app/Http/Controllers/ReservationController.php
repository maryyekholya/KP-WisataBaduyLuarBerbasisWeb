<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'package', 'schedule', 'latestPayment'])
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('contact_name', 'like', "%{$search}%")
                  ->orWhere('contact_email', 'like', "%{$search}%");
            });
        }
        if ($request->filled('date')) {
            $query->whereHas('schedule', fn($q) => $q->whereDate('visit_date', $request->date));
        }

        $reservations = $query->paginate(15)->withQueryString();
        $statusCounts = Reservation::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        return view('admin.reservations.index', compact('reservations', 'statusCounts'));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'package', 'schedule', 'payments', 'ticket']);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function confirm(Reservation $reservation)
    {
        if ($reservation->status !== 'paid') {
            return back()->with('error', 'Hanya reservasi dengan status "Lunas" yang dapat dikonfirmasi.');
        }

        DB::transaction(function () use ($reservation) {
            $reservation->update(['status' => 'confirmed']);

            // Buat tiket jika belum ada
            if (!$reservation->ticket) {
                $ticketCode = Ticket::generateTicketCode();
                Ticket::create([
                    'reservation_id' => $reservation->id,
                    'ticket_code'    => $ticketCode,
                    'status'         => 'active',
                ]);
            }
        });

        return back()->with('success', 'Reservasi berhasil dikonfirmasi dan tiket telah diterbitkan.');
    }

    public function checkIn(Reservation $reservation)
    {
        if ($reservation->status !== 'confirmed') {
            return back()->with('error', 'Hanya reservasi yang dikonfirmasi yang dapat melakukan check-in.');
        }

        DB::transaction(function () use ($reservation) {
            $reservation->update([
                'status'        => 'checked_in',
                'checked_in_at' => now(),
            ]);

            if ($reservation->ticket) {
                $reservation->ticket->update([
                    'status'  => 'used',
                    'used_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Check-in berhasil dicatat pada ' . now()->format('d M Y H:i') . '.');
    }

    public function cancel(Request $request, Reservation $reservation)
    {
        if (in_array($reservation->status, ['checked_in', 'completed', 'cancelled'])) {
            return back()->with('error', 'Reservasi tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($reservation) {
            $reservation->update(['status' => 'cancelled']);

            // Kembalikan slot jadwal
            $reservation->schedule->decrement('booked_slots', $reservation->num_persons);

            // Update status jadwal jika perlu
            $schedule = $reservation->schedule;
            if ($schedule->status === 'full' && $schedule->getRemainingSlots() > 0) {
                $schedule->update(['status' => 'open']);
            }

            // Batalkan tiket
            if ($reservation->ticket) {
                $reservation->ticket->update(['status' => 'cancelled']);
            }
        });

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }

    public function scanQr(Request $request)
    {
        return view('admin.reservations.scan');
    }

    public function verifyQr(Request $request)
    {
        $request->validate(['ticket_code' => 'required|string']);

        $ticket = Ticket::with(['reservation.package', 'reservation.schedule', 'reservation.user'])
            ->where('ticket_code', $request->ticket_code)
            ->first();

        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Tiket tidak ditemukan.']);
        }

        if ($ticket->status === 'used') {
            return response()->json(['success' => false, 'message' => 'Tiket sudah digunakan pada ' . $ticket->used_at->format('d M Y H:i')]);
        }

        if ($ticket->status !== 'active') {
            return response()->json(['success' => false, 'message' => 'Tiket tidak valid. Status: ' . $ticket->status]);
        }

        $reservation = $ticket->reservation;
        if ($reservation->status !== 'confirmed') {
            return response()->json(['success' => false, 'message' => 'Reservasi belum dikonfirmasi.']);
        }

        return response()->json([
            'success' => true,
            'ticket'  => [
                'code'         => $ticket->ticket_code,
                'visitor_name' => $reservation->contact_name,
                'package'      => $reservation->package->name,
                'visit_date'   => $reservation->schedule->visit_date->format('d M Y'),
                'num_persons'  => $reservation->num_persons,
                'booking_code' => $reservation->booking_code,
            ],
        ]);
    }
}