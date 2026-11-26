@extends('layouts.app')

@section('title', 'Berita & Kegiatan - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Informasi'],
            ['label' => 'Berita Sekolah'],
        ]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-sky-200">
                <span class="h-2 w-2 rounded-full bg-sky-400 animate-pulse"></span>
                Warta & Artikel
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Berita Sekolah
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Informasi aktual mengenai agenda, kegiatan belajar, serta prestasi peserta didik di SDN 2 Karangsari.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    
    <!-- Filter & Search Bar -->
    <div class="mb-12" data-aos="fade-up">
        <form action="{{ route('public.articles.index') }}" method="GET" class="max-w-2xl">
            <div class="flex items-center gap-3 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm focus-within:border-sky-500 focus-within:ring-4 focus-within:ring-sky-500/10 transition-all">
                <div class="pl-3 text-slate-400">
                    <i class="fas fa-search"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita atau topik kegiatan..." class="w-full py-2.5 px-2 text-sm text-slate-800 placeholder-slate-400 bg-transparent border-0 focus:ring-0">
                <button type="submit" class="btn-shine bg-gradient-to-r from-sky-500 to-blue-600 text-white text-xs font-bold px-6 py-3 rounded-xl shadow hover:shadow-md transition flex-shrink-0">
                    Cari
                </button>
            </div>
            @if(request('search'))
                <div class="mt-3 flex items-center gap-2 text-xs text-slate-500">
                    <span>Hasil pencarian untuk: <strong>"{{ request('search') }}"</strong></span>
                    <a href="{{ route('public.articles.index') }}" class="text-sky-600 hover:underline font-semibold ml-2">Reset</a>
                </div>
            @endif
        </form>
    </div>

    @if($articles->count())
        @php $first = $articles->first(); @endphp
        
        <!-- Featured Top Article (Only on first page without search query if preferred, or just first in list) -->
        @if(!request('search') && $articles->currentPage() == 1)
            <a href="{{ route('public.articles.show', $first->slug) }}" class="card-hover block bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm mb-12 group" data-aos="fade-up">
                <div class="grid md:grid-cols-12">
                    <div class="md:col-span-7 aspect-video md:aspect-auto min-h-[320px] bg-slate-100 overflow-hidden img-zoom relative">
                        @if($first->thumbnail)
                            <img src="{{ asset('storage/' . $first->thumbnail) }}" alt="{{ $first->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full min-h-[320px] bg-gradient-to-br from-sky-400 to-blue-600 flex items-center justify-center text-white text-5xl">
                                <i class="fas fa-newspaper"></i>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4">
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider bg-sky-500 text-white shadow-md">
                                Berita Utama
                            </span>
                        </div>
                    </div>
                    <div class="md:col-span-5 p-8 sm:p-10 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                @if($first->category)
                                    <span class="text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-slate-100 text-slate-700">
                                        {{ $first->category->name }}
                                    </span>
                                @endif
                                <span class="text-xs text-slate-400"><i class="far fa-calendar text-slate-300 mr-1"></i> {{ $first->published_at ? $first->published_at->format('d M Y') : '-' }}</span>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900 group-hover:text-sky-600 transition-colors leading-snug mb-4">
                                {{ $first->title }}
                            </h2>
                            <p class="text-slate-500 text-sm leading-relaxed line-clamp-4">
                                {{ strip_tags($first->content) }}
                            </p>
                        </div>
                        <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                            <span><i class="far fa-eye mr-1"></i> {{ $first->views ?? 0 }} pembaca</span>
                            <span class="font-bold text-sky-600 group-hover:translate-x-1 transition-transform flex items-center gap-1">
                                Baca Selengkapnya <i class="fas fa-arrow-right text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        @endif

        <!-- Articles Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @php 
                $list = (!request('search') && $articles->currentPage() == 1) ? $articles->skip(1) : $articles; 
            @endphp
            @foreach($list as $i => $article)
                <a href="{{ route('public.articles.show', $article->slug) }}" class="card-hover group bg-white rounded-3xl border border-slate-100 p-5 shadow-sm flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                    <div>
                        <div class="aspect-video rounded-2xl overflow-hidden bg-slate-100 mb-4 img-zoom relative">
                            @if($article->thumbnail)
                                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white text-3xl">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 mb-2.5">
                            @if($article->category)
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-md bg-sky-50 text-sky-700 uppercase tracking-wider">
                                    {{ $article->category->name }}
                                </span>
                            @endif
                            <span class="text-[11px] text-slate-400">{{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</span>
                        </div>
                        <h3 class="font-bold text-slate-900 group-hover:text-sky-600 transition text-base leading-snug line-clamp-2 mb-2">
                            {{ $article->title }}
                        </h3>
                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                            {{ strip_tags($article->content) }}
                        </p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                        <span><i class="far fa-eye mr-1"></i> {{ $article->views }} views</span>
                        <span class="font-bold text-sky-600">Selengkapnya &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $articles->links() }}
        </div>

    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fas fa-newspaper"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Tidak ada berita ditemukan</h3>
            <p class="text-slate-400 text-sm mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
        </div>
    @endif

</div>
@endsection

