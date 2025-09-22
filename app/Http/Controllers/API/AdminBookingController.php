<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function confirm(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Booking cannot be confirmed'
            ], 400);
        }

        // Update booking status
        $booking->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
            'confirmed_by' => $request->user()->id
        ]);

        // Update motor status
        $booking->motor->update([
            'status' => 'disewa'
        ]);

        // Create revenue sharing record
        $ownerShare = $booking->price * 0.80; // 80% for owner
        $adminShare = $booking->price * 0.20; // 20% for admin

        $booking->revenueSharing()->create([
            'owner_share' => $ownerShare,
            'admin_share' => $adminShare
        ]);

        return response()->json([
            'message' => 'Booking confirmed successfully',
            'booking' => $booking->fresh(['motor', 'revenueSharing'])
        ]);
    }
}