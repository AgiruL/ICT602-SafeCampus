<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        Location::create([
            'name' => 'Security Post A',
            'type' => 'security',
            'latitude' => 1.234567,
            'longitude' => 103.123456,
        ]);

        Location::create([
            'name' => 'Clinic Block B',
            'type' => 'clinic',
            'latitude' => 1.235567,
            'longitude' => 103.124456,
        ]);

        Location::create([
            'name' => 'Assembly Point',
            'type' => 'emergency',
            'latitude' => 1.236567,
            'longitude' => 103.125456,
        ]);
    }
}
