<?php

namespace App\Http\Controllers;

use App\Models\DeliveryAssignment;
use Illuminate\Http\Request;

class DeliveryAssignmentController extends Controller
{
    // Get agent's assignments
    public function myAssignments(Request $request)
    {
        $agent = $request->user();
        $assignments = DeliveryAssignment::where('agent_id', $agent->id)
            ->with(['order.user', 'order.provider', 'order.orderItems.menuItem'])
            ->orderBy('assigned_at', 'desc')
            ->get();
        return response()->json($assignments);
    }

    // Confirm assignment
    public function confirm(Request $request, $id)
    {
        $agent = $request->user();
        $assignment = DeliveryAssignment::where('agent_id', $agent->id)->findOrFail($id);

        if ($assignment->status !== 'notified') {
            return response()->json([
                'error' => 'Assignment cannot be confirmed at this stage'
            ], 400);
        }

        $assignment->update(['status' => 'confirmed']);
        $assignment->order->update(['status' => 'in_transit']);

        $assignment->load(['order.user', 'order.provider', 'order.orderItems.menuItem']);

        return response()->json($assignment);
    }

    // Mark as picked up
    public function pickup(Request $request, $id)
    {
        $agent = $request->user();
        $assignment = DeliveryAssignment::where('agent_id', $agent->id)->findOrFail($id);

        if (!in_array($assignment->status, ['confirmed', 'notified'])) {
            return response()->json([
                'error' => 'Cannot mark as picked up at this stage'
            ], 400);
        }

        $assignment->update([
            'status' => 'confirmed',
            'pickup_time' => now(),
        ]);

        $assignment->order->update(['status' => 'in_transit']);

        $assignment->load(['order.user', 'order.provider', 'order.orderItems.menuItem']);

        return response()->json($assignment);
    }

    // Mark as delivered
    public function deliver(Request $request, $id)
    {
        $agent = $request->user();
        $assignment = DeliveryAssignment::where('agent_id', $agent->id)->findOrFail($id);

        if ($assignment->status === 'completed') {
            return response()->json([
                'error' => 'Assignment already completed'
            ], 400);
        }

        $assignment->update([
            'status' => 'completed',
            'delivery_time' => now(),
        ]);

        $assignment->order->update(['status' => 'delivered']);
        $agent->update(['is_available' => true]);

        $assignment->load(['order.user', 'order.provider', 'order.orderItems.menuItem']);

        return response()->json($assignment);
    }
}
