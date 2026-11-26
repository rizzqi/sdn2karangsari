@extends('layouts.app')

@php
    $school = \App\Models\SchoolProfile::instance();
    $settings = \App\Models\Setting::getMany(['site_phone', 'site_email', 'site_address', 'whatsapp_number']);
    $typeLower = strtolower($document->type ?? '');

    if (str_contains($typeLower, 'sk')) {
        $badgeClass = 'bg-blue-500/20 text-blue-200 border-blue-400/30';
        $iconClass = 'fa-stamp';
        $typeLabel = 'Surat Keputusan (SK)';
        $themeColor = 'blue';
    } elseif (str_contains($typeLower, 'izin')) {
        $badgeClass = 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30';
        $iconClass = 'fa-shield-check';
        $typeLabel = 'Izin Operasional';
        $themeColor = 'emerald';
    } elseif (str_contains($typeLower, 'peraturan') || str_contains($typeLower, 'tertib')) {
        $badgeClass = 'bg-amber-500/20 text-amber-200 border-amber-400/30';
        $iconClass = 'fa-scale-balanced';
        $typeLabel = 'Tata Tertib & Peraturan';
        $themeColor = 'amber';
    } elseif (str_contains($typeLower, 'akta')) {
        $badgeClass = 'bg-purple-500/20 text-purple-200 border-purple-400/30';
        $iconClass = 'fa-scroll';
        $typeLabel = 'Akta Pendirian';
        $themeColor = 'purple';
    } else {
        $badgeClass = 'bg-sky-500/20 text-sky-200 border-sky-400/30';
        $iconClass = 'fa-file-lines';
        $typeLabel = ucfirst($document->type ?: 'Dokumen Resmi');
        $themeColor = 'sky';
    }

    $hasPdf = !empty($document->file_url);
    $hasContent = !empty(trim($document->content ?? ''));
@endphp

@section('title', $document->title . ' - Hukum & Legalitas - SDN 2 Karangsari')

