<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition(): array
    {
        $guru = [
            ['position' => 'Kepala Sekolah', 'subject' => 'Manajemen'],
            ['position' => 'Wali Kelas 1A', 'subject' => 'Bahasa Indonesia'],
            ['position' => 'Wali Kelas 1B', 'subject' => 'Matematika'],
            ['position' => 'Wali Kelas 2A', 'subject' => 'Bahasa Indonesia'],
            ['position' => 'Wali Kelas 2B', 'subject' => 'Matematika'],
            ['position' => 'Wali Kelas 3A', 'subject' => 'IPA'],
            ['position' => 'Wali Kelas 3B', 'subject' => 'IPS'],
            ['position' => 'Wali Kelas 4A', 'subject' => 'Bahasa Inggris'],
            ['position' => 'Wali Kelas 4B', 'subject' => 'PJOK'],
            ['position' => 'Guru BK', 'subject' => 'Bimbingan Konseling'],
        ];

        $index = count(Teacher::all()) % count($guru);
        $data = $guru[$index];

        return [
            'name' => fake()->name(),
            'nip' => fake()->unique()->numerify('19851234######'),
            'position' => $data['position'],
            'subject' => $data['subject'],
            'bio' => fake()->paragraph(),
            'is_active' => true,
            'sort_order' => $index + 1,
        ];
    }
}
