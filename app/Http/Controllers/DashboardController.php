<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Schedule;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_reservations'   => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'paid_reservations'    => Reservation::where('status', 'paid')->count(),
            'confirmed_reservations' => Reservation::where('status', 'confirmed')->count(),
            'total_revenue'        => Payment::where('status', 'success')->sum('amount'),
            'revenue_this_month'   => Payment::where('status', 'success')
                                        ->whereMonth('paid_at', now()->month)
                                        ->sum('amount'),
            'total_users'          => User::where('role', 'user')->count(),
            'total_packages'       => Package::where('is_active', true)->count(),
        ];

        // Reservasi terbaru
        $recentReservations = Reservation::with(['user', 'package', 'schedule'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Jadwal mendatang
        $upcomingSchedules = Schedule::with('package')
            ->where('visit_date', '>=', today())
            ->where('status', 'open')
            ->orderBy('visit_date')
            ->limit(5)
            ->get();

        // Grafik pendapatan 6 bulan terakhir
        $revenueChart = Payment::where('status', 'success')
            ->where('paid_at', '>=', now()->subMonths(6))
            ->selectRaw('MONTH(paid_at) as month, YEAR(paid_at) as year, SUM(amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentReservations', 'upcomingSchedules', 'revenueChart'));
    }
}