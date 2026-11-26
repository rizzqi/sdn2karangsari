<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'SDN 2 Karangsari',
            'site_description' => 'Website Resmi SDN 2 Karangsari',
            'site_logo' => 'images/logo-sekolah.png',
            'site_favicon' => 'images/favicon.ico',
            'site_address' => 'Jl. Karangsari No. 1, Kecamatan Karangsari, Kabupaten Karanganyar',
            'site_phone' => '(0271) 123456',
            'site_email' => 'sdn2karangsari@gmail.com',
            'social_facebook' => '',
            'social_instagram' => 'https://instagram.com/sdn2karangsari',
            'social_youtube' => '',
            'social_twitter' => '',
            'seo_title' => 'SDN 2 Karangsari - Website Resmi',
            'seo_description' => 'Website resmi SDN 2 Karangsari. Informasi profil sekolah, berita, pengumuman, dan PPDB online.',
            'seo_keywords' => 'SDN 2 Karangsari, sekolah dasar, PPDB, pendidikan',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }
}
