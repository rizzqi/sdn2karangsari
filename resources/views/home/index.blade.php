@extends('layouts.app')
@section('title', 'Beranda Resmi - SDN 2 Karangsari | Sekolah Ramah Anak & Berprestasi')
@section('content')

@php
    $ppdbSettingActive = \App\Models\Setting::getValue('ppdb_is_active', '1') !== '0';
    $currentWave = $ppdbSettingActive ? (\App\Models\PpdbWave::current()->first() ?: \App\Models\PpdbWave::active()->first()) : null;
    $isPpdbReady = $ppdbSettingActive && $currentWave !== null && $currentWave->is_active;
    $siteSettings = \App\Models\Setting::getMany(['site_phone', 'site_email', 'site_address']);
    $rawPhone = $siteSettings['site_phone'] ?? $profile->phone ?? '0271123456';
    $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
    if (str_starts_with($cleanPhone, '0')) {
        $cleanPhone = '62' . substr($cleanPhone, 1);
    }

    $homepageSetting = $homepageSetting ?? \App\Models\HomepageSetting::instance();
    $heroLayoutMode = $homepageSetting->hero_layout_mode ?? 'photo';
@endphp

<div x-data="{
    videoModalOpen: false,
    openVideoModal() {
        this.videoModalOpen = true;
        this.$nextTick(() => {
            if (this.$refs.homeHeroVideo) {
                this.$refs.homeHeroVideo.currentTime = 0;
                this.$refs.homeHeroVideo.play().catch(() => {});
            }
        });
    },
    closeVideoModal() {
        if (this.$refs.homeHeroVideo) {
            this.$refs.homeHeroVideo.pause();
        }
        this.videoModalOpen = false;
    }
}" @keydown.escape.window="if (videoModalOpen) closeVideoModal()">

