<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AssignSuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'zeljko.gaspar@gmail.com')->first();

        if (!$user) {
            $this->command->warn('Super admin user not found.');
            return;
        }

        if (!$user->hasRole('super-admin')) {
            $user->syncRoles('super-admin');
        }

        if (!$user->approved_at) {
            $user->update([
                'approved_at' => now(),
            ]);
        }
    }
}
