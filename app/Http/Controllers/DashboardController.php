<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function penyewa()
    {
        $user = auth()->user();
        
        // Get basic stats
        $totalBookings = Booking::where('renter_id', $user->id)->count();
        $activeBookings = Booking::where('renter_id', $user->id)
            ->where('status', 'ongoing')
            ->count();
        $completedBookings = Booking::where('renter_id', $user->id)
            ->where('status', 'returned')
            ->count();
        $pendingBookings = Booking::where('renter_id', $user->id)
            ->where('status', 'pending')
            ->count();

        // Get total spent
        $totalSpent = Booking::where('renter_id', $user->id)
            ->whereIn('status', ['ongoing', 'returned'])
            ->sum('price');

        // Get average rating (if you have ratings)
        $averageRating = 4.5; // Placeholder - implement actual rating logic

        // Get monthly spending for the last 6 months
        $monthlySpending = Booking::where('renter_id', $user->id)
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(price) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Generate labels for all months (including ones with no bookings)
        $monthlyLabels = [];
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $monthlyLabels[] = Carbon::parse($month)->format('M Y');
            $monthlyData[] = $monthlySpending[$month] ?? 0;
        }

        return view('dashboard.penyewa', compact(
            'totalBookings',
            'activeBookings',
            'completedBookings',
            'pendingBookings',
            'totalSpent',
            'averageRating',
            'monthlyLabels',
            'monthlySpending'
        ));
    }
}