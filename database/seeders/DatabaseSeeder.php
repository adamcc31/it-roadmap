<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@exata.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('123exata@'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
