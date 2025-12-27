<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class DeliveryAgent extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'vehicle_type',
        'license_number',
        'location_lat',
        'location_long',
        'is_available',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_available' => 'boolean',
            'location_lat' => 'decimal:6',
            'location_long' => 'decimal:6',
        ];
    }

    /**
     * Get the delivery assignments for the agent.
     */
    public function deliveryAssignments()
    {
        return $this->hasMany(DeliveryAssignment::class, 'agent_id');
    }
}
