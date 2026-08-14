<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'route_id',
        'train_id',
        'day_of_week',
        'departure_time',
        'arrival_time',
        'is_active'
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
    ];

    // Relationships
    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function train()
    {
        return $this->belongsTo(Train::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByDay($query, $day)
    {
        return $query->where('day_of_week', $day);
    }

    // Accessors
    public function getFormattedDepartureAttribute()
    {
        return $this->departure_time ? $this->departure_time->format('H:i') : 'N/A';
    }

    public function getFormattedArrivalAttribute()
    {
        return $this->arrival_time ? $this->arrival_time->format('H:i') : 'N/A';
    }
}