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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f8fafd; color: #1e293b; overflow-x: hidden; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Outfit', sans-serif; }

        /* Radiant Royal Blue Subpage Hero Canvas (Fresh, Prestigious, and Eye-Pleasing) */
        .animated-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 45%, #0284c7 100%);
            position: relative;
        }
        .animated-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.16) 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.25;
            pointer-events: none;
        }
        .animated-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 50% 0%, rgba(255, 255, 255, 0.2) 0%, transparent 65%);
            pointer-events: none;
        }

        /* Subtle Ambient Blur Shapes */
        .float-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
            animation: float 20s infinite ease-in-out;
            pointer-events: none;
        }
        .float-shape:nth-child(1) { width: 440px; height: 440px; background: #60a5fa; top: -15%; right: -5%; animation-delay: 0s; }
        .float-shape:nth-child(2) { width: 400px; height: 400px; background: #34d399; bottom: -15%; left: -5%; animation-delay: -6s; }
        .float-shape:nth-child(3) { width: 320px; height: 320px; background: #fbbf24; top: 25%; left: 35%; animation-delay: -10s; }
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(25px, -20px) scale(1.08); }
        }

        /* Glassmorphism & Elevation */
        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        /* Card Hover Lift */
        .card-hover {
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.28s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.08), 0 4px 12px -2px rgba(15, 23, 42, 0.04);
        }

        /* Image Zoom Effect */
        .img-zoom { overflow: hidden; }
        .img-zoom img { transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
        .img-zoom:hover img { transform: scale(1.06); }

        /* Button Shine */
        .btn-shine {
            position: relative;
            overflow: hidden;
        }
        .btn-shine::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 50%;
            height: 200%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
            transform: rotate(30deg);
            transition: all 0.75s ease;
        }
        .btn-shine:hover::after {
            left: 130%;
        }

        /* Pulse Beacon */
        .pulse-beacon {
            position: relative;
        }
        .pulse-beacon::before {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 9999px;
            background: inherit;
            opacity: 0.75;
            animation: beacon-ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
        }
        @keyframes beacon-ping {
            75%, 100% {
                transform: scale(2.2);
                opacity: 0;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }
        ::-webkit-scrollbar-track {
            background: #f8fafc;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Auto-dismiss progress countdown */
        @keyframes shrinkProgress {
            from { width: 100%; }
            to { width: 0%; }
        }
        .animate-progress-5s {
            animation: shrinkProgress 5s linear forwards;
        }
        .animate-progress-6s {
            animation: shrinkProgress 6s linear forwards;
        }

        /* Subtle floating animation */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .animate-float-slow {
            animation: floatSlow 5s ease-in-out infinite;
        }
        /* Auto-hide / Reveal Navbar on Scroll (Smart Sticky Glass Header) */
        #main-header {
            background-color: rgba(255, 255, 255, 0.80);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(226, 232, 240, 0.65);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            will-change: transform;
        }
        #main-header.header-hidden {
            transform: translateY(-100%);
        }
        #main-header.header-scrolled {
            background-color: rgba(255, 255, 255, 0.92);
            box-shadow: 0 8px 30px -8px rgba(15, 23, 42, 0.08);
            border-bottom-color: rgba(203, 213, 225, 0.8);
        }

        /* Desktop Nav Underline Indicator */
        .nav-underline-item {
            position: relative;
        }
        .nav-underline-item::after {
            content: '';
            position: absolute;
            left: 0.75rem;
            right: 0.75rem;
            bottom: 0.2rem;
            height: 2.5px;
            border-radius: 9999px;
            background: linear-gradient(90deg, #2563eb, #0ea5e9);
            transform: scaleX(0);
            transform-origin: center;
            opacity: 0;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
        }
        .nav-underline-item:hover::after,
        .nav-underline-item.is-active::after {
            transform: scaleX(1);
            opacity: 1;
        }

        /* Clear Keyboard Focus Accessibility */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        [tabindex]:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }
        .animated-bg a:focus-visible,
        .animated-bg button:focus-visible {
            outline-color: #7dd3fc;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    <!-- Global Site State -->
    @php
        $siteProfile = $siteProfile ?? \App\Models\SchoolProfile::instance();
        $siteSettings = \App\Models\Setting::getMany(['site_phone', 'site_email', 'site_address', 'social_instagram', 'social_youtube', 'social_facebook', 'ppdb_is_active']);
        $isPpdbGlobalActive = ($siteSettings['ppdb_is_active'] ?? '1') !== '0' && \App\Models\PpdbWave::current()->exists();
        $rawPhone = $siteSettings['site_phone'] ?? $siteProfile->phone ?? '0271123456';
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }
    @endphp
    @include('partials.page-loader')

    <!-- Main Navigation Header (Sticky Glass Blur & Slimmer) -->
    <header id="main-header" class="sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-[60px] sm:h-[64px]">
                
                <!-- School Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group rounded-xl py-1 pr-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                    <div class="flex-shrink-0">
                        @if($siteProfile->logo)
                            <img src="{{ asset('storage/' . $siteProfile->logo) }}" alt="Logo {{ $siteProfile->name }}" class="h-9 w-9 sm:h-10 sm:w-10 rounded-xl object-cover shadow-sm ring-1 ring-slate-900/10">
                        @else
                            <div class="h-9 w-9 sm:h-10 sm:w-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm">
                                <i class="fas fa-graduation-cap text-base text-blue-100"></i>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <span class="block font-bold text-slate-900 text-sm sm:text-base leading-tight tracking-tight group-hover:text-blue-700 transition-colors truncate">
                            {{ $siteProfile->name }}
                        </span>
                        <span class="block text-[11px] font-medium text-slate-500 leading-tight mt-0.5 truncate">
                            Terakreditasi {{ $siteProfile->accreditation ?? 'A' }}
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden lg:flex items-center gap-1 xl:gap-1.5" aria-label="Navigasi Utama">
                    
                    <!-- 1. Beranda -->
                    <a href="{{ route('home') }}"
                       class="nav-underline-item px-3 xl:px-3.5 py-2 text-[13px] xl:text-sm rounded-xl transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2 {{ request()->routeIs('home') ? 'is-active text-blue-700 font-bold' : 'text-slate-600 font-semibold hover:text-blue-700 hover:bg-slate-50' }}">
                        Beranda
                    </a>

                    <!-- 2. Profil & Program -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false" @keydown.escape.window="open = false">
                        @php
                            $isProfilGroupActive = request()->routeIs('public.profile') || request()->routeIs('public.programs.*') || request()->routeIs('public.finances.*') || request()->routeIs('public.curriculums.*') || request()->routeIs('public.legal.*') || request()->routeIs('public.extracurriculars.*') || request()->routeIs('public.facilities.*');
                        @endphp
                        <button @click="open = !open"
                                type="button"
                                :aria-expanded="open"
                                class="nav-underline-item px-3 xl:px-3.5 py-2 text-[13px] xl:text-sm rounded-xl transition-colors duration-200 flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2 {{ $isProfilGroupActive ? 'is-active text-blue-700 font-bold' : 'text-slate-600 font-semibold hover:text-blue-700 hover:bg-slate-50' }}">
                            <span>Profil &amp; Program</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180 text-blue-700' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <!-- Dropdown Panel -->
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200" 
                             x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]" 
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave="transition ease-in duration-150" 
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave-end="opacity-0 -translate-y-1.5 scale-[0.98]" 
                             class="absolute left-0 pt-2.5 w-64 z-50" 
                             style="display: none;">
                            <div class="rounded-2xl shadow-xl border border-slate-200/80 p-1.5 ring-1 ring-slate-900/5 space-y-0.5 bg-white">
                                <a href="{{ route('public.profile') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.profile') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-school w-4 text-center text-blue-600"></i>
                                    <span>Profil &amp; Visi</span>
                                </a>

                                <a href="{{ route('public.programs.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.programs.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-award w-4 text-center text-indigo-600"></i>
                                    <span>Program Unggulan</span>
                                </a>

                                <a href="{{ route('public.curriculums.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.curriculums.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-book-open w-4 text-center text-purple-600"></i>
                                    <span>Kurikulum Merdeka</span>
                                </a>

                                <a href="{{ route('public.extracurriculars.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.extracurriculars.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-shapes w-4 text-center text-indigo-600"></i>
                                    <span>Ekstrakurikuler</span>
                                </a>

                                <a href="{{ route('public.facilities.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.facilities.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-building w-4 text-center text-blue-600"></i>
                                    <span>Sarana Prasarana</span>
                                </a>

                                <a href="{{ route('public.finances.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.finances.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-file-invoice-dollar w-4 text-center text-emerald-600"></i>
                                    <span>Transparansi BOS</span>
                                </a>

                                <div class="my-1 border-t border-slate-100"></div>

                                <a href="{{ route('public.legal.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.legal.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-scale-balanced w-4 text-center text-slate-500"></i>
                                    <span>Dokumen Legalitas</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Informasi & Berita -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false" @keydown.escape.window="open = false">
                        @php
                            $isInformasiGroupActive = request()->routeIs('public.articles.*') || request()->routeIs('public.announcements.*') || request()->routeIs('public.galleries.*');
                        @endphp
                        <button @click="open = !open"
                                type="button"
                                :aria-expanded="open"
                                class="nav-underline-item px-3 xl:px-3.5 py-2 text-[13px] xl:text-sm rounded-xl transition-colors duration-200 flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2 {{ $isInformasiGroupActive ? 'is-active text-blue-700 font-bold' : 'text-slate-600 font-semibold hover:text-blue-700 hover:bg-slate-50' }}">
                            <span>Informasi</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180 text-blue-700' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200" 
                             x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]" 
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave="transition ease-in duration-150" 
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave-end="opacity-0 -translate-y-1.5 scale-[0.98]" 
                             class="absolute left-0 pt-2.5 w-64 z-50" 
                             style="display: none;">
                            <div class="rounded-2xl shadow-xl border border-slate-200/80 p-1.5 ring-1 ring-slate-900/5 space-y-0.5 bg-white">
                                <a href="{{ route('public.articles.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.articles.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-newspaper w-4 text-center text-blue-600"></i>
                                    <span>Berita &amp; Kegiatan</span>
                                </a>

                                <a href="{{ route('public.announcements.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.announcements.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-bullhorn w-4 text-center text-amber-600"></i>
                                    <span>Pengumuman Resmi</span>
                                </a>

                                <a href="{{ route('public.galleries.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.galleries.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-images w-4 text-center text-purple-600"></i>
                                    <span>Galeri Dokumentasi</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Direktori -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false" @keydown.escape.window="open = false">
                        @php
                            $isDirektoriGroupActive = request()->routeIs('public.teachers.*') || request()->routeIs('public.students.*');
                        @endphp
                        <button @click="open = !open"
                                type="button"
                                :aria-expanded="open"
                                class="nav-underline-item px-3 xl:px-3.5 py-2 text-[13px] xl:text-sm rounded-xl transition-colors duration-200 flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2 {{ $isDirektoriGroupActive ? 'is-active text-blue-700 font-bold' : 'text-slate-600 font-semibold hover:text-blue-700 hover:bg-slate-50' }}">
                            <span>Direktori</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180 text-blue-700' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200" 
                             x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]" 
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave="transition ease-in duration-150" 
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave-end="opacity-0 -translate-y-1.5 scale-[0.98]" 
                             class="absolute left-0 pt-2.5 w-64 z-50" 
                             style="display: none;">
                            <div class="rounded-2xl shadow-xl border border-slate-200/80 p-1.5 ring-1 ring-slate-900/5 space-y-0.5 bg-white">
                                <a href="{{ route('public.teachers.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.teachers.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-chalkboard-teacher w-4 text-center text-blue-600"></i>
                                    <span>Guru &amp; Tenaga Pendidik</span>
                                </a>
                                <a href="{{ route('public.students.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.students.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-user-graduate w-4 text-center text-indigo-600"></i>
                                    <span>Direktori Data Siswa</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Kontak -->
                    <a href="{{ route('public.contact.index') }}"
                       class="nav-underline-item px-3 xl:px-3.5 py-2 text-[13px] xl:text-sm rounded-xl transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2 {{ request()->routeIs('public.contact.*') ? 'is-active text-blue-700 font-bold' : 'text-slate-600 font-semibold hover:text-blue-700 hover:bg-slate-50' }}">
                        Kontak
                    </a>
                </nav>

                <!-- Right Action Cluster: PPDB CTA Button -->
                <div class="hidden lg:flex items-center gap-2">
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false" @keydown.escape.window="open = false">
                        <button type="button" 
                                @click="open = !open" 
                                :aria-expanded="open"
                                class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-600 hover:from-blue-500 hover:via-blue-600 hover:to-indigo-600 text-white px-4 py-2 rounded-full text-xs xl:text-sm font-semibold shadow-sm hover:shadow-md transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2 cursor-pointer">
                            <span class="h-2 w-2 rounded-full flex-shrink-0 {{ $isPpdbGlobalActive ? 'bg-emerald-300' : 'bg-amber-300' }}"></span>
                            <span class="whitespace-nowrap">{{ $isPpdbGlobalActive ? 'PPDB Online' : 'Info PPDB' }}</span>
                            <svg class="w-3.5 h-3.5 text-blue-100 transition-transform duration-200 flex-shrink-0" :class="open ? 'rotate-180 text-white' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <!-- PPDB Dropdown Menu -->
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200" 
                             x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]" 
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave="transition ease-in duration-150" 
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave-end="opacity-0 -translate-y-1.5 scale-[0.98]" 
                             class="absolute right-0 top-full pt-2.5 w-64 z-50" 
                             style="display: none;">
                            <div class="rounded-2xl shadow-xl border border-slate-200/80 p-1.5 ring-1 ring-slate-900/5 space-y-0.5 bg-white">
                                <a href="{{ route('public.ppdb.landing') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.ppdb.landing') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                    <i class="fas fa-info-circle w-4 text-center text-blue-600"></i>
                                    <span class="flex-1">Informasi &amp; Alur PPDB</span>
                                </a>

                                @if($isPpdbGlobalActive)
                                    <a href="{{ route('public.ppdb.register.show') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.ppdb.register.*') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                        <i class="fas fa-user-plus w-4 text-center text-emerald-600"></i>
                                        <span class="flex-1">Daftar Siswa Baru</span>
                                    </a>

                                    <a href="{{ route('public.ppdb.check-status') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.ppdb.check-status*') || request()->routeIs('public.ppdb.status.*') || request()->routeIs('public.ppdb.card') ? 'bg-blue-50/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700' }}">
                                        <i class="fas fa-search w-4 text-center text-indigo-600"></i>
                                        <span class="flex-1">Cek Status Seleksi</span>
                                    </a>
                                @else
                                    <div class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm text-slate-400 cursor-not-allowed">
                                        <span class="flex items-center gap-3">
                                            <i class="fas fa-lock w-4 text-center"></i>
                                            <span>Pendaftaran</span>
                                        </span>
                                        <span class="text-[11px] font-semibold bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">Segera</span>
                                    </div>
                                @endif

                                <div class="my-1 border-t border-slate-100"></div>

                                <a href="{{ route('public.contact.index') }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-700 transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                                    <i class="fas fa-headset w-4 text-center text-slate-400"></i>
                                    <span>Pusat Bantuan PPDB</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Toggle Cluster (Touch-friendly >= 44px targets) -->
                <div class="flex items-center gap-2 lg:hidden">
                    <a href="{{ route('public.ppdb.landing') }}" class="btn-shine inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-600 text-white px-3.5 py-2 rounded-full text-xs font-bold shadow-md shadow-blue-600/25 border border-blue-500/40 min-h-[40px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                        <i class="fas {{ $isPpdbGlobalActive ? 'fa-rocket' : 'fa-bullhorn' }} text-[11px] text-blue-100"></i>
                        <span>PPDB</span>
                        @if($isPpdbGlobalActive)
                            <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse" aria-label="Dibuka"></span>
                        @endif
                    </a>
                    <button id="mobile-toggle"
                            type="button"
                            aria-expanded="false"
                            aria-controls="mobile-nav"
                            aria-label="Menu Navigasi"
                            class="h-11 w-11 flex items-center justify-center rounded-xl bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-blue-700 active:scale-95 transition border border-slate-200/80 shadow-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                        <i class="fas fa-bars text-lg" id="mobile-icon"></i>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Navigation Panel -->
        <div id="mobile-nav" class="hidden lg:hidden border-t border-slate-200/80 bg-white max-h-[85vh] overflow-y-auto shadow-xl rounded-b-3xl">
            <div class="px-4 py-4 space-y-1">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-3 min-h-[48px] rounded-xl text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <i class="fas fa-home w-5 text-center {{ request()->routeIs('home') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                    <span class="flex-1">Beranda</span>
                </a>

                <!-- Mobile Profil & Program Dropdown -->
                <div x-data="{ open: {{ $isProfilGroupActive ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button" :aria-expanded="open" class="w-full flex items-center justify-between px-3.5 py-3 min-h-[48px] rounded-xl text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ $isProfilGroupActive ? 'text-blue-700 bg-blue-50/80' : 'text-slate-700 hover:bg-slate-50' }}">
                        <span class="flex items-center gap-3">
                            <i class="fas fa-school w-5 text-center {{ $isProfilGroupActive ? 'text-blue-600' : 'text-slate-400' }}"></i>
                            <span>Profil &amp; Program</span>
                        </span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-blue-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="pl-6 pr-2 py-1 space-y-0.5"
                         style="display: none;">
                        <a href="{{ route('public.profile') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.profile') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Profil &amp; Visi Misi
                        </a>
                        <a href="{{ route('public.programs.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.programs.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Program Unggulan
                        </a>
                        <a href="{{ route('public.curriculums.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.curriculums.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Kurikulum Merdeka
                        </a>
                        <a href="{{ route('public.extracurriculars.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.extracurriculars.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Ekstrakurikuler
                        </a>
                        <a href="{{ route('public.facilities.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.facilities.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Sarana &amp; Fasilitas
                        </a>
                        <a href="{{ route('public.finances.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.finances.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Transparansi Dana BOS
                        </a>
                        <a href="{{ route('public.legal.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.legal.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Dokumen Legalitas Sekolah
                        </a>
                    </div>
                </div>

                <!-- Mobile Informasi Dropdown -->
                <div x-data="{ open: {{ $isInformasiGroupActive ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button" :aria-expanded="open" class="w-full flex items-center justify-between px-3.5 py-3 min-h-[48px] rounded-xl text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ $isInformasiGroupActive ? 'text-blue-700 bg-blue-50/80' : 'text-slate-700 hover:bg-slate-50' }}">
                        <span class="flex items-center gap-3">
                            <i class="fas fa-newspaper w-5 text-center {{ $isInformasiGroupActive ? 'text-blue-600' : 'text-slate-400' }}"></i>
                            <span>Informasi &amp; Berita</span>
                        </span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-blue-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="pl-6 pr-2 py-1 space-y-0.5"
                         style="display: none;">
                        <a href="{{ route('public.articles.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.articles.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Berita &amp; Kegiatan
                        </a>
                        <a href="{{ route('public.announcements.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.announcements.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Pengumuman Resmi
                        </a>
                        <a href="{{ route('public.galleries.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.galleries.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Galeri Dokumentasi
                        </a>
                    </div>
                </div>

                <!-- Mobile Direktori Dropdown -->
                <div x-data="{ open: {{ $isDirektoriGroupActive ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button" :aria-expanded="open" class="w-full flex items-center justify-between px-3.5 py-3 min-h-[48px] rounded-xl text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ $isDirektoriGroupActive ? 'text-blue-700 bg-blue-50/80' : 'text-slate-700 hover:bg-slate-50' }}">
                        <span class="flex items-center gap-3">
                            <i class="fas fa-users w-5 text-center {{ $isDirektoriGroupActive ? 'text-blue-600' : 'text-slate-400' }}"></i>
                            <span>Direktori</span>
                        </span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-blue-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="pl-6 pr-2 py-1 space-y-0.5"
                         style="display: none;">
                        <a href="{{ route('public.teachers.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.teachers.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Guru &amp; Tenaga Pendidik
                        </a>
                        <a href="{{ route('public.students.index') }}" class="flex items-center py-2.5 px-3 min-h-[48px] rounded-xl text-sm font-medium transition {{ request()->routeIs('public.students.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Direktori Data Siswa
                        </a>
                    </div>
                </div>

                <a href="{{ route('public.contact.index') }}" class="flex items-center gap-3 px-3.5 py-3 min-h-[48px] rounded-xl text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ request()->routeIs('public.contact.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <i class="fas fa-envelope w-5 text-center {{ request()->routeIs('public.contact.*') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                    <span class="flex-1">Kontak Kami</span>
                </a>

                <div class="pt-3 mt-2 border-t border-slate-100 space-y-2">
                    <a href="{{ route('public.ppdb.landing') }}" class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-xl font-semibold text-sm shadow-sm transition">
                        <span class="h-2 w-2 rounded-full {{ $isPpdbGlobalActive ? 'bg-emerald-300' : 'bg-amber-300' }}"></span>
                        <span>{{ $isPpdbGlobalActive ? 'PPDB Online (Dibuka)' : 'Informasi PPDB' }}</span>
                    </a>
                    @if($isPpdbGlobalActive)
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <a href="{{ route('public.ppdb.register.show') }}" class="flex items-center justify-center gap-1.5 py-2.5 px-3 min-h-[48px] rounded-xl bg-slate-50 text-slate-700 font-semibold border border-slate-200 hover:bg-slate-100 transition text-center">
                            Formulir Daftar
                        </a>
                        <a href="{{ route('public.ppdb.check-status') }}" class="flex items-center justify-center gap-1.5 py-2.5 px-3 min-h-[48px] rounded-xl bg-slate-50 text-slate-700 font-semibold border border-slate-200 hover:bg-slate-100 transition text-center">
                            Cek Status
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages (Auto-dismiss with Smooth Fade Out & Progress Bar) -->
    @if(session('success'))
        <div x-data="{ show: true, timer: null }" 
             x-init="timer = setTimeout(() => { show = false }, 5000)"
             @mouseenter="clearTimeout(timer)"
             @mouseleave="timer = setTimeout(() => { show = false }, 2500)"
             x-show="show" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-3 scale-98"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-350"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-3 scale-98"
             class="flash-auto-dismiss max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" 
             role="alert">
            <div class="relative overflow-hidden bg-emerald-50 border border-emerald-300/80 text-emerald-950 px-5 py-4 rounded-2xl flex items-center gap-3.5 shadow-sm shadow-emerald-500/10 ring-1 ring-emerald-500/15">
                <div class="h-10 w-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i class="fas fa-check text-base"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <span class="block text-xs font-bold text-emerald-800 uppercase tracking-wider mb-0.5">Pemberitahuan Berhasil</span>
                    <span class="block text-sm font-medium text-emerald-950 leading-relaxed">{{ session('success') }}</span>
                </div>
                <button @click="clearTimeout(timer); show = false" class="text-emerald-600 hover:text-emerald-900 p-1.5 rounded-lg hover:bg-emerald-100/70 transition" title="Tutup">
                    <i class="fas fa-times text-sm"></i>
                </button>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-200/60">
                    <div class="h-full bg-emerald-500 animate-progress-5s"></div>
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
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-3 scale-98"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-350"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-3 scale-98"
             class="flash-auto-dismiss max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" 
             role="alert">
            <div class="relative overflow-hidden bg-rose-50 border border-rose-300/80 text-rose-950 px-5 py-4 rounded-2xl flex items-center gap-3.5 shadow-sm shadow-rose-500/10 ring-1 ring-rose-500/15">
                <div class="h-10 w-10 bg-rose-500 text-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i class="fas fa-exclamation-triangle text-base"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <span class="block text-xs font-bold text-rose-800 uppercase tracking-wider mb-0.5">Pemberitahuan Peringatan</span>
                    <span class="block text-sm font-medium text-rose-950 leading-relaxed">{{ session('error') }}</span>
                </div>
                <button @click="clearTimeout(timer); show = false" class="text-rose-600 hover:text-rose-900 p-1.5 rounded-lg hover:bg-rose-100/70 transition" title="Tutup">
                    <i class="fas fa-times text-sm"></i>
                </button>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-rose-200/60">
                    <div class="h-full bg-rose-500 animate-progress-6s"></div>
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
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-3 scale-98"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-350"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-3 scale-98"
             class="flash-auto-dismiss max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" 
             role="alert">
            <div class="relative overflow-hidden bg-sky-50 border border-sky-300/80 text-sky-950 px-5 py-4 rounded-2xl flex items-center gap-3.5 shadow-sm shadow-sky-500/10 ring-1 ring-sky-500/15">
                <div class="h-10 w-10 bg-sky-500 text-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i class="fas fa-info-circle text-base"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <span class="block text-xs font-bold text-sky-800 uppercase tracking-wider mb-0.5">Informasi</span>
                    <span class="block text-sm font-medium text-sky-950 leading-relaxed">{{ session('info') }}</span>
                </div>
                <button @click="clearTimeout(timer); show = false" class="text-sky-600 hover:text-sky-900 p-1.5 rounded-lg hover:bg-sky-100/70 transition" title="Tutup">
                    <i class="fas fa-times text-sm"></i>
                </button>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-sky-200/60">
                    <div class="h-full bg-sky-500 animate-progress-5s"></div>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content Injection -->
    <main class="min-h-[70vh]">
        @yield('content')
    </main>

    <!-- Smooth Back-to-Top Button -->
    <div class="fixed bottom-6 right-6 z-40">
        <button id="back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="h-11 w-11 rounded-full bg-slate-900/90 hover:bg-slate-900 text-white flex items-center justify-center shadow-xl shadow-black/20 hover:scale-110 transition-all duration-300 opacity-0 pointer-events-none border border-white/10 backdrop-blur" title="Kembali ke atas">
            <i class="fas fa-chevron-up text-sm"></i>
        </button>
    </div>

    <!-- Official School Footer -->
    <footer class="relative overflow-hidden bg-[#09152b] text-slate-300 pt-20 pb-10 border-t border-blue-900/40">
        <!-- Ambient bottom glow -->
        <div class="absolute -bottom-20 left-1/4 w-96 h-96 bg-blue-600/15 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute -top-20 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-[140px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-14 border-b border-white/10">
                
                <!-- Col 1: Identity & Credentials (Col 5) -->
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-3.5 mb-5">
                        @if($siteProfile->logo)
                            <img src="{{ asset('storage/' . $siteProfile->logo) }}" alt="Logo {{ $siteProfile->name }}" class="h-14 w-14 rounded-2xl object-cover shadow-lg ring-2 ring-white/10">
                        @else
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-tr from-sky-500 via-blue-600 to-indigo-700 flex items-center justify-center text-white shadow-lg ring-2 ring-white/10">
                                <i class="fas fa-graduation-cap text-2xl text-white"></i>
                            </div>
                        @endif
                        <div>
                            <h3 class="text-white font-black text-xl tracking-tight leading-tight">{{ $siteProfile->name }}</h3>
                            <span class="text-xs text-sky-400 font-semibold tracking-wider uppercase">Sekolah Dasar Negeri</span>
                        </div>
                    </div>

                    <p class="text-slate-400 text-sm leading-relaxed mb-6 max-w-md">
                        {{ $siteProfile->vision ?? 'Mewujudkan generasi cerdas berkarakter, berakhlak mulia, dan berdaya saing global berlandaskan iman dan taqwa.' }}
                    </p>

                    <!-- Official Accreditation & NPSN Badges -->
                    <div class="flex flex-wrap gap-2.5 mb-6">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/5 border border-white/10 text-xs font-semibold text-slate-200">
                            <i class="fas fa-award text-blue-400"></i> Akreditasi {{ $siteProfile->accreditation ?? 'A (Unggul)' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/5 border border-white/10 text-xs font-semibold text-slate-200">
                            <i class="fas fa-id-card text-sky-400"></i> NPSN: {{ $siteProfile->npsn ?? '20334567' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/5 border border-white/10 text-xs font-semibold text-slate-200">
                            <i class="fas fa-child text-emerald-400"></i> Sekolah Ramah Anak
                        </span>
                    </div>

                    <!-- Social Media Links -->
                    <div class="flex items-center gap-3">
                        @if($fb = $siteSettings['social_facebook'] ?? '')
                            <a href="{{ $fb }}" target="_blank" rel="noopener noreferrer" class="h-10 w-10 rounded-xl bg-white/5 hover:bg-blue-600 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white transition-all hover:scale-110">
                                <i class="fab fa-facebook-f text-sm"></i>
                            </a>
                        @endif
                        @if($ig = $siteSettings['social_instagram'] ?? '')
                            <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="h-10 w-10 rounded-xl bg-white/5 hover:bg-gradient-to-tr hover:from-blue-500 hover:to-indigo-600 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white transition-all hover:scale-110">
                                <i class="fab fa-instagram text-sm"></i>
                            </a>
                        @endif
                        @if($yt = $siteSettings['social_youtube'] ?? '')
                            <a href="{{ $yt }}" target="_blank" rel="noopener noreferrer" class="h-10 w-10 rounded-xl bg-white/5 hover:bg-red-600 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white transition-all hover:scale-110">
                                <i class="fab fa-youtube text-sm"></i>
                            </a>
                        @endif
                        <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" rel="noopener noreferrer" class="h-10 w-10 rounded-xl bg-white/5 hover:bg-emerald-600 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white transition-all hover:scale-110">
                            <i class="fab fa-whatsapp text-sm"></i>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Quick Links (Col 2) -->
                <div class="lg:col-span-2">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-5 flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-sky-500 rounded-full"></span> Jelajahi
                    </h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('public.profile') }}" class="text-slate-400 hover:text-sky-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-sky-500"></i> Profil Sekolah</a></li>
                        <li><a href="{{ route('public.programs.index') }}" class="text-slate-400 hover:text-sky-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-sky-500"></i> Program Unggulan</a></li>
                        <li><a href="{{ route('public.curriculums.index') }}" class="text-slate-400 hover:text-sky-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-sky-500"></i> Kurikulum Merdeka</a></li>
                        <li><a href="{{ route('public.extracurriculars.index') }}" class="text-slate-400 hover:text-sky-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-sky-500"></i> Ekstrakurikuler</a></li>
                        <li><a href="{{ route('public.teachers.index') }}" class="text-slate-400 hover:text-sky-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-sky-500"></i> Guru & Tenaga Pendidik</a></li>
                        <li><a href="{{ route('public.students.index') }}" class="text-slate-400 hover:text-sky-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-sky-500"></i> Direktori Siswa</a></li>
                        <li><a href="{{ route('public.facilities.index') }}" class="text-slate-400 hover:text-sky-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-sky-500"></i> Sarana & Fasilitas</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan & Informasi (Col 2) -->
                <div class="lg:col-span-2">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-5 flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-emerald-500 rounded-full"></span> Informasi
                    </h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('public.ppdb.landing') }}" class="text-slate-400 hover:text-emerald-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-emerald-500"></i> PPDB Online</a></li>
                        @if($isPpdbGlobalActive)
                        <li><a href="{{ route('public.ppdb.check-status') }}" class="text-slate-400 hover:text-emerald-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-emerald-500"></i> Cek Status Seleksi</a></li>
                        @endif
                        <li><a href="{{ route('public.articles.index') }}" class="text-slate-400 hover:text-emerald-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-emerald-500"></i> Berita & Kegiatan</a></li>
                        <li><a href="{{ route('public.announcements.index') }}" class="text-slate-400 hover:text-emerald-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-emerald-500"></i> Papan Pengumuman</a></li>
                        <li><a href="{{ route('public.galleries.index') }}" class="text-slate-400 hover:text-emerald-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-emerald-500"></i> Dokumentasi Foto</a></li>
                        <li><a href="{{ route('public.finances.index') }}" class="text-slate-400 hover:text-emerald-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-emerald-500"></i> Transparansi BOS</a></li>
                        <li><a href="{{ route('public.legal.index') }}" class="text-slate-400 hover:text-emerald-400 transition flex items-center gap-2"><i class="fas fa-angle-right text-[10px] text-emerald-500"></i> Dokumen Legalitas</a></li>
                    </ul>
                </div>

                <!-- Col 4: Kontak & Alamat (Col 3) -->
                <div class="lg:col-span-3">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-5 flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-blue-500 rounded-full"></span> Hubungi Kami
                    </h4>
                    <ul class="space-y-3.5 text-xs">
                        <li class="flex items-start gap-3 text-slate-400 leading-relaxed">
                            <i class="fas fa-map-marker-alt text-blue-400 mt-1 flex-shrink-0"></i>
                            <span>{{ $siteSettings['site_address'] ?? $siteProfile->address }}</span>
                        </li>
                        <li class="flex items-center gap-3 text-slate-400">
                            <i class="fas fa-phone text-emerald-400 flex-shrink-0"></i>
                            <a href="tel:{{ $siteSettings['site_phone'] ?? $siteProfile->phone }}" class="hover:text-white transition">{{ $siteSettings['site_phone'] ?? $siteProfile->phone }}</a>
                        </li>
                        <li class="flex items-center gap-3 text-slate-400">
                            <i class="fas fa-envelope text-sky-400 flex-shrink-0"></i>
                            <a href="mailto:{{ $siteSettings['site_email'] ?? $siteProfile->email }}" class="hover:text-white transition">{{ $siteSettings['site_email'] ?? $siteProfile->email }}</a>
                        </li>
                        <li class="flex items-start gap-3 text-slate-400">
                            <i class="far fa-clock text-blue-400 mt-0.5 flex-shrink-0"></i>
                            <div>
                                <span class="block font-bold text-slate-300">Jam Pembelajaran:</span>
                                <span class="block text-[11px]">Senin - Kamis: 07.00 - 12.30 WIB</span>
                                <span class="block text-[11px]">Jumat - Sabtu: 07.00 - 11.00 WIB</span>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Footer Bottom Note & Copyright -->
            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} <strong>{{ $siteProfile->name }}</strong>. Seluruh Hak Cipta Dilindungi Undang-Undang.</p>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1 text-slate-400">
                        <i class="fas fa-shield-halved text-emerald-400"></i> Portal Resmi Sekolah
                    </span>
                    <span>•</span>
                    <a href="{{ route('public.contact.index') }}" class="hover:text-slate-300 transition">Bantuan & Pengaduan</a>
                    <span>•</span>
                    <a href="{{ route('login') }}" class="hover:text-slate-300 transition">Portal Guru & Staf</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Core Scripts -->
    <script>
        // Mobile Navigation Toggle
        const mobileToggle = document.getElementById('mobile-toggle');
        const mobileNav = document.getElementById('mobile-nav');
        const mobileIcon = document.getElementById('mobile-icon');
        let isMobileNavOpen = false;

        mobileToggle?.addEventListener('click', () => {
            isMobileNavOpen = !isMobileNavOpen;
            mobileNav.classList.toggle('hidden');
            mobileToggle.setAttribute('aria-expanded', isMobileNavOpen ? 'true' : 'false');
            if (mobileIcon) {
                mobileIcon.className = isMobileNavOpen ? 'fas fa-times text-lg' : 'fas fa-bars text-lg';
            }
        });

        mobileNav?.querySelectorAll('a[href]').forEach(link => {
            link.addEventListener('click', () => {
                isMobileNavOpen = false;
                mobileNav.classList.add('hidden');
                mobileToggle?.setAttribute('aria-expanded', 'false');
                if (mobileIcon) {
                    mobileIcon.className = 'fas fa-bars text-lg';
                }
            });
        });

        // Smart Sticky Navbar (Auto-hide on scroll down, reveal on scroll up)
        const mainHeader = document.getElementById('main-header');
        let lastScrollY = window.pageYOffset || document.documentElement.scrollTop;
        const scrollThreshold = 8;

        window.addEventListener('scroll', () => {
            const currentScrollY = window.pageYOffset || document.documentElement.scrollTop;

            // Header background shadow elevation when scrolled
            if (currentScrollY > 20) {
                mainHeader?.classList.add('header-scrolled');
            } else {
                mainHeader?.classList.remove('header-scrolled');
            }

            // Always show header at top of page or when scrolling bounces negative
            if (currentScrollY <= 60) {
                mainHeader?.classList.remove('header-hidden');
                lastScrollY = currentScrollY <= 0 ? 0 : currentScrollY;
                return;
            }

            // Do not hide navbar if mobile menu is currently open
            if (isMobileNavOpen) {
                mainHeader?.classList.remove('header-hidden');
                lastScrollY = currentScrollY;
                return;
            }

            // Ignore scroll changes smaller than threshold (prevents jitter)
            if (Math.abs(currentScrollY - lastScrollY) < scrollThreshold) {
                return;
            }

            if (currentScrollY > lastScrollY) {
                // Scrolling down -> hide navbar (slide up out of view)
                mainHeader?.classList.add('header-hidden');
            } else {
                // Scrolling up -> show navbar (slide down into view)
                mainHeader?.classList.remove('header-hidden');
            }

            lastScrollY = currentScrollY;
        }, { passive: true });

        // Back to Top Button visibility
        const backToTopBtn = document.getElementById('back-to-top');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) {
                backToTopBtn?.classList.remove('opacity-0', 'pointer-events-none');
                backToTopBtn?.classList.add('opacity-100', 'pointer-events-auto');
            } else {
                backToTopBtn?.classList.add('opacity-0', 'pointer-events-none');
                backToTopBtn?.classList.remove('opacity-100', 'pointer-events-auto');
            }
        });

        // Auto-dismiss flash notifications fallback
        setTimeout(() => {
            document.querySelectorAll('.flash-auto-dismiss').forEach(el => {
                el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    if (el && el.parentNode) {
                        el.remove();
                    }
                }, 400);
            });
        }, 5500);
    </script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 750,
            easing: 'ease-out-cubic',
            once: true,
            offset: 40
        });
    </script>
    @stack('scripts')
</body>
</html>
