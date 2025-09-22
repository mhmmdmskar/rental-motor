<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get total motors owned by the user
        $totalMotors = Motor::where('owner_id', $user->id)->count();
        
        // Get active bookings
        $activeBookings = Booking::whereHas('motor', function($query) use ($user) {
            $query->where('owner_id', $user->id);
        })
        ->whereIn('status', ['approved', 'active'])
        ->count();
        
        // Calculate monthly revenue
        $monthlyRevenue = Payment::whereHas('booking.motor', function($query) use ($user) {
            $query->where('owner_id', $user->id);
        })
        ->whereMonth('created_at', Carbon::now()->month)
        ->whereYear('created_at', Carbon::now()->year)
        ->where('status', 'paid')
        ->sum('amount');
        
        // Get recent bookings
        $recentBookings = Booking::with(['motor', 'user'])
            ->whereHas('motor', function($query) use ($user) {
                $query->where('owner_id', $user->id);
            })
            ->latest()
            ->take(5)
            ->get();
            
        // Get available motors
        $availableMotors = Motor::where('owner_id', $user->id)
            ->where('status', 'available')
            ->latest()
            ->take(5)
            ->get();
            
        // Add chart data
        $chartData = $this->getChartData('weekly');
            
        return view('owner.dashboard', compact(
            'totalMotors',
            'activeBookings',
            'monthlyRevenue',
            'recentBookings',
            'availableMotors',
            'chartData'
        ));
    }

    public function getChartData(string $period)
{
    $userId = auth()->id();
    $now = Carbon::now();
    $labels = [];
    $data = [];

    switch ($period) {
        case 'weekly':
            $startDate = $now->copy()->startOfWeek();
            for ($i = 0; $i < 7; $i++) {
                $date = $startDate->copy()->addDays($i);
                $labels[] = $date->format('D');
                $data[] = Payment::whereHas('booking.motor', function($query) use ($userId) {
                        $query->where('owner_id', $userId);
                    })
                    ->whereDate('created_at', $date)
                    ->sum('amount'); // ✅ fixed
            }
            break;

        case 'monthly':
            $startDate = $now->copy()->startOfMonth();
            $daysInMonth = $now->daysInMonth;
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $labels[] = $i;
                $data[] = Payment::whereHas('booking.motor', function($query) use ($userId) {
                        $query->where('owner_id', $userId);
                    })
                    ->whereDay('created_at', $i)
                    ->whereMonth('created_at', $now->month)
                    ->sum('amount'); // ✅ fixed
            }
            break;

        case 'yearly':
            for ($i = 1; $i <= 12; $i++) {
                $labels[] = Carbon::create()->month($i)->format('M');
                $data[] = Payment::whereHas('booking.motor', function($query) use ($userId) {
                        $query->where('owner_id', $userId);
                    })
                    ->whereMonth('created_at', $i)
                    ->whereYear('created_at', $now->year)
                    ->sum('amount'); // ✅ fixed
            }
            break;
    }

    return compact('labels', 'data');
}


    public function fetchChartData(Request $request)
    {
        $period = $request->get('period', 'weekly');
        return response()->json($this->getChartData($period));
    }
}