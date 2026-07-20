<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            "Lantai 1 - Lobby",
            "GD A Lantai 1 - Ruang Dosen",
            "GD A Lantai 2 - mushola",
            "GD A Lantai 3 - Ruang Rapat",
            "GD A Lantai 4 - Area Kelas",
            "GD B Lantai 1 - Lobby",
            "GD B Lantai 2 - Perpus",
            "GD B Lantai 2 - Dirdatin",
            "GD B Lantai 3 - Ruang Tengah"
        ];

        foreach ($locations as $loc) {
            \App\Models\Location::firstOrCreate(['nama_lokasi' => $loc]);
        }
    }
}
