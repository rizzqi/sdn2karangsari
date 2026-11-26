<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $classes = ClassRoom::all();

        $firstNames = [
            'Budi', 'Siti', 'Andi', 'Rina', 'Dwi', 'Rudi', 'Wati', 'Eko',
            'Rini', 'Agus', 'Dewi', 'Bambang', 'Sri', 'Joko', 'Murni', 'Heri',
            'Ayu', 'Dimas', 'Maya', 'Fajar', 'Nina', 'Tono', 'Sari', 'Yanto',
            'Lina', 'Rudi', 'Ani', 'Wawan', 'Putri', 'Adi', 'Ratna', 'Hendra',
            'Vita', 'Yoga', 'Dina', 'Arif', 'Lestari', 'Bayu', 'Novi', 'Cakra',
        ];

        $lastNames = [
            'Santoso', 'Rahayu', 'Wijaya', 'Sari', 'Kurnia', 'Hartono', 'Putri',
            'Pratama', 'Handayani', 'Setiawan', 'Lestari', 'Saputra', 'Anggraini',
            'Firmansyah', 'Oktaviani', 'Nugroho', 'Wulandari', 'Suryadi', 'Permata',
        ];

        $genderMap = [
            'Budi' => 'L', 'Siti' => 'P', 'Andi' => 'L', 'Rina' => 'P',
            'Dwi' => 'L', 'Rudi' => 'L', 'Wati' => 'P', 'Eko' => 'L',
            'Rini' => 'P', 'Agus' => 'L', 'Dewi' => 'P', 'Bambang' => 'L',
            'Sri' => 'P', 'Joko' => 'L', 'Murni' => 'P', 'Heri' => 'L',
            'Ayu' => 'P', 'Dimas' => 'L', 'Maya' => 'P', 'Fajar' => 'L',
            'Nina' => 'P', 'Tono' => 'L', 'Sari' => 'P', 'Yanto' => 'L',
            'Lina' => 'P', 'Ani' => 'P', 'Wawan' => 'L', 'Putri' => 'P',
            'Adi' => 'L', 'Ratna' => 'P', 'Hendra' => 'L', 'Vita' => 'P',
            'Yoga' => 'L', 'Dina' => 'P', 'Arif' => 'L', 'Lestari' => 'P',
            'Bayu' => 'L', 'Novi' => 'P', 'Cakra' => 'L',
        ];

        $counter = 1;

        foreach ($classes as $class) {
            $studentCount = rand(5, 8);
            $usedFirstNames = [];

            for ($i = 0; $i < $studentCount; $i++) {
                do {
                    $firstName = $firstNames[array_rand($firstNames)];
                } while (in_array($firstName, $usedFirstNames));
                $usedFirstNames[] = $firstName;

                $lastName = $lastNames[array_rand($lastNames)];
                $gender = $genderMap[$firstName] ?? ($i % 2 === 0 ? 'L' : 'P');

                Student::create([
                    'class_id' => $class->id,
                    'nis' => str_pad($counter, 4, '0', STR_PAD_LEFT),
                    'nisn' => str_pad($counter + 10000, 10, '0', STR_PAD_LEFT),
                    'name' => $firstName . ' ' . $lastName,
                    'birth_date' => fake()->dateTimeBetween('-12 years', '-6 years'),
                    'gender' => $gender,
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ]);

                $counter++;
            }
        }
    }
}
