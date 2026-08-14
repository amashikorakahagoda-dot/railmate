<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Train extends Model
{
    use HasFactory;

  protected $fillable = [
    'train_number', 
    'train_name', 
    'name', // 👈 මේක එකතු කරන්න!
     'number', //
    'train_type', 
    'capacity', 
    'is_active'
];

    // Relationships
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

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('train_type', $type);
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return "{$this->train_number} - {$this->train_name}";
    }
    public function routeStations()
{
    return $this->hasMany(TrainRoute::class)->orderBy('order');
}
}