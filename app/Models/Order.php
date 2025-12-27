<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'provider_id',
        'total_price',
        'status',
        'order_time',
        'delivery_address',
        'delivery_lat',
        'delivery_long',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'order_time' => 'datetime',
            'delivery_lat' => 'decimal:6',
            'delivery_long' => 'decimal:6',
        ];
    }

    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the provider that owns the order.
     */
    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Get the order items for the order.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the delivery assignment for the order.
     */
    public function deliveryAssignment()
    {
        return $this->hasOne(DeliveryAssignment::class);
    }
}
