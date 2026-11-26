@extends('layouts.admin')
@section('title', 'Dashboard Utama')
@section('content')

@php
    $profile = \App\Models\SchoolProfile::instance();
    $hour = now()->format('H');
    $greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
@endphp

<div class="space-y-6 max-w-7xl mx-auto">

    <!-- 1. Sapaan Satu Baris & Aksi Cepat (Pengganti Hero Banner Besar) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-200/90">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                {{ $greeting }}, {{ auth()->user()?->name ?? 'Admin' }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }} • SDN 2 Karangsari (NPSN: {{ $profile->npsn ?: '20237731' }})
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition">
                <i class="fas fa-plus text-[10px]"></i>
                <span>Tambah Siswa</span>
            </a>
            <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition">
                <i class="fas fa-pen-nib text-[10px]"></i>
                <span>Tulis Berita</span>
            </a>
        </div>
    </div>

    <!-- 2. Kartu Ringkasan Penting (Maksimal 2 Warna Aksen, Spasi Lega) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- Siswa -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:border-blue-300 transition-all flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Peserta Didik</span>
                    <div class="h-9 w-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm flex-shrink-0">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ number_format($activeStudentCount) }}</p>
                    <p class="text-xs text-slate-500 mt-1">Siswa aktif dari {{ $classCount }} rombel kelas</p>
                </div>
            </div>
            <a href="{{ route('admin.students.index') }}" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                <span>Lihat Siswa</span>
                <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
            </a>
        </div>

        <!-- Guru -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:border-blue-300 transition-all flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Guru & Staf</span>
                    <div class="h-9 w-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm flex-shrink-0">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ number_format($teacherCount) }}</p>
                    <p class="text-xs text-slate-500 mt-1">Tenaga pendidik terdaftar</p>
                </div>
            </div>
            <a href="{{ route('admin.teachers.index') }}" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                <span>Lihat Guru</span>
                <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
            </a>
        </div>

        <!-- Berita & Informasi -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:border-blue-300 transition-all flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Berita & Artikel</span>
                    <div class="h-9 w-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm flex-shrink-0">
                        <i class="fa-solid fa-newspaper"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ number_format($articleCount) }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ number_format($totalArticleViews) }} kali dibaca publik</p>
                </div>
            </div>
            <a href="{{ route('admin.articles.index') }}" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                <span>Kelola Berita</span>
                <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
            </a>
        </div>

        <!-- Pesan Pengunjung -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:border-blue-300 transition-all flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pesan Masuk</span>
                    <div class="h-9 w-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm flex-shrink-0">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ number_format($unreadMessages) }}</p>
                    <p class="text-xs mt-1 font-medium {{ $unreadMessages > 0 ? 'text-amber-600 font-semibold' : 'text-slate-500' }}">
                        {{ $unreadMessages > 0 ? 'Pesan baru belum dibalas' : 'Kotak masuk bersih' }}
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                <span>Buka Pesan</span>
                <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
            </a>
        </div>

    </div>

    <!-- 3. BAGIAN PPDB: HANYA TAMPIL SAAT ADA GELOMBANG AKTIF (Sembunyi otomatis saat tidak aktif) -->
    @if($activeWave)
        <div class="bg-white rounded-2xl border border-blue-200/80 p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base flex-shrink-0">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900 leading-tight">Pendaftaran PPDB Sedang Dibuka</h3>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $activeWave->name }} • Kuota terisi: <strong>{{ $activeWave->acceptedCount() }}/{{ $activeWave->quota_total }}</strong> ({{ $waveQuotaPercent }}%)</p>
                    </div>
                </div>
                <a href="{{ route('admin.ppdb.registrations.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-xs flex-shrink-0">
                    <i class="fa-solid fa-list-check text-xs"></i>
                    <span>Periksa Pendaftar</span>
                </a>
            </div>

            <!-- Tahapan Ringkas -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-center">
                    <span class="text-[11px] font-semibold text-slate-500 block">Pendaftar Baru</span>
                    <p class="text-xl font-bold text-slate-900 mt-1">{{ $ppdbSubmittedCount }}</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-center">
                    <span class="text-[11px] font-semibold text-slate-500 block">Telaah Berkas</span>
                    <p class="text-xl font-bold text-slate-900 mt-1">{{ $ppdbReviewCount }}</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-center">
                    <span class="text-[11px] font-semibold text-slate-500 block">Diterima</span>
                    <p class="text-xl font-bold text-blue-700 mt-1">{{ $ppdbAcceptedCount }}</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-center">
                    <span class="text-[11px] font-semibold text-slate-500 block">Perlu Tindak Lanjut</span>
                    <p class="text-xl font-bold text-amber-600 mt-1">{{ $ppdbNeedActionCount }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- 4. Area Konten Utama (2 Kolom Lega: Data Penting & Akses Cepat) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: Siswa Terbaru & Berita Terkini (2 Kolom) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Siswa yang Baru Ditambahkan -->
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Peserta Didik Terbaru</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Daftar siswa yang baru didaftarkan atau diimport</p>
                    </div>
                    <a href="{{ route('admin.students.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                        <span>Lihat Siswa</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="mt-3 divide-y divide-slate-100">
                    @forelse(\App\Models\Student::with('classRoom')->latest()->limit(5)->get() as $student)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" class="h-9 w-9 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                                @else
                                    <div class="h-9 w-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                        {{ strtoupper(substr($student->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 truncate">{{ $student->name }}</p>
                                    <p class="text-slate-400 text-[11px] mt-0.5">
                                        NIS: <span class="font-mono text-slate-600 font-medium">{{ $student->nis }}</span> • {{ $student->classRoom?->name ?? 'Belum ada kelas' }}
                                    </p>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $student->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }} flex-shrink-0">
                                {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">
                            <i class="fa-solid fa-user-graduate text-2xl text-slate-300 mb-2 block"></i>
                            Belum ada data siswa terdaftar. Klik tombol Tambah Siswa di atas.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Berita & Artikel Terkini -->
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Publikasi & Berita Sekolah</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Artikel dan dokumentasi kegiatan sekolah</p>
                    </div>
                    <a href="{{ route('admin.articles.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                        <span>Semua Berita</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="mt-3 divide-y divide-slate-100">
                    @forelse($recentArticles as $art)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($art->thumbnail)
                                    <img src="{{ asset('storage/' . $art->thumbnail) }}" alt="{{ $art->title }}" class="h-10 w-14 rounded-lg object-cover border border-slate-200 flex-shrink-0">
                                @else
                                    <div class="h-10 w-14 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-newspaper"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ route('admin.articles.edit', $art) }}" class="font-bold text-slate-800 hover:text-blue-600 truncate block">
                                        {{ $art->title }}
                                    </a>
                                    <p class="text-slate-400 text-[11px] mt-0.5">
                                        {{ $art->published_at ? $art->published_at->format('d M Y') : $art->created_at->format('d M Y') }} • {{ $art->views ?? 0 }} pembaca
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('admin.articles.edit', $art) }}" class="h-8 w-8 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-500 hover:text-blue-600 flex items-center justify-center transition flex-shrink-0" title="Edit">
                                <i class="fas fa-pen text-[11px]"></i>
                            </a>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">
                            <i class="fa-solid fa-newspaper text-2xl text-slate-300 mb-2 block"></i>
                            Belum ada artikel publikasi yang ditulis.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Akses Cepat Pengaturan (1 Kolom) -->
        <div class="space-y-6">
            
            <!-- Menu Aksi Cepat Admin -->
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs">
                <h3 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100">
                    Aksi Cepat Admin
                </h3>
                <div class="mt-4 space-y-2.5">
                    
                    <a href="{{ route('admin.students.import.form') }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-200/70 hover:border-blue-200 transition group text-xs">
                        <div class="h-8 w-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fa-solid fa-file-excel text-xs"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-bold text-slate-800 block truncate">Import Excel Siswa</span>
                            <span class="text-[11px] text-slate-400 block truncate">Dapodik / spreadsheet</span>
                        </div>
                        <i class="fas fa-chevron-right text-[10px] text-slate-300 group-hover:text-blue-600 transition"></i>
                    </a>

                    <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-200/70 hover:border-blue-200 transition group text-xs">
                        <div class="h-8 w-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fa-solid fa-school text-xs"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-bold text-slate-800 block truncate">Profil & Logo Sekolah</span>
                            <span class="text-[11px] text-slate-400 block truncate">Identitas, logo, kontak</span>
                        </div>
                        <i class="fas fa-chevron-right text-[10px] text-slate-300 group-hover:text-blue-600 transition"></i>
                    </a>

                    <a href="{{ route('admin.homepage-settings.index') }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-200/70 hover:border-blue-200 transition group text-xs">
                        <div class="h-8 w-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fa-solid fa-camera text-xs"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-bold text-slate-800 block truncate">Ganti Foto Beranda Depan</span>
                            <span class="text-[11px] text-slate-400 block truncate">Foto hero siswa ceria</span>
                        </div>
                        <i class="fas fa-chevron-right text-[10px] text-slate-300 group-hover:text-blue-600 transition"></i>
                    </a>

                    <a href="{{ route('admin.finances.index') }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-200/70 hover:border-blue-200 transition group text-xs">
                        <div class="h-8 w-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fa-solid fa-file-invoice-dollar text-xs"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-bold text-slate-800 block truncate">Transparansi Dana BOS</span>
                            <span class="text-[11px] text-slate-400 block truncate">Laporan keuangan & dokumen</span>
                        </div>
                        <i class="fas fa-chevron-right text-[10px] text-slate-300 group-hover:text-blue-600 transition"></i>
                    </a>

                </div>
            </div>

            <!-- Pesan Pengunjung Terakhir -->
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900">Pesan Pengunjung</h3>
                    <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                        Buka Semua
                    </a>
                </div>

                <div class="mt-3 divide-y divide-slate-100">
                    @forelse($recentMessages as $msg)
                        <div class="py-2.5 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-800">{{ $msg->name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $msg->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-slate-500 text-[11px] mt-0.5 line-clamp-1">{{ $msg->message }}</p>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">
                            Belum ada pesan pengunjung baru.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
