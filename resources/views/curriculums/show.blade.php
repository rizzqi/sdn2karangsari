@extends('layouts.app')

@section('title', $curriculum->name . ' - Kurikulum - SDN 2 Karangsari')

@section('content')
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="dots-pattern absolute inset-0"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Profil', 'url' => route('public.profile')],
            ['label' => 'Kurikulum', 'url' => route('public.curriculums.index')],
            ['label' => $curriculum->name],
        ]])
        <div>
            <a href="{{ route('public.curriculums.index') }}" class="inline-flex items-center gap-2 text-white/70 hover:text-white text-sm mb-4 transition">
                <i class="fas fa-arrow-left text-xs"></i> Kembali ke Kurikulum
            </a>
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 px-4 py-2 rounded-full text-sm font-medium mb-6">
                <div class="h-2 w-2 bg-blue-400 rounded-full animate-pulse"></div>
                Kurikulum
            </div>
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight">
                <span class="gradient-text">{{ $curriculum->name }}</span>
            </h1>
            @if($curriculum->description)
                <p class="text-blue-200/80 mt-3 text-lg max-w-xl">{{ $curriculum->description }}</p>
            @endif
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            @if($curriculum->content)
                <div class="bg-white rounded-3xl border border-gray-100/80 p-8 md:p-10 card-hover">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="h-11 w-11 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                            <i class="fas fa-book-open text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-extrabold text-gray-900">Detail Kurikulum</h2>
                            <div class="h-1 w-8 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full mt-1"></div>
                        </div>
                    </div>
                    <div class="text-gray-700 leading-relaxed text-sm whitespace-pre-line">{{ $curriculum->content }}</div>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            @if(isset($otherCurriculums) && $otherCurriculums->count())
            <div class="bg-white rounded-3xl border border-gray-100/80 p-7 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <div class="h-11 w-11 bg-gradient-to-br from-sky-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/20 text-white">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-gray-900">Kurikulum Lainnya</h3>
                        <p class="text-xs text-gray-400">Program pembelajaran lainnya</p>
                    </div>
                </div>
                <div class="space-y-3">
                    @foreach($otherCurriculums as $other)
                        <a href="{{ route('public.curriculums.show', $other->slug) }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-sky-50/70 border border-transparent hover:border-sky-100 transition group">
                            <div class="h-9 w-9 bg-sky-50 group-hover:bg-sky-500 group-hover:text-white rounded-xl flex items-center justify-center flex-shrink-0 text-sky-600 transition">
                                <i class="fas fa-graduation-cap text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-900 group-hover:text-sky-600 transition truncate">{{ $other->name }}</p>
                                <span class="text-[11px] text-gray-400 block truncate">Lihat detail struktur</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="bg-gradient-to-br from-sky-50 to-blue-50 rounded-3xl border border-sky-100 p-6">
                <h4 class="font-extrabold text-sky-900 text-sm mb-2 flex items-center gap-2">
                    <i class="fas fa-info-circle text-sky-600"></i> Informasi Kurikulum
                </h4>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Kurikulum di SDN 2 Karangsari dirancang untuk mengembangkan potensi akademik dan karakter peserta didik secara holistik.
                </p>
                <a href="{{ route('public.curriculums.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-sky-600 hover:text-sky-700">
                    <span>Semua Program Kurikulum</span>
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
