@extends('layouts.app')

@section('title', 'Galeri Foto & Video - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Galeri Sekolah"
    eyebrow="Dokumentasi Kegiatan"
    subtitle="Kumpulan dokumentasi foto dan video aktivitas serta kegiatan keluarga besar SDN 2 Karangsari."
    :breadcrumbs="[
        ['label' => 'Informasi'],
        ['label' => 'Galeri Sekolah'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    @if($galleries->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($galleries as $gallery)
                <a href="{{ route('public.galleries.show', $gallery->id) }}" class="group block bg-white rounded-2xl border border-blue-100 overflow-hidden card-hover shadow-[0_10px_28px_-14px_rgba(11,42,91,0.12)]">
                    <div class="aspect-square img-zoom bg-slate-100 relative">
                        @if($gallery->cover_image)
                            <img src="{{ asset('storage/' . $gallery->cover_image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-3xl">
                                <i class="fas fa-images"></i>
                            </div>
                        @endif

                        @if($gallery->photos_count || $gallery->videos_count)
                        <div class="absolute top-2.5 right-2.5 flex items-center gap-1.5 text-[11px] font-semibold">
                            @if($gallery->photos_count)
                                <span class="bg-white/85 backdrop-blur-md border border-white/80 text-[#0B2A5B] px-2.5 py-0.5 rounded-full"><i class="fas fa-camera text-[10px] mr-1"></i>{{ $gallery->photos_count }}</span>
                            @endif
                            @if($gallery->videos_count)
                                <span class="bg-white/85 backdrop-blur-md border border-white/80 text-[#0B2A5B] px-2.5 py-0.5 rounded-full"><i class="fas fa-video text-[10px] mr-1"></i>{{ $gallery->videos_count }}</span>
                            @endif
                        </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <h3 class="font-serif font-bold text-[#0B2A5B] text-base group-hover:text-[#1E56B8] transition-colors line-clamp-1">
                            {{ $gallery->title }}
                        </h3>
                        @if($gallery->description)
                            <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $gallery->description }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $galleries->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
            <i class="fas fa-images text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Belum Ada Album Galeri</h3>
            <p class="text-slate-500 text-sm mt-1">Dokumentasi kegiatan akan segera ditambahkan di halaman ini.</p>
        </div>
    @endif
</div>
@endsection
