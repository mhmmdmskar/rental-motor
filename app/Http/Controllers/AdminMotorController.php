<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\RentalRate;
use Illuminate\Http\Request;

class AdminMotorController extends Controller
{
    public function index()
    {
        $motors = Motor::with('owner','rentalRates')->get();
        return view('admin.motors.index', compact('motors'));
    }

    public function edit(Motor $motor)
    {
        $motor->load('rentalRates');
        return view('admin.motors.edit', compact('motor'));
    }

    public function update(Request $request, Motor $motor)
    {
        $validated = $request->validate([
            'daily_rate' => 'required|numeric|min:0',
            'weekly_rate' => 'nullable|numeric|min:0',
            'monthly_rate' => 'nullable|numeric|min:0',
        ]);

        RentalRate::updateOrCreate(
            ['motor_id' => $motor->id],
            [
                'daily_rate' => $validated['daily_rate'],
                'weekly_rate' => $validated['weekly_rate'] ?? null,
                'monthly_rate' => $validated['monthly_rate'] ?? null,
            ]
        );

        $motor->update(['status' => 'available']); // motor aktif setelah Admin set tarif

        return redirect()->route('admin.motors.index')->with('success', 'Tarif berhasil diset');
    }
}