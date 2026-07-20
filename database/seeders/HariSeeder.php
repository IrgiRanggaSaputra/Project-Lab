<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hari;

class HariSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $days = [
            "Senin",
            "Selasa",
            "Rabu",
            "Kamis",
            "Jumat",
            "Sabtu",
            "Minggu"
        ];

        foreach ($days as $day) {
            Hari::firstOrCreate(['nama_hari' => $day]);
        }
    }
}