<!-- ===== HERO SECTION (Rapi, Lega, Ceria & Profesional) ===== -->
<section class="relative overflow-hidden bg-gradient-to-b from-[#EEF4FF] via-[#F4F8FF] to-[#EEF4FF] border-b border-blue-100 pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_500px] xl:grid-cols-[minmax(0,1fr)_512px] gap-8 sm:gap-10 lg:gap-12 xl:gap-14 items-center">

            <!-- Left: Brand Identity, Clear Display Headline, Refined Actions -->
            <div class="min-w-0">

                <div class="inline-flex flex-wrap items-center gap-x-2.5 gap-y-1.5 mb-4 sm:mb-5">
                    <span class="inline-flex items-center gap-2 bg-white/95 border border-blue-200/70 px-3.5 py-1 rounded-full text-xs font-bold text-[#0B2A5B] shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-[#FFC21A]"></span>
                        {{ $profile->name ?? 'SDN 2 Karangsari' }}
                    </span>
                    @if(!empty($homepageSetting->hero_tagline))
                    <span class="text-xs font-semibold text-[#1E56B8]">
                        {{ $homepageSetting->hero_tagline }}
                    </span>
                    @endif
                </div>

                <h1 class="font-round text-[32px] sm:text-[42px] lg:text-[48px] font-bold leading-[1.16] tracking-[-0.015em] text-[#0B2A5B] mb-4 sm:mb-5">
                    {!! nl2br(e($homepageSetting->hero_title ?: "Mendidik dengan Hati,\nMencetak Generasi")) !!}
                    @if(!empty($homepageSetting->hero_title_highlight))
                        <br>
                        <span class="inline px-1.5 text-[#0B2A5B]" style="background: linear-gradient(180deg, transparent 58%, rgba(255, 194, 26, 0.8) 58%, rgba(255, 194, 26, 0.8) 92%, transparent 92%); box-decoration-break: clone; -webkit-box-decoration-break: clone;">
                            {{ $homepageSetting->hero_title_highlight }}
                        </span>
                    @endif
                </h1>

                <p class="text-slate-600 text-[15px] sm:text-base leading-[1.7] mb-7 max-w-xl">
                    {{ $homepageSetting->hero_description ?: ($profile->vision ?? 'Mewujudkan ekosistem sekolah ramah anak yang berkarakter, berakhlak mulia, berwawasan lingkungan, serta berdaya saing tinggi berdasarkan iman dan taqwa.') }}
                </p>

                <!-- Action Buttons (Mobile Full-Width Comfortable Tap Targets) -->
                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 mb-6">
                    @php
                        $primaryCtaUrl = $homepageSetting->hero_cta_primary_url ?: route('public.profile');
                    @endphp
                    <a href="{{ $primaryCtaUrl }}" class="inline-flex items-center justify-center gap-2.5 bg-[#0B2A5B] hover:bg-[#103878] text-white font-semibold px-6 py-3.5 rounded-xl text-sm shadow-[0_8px_20px_-6px_rgba(11,42,91,0.38)] hover:shadow-[0_12px_24px_-6px_rgba(11,42,91,0.45)] hover:-translate-y-0.5 transition-all">
                        <span>{{ $homepageSetting->hero_cta_primary_text ?: 'Profil Lengkap Sekolah' }}</span>
                        <i class="fas fa-arrow-right text-xs text-[#FFC21A]"></i>
                    </a>

                    <a href="{{ route('public.ppdb.landing') }}" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-blue-50/70 text-[#0B2A5B] font-semibold px-5 py-3.5 rounded-xl text-sm border border-blue-200 hover:border-[#1E56B8]/50 shadow-sm transition-all">
                        <span>Informasi PPDB</span>
                    </a>
                </div>

                @if($homepageSetting->hasHeroVideo())
                <div class="flex items-center gap-2.5 text-xs sm:text-[13px] text-slate-600">
                    <button type="button"
                            @click="openVideoModal()"
                            class="group inline-flex items-center gap-2.5 text-[#1E56B8] hover:text-[#0B2A5B] font-semibold transition-colors cursor-pointer">
                        <span class="h-8 w-8 rounded-full bg-white border border-blue-200 text-[#1E56B8] group-hover:bg-[#0B2A5B] group-hover:text-[#FFC21A] group-hover:border-[#0B2A5B] flex items-center justify-center shadow-sm transition-colors">
                            <i class="fas fa-play text-[10px] ml-0.5"></i>
                        </span>
                        <span>Putar Video Profil Sekolah</span>
                    </button>
                </div>
                @endif

            </div>

            <!-- Right: Foto Utama 500–512px + Banner PPDB Mini yang Halus -->
            <div class="w-full max-w-[512px] mx-auto lg:max-w-none">
                <div class="space-y-4">

                    @if($heroLayoutMode === 'photo')
                        <!-- Bingkai Foto Utama -->
                        <div class="bg-white p-2.5 sm:p-3 rounded-2xl sm:rounded-3xl border border-blue-100/90 shadow-[0_24px_50px_-16px_rgba(11,42,91,0.16)]">
                            <div class="relative w-full aspect-[4/3] rounded-xl sm:rounded-2xl overflow-hidden bg-slate-100 ring-1 ring-slate-900/5">
                                <img src="{{ $homepageSetting->hero_image_url }}"
                                     alt="{{ $homepageSetting->hero_image_alt ?: 'Kebersamaan Guru dan Murid SDN 2 Karangsari' }}"
                                     class="w-full h-full object-cover object-[50%_35%]"
                                     fetchpriority="high"
                                     decoding="async"
                                     loading="eager">

                                @if(!empty($homepageSetting->hero_badge_text))
                                <div class="absolute top-3 left-3 sm:top-4 sm:left-4 inline-flex items-center gap-1.5 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full border border-white text-[11px] font-bold text-[#0B2A5B] shadow-sm">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#FFC21A]"></span>
                                    <span>{{ $homepageSetting->hero_badge_text }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="pt-3 pb-0.5 px-1.5 flex flex-wrap items-center justify-between gap-2">
                                <span class="font-round text-sm font-bold text-[#0B2A5B]">{{ $profile->name ?? 'SDN 2 Karangsari' }}</span>
                                <span class="text-[11px] font-medium text-[#1E56B8]">Ramah Anak &amp; Berprestasi</span>
                            </div>
                        </div>

                        <!-- Banner PPDB Mini (Halus, Nyaman di Mobile) -->
                        <div class="bg-[#FFFBEB] rounded-2xl border border-[#F3DF99]/85 px-4 sm:px-5 py-3.5 sm:py-4 shadow-[0_10px_28px_-14px_rgba(11,42,91,0.09)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $isPpdbReady ? 'bg-emerald-100 text-emerald-800 border border-emerald-200/80' : 'bg-[#EEF4FF] text-[#1E56B8] border border-blue-200/70' }}">
                                        @if($isPpdbReady)
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                        @endif
                                        {{ $isPpdbReady ? 'Dibuka' : 'Segera' }}
                                    </span>
                                    <span class="font-round text-xs sm:text-[13px] font-bold text-[#0B2A5B]">
                                        PPDB {{ $isPpdbReady && $currentWave ? $currentWave->name : date('Y') . '/' . (date('Y') + 1) }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    {{ $isPpdbReady ? 'Pendaftaran siswa baru secara daring & bebas biaya.' : 'Pantau jadwal gelombang & syarat pendaftaran.' }}
                                </p>
                            </div>
                            <a href="{{ route('public.ppdb.landing') }}" class="inline-flex items-center justify-center gap-1.5 bg-[#0B2A5B] hover:bg-[#103878] text-white px-4 py-2.5 rounded-xl text-xs font-semibold shadow-sm transition-colors flex-shrink-0">
                                <span>{{ $isPpdbReady ? 'Daftar Sekarang' : 'Lihat Info' }}</span>
                                <i class="fas fa-arrow-right text-[10px] text-[#FFC21A]"></i>
                            </a>
                        </div>
                    @else
                        <div class="bg-[#FFFBEB] rounded-2xl sm:rounded-3xl p-6 sm:p-8 border border-[#F3DF99]/85 shadow-[0_16px_38px_-16px_rgba(11,42,91,0.1)]">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8]">
                                    Penerimaan Peserta Didik Baru
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $isPpdbReady ? 'bg-emerald-100 text-emerald-800 border border-emerald-200/80' : 'bg-[#EEF4FF] text-[#1E56B8]' }}">
                                    @if($isPpdbReady)
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                    @endif
                                    {{ $isPpdbReady ? 'Dibuka' : 'Info PPDB' }}
                                </span>
                            </div>
                            <h3 class="font-round text-xl sm:text-2xl font-bold text-[#0B2A5B] mb-2">
                                PPDB Online {{ $profile->name ?? 'SDN 2 Karangsari' }}
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed mb-5">
                                Pendaftaran peserta didik baru dilakukan secara transparan, mudah diakses, dan bebas biaya pendaftaran.
                            </p>

                            <ul class="space-y-2.5 mb-6 text-sm text-slate-700 border-t border-[#F3DF99]/80 pt-4">
                                <li class="flex items-center gap-2.5">
                                    <i class="fas fa-check-circle text-[#1E56B8] text-xs"></i>
                                    <span>Bebas biaya pendaftaran &amp; SPP bulanan</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <i class="fas fa-check-circle text-[#1E56B8] text-xs"></i>
                                    <span>Penerapan Kurikulum Merdeka &amp; buku paket sekolah</span>
                                </li>
                            </ul>

                            <a href="{{ route('public.ppdb.landing') }}" class="inline-flex items-center justify-center gap-2 w-full bg-[#0B2A5B] hover:bg-[#103878] text-white font-semibold py-3.5 px-5 rounded-xl text-sm shadow-sm transition-colors">
                                <span>{{ $isPpdbReady ? 'Daftar Sekarang' : 'Buka Portal PPDB' }}</span>
                                <i class="fas fa-arrow-right text-xs text-[#FFC21A]"></i>
                            </a>
                        </div>
                    @endif

                </div>
            </div>

        </div>

        <!-- Kartu Statistik Halus (4 Kolom Seimbang) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-5 mt-10 sm:mt-12 lg:mt-14">
            <div class="bg-white/95 rounded-2xl border border-blue-100/90 p-4 sm:p-5 shadow-[0_8px_24px_-14px_rgba(11,42,91,0.1)] flex items-center gap-3.5">
                <div class="h-10 w-10 sm:h-11 sm:w-11 rounded-xl bg-[#FFFBEB] border border-[#F3DF99]/80 text-[#B47B00] flex items-center justify-center text-sm sm:text-base flex-shrink-0">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <div class="min-w-0">
                    <div class="font-round text-base sm:text-xl font-bold text-[#0B2A5B] leading-tight">Bebas SPP</div>
                    <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">Dana BOS Resmi</div>
                </div>
            </div>

            <div class="bg-white/95 rounded-2xl border border-blue-100/90 p-4 sm:p-5 shadow-[0_8px_24px_-14px_rgba(11,42,91,0.1)] flex items-center gap-3.5">
                <div class="h-10 w-10 sm:h-11 sm:w-11 rounded-xl bg-[#EEF4FF] border border-blue-100 text-[#1E56B8] flex items-center justify-center text-sm sm:text-base flex-shrink-0">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="min-w-0">
                    <div class="font-round text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight tabular-nums">{{ \App\Models\Student::count() ?: 171 }}</div>
                    <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">Siswa Aktif</div>
                </div>
            </div>

            <div class="bg-white/95 rounded-2xl border border-blue-100/90 p-4 sm:p-5 shadow-[0_8px_24px_-14px_rgba(11,42,91,0.1)] flex items-center gap-3.5">
                <div class="h-10 w-10 sm:h-11 sm:w-11 rounded-xl bg-[#EEF4FF] border border-blue-100 text-[#1E56B8] flex items-center justify-center text-sm sm:text-base flex-shrink-0">
                    <i class="fas fa-chalkboard-user"></i>
                </div>
                <div class="min-w-0">
                    <div class="font-round text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight tabular-nums">{{ \App\Models\Teacher::count() ?: 9 }}</div>
                    <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">Guru &amp; Tendik</div>
                </div>
            </div>

            <div class="bg-white/95 rounded-2xl border border-blue-100/90 p-4 sm:p-5 shadow-[0_8px_24px_-14px_rgba(11,42,91,0.1)] flex items-center gap-3.5">
                <div class="h-10 w-10 sm:h-11 sm:w-11 rounded-xl bg-[#FFFBEB] border border-[#F3DF99]/80 text-[#B47B00] flex items-center justify-center text-sm sm:text-base flex-shrink-0">
                    <i class="fas fa-award"></i>
                </div>
                <div class="min-w-0">
                    <div class="font-round text-lg sm:text-xl font-bold text-[#0B2A5B] leading-tight">Akreditasi {{ $profile->accreditation ?? 'B' }}</div>
                    <div class="text-[11px] sm:text-xs font-medium text-slate-500 mt-0.5">Penilaian BAN-PDM</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== LAYANAN & INFORMASI SEKOLAH ===== -->
