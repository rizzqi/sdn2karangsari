@extends('layouts.app')

@section('title', 'Kurikulum & Program Belajar - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Profil', 'url' => route('public.profile')],
            ['label' => 'Kurikulum Sekolah'],
        ]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-sky-200">
                <span class="h-2 w-2 rounded-full bg-sky-400 animate-pulse"></span>
                Struktur Pembelajaran
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Kurikulum Sekolah
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Penerapan Kurikulum Merdeka yang berpusat pada minat, bakat, serta penguatan Profil Pelajar Pancasila.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    @if($curriculums->count())
        <div class="mb-14">
            <div class="flex items-center gap-3 mb-8" data-aos="fade-up">
                <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg shadow-sm">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <h2 class="font-black text-slate-900 text-xl">Program Kurikulum</h2>
                    <p class="text-xs text-slate-400">Kerangka acuan pendidikan terintegrasi</p>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-8">
                @foreach($curriculums as $i => $curriculum)
                    <a href="{{ route('public.curriculums.show', $curriculum->slug) }}" class="card-hover group bg-white rounded-3xl border border-slate-100 p-8 shadow-sm flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                        <div>
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-tr from-sky-500 to-blue-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-sky-500/20 mb-6">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3 class="text-xl font-black text-slate-900 group-hover:text-sky-600 transition leading-snug mb-3">
                                {{ $curriculum->name }}
                            </h3>
                            @if($curriculum->description)
                                <p class="text-slate-500 text-sm leading-relaxed line-clamp-3">
                                    {{ $curriculum->description }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-sky-600">
                            <span>Pelajari Struktur Kurikulum</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fas fa-book"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Data Kurikulum Belum Ditambahkan</h3>
            <p class="text-slate-400 text-sm mt-1">Struktur kurikulum akan segera diperbarui oleh pihak sekolah.</p>
        </div>
    @endif
</div>
@endsection

