<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{

    public function index()
{
    $payments = \App\Models\Payment::with('booking.motor')->get();
    return view('payments.index', compact('payments'));
}

    public function create(Booking $booking)
    {
        if ($booking->renter_id !== Auth::id() || $booking->status !== 'confirmed') {
            abort(403);
        }

        return view('payments.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        if ($booking->renter_id !== Auth::id() || $booking->status !== 'confirmed') {
            abort(403);
        }

        $request->validate([
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('proof')->store('payments', 'public');

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->price,
            'status' => 'pending',
            'proof' => $path,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Bukti pembayaran berhasil diupload, menunggu konfirmasi admin.');
    }
}