<section class="py-12 sm:py-16 lg:py-20 bg-white border-b border-blue-100/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-10 gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8] mb-1.5">Portal Layanan</p>
                <h2 class="font-round text-2xl sm:text-3xl lg:text-[34px] font-bold text-[#0B2A5B] leading-[1.2] tracking-[-0.01em]">Layanan &amp; Informasi Sekolah</h2>
                <p class="text-slate-600 text-sm sm:text-[15px] mt-2 max-w-2xl leading-relaxed">Tautan langsung ke layanan akademik, transparansi anggaran, dan direktori sekolah.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">

            <a href="{{ route('public.ppdb.landing') }}" class="group bg-[#F5F8FF] hover:bg-white rounded-2xl p-5 border border-blue-100/90 hover:border-[#1E56B8]/35 card-hover flex items-start gap-4">
                <div class="h-11 w-11 rounded-xl bg-white border border-blue-100 text-[#1E56B8] flex items-center justify-center text-base flex-shrink-0 group-hover:bg-[#0B2A5B] group-hover:text-[#FFC21A] group-hover:border-[#0B2A5B] transition-colors">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-round text-base font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors mb-1">PPDB Online Mandiri</h3>
                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                        {{ $isPpdbReady ? 'Pendaftaran siswa baru, cek status seleksi, dan cetak kartu secara daring.' : 'Informasi jadwal gelombang, alur seleksi, dan syarat pendaftaran.' }}
                    </p>
                </div>
            </a>

            <a href="{{ route('public.curriculums.index') }}" class="group bg-[#F5F8FF] hover:bg-white rounded-2xl p-5 border border-blue-100/90 hover:border-[#1E56B8]/35 card-hover flex items-start gap-4">
                <div class="h-11 w-11 rounded-xl bg-white border border-blue-100 text-[#1E56B8] flex items-center justify-center text-base flex-shrink-0 group-hover:bg-[#0B2A5B] group-hover:text-[#FFC21A] group-hover:border-[#0B2A5B] transition-colors">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-round text-base font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors mb-1">Kurikulum Merdeka</h3>
                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                        Struktur pembelajaran adaptif fokus pada literasi, numerasi, dan proyek P5.
                    </p>
                </div>
            </a>

            <a href="{{ route('public.finances.index') }}" class="group bg-[#F5F8FF] hover:bg-white rounded-2xl p-5 border border-blue-100/90 hover:border-[#1E56B8]/35 card-hover flex items-start gap-4">
                <div class="h-11 w-11 rounded-xl bg-white border border-blue-100 text-[#1E56B8] flex items-center justify-center text-base flex-shrink-0 group-hover:bg-[#0B2A5B] group-hover:text-[#FFC21A] group-hover:border-[#0B2A5B] transition-colors">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-round text-base font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors mb-1">Transparansi Dana BOS</h3>
                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                        Pelaporan penerimaan dan realisasi anggaran operasional sekolah secara terbuka.
                    </p>
                </div>
            </a>

            <a href="{{ route('public.teachers.index') }}" class="group bg-[#F5F8FF] hover:bg-white rounded-2xl p-5 border border-blue-100/90 hover:border-[#1E56B8]/35 card-hover flex items-start gap-4">
                <div class="h-11 w-11 rounded-xl bg-white border border-blue-100 text-[#1E56B8] flex items-center justify-center text-base flex-shrink-0 group-hover:bg-[#0B2A5B] group-hover:text-[#FFC21A] group-hover:border-[#0B2A5B] transition-colors">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-round text-base font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors mb-1">Guru &amp; Tenaga Pendidik</h3>
                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                        Direktori guru kelas, guru mata pelajaran, serta staf kependidikan sekolah.
                    </p>
                </div>
            </a>

            <a href="{{ route('public.extracurriculars.index') }}" class="group bg-[#F5F8FF] hover:bg-white rounded-2xl p-5 border border-blue-100/90 hover:border-[#1E56B8]/35 card-hover flex items-start gap-4">
                <div class="h-11 w-11 rounded-xl bg-white border border-blue-100 text-[#1E56B8] flex items-center justify-center text-base flex-shrink-0 group-hover:bg-[#0B2A5B] group-hover:text-[#FFC21A] group-hover:border-[#0B2A5B] transition-colors">
                    <i class="fas fa-shapes"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-round text-base font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors mb-1">Ekstrakurikuler</h3>
                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                        Pengembangan minat &amp; bakat: Pramuka, seni tari, olahraga, dan keagamaan.
                    </p>
                </div>
            </a>

            <a href="{{ route('public.facilities.index') }}" class="group bg-[#F5F8FF] hover:bg-white rounded-2xl p-5 border border-blue-100/90 hover:border-[#1E56B8]/35 card-hover flex items-start gap-4">
                <div class="h-11 w-11 rounded-xl bg-white border border-blue-100 text-[#1E56B8] flex items-center justify-center text-base flex-shrink-0 group-hover:bg-[#0B2A5B] group-hover:text-[#FFC21A] group-hover:border-[#0B2A5B] transition-colors">
                    <i class="fas fa-building"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-round text-base font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors mb-1">Sarana &amp; Fasilitas</h3>
                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                        Ruang kelas, laboratorium komputer, perpustakaan, serta UKS sekolah.
                    </p>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- ===== SAMBUTAN KEPALA SEKOLAH ===== -->
