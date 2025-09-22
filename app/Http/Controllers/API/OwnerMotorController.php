<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OwnerMotorController extends Controller
{
    public function index(Request $request)
    {
        $motors = Motor::with(['rentalRates'])
            ->where('owner_id', $request->user()->id)
            ->get();

        return response()->json([
            'motors' => $motors
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'brand' => ['required', 'string', 'max:255'],
            'type_cc' => ['required', 'in:100cc,125cc,150cc'],
            'plate_number' => ['required', 'string', 'unique:motors'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'photo' => ['required', 'image', 'max:2048'], // 2MB max
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'weekly_rate' => ['nullable', 'numeric', 'min:0'],
            'monthly_rate' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Store photo
        $photoPath = $request->file('photo')->store('motors', 'public');

        // Create motor
        $motor = Motor::create([
            'owner_id' => $request->user()->id,
            'brand' => $request->brand,
            'type_cc' => $request->type_cc,
            'plate_number' => $request->plate_number,
            'base_price' => $request->base_price,
            'photo' => $photoPath,
            'status' => 'available',
        ]);

        // Create rental rates
        $motor->rentalRates()->create([
            'daily_rate' => $request->daily_rate,
            'weekly_rate' => $request->weekly_rate,
            'monthly_rate' => $request->monthly_rate,
        ]);

        return response()->json([
            'message' => 'Motor successfully registered',
            'motor' => $motor->load('rentalRates')
        ], 201);
    }
}