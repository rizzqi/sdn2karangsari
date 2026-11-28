@extends('layouts.app')

@section('title', 'Berita & Kegiatan - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Berita Sekolah"
    eyebrow="Warta &amp; Artikel"
    subtitle="Informasi aktual mengenai agenda, kegiatan belajar, serta prestasi peserta didik di SDN 2 Karangsari."
    :breadcrumbs="[
        ['label' => 'Informasi'],
        ['label' => 'Berita Sekolah'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    
    <!-- Filter & Search Bar -->
    <div class="mb-9">
        <form action="{{ route('public.articles.index') }}" method="GET" class="max-w-xl">
            <div class="flex items-center gap-2 bg-white p-1.5 rounded-lg border border-blue-200 focus-within:border-[#1E56B8] transition-colors">
                <div class="pl-3 text-slate-400">
                    <i class="fas fa-search text-sm"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita atau topik kegiatan..." class="w-full py-2 px-2 text-sm text-slate-800 placeholder-slate-400 bg-transparent border-0 focus:ring-0">
                <button type="submit" class="bg-[#0B2A5B] hover:bg-[#082047] text-white text-xs font-semibold px-5 py-2.5 rounded-md transition-colors flex-shrink-0">
                    Cari
                </button>
            </div>
            @if(request('search'))
                <div class="mt-2.5 flex items-center gap-2 text-xs text-slate-500">
                    <span>Hasil pencarian untuk: <strong>"{{ request('search') }}"</strong></span>
                    <a href="{{ route('public.articles.index') }}" class="text-[#1E56B8] hover:underline font-semibold ml-1">Reset</a>
                </div>
            @endif
        </form>
    </div>

    @if($articles->count())
        @php $first = $articles->first(); @endphp
        
        @if(!request('search') && $articles->currentPage() == 1)
            <a href="{{ route('public.articles.show', $first->slug) }}" class="block bg-white rounded-xl border border-blue-100 overflow-hidden card-hover mb-9 group">
                <div class="grid md:grid-cols-12">
                    <div class="md:col-span-6 aspect-video md:aspect-auto min-h-[260px] bg-slate-100 overflow-hidden img-zoom">
                        @if($first->thumbnail)
                            <img src="{{ asset('storage/' . $first->thumbnail) }}" alt="{{ $first->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full min-h-[260px] bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-4xl">
                                <i class="fas fa-newspaper"></i>
                            </div>
                        @endif
                    </div>
                    <div class="md:col-span-6 p-6 sm:p-8 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2.5 mb-3 text-xs">
                                @if($first->category)
                                    <span class="font-semibold text-[#1E56B8]">
                                        {{ $first->category->name }}
                                    </span>
                                    <span class="text-slate-300">•</span>
                                @endif
                                <span class="text-slate-500">{{ $first->published_at ? $first->published_at->format('d M Y') : '-' }}</span>
                            </div>
                            <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors leading-snug mb-3">
                                {{ $first->title }}
                            </h2>
                            <p class="text-slate-600 text-sm leading-relaxed line-clamp-3">
                                {{ strip_tags($first->content) }}
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $first->views ?? 0 }} kali dibaca</span>
                            <span class="font-semibold text-[#1E56B8] flex items-center gap-1">
                                Baca Selengkapnya <i class="fas fa-arrow-right text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        @endif

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php 
                $list = (!request('search') && $articles->currentPage() == 1) ? $articles->skip(1) : $articles; 
            @endphp
            @foreach($list as $article)
                <a href="{{ route('public.articles.show', $article->slug) }}" class="group bg-white rounded-xl border border-blue-100 p-4 card-hover flex flex-col justify-between">
                    <div>
                        <div class="aspect-video rounded-lg overflow-hidden bg-slate-100 mb-4 img-zoom">
                            @if($article->thumbnail)
                                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-3xl">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 mb-2 text-xs">
                            @if($article->category)
                                <span class="font-semibold text-[#1E56B8]">
                                    {{ $article->category->name }}
                                </span>
                                <span class="text-slate-300">•</span>
                            @endif
                            <span class="text-slate-500">{{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</span>
                        </div>
                        <h3 class="font-serif font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors text-base leading-snug line-clamp-2 mb-2">
                            {{ $article->title }}
                        </h3>
                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                            {{ strip_tags($article->content) }}
                        </p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span><i class="far fa-eye mr-1"></i> {{ $article->views }} dibaca</span>
                        <span class="font-semibold text-[#1E56B8]">Selengkapnya &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $articles->links() }}
        </div>

    @else
        <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
            <i class="fas fa-newspaper text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Tidak ada berita ditemukan</h3>
            <p class="text-slate-500 text-sm mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
        </div>
    @endif

</div>
@endsection
