<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\RevenueSharing;
use Illuminate\Support\Facades\DB;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking.motor.owner')->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function approve(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $payment->update(['status' => 'paid']);
            $payment->booking->update(['status' => 'paid']);

            // hitung revenue sharing (contoh: Owner 90%, Admin 10%)
            $ownerShare = $payment->amount * 0.9;
            $adminShare = $payment->amount * 0.1;

            RevenueSharing::create([
                'booking_id' => $payment->booking_id,
                'owner_share' => $ownerShare,
                'admin_share' => $adminShare,
                'settled_at' => now(),
            ]);
        });

        return back()->with('success', 'Pembayaran disetujui & revenue sharing dicatat.');
    }

    public function reject(Payment $payment)
    {
        $payment->update(['status' => 'rejected']);
        $payment->booking->update(['status' => 'confirmed']);

        return back()->with('success', 'Pembayaran ditolak, penyewa bisa upload ulang.');
    }
}