@push('styles')
<style>
    /* Proteksi cetak: dokumen hanya untuk dibaca online */
    @media print {
        html, body {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-14 sm:py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="dots-pattern absolute inset-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Profil', 'url' => route('public.profile')],
            ['label' => 'Hukum & Legal', 'url' => route('public.legal.index')],
            ['label' => $document->title],
        ]])

        <div data-aos="fade-up">
            <!-- Badges Row -->
            <div class="flex flex-wrap items-center gap-2.5 mb-4">
                <span class="inline-flex items-center gap-1.5 backdrop-blur-md border px-3.5 py-1.5 rounded-full text-xs font-bold {{ $badgeClass }}">
                    <i class="fas {{ $iconClass }} text-[11px]"></i>
                    {{ $typeLabel }}
                </span>

                <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 backdrop-blur-md border border-emerald-400/30 px-3 py-1.5 rounded-full text-xs font-bold text-emerald-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Dokumen Resmi Aktif
                </span>

                <span class="inline-flex items-center gap-1.5 bg-amber-500/20 backdrop-blur-md border border-amber-400/30 px-3 py-1.5 rounded-full text-xs font-bold text-amber-200">
                    <i class="fas fa-lock text-[10px]"></i> Mode Baca Saja
                </span>
            </div>

            <!-- Main Title -->
            <h1 class="text-2xl sm:text-4xl md:text-5xl font-black tracking-tight text-white max-w-4xl leading-tight sm:leading-snug">
                {{ $document->title }}
            </h1>

            <!-- Hero Metadata Strip -->
            <div class="flex flex-wrap items-center gap-3 sm:gap-6 mt-5 text-xs sm:text-sm text-sky-100/90 font-medium">
                @if($document->issued_date)
                    <span class="flex items-center gap-2 bg-white/10 px-3.5 py-1.5 rounded-xl backdrop-blur-sm border border-white/10">
                        <i class="fas fa-calendar-alt text-sky-300"></i>
                        Ditetapkan: <strong class="text-white font-semibold">{{ $document->issued_date->format('d F Y') }}</strong>
                    </span>
                @endif

                @if($document->issued_by)
                    <span class="flex items-center gap-2 bg-white/10 px-3.5 py-1.5 rounded-xl backdrop-blur-sm border border-white/10">
                        <i class="fas fa-landmark text-sky-300"></i>
                        Penerbit: <strong class="text-white font-semibold">{{ $document->issued_by }}</strong>
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ===== QUICK ACTION TOOLBAR ===== -->
<div id="action-toolbar" class="bg-white border-b border-slate-200 sticky top-[72px] z-30 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-3">
        <!-- Back link -->
        <a href="{{ route('public.legal.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-sky-600 px-3 py-2 rounded-xl hover:bg-slate-100 transition">
            <i class="fas fa-arrow-left text-[11px]"></i> Kembali ke Daftar Dokumen
        </a>

        <!-- Status & Share controls -->
        <div class="flex items-center gap-2.5 flex-wrap">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200/80">
                <i class="fas fa-eye text-sky-500 text-[11px]"></i>
                <span>Hanya Dapat Dibaca Online</span>
            </div>

            <!-- Share Button with Alpine clipboard -->
            <div x-data="{ copied: false }" class="relative">
                <button type="button"
                        @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2500)"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 border border-slate-200 px-3.5 py-2 rounded-xl transition"
                        title="Salin tautan halaman ini">
                    <i class="fas fa-share-nodes text-[11px]"></i>
                    <span x-text="copied ? 'Tersalin!' : 'Bagikan'"></span>
                </button>
                <div x-show="copied" x-transition class="absolute right-0 -bottom-8 bg-slate-900 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-lg whitespace-nowrap z-50">
                    Tautan berhasil disalin!
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== MAIN CONTENT AREA (2 COLUMNS) ===== -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

        <!-- LEFT COLUMN: READER & CONTENT (8 Cols) -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Document Description / Summary Card -->
            @if($document->description)
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs" data-aos="fade-up">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="h-9 w-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-100 flex-shrink-0">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div>
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Ringkasan Dokumen</h2>
                            <h3 class="text-sm font-bold text-slate-800">Abstrak & Latar Belakang Regulasi</h3>
                        </div>
                    </div>
                    <p class="text-slate-700 leading-relaxed text-sm sm:text-base pl-0 sm:pl-12">
                        {{ $document->description }}
                    </p>
                </div>
            @endif

            <!-- CASE 1: Document HAS PDF -->
            @if($hasPdf)
                <div id="pdf-viewer-card" class="bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-800 transition-all select-none" data-aos="fade-up" oncontextmenu="return false;">
                    <!-- PDF Toolbar -->
                    <div class="bg-slate-950/95 px-4 sm:px-6 py-3.5 border-b border-slate-800 flex flex-wrap items-center justify-between gap-3 text-slate-300 select-none">
                        <!-- Left: Status & Total Pages -->
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-rose-600 text-white flex items-center justify-center text-sm shadow-md shadow-rose-600/30 flex-shrink-0">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div>
                                <div class="text-xs sm:text-sm font-bold text-white flex items-center gap-2">
                                    <span>Pratinjau Dokumen Online</span>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 hidden sm:inline-block">
                                        Terverifikasi
                                    </span>
                                </div>
                                <div class="text-[11px] text-slate-400">
                                    Total: <strong id="pdf-total-pages" class="text-slate-200">-</strong> Halaman
                                </div>
                            </div>
                        </div>

                        <!-- Right: Controls -->
                        <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                            <span class="hidden md:inline-flex items-center gap-1 text-[10px] text-amber-300 font-semibold px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 mr-1">
                                <i class="fas fa-lock text-[9px]"></i> Mode Baca Saja
                            </span>
                            <button id="btn-zoom-out" type="button" class="h-8 w-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-xs transition" title="Perkecil (-)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span id="pdf-zoom-level" class="text-[11px] font-bold text-slate-300 px-2 min-w-[48px] text-center">100%</span>
                            <button id="btn-zoom-in" type="button" class="h-8 w-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-xs transition" title="Perbesar (+)">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button id="btn-zoom-reset" type="button" class="px-2.5 h-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-[11px] font-bold transition hidden sm:inline-flex items-center gap-1" title="Sesuaikan Lebar">
                                <i class="fas fa-expand text-[10px]"></i>
                                <span>Fit</span>
                            </button>
                            <button id="btn-fullscreen" type="button" class="h-8 w-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-xs transition" title="Layar Penuh">
                                <i class="fas fa-maximize"></i>
                            </button>
                        </div>
                    </div>

                    <!-- PDF Scroll Viewport -->
                    <div id="pdf-scroll-viewport" class="relative bg-slate-900/95 overflow-y-auto max-h-[78vh] min-h-[520px] p-4 sm:p-8 flex flex-col items-center select-none" oncontextmenu="return false;">
                        <!-- Loading State -->
                        <div id="pdf-loading" class="py-24 text-center space-y-4">
                            <div class="h-14 w-14 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-500 flex items-center justify-center mx-auto text-2xl animate-pulse">
                                <i class="fas fa-circle-notch fa-spin"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-200">Memuat Dokumen Resmi...</p>
                                <p class="text-xs text-slate-400 mt-1">Menyiapkan halaman dokumen untuk dibaca secara online</p>
                            </div>
                        </div>

                        <!-- Canvas Container -->
                        <div id="pdf-render-container" class="w-full flex flex-col items-center space-y-6"></div>

                        <!-- Fallback Iframe with toolbar disabled -->
                        <iframe id="pdf-fallback-iframe"
                                src="{{ asset('storage/' . $document->file_url) }}#toolbar=0&navpanes=0&scrollbar=1"
                                class="hidden w-full h-[75vh] min-h-[550px] rounded-2xl border-0 bg-white"
                                title="{{ $document->title }}"
                                oncontextmenu="return false;">
                        </iframe>
                    </div>

                    <!-- Viewer Footer -->
                    <div class="bg-slate-950 px-4 sm:px-6 py-2.5 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-shield-check text-emerald-400 text-xs"></i>
                            <span>Arsip Dokumen Legal SDN 2 Karangsari &bull; Dilihat dalam mode aman</span>
                        </div>
                        <div class="text-[10px] text-slate-500">
                            Gunakan scroll mouse atau layar sentuh untuk membaca lembar berikutnya
                        </div>
                    </div>
                </div>
            @endif

            <!-- CASE 2: Official Document Transcript / Letterhead Paper View -->
            <!-- If the document has content, we show it styled like an authentic official government/school decree -->
            @if($hasContent)
                <div class="official-document-sheet bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-10 md:p-12 select-none" data-aos="fade-up" oncontextmenu="return false;">
                    
                    <!-- Official Letterhead (Kop Surat Resmi) -->
                    <div class="pb-6 mb-8 border-b-4 border-slate-900 relative">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                            <div class="flex items-center gap-4">
                                @if($school->logo)
                                    <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo {{ $school->name }}" class="h-16 w-16 sm:h-20 sm:w-20 object-contain flex-shrink-0 pointer-events-none">
                                @else
                                    <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-2xl bg-sky-600 text-white flex items-center justify-center text-3xl font-black shadow-md flex-shrink-0">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-slate-500 leading-tight">Pemerintah Kabupaten • Dinas Pendidikan</p>
                                    <h2 class="text-lg sm:text-2xl font-black uppercase text-slate-900 tracking-tight leading-tight mt-0.5">
                                        {{ $school->name }}
                                    </h2>
                                    <p class="text-xs text-slate-600 mt-1 leading-snug">
                                        {{ $settings['site_address'] ?? $school->address }}
                                        @if($school->npsn) &bull; NPSN: {{ $school->npsn }} @endif
                                    </p>
                                    <p class="text-[11px] text-slate-500">
                                        @if($settings['site_phone'] ?? $school->phone) Telp: {{ $settings['site_phone'] ?? $school->phone }} @endif
                                        @if($settings['site_email'] ?? $school->email) &bull; Email: {{ $settings['site_email'] ?? $school->email }} @endif
                                    </p>
                                </div>
                            </div>
                            
                            <div class="hidden md:flex flex-col items-end text-right">
                                <div class="px-3 py-1 bg-slate-100 rounded-lg text-[11px] font-bold text-slate-700 border border-slate-200">
                                    Naskah Resmi
                                </div>
                                <span class="text-[10px] text-slate-400 mt-1">Dokumen No. #{{ $document->id }}</span>
                            </div>
                        </div>
                        
                        <!-- Thin secondary line for classic Indonesian government letterhead -->
                        <div class="h-0.5 bg-slate-400 mt-1"></div>
                    </div>

                    <!-- Title & Type in Document Body -->
                    <div class="text-center mb-8 pb-4">
                        <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-slate-500 mb-1">
                            {{ $typeLabel }}
                        </span>
                        <h3 class="text-xl sm:text-2xl font-black text-slate-900 uppercase tracking-tight max-w-2xl mx-auto leading-snug">
                            {{ $document->title }}
                        </h3>
                        @if($document->issued_by)
                            <p class="text-xs text-slate-500 mt-2">
                                Ditetapkan oleh: <span class="font-bold text-slate-700">{{ $document->issued_by }}</span>
                            </p>
                        @endif
                    </div>

                    <!-- Document Content / Articles -->
                    <div class="prose prose-slate max-w-none text-slate-800 text-sm sm:text-base leading-relaxed space-y-4">
                        <div class="bg-slate-50/70 p-6 sm:p-8 rounded-2xl border border-slate-200/80 font-sans whitespace-pre-line leading-relaxed text-slate-700">
                            {{ $document->content }}
                        </div>
                    </div>

                    <!-- Official Closing & Digital Attestation -->
                    <div class="mt-10 pt-8 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-6 items-end">
                        <div class="text-xs text-slate-500 space-y-1">
                            <p class="font-bold text-slate-700 flex items-center gap-1.5">
                                <i class="fas fa-check-circle text-emerald-500"></i> Terdaftar dalam Registrasi Arsip
                            </p>
                            <p>Status: <span class="text-emerald-600 font-bold">Sah &amp; Berlaku</span></p>
                            <p class="text-[11px] text-slate-400">Dipublikasikan pada website resmi SDN 2 Karangsari untuk kepentingan keterbukaan informasi.</p>
                        </div>

                        <div class="text-left sm:text-right text-xs text-slate-700 space-y-1">
                            <p>Ditetapkan di: <strong>Karangsari</strong></p>
                            <p>Pada tanggal: <strong>{{ $document->issued_date ? $document->issued_date->format('d F Y') : '-' }}</strong></p>
                            <div class="pt-3 pb-1">
                                <div class="inline-block px-4 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-center font-bold text-xs">
                                    <i class="fas fa-stamp mr-1 text-emerald-600"></i> TERVERIFIKASI RESMI
                                </div>
                            </div>
                            <p class="font-black text-slate-900 mt-1">{{ $document->issued_by ?? 'Kepala SDN 2 Karangsari' }}</p>
                        </div>
                    </div>

                    <!-- Protected Reader Notice on Bottom of Sheet -->
                    <div class="mt-8 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-shield-halved text-emerald-500"></i> Dokumen resmi ini hanya dapat dibaca secara daring pada portal resmi SDN 2 Karangsari.
                        </span>
                        <span class="text-[11px] text-slate-400">
                            Untuk permohonan salinan fisik berstempel, silakan menghubungi Tata Usaha.
                        </span>
                    </div>

                </div>
            @elseif(!$hasPdf)
                <!-- Case: Neither PDF nor content text -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs space-y-4" data-aos="fade-up">
                    <div class="h-16 w-16 mx-auto rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-2xl border border-sky-100">
                        <i class="fas fa-file-circle-question"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Naskah Digital Dalam Proses Pengarsipan</h3>
                        <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto mt-2 leading-relaxed">
                            Dokumen ini telah tercatat secara resmi dalam sistem administrasi sekolah. Untuk mendapatkan informasi selengkapnya atau salinan fisik berstempel basah, silakan mengajukan permohonan ke loket Tata Usaha sekolah.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('public.contact.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white text-xs font-bold shadow-sm transition">
                            <i class="fas fa-envelope"></i> Hubungi Tata Usaha
                        </a>
                    </div>
                </div>
            @endif

        </div>

        <!-- RIGHT COLUMN: SIDEBAR & METADATA (4 Cols) -->
        <div id="sidebar-col" class="lg:col-span-4 space-y-6">
            
            <!-- Card 1: Document Metadata Dossier -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs" data-aos="fade-up">
                <div class="flex items-center gap-3 pb-4 mb-4 border-b border-slate-100">
                    <div class="h-10 w-10 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-100 flex-shrink-0">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-sm">Spesifikasi Dokumen</h3>
                        <p class="text-[11px] text-slate-400">Data legalitas terverifikasi</p>
                    </div>
                </div>

                <dl class="space-y-3.5 text-xs">
                    <div>
                        <dt class="text-slate-400 font-semibold mb-0.5">Judul Resmi</dt>
                        <dd class="font-bold text-slate-800 leading-snug">{{ $document->title }}</dd>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-slate-400 font-semibold mb-0.5">Klasifikasi / Jenis</dt>
                        <dd>
                            <span class="inline-block px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $badgeClass }} border">
                                {{ $typeLabel }}
                            </span>
                        </dd>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-slate-400 font-semibold mb-0.5">Tanggal Penetapan</dt>
                        <dd class="font-bold text-slate-800">
                            {{ $document->issued_date ? $document->issued_date->format('d F Y') : 'Tidak tercatat' }}
                        </dd>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-slate-400 font-semibold mb-0.5">Instansi / Pejabat Pengesah</dt>
                        <dd class="font-bold text-slate-800">
                            {{ $document->issued_by ?? $school->name }}
                        </dd>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-slate-400 font-semibold mb-0.5">Akses Dokumen</dt>
                        <dd class="font-semibold text-slate-700 flex items-center gap-1.5">
                            <span class="text-sky-600 font-bold flex items-center gap-1"><i class="fas fa-eye text-[10px]"></i> Mode Baca Online Terproteksi</span>
                        </dd>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-slate-400 font-semibold mb-0.5">Status Keabsahan</dt>
                        <dd class="inline-flex items-center gap-1.5 text-emerald-700 font-bold bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                            <i class="fas fa-shield-check text-xs"></i> 100% Sah &amp; Berlaku
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Card 2: Other Legal Documents (Dokumen Terkait / Lainnya) -->
            @if(isset($otherDocuments) && $otherDocuments->count())
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs" data-aos="fade-up">
                    <div class="flex items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 text-white flex items-center justify-center text-sm shadow-md shadow-blue-500/20 flex-shrink-0">
                                <i class="fas fa-layer-group"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-slate-900 text-sm">Dokumen Lainnya</h3>
                                <p class="text-[11px] text-slate-400">Regulasi resmi sekolah</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @foreach($otherDocuments as $other)
                            @php
                                $otherType = strtolower($other->type ?? '');
                                $otherIcon = 'fa-file-lines';
                                if (str_contains($otherType, 'sk')) $otherIcon = 'fa-stamp';
                                elseif (str_contains($otherType, 'izin')) $otherIcon = 'fa-shield-check';
                                elseif (str_contains($otherType, 'peraturan')) $otherIcon = 'fa-scale-balanced';
                                elseif (str_contains($otherType, 'akta')) $otherIcon = 'fa-scroll';
                            @endphp
                            <a href="{{ route('public.legal.show', $other->slug) }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-sky-50/70 border border-transparent hover:border-sky-100 transition group">
                                <div class="h-9 w-9 bg-slate-100 group-hover:bg-sky-500 group-hover:text-white rounded-xl flex items-center justify-center flex-shrink-0 text-slate-600 transition">
                                    <i class="fas {{ $otherIcon }} text-xs"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-slate-900 group-hover:text-sky-600 transition truncate leading-snug">
                                        {{ $other->title }}
                                    </p>
                                    <span class="text-[10px] text-slate-400 block truncate mt-0.5">
                                        {{ $other->issued_date ? $other->issued_date->format('d M Y') : ucfirst($other->type ?? 'Dokumen') }}
                                    </span>
                                </div>
                                <i class="fas fa-chevron-right text-[9px] text-slate-300 group-hover:text-sky-500 group-hover:translate-x-0.5 transition flex-shrink-0"></i>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <a href="{{ route('public.legal.index') }}" class="w-full py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-2">
                            <span>Lihat Semua Dokumen</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Card 3: Layanan Legalisir & Bantuan TU -->
            <div class="bg-gradient-to-br from-slate-900 via-sky-950 to-blue-950 text-white rounded-3xl p-6 sm:p-7 shadow-xl border border-sky-800/40 relative overflow-hidden" data-aos="fade-up">
                <div class="relative z-10">
                    <div class="h-10 w-10 rounded-2xl bg-sky-500/20 text-sky-400 flex items-center justify-center text-base mb-4 border border-sky-400/30">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4 class="font-black text-base text-white mb-1.5">Butuh Legalisir Fisik?</h4>
                    <p class="text-xs text-sky-100/80 leading-relaxed mb-5">
                        Layanan tata usaha SDN 2 Karangsari siap melayani verifikasi keaslian dan legalisir dokumen resmi untuk keperluan kedinasan atau pendaftaran.
                    </p>

                    <div class="space-y-2.5 text-xs text-sky-200/90 pt-4 border-t border-white/10 mb-5">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-clock text-sky-400 text-xs w-4 text-center"></i>
                            <span>Senin - Jumat: 07.30 - 14.00 WIB</span>
                        </div>
                        @if($settings['site_phone'] ?? $school->phone)
                            <div class="flex items-center gap-2">
                                <i class="fas fa-phone text-sky-400 text-xs w-4 text-center"></i>
                                <span>{{ $settings['site_phone'] ?? $school->phone }}</span>
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('public.contact.index') }}" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-sky-400 to-blue-500 hover:from-sky-500 hover:to-blue-600 text-slate-950 font-black text-xs py-3 px-4 rounded-xl shadow-md transition">
                        <i class="fas fa-paper-plane text-[11px]"></i> Hubungi Tata Usaha
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
// Keamanan: Blokir kombinasi tombol cetak & simpan dokumen (Ctrl+P, Ctrl+S, Cmd+P, Cmd+S)
window.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 's' || e.key === 'P' || e.key === 'S')) {
        e.preventDefault();
        return false;
    }
});

