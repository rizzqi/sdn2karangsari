@extends('layouts.app')

@section('title', 'Hukum & Legalitas Sekolah - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-16 sm:py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="dots-pattern absolute inset-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Profil', 'url' => route('public.profile')],
            ['label' => 'Hukum & Legal'],
        ]])

        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-5 text-sky-200 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Keterbukaan Informasi Publik (UU KIP)
            </div>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                Hukum & Legalitas Sekolah
            </h1>
            <p class="text-slate-200 mt-4 text-sm sm:text-lg max-w-3xl leading-relaxed font-normal">
                Portal resmi publikasi dokumen legalitas, surat keputusan kedinasan, izin operasional, sertifikat akreditasi, serta tata tertib yang berlaku di SDN 2 Karangsari.
            </p>
        </div>

        <!-- Quick Metrics -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mt-8 pt-8 border-t border-white/10" data-aos="fade-up" data-aos-delay="100">
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-4">
                <div class="text-2xl sm:text-3xl font-black text-white">{{ $totalCount }}</div>
                <div class="text-xs font-semibold text-sky-200/80 mt-1 flex items-center gap-1.5">
                    <i class="fas fa-folder-closed text-[11px] text-sky-400"></i> Total Dokumen
                </div>
            </div>
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-4">
                <div class="text-2xl sm:text-3xl font-black text-emerald-300">{{ $pdfCount }}</div>
                <div class="text-xs font-semibold text-emerald-200/80 mt-1 flex items-center gap-1.5">
                    <i class="fas fa-file-pdf text-[11px] text-emerald-400"></i> Berkas PDF
                </div>
            </div>
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-4">
                <div class="text-2xl sm:text-3xl font-black text-amber-300">{{ $typeCounts['sk'] ?? 0 }}</div>
                <div class="text-xs font-semibold text-amber-200/80 mt-1 flex items-center gap-1.5">
                    <i class="fas fa-stamp text-[11px] text-amber-400"></i> Surat Keputusan
                </div>
            </div>
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-4">
                <div class="text-2xl sm:text-3xl font-black text-sky-300">100%</div>
                <div class="text-xs font-semibold text-sky-200/80 mt-1 flex items-center gap-1.5">
                    <i class="fas fa-certificate text-[11px] text-sky-400"></i> Sah & Berlaku
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <!-- Filter & Search Controls -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-sm mb-10" data-aos="fade-up">
        <form action="{{ route('public.legal.index') }}" method="GET" class="space-y-4">
            <!-- Hidden input for type filter if type is set -->
            @if(request('type') && request('type') !== 'all')
                <input type="hidden" name="type" value="{{ request('type') }}">
            @endif

            <!-- Search Input Bar -->
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-search text-sm"></i>
                    </div>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari judul SK, izin operasional, tata tertib, atau penerbit..."
                           class="w-full pl-11 pr-4 py-3.5 text-sm text-slate-800 placeholder-slate-400 bg-slate-50 hover:bg-slate-100/70 focus:bg-white border border-slate-200 rounded-2xl focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all outline-none">
                    @if(request('search'))
                        <a href="{{ route('public.legal.index', array_filter(['type' => request('type')])) }}"
                           class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 transition"
                           title="Hapus pencarian">
                            <i class="fas fa-times-circle text-sm"></i>
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button type="submit" class="btn-shine w-full sm:w-auto bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-sm font-bold px-7 py-3.5 rounded-2xl shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition flex items-center justify-center gap-2 flex-shrink-0">
                        <i class="fas fa-magnifying-glass text-xs"></i> Cari Dokumen
                    </button>
                    @if(request('search') || (request('type') && request('type') !== 'all'))
                        <a href="{{ route('public.legal.index') }}" class="px-4 py-3.5 rounded-2xl border border-slate-200 text-slate-600 hover:bg-slate-100 text-sm font-bold transition flex items-center gap-1.5 flex-shrink-0" title="Reset Semua Filter">
                            <i class="fas fa-rotate-left text-xs"></i> <span class="hidden md:inline">Reset</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Category Pills Filter -->
            <div class="pt-3 border-t border-slate-100">
                <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mr-1 flex-shrink-0 hidden md:inline-flex items-center gap-1">
                        <i class="fas fa-filter text-[10px]"></i> Kategori:
                    </span>

                    @php
                        $currentType = request('type', 'all');
                        $tabs = [
                            'all' => ['label' => 'Semua Dokumen', 'icon' => 'fa-layer-group', 'count' => $typeCounts['all'] ?? 0],
                            'sk' => ['label' => 'Surat Keputusan (SK)', 'icon' => 'fa-stamp', 'count' => $typeCounts['sk'] ?? 0],
                            'izin' => ['label' => 'Izin Operasional', 'icon' => 'fa-shield-check', 'count' => $typeCounts['izin'] ?? 0],
                            'peraturan' => ['label' => 'Tata Tertib', 'icon' => 'fa-scale-balanced', 'count' => $typeCounts['peraturan'] ?? 0],
                            'lainnya' => ['label' => 'Akreditasi & Lainnya', 'icon' => 'fa-file-lines', 'count' => ($typeCounts['lainnya'] ?? 0) + ($typeCounts['akta'] ?? 0)],
                        ];
                    @endphp

                    @foreach($tabs as $key => $tab)
                        @php
                            $isActive = ($currentType === $key);
                            $urlParams = array_filter([
                                'type' => $key === 'all' ? null : $key,
                                'search' => request('search'),
                            ]);
                        @endphp
                        <a href="{{ route('public.legal.index', $urlParams) }}"
                           class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all flex-shrink-0 {{ $isActive ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-md shadow-blue-500/20 scale-[1.02]' : 'bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 border border-slate-200/60' }}">
                            <i class="fas {{ $tab['icon'] }} text-[11px]"></i>
                            <span>{{ $tab['label'] }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $isActive ? 'bg-white/20 text-white' : 'bg-white text-slate-700 shadow-xs' }}">
                                {{ $tab['count'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </form>

        <!-- Active Filter Summary -->
        @if(request('search') || (request('type') && request('type') !== 'all'))
            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                <div class="flex items-center gap-2 flex-wrap">
                    <span>Menampilkan hasil penyaringan:</span>
                    @if(request('search'))
                        <span class="inline-flex items-center gap-1 bg-sky-50 text-sky-700 font-semibold px-2.5 py-1 rounded-lg border border-sky-100">
                            Pencarian: "{{ request('search') }}"
                        </span>
                    @endif
                    @if(request('type') && request('type') !== 'all')
                        <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 font-semibold px-2.5 py-1 rounded-lg border border-blue-100">
                            Kategori: {{ ucfirst(request('type')) }}
                        </span>
                    @endif
                </div>
                <div class="font-bold text-slate-700">
                    Ditemukan: {{ $legalDocuments->count() }} dokumen
                </div>
            </div>
        @endif
    </div>

    <!-- Document Cards Section -->
    @if($legalDocuments->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($legalDocuments as $i => $doc)
                @php
                    $typeLower = strtolower($doc->type ?? '');
                    
                    // Distinct styling presets per document category
                    if (str_contains($typeLower, 'sk')) {
                        $badgeBg = 'bg-blue-50 text-blue-700 border-blue-200';
                        $iconGradient = 'from-blue-600 to-indigo-600 shadow-blue-500/20';
                        $iconClass = 'fa-stamp';
                        $typeLabel = 'Surat Keputusan';
                        $accentColor = 'hover:border-blue-300';
                    } elseif (str_contains($typeLower, 'izin')) {
                        $badgeBg = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        $iconGradient = 'from-emerald-500 to-teal-600 shadow-emerald-500/20';
                        $iconClass = 'fa-shield-check';
                        $typeLabel = 'Izin Operasional';
                        $accentColor = 'hover:border-emerald-300';
                    } elseif (str_contains($typeLower, 'peraturan') || str_contains($typeLower, 'tertib')) {
                        $badgeBg = 'bg-amber-50 text-amber-800 border-amber-200';
                        $iconGradient = 'from-amber-500 to-orange-600 shadow-amber-500/20';
                        $iconClass = 'fa-scale-balanced';
                        $typeLabel = 'Tata Tertib';
                        $accentColor = 'hover:border-amber-300';
                    } elseif (str_contains($typeLower, 'akta')) {
                        $badgeBg = 'bg-purple-50 text-purple-700 border-purple-200';
                        $iconGradient = 'from-purple-500 to-pink-600 shadow-purple-500/20';
                        $iconClass = 'fa-scroll';
                        $typeLabel = 'Akta Pendirian';
                        $accentColor = 'hover:border-purple-300';
                    } else {
                        $badgeBg = 'bg-sky-50 text-sky-700 border-sky-200';
                        $iconGradient = 'from-sky-500 to-blue-600 shadow-sky-500/20';
                        $iconClass = 'fa-file-lines';
                        $typeLabel = ucfirst($doc->type ?: 'Dokumen Resmi');
                        $accentColor = 'hover:border-sky-300';
                    }
                @endphp

                <div class="card-hover group bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm flex flex-col justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl {{ $accentColor }}"
                     data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                    
                    <!-- Card Top Area -->
                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Header: Icon & Badges -->
                            <div class="flex items-center justify-between gap-3 mb-5">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 rounded-2xl bg-gradient-to-br {{ $iconGradient }} text-white flex items-center justify-center text-lg shadow-md flex-shrink-0 group-hover:scale-105 transition-transform duration-300">
                                        <i class="fas {{ $iconClass }}"></i>
                                    </div>
                                    <div>
                                        <span class="inline-block px-3 py-1 text-[11px] font-bold uppercase tracking-wider rounded-full border {{ $badgeBg }}">
                                            {{ $typeLabel }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Media Badge -->
                                @if($doc->file_url)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-xs flex-shrink-0" title="Format PDF Digital Siap Dibaca">
                                        <i class="fas fa-file-pdf text-emerald-500"></i> PDF
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-700 border border-slate-200 shadow-xs flex-shrink-0" title="Format Naskah Resmi Teks">
                                        <i class="fas fa-align-left text-slate-500"></i> Naskah
                                    </span>
                                @endif
                            </div>

                            <!-- Title -->
                            <h3 class="text-lg font-black text-slate-900 group-hover:text-blue-600 transition-colors leading-snug line-clamp-2 mb-3">
                                <a href="{{ route('public.legal.show', $doc->slug) }}">
                                    {{ $doc->title }}
                                </a>
                            </h3>

                            <!-- Description -->
                            @if($doc->description)
                                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 mb-5">
                                    {{ $doc->description }}
                                </p>
                            @else
                                <p class="text-slate-400 text-xs sm:text-sm italic leading-relaxed line-clamp-2 mb-5">
                                    Salinan resmi dokumen hukum dan regulasi sekolah.
                                </p>
                            @endif
                        </div>

                        <!-- Metadata Footer List -->
                        <div class="space-y-2 pt-4 border-t border-slate-100 text-xs text-slate-500">
                            @if($doc->issued_date)
                                <div class="flex items-center gap-2.5">
                                    <div class="w-5 text-center text-slate-400">
                                        <i class="fas fa-calendar-check text-[11px]"></i>
                                    </div>
                                    <span class="truncate">Ditetapkan: <strong class="text-slate-700 font-semibold">{{ $doc->issued_date->format('d F Y') }}</strong></span>
                                </div>
                            @endif

                            @if($doc->issued_by)
                                <div class="flex items-center gap-2.5">
                                    <div class="w-5 text-center text-slate-400">
                                        <i class="fas fa-landmark text-[11px]"></i>
                                    </div>
                                    <span class="truncate">Oleh: <strong class="text-slate-700 font-semibold">{{ $doc->issued_by }}</strong></span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Card Action Footer -->
                    <a href="{{ route('public.legal.show', $doc->slug) }}" class="px-6 py-4 bg-slate-50/80 group-hover:bg-blue-50/70 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-blue-600 group-hover:text-blue-700 transition">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-book-open-reader text-xs text-blue-500"></i> Buka & Baca Dokumen
                        </span>
                        <div class="h-7 w-7 rounded-full bg-white group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center text-blue-600 shadow-xs transition-all duration-300 group-hover:translate-x-1">
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 sm:p-20 text-center shadow-sm max-w-2xl mx-auto" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-5">
                <i class="fas fa-folder-open"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Dokumen Tidak Ditemukan</h3>
            <p class="text-slate-500 text-sm max-w-md mx-auto leading-relaxed mb-6">
                Tidak ada dokumen hukum atau legalitas yang cocok dengan kriteria pencarian Anda. Silakan coba kata kunci lain atau reset filter.
            </p>
            <a href="{{ route('public.legal.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white text-xs font-bold shadow-md shadow-blue-500/20 hover:shadow-lg transition">
                <i class="fas fa-rotate-left"></i> Tampilkan Semua Dokumen
            </a>
        </div>
    @endif

    <!-- Trust & Verification Info Cards Section -->
    <div class="mt-16 sm:mt-20 pt-10 border-t border-slate-200/80" data-aos="fade-up">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <div class="inline-flex items-center gap-2 text-xs font-bold text-sky-600 uppercase tracking-wider mb-2">
                <i class="fas fa-shield-halved"></i> Prinsip Integritas & Transparansi
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Jaminan Keaslian & Akses Informasi
            </h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-2 leading-relaxed">
                Seluruh arsip legalitas yang dipublikasikan dikelola secara resmi untuk menjamin kepatuhan hukum dan hak informasi masyarakat.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1 -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4 border border-emerald-100">
                    <i class="fas fa-file-circle-check"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Dokumen Sah & Berlaku</h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Setiap naskah Surat Keputusan dan Izin Operasional merupakan dokumen sah yang diterbitkan oleh Dinas Pendidikan dan kementerian terkait.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
                <div class="h-12 w-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl mb-4 border border-sky-100">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Keterbukaan Informasi</h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Mewujudkan tata kelola satuan pendidikan yang akuntabel sesuai amanat UU No. 14 Tahun 2008 tentang Keterbukaan Informasi Publik.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
                <div class="h-12 w-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-4 border border-amber-100">
                    <i class="fas fa-stamp"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Layanan Legalisir & Verifikasi</h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Untuk kebutuhan legalisir berkas fisik atau verifikasi dokumen asli, silakan menghubungi layanan Tata Usaha SDN 2 Karangsari.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
