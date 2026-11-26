<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacilityFactory extends Factory
{
    protected $model = Facility::class;

    public function definition(): array
    {
        $facilities = [
            ['name' => 'Ruang Kelas', 'description' => 'Ruang kelas yang nyaman dan representatif untuk kegiatan belajar mengajar.'],
            ['name' => 'Perpustakaan', 'description' => 'Perpustakaan dengan koleksi buku yang lengkap untuk menunjang pembelajaran.'],
            ['name' => 'Laboratorium Komputer', 'description' => 'Lab komputer dengan perangkat terkini untuk pembelajaran TIK.'],
            ['name' => 'Lapangan Olahraga', 'description' => 'Lapangan sepak bola dan basket untuk kegiatan olahraga.'],
            ['name' => 'Ruang Musik', 'description' => 'Ruang khusus untuk kegiatan ekstrakurikuler musik.'],
            ['name' => 'Ruang UKS', 'description' => 'Unit Kesehatan Sekolah untuk pelayanan kesehatan siswa.'],
            ['name' => 'Mushola', 'description' => 'Mushola untuk kegiatan ibadah siswa dan guru.'],
            ['name' => 'Kantin', 'description' => 'Kantin sekolah yang menyediakan makanan sehat dan bergizi.'],
        ];

        $index = count(Facility::all()) % count($facilities);
        $data = $facilities[$index];

        return [
            'name' => $data['name'],
            'description' => $data['description'],
            'sort_order' => $index + 1,
        ];
    }
}
