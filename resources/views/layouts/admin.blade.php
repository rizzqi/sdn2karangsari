<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $pageTitle ?? 'Dashboard') | Admin {{ \App\Models\SchoolProfile::instance()->name }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Outfit', sans-serif; }
        
        .admin-sidebar {
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
        }
        .sidebar-link {
            transition: all 0.15s ease;
            position: relative;
        }
        .sidebar-link:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .sidebar-link.active {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 700;
            border-left: 3px solid #2563eb;
        }
        .sidebar-link.active i {
            color: #2563eb !important;
        }
        .sidebar-sublink {
            transition: all 0.15s ease;
        }
        .sidebar-sublink:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        .sidebar-sublink.active {
            color: #1d4ed8;
            font-weight: 700;
            background: #eff6ff;
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.25);
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.45);
        }

        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased h-full flex flex-col selection:bg-sky-500 selection:text-white" x-data="{ sidebarOpen: false, logoutModalOpen: false }">
    @php
        $siteProfile = \App\Models\SchoolProfile::instance();
        $unreadMessagesCount = \App\Models\ContactMessage::unread()->count();
        $activeAnnouncementsCount = \App\Models\Announcement::active()->count();
        $user = auth()->user();
    @endphp
    @include('partials.page-loader')

    <!-- Floating Toast Notifications -->
    @include('admin.partials.toasts')

    <div class="flex h-screen overflow-hidden">
        
        <!-- Mobile Backdrop -->
        <div x-show="sidebarOpen" 
             @click="sidebarOpen = false" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 bg-slate-950/70 backdrop-blur-sm lg:hidden" 
             x-cloak></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" 
               class="fixed lg:static inset-y-0 left-0 z-50 w-64 admin-sidebar bg-white text-slate-700 flex-shrink-0 flex flex-col transition-transform duration-300 ease-in-out border-r border-slate-200 shadow-xl lg:shadow-none">
            
            <!-- School Brand Header -->
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-white">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group min-w-0">
                    @if($siteProfile->logo)
                        <img src="{{ asset('storage/' . $siteProfile->logo) }}" alt="Logo {{ $siteProfile->name }}" class="h-9 w-9 rounded-xl object-cover ring-1 ring-slate-200 shadow-xs flex-shrink-0">
                    @else
                        <div class="h-9 w-9 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-xs flex-shrink-0">
                            <i class="fas fa-graduation-cap text-sm"></i>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h1 class="text-slate-900 font-bold text-xs leading-tight group-hover:text-blue-600 transition tracking-tight truncate">{{ $siteProfile->name }}</h1>
                        <p class="text-[10px] text-slate-400 font-medium mt-0.5">Admin Sekolah</p>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden h-8 w-8 rounded-lg bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition flex-shrink-0 ml-1">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>

            <!-- Navigation Links (6 Menu Datar Tanpa Label Grup) -->
            <nav class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-1.5 text-xs">
                
                <!-- 1. Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <i class="fa-solid fa-house w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                    <span class="flex-1">Dashboard</span>
                </a>

                <!-- 2. Lihat Siswa -->
                <a href="{{ route('admin.students.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.students.*') || request()->routeIs('admin.classes.*') ? 'active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <i class="fa-solid fa-user-graduate w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                    <span class="flex-1">Lihat Siswa</span>
                </a>

                <!-- 3. Guru & Staf -->
                <a href="{{ route('admin.teachers.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.teachers.*') ? 'active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <i class="fa-solid fa-chalkboard-user w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                    <span class="flex-1">Guru & Staf</span>
                </a>

                <!-- 4. Periksa Pendaftar (PPDB) -->
                @php
                    $activePpdbWave = \App\Models\PpdbWave::where('is_active', true)->first();
                @endphp
                @if($activePpdbWave)
                    <a href="{{ route('admin.ppdb.registrations.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.ppdb.*') ? 'active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-id-card w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                        <span class="flex-1">Periksa Pendaftar</span>
                        <span class="px-1.5 py-0.5 text-[9px] font-bold rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                    </a>
                @endif

                <!-- 5. Berita & Konten -->
                <a href="{{ route('admin.articles.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.articles.*') || request()->routeIs('admin.announcements.*') || request()->routeIs('admin.galleries.*') || request()->routeIs('admin.facilities.*') ? 'active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <i class="fa-solid fa-newspaper w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                    <span class="flex-1">Berita & Informasi</span>
                </a>

                <!-- 6. Pengaturan Beranda & Hero -->
                <a href="{{ route('admin.homepage-settings.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.homepage-settings.*') ? 'active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <i class="fa-solid fa-wand-magic-sparkles w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                    <span class="flex-1">Pengaturan Beranda</span>
                </a>

                <!-- 7. Pengaturan Sekolah -->
                <a href="{{ route('admin.settings.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.settings.*') || request()->routeIs('admin.finances.*') || request()->routeIs('admin.curriculums.*') || request()->routeIs('admin.programs.*') ? 'active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <i class="fa-solid fa-sliders w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                    <span class="flex-1">Pengaturan Sekolah</span>
                </a>

                <!-- 8. Akun & Password Admin -->
                <a href="{{ route('admin.account.edit') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.account.*') ? 'active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <i class="fa-solid fa-user-shield w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                    <span class="flex-1">Akun &amp; Password</span>
                </a>

                <!-- Divider Ringan -->
                <div class="pt-3 my-2 border-t border-slate-100"></div>

                <!-- Pesan Masuk -->
                <a href="{{ route('admin.messages.index') }}" class="sidebar-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.messages.*') ? 'active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                        <span>Pesan Masuk</span>
                    </div>
                    @if($unreadMessagesCount > 0)
                        <span class="bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-xs">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>

                <!-- Lihat Website Publik -->
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="sidebar-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center text-sm text-slate-400 group-hover:text-blue-600 transition"></i>
                        <span>Lihat Website</span>
                    </div>
                    <i class="fas fa-external-link-alt text-[10px] text-slate-400"></i>
                </a>

            </nav>

            <!-- User Profile Card Footer -->
            <div class="p-3 border-t border-slate-100 bg-slate-50/60">
                <div class="flex items-center gap-2.5 p-2 rounded-xl bg-white border border-slate-200/60 shadow-xs">
                    <div class="h-8 w-8 bg-blue-600 text-white rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0">
                        {{ strtoupper(substr($user?->name ?? 'A', 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-800 text-xs font-bold truncate leading-tight">{{ $user?->name ?? 'Admin' }}</p>
                        <p class="text-slate-400 text-[10px] font-medium capitalize mt-0.5 truncate">{{ $user?->role ?? 'Operator' }}</p>
                    </div>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.account.edit') }}" class="h-7 w-7 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-slate-100 flex items-center justify-center transition" title="Akun &amp; Password">
                            <i class="fas fa-user-gear text-xs"></i>
                        </a>
                        <button type="button" @click="logoutModalOpen = true" class="h-7 w-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center transition" title="Keluar">
                            <i class="fas fa-power-off text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden bg-slate-50">
            
            <!-- Modern Topbar Header -->
            <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-xl border-b border-slate-200/80 px-4 sm:px-8 py-3 flex items-center justify-between flex-shrink-0 shadow-sm shadow-slate-200/20">
                <div class="flex items-center gap-3 sm:gap-4">
                    <button @click="sidebarOpen = true" class="lg:hidden h-9 w-9 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 transition" aria-label="Buka Menu">
                        <i class="fas fa-bars text-sm"></i>
                    </button>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base sm:text-lg font-black text-slate-900 leading-tight tracking-tight">@yield('title', $pageTitle ?? 'Panel Kontrol Admin')</h2>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    
                    <!-- Live Clock & Date Badge -->
                    <div class="hidden lg:flex items-center gap-2 text-xs font-semibold text-slate-600 bg-slate-100/90 px-3.5 py-1.5 rounded-xl border border-slate-200/70 shadow-xs">
                        <i class="fas fa-clock text-sky-500 text-xs animate-spin-slow"></i>
                        <span id="live-clock" class="font-mono text-slate-800 font-bold">--:--:-- WIB</span>
                        <span class="text-slate-300">|</span>
                        <span class="text-slate-500">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</span>
                    </div>

                    <!-- Quick Create Action Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-sm transition">
                            <i class="fas fa-plus text-[11px] text-sky-400"></i>
                            <span class="hidden md:inline">Tambah</span>
                            <i class="fas fa-chevron-down text-[10px] opacity-70 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                             class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 divide-y divide-slate-100"
                             x-cloak>
                            <div class="py-1">
                                <a href="{{ route('admin.articles.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <i class="fas fa-pen-nib text-blue-600 w-4"></i> Tulis Berita Baru
                                </a>
                                <a href="{{ route('admin.students.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <i class="fas fa-user-graduate text-blue-600 w-4"></i> Tambah Data Siswa
                                </a>
                                <a href="{{ route('admin.teachers.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <i class="fas fa-chalkboard-teacher text-blue-600 w-4"></i> Tambah Guru / Staf
                                </a>
                                <a href="{{ route('admin.announcements.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <i class="fas fa-bullhorn text-blue-600 w-4"></i> Buat Pengumuman
                                </a>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('admin.galleries.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <i class="fas fa-images text-blue-600 w-4"></i> Unggah Galeri Foto
                                </a>
                                <a href="{{ route('admin.classes.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <i class="fas fa-chalkboard text-blue-600 w-4"></i> Tambah Rombel Kelas
                                </a>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('admin.programs.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <i class="fas fa-chalkboard-user text-blue-600 w-4"></i> Tambah Program Sekolah
                                </a>
                                <a href="{{ route('admin.finances.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <i class="fas fa-file-invoice-dollar text-blue-600 w-4"></i> Tambah Laporan Keuangan
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Messages Alert Shortcut -->
                    <a href="{{ route('admin.messages.index') }}" class="relative h-9 w-9 rounded-xl bg-slate-100 hover:bg-sky-50 hover:text-sky-600 text-slate-600 flex items-center justify-center transition border border-slate-200/60 shadow-xs" title="Pesan Masuk">
                        <i class="fas fa-envelope text-xs"></i>
                        @if($unreadMessagesCount > 0)
                            <span class="absolute -top-1 -right-1 h-4 w-4 bg-rose-500 text-white rounded-full text-[9px] font-black flex items-center justify-center ring-2 ring-white animate-bounce">
                                {{ $unreadMessagesCount > 9 ? '9+' : $unreadMessagesCount }}
                            </span>
                        @endif
                    </a>


                    <!-- User Dropdown Menu -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-2 p-1 pl-2 rounded-xl bg-slate-100/90 hover:bg-slate-200/80 border border-slate-200/70 transition">
                            <span class="text-xs font-bold text-slate-800 hidden sm:inline">{{ Str::limit($user?->name ?? 'Admin', 14) }}</span>
                            <div class="h-7 w-7 rounded-lg bg-gradient-to-tr from-sky-500 to-blue-600 text-white text-[11px] font-black flex items-center justify-center shadow-xs">
                                {{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}
                            </div>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50"
                             x-cloak>
                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-900 leading-tight">{{ $user?->name ?? 'Admin' }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $user?->email ?? 'admin@example.com' }}</p>
                                <span class="inline-block mt-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200/60 uppercase">
                                    {{ $user?->role ?? 'Administrator' }}
                                </span>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('admin.account.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-sky-600 transition">
                                    <i class="fas fa-user-shield text-slate-400 w-4"></i> Akun &amp; Password
                                </a>
                                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-sky-600 transition">
                                    <i class="fas fa-sliders text-slate-400 w-4"></i> Pengaturan Sekolah
                                </a>
                            </div>
                            <div class="pt-1 border-t border-slate-100">
                                <button type="button" @click="logoutModalOpen = true; open = false" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 transition text-left">
                                    <i class="fas fa-arrow-right-from-bracket text-rose-500 w-4"></i> Keluar (Logout)
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </header>

            <!-- Main Page Content View -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-7 custom-scrollbar flex flex-col justify-between">
                <div>
                    @yield('content')
                </div>

                <!-- Admin Footer -->
                <footer class="mt-12 pt-6 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400 font-medium">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-600">{{ $siteProfile->name }}</span>
                        <span>•</span>
                        <span>Panel Administrasi Sekolah v2.0</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center gap-1.5 text-emerald-600 font-semibold">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Server Normal
                        </span>
                        <span>NPSN: <span class="font-mono text-slate-600 font-bold">{{ $siteProfile->npsn ?: '20237731' }}</span></span>
                    </div>
                </footer>
            </main>

        </div>
    </div>

    <!-- Modal Konfirmasi Logout -->
    <div x-show="logoutModalOpen"
         x-cloak
         @keydown.escape.window="logoutModalOpen = false"
         class="fixed inset-0 z-[999999] overflow-y-auto"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div x-show="logoutModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="logoutModalOpen = false"
             class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity"></div>

        <!-- Modal Dialog Content -->
        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div x-show="logoutModalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.stop
                 class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all w-full max-w-md p-6 sm:p-7 border border-slate-200/80">
                
                <!-- Close Button -->
                <button type="button" @click="logoutModalOpen = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-2 rounded-xl transition" title="Tutup">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>

                <div class="flex flex-col items-center text-center">
                    <!-- Icon -->
                    <div class="h-16 w-16 rounded-2xl bg-rose-50 border-2 border-rose-100 text-rose-500 flex items-center justify-center text-2xl shadow-lg shadow-rose-500/15 mb-4 ring-8 ring-rose-500/5">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </div>

                    <!-- Title & Subtitle -->
                    <span class="px-3 py-1 rounded-full text-[10px] font-black tracking-wider uppercase bg-rose-50 text-rose-600 border border-rose-200 mb-2">
                        Konfirmasi Sesi
                    </span>
                    <h3 class="text-lg font-black text-slate-900 leading-tight">
                        Apakah Anda Yakin Ingin Keluar?
                    </h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed max-w-sm">
                        Sesi aktif Anda di panel admin akan diakhiri. Anda perlu memasukkan email dan kata sandi kembali untuk masuk.
                    </p>

                    <!-- Form & Action Buttons -->
                    <div class="flex items-center gap-3 w-full mt-6">
                        <button type="button"
                                @click="logoutModalOpen = false"
                                class="flex-1 py-3 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100 hover:text-slate-800 transition">
                            Batal
                        </button>
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-rose-500 to-red-600 text-white text-xs font-bold shadow-lg shadow-rose-500/25 hover:shadow-rose-500/40 hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-power-off text-xs"></i>
                                <span>Ya, Keluar Sekarang</span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal Peringatan Konfirmasi Hapus (Universal Delete Warning Modal) -->
    <div x-data="{
            open: false,
            title: 'Peringatan Hapus Data!',
            message: 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
            targetForm: null,
            init() {
                window.addEventListener('open-delete-modal', (e) => {
                    this.targetForm = e.detail.form || null;
                    this.message = e.detail.message || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
                    this.title = e.detail.title || 'Peringatan Hapus Data!';
                    this.open = true;
                });
            },
            confirm() {
                if (this.targetForm) {
                    if (window.PageLoader) {
                        window.PageLoader.show('Menghapus data...');
                    }
                    this.targetForm.dataset.confirmed = 'true';
                    this.targetForm.submit();
                }
                this.open = false;
            },
            cancel() {
                this.open = false;
                this.targetForm = null;
            }
         }"
         x-show="open"
         x-cloak
         @keydown.escape.window="cancel()"
         class="fixed inset-0 z-[999999] overflow-y-auto"
         aria-labelledby="delete-modal-title" role="dialog" aria-modal="true">
        
        <!-- Backdrop -->
        <div x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="cancel()"
             class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm transition-opacity"></div>

        <!-- Modal Dialog Content -->
        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div x-show="open"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.stop
                 class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all w-full max-w-md p-6 sm:p-7 border border-amber-200/90 ring-1 ring-amber-500/10">
                
                <!-- Close Button -->
                <button type="button" @click="cancel()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-2 rounded-xl transition" title="Tutup">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>

                <div class="flex flex-col items-center text-center">
                    <!-- Glowing Warning Icon -->
                    <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-amber-200 text-amber-500 flex items-center justify-center text-2xl shadow-lg shadow-amber-500/20 mb-4 ring-8 ring-amber-500/10">
                        <i class="fa-solid fa-triangle-exclamation animate-pulse"></i>
                    </div>

                    <!-- Warning Pill -->
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black tracking-wider uppercase bg-amber-50 text-amber-700 border border-amber-200 mb-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-ping"></span>
                        Peringatan Penting
                    </span>

                    <!-- Title & Message -->
                    <h3 id="delete-modal-title" class="text-lg font-black text-slate-900 leading-tight" x-text="title">
                        Peringatan Hapus Data!
                    </h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed max-w-sm" x-text="message">
                        Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <div class="w-full mt-4 p-3 rounded-2xl bg-rose-50/70 border border-rose-200/70 text-rose-700 text-[11px] font-medium flex items-center gap-2.5 text-left">
                        <i class="fa-solid fa-circle-exclamation flex-shrink-0 text-rose-500 text-sm"></i>
                        <span class="leading-relaxed">Data yang dihapus akan hilang secara permanen dari server dan tidak dapat dikembalikan.</span>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-3 w-full mt-6">
                        <button type="button"
                                @click="cancel()"
                                class="flex-1 py-3 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100 hover:text-slate-800 transition">
                            Batal
                        </button>
                        <button type="button"
                                @click="confirm()"
                                class="flex-1 py-3 px-4 rounded-xl bg-gradient-to-r from-rose-500 via-red-600 to-rose-600 text-white text-xs font-bold shadow-lg shadow-rose-500/25 hover:shadow-rose-500/40 hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                            <span>Ya, Hapus Data!</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Global Delete Helper Script -->
    <script>
        window.confirmDelete = function(event, message = null, title = null, explicitForm = null) {
            if (event) {
                if (typeof event.preventDefault === 'function') event.preventDefault();
                if (typeof event.stopPropagation === 'function') event.stopPropagation();
            }
            const form = explicitForm || (event && event.target ? (event.target.tagName === 'FORM' ? event.target : event.target.closest('form')) : null);
            window.dispatchEvent(new CustomEvent('open-delete-modal', {
                detail: {
                    form: form,
                    message: message || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
                    title: title || 'Peringatan Hapus Data!'
                }
            }));
            return false;
        };

        // Otomatis tangani form penghapusan yang belum memiliki handler khusus
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (!form || form.dataset.confirmed === 'true') return;

            const methodInput = form.querySelector('input[name="_method"][value="DELETE"]');
            const isDeleteAction = methodInput || (form.getAttribute('action') && form.getAttribute('action').includes('/destroy'));

            if (isDeleteAction && !form.dataset.bypassConfirm) {
                e.preventDefault();
                e.stopPropagation();
                const customMsg = form.dataset.confirmMessage || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
                const customTitle = form.dataset.confirmTitle || 'Peringatan Hapus Data!';
                window.confirmDelete(e, customMsg, customTitle, form);
            }
        });
    </script>

    <!-- Live Clock Script -->
    <script>
        function updateLiveClock() {
            const el = document.getElementById('live-clock');
            if (!el) return;
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            el.textContent = `${hours}:${minutes}:${seconds} WIB`;
        }
        updateLiveClock();
        setInterval(updateLiveClock, 1000);
    </script>

    @stack('scripts')
</body>
</html>

