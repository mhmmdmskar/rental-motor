<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\RentalRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MotorController extends Controller
{
    use AuthorizesRequests; // ✅ tambahin ini biar authorize() aktif

    public function index()
    {
        $motors = Motor::where('owner_id', Auth::id())->with('rentalRates')->get();
        return view('motors.index', compact('motors'));
    }

    public function create()
    {
        return view('motors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
    'brand' => 'required|string|max:255',
    'type_cc' => 'required|in:100cc,125cc,150cc',
    'plate_number' => 'required|string|unique:motors',
    'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    'base_price' => 'nullable|numeric',
]);

if ($request->hasFile('photo')) {
    $validated['photo'] = $request->file('photo')->store('motors', 'public');
}

Motor::create([
    'owner_id' => Auth::id(),
    'brand' => $validated['brand'],
    'type_cc' => $validated['type_cc'],
    'plate_number' => $validated['plate_number'],
    'photo' => $validated['photo'] ?? null,
    'base_price' => $validated['base_price'] ?? null,
]);

        return redirect()->route('motors.index')->with('success', 'Motor berhasil ditambahkan');
    }

    public function edit(Motor $motor)
    {
        $this->authorize('update', $motor);
        return view('motors.edit', compact('motor'));
    }

    public function update(Request $request, Motor $motor)
    {
        $this->authorize('update', $motor);

        $validated = $request->validate([
    'brand' => 'required|string|max:255',
    'type_cc' => 'required|in:100cc,125cc,150cc',
    'plate_number' => 'required|string|unique:motors,plate_number,'.$motor->id,
    'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    'base_price' => 'nullable|numeric',
]);

if ($request->hasFile('photo')) {
    $validated['photo'] = $request->file('photo')->store('motors', 'public');
}

$motor->update([
    'brand' => $validated['brand'],
    'type_cc' => $validated['type_cc'],
    'plate_number' => $validated['plate_number'],
    'photo' => $validated['photo'] ?? $motor->photo,
    'base_price' => $validated['base_price'] ?? $motor->base_price,
]);

        return redirect()->route('motors.index')->with('success', 'Motor berhasil diperbarui');
    }

    public function destroy(Motor $motor)
    {
        $this->authorize('delete', $motor);
        $motor->delete();
        return redirect()->route('motors.index')->with('success', 'Motor berhasil dihapus');
    }
}