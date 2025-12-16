<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShcCodesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $json = file_get_contents(database_path('seeders/data/shc.json'));
        $data = json_decode($json, true);

        foreach ($data as $label => $value) {
            \App\Models\ShcCode::create([
                'label' => $label,
                'value' => $value
            ]);
        }
    }
}
