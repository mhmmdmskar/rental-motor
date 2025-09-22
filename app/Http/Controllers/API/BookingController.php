<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Motor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'motor_id' => ['required', 'exists:motors,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_type' => ['required', 'in:daily,weekly,monthly'],
            'duration' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $motor = Motor::with('rentalRates')->findOrFail($request->motor_id);

        if ($motor->status !== 'available') {
            return response()->json([
                'message' => 'Motor is not available for booking'
            ], 400);
        }

        // Calculate end date and price based on duration type
        $startDate = Carbon::parse($request->start_date);
        $endDate = match($request->duration_type) {
            'daily' => $startDate->copy()->addDays($request->duration),
            'weekly' => $startDate->copy()->addWeeks($request->duration),
            'monthly' => $startDate->copy()->addMonths($request->duration),
        };

        $rateField = $request->duration_type . '_rate';
        $price = $motor->rentalRates->$rateField * $request->duration;

        $booking = Booking::create([
            'renter_id' => $request->user()->id,
            'motor_id' => $motor->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'duration_type' => $request->duration_type,
            'price' => $price,
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => $booking->load('motor', 'motor.owner')
        ], 201);
    }

    public function history(Request $request)
    {
        $bookings = Booking::with(['motor', 'motor.owner', 'payment'])
            ->where('renter_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_bookings' => $bookings->count(),
            'active_bookings' => $bookings->where('status', 'ongoing')->count(),
            'completed_bookings' => $bookings->where('status', 'returned')->count(),
            'total_spent' => $bookings->whereIn('status', ['ongoing', 'returned'])->sum('price')
        ];

        return response()->json([
            'bookings' => $bookings,
            'stats' => $stats
        ]);
    }
}