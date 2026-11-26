@extends('layouts.app')

@section('title', 'Ekstrakurikuler - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Profil', 'url' => route('public.profile')],
            ['label' => 'Ekstrakurikuler'],
        ]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-emerald-300">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Pengembangan Diri
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Ekstrakurikuler
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Wadah penyaluran bakat, kreativitas, seni, dan olahraga bagi seluruh siswa SDN 2 Karangsari.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    @if($extracurriculars->count())
        <div class="flex items-center justify-between mb-10" data-aos="fade-up">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shadow-sm">
                    <i class="fas fa-people-group"></i>
                </div>
                <div>
                    <h2 class="font-black text-slate-900 text-xl">Daftar Kegiatan</h2>
                    <p class="text-xs text-slate-400">Total {{ $extracurriculars->count() }} Kegiatan Pengembangan Minat</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($extracurriculars as $i => $eks)
                <div class="card-hover group bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                    <div>
                        <div class="aspect-video bg-slate-100 overflow-hidden img-zoom relative">
                            @if($eks->image)
                                <img src="{{ asset('storage/' . $eks->image) }}" alt="{{ $eks->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-tr from-emerald-500 to-teal-700 flex items-center justify-center text-white text-4xl">
                                    <i class="fas fa-shapes"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <h3 class="font-black text-slate-900 text-lg group-hover:text-emerald-600 transition mb-2">
                                {{ $eks->name }}
                            </h3>
                            @if($eks->description)
                                <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 mb-4">
                                    {{ $eks->description }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                        @if($eks->schedule)
                            <span class="flex items-center gap-1.5 text-emerald-600 font-bold"><i class="far fa-clock"></i> {{ $eks->schedule }}</span>
                        @else
                            <span>Jadwal berkala</span>
                        @endif

                        @if($eks->coach)
                            <span class="font-medium text-slate-700 truncate max-w-[130px]"><i class="fas fa-user-tie text-[10px] text-slate-400 mr-1"></i>{{ $eks->coach }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fas fa-people-group"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Belum Ada Data Ekstrakurikuler</h3>
            <p class="text-slate-400 text-sm mt-1">Kegiatan ekstrakurikuler akan ditambahkan segera.</p>
        </div>
    @endif
</div>
@endsection
