<?php

namespace Database\Seeders;

use App\Models\SchoolProgram;
use Illuminate\Database\Seeder;

class SchoolProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Gerakan Literasi Sekolah (GLS) & Pojok Baca Kreatif',
                'category' => 'Program Unggulan',
                'target_audience' => 'Seluruh Siswa (Kelas 1 - 6)',
                'schedule_info' => 'Setiap Selasa & Kamis (15 Menit Sebelum KBM)',
                'description' => 'Membangun budaya gemar membaca dan berpikir kritis sejak dini lewat membaca 15 menit buku non-pelajaran, jurnal membaca harian, dan pojok baca tematik tiap kelas.',
                'content' => "<h3>Latar Belakang & Tujuan</h3>
<p>Gerakan Literasi Sekolah (GLS) SDN 2 Karangsari merupakan komitmen utama dalam meningkatkan kecakapan literasi dasar peserta didik. Program ini bertujuan melatih daya imajinasi, memperkaya kosakata, serta menumbuhkan kegemaran membaca mandiri.</p>

<h3>Kegiatan Utama</h3>
<ul>
    <li><strong>15 Menit Membaca Senyap (Sustained Silent Reading):</strong> Dilakukan serentak setiap hari Selasa dan Kamis pagi sebelum pelajaran jam pertama dimulai.</li>
    <li><strong>Pojok Baca Ramah Anak:</strong> Setiap ruang kelas dilengkapi lemari baca mini dengan dekorasi ceria dan koleksi buku bergambar, ensiklopedia cilik, serta fabel nusantara.</li>
    <li><strong>Pohon Geulis (Gerakan Literasi Sekolah):</strong> Pohon buatan di dinding kelas di mana siswa menempelkan daun bertuliskan judul buku yang telah selesai dibaca dan pesan moralnya.</li>
    <li><strong>Festival Literasi & Duta Baca Tahunan:</strong> Penganugerahan bagi siswa teraktif membaca dan perayaan Hari Buku Nasional.</li>
</ul>

<h3>Dampak & Capaian</h3>
<p>Tercapainya peningkatan skor literasi pada Rapor Pendidikan sekolah serta tumbuhnya keberanian siswa dalam menceritakan kembali isi buku di depan kelas.</p>",
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'name' => 'Projek Penguatan Profil Pelajar Pancasila (P5) Kearifan Lokal',
                'category' => 'Program Unggulan',
                'target_audience' => 'Peserta Didik Kurikulum Merdeka',
                'schedule_info' => 'Sistem Blok / Setiap Jumat Pagi',
                'description' => 'Penerapan pembelajaran kontekstual berbasis projek untuk menanamkan 6 dimensi profil pelajar Pancasila melalui pengenalan budaya lokal, daur ulang sampah, dan wirausaha cilik.',
                'content' => "<h3>Tentang Program P5</h3>
<p>Projek Penguatan Profil Pelajar Pancasila (P5) SDN 2 Karangsari dirancang untuk melatih karakter siswa agar beriman, berakhlak mulia, berkebinekaan global, bergotong royong, mandiri, bernalar kritis, dan kreatif.</p>

<h3>Tema Utama yang Diterapkan</h3>
<ul>
    <li><strong>Kearifan Lokal:</strong> Menggali kesenian tradisional daerah Banyumas, kuliner khas, dan permainan tradisional (egrang, gobak sodor) untuk mengurangi kecanduan gawai.</li>
    <li><strong>Gaya Hidup Berkelanjutan:</strong> Mengolah sampah anorganik sekolah menjadi karya seni instalasi dan media tanam hidroponik botol bekas.</li>
    <li><strong>Kewirausahaan Cilik:</strong> Melatih siswa membuat hasil karya mandiri dan menyelenggarakan Mini Market Day di halaman sekolah.</li>
</ul>

<h3>Gelar Karya P5</h3>
<p>Di akhir semester, sekolah mengundang orang tua murid untuk menghadiri pameran Gelar Karya P5 sebagai wadah apresiasi atas kreativitas putra-putrinya.</p>",
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'name' => 'Pembiasaan Sholat Dhuha & Penguatan Budi Pekerti Mulia',
                'category' => 'Pembiasaan Karakter',
                'target_audience' => 'Siswa Muslim & Pembinaan Budi Pekerti Non-Muslim',
                'schedule_info' => 'Setiap Pagi Pukul 06.45 - 07.15 WIB',
                'description' => 'Membentuk disiplin spiritual dan kepribadian santun melalui sholat Dhuha berjamaah di musala sekolah, muraja\'ah surat pendek, hafalan doa harian, dan kultum siswa.',
                'content' => "<h3>Maksud & Tujuan</h3>
<p>Pendidikan karakter tidak cukup diajarkan secara teori, melainkan harus dibiasakan dalam tindakan nyata sehari-hari. Program Pembiasaan Karakter Pagi bertujuan mengawali hari belajar dengan keberkahan dan ketenangan batin.</p>

<h3>Rangkaian Kegiatan</h3>
<ul>
    <li>Sholat Dhuha berjamaah dipandu oleh guru pendidikan agama Islam secara bergantian antarkelas.</li>
    <li>Tadarus dan muraja'ah juz 30 (hafalan surat-surat pendek).</li>
    <li>Kultum 3 menit yang dibawakan oleh perwakilan siswa kelas 4, 5, atau 6 untuk melatih kepercayaan diri berpidato di depan umum.</li>
    <li>Bagi siswa non-muslim, diberikan sesi bimbingan budi pekerti dan renungan pagi yang dipandu oleh guru pembimbing.</li>
