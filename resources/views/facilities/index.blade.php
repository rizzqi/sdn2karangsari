@extends('layouts.app')

@section('title', 'Fasilitas & Sarana - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Profil', 'url' => route('public.profile')],
            ['label' => 'Fasilitas Sekolah'],
        ]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-amber-300">
                <span class="h-2 w-2 rounded-full bg-amber-400 animate-pulse"></span>
                Sarana & Prasarana
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Fasilitas Sekolah
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Infrastruktur dan sarana prasarana modern untuk mendukung terciptanya ekosistem belajar yang nyaman dan kondusif.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    @if($facilities->count())
        <div class="flex items-center justify-between mb-10" data-aos="fade-up">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg shadow-sm">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h2 class="font-black text-slate-900 text-xl">Daftar Fasilitas</h2>
                    <p class="text-xs text-slate-400">Total {{ $facilities->count() }} Fasilitas Penunjang Pembelajaran</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($facilities as $i => $facility)
                <div class="card-hover group bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                    <div>
                        <div class="aspect-[16/10] bg-slate-100 overflow-hidden img-zoom relative">
                            @if($facility->image)
                                <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white text-4xl">
                                    <i class="fas fa-building"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="h-9 w-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0 text-sm">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <h3 class="font-black text-slate-900 text-lg group-hover:text-amber-600 transition leading-snug">
                                    {{ $facility->name }}
                                </h3>
                            </div>
                            
                            @if($facility->description)
                                <p class="text-slate-500 text-sm leading-relaxed mt-2">
                                    {{ $facility->description }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fas fa-building"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Data Fasilitas Belum Ditambahkan</h3>
            <p class="text-slate-400 text-sm mt-1">Data sarana prasarana sekolah akan segera diperbarui.</p>
        </div>
    @endif
</div>
@endsection
