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

    // Pengaturan Hero Beranda:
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

<!-- ===== HERO SECTION ===== -->
<section class="relative overflow-hidden bg-gradient-to-b from-white via-amber-50/20 to-[#f8fafd] text-slate-800 pt-8 sm:pt-14 pb-16 sm:pb-20">
    <!-- Subtle Ambient Glow -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[640px] h-[280px] bg-gradient-to-b from-blue-100/50 to-amber-100/30 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full py-2 sm:py-4">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- Left: Hero Headline, Subtitle, CTA & Unified Statistics (Col 7) -->
            <div class="lg:col-span-7" data-aos="fade-right" data-aos-duration="800">
                
                <!-- Tagline Pill -->
                @if(!empty($homepageSetting->hero_tagline))
                <div class="inline-flex items-center gap-2 bg-amber-50 border border-amber-200/80 px-3.5 py-1.5 rounded-full text-xs font-bold text-amber-900 mb-5">
                    <i class="fas fa-star text-amber-500 text-[11px]"></i>
                    <span>{{ $homepageSetting->hero_tagline }}</span>
                </div>
                @endif

                <!-- Main Headline -->
                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-black leading-[1.2] tracking-tight mb-5 text-slate-900">
                    {!! nl2br(e($homepageSetting->hero_title ?: "Mendidik dengan Hati,\nMencetak Generasi")) !!}
                    @if(!empty($homepageSetting->hero_title_highlight))
                        <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700">
                            {{ $homepageSetting->hero_title_highlight }}
                        </span>
                    @endif
                </h1>

                <!-- Vision Subtitle -->
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-7 max-w-xl">
                    {{ $homepageSetting->hero_description ?: ($profile->vision ?? 'Mewujudkan ekosistem sekolah ramah anak yang berkarakter, berakhlak mulia, berwawasan lingkungan, serta berdaya saing tinggi berdasarkan iman dan taqwa.') }}
                </p>

                <!-- Action CTA Buttons -->
                <div class="flex flex-wrap items-center gap-3 mb-7">
                    @php
                        $primaryCtaUrl = $homepageSetting->hero_cta_primary_url ?: route('public.profile');
                    @endphp
                    <a href="{{ $primaryCtaUrl }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-800 hover:from-blue-600 hover:to-indigo-700 text-white font-bold h-11 px-6 rounded-full text-sm shadow-md shadow-blue-700/20 hover:shadow-lg transition-all duration-200">
                        <span>{{ $homepageSetting->hero_cta_primary_text ?: 'Profil Lengkap Sekolah' }}</span>
                        <i class="fas fa-arrow-right text-xs text-blue-200"></i>
                    </a>

                    <a href="{{ route('public.ppdb.landing') }}" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-800 hover:text-blue-700 font-bold h-11 px-5 rounded-full text-sm border border-slate-200 hover:border-blue-300 shadow-sm transition-all duration-200">
                        <i class="fas fa-user-plus text-amber-500 text-xs"></i>
                        <span>Informasi PPDB Online</span>
                    </a>
                </div>

                @if($homepageSetting->hasHeroVideo())
                <div class="flex items-center gap-2 mb-7 text-xs text-slate-500 font-medium">
                    <i class="fas fa-play-circle text-blue-600"></i>
                    <span>Ingin melihat suasana sekolah?</span>
                    <button type="button"
                            @click="openVideoModal()"
                            class="text-blue-700 hover:text-blue-800 font-bold underline decoration-blue-300 hover:decoration-blue-600 underline-offset-2 transition cursor-pointer">
                        Putar Video Profil
                    </button>
                </div>
                @endif

                <!-- Unified Clean Statistics Bar (4 balanced items, no heavy stacked banners) -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-6 border-t border-slate-200/80">
                    <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 flex items-center gap-3 shadow-sm">
                        <div class="h-9 w-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm flex-shrink-0">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-black text-slate-900 leading-tight truncate">Bebas SPP</div>
                            <div class="text-[11px] text-slate-500 font-medium truncate">Dana BOS Resmi</div>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 flex items-center gap-3 shadow-sm">
                        <div class="h-9 w-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-sm flex-shrink-0">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-base font-black text-slate-900 leading-tight">{{ \App\Models\Student::count() ?: 171 }}</div>
                            <div class="text-[11px] text-slate-500 font-medium truncate">Siswa Aktif</div>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 flex items-center gap-3 shadow-sm">
                        <div class="h-9 w-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm flex-shrink-0">
                            <i class="fas fa-chalkboard-user"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-base font-black text-slate-900 leading-tight">{{ \App\Models\Teacher::count() ?: 9 }}</div>
                            <div class="text-[11px] text-slate-500 font-medium truncate">Guru &amp; Tendik</div>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 flex items-center gap-3 shadow-sm">
                        <div class="h-9 w-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm flex-shrink-0">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-base font-black text-slate-900 leading-tight">{{ $profile->accreditation ?? 'B' }}</div>
                            <div class="text-[11px] text-slate-500 font-medium truncate">Akreditasi BAN</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right: Clean Hero Visual + Slim PPDB Strip (Col 5) -->
            <div class="lg:col-span-5 relative mt-4 lg:mt-0" data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">
                <div class="relative mx-auto max-w-md lg:max-w-none w-full space-y-3.5">

                    @if($heroLayoutMode === 'photo')
                        <!-- Photo Frame (clean, max 1 subtle badge) -->
                        <div class="relative w-full aspect-[4/3] rounded-3xl overflow-hidden shadow-xl shadow-slate-900/10 border-4 border-white bg-slate-100 group">
                            <img src="{{ $homepageSetting->hero_image_url }}" 
                                 alt="{{ $homepageSetting->hero_image_alt ?: 'Kebersamaan Guru dan Murid SDN 2 Karangsari' }}" 
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                                 loading="eager">

                            @if(!empty($homepageSetting->hero_badge_text))
                            <div class="absolute top-3.5 right-3.5 bg-white/95 px-3 py-1.5 rounded-full border border-amber-200/80 shadow-sm flex items-center gap-1.5 text-xs font-bold text-amber-900 z-10">
                                <i class="fas fa-star text-amber-500 text-[11px]"></i>
                                <span>{{ $homepageSetting->hero_badge_text }}</span>
                            </div>
                            @endif
                        </div>

                        <!-- Slim PPDB Strip under Photo -->
                        <a href="{{ route('public.ppdb.landing') }}" class="group flex items-center justify-between gap-3 bg-white hover:bg-blue-50/40 px-4 py-3.5 rounded-2xl border border-slate-200/80 hover:border-blue-300 shadow-sm transition-all duration-200">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="h-9 w-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ $isPpdbReady ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    <i class="fas {{ $isPpdbReady ? 'fa-bullhorn' : 'fa-calendar-check' }} text-sm"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="text-xs font-bold text-slate-900 truncate">
                                        PPDB {{ $isPpdbReady && $currentWave ? $currentWave->name : date('Y') . '/' . (date('Y') + 1) }}
                                    </div>
                                    <div class="text-[11px] font-medium {{ $isPpdbReady ? 'text-emerald-700' : 'text-amber-700' }} truncate">
                                        {{ $isPpdbReady ? 'Pendaftaran Dibuka • Daftar Online' : 'Persiapan Gelombang • Cek Jadwal' }}
                                    </div>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 flex-shrink-0">
                                <span>{{ $isPpdbReady ? 'Daftar' : 'Lihat' }}</span>
                                <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </a>
                    @else
                        <!-- Clean PPDB Fallback Card (no extra filler cards) -->
                        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-xl shadow-slate-900/5">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 mb-4">
                                <i class="fas fa-graduation-cap text-amber-600"></i>
                                <span>Penerimaan Peserta Didik Baru</span>
                            </div>
                            
                            <h3 class="text-2xl font-black text-slate-900 tracking-tight mb-2">
                                PPDB Online SDN 2 Karangsari
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed mb-5">
                                Daftarkan putra-putri tercinta dengan proses yang transparan, mudah, dan bebas biaya pendaftaran.
                            </p>

                            <div class="space-y-2.5 mb-6">
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                    <i class="fas fa-check-circle text-emerald-600"></i>
                                    <span class="text-xs sm:text-sm font-semibold text-slate-800">100% Bebas Biaya Pendaftaran &amp; SPP</span>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                    <i class="fas fa-book-open text-blue-600"></i>
                                    <span class="text-xs sm:text-sm font-semibold text-slate-800">Fasilitas Buku &amp; Kurikulum Merdeka</span>
                                </div>
                            </div>

                            <a href="{{ route('public.ppdb.landing') }}" class="inline-flex items-center justify-center gap-2 w-full bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-800 hover:from-blue-600 text-white font-bold py-3 px-6 rounded-xl text-sm shadow-md transition">
                                <span>Akses Portal PPDB Online</span>
                                <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===== 3 KEUNGGULAN UTAMA SEKOLAH ===== -->
