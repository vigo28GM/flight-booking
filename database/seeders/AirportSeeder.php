<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Airport;

class AirportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $airports = [
            [
                'name' => 'John F. Kennedy International Airport',
                'code' => 'JFK',
                'city' => 'New York',
                'country' => 'USA',
                'latitude' => 40.6413,
                'longitude' => -73.7781,
            ],
            [
                'name' => 'Los Angeles International Airport',
                'code' => 'LAX',
                'city' => 'Los Angeles',
                'country' => 'USA',
                'latitude' => 33.9416,
                'longitude' => -118.4085,
            ],
            [
                'name' => 'London Heathrow Airport',
                'code' => 'LHR',
                'city' => 'London',
                'country' => 'UK',
                'latitude' => 51.4700,
                'longitude' => -0.4543,
            ],
            [
                'name' => 'Tokyo Haneda Airport',
                'code' => 'HND',
                'city' => 'Tokyo',
                'country' => 'Japan',
                'latitude' => 35.5494,
                'longitude' => 139.7798,
            ],
            [
                'name' => 'Dubai International Airport',
                'code' => 'DXB',
                'city' => 'Dubai',
                'country' => 'UAE',
                'latitude' => 25.2532,
                'longitude' => 55.3657,
            ],
            [
                'name' => 'Singapore Changi Airport',
                'code' => 'SIN',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.3592,
                'longitude' => 103.9893,
            ],
        ];

        foreach ($airports as $airportData) {
            Airport::create($airportData);
        }
    }
}
