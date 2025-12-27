<?php

namespace App\Http\Controllers;

use App\Models\DeliveryAgent;
use Illuminate\Http\Request;

class DeliveryAgentController extends Controller
{
    // Get agent profile
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    // Update agent profile
    public function update(Request $request)
    {
        $agent = $request->user();

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:delivery_agents,email,' . $agent->id,
            'vehicle_type' => 'nullable|string|max:100',
            'license_number' => 'nullable|string|max:100',
            'location_lat' => 'nullable|numeric',
            'location_long' => 'nullable|numeric',
        ]);

        $agent->update($request->only([
            'name', 'email', 'vehicle_type', 'license_number', 'location_lat', 'location_long'
        ]));

        return response()->json($agent);
    }

    // Update availability
    public function updateAvailability(Request $request)
    {
        $agent = $request->user();

        $request->validate([
            'is_available' => 'required|boolean',
        ]);

        $agent->update(['is_available' => $request->is_available]);

        return response()->json($agent);
    }
}