<section class="py-14 sm:py-16 bg-white border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-aos="fade-up">
            
            <!-- Kartu 1 -->
            <div class="bg-slate-50/70 rounded-2xl p-6 border border-slate-200/70 hover:border-blue-300 transition-colors">
                <div class="h-11 w-11 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-lg mb-4">
                    <i class="fas fa-hands-praying"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-lg tracking-tight mb-2">
                    Karakter Budi Pekerti &amp; 5S
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Pembiasaan doa bersama, sholat dhuha, serta budaya Senyum, Sapa, Salam, Sopan, dan Santun setiap hari.
                </p>
            </div>

            <!-- Kartu 2 -->
            <div class="bg-slate-50/70 rounded-2xl p-6 border border-slate-200/70 hover:border-indigo-300 transition-colors">
                <div class="h-11 w-11 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-lg mb-4">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-lg tracking-tight mb-2">
                    Literasi Digital &amp; Komputasi
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Laboratorium komputer interaktif dan pengenalan literasi digital dasar guna membekali siswa di era teknologi.
                </p>
            </div>

            <!-- Kartu 3 -->
            <div class="bg-slate-50/70 rounded-2xl p-6 border border-slate-200/70 hover:border-emerald-300 transition-colors">
                <div class="h-11 w-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg mb-4">
                    <i class="fas fa-shield-heart"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-lg tracking-tight mb-2">
                    Sekolah Ramah Anak &amp; Asri
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Ekosistem belajar aman, nyaman, bebas perundungan (anti-bullying), serta lingkungan hijau berbasis Adiwiyata.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- ===== GERBANG LAYANAN & INFORMASI CEPAT (COMPACT 6-GRID) ===== -->
<section class="py-14 sm:py-16 bg-[#f8fafd]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-10" data-aos="fade-up">
            <span class="text-xs font-bold uppercase tracking-widest text-blue-600 block mb-2">
                Layanan Sekolah
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Gerbang Informasi &amp; Akses Cepat</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">Akses mudah seluruh fasilitas, kurikulum, transparansi, dan layanan kependidikan</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
            
            <!-- Service 1 -->
            <a href="{{ route('public.ppdb.landing') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-blue-400 hover:shadow-md transition-all flex items-start gap-4" data-aos="fade-up" data-aos-delay="0">
                <div class="h-11 w-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-700 transition mb-1">PPDB Online Mandiri</h3>
                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                        {{ $isPpdbReady ? 'Pendaftaran siswa baru, cek status seleksi, dan cetak kartu secara daring.' : 'Informasi jadwal gelombang, alur seleksi, dan syarat pendaftaran.' }}
                    </p>
                </div>
            </a>

            <!-- Service 2 -->
            <a href="{{ route('public.curriculums.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-blue-400 hover:shadow-md transition-all flex items-start gap-4" data-aos="fade-up" data-aos-delay="50">
                <div class="h-11 w-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-700 transition mb-1">Kurikulum Merdeka</h3>
                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                        Struktur pembelajaran adaptif fokus pada literasi, numerasi, dan proyek P5.
                    </p>
                </div>
            </a>

            <!-- Service 3 -->
            <a href="{{ route('public.finances.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-teal-400 hover:shadow-md transition-all flex items-start gap-4" data-aos="fade-up" data-aos-delay="100">
                <div class="h-11 w-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg flex-shrink-0 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-teal-700 transition mb-1">Transparansi Dana BOS</h3>
                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                        Pelaporan penerimaan dan realisasi anggaran operasional sekolah secara terbuka.
                    </p>
                </div>
            </a>

            <!-- Service 4 -->
            <a href="{{ route('public.teachers.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-indigo-400 hover:shadow-md transition-all flex items-start gap-4" data-aos="fade-up" data-aos-delay="150">
                <div class="h-11 w-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg flex-shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-indigo-700 transition mb-1">Guru &amp; Tenaga Staf</h3>
                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                        Profil tenaga pendidik profesional, tersertifikasi, dan berdedikasi.
                    </p>
                </div>
            </a>

            <!-- Service 5 -->
            <a href="{{ route('public.extracurriculars.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-purple-400 hover:shadow-md transition-all flex items-start gap-4" data-aos="fade-up" data-aos-delay="200">
                <div class="h-11 w-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg flex-shrink-0 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                    <i class="fas fa-shapes"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-purple-700 transition mb-1">Ekstrakurikuler</h3>
                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                        Wadah bakat dan minat: Pramuka, seni tari, olahraga, keagamaan, dan sains.
                    </p>
                </div>
            </a>

            <!-- Service 6 -->
            <a href="{{ route('public.facilities.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-blue-400 hover:shadow-md transition-all flex items-start gap-4" data-aos="fade-up" data-aos-delay="250">
                <div class="h-11 w-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-building"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-700 transition mb-1">Sarana &amp; Fasilitas</h3>
                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                        Ruang kelas nyaman, laboratorium komputer, perpustakaan tematik, dan UKS.
                    </p>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- ===== SAMBUTAN KEPALA SEKOLAH ===== -->
