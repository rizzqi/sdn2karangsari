<?php

namespace Database\Seeders;

use App\Models\LegalDocument;
use Illuminate\Database\Seeder;

class LegalDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $documents = [
            [
                'title' => 'SK Pendirian Sekolah',
                'type' => 'sk',
                'description' => 'Surat Keputusan pendirian SDN 2 Karangsari oleh Dinas Pendidikan.',
                'content' => 'Dikeluarkan oleh Dinas Pendidikan Kabupaten setelah memenuhi persyaratan pendirian sekolah dasar negeri. SK ini menjadi dasar hukum berdirinya SDN 2 Karangsari sebagai sekolah negeri yang melayani pendidikan dasar di wilayah Karangsari.',
                'issued_date' => '1985-07-16',
                'issued_by' => 'Dinas Pendidikan Kabupaten',
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Izin Operasional Sekolah',
                'type' => 'izin',
                'description' => 'Izin operasional penyelenggaraan pendidikan tingkat sekolah dasar.',
                'content' => 'Izin operasional ini diberikan kepada SDN 2 Karangsari untuk menyelenggarakan kegiatan belajar mengajar tingkat sekolah dasar dengan program Kurikulum Merdeka. Izin ini berlaku secara continue selama sekolah memenuhi standar nasional pendidikan.',
                'issued_date' => '2023-01-15',
                'issued_by' => 'Kementerian Pendidikan dan Kebudayaan',
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Peraturan Tata Tertib Sekolah',
                'type' => 'peraturan',
                'description' => 'Peraturan internal mengenai tata tertib siswa, guru, dan staf sekolah.',
                'content' => "Peraturan Tata Tertib SDN 2 Karangsari meliputi:\n\n1. Kewajiban Siswa\n- Hadir tepat waktu sebelum pelajaran dimulasi\n- Mengenakan seragam sesuai ketentuan\n- Menghormati guru dan sesama siswa\n- Menjaga kebersihan dan ketertiban sekolah\n\n2. Larangan\n- Membawa barang berharga berlebihan\n- Membawa handphone saat jam pelajaran\n- Tindakan kekerasan dan perundungan\n\n3. Sanksi\n- Teguran lisan untuk pelanggaran ringan\n- Teguran tertulis untuk pelanggaran sedang\n- Skorsing untuk pelanggaran berat",
                'issued_date' => '2024-06-01',
                'issued_by' => 'Kepala SDN 2 Karangsari',
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Surat Keterangan Akreditasi',
                'type' => 'lainnya',
                'description' => 'Surat keterangan hasil akreditasi sekolah dari BAN-SM.',
                'content' => 'SDN 2 Karangsari telah melalui proses akreditasi oleh Badan Akreditasi Nasional Sekolah/Madrasah (BAN-SM) dan memperoleh nilai A (Sangat Baik). Akreditasi ini mencakup penilaian terhadap standar isi, standar proses, standar kompetensi lulusan, standar pendidik dan tenaga kependidikan, standar sarana dan prasarana, standar pengelolaan, standar pembiayaan, dan standar penilaian.',
                'issued_date' => '2024-03-20',
                'issued_by' => 'BAN-SM',
                'is_published' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($documents as $data) {
            LegalDocument::create($data);
        }
    }
}
