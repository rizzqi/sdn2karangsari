@extends('layouts.app')

@section('title', 'Program & Pembiasaan Sekolah - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Program &amp; Pembiasaan Sekolah"
    eyebrow="Inovasi, Karakter &amp; Adiwiyata"
    subtitle="Rangkaian kegiatan unggulan dan pembiasaan karakter di SDN 2 Karangsari untuk mencetak generasi yang cerdas dan mandiri."
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Program Sekolah'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">

    <div class="bg-white rounded-xl border border-blue-100 p-4 sm:p-5 mb-9">
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
            
            <div class="flex items-center gap-2 overflow-x-auto pb-1 lg:pb-0">
                <a href="{{ route('public.programs.index', array_filter(['search' => request('search')])) }}" 
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors whitespace-nowrap {{ !request('category') ? 'bg-[#0B2A5B] text-white' : 'bg-[#EEF4FF] text-[#0B2A5B] hover:bg-blue-100' }}">
                    <span>Semua</span>
                    <span class="text-[11px] font-mono px-1.5 py-0.5 rounded {{ !request('category') ? 'bg-white/20 text-white' : 'bg-white text-[#1E56B8]' }}">
                        {{ $totalProgramsCount ?? $programs->total() }}
                    </span>
                </a>

                @foreach($categories as $cat)
                    @php
                        $isActive = request('category') === $cat;
                        $count = $categoryCounts[$cat] ?? 0;
                    @endphp
                    <a href="{{ route('public.programs.index', array_filter(['category' => $cat, 'search' => request('search')])) }}" 
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors whitespace-nowrap {{ $isActive ? 'bg-[#0B2A5B] text-white' : 'bg-[#EEF4FF] text-[#0B2A5B] hover:bg-blue-100' }}">
                        <span>{{ $cat }}</span>
                        @if($count > 0)
                            <span class="text-[11px] font-mono px-1.5 py-0.5 rounded {{ $isActive ? 'bg-white/20 text-white' : 'bg-white text-[#1E56B8]' }}">
                                {{ $count }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('public.programs.index') }}" class="flex items-center gap-2 sm:w-72 flex-shrink-0">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari program..." 
                           class="w-full pl-9 pr-3 py-2 rounded-lg border border-blue-200 bg-white text-xs text-slate-800 placeholder-slate-400 focus:border-[#1E56B8] transition-colors">
                </div>
                <button type="submit" class="px-4 py-2 bg-[#0B2A5B] hover:bg-[#082047] text-white text-xs font-semibold rounded-lg transition-colors">
                    Cari
                </button>
                @if(request('search') || request('category'))
                    <a href="{{ route('public.programs.index') }}" class="px-2.5 py-2 bg-[#EEF4FF] hover:bg-blue-100 text-[#0B2A5B] text-xs font-semibold rounded-lg transition-colors" title="Reset filter">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>
        </div>
    </div>

    @if($programs->count())
        @php
            $categoryIcons = [
                'Program Unggulan' => 'fas fa-award',
                'Pembiasaan Karakter' => 'fas fa-heart',
                'Program Akademik' => 'fas fa-book-open-reader',
                'Lingkungan & Adiwiyata' => 'fas fa-leaf',
                'Kemitraan & Parenting' => 'fas fa-handshake-angle',
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($programs as $program)
                @php
                    $icon = $categoryIcons[$program->category] ?? 'fas fa-star';
                @endphp

                <a href="{{ route('public.programs.show', $program->slug) }}" class="group bg-white rounded-2xl border border-blue-100 card-hover flex flex-col justify-between overflow-hidden shadow-[0_10px_28px_-14px_rgba(11,42,91,0.12)]">
                    <div>
                        <div class="aspect-[16/9] overflow-hidden relative bg-[#0B2A5B] img-zoom">
                            @if($program->image)
                                <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-blue-200 text-3xl">
                                    <i class="{{ $icon }}"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-5">
                            <span class="text-xs font-semibold text-[#1E56B8] block mb-1">{{ $program->category }}</span>
                            <h3 class="font-serif text-base font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors leading-snug line-clamp-2 mb-2">
                                {{ $program->name }}
                            </h3>
                            @if($program->description)
                                <p class="text-slate-600 text-xs leading-relaxed line-clamp-2">
                                    {{ $program->description }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span class="truncate">{{ $program->schedule_info ?: ($program->target_audience ?: 'Program Rutin') }}</span>
                        <span class="font-semibold text-[#1E56B8] flex-shrink-0 ml-2">Detail &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>

        @if($programs->hasPages())
            <div class="mt-10">
                {{ $programs->links() }}
            </div>
        @endif

    @else
        <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
            <i class="fas fa-chalkboard-user text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Tidak Ada Program yang Sesuai</h3>
            <p class="text-slate-500 text-sm mt-1 max-w-md mx-auto">
                Tidak ditemukan program sekolah dengan kata kunci atau kategori tersebut.
            </p>
            <div class="mt-4">
                <a href="{{ route('public.programs.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B2A5B] hover:bg-[#082047] text-white rounded-lg text-xs font-semibold transition-colors">
                    <span>Tampilkan Semua Program</span>
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
