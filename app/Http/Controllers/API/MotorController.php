<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;

class MotorController extends Controller
{
    public function index(Request $request)
    {
        $query = Motor::with(['rentalRates', 'owner'])
            ->where('status', 'available');

        // Filter by type_cc
        if ($request->has('type_cc')) {
            $query->where('type_cc', $request->type_cc);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('base_price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('base_price', '<=', $request->max_price);
        }

        // Search by brand
        if ($request->has('search')) {
            $query->where('brand', 'like', '%' . $request->search . '%');
        }

        $motors = $query->paginate(10);

        return response()->json($motors);
    }
}