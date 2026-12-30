<?php

namespace App\Models;

use App\Models\User;
use App\Models\Location;
use App\Models\CafeInternetPlan;
use Illuminate\Database\Eloquent\Model;

class Cafe extends Model
{
    protected $fillable = [
        'user_id',
        'location_id',
        'name',
        'image',
        'street',
        'landmark',
        'power_source',
        'power_hours',
        'has_private_rooms',
        'whatsapp',
        'status',
        'rejection_reason',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function internetPlans()
    {
        return $this->hasMany(CafeInternetPlan::class);
    }
}