@if($profile->principal_welcome || $profile->principal_name)
<section class="py-14 sm:py-16 bg-white border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-50/60 rounded-3xl border border-slate-200/80 p-6 sm:p-10 lg:p-12" data-aos="fade-up">
            
            <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Foto Kepala Sekolah -->
                <div class="lg:col-span-4 flex flex-col items-center text-center">
                    <div class="relative w-full max-w-[260px] sm:max-w-[300px] lg:max-w-full aspect-[3/4] max-h-[420px] rounded-2xl overflow-hidden shadow-md border-4 border-white bg-slate-100">
                        @if($profile->principal_photo)
                            <img src="{{ asset('storage/' . $profile->principal_photo) }}" alt="{{ $profile->principal_name ?? 'Kepala SDN 2 Karangsari' }}" class="w-full h-full object-cover object-top">
                        @else
                            <img src="{{ asset('storage/school/principal_official.jpg') }}" alt="{{ $profile->principal_name ?? 'Prastono Santoso, S.Pd.' }}" class="w-full h-full object-cover object-top">
                        @endif
                    </div>

                    <div class="mt-4 text-center">
                        <h4 class="font-extrabold text-slate-900 text-lg sm:text-xl tracking-tight leading-snug">
                            {{ $profile->principal_name ?? 'Prastono Santoso, S.Pd.' }}
                        </h4>
                        <p class="text-xs font-bold text-blue-700 uppercase tracking-wider mt-1">
                            Kepala SDN 2 Karangsari
                        </p>
                    </div>
                </div>

                <!-- Pesan Sambutan -->
                <div class="lg:col-span-8 flex flex-col justify-center">
                    <span class="text-xs font-bold uppercase tracking-widest text-blue-600 block mb-2">
                        Sambutan Kepala Sekolah
                    </span>
                    
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 leading-tight mb-4 tracking-tight">
                        Menyiapkan Generasi Emas yang Berbudi Pekerti, Cerdas, dan Bahagia
                    </h2>

                    <p class="text-base sm:text-lg font-semibold text-slate-800 leading-snug mb-4">
                        “Mari kita bersama-sama memberikan yang terbaik untuk kemajuan sekolah dan membentuk generasi yang berprestasi, berkarakter, serta berakhlak mulia.”
                    </p>

                    <div x-data="{ expanded: false }" class="mb-6">
                        <div class="text-slate-600 text-sm sm:text-base leading-relaxed transition-all duration-300"
                             :style="expanded ? '' : 'display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden;'">
                            {{ $profile->principal_welcome ?? "Assalamu’alaikum Warahmatullahi Wabarakatuh. Puji syukur ke hadirat Tuhan Yang Maha Esa atas segala rahmat dan karunia-Nya sehingga kita dapat berkumpul dalam keadaan sehat dan penuh kebahagiaan. Selamat datang dan terima kasih kepada seluruh Bapak/Ibu Guru, tenaga kependidikan, orang tua/wali siswa, serta seluruh peserta didik yang telah hadir dan mendukung kegiatan sekolah. Sebagai kepala sekolah, saya berharap seluruh warga sekolah dapat terus menjaga semangat belajar, kedisiplinan, kebersamaan, serta menciptakan lingkungan sekolah yang aman, nyaman, dan menyenangkan. Mari kita bersama-sama memberikan yang terbaik untuk kemajuan sekolah dan membentuk generasi yang berprestasi, berkarakter, serta memiliki akhlak yang baik. Wassalamu’alaikum warahmatullahi wabarakatuh." }}
                        </div>
                        <button type="button" 
                                @click="expanded = !expanded" 
                                class="inline-flex items-center gap-1.5 mt-2 text-xs sm:text-sm font-bold text-blue-600 hover:text-blue-800 transition focus:outline-none">
                            <span x-text="expanded ? 'Tampilkan lebih sedikit' : 'Baca selengkapnya'">Baca selengkapnya</span>
                            <i class="fas text-[10px]" :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </button>
                    </div>

                    <div>
                        <a href="{{ route('public.profile') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl font-bold text-xs sm:text-sm shadow-sm transition">
                            <span>Baca Profil Lengkap Sekolah</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endif

