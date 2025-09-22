<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\Booking;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $period = $request->get('period', 'weekly');
        
        // Calculate total revenue and trend
        list($totalRevenue, $revenueTrend) = $this->calculateRevenue($user->id, $period);
        
        // Get total bookings in period
        $totalBookings = $this->calculateTotalBookings($user->id, $period);
        
        // Calculate average rental duration
        $averageDuration = $this->calculateAverageDuration($user->id, $period);
        
        // Get motor statistics
        $motorStats = $this->getMotorStatistics($user->id);
        $rentedMotors = $motorStats['rented'];
        $totalMotors = $motorStats['total'];
        
        // Get chart data
        $chartData = $this->getChartData($user->id, $period);
        
        // Get popular motors
        $popularMotors = $this->getPopularMotors($user->id, $period);
        
        return view('owner.reports.index', compact(
            'totalRevenue',
            'revenueTrend',
            'totalBookings',
            'averageDuration',
            'rentedMotors',
            'totalMotors',
            'chartData',
            'popularMotors'
        ));
    }

    private function calculateRevenue($userId, $period)
    {
        $now = Carbon::now();
        
        // Current period revenue
        $currentRevenue = Payment::whereHas('booking.motor', function($query) use ($userId) {
            $query->where('owner_id', $userId);
        })
        ->when($period === 'weekly', function($query) use ($now) {
            return $query->whereBetween('created_at', [
                $now->copy()->startOfWeek(),
                $now->copy()->endOfWeek()
            ]);
        })
        ->when($period === 'monthly', function($query) use ($now) {
            return $query->whereMonth('created_at', $now->month)
                        ->whereYear('created_at', $now->year);
        })
        ->when($period === 'yearly', function($query) use ($now) {
            return $query->whereYear('created_at', $now->year);
        })
        ->where('status', 'paid')
        ->sum('amount');

        // Previous period revenue
        $previousRevenue = Payment::whereHas('booking.motor', function($query) use ($userId) {
            $query->where('owner_id', $userId);
        })
        ->when($period === 'weekly', function($query) use ($now) {
            return $query->whereBetween('created_at', [
                $now->copy()->subWeek()->startOfWeek(),
                $now->copy()->subWeek()->endOfWeek()
            ]);
        })
        ->when($period === 'monthly', function($query) use ($now) {
            return $query->whereMonth('created_at', $now->copy()->subMonth()->month)
                        ->whereYear('created_at', $now->copy()->subMonth()->year);
        })
        ->when($period === 'yearly', function($query) use ($now) {
            return $query->whereYear('created_at', $now->copy()->subYear()->year);
        })
        ->where('status', 'paid')
        ->sum('amount');

        $trend = $previousRevenue > 0 
            ? (($currentRevenue - $previousRevenue) / $previousRevenue) * 100 
            : 0;

        return [$currentRevenue, $trend];
    }

    private function calculateTotalBookings($userId, $period)
    {
        $now = Carbon::now();
        
        return Booking::whereHas('motor', function($query) use ($userId) {
            $query->where('owner_id', $userId);
        })
        ->when($period === 'weekly', function($query) use ($now) {
            return $query->whereBetween('created_at', [
                $now->copy()->startOfWeek(),
                $now->copy()->endOfWeek()
            ]);
        })
        ->when($period === 'monthly', function($query) use ($now) {
            return $query->whereMonth('created_at', $now->month)
                        ->whereYear('created_at', $now->year);
        })
        ->when($period === 'yearly', function($query) use ($now) {
            return $query->whereYear('created_at', $now->year);
        })
        ->count();
    }

    private function calculateAverageDuration($userId, $period)
    {
        $now = Carbon::now();
        
        return Booking::whereHas('motor', function($query) use ($userId) {
            $query->where('owner_id', $userId);
        })
        ->when($period === 'weekly', function($query) use ($now) {
            return $query->whereBetween('created_at', [
                $now->copy()->startOfWeek(),
                $now->copy()->endOfWeek()
            ]);
        })
        ->when($period === 'monthly', function($query) use ($now) {
            return $query->whereMonth('created_at', $now->month)
                        ->whereYear('created_at', $now->year);
        })
        ->when($period === 'yearly', function($query) use ($now) {
            return $query->whereYear('created_at', $now->year);
        })
        ->avg(DB::raw('DATEDIFF(end_date, start_date)')) ?? 0;
    }

    private function getMotorStatistics($userId)
    {
        $total = Motor::where('owner_id', $userId)->count();
        $rented = Motor::where('owner_id', $userId)
            ->where('status', 'rented')
            ->count();
            
        return [
            'total' => $total,
            'rented' => $rented
        ];
    }

    private function getChartData($userId, $period)
    {
        $now = Carbon::now();
        $labels = [];
        $data = [];

        if ($period === 'weekly') {
            $startDate = $now->copy()->startOfWeek();
            for ($i = 0; $i < 7; $i++) {
                $date = $startDate->copy()->addDays($i);
                $labels[] = $date->format('D');
                $data[] = Payment::whereHas('booking.motor', function($query) use ($userId) {
                    $query->where('owner_id', $userId);
                })
                ->whereDate('created_at', $date)
                ->where('status', 'paid')
                ->sum('amount');
            }
        } elseif ($period === 'monthly') {
            $daysInMonth = $now->daysInMonth;
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $labels[] = $i;
                $data[] = Payment::whereHas('booking.motor', function($query) use ($userId) {
                    $query->where('owner_id', $userId);
                })
                ->whereDay('created_at', $i)
                ->whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->where('status', 'paid')
                ->sum('amount');
            }
        } else {
            for ($i = 1; $i <= 12; $i++) {
                $labels[] = Carbon::create()->month($i)->format('M');
                $data[] = Payment::whereHas('booking.motor', function($query) use ($userId) {
                    $query->where('owner_id', $userId);
                })
                ->whereMonth('created_at', $i)
                ->whereYear('created_at', $now->year)
                ->where('status', 'paid')
                ->sum('amount');
            }
        }

        return compact('labels', 'data');
    }

    private function getPopularMotors($userId, $period)
    {
        $now = Carbon::now();
        
        return Motor::where('owner_id', $userId)
            ->withCount(['bookings' => function($query) use ($period, $now) {
                $query->when($period === 'weekly', function($q) use ($now) {
                    return $q->whereBetween('created_at', [
                        $now->copy()->startOfWeek(),
                        $now->copy()->endOfWeek()
                    ]);
                })
                ->when($period === 'monthly', function($q) use ($now) {
                    return $q->whereMonth('created_at', $now->month)
                            ->whereYear('created_at', $now->year);
                })
                ->when($period === 'yearly', function($q) use ($now) {
                    return $q->whereYear('created_at', $now->year);
                });
            }])
            ->withSum(['bookings' => function($query) use ($period, $now) {
                $query->when($period === 'weekly', function($q) use ($now) {
                    return $q->whereBetween('created_at', [
                        $now->copy()->startOfWeek(),
                        $now->copy()->endOfWeek()
                    ]);
                })
                ->when($period === 'monthly', function($q) use ($now) {
                    return $q->whereMonth('created_at', $now->month)
                            ->whereYear('created_at', $now->year);
                })
                ->when($period === 'yearly', function($q) use ($now) {
                    return $q->whereYear('created_at', $now->year);
                });
            }], 'total_price as total_revenue')
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get()
            ->map(function($motor) {
                $motor->availability_rate = $this->calculateAvailabilityRate($motor);
                return $motor;
            });
    }

    private function calculateAvailabilityRate($motor)
    {
        $totalDays = Carbon::now()->diffInDays($motor->created_at);
        if ($totalDays === 0) return 100;
        
        $rentedDays = Booking::where('motor_id', $motor->id)
            ->where('status', 'completed')  // Using 'completed' here as it refers to booking status, not payment
            ->sum(DB::raw('DATEDIFF(end_date, start_date)'));
            
        return max(0, min(100, (($totalDays - $rentedDays) / $totalDays) * 100));
    }
}