</ul>",
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'name' => 'Gerakan Sekolah Sehat (GSS) & Sekolah Adiwiyata Berkelanjutan',
                'category' => 'Lingkungan & Adiwiyata',
                'target_audience' => 'Seluruh Warga Sekolah & Kantin',
                'schedule_info' => 'Senam Sehat & Jumat Bersih Setiap Pekan',
                'description' => 'Mewujudkan lingkungan belajar yang bersih, asri, rindang, dan sehat melalui senam kesegaran jasmani, pemeriksaan kesehatan berkala, serta pemilahan sampah mandiri.',
                'content' => "<h3>Fokus 3 Sehat Kemendikbudristek</h3>
<p>SDN 2 Karangsari mengimplementasikan program Gerakan Sekolah Sehat dengan memprioritaskan 3 aspek fundamental:</p>
<ol>
    <li><strong>Sehat Bergizi:</strong> Edukasi gizi seimbang, sarapan bersama dengan menu 4 sehat 5 sempurna sebulan sekali, dan standarisasi kebersihan makanan kantin sekolah.</li>
    <li><strong>Sehat Fisik:</strong> Senam kesegaran jasmani bersama setiap Jumat pagi, peregangan ringan di sela jam belajar, dan optimalisasi UKS.</li>
    <li><strong>Sehat Imunisasi:</strong> Kerjasama rutin bersama Puskesmas setempat dalam pelaksanaan BIAS (Bulan Imunisasi Anak Sekolah) dan skrining gigi & mata berkala.</li>
</ol>

<h3>Program Bank Sampah & Apotek Hidup</h3>
<p>Siswa diajak mengelola taman herbal (TOGA) di pekarangan sekolah serta membiasakan operasi semut memungut sampah sebelum bel masuk berbunyi.</p>",
                'sort_order' => 4,
                'is_published' => true,
            ],
            [
                'name' => 'Klinik Calistung Intensif & Penguatan Numerasi Dasar',
                'category' => 'Program Akademik',
                'target_audience' => 'Siswa Kelas 1 - 3 & Siswa Perlu Pendampingan',
                'schedule_info' => 'Senin - Rabu (Setelah Jam Pelajaran Reguler)',
                'description' => 'Layanan pendampingan belajar calistung (membaca, menulis, berhitung) secara ramah anak bagi siswa fase A yang memerlukan bimbingan khusus tanpa dipungut biaya tambahan.',
                'content' => "<h3>Pendekatan Belajar Personal</h3>
<p>Klinik Calistung dirancang untuk memastikan fondasi literasi dan numerasi setiap anak tertuntaskan dengan baik sebelum melangkah ke jenjang kelas yang lebih tinggi.</p>

<h3>Metode Pembelajaran</h3>
<ul>
    <li>Menggunakan media belajar visual, flash card, kartu kata, dan permainan interaktif agar siswa tidak merasa tertekan.</li>
    <li>Rasio guru dan siswa kecil (maksimal 6 siswa per kelompok bimbingan) agar fokus perhatian optimal.</li>
    <li>Komunikasi teratur dengan wali murid mengenai perkembangan kemampuan membaca dan motorik halus anak di rumah.</li>
</ul>",
                'sort_order' => 5,
                'is_published' => true,
            ],
            [
                'name' => 'Paguyuban Kelas Inspiratif & Kemitraan Komite Sekolah',
                'category' => 'Kemitraan & Parenting',
                'target_audience' => 'Orang Tua / Wali Murid Kelas 1 - 6',
                'schedule_info' => 'Pertemuan Dua Bulan Sekali & Kelas Inspirasi Semesteran',
                'description' => 'Sinergi erat antara guru, paguyuban orang tua, dan komite sekolah dalam memantau tumbuh kembang anak, seminar pola asuh anti-perundungan, dan program Kelas Inspirasi profesi.',
                'content' => "<h3>Kolaborasi Tri Pusat Pendidikan</h3>
<p>Pendidikan berkualitas tercipta ketika sekolah, keluarga, dan masyarakat berjalan seiring sejalan. Paguyuban kelas SDN 2 Karangsari merupakan wadah resmi komunikasi yang konstruktif.</p>

<h3>Program Unggulan Kemitraan</h3>
<ul>
    <li><strong>Kelas Inspirasi:</strong> Mengundang wali murid dengan aneka profesi (dokter, polisi, petani modern, pedagang, seniman, ASN) untuk berbagi cerita profesi kepada siswa di kelas.</li>
    <li><strong>Seminar Parenting Bebas Bullying:</strong> Sosialisasi pencegahan kekerasan di lingkungan satuan pendidikan sesuai Permendikbudristek PPKSP.</li>
    <li><strong>Gotong Royong Guyub Rukun:</strong> Perawatan taman dan pengecatan dekoratif ruang belajar secara suka rela bersama paguyuban kelas menjelang tahun ajaran baru.</li>
</ul>",
                'sort_order' => 6,
                'is_published' => true,
            ],
        ];

        foreach ($programs as $data) {
            SchoolProgram::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
