<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\TrackingSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'role' => 'user',
                'password' => bcrypt('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@buana-tracker.com'],
            [
                'name' => 'Admin',
                'role' => 'admin',
                'password' => bcrypt('password'),
            ]
        );

        // Custom admin accounts requested
        User::updateOrCreate(
            ['email' => 'Pepe@gmail.com'],
            [
                'name' => 'Admin 1',
                'role' => 'admin',
                'password' => bcrypt('adminpepe1'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'sheera@gmail.com'],
            [
                'name' => 'Admin 2',
                'role' => 'admin',
                'password' => bcrypt('admincey2'),
            ]
        );

        $this->call([
            TrackingSeeder::class,
        ]);
    }
}
