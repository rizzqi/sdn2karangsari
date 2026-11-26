# Product Requirements Document (PRD)
# Website Sekolah — Berbasis Laravel 13

**Versi:** 1.0
**Tanggal:** 25 Agustus 2026
**Status:** Draft

---

## 1. Latar Belakang

Sekolah membutuhkan website resmi sebagai media informasi publik, promosi, dan layanan digital (khususnya Penerimaan Peserta Didik Baru/PPDB) yang mudah dikelola oleh staf sekolah tanpa memerlukan keahlian teknis, dibangun di atas Laravel 13.

> **Asumsi ruang lingkup:** karena permintaan awal belum menyebutkan fitur detail, PRD ini mengasumsikan kebutuhan umum website sekolah (profil, berita, galeri, PPDB online, kontak) dengan panel admin CMS. Silakan sesuaikan jika ada kebutuhan spesifik lain (misal: e-learning, portal nilai siswa, SPP online).

## 2. Tujuan Produk

1. Menjadi media informasi resmi & profil sekolah untuk publik.
2. Memfasilitasi pendaftaran siswa baru (PPDB) secara online.
3. Memudahkan staf sekolah memperbarui konten (berita, galeri, pengumuman) secara mandiri lewat panel admin.
4. Meningkatkan citra digital sekolah (responsif, cepat, SEO-friendly).

## 3. Target Pengguna & Role

| Role | Deskripsi | Hak Akses Utama |
|---|---|---|
| **Pengunjung (Guest)** | Calon siswa, orang tua, masyarakat umum | Melihat konten publik, mendaftar PPDB, mengirim pesan kontak |
| **Admin** | Operator/TU sekolah | Kelola seluruh konten, user, PPDB, pengaturan situs |
| **Editor** | Guru/humas yang menulis berita | Kelola berita & galeri (miliknya atau semua, tergantung kebijakan) |
| **Super Admin** | Kepala sekolah / IT | Akses penuh termasuk manajemen user & role |

## 4. Ruang Lingkup Fitur

### 4.1 Sisi Publik (Frontend)
- **Beranda** — highlight berita terbaru, pengumuman, statistik singkat (jumlah siswa, guru, prestasi)
- **Profil Sekolah** — visi & misi, sejarah, struktur organisasi, akreditasi
- **Berita & Artikel** — daftar, detail, kategori, pencarian
- **Pengumuman** — daftar pengumuman aktif (dengan lampiran file)
- **Galeri** — foto & video kegiatan, dikelompokkan per album/kategori
- **Data Guru & Staf** — daftar tenaga pendidik beserta jabatan
- **Program/Jurusan Akademik** — daftar jurusan/program studi (untuk SMA/SMK)
- **Fasilitas Sekolah** — daftar fasilitas dengan foto & deskripsi
- **PPDB Online** — form pendaftaran siswa baru, upload dokumen, cek status pendaftaran
- **Kontak & Lokasi** — form kontak, peta lokasi, media sosial
- **Pencarian global** (opsional fase 2)

### 4.2 Sisi Admin (Backend/CMS)
- **Dashboard** — ringkasan statistik (jumlah pendaftar PPDB, pesan masuk, berita terbit)
- **Manajemen Berita & Kategori**
- **Manajemen Galeri (Foto/Video)**
- **Manajemen Pengumuman**
- **Manajemen Data Guru & Staf**
- **Manajemen Program/Jurusan & Fasilitas**
- **Manajemen PPDB** — verifikasi berkas, ubah status (pending/verifikasi/diterima/ditolak), export data
- **Manajemen Pesan Kontak (inbox)**
- **Manajemen Halaman Statis** (visi misi, sejarah, dll — CMS bebas konten)
- **Manajemen User & Role/Permission**
- **Pengaturan Umum Situs** (logo, alamat, kontak, sosial media, SEO meta)

## 5. User Stories Utama

- Sebagai **calon siswa/orang tua**, saya ingin mendaftar PPDB secara online dan mengunggah berkas, agar tidak perlu datang ke sekolah untuk pendaftaran awal.
- Sebagai **calon siswa**, saya ingin mengecek status pendaftaran saya menggunakan nomor pendaftaran.
- Sebagai **admin**, saya ingin memverifikasi berkas pendaftar dan mengubah status agar proses PPDB terdokumentasi.
- Sebagai **editor**, saya ingin memublikasikan berita kegiatan sekolah agar masyarakat mendapat informasi terkini.
- Sebagai **pengunjung**, saya ingin melihat profil, fasilitas, dan prestasi sekolah agar bisa menilai kualitas sekolah.

