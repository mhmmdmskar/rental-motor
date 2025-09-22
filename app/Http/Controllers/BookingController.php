<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('renter_id', Auth::id())->with('motor')->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        // hanya motor yang statusnya available
        $motors = Motor::where('status','available')->with('rentalRates','owner')->get();
        return view('bookings.create', compact('motors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'duration_type' => 'required|in:daily,weekly,monthly',
        ]);

        $motor = Motor::with('rentalRates')->findOrFail($validated['motor_id']);

        // hitung harga
        $days = Carbon::parse($validated['start_date'])->diffInDays(Carbon::parse($validated['end_date'])) + 1;
        $price = match($validated['duration_type']) {
            'daily' => $days * ($motor->rentalRates->daily_rate ?? 0),
            'weekly' => ceil($days/7) * ($motor->rentalRates->weekly_rate ?? 0),
            'monthly' => ceil($days/30) * ($motor->rentalRates->monthly_rate ?? 0),
        };

        Booking::create([
            'renter_id' => Auth::id(),
            'motor_id' => $motor->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'duration_type' => $validated['duration_type'],
            'price' => $price,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success','Booking berhasil dibuat, menunggu konfirmasi pemilik.');
    }
}