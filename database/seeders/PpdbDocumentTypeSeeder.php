<?php

namespace Database\Seeders;

use App\Models\PpdbDocumentType;
use Illuminate\Database\Seeder;

class PpdbDocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Kartu Keluarga (KK)', 'is_required' => true, 'allowed_formats' => 'pdf,jpg,png', 'max_size_kb' => 2048, 'sort_order' => 1],
            ['name' => 'Akta Kelahiran', 'is_required' => true, 'allowed_formats' => 'pdf,jpg,png', 'max_size_kb' => 2048, 'sort_order' => 2],
            ['name' => 'Pas Foto 3x4', 'is_required' => true, 'allowed_formats' => 'jpg,png', 'max_size_kb' => 1024, 'sort_order' => 3],
            ['name' => 'Rapor Terakhir', 'is_required' => false, 'allowed_formats' => 'pdf,jpg,png', 'max_size_kb' => 3072, 'sort_order' => 4],
            ['name' => 'Sertifikat Prestasi', 'is_required' => false, 'allowed_formats' => 'pdf,jpg,png', 'max_size_kb' => 2048, 'sort_order' => 5],
        ];

        foreach ($types as $type) {
            PpdbDocumentType::create($type);
        }
    }
}
