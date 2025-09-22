<?php

namespace App\Http\Controllers;

use App\Models\RevenueSharing;

class AdminRevenueController extends Controller
{
    public function index()
    {
        $revenues = RevenueSharing::with('booking.motor.owner')->get();

        $totalOwner = $revenues->sum('owner_share');
        $totalAdmin = $revenues->sum('admin_share');
        $totalAll   = $revenues->sum(fn($r) => $r->owner_share + $r->admin_share);

        return view('admin.revenue.index', compact('revenues','totalOwner','totalAdmin','totalAll'));
    }
}