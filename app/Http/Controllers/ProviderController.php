<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    // Get all providers (for users)
    public function index()
    {
        $providers = Provider::where('is_active', true)->get();
        return response()->json($providers);
    }

    // Get single provider
    public function show($id)
    {
        $provider = Provider::with('menuItems')->findOrFail($id);
        return response()->json($provider);
    }

    // Get provider profile (authenticated provider)
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    // Update provider profile
    public function update(Request $request)
    {
        $provider = $request->user();

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'location_lat' => 'nullable|numeric',
            'location_long' => 'nullable|numeric',
            'is_active' => 'sometimes|boolean',
        ]);

        $provider->update($request->only([
            'name', 'address', 'phone', 'location_lat', 'location_long', 'is_active'
        ]));

        return response()->json($provider);
    }
}
