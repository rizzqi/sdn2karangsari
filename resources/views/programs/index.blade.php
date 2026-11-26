@extends('layouts.app')

@section('title', 'Program & Pembiasaan Sekolah - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 lg:py-24 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Profil', 'url' => route('public.profile')],
            ['label' => 'Program Sekolah'],
        ]])
        <div class="max-w-3xl" data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-sky-200">
                <span class="h-2 w-2 rounded-full bg-sky-400 animate-pulse"></span>
                <span>Inovasi, Karakter & Adiwiyata</span>
            </div>
            
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-tight">
                Program & Pembiasaan Sekolah
            </h1>
            
            <p class="text-slate-200 mt-4 text-sm sm:text-base lg:text-lg leading-relaxed">
                Rangkaian kegiatan unggulan, pembiasaan karakter harian, dan program kontekstual di SDN 2 Karangsari untuk mencetak generasi yang cerdas, berbudi pekerti luhur, dan mandiri.
            </p>

            <!-- Quick Metrics Strip in Hero -->
            <div class="flex flex-wrap items-center gap-3 sm:gap-4 mt-8 pt-6 border-t border-white/15">
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-3.5 py-1.5 rounded-xl text-xs font-semibold text-white border border-white/10">
                    <i class="fas fa-cubes text-sky-300"></i>
                    <span><strong>{{ $totalProgramsCount ?? $programs->total() }}</strong> Program Terdata</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-3.5 py-1.5 rounded-xl text-xs font-semibold text-white border border-white/10">
                    <i class="fas fa-award text-amber-300"></i>
                    <span>Kurikulum Merdeka & P5</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-3.5 py-1.5 rounded-xl text-xs font-semibold text-white border border-white/10">
                    <i class="fas fa-leaf text-emerald-300"></i>
                    <span>Budaya Adiwiyata & Sehat</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">

    <!-- ===== FILTER & SEARCH TOOLBAR ===== -->
    <div class="bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 mb-10 shadow-sm" data-aos="fade-up">
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-5">
            
            <!-- Category Filter Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 lg:pb-0 scrollbar-none">
                <a href="{{ route('public.programs.index', array_filter(['search' => request('search')])) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-xs font-bold transition whitespace-nowrap {{ !request('category') ? 'bg-slate-900 text-white shadow-md shadow-slate-900/20' : 'bg-slate-100/90 text-slate-600 hover:bg-slate-200' }}">
                    <i class="fas fa-border-all text-[11px]"></i>
                    <span>Semua</span>
                    <span class="text-[10px] font-mono px-1.5 py-0.5 rounded-md {{ !request('category') ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $totalProgramsCount ?? $programs->total() }}
                    </span>
                </a>

                @php
                    $catIcons = [
                        'Program Unggulan' => 'fas fa-award',
                        'Pembiasaan Karakter' => 'fas fa-heart',
                        'Program Akademik' => 'fas fa-book-open-reader',
                        'Lingkungan & Adiwiyata' => 'fas fa-leaf',
                        'Kemitraan & Parenting' => 'fas fa-handshake-angle',
                    ];
                @endphp

                @foreach($categories as $cat)
                    @php
                        $isActive = request('category') === $cat;
                        $count = $categoryCounts[$cat] ?? 0;
                        $icon = $catIcons[$cat] ?? 'fas fa-star';
                    @endphp
                    <a href="{{ route('public.programs.index', array_filter(['category' => $cat, 'search' => request('search')])) }}" 
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-xs font-bold transition whitespace-nowrap {{ $isActive ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20' : 'bg-slate-100/90 text-slate-600 hover:bg-slate-200' }}">
                        <i class="{{ $icon }} text-[11px] opacity-80"></i>
                        <span>{{ $cat }}</span>
                        @if($count > 0)
                            <span class="text-[10px] font-mono px-1.5 py-0.5 rounded-md {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                                {{ $count }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>

            <!-- Search Form -->
            <form method="GET" action="{{ route('public.programs.index') }}" class="flex items-center gap-2 sm:w-80 flex-shrink-0">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari program sekolah..." 
                           class="w-full pl-9 pr-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/70 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition">
                </div>
                <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-2xl transition shadow-sm">
                    Cari
                </button>
                @if(request('search') || request('category'))
                    <a href="{{ route('public.programs.index') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-2xl transition" title="Reset filter">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>
        </div>

        @if(request('search') || request('category'))
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <div>
                    Menampilkan hasil untuk 
                    @if(request('category'))
                        kategori <strong class="text-slate-800">"{{ request('category') }}"</strong>
                    @endif
                    @if(request('search'))
                        pencarian <strong class="text-slate-800">"{{ request('search') }}"</strong>
                    @endif
                </div>
                <a href="{{ route('public.programs.index') }}" class="text-sky-600 hover:underline font-semibold">
                    Tampilkan Semua Program
                </a>
            </div>
        @endif
    </div>

    <!-- ===== PROGRAMS GRID ===== -->
    @if($programs->count())
        @php
            $categoryMeta = [
                'Program Unggulan' => [
                    'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
                    'icon' => 'fas fa-award',
                    'icon_bg' => 'bg-amber-100 text-amber-600',
                    'card_gradient' => 'from-amber-500 via-amber-600 to-orange-600',
                    'hover_border' => 'group-hover:border-amber-200',
                    'hover_text' => 'group-hover:text-amber-600',
                ],
                'Pembiasaan Karakter' => [
                    'badge' => 'bg-purple-50 text-purple-800 border-purple-200',
                    'icon' => 'fas fa-heart',
                    'icon_bg' => 'bg-purple-100 text-purple-600',
                    'card_gradient' => 'from-purple-600 via-indigo-600 to-purple-700',
                    'hover_border' => 'group-hover:border-purple-200',
                    'hover_text' => 'group-hover:text-purple-600',
                ],
                'Program Akademik' => [
                    'badge' => 'bg-sky-50 text-sky-800 border-sky-200',
                    'icon' => 'fas fa-book-open-reader',
                    'icon_bg' => 'bg-sky-100 text-sky-600',
                    'card_gradient' => 'from-sky-500 via-blue-600 to-indigo-600',
                    'hover_border' => 'group-hover:border-sky-200',
                    'hover_text' => 'group-hover:text-sky-600',
                ],
                'Lingkungan & Adiwiyata' => [
                    'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    'icon' => 'fas fa-leaf',
                    'icon_bg' => 'bg-emerald-100 text-emerald-600',
                    'card_gradient' => 'from-emerald-500 via-teal-600 to-emerald-700',
                    'hover_border' => 'group-hover:border-emerald-200',
                    'hover_text' => 'group-hover:text-emerald-600',
                ],
                'Kemitraan & Parenting' => [
                    'badge' => 'bg-rose-50 text-rose-800 border-rose-200',
                    'icon' => 'fas fa-handshake-angle',
                    'icon_bg' => 'bg-rose-100 text-rose-600',
                    'card_gradient' => 'from-rose-500 via-pink-600 to-rose-600',
                    'hover_border' => 'group-hover:border-rose-200',
                    'hover_text' => 'group-hover:text-rose-600',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($programs as $i => $program)
                @php
                    $style = $categoryMeta[$program->category] ?? [
                        'badge' => 'bg-slate-100 text-slate-800 border-slate-200',
                        'icon' => 'fas fa-star',
                        'icon_bg' => 'bg-slate-100 text-slate-600',
                        'card_gradient' => 'from-slate-700 to-slate-900',
                        'hover_border' => 'group-hover:border-sky-200',
                        'hover_text' => 'group-hover:text-sky-600',
                    ];
                @endphp

                <div class="group bg-white rounded-3xl border border-slate-200/80 hover:shadow-xl hover:shadow-slate-200/50 {{ $style['hover_border'] }} transition-all duration-300 flex flex-col justify-between overflow-hidden relative" 
                     data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                    
                    <div>
                        <!-- Cover Header: Photo or Category Hero Banner -->
                        <div class="aspect-[16/9] overflow-hidden relative bg-gradient-to-br {{ $style['card_gradient'] }}">
                            @if($program->image)
                                <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-black/20"></div>
                            @else
                                <!-- Decorative Aesthetic Header when no image -->
                                <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center text-white relative">
                                    <div class="absolute -right-6 -top-6 w-28 h-28 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
                                    <div class="absolute -left-6 -bottom-6 w-28 h-28 bg-black/15 rounded-full blur-xl pointer-events-none"></div>
                                    
                                    <div class="h-14 w-14 rounded-2xl bg-white/15 backdrop-blur-md flex items-center justify-center text-2xl mb-2 shadow-lg group-hover:scale-110 transition duration-300 border border-white/20">
                                        <i class="{{ $style['icon'] }} text-white"></i>
                                    </div>
                                    <span class="text-[11px] font-bold text-white/90 uppercase tracking-widest">{{ $program->category }}</span>
                                </div>
                            @endif

                            <!-- Floating Badges on Image -->
                            <div class="absolute top-4 left-4 right-4 flex items-center justify-between pointer-events-none">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider backdrop-blur-md bg-white/95 text-slate-800 shadow-sm border border-white/40">
                                    <i class="{{ $style['icon'] }} text-[10px] text-sky-600"></i>
                                    <span>{{ $program->category }}</span>
                                </span>
                            </div>
                        </div>

                        <!-- Card Body Content -->
                        <div class="p-6 sm:p-7">
                            
                            <!-- Title -->
                            <h3 class="text-base sm:text-lg font-black text-slate-900 {{ $style['hover_text'] }} transition leading-snug mb-3">
                                <a href="{{ route('public.programs.show', $program->slug) }}" class="line-clamp-2">
                                    {{ $program->name }}
                                </a>
                            </h3>

                            <!-- Description -->
                            @if($program->description)
                                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-3 mb-5">
                                    {{ $program->description }}
                                </p>
                            @endif

                            <!-- Metadata Micro-cards (Uniform Height Alignment) -->
                            <div class="space-y-2 pt-1 border-t border-slate-100">
                                @if($program->schedule_info)
                                    <div class="flex items-center gap-2.5 p-2 rounded-xl bg-slate-50/80 text-xs text-slate-600 border border-slate-100/80">
                                        <div class="h-6 w-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-[10px] flex-shrink-0">
                                            <i class="far fa-calendar-alt"></i>
                                        </div>
                                        <div class="min-w-0 flex-1 truncate">
                                            <span class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider">Jadwal</span>
                                            <span class="font-bold text-slate-800 text-xs truncate block">{{ $program->schedule_info }}</span>
                                        </div>
                                    </div>
                                @endif

                                @if($program->target_audience)
                                    <div class="flex items-center gap-2.5 p-2 rounded-xl bg-slate-50/80 text-xs text-slate-600 border border-slate-100/80">
                                        <div class="h-6 w-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-[10px] flex-shrink-0">
                                            <i class="fas fa-user-group"></i>
                                        </div>
                                        <div class="min-w-0 flex-1 truncate">
                                            <span class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider">Sasaran</span>
                                            <span class="font-bold text-slate-800 text-xs truncate block">{{ $program->target_audience }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>

                    <!-- Card Action Footer -->
                    <div class="p-6 sm:p-7 pt-0">
                        <a href="{{ route('public.programs.show', $program->slug) }}" 
                           class="w-full inline-flex items-center justify-between px-4 py-3 rounded-2xl bg-slate-50 hover:bg-slate-900 text-slate-700 hover:text-white text-xs font-bold transition duration-200 border border-slate-200/70 group-hover:border-slate-900 group">
                            <span>Pelajari Rincian Program</span>
                            <i class="fas fa-arrow-right text-[11px] group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($programs->hasPages())
            <div class="mt-12">
                {{ $programs->links() }}
            </div>
        @endif

    @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl p-12 sm:p-16 text-center border border-slate-200/80 shadow-sm" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <h3 class="text-xl font-black text-slate-900">Tidak Ada Program yang Sesuai</h3>
            <p class="text-slate-500 text-xs sm:text-sm mt-1 max-w-md mx-auto">
                Kami tidak menemukan program sekolah dengan kata kunci atau kategori tersebut. Silakan atur ulang pencarian Anda.
            </p>
            <div class="mt-6">
                <a href="{{ route('public.programs.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-2xl text-xs font-bold transition shadow-sm">
                    <i class="fas fa-rotate-left"></i>
                    <span>Tampilkan Semua Program</span>
                </a>
            </div>
        </div>
    @endif

    <!-- ===== CALL TO ACTION: ASPIRASI ===== -->
    <div class="mt-12 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-5 shadow-sm" data-aos="fade-up">
        <div class="flex items-center gap-4 text-center sm:text-left">
            <div class="h-12 w-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0 text-lg">
                <i class="fas fa-lightbulb"></i>
            </div>
            <div>
                <h4 class="text-base font-black text-slate-900">Punya Usulan Program atau Ingin Berkolaborasi?</h4>
                <p class="text-xs text-slate-500 mt-1">Sampaikan ide dan aspirasi Anda untuk kemajuan pendidikan di SDN 2 Karangsari.</p>
            </div>
        </div>
        <a href="{{ route('public.contact.index') }}" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold px-6 py-3 rounded-2xl shadow-sm transition whitespace-nowrap">
            <i class="fas fa-paper-plane"></i>
            <span>Sampaikan Aspirasi Anda</span>
        </a>
    </div>

</div>
@endsection
