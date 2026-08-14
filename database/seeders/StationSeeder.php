<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Station;

class StationSeeder extends Seeder
{
    public function run(): void
    {
        $stations = [
            // Colombo - Kandy Line
            ['station_code' => 'CMB', 'station_name' => 'Colombo Fort', 'latitude' => 6.9344, 'longitude' => 79.8506, 'district' => 'Colombo'],
            ['station_code' => 'MRD', 'station_name' => 'Maradana', 'latitude' => 6.9253, 'longitude' => 79.8588, 'district' => 'Colombo'],
            ['station_code' => 'PLH', 'station_name' => 'Polgahawela', 'latitude' => 7.3186, 'longitude' => 80.0214, 'district' => 'Kurunegala'],
            ['station_code' => 'RMB', 'station_name' => 'Rambukkana', 'latitude' => 7.3167, 'longitude' => 80.3833, 'district' => 'Kegalle'],
            ['station_code' => 'PDN', 'station_name' => 'Peradeniya', 'latitude' => 7.2686, 'longitude' => 80.5875, 'district' => 'Kandy'],
            ['station_code' => 'KDY', 'station_name' => 'Kandy', 'latitude' => 7.2906, 'longitude' => 80.6333, 'district' => 'Kandy'],
            
            // Kandy - Badulla Line
            ['station_code' => 'NVR', 'station_name' => 'Nawalapitiya', 'latitude' => 7.0467, 'longitude' => 80.5256, 'district' => 'Kandy'],
            ['station_code' => 'HPD', 'station_name' => 'Hatton', 'latitude' => 6.8958, 'longitude' => 80.5903, 'district' => 'Nuwara Eliya'],
            ['station_code' => 'NTE', 'station_name' => 'Nanu Oya', 'latitude' => 6.8803, 'longitude' => 80.7389, 'district' => 'Nuwara Eliya'],
            ['station_code' => 'BND', 'station_name' => 'Bandarawela', 'latitude' => 6.8333, 'longitude' => 80.9833, 'district' => 'Badulla'],
            ['station_code' => 'BAD', 'station_name' => 'Badulla', 'latitude' => 6.9833, 'longitude' => 81.0500, 'district' => 'Badulla'],
            
            // Coastal Line
            ['station_code' => 'PTS', 'station_name' => 'Pettah', 'latitude' => 6.9364, 'longitude' => 79.8500, 'district' => 'Colombo'],
            ['station_code' => 'MLB', 'station_name' => 'Mount Lavinia', 'latitude' => 6.8325, 'longitude' => 79.8644, 'district' => 'Colombo'],
            ['station_code' => 'GLK', 'station_name' => 'Galle', 'latitude' => 6.0535, 'longitude' => 80.2210, 'district' => 'Galle'],
            ['station_code' => 'MTR', 'station_name' => 'Matara', 'latitude' => 5.9486, 'longitude' => 80.5353, 'district' => 'Matara'],
        ];

        foreach ($stations as $station) {
            Station::create($station);
        }
    }
}