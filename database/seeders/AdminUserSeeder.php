<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin']);

        $user = User::updateOrCreate(
            ['email' => 'admin@jjsbar.com'],
            [
                'name'               => 'JJ Admin',
                'password'           => 'Admin@2024!',   // hashed cast auto-bcrypts
                'email_verified_at'  => now(),
            ]
        );

        $user->syncRoles(['admin']);
    }
}
