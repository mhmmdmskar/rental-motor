<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerBookingController extends Controller
{
    public function index()
    {
        // ambil booking untuk motor milik owner yg login
        $bookings = Booking::whereHas('motor', function($q) {
            $q->where('owner_id', Auth::id());
        })->with('motor','renter')->get();

        return view('owner.bookings.index', compact('bookings'));
    }

    public function approve(Booking $booking)
    {
        // pastikan motor ini milik owner yang login
        if ($booking->motor->owner_id !== Auth::id()) {
            abort(403);
        }

        $booking->update(['status' => 'confirmed']);
        $booking->motor->update(['status' => 'disewa']); // motor dipakai

        return back()->with('success', 'Booking berhasil disetujui.');
    }

    public function reject(Booking $booking)
    {
        if ($booking->motor->owner_id !== Auth::id()) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking ditolak.');
    }
}