<!-- ===== 4 PILAR PROGRAM UNGGULAN ===== -->
<section class="py-14 sm:py-16 bg-[#f8fafd] border-y border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-10" data-aos="fade-up">
            <span class="text-xs font-bold uppercase tracking-widest text-blue-600 block mb-2">
                Program Unggulan
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">4 Pilar Keunggulan Sekolah</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">Fondasi kurikulum dan pembiasaan positif untuk membentuk karakter dan potensi anak</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            
            <!-- Pillar 1 -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-indigo-300 transition-colors" data-aos="fade-up" data-aos-delay="0">
                <div class="h-10 w-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg mb-4">
                    <i class="fas fa-flag"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1.5">Profil Pelajar Pancasila (P5)</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Penguatan 6 dimensi karakter: Beriman, Mandiri, Gotong Royong, Berkebhinekaan Global, Bernalar Kritis, dan Kreatif.
                </p>
            </div>

            <!-- Pillar 2 -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-blue-300 transition-colors" data-aos="fade-up" data-aos-delay="50">
                <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg mb-4">
                    <i class="fas fa-book-reader"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1.5">Gerakan Literasi &amp; Numerasi</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Membaca 15 menit setiap pagi, pojok baca tematik tiap kelas, serta penulisan karya anak untuk belajar aktif.
                </p>
            </div>

            <!-- Pillar 3 -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-purple-300 transition-colors" data-aos="fade-up" data-aos-delay="100">
                <div class="h-10 w-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg mb-4">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1.5">Digital Literacy &amp; Komputasi</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Laboratorium komputer interaktif, etika berinternet sehat, serta pembelajaran berbasis teknologi ramah anak.
                </p>
            </div>

            <!-- Pillar 4 -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 hover:border-emerald-300 transition-colors" data-aos="fade-up" data-aos-delay="150">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-4">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1.5">Adiwiyata &amp; Peduli Alam</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Pembiasaan pemilahan sampah, penanaman apotek hidup sekolah, serta gerakan menjaga kebersihan lingkungan.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- ===== BERITA & PENGUMUMAN ===== -->
