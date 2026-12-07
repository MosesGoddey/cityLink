<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    protected $fillable = [
        'booking_reference', 'passenger_id', 'driver_id', 'vehicle_id', 'pickup_location',
        'destination', 'pickup_latitude', 'pickup_longitude', 'destination_latitude',
        'destination_longitude', 'city', 'status', 'fare', 'requested_at', 'confirmed_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'fare' => 'decimal:2',
            'requested_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function passenger()
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
