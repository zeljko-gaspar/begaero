<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            PhonesSeeder::class,
            EmailsSeeder::class,
            ShcCodesSeeder::class,
        ]);

        $this->call(ParameterSeeder::class);

        $this->call(WorkingHoursSeeder::class);

        $this->call(DocumentsSeeder::class);
    }
}
