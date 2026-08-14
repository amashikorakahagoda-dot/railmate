<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'train_id',
         'name',
        'start_station_id',  // 👈 අලුතින් එකතු කළා
        'end_station_id',    // 👈 අලුතින් එකතු කළා
        'distance_km',
        'estimated_duration_minutes',
        'is_active'
    ];

    // Relationships
    public function train()
    {
        return $this->belongsTo(Train::class);
    }

    public function startStation()
    {
        return $this->belongsTo(Station::class, 'start_station_id');
    }

    public function endStation()
    {
        return $this->belongsTo(Station::class, 'end_station_id');
    }

    public function routes()
    {
        return $this->hasMany(Route::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function journeys()
    {
        return $this->hasMany(Journey::class);
    }
}