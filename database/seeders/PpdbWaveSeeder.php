<?php

namespace Database\Seeders;

use App\Models\PpdbWave;
use Illuminate\Database\Seeder;

class PpdbWaveSeeder extends Seeder
{
    public function run(): void
    {
        PpdbWave::create([
            'name' => 'Gelombang 1 Tahun Ajaran 2026/2027',
            'is_active' => true,
            'quota_total' => 120,
            'start_date' => '2026-01-15',
            'end_date' => '2026-03-31',
        ]);

        PpdbWave::create([
            'name' => 'Gelombang 2 Tahun Ajaran 2026/2027',
            'is_active' => true,
            'quota_total' => 80,
            'start_date' => '2026-04-01',
            'end_date' => '2026-06-30',
        ]);
    }
}
