<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'plate_number', 'make', 'model', 'year', 'city', 'status', 'mileage',
        'last_service_date', 'next_service_date', 'assigned_driver_id',
    ];

    protected function casts(): array
    {
        return [
            'last_service_date' => 'date',
            'next_service_date' => 'date',
        ];
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'assigned_driver_id');
    }

    public function maintenanceRecords()
    {
        return $this->hasMany(MaintenanceRecord::class);
    }
}
