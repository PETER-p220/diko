<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryAssignment extends Model
{
    protected $fillable = [
        'order_id',
        'agent_id',
        'assigned_at',
        'status',
        'pickup_time',
        'delivery_time',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'pickup_time' => 'datetime',
            'delivery_time' => 'datetime',
        ];
    }

    /**
     * Get the order that owns the delivery assignment.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the delivery agent that owns the delivery assignment.
     */
    public function agent()
    {
        return $this->belongsTo(DeliveryAgent::class, 'agent_id');
    }
}
