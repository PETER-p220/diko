<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Provider;
use App\Models\DeliveryAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // User Registration
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:50',
            'location_lat' => 'nullable|numeric',
            'location_long' => 'nullable|numeric',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'location_lat' => $request->location_lat,
            'location_long' => $request->location_long,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'type' => 'user'
        ], 201);
    }

    // User Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'type' => 'user'
        ]);
    }

    // Provider Registration
    public function registerProvider(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:providers',
            'password' => 'required|string|min:8',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'location_lat' => 'nullable|numeric',
            'location_long' => 'nullable|numeric',
        ]);

        $provider = Provider::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'address' => $request->address,
            'phone' => $request->phone,
            'location_lat' => $request->location_lat,
            'location_long' => $request->location_long,
        ]);

        $token = $provider->createToken('auth_token')->plainTextToken;

        return response()->json([
            'provider' => $provider,
            'token' => $token,
            'type' => 'provider'
        ], 201);
    }

    // Provider Login
    public function loginProvider(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $provider = Provider::where('email', $request->email)->first();

        if (!$provider || !Hash::check($request->password, $provider->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $provider->createToken('auth_token')->plainTextToken;

        return response()->json([
            'provider' => $provider,
            'token' => $token,
            'type' => 'provider'
        ]);
    }

    // Delivery Agent Registration
    public function registerAgent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50|unique:delivery_agents',
            'email' => 'nullable|string|email|max:255|unique:delivery_agents',
            'password' => 'required|string|min:8',
            'vehicle_type' => 'nullable|string|max:100',
            'license_number' => 'nullable|string|max:100',
            'location_lat' => 'nullable|numeric',
            'location_long' => 'nullable|numeric',
        ]);

        $agent = DeliveryAgent::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'vehicle_type' => $request->vehicle_type,
            'license_number' => $request->license_number,
            'location_lat' => $request->location_lat,
            'location_long' => $request->location_long,
        ]);

        $token = $agent->createToken('auth_token')->plainTextToken;

        return response()->json([
            'agent' => $agent,
            'token' => $token,
            'type' => 'agent'
        ], 201);
    }

    // Delivery Agent Login
    public function loginAgent(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required',
        ]);

        $agent = DeliveryAgent::where('phone', $request->phone)->first();

        if (!$agent || !Hash::check($request->password, $agent->password)) {
            throw ValidationException::withMessages([
                'phone' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $agent->createToken('auth_token')->plainTextToken;

        return response()->json([
            'agent' => $agent,
            'token' => $token,
            'type' => 'agent'
        ]);
    }

    // Get Authenticated User
    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}