## 6. Kebutuhan Non-Fungsional

- **Performa**: waktu muat halaman < 3 detik pada koneksi standar.
- **Responsif**: mobile-first, kompatibel di semua ukuran layar.
- **SEO**: meta title/description dinamis, sitemap.xml, struktur URL ramah SEO (slug).
- **Keamanan**: validasi input, proteksi CSRF (bawaan Laravel), rate limiting form publik, upload file divalidasi tipe & ukuran.
- **Skalabilitas**: struktur kode modular (mendukung penambahan modul seperti e-learning di masa depan).
- **Aksesibilitas konten**: gambar wajib memiliki alt text, kontras warna memadai.
- **Backup**: backup database & storage berkala.

## 7. Tech Stack yang Diusulkan

| Layer | Teknologi |
|---|---|
| Backend Framework | Laravel 13 |
| Database | MySQL / MariaDB |
| Autentikasi | Laravel Breeze / Fortify (admin), role & permission via Spatie Laravel-Permission |
| Frontend Admin | Blade + Tailwind CSS (atau Filament/Livewire untuk mempercepat pengembangan admin panel) |
| Frontend Publik | Blade + Tailwind CSS (SSR untuk keperluan SEO) |
| Upload/Storage | Laravel Filesystem (lokal / S3-compatible) |
| Image Processing | Intervention Image (thumbnail otomatis) |
| Search (opsional) | Laravel Scout (fase lanjutan) |
| Queue/Notifikasi | Laravel Queue + Notification (email, opsional WhatsApp API) saat status PPDB berubah |
| Payment Gateway (opsional) | Midtrans / Xendit (Virtual Account, QRIS) |
| PDF Generator | DomPDF / Laravel-Snappy (kartu pendaftaran, surat kelulusan) |
| QR Code | simple-qrcode (verifikasi kartu pendaftaran) |

## 8. Modul PPDB Online (Detail)

Modul ini adalah fitur inti yang paling kompleks di website, sehingga dirinci terpisah.

### 8.1 Halaman Publik PPDB

| Halaman | Isi |
|---|---|
| **Landing PPDB** | Info jadwal gelombang, syarat pendaftaran, alur, biaya (jika ada), FAQ, tombol "Daftar Sekarang" |
| **Form Pendaftaran** | Wizard multi-step (lihat 8.2) |
| **Cek Status Pendaftaran** | Input nomor pendaftaran + tanggal lahir → tampilkan status & catatan admin |
| **Cetak Bukti Pendaftaran** | Unduh PDF kartu pendaftaran (nama, no. pendaftaran, foto, QR code verifikasi) |
| **Pengumuman Hasil** | Cek status akhir (diterima/tidak) + unduh surat keterangan diterima (jika lulus) |

### 8.2 Alur Pendaftaran (Wizard Multi-Step)

1. **Pilih Gelombang** — sistem otomatis mengarahkan ke gelombang yang sedang dibuka (`ppdb_waves` dengan status aktif & kuota tersedia).
2. **Data Akun Pendaftar** — email/no. HP + password sederhana, agar calon siswa bisa login kembali untuk melanjutkan/mengubah data sebelum batas waktu verifikasi.
3. **Data Diri Calon Siswa** — nama lengkap, NIK, NISN, tempat/tanggal lahir, jenis kelamin, agama, alamat, anak ke-berapa, jumlah saudara, no. HP siswa/wali.
4. **Data Orang Tua/Wali** — nama ayah & ibu, pekerjaan, pendidikan terakhir, penghasilan, no. HP.
5. **Data Sekolah Asal** — nama sekolah, NPSN asal, tahun lulus, nilai rata-rata rapor (opsional).
6. **Pilihan Program/Jurusan** — pilihan pertama & pilihan kedua (cadangan).
7. **Upload Dokumen** — daftar dokumen bersifat dinamis (dikonfigurasi admin), contoh umum: Kartu Keluarga, Akta Lahir, Ijazah/SKL, Pas Foto, Rapor terakhir, Sertifikat prestasi (opsional). Validasi format (PDF/JPG/PNG) & ukuran maksimal per file.
8. **Pembayaran (opsional/kondisional)** — jika sekolah menerapkan biaya pendaftaran: pilih metode (transfer manual + upload bukti, atau payment gateway seperti Midtrans/Xendit untuk pembayaran instan Virtual Account/QRIS).
9. **Preview & Submit** — ringkasan seluruh data sebelum dikirim; setelah submit, sistem generate **nomor pendaftaran unik** otomatis dan mengunci sebagian data (tidak bisa diubah lagi tanpa izin admin).
10. **Konfirmasi** — notifikasi otomatis via email (dan opsional WhatsApp API) berisi nomor pendaftaran & langkah selanjutnya.

