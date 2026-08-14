<?php
// app/Models/Station.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
       'station_code', 'name_si', 'name_en', 'name_ta', 'station_name',
        'latitude', 'longitude', 'district', 'province', 'is_active'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Relationships
    public function routeStations()
    {
        return $this->hasMany(RouteStation::class);
    }

    public function journeysAsBoarding()
    {
        return $this->hasMany(Journey::class, 'boarding_station_id');
    }

    public function journeysAsDestination()
    {
        return $this->hasMany(Journey::class, 'destination_station_id');
    }

    public function schedulesAsDeparture()
    {
        return $this->hasMany(Schedule::class, 'departure_station_id');
    }

    public function schedulesAsArrival()
    {
        return $this->hasMany(Schedule::class, 'arrival_station_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNearby($query, $lat, $lng, $radius = 10)
    {
        return $query->whereRaw(
            "6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))) < ?",
            [$lat, $lng, $lat, $radius]
        );
    }

    // Accessors
    public function getNameAttribute()
    {
        return $this->name_en; // Can be changed based on app language
    }

    public function getFullAddressAttribute()
    {
        return "{$this->name_en}, {$this->district}, {$this->province}";
    }
}