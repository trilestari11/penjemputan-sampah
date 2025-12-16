<?php

namespace Database\Seeders;

use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Kelurahan A','Kelurahan B','Kelurahan C'];
        foreach ($names as $n) {
            Wilayah::create(['nama_wilayah' => $n]);
        }
    }
}