@if($profile->principal_welcome || $profile->principal_name)
<section class="py-12 sm:py-16 lg:py-20 bg-[#EEF4FF]/70 border-b border-blue-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-blue-100 p-6 sm:p-10 lg:p-12 shadow-[0_14px_34px_-16px_rgba(11,42,91,0.1)]">

            <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                <!-- Foto Kepala Sekolah -->
                <div class="lg:col-span-4 flex flex-col items-center lg:items-start">
                    <div class="bg-[#F8FAFF] p-2.5 pb-4 rounded-2xl border border-blue-100/90 shadow-[0_12px_28px_-14px_rgba(11,42,91,0.14)] w-full max-w-[240px] sm:max-w-[260px]">
                        <div class="aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 ring-1 ring-slate-900/5">
                            @if($profile->principal_photo)
                                <img src="{{ asset('storage/' . $profile->principal_photo) }}" alt="{{ $profile->principal_name ?? 'Kepala SDN 2 Karangsari' }}" class="w-full h-full object-cover object-top">
                            @else
                                <img src="{{ asset('storage/school/principal_official.jpg') }}" alt="{{ $profile->principal_name ?? 'Prastono Santoso, S.Pd.' }}" class="w-full h-full object-cover object-top">
                            @endif
                        </div>
                        <div class="pt-3.5 px-1 text-center">
                            <h4 class="font-round font-bold text-[#0B2A5B] text-base leading-snug">
                                {{ $profile->principal_name ?? 'Prastono Santoso, S.Pd.' }}
                            </h4>
                            <p class="text-xs font-semibold text-[#1E56B8] mt-0.5">
                                Kepala {{ $profile->name ?? 'SDN 2 Karangsari' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Pesan Sambutan -->
                <div class="lg:col-span-8 flex flex-col justify-center">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8] mb-2">
                        Sambutan Kepala Sekolah
                    </p>

                    <h2 class="font-round text-2xl sm:text-3xl font-bold text-[#0B2A5B] leading-[1.22] tracking-[-0.01em] mb-4 sm:mb-5">
                        Menyiapkan Generasi yang Berbudi Pekerti, Cerdas, dan Bahagia
                    </h2>

                    <blockquote class="bg-[#EEF4FF]/65 rounded-xl border-l-4 border-[#FFC21A] px-4 py-3.5 text-sm sm:text-[15px] font-medium text-[#0B2A5B] leading-relaxed mb-5">
                        “Mari kita bersama-sama memberikan yang terbaik untuk kemajuan sekolah dan membentuk generasi yang berprestasi, berkarakter, serta berakhlak mulia.”
                    </blockquote>

                    <div x-data="{ expanded: false }" class="mb-6">
                        <div class="text-slate-600 text-sm sm:text-[15px] leading-[1.75]"
                             :style="expanded ? '' : 'display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden;'">
                            {{ $profile->principal_welcome ?? "Assalamu’alaikum Warahmatullahi Wabarakatuh. Puji syukur ke hadirat Tuhan Yang Maha Esa atas segala rahmat dan karunia-Nya sehingga kita dapat berkumpul dalam keadaan sehat dan penuh kebahagiaan. Selamat datang dan terima kasih kepada seluruh Bapak/Ibu Guru, tenaga kependidikan, orang tua/wali siswa, serta seluruh peserta didik yang telah hadir dan mendukung kegiatan sekolah. Sebagai kepala sekolah, saya berharap seluruh warga sekolah dapat terus menjaga semangat belajar, kedisiplinan, kebersamaan, serta menciptakan lingkungan sekolah yang aman, nyaman, dan menyenangkan. Mari kita bersama-sama memberikan yang terbaik untuk kemajuan sekolah dan membentuk generasi yang berprestasi, berkarakter, serta memiliki akhlak yang baik. Wassalamu’alaikum warahmatullahi wabarakatuh." }}
                        </div>
                        <button type="button"
                                @click="expanded = !expanded"
                                class="inline-flex items-center gap-1.5 mt-3 text-xs sm:text-sm font-semibold text-[#1E56B8] hover:text-[#0B2A5B] transition-colors cursor-pointer">
                            <span x-text="expanded ? 'Tampilkan lebih sedikit' : 'Baca selengkapnya'">Baca selengkapnya</span>
                            <i class="fas text-[10px]" :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </button>
                    </div>

                    <div>
                        <a href="{{ route('public.profile') }}" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto bg-[#0B2A5B] hover:bg-[#103878] text-white px-5 py-3 rounded-xl font-semibold text-xs sm:text-sm shadow-sm transition-colors">
                            <span>Lihat Profil Lengkap Sekolah</span>
                            <i class="fas fa-arrow-right text-[10px] text-[#FFC21A]"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endif

<!-- ===== FOKUS PEMBINAAN & PROGRAM SEKOLAH ===== -->
<section class="py-12 sm:py-16 lg:py-20 bg-white border-b border-blue-100/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-10 gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8] mb-1.5">Pembiasaan &amp; Kurikulum</p>
                <h2 class="font-round text-2xl sm:text-3xl lg:text-[34px] font-bold text-[#0B2A5B] leading-[1.2] tracking-[-0.01em]">Fokus Pembinaan Peserta Didik</h2>
                <p class="text-slate-600 text-sm sm:text-[15px] mt-2 max-w-2xl leading-relaxed">Pembiasaan harian dan penguatan kurikulum di lingkungan sekolah.</p>
            </div>
            <a href="{{ route('public.programs.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] bg-[#EEF4FF] hover:bg-blue-100/70 border border-blue-100 px-4 py-2 rounded-full transition-colors self-start md:self-auto">
                <span>Seluruh Program Sekolah</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <div class="bg-[#F8FAFF] rounded-2xl p-5 sm:p-6 border border-blue-100/85">
                <span class="inline-flex items-center justify-center h-7 w-7 rounded-lg bg-[#FFFBEB] border border-[#F3DF99] text-xs font-bold text-[#0B2A5B] tabular-nums mb-3.5">01</span>
                <h3 class="font-round text-base sm:text-[17px] font-bold text-[#0B2A5B] mb-2">Budi Pekerti &amp; Budaya 5S</h3>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                    Pembiasaan doa bersama, sholat dhuha, serta budaya Senyum, Sapa, Salam, Sopan, dan Santun dalam keseharian.
                </p>
            </div>

            <div class="bg-[#F8FAFF] rounded-2xl p-5 sm:p-6 border border-blue-100/85">
                <span class="inline-flex items-center justify-center h-7 w-7 rounded-lg bg-[#FFFBEB] border border-[#F3DF99] text-xs font-bold text-[#0B2A5B] tabular-nums mb-3.5">02</span>
                <h3 class="font-round text-base sm:text-[17px] font-bold text-[#0B2A5B] mb-2">Gerakan Literasi &amp; Numerasi</h3>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                    Membaca 15 menit sebelum pelajaran, pojok baca di tiap kelas, dan penguatan dasar berhitung secara bertahap.
                </p>
            </div>

            <div class="bg-[#F8FAFF] rounded-2xl p-5 sm:p-6 border border-blue-100/85">
                <span class="inline-flex items-center justify-center h-7 w-7 rounded-lg bg-[#FFFBEB] border border-[#F3DF99] text-xs font-bold text-[#0B2A5B] tabular-nums mb-3.5">03</span>
                <h3 class="font-round text-base sm:text-[17px] font-bold text-[#0B2A5B] mb-2">Literasi Digital Dasar</h3>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                    Pengenalan perangkat komputer, etika berinternet sehat, dan pemanfaatan media belajar interaktif.
                </p>
            </div>

            <div class="bg-[#F8FAFF] rounded-2xl p-5 sm:p-6 border border-blue-100/85">
                <span class="inline-flex items-center justify-center h-7 w-7 rounded-lg bg-[#FFFBEB] border border-[#F3DF99] text-xs font-bold text-[#0B2A5B] tabular-nums mb-3.5">04</span>
                <h3 class="font-round text-base sm:text-[17px] font-bold text-[#0B2A5B] mb-2">Sekolah Ramah Anak &amp; Asri</h3>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                    Lingkungan belajar aman, bebas perundungan, serta pembiasaan menjaga kebersihan dan tanaman sekolah.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== BERITA & PENGUMUMAN ===== -->
<section class="py-12 sm:py-16 lg:py-20 bg-[#EEF4FF]/70 border-b border-blue-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-10 gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8] mb-1.5">Warta Terkini</p>
                <h2 class="font-round text-2xl sm:text-3xl lg:text-[34px] font-bold text-[#0B2A5B] leading-[1.2] tracking-[-0.01em]">Warta Sekolah &amp; Pengumuman</h2>
                <p class="text-slate-600 text-sm sm:text-[15px] mt-2 max-w-2xl leading-relaxed">Kabar kegiatan siswa, prestasi, dan pemberitahuan resmi sekolah.</p>
            </div>
            <a href="{{ route('public.articles.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] bg-white hover:bg-blue-50/70 border border-blue-200 px-4 py-2 rounded-full transition-colors self-start md:self-auto">
                <span>Semua Berita</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid lg:grid-cols-12 gap-6 lg:gap-8">

            <!-- Left: Articles (Col 8) -->
            <div class="lg:col-span-8 space-y-5 sm:space-y-6">
                @if($articles->count())
                    @php $mainArticle = $articles->first(); @endphp

                    <a href="{{ route('public.articles.show', $mainArticle->slug) }}" class="group block bg-white rounded-2xl border border-blue-100 overflow-hidden card-hover">
                        <div class="grid md:grid-cols-12">
                            <div class="md:col-span-6 aspect-video md:aspect-auto min-h-[220px] sm:min-h-[240px] bg-slate-100 overflow-hidden img-zoom">
                                @if($mainArticle->thumbnail)
                                    <img src="{{ asset('storage/' . $mainArticle->thumbnail) }}" alt="{{ $mainArticle->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full min-h-[220px] sm:min-h-[240px] bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-4xl">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="md:col-span-6 p-5 sm:p-6 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center gap-2.5 mb-2.5 text-xs">
                                        @if($mainArticle->category)
                                            <span class="font-semibold text-[#1E56B8]">
                                                {{ $mainArticle->category->name }}
                                            </span>
                                            <span class="text-slate-300">•</span>
                                        @endif
                                        <span class="text-slate-500">
                                            {{ $mainArticle->published_at ? $mainArticle->published_at->format('d M Y') : '-' }}
                                        </span>
                                    </div>
                                    <h3 class="font-round text-lg sm:text-xl font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors line-clamp-2 leading-snug mb-2.5">
                                        {{ $mainArticle->title }}
                                    </h3>
                                    <p class="text-slate-600 text-xs sm:text-sm line-clamp-3 leading-relaxed">
                                        {{ strip_tags($mainArticle->content) }}
                                    </p>
                                </div>
                                <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                    <span>{{ $mainArticle->views ?? 0 }} kali dibaca</span>
                                    <span class="font-semibold text-[#1E56B8] flex items-center gap-1">Baca Selengkapnya <i class="fas fa-arrow-right text-[10px]"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>

                    <div class="grid sm:grid-cols-2 gap-4 sm:gap-5">
                        @foreach($articles->skip(1)->take(2) as $article)
                            <a href="{{ route('public.articles.show', $article->slug) }}" class="group bg-white rounded-2xl border border-blue-100 p-4 sm:p-5 card-hover flex flex-col justify-between">
                                <div>
                                    <div class="aspect-video rounded-xl overflow-hidden bg-slate-100 mb-3.5 img-zoom">
                                        @if($article->thumbnail)
                                            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-2xl">
                                                <i class="fas fa-newspaper"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 mb-1.5 text-[11px]">
                                        @if($article->category)
                                            <span class="font-semibold text-[#1E56B8]">{{ $article->category->name }}</span>
                                            <span class="text-slate-300">•</span>
                                        @endif
                                        <span class="text-slate-500">{{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</span>
                                    </div>
                                    <h4 class="font-round font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors text-base leading-snug line-clamp-2">
                                        {{ $article->title }}
                                    </h4>
                                </div>
                                <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                    <span>{{ $article->views }} dibaca</span>
                                    <span class="font-semibold text-[#1E56B8]">Baca &rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-2xl p-10 text-center border border-blue-100">
                        <i class="fas fa-newspaper text-slate-300 text-2xl mb-2"></i>
                        <p class="text-slate-500 text-sm">Belum ada berita terbaru yang dipublikasikan.</p>
                    </div>
                @endif
            </div>

            <!-- Right: Banner PPDB Halus & Papan Pengumuman (Col 4) -->
            <div class="lg:col-span-4 space-y-5 sm:space-y-6">

                <!-- Banner PPDB (Halus, Terstruktur, Nyaman di Mobile & Desktop) -->
                <div class="bg-[#FFFBEB] rounded-2xl p-5 sm:p-6 border border-[#F3DF99]/90 shadow-[0_10px_28px_-14px_rgba(11,42,91,0.08)]">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8]">PPDB Online</span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $isPpdbReady ? 'bg-emerald-100 text-emerald-800 border border-emerald-200/80' : 'bg-[#EEF4FF] text-[#1E56B8]' }}">
                            @if($isPpdbReady)
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                            @endif
                            {{ $isPpdbReady ? 'Dibuka' : 'Segera' }}
                        </span>
                    </div>
                    <h3 class="font-round text-xl font-bold text-[#0B2A5B] mb-2">{{ $isPpdbReady ? 'Penerimaan Siswa Baru' : 'Informasi PPDB Online' }}</h3>
                    <p class="text-slate-600 text-xs sm:text-[13px] leading-relaxed mb-5">
                        {{ $isPpdbReady ? 'Pendaftaran peserta didik baru SDN 2 Karangsari dibuka secara daring. Proses mudah, transparan, dan bebas biaya.' : 'Pantau jadwal gelombang pendaftaran dan persyaratan berkas masuk SDN 2 Karangsari.' }}
                    </p>
                    <div class="flex flex-col gap-2.5">
                        <a href="{{ route('public.ppdb.landing') }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#103878] text-white py-3 px-4 rounded-xl font-semibold text-xs sm:text-sm shadow-sm transition-colors">
                            <span>{{ $isPpdbReady ? 'Daftar Sekarang' : 'Lihat Informasi PPDB' }}</span>
                            <i class="fas fa-arrow-right text-[10px] text-[#FFC21A]"></i>
                        </a>
                        @if($isPpdbReady)
                            <a href="{{ route('public.ppdb.check-status') }}" class="w-full text-center bg-white hover:bg-[#EEF4FF]/70 border border-blue-200 text-[#0B2A5B] py-2.5 px-4 rounded-xl font-semibold text-xs transition-colors">
                                Cek Status Registrasi &rarr;
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Papan Pengumuman -->
                <div class="bg-white rounded-2xl border border-blue-100 p-5 sm:p-6">
                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-1">
                        <h3 class="font-round font-bold text-[#0B2A5B] text-base">Papan Pengumuman</h3>
                        <a href="{{ route('public.announcements.index') }}" class="text-xs font-semibold text-[#1E56B8] hover:underline">
                            Semua &rarr;
                        </a>
                    </div>

                    @if($announcements->count())
                        <div class="divide-y divide-slate-100">
                            @foreach($announcements->take(3) as $ann)
                                <div class="py-3.5 first:pt-2.5 last:pb-0">
                                    <span class="text-[11px] font-semibold text-[#1E56B8] block mb-0.5">
                                        {{ $ann->published_at ? $ann->published_at->format('d M Y') : '-' }}
                                    </span>
                                    <h4 class="text-xs sm:text-[13px] font-bold text-[#0B2A5B] line-clamp-1">
                                        {{ $ann->title }}
                                    </h4>
                                    <p class="text-xs text-slate-600 mt-0.5 line-clamp-2 leading-relaxed">
                                        {{ strip_tags($ann->content) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-6 text-center text-slate-400 text-xs">
                            Tidak ada pengumuman baru saat ini.
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
</section>

<!-- ===== FASILITAS SEKOLAH ===== -->
<section class="py-12 sm:py-16 lg:py-20 bg-white border-b border-blue-100/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-10 gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8] mb-1.5">Sarana Prasarana</p>
                <h2 class="font-round text-2xl sm:text-3xl lg:text-[34px] font-bold text-[#0B2A5B] leading-[1.2] tracking-[-0.01em]">Sarana &amp; Fasilitas Belajar</h2>
                <p class="text-slate-600 text-sm sm:text-[15px] mt-2 max-w-2xl leading-relaxed">Fasilitas pendukung kegiatan belajar mengajar di SDN 2 Karangsari.</p>
            </div>
            <a href="{{ route('public.facilities.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] bg-[#EEF4FF] hover:bg-blue-100/70 border border-blue-100 px-4 py-2 rounded-full transition-colors self-start md:self-auto">
                <span>Seluruh Fasilitas</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($facilities->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                @foreach($facilities as $fac)
                    <div class="group bg-white rounded-2xl border border-blue-100 overflow-hidden card-hover shadow-[0_8px_24px_-14px_rgba(11,42,91,0.1)]">
                        <div class="aspect-[4/3] bg-slate-100 overflow-hidden img-zoom relative">
                            @if($fac->image)
                                <img src="{{ asset('storage/' . $fac->image) }}" alt="{{ $fac->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-2xl">
                                    <i class="fas fa-school"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-4 sm:p-5">
                            <h4 class="font-round font-bold text-[#0B2A5B] text-base line-clamp-1">
                                {{ $fac->name }}
                            </h4>
                            <p class="text-xs text-slate-600 mt-1.5 line-clamp-2 leading-relaxed">
                                {{ $fac->description ?? 'Fasilitas memadai dan terawat untuk kenyamanan belajar siswa.' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="grid sm:grid-cols-3 gap-4 sm:gap-5">
                <div class="p-5 sm:p-6 rounded-2xl bg-[#F8FAFF] border border-blue-100/85">
                    <div class="h-9 w-9 rounded-xl bg-[#FFFBEB] border border-[#F3DF99] text-[#B47B00] flex items-center justify-center text-sm mb-3.5">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <h4 class="font-round font-bold text-[#0B2A5B] text-base">Laboratorium Komputer</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Unit komputer untuk pembelajaran literasi digital dan asesmen berbasis komputer.</p>
                </div>
                <div class="p-5 sm:p-6 rounded-2xl bg-[#F8FAFF] border border-blue-100/85">
                    <div class="h-9 w-9 rounded-xl bg-[#EEF4FF] border border-blue-100 text-[#1E56B8] flex items-center justify-center text-sm mb-3.5">
                        <i class="fas fa-book"></i>
                    </div>
                    <h4 class="font-round font-bold text-[#0B2A5B] text-base">Perpustakaan Sekolah</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Koleksi buku bacaan dan referensi pelajaran untuk mendukung minat baca siswa.</p>
                </div>
                <div class="p-5 sm:p-6 rounded-2xl bg-[#F8FAFF] border border-blue-100/85">
                    <div class="h-9 w-9 rounded-xl bg-[#FFFBEB] border border-[#F3DF99] text-[#B47B00] flex items-center justify-center text-sm mb-3.5">
                        <i class="fas fa-futbol"></i>
                    </div>
                    <h4 class="font-round font-bold text-[#0B2A5B] text-base">Lapangan Serbaguna</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Area luar ruangan untuk kegiatan upacara bendera, olahraga, dan senam bersama.</p>
                </div>
            </div>
        @endif

    </div>
</section>

<!-- ===== EKSTRAKURIKULER ===== -->
<section class="py-12 sm:py-16 lg:py-20 bg-[#EEF4FF]/70 border-b border-blue-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-10 gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8] mb-1.5">Minat &amp; Bakat</p>
                <h2 class="font-round text-2xl sm:text-3xl lg:text-[34px] font-bold text-[#0B2A5B] leading-[1.2] tracking-[-0.01em]">Kegiatan Ekstrakurikuler</h2>
                <p class="text-slate-600 text-sm sm:text-[15px] mt-2 max-w-2xl leading-relaxed">Kegiatan pengembangan minat, bakat, dan kemandirian siswa di luar jam kelas.</p>
            </div>
            <a href="{{ route('public.extracurriculars.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] bg-white hover:bg-blue-50/70 border border-blue-200 px-4 py-2 rounded-full transition-colors self-start md:self-auto">
                <span>Semua Ekstrakurikuler</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($extracurriculars->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @foreach($extracurriculars as $eks)
                    <div class="group bg-white rounded-2xl border border-blue-100 overflow-hidden card-hover flex flex-col justify-between shadow-[0_8px_24px_-14px_rgba(11,42,91,0.1)]">
                        <div>
                            <div class="aspect-video overflow-hidden bg-slate-100 img-zoom">
                                @if($eks->image)
                                    <img src="{{ asset('storage/' . $eks->image) }}" alt="{{ $eks->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-2xl">
                                        <i class="fas fa-people-group"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-5">
                                <h4 class="font-round text-base font-bold text-[#0B2A5B] mb-1.5">
                                    {{ $eks->name }}
                                </h4>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $eks->description ?? 'Pengembangan bakat dan potensi diri peserta didik secara terarah.' }}
                                </p>
                            </div>
                        </div>
                        <div class="px-5 py-3.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs text-slate-500">
                            @if($eks->schedule)
                                <span class="text-[#1E56B8] font-semibold">{{ $eks->schedule }}</span>
                            @else
                                <span>Jadwal berkala</span>
                            @endif
                            @if($eks->coach)
                                <span class="text-slate-700 font-medium truncate max-w-[140px]">{{ $eks->coach }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-blue-100 text-center py-10 text-slate-500 text-sm">
                <p>Data kegiatan ekstrakurikuler sedang diperbarui.</p>
            </div>
        @endif

    </div>
</section>

<!-- ===== GALERI DOKUMENTASI ===== -->
<section class="py-12 sm:py-16 lg:py-20 bg-white border-b border-blue-100/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-10 gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8] mb-1.5">Dokumentasi</p>
                <h2 class="font-round text-2xl sm:text-3xl lg:text-[34px] font-bold text-[#0B2A5B] leading-[1.2] tracking-[-0.01em]">Galeri Kegiatan Sekolah</h2>
                <p class="text-slate-600 text-sm sm:text-[15px] mt-2 max-w-2xl leading-relaxed">Dokumentasi aktivitas pembelajaran, perlombaan, dan kegiatan warga sekolah.</p>
            </div>
            <a href="{{ route('public.galleries.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] bg-[#EEF4FF] hover:bg-blue-100/70 border border-blue-100 px-4 py-2 rounded-full transition-colors self-start md:self-auto">
                <span>Buka Semua Galeri</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($galleries->count())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5 sm:gap-4">
                @foreach($galleries as $gal)
                    <a href="{{ route('public.galleries.show', $gal->id) }}" class="group block bg-white p-2 pb-3 rounded-2xl border border-blue-100 card-hover shadow-[0_8px_20px_-12px_rgba(11,42,91,0.1)]">
                        <div class="aspect-square rounded-xl bg-slate-100 overflow-hidden img-zoom relative">
                            @if($gal->cover_image)
                                <img src="{{ asset('storage/' . $gal->cover_image) }}" alt="{{ $gal->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-xl">
                                    <i class="fas fa-images"></i>
                                </div>
                            @endif
                            <span class="absolute top-2 right-2 bg-white/90 backdrop-blur-md border border-white rounded-full px-2 py-0.5 text-[10px] font-bold text-[#0B2A5B] shadow-sm">
                                {{ $gal->photos_count ?? 0 }}
                            </span>
                        </div>
                        <div class="pt-2.5 px-1">
                            <p class="font-round text-xs font-bold text-[#0B2A5B] line-clamp-1 group-hover:text-[#1E56B8] transition-colors">{{ $gal->title }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-[#F8FAFF] rounded-2xl p-10 text-center border border-blue-100">
                <i class="fas fa-images text-slate-300 text-2xl mb-2"></i>
                <p class="text-slate-500 text-sm">Dokumentasi kegiatan sekolah akan segera ditambahkan.</p>
            </div>
        @endif

    </div>
</section>

<!-- ===== CLOSING INFO BAND (Banner PPDB & Layanan Orang Tua) ===== -->
<section class="py-12 sm:py-16 bg-[#EEF4FF]/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-blue-100 p-6 sm:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-[0_14px_34px_-16px_rgba(11,42,91,0.1)]">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#1E56B8] mb-1.5">
                    Penerimaan Siswa Baru &amp; Layanan Orang Tua
                </p>
                <h2 class="font-round text-xl sm:text-2xl lg:text-[26px] font-bold text-[#0B2A5B] leading-snug mb-2">
                    Butuh Informasi Pendaftaran atau Kunjungan Sekolah?
                </h2>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Orang tua atau wali calon peserta didik dapat mengakses informasi PPDB secara daring maupun menghubungi tata usaha pada jam kerja sekolah.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 flex-shrink-0 w-full lg:w-auto">
                <a href="{{ route('public.ppdb.landing') }}" class="inline-flex items-center justify-center gap-2 bg-[#FFC21A] hover:bg-[#f0b40e] text-[#0B2A5B] font-bold px-6 py-3.5 rounded-xl text-sm shadow-sm transition-colors">
                    <span>PPDB Online</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
                <a href="{{ route('public.contact.index') }}" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-[#EEF4FF]/70 border border-blue-200 text-[#0B2A5B] font-semibold px-5 py-3.5 rounded-xl text-sm transition-colors">
                    <span>Hubungi Sekolah</span>
                </a>
            </div>
        </div>
    </div>
</section>

@if($homepageSetting->hasHeroVideo())
<!-- ===== MODAL PEMUTAR VIDEO PROFIL ===== -->
<div x-show="videoModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-[9999] overflow-y-auto flex items-center justify-center p-4 sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-labelledby="home-video-modal-title">
    <div x-show="videoModalOpen"
         x-transition.opacity
         @click="closeVideoModal()"
         class="fixed inset-0 bg-[#0B2A5B]/80"></div>

    <div x-show="videoModalOpen"
         x-transition
         @click.stop
         class="relative z-10 w-full max-w-4xl bg-slate-950 rounded-2xl overflow-hidden shadow-2xl border border-white/15">

        <div class="flex items-center justify-between gap-3 px-5 py-3.5 bg-[#0B2A5B] border-b border-white/10">
            <div class="min-w-0">
                <h3 id="home-video-modal-title" class="text-white text-sm font-bold truncate">
                    Video Profil Resmi {{ $profile->name }}
                </h3>
            </div>
            <button type="button"
                    @click="closeVideoModal()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition cursor-pointer"
                    aria-label="Tutup Video">
                <i class="fas fa-times"></i>
                <span>Tutup</span>
            </button>
        </div>

        <div class="relative w-full aspect-video bg-black">
            @if($homepageSetting->hasUploadedHeroVideo())
                <video x-ref="homeHeroVideo"
                       controls
                       playsinline
                       preload="metadata"
                       poster="{{ $homepageSetting->hero_image_url }}"
                       class="w-full h-full object-contain bg-black">
                    <source src="{{ $homepageSetting->hero_video_file_url }}" type="video/mp4">
                    Browser Anda tidak mendukung pemutar video.
                </video>
            @elseif($homepageSetting->hero_video_embed_url)
                <template x-if="videoModalOpen">
                    <iframe src="{{ $homepageSetting->hero_video_embed_url }}"
                            title="Video Profil Resmi {{ $profile->name }}"
                            class="w-full h-full"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                </template>
            @endif
        </div>
    </div>
</div>
@endif

</div>
@endsection
