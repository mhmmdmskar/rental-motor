<?php

namespace App\Http\Controllers;

use App\Models\RevenueSharing;

class AdminReportController extends Controller
{
    public function index()
    {
        $revenues = RevenueSharing::with('booking.motor.owner')->get();

        // hitung total
        $totalOwner = $revenues->sum('owner_share');
        $totalAdmin = $revenues->sum('admin_share');
        $totalAll   = $revenues->sum(function($r) {
            return $r->owner_share + $r->admin_share;
        });

        return view('admin.revenue.index', compact('revenues','totalOwner','totalAdmin','totalAll'));
    }
}