<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Train;

class TrainSeeder extends Seeder
{
    public function run(): void
    {
        $trains = [
            ['name' => 'Intercity Express', 'number' => 'ICE-101', 'capacity' => 500],
            ['name' => 'Coastal Line', 'number' => 'CL-202', 'capacity' => 450],
            ['name' => 'Hill Country Train', 'number' => 'HC-303', 'capacity' => 400],
            ['name' => 'Night Mail', 'number' => 'NM-404', 'capacity' => 350],
            ['name' => 'Udarata Menike', 'number' => 'UM-505', 'capacity' => 600],
        ];

        foreach ($trains as $train) {
            Train::create($train);
        }
    }
}