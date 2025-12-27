<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Provider;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    // Get menu items for a provider (public)
    public function index($providerId)
    {
        $menuItems = MenuItem::where('provider_id', $providerId)
            ->where('is_available', true)
            ->get();
        return response()->json($menuItems);
    }

    // Get single menu item
    public function show($id)
    {
        $menuItem = MenuItem::with('provider')->findOrFail($id);
        return response()->json($menuItem);
    }

    // Get provider's own menu items
    public function myMenuItems(Request $request)
    {
        $provider = $request->user();
        $menuItems = MenuItem::where('provider_id', $provider->id)->get();
        return response()->json($menuItems);
    }

    // Create menu item (provider only)
    public function store(Request $request)
    {
        $provider = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_available' => 'sometimes|boolean',
        ]);

        $menuItem = MenuItem::create([
            'provider_id' => $provider->id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'is_available' => $request->is_available ?? true,
        ]);

        return response()->json($menuItem, 201);
    }

    // Update menu item (provider only)
    public function update(Request $request, $id)
    {
        $provider = $request->user();

        $menuItem = MenuItem::where('provider_id', $provider->id)
            ->findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'is_available' => 'sometimes|boolean',
        ]);

        $menuItem->update($request->only([
            'name', 'description', 'price', 'is_available'
        ]));

        return response()->json($menuItem);
    }

    // Delete menu item (provider only)
    public function destroy(Request $request, $id)
    {
        $provider = $request->user();

        $menuItem = MenuItem::where('provider_id', $provider->id)
            ->findOrFail($id);

        $menuItem->delete();

        return response()->json(['message' => 'Menu item deleted successfully']);
    }
}
