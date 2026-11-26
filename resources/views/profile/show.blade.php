@extends('layouts.app')

@section('title', 'Profil Sekolah - SDN 2 Karangsari')

@section('content')
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [['label' => 'Profil Sekolah']]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-sky-200">
                <span class="h-2 w-2 rounded-full bg-sky-400 animate-pulse"></span>
                Tentang Sekolah
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Profil Sekolah
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Mengenal lebih dekat sejarah, visi, misi, dan komitmen {{ $profile->name }} dalam mencerdaskan tunas bangsa.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">


        <div class="lg:col-span-8 space-y-8">

            @php
                $profileVideoSetting = $homepageSetting ?? \App\Models\HomepageSetting::instance();
            @endphp

            <!-- Section Video Profil Resmi Sekolah (Putar Langsung di Website) -->
            @if($profileVideoSetting->hasHeroVideo())
            <div id="video-profil" class="bg-white rounded-3xl border border-slate-100 p-6 sm:p-10 shadow-sm scroll-mt-24" data-aos="fade-up">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-5 border-b border-slate-100">
                    <div class="flex items-center gap-3.5">
                        <div class="h-12 w-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                            <i class="fas fa-film"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-blue-600">Dokumenter &amp; Tur Sekolah</span>
                            <h2 class="text-2xl font-black text-slate-900">Video Profil Resmi Sekolah</h2>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-2 text-xs font-bold text-blue-700 bg-blue-50 px-4 py-2 rounded-xl border border-blue-200/80 shadow-2xs self-start sm:self-auto">
                        <span class="h-2 w-2 rounded-full bg-blue-600 animate-pulse"></span>
                        <span>Putar Langsung di Website</span>
                    </span>
                </div>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-6 font-normal">
                    Mengenal lebih dekat suasana belajar yang ceria, lingkungan sekolah yang ramah anak, serta dedikasi pendidik {{ $profile->name }} melalui tayangan video profil berikut.
                </p>

                <!-- Responsive 16:9 Video Frame dengan Facade Click-to-Play Langsung -->
                <div x-data="{
                    isPlaying: false,
                    playVideo() {
                        this.isPlaying = true;
                        this.$nextTick(() => {
                            if (this.$refs.profileHeroVideo) {
                                this.$refs.profileHeroVideo.play().catch(() => {});
                            }
                        });
                    }
                }" 
                x-init="
                    if (window.location.hash === '#video-profil' || new URLSearchParams(window.location.search).get('play') === '1') {
                        setTimeout(() => { playVideo(); }, 400);
                    }
                "
                x-on:play-profile-video.window="playVideo()"
                class="relative w-full aspect-video rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl shadow-slate-900/10 border-2 border-slate-100 bg-slate-950 group">
                    
                    <!-- Cover Facade: Tampil Sebelum Video Diputar (Halaman Tetap Ringan & Super Cepat) -->
                    <template x-if="!isPlaying">
                        <div class="relative w-full h-full cursor-pointer select-none" @click="playVideo()">
                            @if($profileVideoSetting->hasUploadedHeroVideo())
                                <img src="{{ $profileVideoSetting->hero_image_url }}" 
                                     alt="Thumbnail Video Profil {{ $profile->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                     loading="lazy">
                            @else
                                <!-- Thumbnail Gambar Resolusi Tinggi -->
                                <img src="https://img.youtube.com/vi/{{ $profileVideoSetting->hero_video_youtube_id }}/maxresdefault.jpg" 
                                     onerror="this.src='https://img.youtube.com/vi/{{ $profileVideoSetting->hero_video_youtube_id }}/hqdefault.jpg'"
                                     alt="Thumbnail Video Profil {{ $profile->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                     loading="lazy">
                            @endif
                            
                            <!-- Soft Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/30 to-black/30 group-hover:bg-slate-950/45 transition-colors"></div>

                            <!-- Badge Kategori di Pojok Kiri Atas -->
                            <div class="absolute top-3.5 left-3.5 sm:top-5 sm:left-5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-950/80 backdrop-blur-md text-white text-[11px] sm:text-xs font-bold border border-white/20 shadow-md">
                                <span class="h-2 w-2 rounded-full bg-sky-400 animate-pulse"></span>
                                <span>Video Profil Resmi • HD</span>
                            </div>

                            <!-- Tombol Play Besar di Tengah dengan Efek Gelombang Halus -->
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-3">
                                <div class="relative flex items-center justify-center">
                                    <div class="absolute w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-blue-500/30 animate-ping"></div>
                                    <div class="absolute w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/20 animate-pulse"></div>
                                    <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-tr from-blue-600 via-blue-700 to-indigo-600 text-white flex items-center justify-center shadow-2xl shadow-blue-950/80 border-[3px] border-white group-hover:scale-110 transition-transform duration-300">
                                        <i class="fas fa-play text-xl sm:text-2xl ml-1 text-white drop-shadow"></i>
                                    </div>
                                </div>
                                <div class="inline-flex items-center gap-2 bg-slate-950/85 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/20 text-white text-xs sm:text-sm font-black shadow-lg group-hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-play-circle text-sky-400 group-hover:text-white"></i>
                                    <span>Klik untuk Putar Video</span>
                                </div>
                            </div>

                            <!-- Label Keterangan di Pojok Bawah -->
                            <div class="absolute bottom-3 right-3 sm:bottom-4 sm:right-4 bg-black/75 backdrop-blur-md px-2.5 py-1 rounded-md text-[10px] sm:text-[11px] font-mono font-bold text-white border border-white/10">
                                <i class="fas fa-play text-[9px] mr-1 text-sky-400"></i> Putar Langsung
                            </div>
                        </div>
                    </template>

                    <!-- Pemutar Video Aktif Langsung di Website -->
                    <template x-if="isPlaying">
                        @if($profileVideoSetting->hasUploadedHeroVideo())
                            <video x-ref="profileHeroVideo"
                                   controls
                                   autoplay
                                   playsinline
                                   preload="auto"
                                   poster="{{ $profileVideoSetting->hero_image_url }}"
                                   class="w-full h-full object-contain bg-black">
                                <source src="{{ $profileVideoSetting->hero_video_file_url }}" type="video/mp4">
                                Browser Anda tidak mendukung pemutar video.
                            </video>
                        @else
                            <iframe src="{{ $profileVideoSetting->hero_video_embed_url }}" 
                                    title="Video Profil Resmi {{ $profile->name }}" 
                                    class="w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                    allowfullscreen>
                            </iframe>
                        @endif
                    </template>

                </div>

                <!-- Video Highlights Info Chips -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6 pt-5 border-t border-slate-100 text-xs text-slate-600">
                    <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-school"></i>
                        </div>
                        <span class="font-medium text-slate-700">Lingkungan Sekolah Ramah Anak</span>
                    </div>
                    <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-chalkboard-user"></i>
                        </div>
                        <span class="font-medium text-slate-700">Pendidik Berdedikasi & Kompeten</span>
                    </div>
                    <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-award"></i>
                        </div>
                        <span class="font-medium text-slate-700">Penguatan Karakter & Prestasi</span>
                    </div>
                </div>
            </div>
            @endif

            @if($profile->vision || $profile->mission)
            <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-sm" data-aos="fade-up">

                @if($profile->vision)
                <div class="mb-10">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="h-12 w-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Arah & Cita-Cita</span>
                            <h2 class="text-2xl font-black text-slate-900">Visi Sekolah</h2>
                        </div>
                    </div>
                    <div class="p-6 rounded-2xl bg-gradient-to-r from-sky-50/70 to-blue-50/70 border border-sky-100 text-slate-800 font-medium leading-relaxed sm:text-lg italic">
                        "{!! nl2br(e($profile->vision)) !!}"
                    </div>
                </div>
                @endif

                @if($profile->mission)
                <div class="pt-8 border-t border-slate-100">
                    <div class="flex items-center gap-3.5 mb-6">
                        <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-emerald-600">Langkah Nyata</span>
                            <h2 class="text-2xl font-black text-slate-900">Misi Sekolah</h2>
                        </div>
                    </div>
                    <div class="space-y-3.5">
                        @foreach(explode("\n", $profile->mission) as $m)
                            @if(trim($m))
                                <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-emerald-50/50 hover:border-emerald-100 transition">
                                    <div class="h-6 w-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs flex-shrink-0 mt-0.5 shadow-sm">
                                        <i class="fas fa-check text-[10px]"></i>
                                    </div>
                                    <span class="text-slate-700 text-sm sm:text-base leading-relaxed font-normal">{{ trim($m, "0123456789. ") }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
            @endif


            @if($profile->principal_welcome)
            <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-sm" data-aos="fade-up">
                <div class="flex items-center gap-3.5 mb-6">
                    <div class="h-12 w-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-purple-600">Sambutan Resmi</span>
                        <h2 class="text-2xl font-black text-slate-900">Sambutan Kepala Sekolah</h2>
                    </div>
                </div>
                <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed space-y-4">
                    {!! nl2br(e($profile->principal_welcome)) !!}
                </div>
            </div>
            @endif

            <!-- Section Program Sekolah -->
            @if(isset($featuredPrograms) && $featuredPrograms->count())
            <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-sm" data-aos="fade-up">
                <div class="flex items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3.5">
                        <div class="h-12 w-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                            <i class="fas fa-chalkboard-user"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Inovasi & Karakter</span>
                            <h2 class="text-2xl font-black text-slate-900">Program Unggulan Sekolah</h2>
                        </div>
                    </div>
                    <a href="{{ route('public.programs.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-sky-700 transition">
                        <span>Lihat Semua Program</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    {{ $profile->name }} mengintegrasikan program unggulan intrakurikuler dan kokurikuler dengan pembiasaan budi pekerti sehari-hari guna menumbuhkan kemandirian, daya nalar kritis, dan kepribadian luhur sesuai Profil Pelajar Pancasila.
                </p>

                <!-- Core Pillars Mini Chips -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-8">
                    <div class="flex items-center gap-2 p-2.5 rounded-2xl bg-amber-50/60 border border-amber-100/70 text-amber-800 text-xs font-bold">
                        <i class="fas fa-award text-amber-600 text-sm"></i>
                        <span class="truncate">Literasi & P5</span>
                    </div>
                    <div class="flex items-center gap-2 p-2.5 rounded-2xl bg-purple-50/60 border border-purple-100/70 text-purple-800 text-xs font-bold">
                        <i class="fas fa-heart text-purple-600 text-sm"></i>
                        <span class="truncate">Pembiasaan 5S</span>
                    </div>
                    <div class="flex items-center gap-2 p-2.5 rounded-2xl bg-emerald-50/60 border border-emerald-100/70 text-emerald-800 text-xs font-bold">
                        <i class="fas fa-leaf text-emerald-600 text-sm"></i>
                        <span class="truncate">Adiwiyata & GSS</span>
                    </div>
                    <div class="flex items-center gap-2 p-2.5 rounded-2xl bg-sky-50/60 border border-sky-100/70 text-sky-800 text-xs font-bold">
                        <i class="fas fa-book-open-reader text-sky-600 text-sm"></i>
                        <span class="truncate">Klinik Akademik</span>
                    </div>
                </div>

                @php
                    $profileCatColors = [
                        'Program Unggulan' => ['badge' => 'bg-amber-50 text-amber-800 border-amber-200', 'icon' => 'fas fa-award', 'icon_bg' => 'bg-amber-100 text-amber-600', 'hover_border' => 'hover:border-amber-200'],
                        'Pembiasaan Karakter' => ['badge' => 'bg-purple-50 text-purple-800 border-purple-200', 'icon' => 'fas fa-heart', 'icon_bg' => 'bg-purple-100 text-purple-600', 'hover_border' => 'hover:border-purple-200'],
                        'Program Akademik' => ['badge' => 'bg-sky-50 text-sky-800 border-sky-200', 'icon' => 'fas fa-book-open-reader', 'icon_bg' => 'bg-sky-100 text-sky-600', 'hover_border' => 'hover:border-sky-200'],
                        'Lingkungan & Adiwiyata' => ['badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'icon' => 'fas fa-leaf', 'icon_bg' => 'bg-emerald-100 text-emerald-600', 'hover_border' => 'hover:border-emerald-200'],
                        'Kemitraan & Parenting' => ['badge' => 'bg-rose-50 text-rose-800 border-rose-200', 'icon' => 'fas fa-handshake-angle', 'icon_bg' => 'bg-rose-100 text-rose-600', 'hover_border' => 'hover:border-rose-200'],
                    ];
                @endphp

                <!-- 2-Column Responsive Structured Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
                    @foreach($featuredPrograms as $prog)
                        @php
                            $cStyle = $profileCatColors[$prog->category] ?? [
                                'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                                'icon' => 'fas fa-star',
                                'icon_bg' => 'bg-slate-100 text-slate-600',
                                'hover_border' => 'hover:border-sky-200',
                            ];
                        @endphp
                        <div class="p-5 sm:p-6 rounded-3xl bg-slate-50/70 hover:bg-white border border-slate-200/70 {{ $cStyle['hover_border'] }} hover:shadow-lg hover:shadow-slate-200/40 transition duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $cStyle['badge'] }} border">
                                        <i class="{{ $cStyle['icon'] }} text-[10px]"></i>
                                        <span>{{ $prog->category }}</span>
                                    </span>
                                    <div class="h-7 w-7 rounded-xl {{ $cStyle['icon_bg'] }} flex items-center justify-center text-xs">
                                        <i class="{{ $cStyle['icon'] }}"></i>
                                    </div>
                                </div>

                                <h3 class="font-extrabold text-slate-900 group-hover:text-sky-600 transition text-sm sm:text-base leading-snug mb-2">
                                    <a href="{{ route('public.programs.show', $prog->slug) }}">
                                        {{ $prog->name }}
                                    </a>
                                </h3>

                                @if($prog->description)
                                    <p class="text-slate-500 text-xs leading-relaxed line-clamp-2 mb-4">
                                        {{ $prog->description }}
                                    </p>
                                @endif

                                <!-- Micro Chips Jadwal & Sasaran -->
                                @if($prog->schedule_info || $prog->target_audience)
                                    <div class="space-y-1.5 pt-3 border-t border-slate-200/60 mb-4">
                                        @if($prog->schedule_info)
                                            <div class="flex items-center gap-2 text-[11px] text-slate-600 truncate">
                                                <i class="far fa-calendar-alt text-sky-500 w-3.5 text-center"></i>
                                                <span class="truncate font-medium">{{ $prog->schedule_info }}</span>
                                            </div>
                                        @endif
                                        @if($prog->target_audience)
                                            <div class="flex items-center gap-2 text-[11px] text-slate-600 truncate">
                                                <i class="fas fa-users text-emerald-500 w-3.5 text-center"></i>
                                                <span class="truncate font-medium">{{ $prog->target_audience }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('public.programs.show', $prog->slug) }}" class="inline-flex items-center justify-between text-xs font-bold text-sky-600 group-hover:text-sky-700 transition pt-2">
                                <span>Lihat Rincian Program</span>
                                <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="text-center pt-2">
                    <a href="{{ route('public.programs.index') }}" class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-7 py-3.5 rounded-2xl font-bold text-xs shadow-md shadow-slate-900/15 transition duration-200">
                        <i class="fas fa-cubes text-sky-400"></i>
                        <span>Jelajahi Seluruh Program Sekolah</span>
                        <i class="fas fa-arrow-right text-[10px] ml-1"></i>
                    </a>
                </div>
            </div>
            @endif

            <!-- Section Transparansi Keuangan -->
            <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-sm" data-aos="fade-up">
                <div class="flex items-center justify-between gap-4 mb-8 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3.5">
                        <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                            <i class="fas fa-hand-holding-dollar"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-emerald-600">Akuntabilitas & Integritas</span>
                            <h2 class="text-2xl font-black text-slate-900">Transparansi Keuangan</h2>
                        </div>
                    </div>
                    <a href="{{ route('public.finances.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700 transition">
                        <span>Portal Keuangan</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    Sebagai satuan pendidikan negeri, {{ $profile->name }} menjunjung tinggi asas keterbukaan informasi publik (UU KIP No. 14/2008) dalam pengelolaan anggaran BOSP (BOS), sarana prasarana, serta komitmen penuh <strong>100% Bebas Biaya SPP & Bebas Pungutan Liar</strong>.
                </p>

                <!-- Mini KPI Cards (Clean & Uniform) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-100 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pagu BOS TA {{ $currentYear }}</span>
                            <div class="h-7 w-7 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xs">
                                <i class="fas fa-wallet"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-lg font-mono font-black text-slate-900">
                                @if($totalBudget > 0)
                                    Rp {{ number_format($totalBudget, 0, ',', '.') }}
                                @else
                                    Sesuai RKAS
                                @endif
                            </div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Alokasi resmi terdata</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-100 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Serapan Berjalan</span>
                            <div class="h-7 w-7 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-lg font-mono font-black text-emerald-600">
                                {{ $absorptionRate }}%
                            </div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">
                                @if($totalSpent > 0)
                                    Rp {{ number_format($totalSpent, 0, ',', '.') }} terserap
                                @else
                                    Realisasi aktif
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-100 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Biaya Pendidikan</span>
                            <div class="h-7 w-7 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs">
                                <i class="fas fa-shield-heart"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-lg font-black text-slate-900">
                                100% Gratis
                            </div>
                            <span class="text-[10px] text-amber-700 font-semibold block mt-0.5">Bebas SPP & Tanpa Pungli</span>
                        </div>
                    </div>
                </div>

                <!-- Latest Financial Reports Table List -->
                @if(isset($latestFinances) && $latestFinances->count())
                    <div class="space-y-2.5 mb-6">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-3">Laporan Realisasi Terakhir:</span>
                        @foreach($latestFinances as $fin)
                            <a href="{{ route('public.finances.show', $fin->slug) }}" class="flex flex-col sm:flex-row sm:items-center justify-between p-4 rounded-2xl bg-slate-50/70 hover:bg-emerald-50/50 border border-slate-100 hover:border-emerald-100 transition group gap-3">
                                <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                                    <div class="h-9 w-9 rounded-xl bg-white text-emerald-600 border border-slate-200/80 flex items-center justify-center text-xs flex-shrink-0 shadow-2xs group-hover:bg-emerald-600 group-hover:text-white transition">
                                        <i class="fas fa-file-invoice"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-emerald-700 transition line-clamp-1">{{ $fin->title }}</h4>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">{{ $fin->category }}</span>
                                            <span class="text-[10px] text-slate-300">•</span>
                                            <span class="text-[10px] text-slate-500">TA {{ $fin->fiscal_year }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between sm:justify-end gap-3 flex-shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-200/50">
                                    @if($fin->total_budget)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-mono font-bold bg-white text-emerald-700 border border-emerald-100 shadow-2xs">
                                            {{ $fin->percentage_spent }}% Serapan
                                        </span>
                                    @endif
                                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                        <span class="hidden sm:inline text-[11px]">Rincian</span>
                                        <i class="fas fa-chevron-right text-[10px]"></i>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="text-center pt-2">
                    <a href="{{ route('public.finances.index') }}" class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-7 py-3 rounded-2xl font-bold text-xs shadow-md transition hover:scale-[1.01]">
                        <i class="fas fa-chart-pie text-emerald-400"></i>
                        <span>Buka Portal Transparansi Keuangan & Regulasi</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Sidebar / School Identity Card (4 cols) -->
        <div class="lg:col-span-4 space-y-6" data-aos="fade-left">

            <!-- Principal Card -->
            @if($profile->principal_name)
            <div class="bg-gradient-to-br from-white to-sky-50/60 rounded-3xl border border-sky-100 p-6 text-center shadow-sm">
                <div class="relative w-32 h-32 mx-auto mb-4 rounded-2xl overflow-hidden shadow-lg border-2 border-white">
                    @if($profile->principal_photo)
                        <img src="{{ Storage::url($profile->principal_photo) }}" alt="{{ $profile->principal_name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-sky-400 to-blue-600 flex items-center justify-center text-white text-3xl">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    @endif
                </div>
                <h3 class="font-black text-slate-900 text-lg">{{ $profile->principal_name }}</h3>
                <p class="text-xs font-bold text-sky-600 uppercase tracking-wider mt-0.5">Kepala Sekolah</p>
                <div class="mt-4 pt-4 border-t border-sky-100/80 text-xs text-slate-500">
                    Mendedikasikan diri untuk kemajuan literasi & karakter siswa.
                </div>
            </div>
            @endif

            <!-- Info Identitas Sekolah -->
            <div class="bg-white rounded-3xl border border-slate-100 p-6 sm:p-7 shadow-sm">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                    <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg shadow-sm">
                        <i class="fas fa-school"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-slate-900 text-base">Identitas Sekolah</h4>
                        <p class="text-xs text-slate-400">Data legalitas & kontak</p>
                    </div>
                </div>

                <div class="space-y-4 text-sm">
                    <div class="flex items-start gap-3.5">
                        <div class="h-9 w-9 bg-slate-50 rounded-xl flex items-center justify-center text-slate-500 flex-shrink-0 mt-0.5">
                            <i class="fas fa-hashtag text-xs"></i>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">NPSN</span>
                            <span class="font-mono font-bold text-slate-900">{{ $profile->npsn ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="h-9 w-9 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 flex-shrink-0 mt-0.5">
                            <i class="fas fa-award text-xs"></i>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Akreditasi</span>
                            <span class="font-bold text-slate-900">Peringkat {{ $profile->accreditation ?? 'A' }}</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="h-9 w-9 bg-sky-50 rounded-xl flex items-center justify-center text-sky-600 flex-shrink-0 mt-0.5">
                            <i class="fas fa-phone text-xs"></i>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Telepon</span>
                            <span class="font-bold text-slate-900">{{ $profile->phone ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="h-9 w-9 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 flex-shrink-0 mt-0.5">
                            <i class="fas fa-envelope text-xs"></i>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Email Resmi</span>
                            <span class="font-bold text-slate-900 truncate block">{{ $profile->email ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="h-9 w-9 bg-rose-50 rounded-xl flex items-center justify-center text-rose-600 flex-shrink-0 mt-0.5">
                            <i class="fas fa-map-marker-alt text-xs"></i>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Alamat</span>
                            <span class="text-slate-700 text-xs sm:text-sm leading-relaxed block">{{ $profile->address ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100">
                    <a href="{{ route('public.contact.index') }}" class="w-full inline-flex items-center justify-center gap-2 bg-slate-100 hover:bg-sky-50 hover:text-sky-600 text-slate-700 py-3 rounded-2xl font-bold text-xs transition">
                        <i class="fas fa-paper-plane"></i>
                        <span>Kirim Pesan ke Sekolah</span>
                    </a>
                </div>
            </div>

            <!-- Navigasi Cepat Terkait Profil -->
            <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
                <h4 class="font-extrabold text-slate-900 text-sm mb-4 pb-3 border-b border-slate-100">Informasi Terkait</h4>
                <div class="space-y-2">
                    @if($profileVideoSetting->hasHeroVideo())
                    <a href="#video-profil" 
                       @click="$dispatch('play-profile-video')"
                       class="flex items-center justify-between p-3 rounded-xl bg-blue-50/80 hover:bg-blue-100 text-blue-700 transition text-xs font-bold border border-blue-200/80 group">
                        <span class="flex items-center gap-2.5">
                            <i class="fas fa-play-circle text-blue-600 text-sm group-hover:scale-110 transition-transform"></i> 
                            <span>Tonton Video Profil</span>
                        </span>
                        <i class="fas fa-play text-[9px] text-blue-500"></i>
                    </a>
                    @endif
                    <a href="{{ route('public.programs.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-sky-50 text-slate-700 hover:text-sky-600 transition text-xs font-bold">
                        <span class="flex items-center gap-2.5">
                            <i class="fas fa-chalkboard-user text-sky-500"></i> Program Sekolah
                        </span>
                        <i class="fas fa-chevron-right text-[10px]"></i>
                    </a>
                    <a href="{{ route('public.finances.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-600 transition text-xs font-bold">
                        <span class="flex items-center gap-2.5">
                            <i class="fas fa-coins text-emerald-500"></i> Transparansi Keuangan
                        </span>
                        <i class="fas fa-chevron-right text-[10px]"></i>
                    </a>
                    <a href="{{ route('public.curriculums.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-teal-50 text-slate-700 hover:text-teal-600 transition text-xs font-bold">
                        <span class="flex items-center gap-2.5">
                            <i class="fas fa-book-open text-teal-500"></i> Struktur Kurikulum
                        </span>
                        <i class="fas fa-chevron-right text-[10px]"></i>
                    </a>
                    <a href="{{ route('public.legal.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 transition text-xs font-bold">
                        <span class="flex items-center gap-2.5">
                            <i class="fas fa-gavel text-indigo-500"></i> Dokumen Hukum & Legal
                        </span>
                        <i class="fas fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
