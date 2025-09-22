<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;

class AdminMotorController extends Controller
{
    public function verify(Request $request, $id)
    {
        $motor = Motor::findOrFail($id);
        
        // Add any specific verification logic here
        // For example, checking documents, etc.
        
        $motor->update([
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verified_by' => $request->user()->id
        ]);

        return response()->json([
            'message' => 'Motor successfully verified',
            'motor' => $motor->fresh()
        ]);
    }
}