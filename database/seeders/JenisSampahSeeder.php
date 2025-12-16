<?php

namespace Database\Seeders;

use App\Models\JenisSampah;
use Illuminate\Database\Seeder;

class JenisSampahSeeder extends Seeder
{
    public function run(): void
    {
        $items = ['Organik','Anorganik','B3'];
        foreach ($items as $i) {
            JenisSampah::create(['nama_jenis' => $i]);
        }
    }
}
