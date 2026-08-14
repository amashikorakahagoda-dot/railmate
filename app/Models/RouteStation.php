<?php
// app/Models/RouteStation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteStation extends Model
{
    use HasFactory;

    protected $table = 'route_stations';

    protected $fillable = [
        'route_id', 'station_id', 'stop_order', 'distance_from_start',
        'arrival_time', 'departure_time', 'stop_duration_minutes'
    ];

    // Relationships
    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    // Accessors
    public function getStopNameAttribute()
    {
        return $this->station->name_en;
    }

    public function getFormattedArrivalAttribute()
    {
        return $this->arrival_time ? date('h:i A', strtotime($this->arrival_time)) : null;
    }

    public function getFormattedDepartureAttribute()
    {
        return $this->departure_time ? date('h:i A', strtotime($this->departure_time)) : null;
    }
}