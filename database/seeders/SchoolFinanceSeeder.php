<?php

namespace Database\Seeders;

use App\Models\SchoolFinance;
use Illuminate\Database\Seeder;

class SchoolFinanceSeeder extends Seeder
{
    public function run(): void
    {
        $finances = [
            [
                'title' => 'Rencana Kegiatan dan Anggaran Sekolah (RKAS) BOS Reguler TA 2026',
                'fiscal_year' => '2026',
                'period' => 'Tahun Penuh (Tahap I & Tahap II)',
                'category' => 'RKAS / RAPBS',
                'total_budget' => 148500000.00,
                'total_spent' => 74250000.00,
                'description' => 'Ringkasan penetapan rencana kegiatan operasional dan alokasi dana Bantuan Operasional Satuan Pendidikan (BOSP) Reguler tahun anggaran berjalan.',
                'content' => "<h3>Dasar Penetapan & Alokasi Pagu Anggaran</h3>
<p>Berdasarkan SK Penetapan Alokasi Dana BOS Reguler dari Kemendikbudristek dan hasil musyawarah Dewan Guru bersama Komite Sekolah, penetapan RKAS TA 2026 SDN 2 Karangsari mencakup 12 komponen standar pembiayaan:</p>

<ol>
    <li><strong>Penerimaan Peserta Didik Baru (PPDB):</strong> Pengadaan formulir, banner informasi, dan sosialisasi ke TK/masyarakat sekitar — Rp 3.500.000 (2,4%).</li>
    <li><strong>Pengembangan Perpustakaan & Buku:</strong> Pembelian buku teks utama Kurikulum Merdeka, buku fiksi anak, dan perlengkapan pojok baca — Rp 28.000.000 (18,8%).</li>
    <li><strong>Pelaksanaan Kegiatan Pembelajaran & Ekstrakurikuler:</strong> Pengadaan alat peraga, praktikum sederhana, kegiatan Pramuka, Dokter Kecil, dan festival seni — Rp 24.500.000 (16,5%).</li>
    <li><strong>Pelaksanaan Evaluasi/Asesmen Pembelajaran:</strong> Penggandaan soal sumatif tengah semester, asesmen akhir semester, dan simulasi ANBK berbasis komputer — Rp 16.000.000 (10,8%).</li>
    <li><strong>Pengelolaan Sekolah & Administrasi:</strong> ATK harian, tinta printer, kertas kerja, dan pembukuan ARKAS — Rp 14.500.000 (9,8%).</li>
    <li><strong>Pengembangan Profesi Guru & Tenaga Kependidikan:</strong> Partisipasi KKG (Kelompok Kerja Guru), workshop Kurikulum Merdeka, dan pelatihan digital — Rp 8.500.000 (5,7%).</li>
    <li><strong>Langganan Daya & Jasa:</strong> Pembayaran rutin listrik PLN, sambungan internet sekolah, dan air bersih PDAM — Rp 12.000.000 (8,1%).</li>
    <li><strong>Pemeliharaan Sarana dan Prasarana Sekolah:</strong> Pengecatan ruang kelas, perbaikan atap bocor, penggantian kran wastafel cuci tangan, dan kunci pintu — Rp 22.000.000 (14,8%).</li>
    <li><strong>Penyediaan Alat Multi Media Pembelajaran:</strong> Perawatan berkas proyektor infokus dan router Wi-Fi ruang komputer — Rp 7.500.000 (5,0%).</li>
    <li><strong>Pembayaran Honor Guru & Tenaga Kependidikan Non-ASN:</strong> Alokasi honorarium guru honorer yang tercatat di Dapodik dan memenuhi ketentuan juknis Kemendikbud — Rp 12.000.000 (8,1%).</li>
</ol>

<p><em>Seluruh perencanaan telah disahkan oleh Kepala Sekolah bersama Ketua Komite Sekolah dan tercatat resmi pada sistem ARKAS Markas Kemendikbudristek.</em></p>",
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'title' => 'Laporan Realisasi Penggunaan Dana BOS Reguler Tahap I TA 2026',
                'fiscal_year' => '2026',
                'period' => 'Tahap I (Januari - Juni 2026)',
                'category' => 'BOS Reguler',
                'total_budget' => 74250000.00,
                'total_spent' => 71820000.00,
                'description' => 'Laporan penyerapan dana operasional sekolah tahap pertama periode Januari sampai dengan Juni 2026 dengan tingkat serapan 96,7%.',
                'content' => "<h3>Rekapitulasi Serapan Anggaran Tahap I</h3>
<p>Dana BOS Reguler Tahap I telah disalurkan langsung dari Kas Negara ke rekening satuan pendidikan SDN 2 Karangsari. Berikut adalah rincian penyerapan anggaran per komponen utama:</p>

<table class='w-full border border-slate-200 text-xs my-4'>
    <thead>
        <tr class='bg-slate-100 font-bold'>
            <th class='p-2 border border-slate-200 text-left'>Komponen Kegiatan</th>
            <th class='p-2 border border-slate-200 text-right'>Anggaran (Rp)</th>
            <th class='p-2 border border-slate-200 text-right'>Realisasi (Rp)</th>
            <th class='p-2 border border-slate-200 text-center'>Persentase</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class='p-2 border border-slate-200'>Pengadaan Buku Teks & Literasi</td>
            <td class='p-2 border border-slate-200 text-right'>14.000.000</td>
            <td class='p-2 border border-slate-200 text-right'>13.850.000</td>
            <td class='p-2 border border-slate-200 text-center'>98,9%</td>
        </tr>
        <tr>
            <td class='p-2 border border-slate-200'>Kegiatan KBM & Ekstrakurikuler</td>
            <td class='p-2 border border-slate-200 text-right'>12.250.000</td>
            <td class='p-2 border border-slate-200 text-right'>11.900.000</td>
            <td class='p-2 border border-slate-200 text-center'>97,1%</td>
        </tr>
        <tr>
            <td class='p-2 border border-slate-200'>Asesmen & Ujian Tengah/Akhir Semester</td>
            <td class='p-2 border border-slate-200 text-right'>8.000.000</td>
            <td class='p-2 border border-slate-200 text-right'>7.750.000</td>
            <td class='p-2 border border-slate-200 text-center'>96,9%</td>
        </tr>
        <tr>
            <td class='p-2 border border-slate-200'>Pemeliharaan Sarana & Sanitasi Sekolah</td>
            <td class='p-2 border border-slate-200 text-right'>15.000.000</td>
            <td class='p-2 border border-slate-200 text-right'>14.420.000</td>
            <td class='p-2 border border-slate-200 text-center'>96,1%</td>
        </tr>
        <tr>
            <td class='p-2 border border-slate-200'>Daya & Jasa (Listrik, Internet, Air)</td>
            <td class='p-2 border border-slate-200 text-right'>6.000.000</td>
            <td class='p-2 border border-slate-200 text-right'>5.900.000</td>
            <td class='p-2 border border-slate-200 text-center'>98,3%</td>
        </tr>
        <tr>
            <td class='p-2 border border-slate-200'>Honor Guru & Tenaga Kependidikan Non-ASN</td>
            <td class='p-2 border border-slate-200 text-right'>6.000.000</td>
            <td class='p-2 border border-slate-200 text-right'>6.000.000</td>
            <td class='p-2 border border-slate-200 text-center'>100,0%</td>
        </tr>
        <tr>
            <td class='p-2 border border-slate-200'>ATK & Administrasi Operasional</td>
            <td class='p-2 border border-slate-200 text-right'>13.000.000</td>
            <td class='p-2 border border-slate-200 text-right'>12.000.000</td>
            <td class='p-2 border border-slate-200 text-center'>92,3%</td>
        </tr>
    </tbody>
    <tfoot>
        <tr class='bg-sky-50 font-bold'>
            <td class='p-2 border border-slate-200'>Total Realisasi Tahap I</td>
            <td class='p-2 border border-slate-200 text-right'>74.250.000</td>
            <td class='p-2 border border-slate-200 text-right'>71.820.000</td>
            <td class='p-2 border border-slate-200 text-center'>96,7%</td>
        </tr>
    </tfoot>
</table>

<p>Sisa saldo sebesar <strong>Rp 2.430.000</strong> tersimpan aman di rekening resmi giro kas sekolah dan dialihkan menjadi saldo awal penyerapan Tahap II.</p>",
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'title' => 'Laporan Pertanggungjawaban Realisasi Dana BOS Reguler TA 2025',
                'fiscal_year' => '2025',
                'period' => 'Laporan Tahunan Lengkap (Tahap I & II)',
                'category' => 'BOS Reguler',
                'total_budget' => 142000000.00,
                'total_spent' => 141650000.00,
                'description' => 'Laporan pertanggungjawaban tahunan penggunaan dana BOS 2025 yang telah selesai diaudit oleh Inspektorat Daerah dengan status Wajar Tanpa Pengecualian (WTP).',
                'content' => "<h3>Ringkasan Kinerja Anggaran TA 2025</h3>
<p>Laporan Pertanggungjawaban Realisasi Penggunaan Dana BOS Reguler Tahun Anggaran 2025 telah tuntas 100% dilaporkan melalui aplikasi ARKAS dan disinkronkan ke SIMDA BPKAD Pemerintah Daerah.</p>

<h3>Pencapaian Utama Penggunaan Anggaran 2025</h3>
<ul>
    <li>Pengadaan 100% buku kurikulum merdeka untuk kelas 1, 2, 4, dan 5.</li>
    <li>Revitalisasi toilet siswa ramah disabilitas dan penambahan 4 titik wastafel sehat.</li>
    <li>Pengadaan 5 unit perangkat laptop penunjang pelaksanaan Asesmen Nasional Berbasis Komputer (ANBK).</li>
    <li>Pelunasan honorarium guru honorer tepat waktu setiap bulan tanpa penundaan.</li>
</ul>

<h3>Status Pemeriksaan & Akuntabilitas</h3>
<p>Pemeriksaan SPJ dan audit fisik oleh tim pemeriksa Dinas Pendidikan dan Inspektorat Daerah menunjukkan kepatuhan penuh terhadap juknis tanpa temuan kerugian keuangan negara.</p>",
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'title' => 'Rekapitulasi Sumbangan Komite Sekolah & CSR Hibah Sarana TA 2025/2026',
                'fiscal_year' => '2025',
                'period' => 'Semester 1 & 2',
                'category' => 'Bantuan Komite & CSR',
                'total_budget' => 28500000.00,
                'total_spent' => 28500000.00,
                'description' => 'Transparansi penerimaan dan penyaluran sumbangan sukarela non-mengikat dari Paguyuban Komite Sekolah serta bantuan sarana CSR untuk perbaikan musala dan perpustakaan.',
                'content' => "<h3>Prinsip Sumbangan Komite Sekolah Sesuai Permendikbud No. 75/2016</h3>
<p>SDN 2 Karangsari menegaskan bahwa seluruh bantuan yang diterima melalui Komite Sekolah bersifat <strong>sukarela, tidak ditentukan nominalnya, tidak mengikat waktu pembayarannya, dan tidak diwajibkan kepada siswa dari keluarga tidak mampu</strong>.</p>

<h3>Rincian Pemanfaatan Bantuan</h3>
<ul>
    <li><strong>Bantuan CSR Perusahaan Swasta (Rp 15.000.000):</strong> Bantuan pengadaan 15 meja dan kursi baca ergonomis di ruang perpustakaan sekolah.</li>
    <li><strong>Sumbangan Suka Rela Komite & Alumni (Rp 13.500.000):</strong> Pemasangan kanopi pelindung hujan di lorong penghubung antar-kelas dan peremajaan karpet musala sekolah.</li>
</ul>

<p><em>Seluruh pembukuan dikelola secara mandiri oleh Pengurus Komite Sekolah dengan pengawasan perwakilan wali murid tiap tingkatan kelas.</em></p>",
                'sort_order' => 4,
                'is_published' => true,
            ],
        ];

        foreach ($finances as $data) {
            SchoolFinance::updateOrCreate(
                ['title' => $data['title']],
                $data
            );
        }
    }
}
