@extends('layouts.app')

@section('title', $article->title . ' - SDN 2 Karangsari')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="{{ route('public.articles.index') }}" class="inline-flex items-center gap-2.5 text-gray-500 hover:text-sky-600 mb-8 transition-all duration-300 group">
        <div class="h-10 w-10 bg-gray-100 group-hover:bg-sky-50 rounded-xl flex items-center justify-center transition-all duration-300 group-hover:shadow-sm group-hover:shadow-sky-500/10">
            <i class="fas fa-arrow-left text-sm group-hover:-translate-x-0.5 transition-transform"></i>
        </div>
        <span class="text-sm font-semibold underline-hover">Kembali ke Berita</span>
    </a>

    <article class="bg-white rounded-3xl border border-gray-100/80 overflow-hidden glow-blue" data-aos="fade-up">
        @if($article->thumbnail)
            <div class="aspect-video overflow-hidden relative">
                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
            </div>
        @endif

        <div class="p-8 md:p-12">
            <div class="flex flex-wrap items-center gap-2 mb-5">
                @if($article->category)
                    <span class="text-xs bg-gradient-to-r from-sky-500 to-blue-600 text-white px-4 py-1.5 rounded-full font-bold shadow-sm shadow-sky-500/20">{{ $article->category->name }}</span>
                @endif
                <span class="text-xs text-gray-400 font-medium"><i class="fas fa-circle text-[4px] text-gray-300 mx-1.5 align-middle"></i> Dipublikasikan</span>
            </div>

            <h1 class="text-3xl md:text-4xl lg:text-[42px] font-extrabold text-gray-900 leading-[1.15] mb-8">{{ $article->title }}</h1>

            <div class="flex flex-wrap items-center gap-5 mb-8 pb-8 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 bg-gradient-to-br from-sky-400 to-blue-600 rounded-full flex items-center justify-center shadow-sm shadow-sky-500/20">
                        <i class="fas fa-user text-white text-xs"></i>
                    </div>
                    <div>
                        <p class="text-gray-900 text-sm font-bold">{{ $article->user->name ?? 'Admin' }}</p>
                        <p class="text-gray-400 text-xs">Penulis</p>
                    </div>
                </div>
                <div class="h-8 w-px bg-gray-200"></div>
                <div class="flex items-center gap-1.5 text-gray-500 text-sm">
                    <div class="h-7 w-7 bg-sky-50 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-sky-500 text-xs"></i>
                    </div>
                    <span class="font-medium">{{ $article->published_at->format('d F Y') }}</span>
                </div>
                <div class="flex items-center gap-1.5 text-gray-500 text-sm">
                    <div class="h-7 w-7 bg-sky-50 rounded-lg flex items-center justify-center">
                        <i class="fas fa-eye text-sky-500 text-xs"></i>
                    </div>
                    <span class="font-medium">{{ number_format($article->views) }} views</span>
                </div>
            </div>

            <div class="prose prose-sky prose-lg max-w-none text-gray-700 leading-relaxed">
                {!! $article->content !!}
            </div>

            <div class="mt-10 pt-8 border-t border-gray-100">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-gray-400 text-xs">
                        <i class="fas fa-share-alt text-sky-500"></i>
                        <span class="font-semibold uppercase tracking-wider">Bagikan artikel ini</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="h-9 w-9 bg-gray-100 hover:bg-blue-50 rounded-xl flex items-center justify-center text-gray-400 hover:text-blue-600 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-facebook-f text-sm"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}" target="_blank" class="h-9 w-9 bg-gray-100 hover:bg-sky-50 rounded-xl flex items-center justify-center text-gray-400 hover:text-sky-500 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-twitter text-sm"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank" class="h-9 w-9 bg-gray-100 hover:bg-emerald-50 rounded-xl flex items-center justify-center text-gray-400 hover:text-emerald-600 transition-all duration-300 hover:scale-110">
                            <i class="fab fa-whatsapp text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <div class="mt-10 text-center">
        <a href="{{ route('public.articles.index') }}" class="inline-flex items-center gap-2.5 bg-gray-100 text-gray-600 px-8 py-3.5 rounded-2xl hover:bg-sky-50 hover:text-sky-600 transition-all duration-300 font-semibold text-sm hover:shadow-sm hover:shadow-sky-500/10">
            <i class="fas fa-arrow-left"></i> Lihat Semua Berita
        </a>
    </div>
</div>
@endsection
