<?php
// app/Models/Journey.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journey extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'train_id', 'route_id', 'boarding_station_id',
        'destination_station_id', 'start_time', 'end_time', 'status',
        'total_distance_km', 'gps_data', 'is_favorite'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'gps_data' => 'array',
        'total_distance_km' => 'decimal:2'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function train()
    {
        return $this->belongsTo(Train::class);
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function boardingStation()
    {
        return $this->belongsTo(Station::class, 'boarding_station_id');
    }

    public function destinationStation()
    {
        return $this->belongsTo(Station::class, 'destination_station_id');
    }

    public function journeyLogs()
    {
        return $this->hasMany(JourneyLog::class)->orderBy('logged_at', 'desc');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeUserJourneys($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Accessors
    public function getDurationAttribute()
    {
        if (!$this->end_time) return null;
        return $this->start_time->diff($this->end_time)->format('%h hours %i minutes');
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'active' => 'green',
            'completed' => 'blue',
            'cancelled' => 'red',
            default => 'gray'
        };
    }
}