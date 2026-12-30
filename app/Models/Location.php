<?php

namespace App\Models;

use App\Models\Cafe;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'city', 'neighborhood', 'is_active'
    ];

    public function cafes()
    {
        return $this->hasMany(Cafe::class);
    }
}