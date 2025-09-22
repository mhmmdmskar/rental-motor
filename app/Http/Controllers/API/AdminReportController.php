<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\RevenueSharing;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function revenue(Request $request)
    {
        $period = $request->get('period', 'daily');
        $startDate = Carbon::parse($request->get('start_date', now()->startOfMonth()));
        $endDate = Carbon::parse($request->get('end_date', now()->endOfMonth()));

        // Get total revenue
        $totalRevenue = RevenueSharing::whereBetween('created_at', [$startDate, $endDate])->sum(DB::raw('owner_share + admin_share'));
        $adminRevenue = RevenueSharing::whereBetween('created_at', [$startDate, $endDate])->sum('admin_share');
        $ownerRevenue = RevenueSharing::whereBetween('created_at', [$startDate, $endDate])->sum('owner_share');

        // Get revenue by time period
        $revenueByPeriod = RevenueSharing::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('
                DATE(' . ($period === 'daily' ? 'created_at' : 
                       ($period === 'weekly' ? 'DATE_SUB(created_at, INTERVAL WEEKDAY(created_at) DAY)' : 
                       'DATE_FORMAT(created_at, "%Y-%m-01")')) . ') as period,
                SUM(owner_share + admin_share) as total_revenue,
                SUM(admin_share) as admin_revenue,
                COUNT(DISTINCT booking_id) as total_bookings
            ')
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        // Get top performing motors
        $topMotors = DB::table('revenue_sharing')
            ->join('bookings', 'revenue_sharing.booking_id', '=', 'bookings.id')
            ->join('motors', 'bookings.motor_id', '=', 'motors.id')
            ->whereBetween('revenue_sharing.created_at', [$startDate, $endDate])
            ->select(
                'motors.id',
                'motors.brand',
                'motors.plate_number',
                DB::raw('COUNT(bookings.id) as total_bookings'),
                DB::raw('SUM(revenue_sharing.owner_share + revenue_sharing.admin_share) as total_revenue')
            )
            ->groupBy('motors.id', 'motors.brand', 'motors.plate_number')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get();

        return response()->json([
            'summary' => [
                'total_revenue' => $totalRevenue,
                'admin_revenue' => $adminRevenue,
                'owner_revenue' => $ownerRevenue,
                'total_bookings' => $revenueByPeriod->sum('total_bookings')
            ],
            'revenue_by_period' => $revenueByPeriod,
            'top_motors' => $topMotors
        ]);
    }
}