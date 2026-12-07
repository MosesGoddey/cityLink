<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = ['passenger_id', 'ride_id', 'subject', 'message', 'status', 'admin_response'];

    public function passenger()
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    public function ride()
    {
        return $this->belongsTo(Ride::class);
    }
}