<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-blue-600 block mb-2">
                    Kabar Terkini
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Berita, Informasi, &amp; Pengumuman</h2>
                <p class="text-slate-600 text-sm sm:text-base mt-1.5">Kabar aktual seputar aktivitas kependidikan, prestasi, dan agenda sekolah</p>
            </div>
            <a href="{{ route('public.articles.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-blue-700 hover:text-blue-800 bg-slate-50 border border-slate-200 px-4 py-2 rounded-full transition self-start md:self-auto">
                <span>Lihat Semua Berita</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid lg:grid-cols-12 gap-8">
            
            <!-- Left: Articles Section (Col 8) -->
            <div class="lg:col-span-8 space-y-5">
                @if($articles->count())
                    @php $mainArticle = $articles->first(); @endphp
                    
                    <!-- Main Featured Article -->
                    <a href="{{ route('public.articles.show', $mainArticle->slug) }}" class="group block bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:shadow-lg transition-all" data-aos="fade-up">
                        <div class="grid md:grid-cols-12">
                            <div class="md:col-span-6 aspect-video md:aspect-auto min-h-[240px] bg-slate-100 overflow-hidden img-zoom">
                                @if($mainArticle->thumbnail)
                                    <img src="{{ asset('storage/' . $mainArticle->thumbnail) }}" alt="{{ $mainArticle->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full min-h-[240px] bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white text-4xl">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="md:col-span-6 p-6 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center gap-2.5 mb-2.5">
                                        @if($mainArticle->category)
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                                {{ $mainArticle->category->name }}
                                            </span>
                                        @endif
                                        <span class="text-xs text-slate-400 font-medium">
                                            {{ $mainArticle->published_at ? $mainArticle->published_at->format('d M Y') : '-' }}
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors line-clamp-2 leading-snug mb-2.5">
                                        {{ $mainArticle->title }}
                                    </h3>
                                    <p class="text-slate-600 text-xs sm:text-sm line-clamp-3 leading-relaxed">
                                        {{ strip_tags($mainArticle->content) }}
                                    </p>
                                </div>
                                <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-medium">
                                    <span>{{ $mainArticle->views ?? 0 }} dibaca</span>
                                    <span class="font-bold text-blue-600 flex items-center gap-1">Baca Selengkapnya <i class="fas fa-arrow-right text-[10px]"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>

                    <!-- Sub Articles Grid (2 cols) -->
                    <div class="grid sm:grid-cols-2 gap-5">
                        @foreach($articles->skip(1)->take(2) as $article)
                            <a href="{{ route('public.articles.show', $article->slug) }}" class="group bg-white rounded-2xl border border-slate-200/80 p-4 hover:shadow-md transition-all flex flex-col justify-between" data-aos="fade-up">
                                <div>
                                    <div class="aspect-video rounded-xl overflow-hidden bg-slate-100 mb-3 img-zoom">
                                        @if($article->thumbnail)
                                            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-2xl">
                                                <i class="fas fa-newspaper"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 mb-1.5">
                                        @if($article->category)
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 uppercase">{{ $article->category->name }}</span>
                                        @endif
                                        <span class="text-[11px] text-slate-400">{{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</span>
                                    </div>
                                    <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition text-sm leading-snug line-clamp-2">
                                        {{ $article->title }}
                                    </h4>
                                </div>
                                <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-medium">
                                    <span>{{ $article->views }} dibaca</span>
                                    <span class="font-bold text-blue-600 flex items-center gap-1">Baca <i class="fas fa-arrow-right text-[10px]"></i></span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="bg-slate-50 rounded-2xl p-10 text-center border border-slate-200/80">
                        <i class="fas fa-newspaper text-slate-300 text-3xl mb-3"></i>
                        <p class="text-slate-500 font-medium text-sm">Belum ada berita terbaru yang dipublikasikan.</p>
                    </div>
                @endif
            </div>

            <!-- Right: Live PPDB Banner & Papan Pengumuman (Col 4) -->
            <div class="lg:col-span-4 space-y-5">
                
                <!-- PPDB Online Highlight Card -->
                <div class="bg-gradient-to-br from-blue-700 via-indigo-700 to-blue-900 text-white rounded-2xl p-6 shadow-md" data-aos="fade-left">
                    <div class="inline-flex items-center gap-2 bg-white/15 px-3 py-1 rounded-full text-xs font-bold mb-3.5">
                        <span class="h-2 w-2 rounded-full {{ $isPpdbReady ? 'bg-emerald-300' : 'bg-amber-300' }}"></span>
                        {{ $isPpdbReady ? 'PPDB Online Resmi' : 'PPDB Segera Dibuka' }}
                    </div>
                    <h3 class="text-lg font-black mb-1.5">{{ $isPpdbReady ? 'Penerimaan Siswa Baru' : 'Informasi PPDB Online' }}</h3>
                    <p class="text-blue-100 text-xs sm:text-sm leading-relaxed mb-5">
                        {{ $isPpdbReady ? 'Pendaftaran peserta didik baru SDN 2 Karangsari dibuka secara daring. Cepat dan transparan.' : 'Pantau jadwal gelombang pendaftaran dan persyaratan berkas masuk SDN 2 Karangsari.' }}
                    </p>
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('public.ppdb.landing') }}" class="w-full text-center bg-white hover:bg-blue-50 text-blue-900 py-2.5 rounded-xl font-bold text-xs sm:text-sm shadow-sm transition">
                            {{ $isPpdbReady ? 'Daftar Sekarang' : 'Lihat Informasi PPDB' }}
                        </a>
                        @if($isPpdbReady)
                            <a href="{{ route('public.ppdb.check-status') }}" class="w-full text-center bg-white/15 hover:bg-white/25 border border-white/20 text-white py-2 rounded-xl font-semibold text-xs transition">
                                Cek Status Registrasi &rarr;
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Pengumuman Resmi Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5" data-aos="fade-left" data-aos-delay="100">
                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-1">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-bullhorn text-amber-600 text-sm"></i>
                            <h3 class="font-bold text-slate-900 text-base">Pengumuman</h3>
                        </div>
                        <a href="{{ route('public.announcements.index') }}" class="text-xs font-bold text-blue-700 hover:underline">
                            Semua &rarr;
                        </a>
                    </div>

                    @if($announcements->count())
                        <div class="divide-y divide-slate-100">
                            @foreach($announcements->take(3) as $ann)
                                <div class="py-3 first:pt-2 last:pb-0">
                                    <span class="text-[11px] font-semibold text-amber-700 block mb-0.5">
                                        {{ $ann->published_at ? $ann->published_at->format('d M Y') : '-' }}
                                    </span>
                                    <h4 class="text-xs font-bold text-slate-800 line-clamp-1">
                                        {{ $ann->title }}
                                    </h4>
                                    <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2 leading-relaxed">
                                        {{ strip_tags($ann->content) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-6 text-center text-slate-400 text-xs font-medium">
                            Tidak ada pengumuman baru saat ini.
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
</section>

<!-- ===== FASILITAS & SARANA PENDUKUNG BELAJAR ===== -->
<section class="py-14 sm:py-16 bg-[#f8fafd] border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-blue-600 block mb-2">
                    Sarana Prasarana
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Fasilitas Pendukung Belajar</h2>
                <p class="text-slate-600 text-sm sm:text-base mt-1.5">Sarana memadai untuk menciptakan lingkungan belajar yang nyaman dan inspiratif</p>
            </div>
            <a href="{{ route('public.facilities.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-blue-700 hover:text-blue-800 bg-white border border-slate-200 px-4 py-2 rounded-full transition self-start md:self-auto">
                <span>Lihat Seluruh Fasilitas</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($facilities->count())
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($facilities as $i => $fac)
                    <div class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:shadow-md transition-all" data-aos="fade-up" data-aos-delay="{{ $i * 60 }}">
                        <div class="aspect-[4/3] bg-slate-100 overflow-hidden img-zoom">
                            @if($fac->image)
                                <img src="{{ asset('storage/' . $fac->image) }}" alt="{{ $fac->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white text-3xl">
                                    <i class="fas fa-school"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-4 sm:p-5">
                            <h4 class="font-bold text-slate-900 text-base group-hover:text-blue-700 transition line-clamp-1">
                                {{ $fac->name }}
                            </h4>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                {{ $fac->description ?? 'Fasilitas memadai dan terawat untuk kenyamanan seluruh civitas sekolah.' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div class="p-6 rounded-2xl bg-white border border-slate-200/80 text-center">
                    <div class="h-11 w-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg mx-auto mb-3.5">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <h4 class="font-bold text-slate-900 text-base">Laboratorium Komputer</h4>
                    <p class="text-xs text-slate-500 mt-1.5">Unit komputer interaktif untuk literasi digital dan komputasi anak.</p>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-slate-200/80 text-center">
                    <div class="h-11 w-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mx-auto mb-3.5">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <h4 class="font-bold text-slate-900 text-base">Perpustakaan Tematik</h4>
                    <p class="text-xs text-slate-500 mt-1.5">Koleksi buku cerita edukasi untuk menumbuhkan minat baca sejak dini.</p>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-slate-200/80 text-center">
                    <div class="h-11 w-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg mx-auto mb-3.5">
                        <i class="fas fa-futbol"></i>
                    </div>
                    <h4 class="font-bold text-slate-900 text-base">Lapangan Serbaguna</h4>
                    <p class="text-xs text-slate-500 mt-1.5">Area luar ruangan luas untuk olahraga, upacara, dan senam bersama.</p>
                </div>
            </div>
        @endif

    </div>
</section>

<!-- ===== EKSTRAKURIKULER UNGGULAN ===== -->
<section class="py-14 sm:py-16 bg-white border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-10" data-aos="fade-up">
            <span class="text-xs font-bold uppercase tracking-widest text-emerald-700 block mb-2">
                Minat &amp; Bakat
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Kegiatan Ekstrakurikuler</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-1.5">Mengasah kepemimpinan, sportivitas, dan kreativitas siswa di luar kegiatan akademik</p>
        </div>

        @if($extracurriculars->count())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($extracurriculars as $i => $eks)
                    <div class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden p-4 hover:shadow-md hover:border-emerald-300 transition-all" data-aos="fade-up" data-aos-delay="{{ $i * 50 }}">
                        <div class="aspect-video rounded-xl overflow-hidden bg-slate-100 mb-3.5 img-zoom">
                            @if($eks->image)
                                <img src="{{ asset('storage/' . $eks->image) }}" alt="{{ $eks->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-tr from-emerald-600 to-teal-700 flex items-center justify-center text-white text-3xl">
                                    <i class="fas fa-people-group"></i>
                                </div>
                            @endif
                        </div>
                        <h4 class="text-base font-bold text-slate-900 group-hover:text-emerald-700 transition mb-1">
                            {{ $eks->name }}
                        </h4>
                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed mb-3.5">
                            {{ $eks->description ?? 'Pengembangan bakat dan potensi diri peserta didik secara terarah dan teratur.' }}
                        </p>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-medium">
                            @if($eks->schedule)
                                <span class="text-emerald-700 font-semibold">{{ $eks->schedule }}</span>
                            @else
                                <span class="text-slate-400">Jadwal berkala</span>
                            @endif
                            @if($eks->coach)
                                <span class="text-slate-700 font-semibold truncate max-w-[140px]">{{ $eks->coach }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-10 text-slate-400 text-sm">
                <p>Data kegiatan ekstrakurikuler sedang diperbarui.</p>
            </div>
        @endif

        <div class="text-center mt-10">
            <a href="{{ route('public.extracurriculars.index') }}" class="inline-flex items-center gap-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-800 px-6 py-2.5 rounded-full text-xs font-bold transition">
                <span>Lihat Seluruh Ekstrakurikuler</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

    </div>
</section>

<!-- ===== GALERI & DOKUMENTASI SEKOLAH ===== -->
<section class="py-14 sm:py-16 bg-[#f8fafd] border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-purple-700 block mb-2">
                    Dokumentasi
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Galeri Momen &amp; Aktivitas Siswa</h2>
                <p class="text-slate-600 text-sm sm:text-base mt-1.5">Merekam keceriaan, semangat belajar, dan prestasi murid SDN 2 Karangsari</p>
            </div>
            <a href="{{ route('public.galleries.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-purple-700 hover:text-purple-800 bg-white border border-slate-200 px-4 py-2 rounded-full transition self-start md:self-auto">
                <span>Buka Seluruh Galeri</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($galleries->count())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($galleries as $i => $gal)
                    <a href="{{ route('public.galleries.show', $gal->id) }}" class="group block bg-white rounded-2xl border border-slate-200/80 overflow-hidden relative aspect-square" data-aos="zoom-in" data-aos-delay="{{ $i * 40 }}">
                        @if($gal->cover_image)
                            <img src="{{ asset('storage/' . $gal->cover_image) }}" alt="{{ $gal->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center text-white text-2xl">
                                <i class="fas fa-images"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all p-3 flex flex-col justify-end text-white">
                            <p class="text-xs font-bold line-clamp-1">{{ $gal->title }}</p>
                            <span class="text-[10px] text-purple-200 mt-0.5">{{ $gal->photos_count ?? 0 }} foto</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl p-10 text-center border border-slate-200/80">
                <i class="fas fa-images text-slate-300 text-3xl mb-3"></i>
                <p class="text-slate-500 text-sm">Dokumentasi kegiatan sekolah akan segera ditambahkan.</p>
            </div>
        @endif

    </div>
</section>

<!-- ===== CLOSING CTA SECTION ===== -->
<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-[#1e3a8a] via-[#1d4ed8] to-[#0284c7] text-white p-8 sm:p-12 shadow-xl" data-aos="fade-up">
            <div class="relative z-10 max-w-3xl mx-auto text-center">
                <span class="text-xs font-bold uppercase tracking-widest text-sky-200 block mb-3">
                    Penerimaan Peserta Didik Baru (PPDB)
                </span>

                <h2 class="text-2xl sm:text-4xl font-black leading-tight tracking-tight mb-4 text-white">
                    Wujudkan Masa Depan Gemilang Buah Hati Bersama Kami
                </h2>

                <p class="text-blue-50 text-sm sm:text-base leading-relaxed mb-7 max-w-2xl mx-auto">
                    Lingkungan belajar aman, ramah anak, sarana memadai, dan dibimbing oleh pendidik berpengalaman. Daftarkan putra-putri Anda sekarang juga secara online.
                </p>

                <div class="flex flex-wrap items-center justify-center gap-3.5">
                    <a href="{{ route('public.ppdb.landing') }}" class="inline-flex items-center gap-2 bg-white hover:bg-blue-50 text-blue-900 font-bold px-7 py-3 rounded-full text-sm shadow-md transition">
                        <span>Daftar PPDB Sekarang</span>
                        <i class="fas fa-arrow-right text-xs text-blue-700"></i>
                    </a>
                    <a href="{{ route('public.contact.index') }}" class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 border border-white/30 text-white font-bold px-6 py-3 rounded-full text-sm transition">
                        <span>Hubungi Sekolah</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($homepageSetting->hasHeroVideo())
<!-- ===== MODAL PEMUTAR VIDEO PROFIL LANGSUNG DI BERANDA ===== -->
<div x-show="videoModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-[9999] overflow-y-auto flex items-center justify-center p-4 sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-labelledby="home-video-modal-title">
    <!-- Backdrop -->
    <div x-show="videoModalOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="closeVideoModal()"
         class="fixed inset-0 bg-slate-950/85 backdrop-blur-md"></div>

    <!-- Dialog Container -->
    <div x-show="videoModalOpen"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 scale-95 translate-y-3"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-3"
         @click.stop
         class="relative z-10 w-full max-w-4xl bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-white/15">

        <!-- Header -->
        <div class="flex items-center justify-between gap-3 px-5 py-3.5 bg-slate-900/95 border-b border-white/10">
            <div class="flex items-center gap-3 min-w-0">
                <div class="h-8 w-8 rounded-xl bg-blue-600/20 border border-blue-400/30 text-sky-400 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-film text-xs"></i>
                </div>
                <div class="min-w-0">
                    <h3 id="home-video-modal-title" class="text-white text-sm font-bold truncate">
                        Video Profil Resmi {{ $profile->name }}
                    </h3>
                    <p class="text-[11px] text-slate-400 truncate">Diputar langsung di website</p>
                </div>
            </div>
            <button type="button"
                    @click="closeVideoModal()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition cursor-pointer"
                    aria-label="Tutup Video">
                <i class="fas fa-times"></i>
                <span>Tutup</span>
            </button>
        </div>

        <!-- 16:9 Player -->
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
