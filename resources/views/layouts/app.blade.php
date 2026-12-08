<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ \App\Models\Setting::getValue('seo_description', 'Website Resmi SDN 2 Karangsari - Sekolah Ramah Anak, Berkarakter, dan Berprestasi') }}">
    <title>@yield('title', \App\Models\Setting::getValue('seo_title', 'SDN 2 Karangsari'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #FFFFFF;
            color: #1E293B;
            overflow-x: hidden;
        }
        .font-round,
        .font-serif {
            font-family: 'Fredoka', 'Plus Jakarta Sans', sans-serif;
        }
        [x-cloak] { display: none !important; }

        .card-hover {
            transition: border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
        }
        .card-hover:hover {
            border-color: #93C5FD;
            box-shadow: 0 14px 30px -12px rgba(11, 42, 91, 0.14);
            transform: translateY(-2px);
        }

        .img-zoom { overflow: hidden; }
        .img-zoom img { transition: transform 0.45s ease; }
        .img-zoom:hover img { transform: scale(1.035); }

        @keyframes shrinkProgress {
            from { width: 100%; }
            to { width: 0%; }
        }
        .animate-progress-5s { animation: shrinkProgress 5s linear forwards; }
        .animate-progress-6s { animation: shrinkProgress 6s linear forwards; }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        [tabindex]:focus-visible {
            outline: 2px solid #1E56B8;
            outline-offset: 2px;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-[#0B2A5B] selection:text-white">

    @php
        $siteProfile = $siteProfile ?? \App\Models\SchoolProfile::instance();
        $siteSettings = \App\Models\Setting::getMany(['site_phone', 'site_email', 'site_address', 'social_instagram', 'social_youtube', 'social_facebook', 'ppdb_is_active']);
        $isPpdbGlobalActive = ($siteSettings['ppdb_is_active'] ?? '1') !== '0' && \App\Models\PpdbWave::current()->exists();
        $rawPhone = $siteSettings['site_phone'] ?? $siteProfile->phone ?? '0271123456';
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }
        $isProfilGroupActive = request()->routeIs('public.profile') || request()->routeIs('public.programs.*') || request()->routeIs('public.finances.*') || request()->routeIs('public.curriculums.*') || request()->routeIs('public.legal.*') || request()->routeIs('public.extracurriculars.*') || request()->routeIs('public.facilities.*');
        $isInformasiGroupActive = request()->routeIs('public.articles.*') || request()->routeIs('public.announcements.*') || request()->routeIs('public.galleries.*');
        $isDirektoriGroupActive = request()->routeIs('public.teachers.*') || request()->routeIs('public.students.*');
    @endphp
    @include('partials.page-loader')

    <!-- Apple-Style Minimalist 52px Frosted Glass Navbar -->
    <header id="main-header"
            x-data="{
                activeMenu: null,
                searchOpen: false,
                mobileOpen: false,
                mobileSub: null,
                openMenu(name) {
                    this.searchOpen = false;
                    this.activeMenu = name;
                },
                toggleMenu(name) {
                    this.searchOpen = false;
                    this.activeMenu = this.activeMenu === name ? null : name;
                },
                openSearch() {
                    this.activeMenu = null;
                    this.mobileOpen = false;
                    this.searchOpen = !this.searchOpen;
                    if (this.searchOpen) {
                        this.$nextTick(() => this.$refs.navSearchInput?.focus());
                    }
                },
                closeAll() {
                    this.activeMenu = null;
                    this.searchOpen = false;
                    this.mobileOpen = false;
                }
            }"
            @mouseleave="activeMenu = null"
            @keydown.escape.window="closeAll()"
            @click.outside="activeMenu = null; searchOpen = false"
            class="fixed top-0 inset-x-0 z-50">

        <!-- Main 52px Translucent Bar -->
        <div id="main-header-bar"
             class="relative z-20 bg-white/80 border-b border-slate-200/70 transition-colors duration-200"
             style="-webkit-backdrop-filter: blur(20px) saturate(180%); backdrop-filter: blur(20px) saturate(180%);">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-14 sm:h-[52px]">

                    <!-- Left: Clean 36px School Logo Only -->
                    <a href="{{ route('home') }}"
                       aria-label="{{ $siteProfile->name }} - Beranda"
                       title="{{ $siteProfile->name }}"
                       class="group flex items-center flex-shrink-0">
                        @if($siteProfile->logo)
                            <img src="{{ asset('storage/' . $siteProfile->logo) }}"
                                 alt="{{ $siteProfile->name }}"
                                 class="h-9 w-9 rounded-lg object-contain transition-transform duration-200 group-hover:scale-105">
                        @else
                            <span class="h-9 w-9 rounded-lg bg-[#0B2A5B] text-[#FFC21A] flex items-center justify-center text-sm shadow-sm transition-transform duration-200 group-hover:scale-105">
                                <i class="fas fa-school"></i>
                            </span>
                        @endif
                    </a>

                    <!-- Center: 5 Minimalist Links (12px, No Active Box) -->
                    <nav class="hidden lg:flex items-center gap-7" aria-label="Navigasi Utama">
                        <a href="{{ route('home') }}"
                           @mouseenter="activeMenu = null"
                           class="text-[12px] tracking-tight transition-colors {{ request()->routeIs('home') ? 'text-[#0B2A5B] font-semibold' : 'text-slate-600 hover:text-[#0B2A5B] font-medium' }}">
                            Beranda
                        </a>

                        <button type="button"
                                @mouseenter="openMenu('profil')"
                                @click="toggleMenu('profil')"
                                :aria-expanded="activeMenu === 'profil'"
                                class="text-[12px] tracking-tight transition-colors cursor-pointer {{ $isProfilGroupActive ? 'text-[#0B2A5B] font-semibold' : 'text-slate-600 hover:text-[#0B2A5B] font-medium' }}">
                            Profil &amp; Program
                        </button>

                        <button type="button"
                                @mouseenter="openMenu('informasi')"
                                @click="toggleMenu('informasi')"
                                :aria-expanded="activeMenu === 'informasi'"
                                class="text-[12px] tracking-tight transition-colors cursor-pointer {{ $isInformasiGroupActive ? 'text-[#0B2A5B] font-semibold' : 'text-slate-600 hover:text-[#0B2A5B] font-medium' }}">
                            Informasi
                        </button>

                        <button type="button"
                                @mouseenter="openMenu('direktori')"
                                @click="toggleMenu('direktori')"
                                :aria-expanded="activeMenu === 'direktori'"
                                class="text-[12px] tracking-tight transition-colors cursor-pointer {{ $isDirektoriGroupActive ? 'text-[#0B2A5B] font-semibold' : 'text-slate-600 hover:text-[#0B2A5B] font-medium' }}">
                            Direktori
                        </button>

                        <a href="{{ route('public.contact.index') }}"
                           @mouseenter="activeMenu = null"
                           class="text-[12px] tracking-tight transition-colors {{ request()->routeIs('public.contact.*') ? 'text-[#0B2A5B] font-semibold' : 'text-slate-600 hover:text-[#0B2A5B] font-medium' }}">
                            Kontak
                        </a>
                    </nav>

                    <!-- Right: Search Icon + Small Yellow PPDB Pill (+ Mobile Hamburger) -->
                    <div class="flex items-center gap-1.5 sm:gap-2.5">
                        <button type="button"
                                @click="openSearch()"
                                aria-label="Cari informasi"
                                class="h-9 w-9 sm:h-8 sm:w-8 rounded-full flex items-center justify-center text-slate-600 hover:text-[#0B2A5B] hover:bg-slate-100/80 transition-colors cursor-pointer">
                            <i class="fas fa-search text-[13px]"></i>
                        </button>

                        <a href="{{ route('public.ppdb.landing') }}"
                           class="inline-flex items-center bg-[#FFC21A] hover:bg-[#f0b40e] text-[#0B2A5B] px-3.5 py-1.5 rounded-full text-[11px] font-bold leading-none transition-colors shadow-sm">
                            {{ $isPpdbGlobalActive ? 'PPDB Online' : 'Info PPDB' }}
                        </a>

                        <button type="button"
                                @click="mobileOpen = !mobileOpen; searchOpen = false; activeMenu = null"
                                :aria-expanded="mobileOpen"
                                aria-label="Menu Navigasi"
                                class="lg:hidden h-9 w-9 rounded-full flex items-center justify-center text-[#0B2A5B] hover:bg-slate-100/80 transition-colors cursor-pointer">
                            <i class="fas text-sm" :class="mobileOpen ? 'fa-times' : 'fa-bars'"></i>
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <!-- Subtle Backdrop When Desktop Dropdown / Search Open -->
        <div x-show="activeMenu !== null || searchOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeAll()"
             class="hidden lg:block fixed inset-0 top-[52px] bg-[#0B2A5B]/20 backdrop-blur-[2px] z-10"></div>

        <!-- Full-Width Apple-Style Dropdown Panel (Desktop) -->
        <div x-show="activeMenu !== null"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             class="hidden lg:block fixed left-0 right-0 top-[52px] z-20 bg-white/95 border-b border-blue-100 shadow-[0_18px_40px_-14px_rgba(11,42,91,0.16)]"
             style="-webkit-backdrop-filter: blur(24px) saturate(180%); backdrop-filter: blur(24px) saturate(180%);">
            <div class="max-w-5xl mx-auto px-6 py-8">

                <!-- Panel 1: Profil & Program -->
                <div x-show="activeMenu === 'profil'" class="grid grid-cols-3 gap-10">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Mengenal Sekolah</p>
                        <ul class="space-y-2.5">
                            <li><a href="{{ route('public.profile') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Profil &amp; Visi Misi</a></li>
                            <li><a href="{{ route('public.programs.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Program Sekolah</a></li>
                            <li><a href="{{ route('public.curriculums.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Kurikulum Merdeka</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Kegiatan &amp; Sarana</p>
                        <ul class="space-y-2.5">
                            <li><a href="{{ route('public.extracurriculars.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Ekstrakurikuler</a></li>
                            <li><a href="{{ route('public.facilities.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Sarana &amp; Prasarana</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Akuntabilitas Publik</p>
                        <ul class="space-y-2.5">
                            <li><a href="{{ route('public.finances.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Transparansi Dana BOS</a></li>
                            <li><a href="{{ route('public.legal.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Dokumen Legalitas</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Panel 2: Informasi -->
                <div x-show="activeMenu === 'informasi'" class="grid grid-cols-3 gap-10">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Publikasi Sekolah</p>
                        <ul class="space-y-2.5">
                            <li><a href="{{ route('public.articles.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Berita &amp; Kegiatan</a></li>
                            <li><a href="{{ route('public.announcements.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Pengumuman Resmi</a></li>
                            <li><a href="{{ route('public.galleries.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Galeri Dokumentasi</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Layanan PPDB</p>
                        <ul class="space-y-2.5">
                            <li><a href="{{ route('public.ppdb.landing') }}" class="text-[14px] font-medium text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">Alur &amp; Informasi PPDB</a></li>
                            @if($isPpdbGlobalActive)
                                <li><a href="{{ route('public.ppdb.register.show') }}" class="text-[14px] font-medium text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">Formulir Pendaftaran</a></li>
                                <li><a href="{{ route('public.ppdb.check-status') }}" class="text-[14px] font-medium text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">Cek Status Seleksi</a></li>
                            @endif
                        </ul>
                    </div>
                    <div class="bg-[#EEF4FF] rounded-xl p-4 border border-blue-100">
                        <p class="text-xs font-bold text-[#0B2A5B] mb-1">Portal Informasi Resmi</p>
                        <p class="text-xs text-slate-600 leading-relaxed">Ikuti kabar terbaru kegiatan belajar, prestasi murid, dan surat edaran resmi sekolah.</p>
                    </div>
                </div>

                <!-- Panel 3: Direktori -->
                <div x-show="activeMenu === 'direktori'" class="grid grid-cols-3 gap-10">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Warga Sekolah</p>
                        <ul class="space-y-2.5">
                            <li><a href="{{ route('public.teachers.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Guru &amp; Tenaga Pendidik</a></li>
                            <li><a href="{{ route('public.students.index') }}" class="text-[15px] font-semibold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors">Direktori Data Siswa</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Layanan Sekolah</p>
                        <ul class="space-y-2.5">
                            <li><a href="{{ route('public.ppdb.landing') }}" class="text-[14px] font-medium text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">PPDB Online</a></li>
                            <li><a href="{{ route('public.contact.index') }}" class="text-[14px] font-medium text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">Kontak &amp; Layanan</a></li>
                        </ul>
                    </div>
                    <div class="bg-[#EEF4FF] rounded-xl p-4 border border-blue-100">
                        <p class="text-xs font-bold text-[#0B2A5B] mb-1">{{ $siteProfile->name }}</p>
                        <p class="text-xs text-slate-600 leading-relaxed">NPSN {{ $siteProfile->npsn ?? '20334567' }} • Terakreditasi {{ $siteProfile->accreditation ?? 'A' }}</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Full-Width Apple-Style Search Panel -->
        <div x-show="searchOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             class="fixed left-0 right-0 top-14 sm:top-[52px] z-20 bg-white/95 border-b border-blue-100 shadow-[0_18px_40px_-14px_rgba(11,42,91,0.16)]"
             style="-webkit-backdrop-filter: blur(24px) saturate(180%); backdrop-filter: blur(24px) saturate(180%);">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 py-5 sm:py-8">
                <form action="{{ route('public.articles.index') }}" method="GET" class="flex items-center gap-3 border-b border-blue-100 pb-3">
                    <i class="fas fa-search text-[#1E56B8] text-base"></i>
                    <input x-ref="navSearchInput"
                           type="text"
                           name="search"
                           placeholder="Cari berita, kegiatan, atau informasi sekolah..."
                           class="w-full bg-transparent border-0 text-base sm:text-xl font-medium text-[#0B2A5B] placeholder-slate-400 focus:ring-0 px-0">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B2A5B] hover:bg-[#082047] text-white text-xs font-semibold flex-shrink-0 transition-colors">
                        Cari
                    </button>
                </form>

                <div class="mt-4 sm:mt-5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Tautan Cepat</p>
                    <div class="flex flex-wrap gap-x-5 gap-y-2 text-xs font-medium text-[#1E56B8]">
                        <a href="{{ route('public.ppdb.landing') }}" class="hover:text-[#0B2A5B]">PPDB Online</a>
                        <a href="{{ route('public.announcements.index') }}" class="hover:text-[#0B2A5B]">Pengumuman Resmi</a>
                        <a href="{{ route('public.finances.index') }}" class="hover:text-[#0B2A5B]">Transparansi Dana BOS</a>
                        <a href="{{ route('public.teachers.index') }}" class="hover:text-[#0B2A5B]">Guru &amp; Pendidik</a>
                        <a href="{{ route('public.contact.index') }}" class="hover:text-[#0B2A5B]">Kontak Sekolah</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full-Screen Mobile Menu Overlay (Comfortable Touch Targets & Clean Hierarchy) -->
        <div x-show="mobileOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="lg:hidden fixed inset-0 top-14 sm:top-[52px] z-30 bg-white/95 overflow-y-auto px-5 sm:px-6 pt-5 pb-12"
             style="-webkit-backdrop-filter: blur(24px) saturate(180%); backdrop-filter: blur(24px) saturate(180%);">
            <nav class="max-w-md mx-auto divide-y divide-blue-100/80" aria-label="Menu Mobile">
                <a href="{{ route('home') }}" @click="mobileOpen = false" class="flex items-center justify-between py-3.5 font-round text-xl font-bold text-[#0B2A5B]">
                    <span>Beranda</span>
                    @if(request()->routeIs('home'))
                        <span class="h-2 w-2 rounded-full bg-[#FFC21A]"></span>
                    @endif
                </a>

                <div class="py-1">
                    <button type="button" @click="mobileSub = mobileSub === 'profil' ? null : 'profil'" class="w-full flex items-center justify-between py-3 font-round text-xl font-bold text-[#0B2A5B]">
                        <span>Profil &amp; Program</span>
                        <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-200" :class="mobileSub === 'profil' ? 'rotate-180 text-[#1E56B8]' : ''"></i>
                    </button>
                    <div x-show="mobileSub === 'profil'" class="pb-3 pl-3.5 space-y-1 border-l-2 border-[#FFC21A] ml-1">
                        <a href="{{ route('public.profile') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Profil &amp; Visi Misi</a>
                        <a href="{{ route('public.programs.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Program Sekolah</a>
                        <a href="{{ route('public.curriculums.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Kurikulum Merdeka</a>
                        <a href="{{ route('public.extracurriculars.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Ekstrakurikuler</a>
                        <a href="{{ route('public.facilities.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Sarana &amp; Fasilitas</a>
                        <a href="{{ route('public.finances.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Transparansi Dana BOS</a>
                        <a href="{{ route('public.legal.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Dokumen Legalitas</a>
                    </div>
                </div>

                <div class="py-1">
                    <button type="button" @click="mobileSub = mobileSub === 'informasi' ? null : 'informasi'" class="w-full flex items-center justify-between py-3 font-round text-xl font-bold text-[#0B2A5B]">
                        <span>Informasi</span>
                        <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-200" :class="mobileSub === 'informasi' ? 'rotate-180 text-[#1E56B8]' : ''"></i>
                    </button>
                    <div x-show="mobileSub === 'informasi'" class="pb-3 pl-3.5 space-y-1 border-l-2 border-[#FFC21A] ml-1">
                        <a href="{{ route('public.articles.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Berita &amp; Kegiatan</a>
                        <a href="{{ route('public.announcements.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Pengumuman Resmi</a>
                        <a href="{{ route('public.galleries.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Galeri Dokumentasi</a>
                    </div>
                </div>

                <div class="py-1">
                    <button type="button" @click="mobileSub = mobileSub === 'direktori' ? null : 'direktori'" class="w-full flex items-center justify-between py-3 font-round text-xl font-bold text-[#0B2A5B]">
                        <span>Direktori</span>
                        <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-200" :class="mobileSub === 'direktori' ? 'rotate-180 text-[#1E56B8]' : ''"></i>
                    </button>
                    <div x-show="mobileSub === 'direktori'" class="pb-3 pl-3.5 space-y-1 border-l-2 border-[#FFC21A] ml-1">
                        <a href="{{ route('public.teachers.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Guru &amp; Tenaga Pendidik</a>
                        <a href="{{ route('public.students.index') }}" @click="mobileOpen = false" class="block py-1.5 text-[15px] font-medium text-slate-700 hover:text-[#1E56B8]">Direktori Data Siswa</a>
                    </div>
                </div>

                <a href="{{ route('public.contact.index') }}" @click="mobileOpen = false" class="flex items-center justify-between py-3.5 font-round text-xl font-bold text-[#0B2A5B]">
                    <span>Kontak</span>
                </a>

                <div class="pt-5 space-y-3">
                    <a href="{{ route('public.ppdb.landing') }}" @click="mobileOpen = false" class="w-full flex items-center justify-center gap-2 bg-[#FFC21A] hover:bg-[#f0b40e] text-[#0B2A5B] py-3.5 px-5 rounded-xl font-bold text-sm shadow-sm transition-colors">
                        <span>{{ $isPpdbGlobalActive ? 'PPDB Online (Dibuka)' : 'Informasi PPDB' }}</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                    <p class="text-center text-xs text-slate-500">
                        {{ $siteProfile->name }} • NPSN {{ $siteProfile->npsn ?? '20334567' }}
                    </p>
                </div>
            </nav>
        </div>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true, timer: null }" 
             x-init="timer = setTimeout(() => { show = false }, 5000)"
             @mouseenter="clearTimeout(timer)"
             @mouseleave="timer = setTimeout(() => { show = false }, 2500)"
             x-show="show" 
             x-transition
             class="flash-auto-dismiss fixed top-14 inset-x-0 z-40 max-w-2xl mx-auto px-4 sm:px-6 pointer-events-none" 
             role="alert">
            <div class="pointer-events-auto relative overflow-hidden bg-white/95 backdrop-blur-md border border-blue-200 text-[#0B2A5B] px-4 py-3.5 rounded-xl shadow-lg flex items-center gap-3">
                <i class="fas fa-check-circle text-[#1E56B8] flex-shrink-0"></i>
                <div class="flex-1 min-w-0 text-sm font-medium">{{ session('success') }}</div>
                <button @click="clearTimeout(timer); show = false" class="text-[#1E56B8] hover:text-[#0B2A5B] p-1" title="Tutup">
                    <i class="fas fa-times text-sm"></i>
                </button>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-blue-200">
                    <div class="h-full bg-[#1E56B8] animate-progress-5s"></div>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true, timer: null }" 
             x-init="timer = setTimeout(() => { show = false }, 6000)"
             @mouseenter="clearTimeout(timer)"
             @mouseleave="timer = setTimeout(() => { show = false }, 3000)"
             x-show="show" 
             x-transition
             class="flash-auto-dismiss fixed top-14 inset-x-0 z-40 max-w-2xl mx-auto px-4 sm:px-6 pointer-events-none" 
             role="alert">
            <div class="pointer-events-auto relative overflow-hidden bg-[#FFF9E6]/95 backdrop-blur-md border border-[#F2D57E] text-[#0B2A5B] px-4 py-3.5 rounded-xl shadow-lg flex items-center gap-3">
                <i class="fas fa-exclamation-triangle text-[#0B2A5B] flex-shrink-0"></i>
                <div class="flex-1 min-w-0 text-sm font-medium">{{ session('error') }}</div>
                <button @click="clearTimeout(timer); show = false" class="text-[#0B2A5B] p-1" title="Tutup">
                    <i class="fas fa-times text-sm"></i>
                </button>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-[#F2D57E]">
                    <div class="h-full bg-[#0B2A5B] animate-progress-6s"></div>
                </div>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div x-data="{ show: true, timer: null }" 
             x-init="timer = setTimeout(() => { show = false }, 5000)"
             @mouseenter="clearTimeout(timer)"
             @mouseleave="timer = setTimeout(() => { show = false }, 2500)"
             x-show="show" 
             x-transition
             class="flash-auto-dismiss fixed top-14 inset-x-0 z-40 max-w-2xl mx-auto px-4 sm:px-6 pointer-events-none" 
             role="alert">
            <div class="pointer-events-auto relative overflow-hidden bg-white/95 backdrop-blur-md border border-blue-200 text-[#0B2A5B] px-4 py-3.5 rounded-xl shadow-lg flex items-center gap-3">
                <i class="fas fa-info-circle text-[#1E56B8] flex-shrink-0"></i>
                <div class="flex-1 min-w-0 text-sm font-medium">{{ session('info') }}</div>
                <button @click="clearTimeout(timer); show = false" class="text-[#1E56B8] hover:text-[#0B2A5B] p-1" title="Tutup">
                    <i class="fas fa-times text-sm"></i>
                </button>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-blue-200">
                    <div class="h-full bg-[#1E56B8] animate-progress-5s"></div>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content Injection -->
    <main class="min-h-[70vh]">
        @yield('content')
    </main>

    <!-- Back-to-Top Button -->
    <div class="fixed bottom-6 right-6 z-40">
        <button id="back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="h-10 w-10 rounded-full bg-[#0B2A5B] hover:bg-[#1E56B8] text-white flex items-center justify-center shadow-md transition-opacity duration-200 opacity-0 pointer-events-none border border-white/15" title="Kembali ke atas">
            <i class="fas fa-chevron-up text-xs"></i>
        </button>
    </div>

    <!-- Official School Footer (Navy #0B2A5B + garis aksen Kuning #FFC21A) -->
    <footer class="bg-[#0B2A5B] text-blue-100 pt-12 sm:pt-16 pb-8 sm:pb-10 border-t-4 border-[#FFC21A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10 pb-10 sm:pb-12 border-b border-white/15">
                
                <!-- Col 1: Identity & Credentials -->
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-4 mb-4">
                        @if($siteProfile->logo)
                            <img src="{{ asset('storage/' . $siteProfile->logo) }}" alt="Logo {{ $siteProfile->name }}" class="h-14 w-14 rounded-xl object-contain bg-white/95 p-1 border border-white/20 shadow-sm flex-shrink-0">
                        @else
                            <div class="h-14 w-14 rounded-xl bg-[#1E56B8] flex items-center justify-center text-[#FFC21A] border border-white/20 flex-shrink-0">
                                <i class="fas fa-school text-2xl"></i>
                            </div>
                        @endif
                        <div>
                            <h3 class="font-round text-white font-bold text-lg leading-tight">{{ $siteProfile->name }}</h3>
                            <span class="text-xs text-[#FFC21A] font-medium">NPSN: {{ $siteProfile->npsn ?? '20334567' }} • Akreditasi {{ $siteProfile->accreditation ?? 'A' }}</span>
                        </div>
                    </div>

                    <p class="text-blue-100/85 text-sm leading-relaxed mb-6 max-w-md">
                        {{ $siteProfile->vision ?? 'Mewujudkan generasi cerdas berkarakter, berakhlak mulia, dan berdaya saing berlandaskan iman dan taqwa.' }}
                    </p>

                    <div class="flex items-center gap-2.5">
                        @if($fb = $siteSettings['social_facebook'] ?? '')
                            <a href="{{ $fb }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="h-9 w-9 rounded-lg bg-white/10 hover:bg-[#1E56B8] border border-white/15 flex items-center justify-center text-white transition-colors">
                                <i class="fab fa-facebook-f text-xs"></i>
                            </a>
                        @endif
                        @if($ig = $siteSettings['social_instagram'] ?? '')
                            <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="h-9 w-9 rounded-lg bg-white/10 hover:bg-[#1E56B8] border border-white/15 flex items-center justify-center text-white transition-colors">
                                <i class="fab fa-instagram text-xs"></i>
                            </a>
                        @endif
                        @if($yt = $siteSettings['social_youtube'] ?? '')
                            <a href="{{ $yt }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="h-9 w-9 rounded-lg bg-white/10 hover:bg-[#1E56B8] border border-white/15 flex items-center justify-center text-white transition-colors">
                                <i class="fab fa-youtube text-xs"></i>
                            </a>
                        @endif
                        <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="h-9 w-9 rounded-lg bg-white/10 hover:bg-[#1E56B8] border border-white/15 flex items-center justify-center text-white transition-colors">
                            <i class="fab fa-whatsapp text-sm"></i>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="lg:col-span-2">
                    <h4 class="text-white font-semibold text-sm mb-4">Profil &amp; Akademik</h4>
                    <ul class="space-y-2.5 text-[13px] text-blue-100/80">
                        <li><a href="{{ route('public.profile') }}" class="hover:text-[#FFC21A] transition-colors">Profil Sekolah</a></li>
                        <li><a href="{{ route('public.programs.index') }}" class="hover:text-[#FFC21A] transition-colors">Program Sekolah</a></li>
                        <li><a href="{{ route('public.curriculums.index') }}" class="hover:text-[#FFC21A] transition-colors">Kurikulum Merdeka</a></li>
                        <li><a href="{{ route('public.extracurriculars.index') }}" class="hover:text-[#FFC21A] transition-colors">Ekstrakurikuler</a></li>
                        <li><a href="{{ route('public.teachers.index') }}" class="hover:text-[#FFC21A] transition-colors">Guru &amp; Tenaga Pendidik</a></li>
                        <li><a href="{{ route('public.students.index') }}" class="hover:text-[#FFC21A] transition-colors">Direktori Siswa</a></li>
                        <li><a href="{{ route('public.facilities.index') }}" class="hover:text-[#FFC21A] transition-colors">Sarana &amp; Fasilitas</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan & Informasi -->
                <div class="lg:col-span-2">
                    <h4 class="text-white font-semibold text-sm mb-4">Layanan &amp; Publikasi</h4>
                    <ul class="space-y-2.5 text-[13px] text-blue-100/80">
                        <li><a href="{{ route('public.ppdb.landing') }}" class="hover:text-[#FFC21A] transition-colors">PPDB Online</a></li>
                        @if($isPpdbGlobalActive)
                        <li><a href="{{ route('public.ppdb.check-status') }}" class="hover:text-[#FFC21A] transition-colors">Cek Status Seleksi</a></li>
                        @endif
                        <li><a href="{{ route('public.articles.index') }}" class="hover:text-[#FFC21A] transition-colors">Berita &amp; Kegiatan</a></li>
                        <li><a href="{{ route('public.announcements.index') }}" class="hover:text-[#FFC21A] transition-colors">Papan Pengumuman</a></li>
                        <li><a href="{{ route('public.galleries.index') }}" class="hover:text-[#FFC21A] transition-colors">Dokumentasi Foto</a></li>
                        <li><a href="{{ route('public.finances.index') }}" class="hover:text-[#FFC21A] transition-colors">Transparansi BOS</a></li>
                        <li><a href="{{ route('public.legal.index') }}" class="hover:text-[#FFC21A] transition-colors">Dokumen Legalitas</a></li>
                    </ul>
                </div>

                <!-- Col 4: Kontak & Alamat -->
                <div class="lg:col-span-3">
                    <h4 class="text-white font-semibold text-sm mb-4">Alamat &amp; Jam Layanan</h4>
                    <ul class="space-y-3 text-[13px] text-blue-100/85">
                        <li class="flex items-start gap-2.5 leading-relaxed">
                            <i class="fas fa-map-marker-alt text-[#FFC21A] mt-1 flex-shrink-0 text-xs"></i>
                            <span>{{ $siteSettings['site_address'] ?? $siteProfile->address }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-phone text-[#FFC21A] flex-shrink-0 text-xs"></i>
                            <a href="tel:{{ $siteSettings['site_phone'] ?? $siteProfile->phone }}" class="hover:text-white transition-colors">{{ $siteSettings['site_phone'] ?? $siteProfile->phone }}</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-envelope text-[#FFC21A] flex-shrink-0 text-xs"></i>
                            <a href="mailto:{{ $siteSettings['site_email'] ?? $siteProfile->email }}" class="hover:text-white transition-colors truncate">{{ $siteSettings['site_email'] ?? $siteProfile->email }}</a>
                        </li>
                        <li class="flex items-start gap-2.5 pt-1">
                            <i class="far fa-clock text-blue-200 mt-0.5 flex-shrink-0 text-xs"></i>
                            <div class="text-xs text-blue-100/80 space-y-0.5">
                                <span class="block font-semibold text-white">Jam Pembelajaran</span>
                                <span class="block">Senin–Kamis: 07.00 – 12.30 WIB</span>
                                <span class="block">Jumat–Sabtu: 07.00 – 11.00 WIB</span>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-blue-200/80">
                <p>&copy; {{ date('Y') }} {{ $siteProfile->name }}. Seluruh Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('public.contact.index') }}" class="hover:text-white transition-colors">Bantuan &amp; Pengaduan</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const mainHeaderBar = document.getElementById('main-header-bar');
        const backToTopBtn = document.getElementById('back-to-top');
        window.addEventListener('scroll', () => {
            const y = window.scrollY;
            if (y > 10) {
                mainHeaderBar?.classList.remove('bg-white/80');
                mainHeaderBar?.classList.add('bg-white/92', 'shadow-[0_6px_24px_-8px_rgba(11,42,91,0.12)]');
            } else {
                mainHeaderBar?.classList.add('bg-white/80');
                mainHeaderBar?.classList.remove('bg-white/92', 'shadow-[0_6px_24px_-8px_rgba(11,42,91,0.12)]');
            }

            if (y > 400) {
                backToTopBtn?.classList.remove('opacity-0', 'pointer-events-none');
                backToTopBtn?.classList.add('opacity-100', 'pointer-events-auto');
            } else {
                backToTopBtn?.classList.add('opacity-0', 'pointer-events-none');
                backToTopBtn?.classList.remove('opacity-100', 'pointer-events-auto');
            }
        }, { passive: true });

        setTimeout(() => {
            document.querySelectorAll('.flash-auto-dismiss').forEach(el => {
                el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-8px)';
                setTimeout(() => {
                    if (el && el.parentNode) el.remove();
                }, 400);
            });
        }, 5500);
    </script>
    @stack('scripts')
</body>
</html>
