<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\RevenueSharing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerRevenueController extends Controller
{
    public function index(Request $request)
    {
        $revenues = RevenueSharing::whereHas('booking', function ($query) use ($request) {
                $query->whereHas('motor', function ($q) use ($request) {
                    $q->where('owner_id', $request->user()->id);
                });
            })
            ->with(['booking.motor', 'booking.renter'])
            ->get();

        $totalRevenue = $revenues->sum('owner_share');
        $pendingRevenue = $revenues->whereNull('settled_at')->sum('owner_share');
        $settledRevenue = $revenues->whereNotNull('settled_at')->sum('owner_share');

        // Get revenue per motor
        $revenuePerMotor = DB::table('revenue_sharing')
            ->join('bookings', 'revenue_sharing.booking_id', '=', 'bookings.id')
            ->join('motors', 'bookings.motor_id', '=', 'motors.id')
            ->where('motors.owner_id', $request->user()->id)
            ->select('motors.brand', 'motors.plate_number', 
                    DB::raw('SUM(revenue_sharing.owner_share) as total_revenue'),
                    DB::raw('COUNT(bookings.id) as total_bookings'))
            ->groupBy('motors.id', 'motors.brand', 'motors.plate_number')
            ->get();

        return response()->json([
            'total_revenue' => $totalRevenue,
            'pending_revenue' => $pendingRevenue,
            'settled_revenue' => $settledRevenue,
            'revenue_per_motor' => $revenuePerMotor,
            'recent_transactions' => $revenues->take(10)
        ]);
    }
}