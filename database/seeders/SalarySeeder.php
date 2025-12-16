<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Salary;

class SalarySeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('seeders/data/salary.json'));
        $data = json_decode($json, true);

        foreach ($data as $year => $months) {
            foreach ($months as $month => $monthData) {
                foreach ($monthData['payments'] as $id => $payment) {
                    Salary::create([
                        'id' => $id,
                        'year' => intval($year),
                        'month' => intval($month),
                        'amount' => floatval($payment['amount']),
                        'date' => $payment['date'],
                        'note' => $payment['note'] ?? null,
                    ]);
                }
            }
        }
    }
}