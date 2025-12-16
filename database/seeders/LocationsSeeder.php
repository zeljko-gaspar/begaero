<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationsSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('seeders/data/locations.json'));
        $data = json_decode($json, true);

        foreach ($data['locations'] as $loc) {
            DB::table('locations')->insert([
                'id' => $loc['id'],
                'naziv' => $loc['naziv'],
                'tip' => $loc['tip'],
                'zauzeta' => $loc['zauzeta'] ?? false,
                'regal' => $loc['regal'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
