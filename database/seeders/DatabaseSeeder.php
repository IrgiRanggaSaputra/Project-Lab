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

        User::factory()->create([
            'name' => 'Admin Lab',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'IT Support',
            'email' => 'itsupport@gmail.com',
            'password' => bcrypt('support123'),
            'role' => 'it_support',
        ]);

        $this->call([
            LocationSeeder::class,
            HariSeeder::class,
            NetworkLogSeeder::class,
        ]);

        // Seed default lab devices
        $labs = [
            'Lab 1' => 30,
            'Lab 2' => 20,
            'Lab 3' => 15,
        ];

        foreach ($labs as $labName => $count) {
            for ($i = 1; $i <= $count; $i++) {
                \App\Models\LabDevice::create([
                    'lab_name' => $labName,
                    'device_name' => sprintf("PC-%02d", $i),
                ]);
            }
        }
    }
}
