<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@sdn2karangsari.sch.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Admin Operator',
            'email' => 'admin@sdn2karangsari.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Editor Berita',
            'email' => 'editor@sdn2karangsari.sch.id',
            'password' => Hash::make('password'),
            'role' => 'editor',
            'is_active' => true,
        ]);
    }
}
