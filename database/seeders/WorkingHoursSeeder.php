<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorkingHours;

class WorkingHoursSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ["Januar", 23, 184],
            ["Februar", 20, 160],
            ["Mart", 21, 168],
            ["April", 22, 176],
            ["Maj", 22, 176],
            ["Jun", 21, 168],
            ["Jul", 23, 184],
            ["Avgust", 21, 168],
            ["Septembar", 22, 176],
            ["Oktobar", 23, 184],
            ["Novembar", 20, 160],
            ["Decembar", 23, 184],
        ];

        foreach ($data as $row) {
            WorkingHours::create([
                "mesec" => $row[0],
                "radni_dani" => $row[1],
                "casovi" => $row[2],
            ]);
        }
    }
}
