@extends('layouts.app')

@section('title', $article->title . ' - SDN 2 Karangsari')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 sm:pt-24 pb-14">
    <a href="{{ route('public.articles.index') }}" class="inline-flex items-center gap-2 text-[#1E56B8] hover:text-[#0B2A5B] mb-6 text-sm font-semibold transition-colors">
        <i class="fas fa-arrow-left text-xs"></i>
        <span>Kembali ke Daftar Berita</span>
    </a>

    <article class="bg-white rounded-2xl border border-blue-100 overflow-hidden shadow-[0_14px_34px_-16px_rgba(11,42,91,0.12)]">
        @if($article->thumbnail)
            <div class="aspect-video overflow-hidden bg-slate-100">
                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 sm:p-10">
            <div class="flex flex-wrap items-center gap-2.5 mb-3 text-xs">
                @if($article->category)
                    <span class="text-[#1E56B8] font-semibold">{{ $article->category->name }}</span>
                    <span class="text-slate-300">&bull;</span>
                @endif
                <span class="text-slate-500">{{ $article->published_at->format('d F Y') }}</span>
                <span class="text-slate-300">&bull;</span>
                <span class="text-slate-500">{{ number_format($article->views) }} kali dibaca</span>
            </div>

            <h1 class="font-serif text-2xl sm:text-4xl font-bold text-[#0B2A5B] leading-[1.3] mb-5">{{ $article->title }}</h1>

            <div class="flex items-center gap-2.5 mb-7 pb-6 border-b border-blue-100 text-xs text-slate-500">
                <div class="h-8 w-8 bg-[#0B2A5B] text-[#FFC21A] rounded-full flex items-center justify-center font-bold">
                    {{ strtoupper(substr($article->user->name ?? 'A', 0, 1)) }}
                </div>
                <div>
                    <span class="font-semibold text-[#0B2A5B] block">{{ $article->user->name ?? 'Admin' }}</span>
                    <span class="text-slate-500">Penulis</span>
                </div>
            </div>

            <div class="prose prose-slate prose-lg max-w-none text-slate-700 leading-relaxed">
                {!! $article->content !!}
            </div>

            <div class="mt-8 pt-6 border-t border-blue-100 flex flex-wrap items-center justify-between gap-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bagikan artikel</span>
                <div class="flex items-center gap-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="h-9 w-9 bg-[#EEF4FF] hover:bg-[#0B2A5B] rounded-lg flex items-center justify-center text-[#1E56B8] hover:text-white transition-colors">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}" target="_blank" class="h-9 w-9 bg-[#EEF4FF] hover:bg-[#0B2A5B] rounded-lg flex items-center justify-center text-[#1E56B8] hover:text-white transition-colors">
                        <i class="fab fa-twitter text-sm"></i>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank" class="h-9 w-9 bg-[#EEF4FF] hover:bg-[#0B2A5B] rounded-lg flex items-center justify-center text-[#1E56B8] hover:text-white transition-colors">
                        <i class="fab fa-whatsapp text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </article>
</div>
@endsection
