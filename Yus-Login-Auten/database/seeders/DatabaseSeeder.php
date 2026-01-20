<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'nim' => '1234567890',
            'name' => 'Admin User',
            'username' => 'admin',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        User::factory(10)->create();
    }
}