// Keamanan: Nonaktifkan klik kanan di dalam area baca dokumen
document.addEventListener('DOMContentLoaded', function () {
    const protectCards = document.querySelectorAll('#pdf-viewer-card, .official-document-sheet');
    protectCards.forEach(function (card) {
        card.addEventListener('contextmenu', function (e) {
            e.preventDefault();
            return false;
        });
    });
});
</script>

@if($hasPdf)
<!-- PDF.js Library via CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pdfUrl = "{{ asset('storage/' . $document->file_url) }}";
    let pdfDoc = null;
    let currentScale = 1.25;
    const minScale = 0.6;
    const maxScale = 2.4;

    const container = document.getElementById('pdf-render-container');
    const loadingEl = document.getElementById('pdf-loading');
    const totalPagesEl = document.getElementById('pdf-total-pages');
    const zoomLevelEl = document.getElementById('pdf-zoom-level');
    const fallbackIframe = document.getElementById('pdf-fallback-iframe');
    const viewerCard = document.getElementById('pdf-viewer-card');
    const scrollViewport = document.getElementById('pdf-scroll-viewport');

    function showFallback() {
        if (loadingEl) loadingEl.classList.add('hidden');
        if (container) container.classList.add('hidden');
        if (fallbackIframe) fallbackIframe.classList.remove('hidden');
    }

    if (typeof pdfjsLib === 'undefined') {
        showFallback();
        return;
    }

    // Initialize worker
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    // Load PDF Document
    pdfjsLib.getDocument({
        url: pdfUrl,
        cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/cmaps/',
        cMapPacked: true
    }).promise.then(function (doc) {
        pdfDoc = doc;
        if (totalPagesEl) totalPagesEl.textContent = doc.numPages;
        if (loadingEl) loadingEl.classList.add('hidden');

        // Responsive auto-fit initial scale
        const availableWidth = scrollViewport ? scrollViewport.clientWidth - 48 : 750;
        doc.getPage(1).then(function(firstPage) {
            const unscaledViewport = firstPage.getViewport({ scale: 1.0 });
            if (availableWidth > 0 && unscaledViewport.width > 0) {
                const fitScale = Math.min(1.4, Math.max(0.65, availableWidth / unscaledViewport.width));
                currentScale = Math.round(fitScale * 10) / 10;
            }
            updateZoomDisplay();
            renderAllPages();
        });
    }).catch(function (err) {
        console.warn('PDF.js render fallback triggered:', err);
        showFallback();
    });

    function updateZoomDisplay() {
        if (zoomLevelEl) {
            zoomLevelEl.textContent = Math.round((currentScale / 1.25) * 100) + '%';
        }
    }

    function renderAllPages() {
        if (!pdfDoc || !container) return;
        container.innerHTML = '';

        for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
            const pageCard = document.createElement('div');
            pageCard.className = 'relative shadow-2xl rounded-xl overflow-hidden bg-white max-w-full flex justify-center border border-slate-700/60';
            pageCard.dataset.page = pageNum;

            const canvas = document.createElement('canvas');
            canvas.className = 'block max-w-full h-auto select-none';
            pageCard.appendChild(canvas);
            container.appendChild(pageCard);

            renderPage(pageNum, canvas);
        }
    }

    function renderPage(pageNum, canvas) {
        pdfDoc.getPage(pageNum).then(function (page) {
            const viewport = page.getViewport({ scale: currentScale });
            const outputScale = window.devicePixelRatio || 1;
            const context = canvas.getContext('2d');

            canvas.width = Math.floor(viewport.width * outputScale);
            canvas.height = Math.floor(viewport.height * outputScale);
            canvas.style.width = Math.floor(viewport.width) + 'px';
            canvas.style.height = Math.floor(viewport.height) + 'px';

            const transform = outputScale !== 1
                ? [outputScale, 0, 0, outputScale, 0, 0]
                : null;

            const renderContext = {
                canvasContext: context,
                transform: transform,
                viewport: viewport
            };

            page.render(renderContext);
        });
    }

    // Zoom Controls
    document.getElementById('btn-zoom-in')?.addEventListener('click', function () {
        if (currentScale < maxScale) {
            currentScale = Math.min(maxScale, currentScale + 0.2);
            updateZoomDisplay();
            renderAllPages();
        }
    });

    document.getElementById('btn-zoom-out')?.addEventListener('click', function () {
        if (currentScale > minScale) {
            currentScale = Math.max(minScale, currentScale - 0.2);
            updateZoomDisplay();
            renderAllPages();
        }
    });

    document.getElementById('btn-zoom-reset')?.addEventListener('click', function () {
        currentScale = 1.25;
        updateZoomDisplay();
        renderAllPages();
    });

    // Fullscreen Controls
    document.getElementById('btn-fullscreen')?.addEventListener('click', function () {
        if (!document.fullscreenElement) {
            if (viewerCard.requestFullscreen) {
                viewerCard.requestFullscreen();
            } else if (viewerCard.webkitRequestFullscreen) {
                viewerCard.webkitRequestFullscreen();
            }
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    });
});
</script>
@endif
@endpush
