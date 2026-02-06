<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Flight;
use Carbon\Carbon;

class FlightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get airport IDs
        $jfkId = \App\Models\Airport::where('code', 'JFK')->first()->id;
        $laxId = \App\Models\Airport::where('code', 'LAX')->first()->id;
        $lhrId = \App\Models\Airport::where('code', 'LHR')->first()->id;
        $hndId = \App\Models\Airport::where('code', 'HND')->first()->id;
        $dxbId = \App\Models\Airport::where('code', 'DXB')->first()->id;
        $sinId = \App\Models\Airport::where('code', 'SIN')->first()->id;

        $flights = [
            [
                'flight_number' => 'AA101',
                'departure_airport_id' => $jfkId,
                'arrival_airport_id' => $laxId,
                'departure_time' => Carbon::now()->addDays(2)->setTime(8, 0),
                'arrival_time' => Carbon::now()->addDays(2)->setTime(11, 0),
                'duration_minutes' => 360,
                'airline' => 'American Airlines',
                'available_seats' => 150,
                'price' => 450.00,
                'status' => 'scheduled',
            ],
            [
                'flight_number' => 'BA202',
                'departure_airport_id' => $lhrId,
                'arrival_airport_id' => $jfkId,
                'departure_time' => Carbon::now()->addDays(3)->setTime(14, 30),
                'arrival_time' => Carbon::now()->addDays(3)->setTime(17, 30),
                'duration_minutes' => 360,
                'airline' => 'British Airways',
                'available_seats' => 200,
                'price' => 650.00,
                'status' => 'scheduled',
            ],
            [
                'flight_number' => 'NH303',
                'departure_airport_id' => $hndId,
                'arrival_airport_id' => $laxId,
                'departure_time' => Carbon::now()->addDays(4)->setTime(19, 0),
                'arrival_time' => Carbon::now()->addDays(4)->setTime(23, 30),
                'duration_minutes' => 570,
                'airline' => 'ANA',
                'available_seats' => 180,
                'price' => 850.00,
                'status' => 'scheduled',
            ],
            [
                'flight_number' => 'EK404',
                'departure_airport_id' => $dxbId,
                'arrival_airport_id' => $lhrId,
                'departure_time' => Carbon::now()->addDays(5)->setTime(10, 0),
                'arrival_time' => Carbon::now()->addDays(5)->setTime(13, 45),
                'duration_minutes' => 225,
                'airline' => 'Emirates',
                'available_seats' => 250,
                'price' => 550.00,
                'status' => 'scheduled',
            ],
            [
                'flight_number' => 'SQ505',
                'departure_airport_id' => $sinId,
                'arrival_airport_id' => $hndId,
                'departure_time' => Carbon::now()->addDays(6)->setTime(22, 0),
                'arrival_time' => Carbon::now()->addDays(7)->setTime(7, 0),
                'duration_minutes' => 540,
                'airline' => 'Singapore Airlines',
                'available_seats' => 175,
                'price' => 720.00,
                'status' => 'scheduled',
            ],
        ];

        foreach ($flights as $flightData) {
            Flight::create($flightData);
        }
    }
}
