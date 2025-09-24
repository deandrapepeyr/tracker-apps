<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_number',
        'courier',
        'sender_name',
        'receiver_name',
        'origin_address',
        'destination_address',
        'last_status',
        'last_location',
        'is_history',
        'delivered_at',
        'eta',
        'service_code',
        'shipped_at',
    ];

    protected $casts = [
        'eta' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'is_history' => 'boolean',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(TrackingEvent::class);
    }
}




