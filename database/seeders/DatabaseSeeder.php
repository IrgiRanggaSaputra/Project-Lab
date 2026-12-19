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
        for ($i = 1; $i <= 12; $i++) {
            \App\Models\LabDevice::create([
                'lab_name' => 'Lab 1 (A101)',
                'device_name' => sprintf("AIO-%02d", $i),
            ]);
        }
        for ($i = 1; $i <= 24; $i++) {
            \App\Models\LabDevice::create([
                'lab_name' => 'Lab 1 (A101)',
                'device_name' => sprintf("MSI-%02d", $i),
            ]);
        }
        for ($i = 1; $i <= 30; $i++) {
            \App\Models\LabDevice::create([
                'lab_name' => 'Lab 2 (B201)',
                'device_name' => sprintf("PC-%02d", $i),
            ]);
        }

        $this->call([
            LabLogSeeder::class,
        ]);
    }
}
