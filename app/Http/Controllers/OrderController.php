<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\DeliveryAssignment;
use App\Models\DeliveryAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Get user's orders
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = Order::where('user_id', $user->id)
            ->with(['provider', 'orderItems.menuItem', 'deliveryAssignment.agent'])
            ->orderBy('order_time', 'desc')
            ->get();
        return response()->json($orders);
    }

    // Get single order
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $order = Order::where('user_id', $user->id)
            ->with(['provider', 'orderItems.menuItem', 'deliveryAssignment.agent'])
            ->findOrFail($id);
        return response()->json($order);
    }

    // Create order
    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'delivery_address' => 'nullable|string|max:500',
            'delivery_lat' => 'nullable|numeric',
            'delivery_long' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $menuItem = \App\Models\MenuItem::findOrFail($item['menu_item_id']);
                
                if ($menuItem->provider_id != $request->provider_id) {
                    throw new \Exception('Menu item does not belong to the selected provider');
                }

                if (!$menuItem->is_available) {
                    throw new \Exception('Menu item is not available');
                }

                $itemPrice = $menuItem->price * $item['quantity'];
                $totalPrice += $itemPrice;

                $orderItems[] = [
                    'menu_item_id' => $item['menu_item_id'],
                    'quantity' => $item['quantity'],
                    'price_at_order' => $menuItem->price,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'provider_id' => $request->provider_id,
                'total_price' => $totalPrice,
                'status' => 'placed',
                'delivery_address' => $request->delivery_address,
                'delivery_lat' => $request->delivery_lat,
                'delivery_long' => $request->delivery_long,
                'notes' => $request->notes,
            ]);

            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item['menu_item_id'],
                    'quantity' => $item['quantity'],
                    'price_at_order' => $item['price_at_order'],
                ]);
            }

            DB::commit();

            $order->load(['provider', 'orderItems.menuItem']);

            return response()->json($order, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    // Cancel order
    public function cancel(Request $request, $id)
    {
        $user = $request->user();
        $order = Order::where('user_id', $user->id)->findOrFail($id);

        if (!in_array($order->status, ['placed', 'accepted'])) {
            return response()->json([
                'error' => 'Order cannot be cancelled at this stage'
            ], 400);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json($order);
    }

    // Get provider's orders
    public function providerOrders(Request $request)
    {
        $provider = $request->user();
        $orders = Order::where('provider_id', $provider->id)
            ->with(['user', 'orderItems.menuItem', 'deliveryAssignment.agent'])
            ->orderBy('order_time', 'desc')
            ->get();
        return response()->json($orders);
    }

    // Accept order (provider)
    public function accept(Request $request, $id)
    {
        $provider = $request->user();
        $order = Order::where('provider_id', $provider->id)->findOrFail($id);

        if ($order->status !== 'placed') {
            return response()->json([
                'error' => 'Order cannot be accepted at this stage'
            ], 400);
        }

        $order->update(['status' => 'accepted']);

        // Auto-assign to available agent
        $availableAgent = DeliveryAgent::where('is_available', true)->first();
        
        if ($availableAgent) {
            DeliveryAssignment::create([
                'order_id' => $order->id,
                'agent_id' => $availableAgent->id,
                'status' => 'notified',
            ]);
            $order->update(['status' => 'assigned']);
        }

        $order->load(['user', 'orderItems.menuItem', 'deliveryAssignment.agent']);

        return response()->json($order);
    }

    // Decline order (provider)
    public function decline(Request $request, $id)
    {
        $provider = $request->user();
        $order = Order::where('provider_id', $provider->id)->findOrFail($id);

        if ($order->status !== 'placed') {
            return response()->json([
                'error' => 'Order cannot be declined at this stage'
            ], 400);
        }

        $order->update(['status' => 'declined']);

        return response()->json($order);
    }
}
