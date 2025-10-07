<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Waypoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'road_trip_id',
        'name',
        'description',
        'latitude',
        'longitude',
        'order',
    ];

    public function roadTrip(): BelongsTo
    {
        return $this->belongsTo(RoadTrip::class);
    }
}