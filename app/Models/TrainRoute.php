<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainRoute extends Model
{
    use HasFactory;

    protected $table = 'train_routes';

    protected $fillable = [
        'train_id',
        'station_id',
        'order',
    ];

    // 🟢 relationship 
    public function station()
    {
        return $this->belongsTo(Station::class, 'station_id');
    }

    // Train  relationship 
    public function train()
    {
        return $this->belongsTo(Train::class, 'train_id');
    }
}