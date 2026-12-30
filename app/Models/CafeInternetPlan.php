<?php

namespace App\Models;

use App\Models\Cafe;

use Illuminate\Database\Eloquent\Model;
class CafeInternetPlan extends Model
{
    protected $fillable = [
       'cafe_id', 'speed_label', 'price', 'duration'
    ];

    public function cafe()
    {
        return $this->belongsTo(Cafe::class);
    }
}