### 8.3 Alur Status Pendaftaran

```
draft → submitted → payment_pending (jika berbayar) → payment_verified
     → document_review → document_revision (jika ada berkas kurang, kembali ke pendaftar)
     → scheduled_test (jika ada tes/wawancara) → passed_test / failed_test
     → accepted / rejected
```

- Setiap perubahan status memicu **notifikasi otomatis** (email/WA) ke pendaftar.
- Admin dapat menambahkan **catatan** pada setiap perubahan status (misalnya alasan revisi berkas atau penolakan).
- Status `document_revision` mengizinkan pendaftar login kembali untuk mengunggah ulang dokumen yang kurang/salah, tanpa mengulang seluruh form.

### 8.4 Sisi Admin — Manajemen PPDB

- **Dashboard PPDB** — statistik real-time: jumlah pendaftar per gelombang, per status, per pilihan program, grafik pendaftar harian.
- **Kelola Gelombang (Waves)** — buat/tutup gelombang, atur kuota total & kuota per program, tanggal buka-tutup, biaya pendaftaran.
- **Kelola Jenis Dokumen Wajib** — admin dapat menambah/mengurangi jenis dokumen yang wajib diunggah tanpa perlu ubah kode.
- **Verifikasi Berkas** — tinjau dokumen satu per satu (preview inline), setujui/tolak per dokumen dengan catatan.
- **Verifikasi Pembayaran** — cek bukti transfer manual, atau otomatis via webhook payment gateway.
- **Kelola Jadwal Tes/Wawancara** — atur jadwal per pendaftar/kelompok, kirim notifikasi jadwal.
- **Penetapan Hasil Akhir** — set status diterima/ditolak per pendaftar, atau **broadcast massal** (misal: umumkan semua yang lulus tes tanggal tertentu).
- **Export Data** — unduh data pendaftar ke Excel/CSV per gelombang/status/program, untuk kebutuhan rapat kelulusan.
- **Riwayat Aktivitas (Log)** — jejak setiap perubahan status untuk transparansi & audit.

### 8.5 Kebutuhan Non-Fungsional Khusus PPDB

- Anti-spam pada form pendaftaran (captcha/honeypot + rate limiting).
- Validasi NIK/NISN (format & duplikasi — 1 NIK hanya boleh 1 pendaftaran aktif per gelombang).
- File dokumen disimpan terenkripsi/di folder non-publik, diakses lewat signed URL sementara.
- Auto-reminder email jika status `document_revision` belum ditindaklanjuti dalam X hari.
- Skalabel untuk lonjakan trafik saat hari-hari terakhir pendaftaran (queue untuk proses upload/notifikasi).

## 9. Roadmap Pengembangan (Usulan Fase)

| Fase | Cakupan |
|---|---|
| **Fase 1 (MVP)** | Profil sekolah, berita, galeri, kontak, panel admin dasar |
| **Fase 2** | PPDB online lengkap: gelombang & kuota, wizard pendaftaran, upload dokumen dinamis, pembayaran (opsional), verifikasi berkas, jadwal tes, pengumuman hasil, cetak kartu PDF |
| **Fase 3** | Manajemen guru/staf, program/jurusan, fasilitas, pengumuman |
| **Fase 4** | Optimasi SEO, multi-role/permission, laporan & export data, notifikasi email |

## 10. Metrik Keberhasilan

- Jumlah pendaftar PPDB online per periode.
- Waktu rata-rata proses verifikasi berkas.
- Jumlah kunjungan & durasi kunjungan halaman publik.
- Tingkat keterisian konten (berita/galeri diperbarui rutin oleh admin).

## 11. Batasan & Asumsi

- Tidak mencakup sistem akademik penuh (e-learning, nilai raport, absensi) pada fase awal — dapat menjadi modul terpisah di masa depan.
- Pembayaran online (jika PPDB berbayar) belum dicakup di PRD ini dan perlu spesifikasi tambahan (payment gateway).
- Multi-bahasa (i18n) tidak termasuk di fase awal.
