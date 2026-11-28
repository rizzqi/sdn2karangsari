@extends('layouts.app')

@section('title', 'Hukum & Legalitas Sekolah - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Hukum &amp; Legalitas Sekolah"
    eyebrow="Keterbukaan Informasi Publik (UU KIP)"
    subtitle="Publikasi dokumen legalitas, surat keputusan kedinasan, izin operasional, sertifikat akreditasi, serta tata tertib SDN 2 Karangsari."
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Hukum & Legal'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    
    <!-- Filter & Search Controls -->
    <div class="bg-white rounded-xl border border-blue-100 p-4 sm:p-5 mb-9">
        <form action="{{ route('public.legal.index') }}" method="GET" class="space-y-4">
            @if(request('type') && request('type') !== 'all')
                <input type="hidden" name="type" value="{{ request('type') }}">
            @endif

            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-search text-sm"></i>
                    </div>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari judul SK, izin operasional, tata tertib, atau penerbit..."
                           class="w-full pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 bg-white border border-blue-200 rounded-lg focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 transition-colors outline-none">
                    @if(request('search'))
                        <a href="{{ route('public.legal.index', array_filter(['type' => request('type')])) }}"
                           class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors"
                           title="Hapus pencarian">
                            <i class="fas fa-times-circle text-sm"></i>
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button type="submit" class="w-full sm:w-auto bg-[#0B2A5B] hover:bg-[#082047] text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors flex items-center justify-center gap-2 flex-shrink-0">
                        <span>Cari Dokumen</span>
                    </button>
                    @if(request('search') || (request('type') && request('type') !== 'all'))
                        <a href="{{ route('public.legal.index') }}" class="px-4 py-2.5 rounded-lg border border-blue-200 text-[#1E56B8] hover:bg-[#EEF4FF] text-sm font-semibold transition-colors flex items-center gap-1.5 flex-shrink-0" title="Reset Filter">
                            <i class="fas fa-rotate-left text-xs"></i> <span class="hidden md:inline">Reset</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100">
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    @php
                        $currentType = request('type', 'all');
                        $tabs = [
                            'all' => ['label' => 'Semua Dokumen', 'count' => $typeCounts['all'] ?? 0],
                            'sk' => ['label' => 'Surat Keputusan (SK)', 'count' => $typeCounts['sk'] ?? 0],
                            'izin' => ['label' => 'Izin Operasional', 'count' => $typeCounts['izin'] ?? 0],
                            'peraturan' => ['label' => 'Tata Tertib', 'count' => $typeCounts['peraturan'] ?? 0],
                            'lainnya' => ['label' => 'Akreditasi & Lainnya', 'count' => ($typeCounts['lainnya'] ?? 0) + ($typeCounts['akta'] ?? 0)],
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
                           class="flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors flex-shrink-0 {{ $isActive ? 'bg-[#0B2A5B] text-white' : 'bg-[#EEF4FF] hover:bg-blue-100 text-[#0B2A5B]' }}">
                            <span>{{ $tab['label'] }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[11px] font-mono {{ $isActive ? 'bg-white/20 text-white' : 'bg-white text-[#1E56B8]' }}">
                                {{ $tab['count'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </form>

        @if(request('search') || (request('type') && request('type') !== 'all'))
            <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                <div class="flex items-center gap-2 flex-wrap">
                    <span>Menampilkan hasil penyaringan:</span>
                    @if(request('search'))
                        <span class="bg-[#EEF4FF] text-[#0B2A5B] font-semibold px-2 py-0.5 rounded">Pencarian: "{{ request('search') }}"</span>
                    @endif
                    @if(request('type') && request('type') !== 'all')
                        <span class="bg-[#EEF4FF] text-[#0B2A5B] font-semibold px-2 py-0.5 rounded">Kategori: {{ ucfirst(request('type')) }}</span>
                    @endif
                </div>
                <div class="font-semibold text-[#0B2A5B]">
                    Ditemukan: {{ $legalDocuments->count() }} dokumen
                </div>
            </div>
        @endif
    </div>

    <!-- Document Cards Section -->
    @if($legalDocuments->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($legalDocuments as $doc)
                @php
                    $typeLower = strtolower($doc->type ?? '');
                    if (str_contains($typeLower, 'sk')) {
                        $iconClass = 'fa-stamp';
                        $typeLabel = 'Surat Keputusan';
                    } elseif (str_contains($typeLower, 'izin')) {
                        $iconClass = 'fa-shield-check';
                        $typeLabel = 'Izin Operasional';
                    } elseif (str_contains($typeLower, 'peraturan') || str_contains($typeLower, 'tertib')) {
                        $iconClass = 'fa-scale-balanced';
                        $typeLabel = 'Tata Tertib';
                    } elseif (str_contains($typeLower, 'akta')) {
                        $iconClass = 'fa-scroll';
                        $typeLabel = 'Akta Pendirian';
                    } else {
                        $iconClass = 'fa-file-lines';
                        $typeLabel = ucfirst($doc->type ?: 'Dokumen Resmi');
                    }
                @endphp

                <div class="card-hover group bg-white rounded-xl border border-blue-100 overflow-hidden flex flex-col justify-between">
                    
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1E56B8]">
                                    <i class="fas {{ $iconClass }} text-[11px]"></i>
                                    <span>{{ $typeLabel }}</span>
                                </span>

                                @if($doc->file_url)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#FFF9E6] text-[#0B2A5B] border border-[#F3DF99]">
                                        PDF
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#EEF4FF] text-[#1E56B8] border border-blue-100">
                                        Naskah
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-serif text-lg font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors leading-snug line-clamp-2 mb-2.5">
                                <a href="{{ route('public.legal.show', $doc->slug) }}">
                                    {{ $doc->title }}
                                </a>
                            </h3>

                            @if($doc->description)
                                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 mb-4">
                                    {{ $doc->description }}
                                </p>
                            @else
                                <p class="text-slate-400 text-xs sm:text-sm italic leading-relaxed line-clamp-2 mb-4">
                                    Salinan resmi dokumen hukum dan regulasi sekolah.
                                </p>
                            @endif
                        </div>

                        <div class="space-y-1.5 pt-3.5 border-t border-slate-100 text-xs text-slate-500">
                            @if($doc->issued_date)
                                <div class="truncate">Ditetapkan: <strong class="text-[#0B2A5B] font-semibold">{{ $doc->issued_date->format('d F Y') }}</strong></div>
                            @endif
                            @if($doc->issued_by)
                                <div class="truncate">Oleh: <strong class="text-[#0B2A5B] font-semibold">{{ $doc->issued_by }}</strong></div>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('public.legal.show', $doc->slug) }}" class="px-5 py-3.5 bg-[#EEF4FF]/65 group-hover:bg-[#EEF4FF] border-t border-blue-100 flex items-center justify-between text-xs font-semibold text-[#1E56B8] transition-colors">
                        <span>Buka &amp; Baca Dokumen</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl border border-blue-100 p-12 text-center max-w-xl mx-auto">
            <i class="fas fa-folder-open text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B] mb-1.5">Dokumen Tidak Ditemukan</h3>
            <p class="text-slate-500 text-sm mb-5">
                Tidak ada dokumen hukum atau legalitas yang cocok dengan kriteria pencarian Anda.
            </p>
            <a href="{{ route('public.legal.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#0B2A5B] text-white text-xs font-semibold hover:bg-[#082047] transition-colors">
                <i class="fas fa-rotate-left"></i> Tampilkan Semua Dokumen
            </a>
        </div>
    @endif

    <!-- Integrity Info -->
    <div class="mt-16 pt-12 border-t border-blue-100">
        <div class="max-w-2xl mb-8">
            <p class="text-xs font-semibold text-[#1E56B8] uppercase tracking-wider mb-1">Prinsip Integritas &amp; Transparansi</p>
            <h2 class="font-serif text-2xl font-bold text-[#0B2A5B]">
                Jaminan Keaslian &amp; Akses Informasi
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm mt-1.5 leading-relaxed">
                Seluruh arsip legalitas yang dipublikasikan dikelola secara resmi untuk menjamin kepatuhan hukum dan hak informasi masyarakat.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl border border-blue-100 p-5">
                <span class="block w-7 h-1 bg-[#FFC21A] rounded-full mb-3"></span>
                <h3 class="font-serif text-base font-bold text-[#0B2A5B] mb-1.5">Dokumen Sah &amp; Berlaku</h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Setiap naskah Surat Keputusan dan Izin Operasional merupakan dokumen sah yang diterbitkan oleh Dinas Pendidikan dan kementerian terkait.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-blue-100 p-5">
                <span class="block w-7 h-1 bg-[#FFC21A] rounded-full mb-3"></span>
                <h3 class="font-serif text-base font-bold text-[#0B2A5B] mb-1.5">Keterbukaan Informasi</h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Mewujudkan tata kelola satuan pendidikan yang akuntabel sesuai amanat UU No. 14 Tahun 2008 tentang Keterbukaan Informasi Publik.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-blue-100 p-5">
                <span class="block w-7 h-1 bg-[#FFC21A] rounded-full mb-3"></span>
                <h3 class="font-serif text-base font-bold text-[#0B2A5B] mb-1.5">Layanan Legalisir &amp; Verifikasi</h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Untuk kebutuhan legalisir berkas fisik atau verifikasi dokumen asli, silakan menghubungi layanan Tata Usaha SDN 2 Karangsari.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
