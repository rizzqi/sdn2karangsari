<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use Illuminate\Database\Seeder;

class ClassRoomSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [
            ['name' => 'Kelas 1', 'grade' => 1],
            ['name' => 'Kelas 2', 'grade' => 2],
            ['name' => 'Kelas 3', 'grade' => 3],
            ['name' => 'Kelas 4', 'grade' => 4],
            ['name' => 'Kelas 5', 'grade' => 5],
            ['name' => 'Kelas 6', 'grade' => 6],
        ];

        foreach ($classes as $i => $data) {
            ClassRoom::create([
                'name' => $data['name'],
                'grade' => $data['grade'],
                'academic_year' => '2026/2027',
                'is_active' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
