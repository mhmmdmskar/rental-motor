<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    public function index(Request $request)
    {
        $query = Motor::where('owner_id', auth()->id());

        // Apply search
        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('merk', 'like', "%{$search}%")
                  ->orWhere('no_plat', 'like', "%{$search}%");
            });
        }

        // Apply filters
        if ($tipeCC = $request->get('tipe_cc')) {
            $query->where('tipe_cc', $tipeCC);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $motors = $query->latest()->paginate(9);

        return view('owner.motors.index', compact('motors'));
    }

    public function create()
    {
        return view('owner.motors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'merk' => ['required', 'string', 'max:255'],
            'tipe_cc' => ['required', 'in:100,125,150'],
            'no_plat' => ['required', 'string', 'max:20', 'unique:motors'],
            'photo' => ['required', 'image', 'max:2048'], // max 2MB
            'dokumen_kepemilikan' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'tarif_harian' => ['required', 'numeric', 'min:0'],
            'tarif_mingguan' => ['required', 'numeric', 'min:0'],
            'tarif_bulanan' => ['required', 'numeric', 'min:0'],
        ]);

        // Handle file uploads
        $photoPath = $request->file('photo')->store('motors/photos', 'public');
        $dokumenPath = $request->file('dokumen_kepemilikan')->store('motors/documents', 'public');

        $motor = Motor::create([
            'owner_id' => auth()->id(),
            'merk' => $validated['merk'],
            'tipe_cc' => $validated['tipe_cc'],
            'no_plat' => $validated['no_plat'],
            'photo' => $photoPath,
            'dokumen_kepemilikan' => $dokumenPath,
            'status' => 'tersedia',
        ]);

        // Create rental rates
        $motor->rentalRates()->create([
            'tarif_harian' => $validated['tarif_harian'],
            'tarif_mingguan' => $validated['tarif_mingguan'],
            'tarif_bulanan' => $validated['tarif_bulanan'],
        ]);

        return redirect()
            ->route('owner.motors.index')
            ->with('success', 'Motor berhasil ditambahkan.');
    }

    public function edit(Motor $motor)
    {
        $this->authorize('update', $motor);
        return view('owner.motors.edit', compact('motor'));
    }

    public function update(Request $request, Motor $motor)
    {
        $this->authorize('update', $motor);

        $validated = $request->validate([
            'merk' => ['required', 'string', 'max:255'],
            'tipe_cc' => ['required', 'in:100,125,150'],
            'no_plat' => ['required', 'string', 'max:20', 'unique:motors,no_plat,' . $motor->id],
            'photo' => ['nullable', 'image', 'max:2048'],
            'dokumen_kepemilikan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'status' => ['required', 'in:tersedia,disewa,perawatan'],
            'tarif_harian' => ['required', 'numeric', 'min:0'],
            'tarif_mingguan' => ['required', 'numeric', 'min:0'],
            'tarif_bulanan' => ['required', 'numeric', 'min:0'],
        ]);

        // Handle file uploads
        if ($request->hasFile('photo')) {
            Storage::disk('public')->delete($motor->photo);
            $validated['photo'] = $request->file('photo')->store('motors/photos', 'public');
        }

        if ($request->hasFile('dokumen_kepemilikan')) {
            Storage::disk('public')->delete($motor->dokumen_kepemilikan);
            $validated['dokumen_kepemilikan'] = $request->file('dokumen_kepemilikan')
                ->store('motors/documents', 'public');
        }

        $motor->update($validated);

        // Update rental rates
        $motor->rentalRates()->update([
            'tarif_harian' => $validated['tarif_harian'],
            'tarif_mingguan' => $validated['tarif_mingguan'],
            'tarif_bulanan' => $validated['tarif_bulanan'],
        ]);

        return redirect()
            ->route('owner.motors.index')
            ->with('success', 'Data motor berhasil diperbarui.');
    }

    public function destroy(Motor $motor)
    {
        $this->authorize('delete', $motor);

        // Check if motor is currently rented
        if ($motor->status === 'disewa') {
            return back()->with('error', 'Tidak dapat menghapus motor yang sedang disewa.');
        }

        // Delete associated files
        Storage::disk('public')->delete($motor->photo);
        Storage::disk('public')->delete($motor->dokumen_kepemilikan);

        // Delete motor and related data
        $motor->delete();

        return redirect()
            ->route('owner.motors.index')
            ->with('success', 'Motor berhasil dihapus.');
    }
}