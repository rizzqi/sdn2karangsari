@extends('layouts.app')

@section('title', 'Galeri Foto & Video - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Informasi'],
            ['label' => 'Galeri Sekolah'],
        ]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-purple-300">
                <span class="h-2 w-2 rounded-full bg-purple-400 animate-pulse"></span>
                Dokumentasi & Memori
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Galeri Sekolah
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Kumpulan dokumentasi foto dan video aktivitas, perayaan, serta momen-momen berharga keluarga besar SDN 2 Karangsari.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    @if($galleries->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($galleries as $i => $gallery)
                <a href="{{ route('public.galleries.show', $gallery->id) }}" class="card-hover group block bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 80 }}">
                    <div class="aspect-square img-zoom bg-slate-100 relative">
                        @if($gallery->cover_image)
                            <img src="{{ asset('storage/' . $gallery->cover_image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-purple-400 to-indigo-600 flex items-center justify-center text-white text-4xl">
                                <i class="fas fa-images"></i>
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300"></div>
                        
                        <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                            <div class="flex items-center gap-2">
                                @if($gallery->photos_count)
                                    <span class="inline-flex items-center gap-1.5 bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-white text-xs font-bold">
                                        <i class="fas fa-camera text-[10px]"></i> {{ $gallery->photos_count }} Foto
                                    </span>
                                @endif
                                @if($gallery->videos_count)
                                    <span class="inline-flex items-center gap-1.5 bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-white text-xs font-bold">
                                        <i class="fas fa-video text-[10px]"></i> {{ $gallery->videos_count }} Video
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-5">
                        <h3 class="font-black text-slate-900 text-base group-hover:text-purple-600 transition line-clamp-1">
                            {{ $gallery->title }}
                        </h3>
                        @if($gallery->description)
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">{{ $gallery->description }}</p>
                        @endif
                        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                            <span>Album Kegiatan</span>
                            <span class="font-bold text-purple-600">Buka &rarr;</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $galleries->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fas fa-images"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Belum Ada Album Galeri</h3>
            <p class="text-slate-400 text-sm mt-1">Dokumentasi kegiatan akan segera ditambahkan di halaman ini.</p>
        </div>
    @endif
</div>
@endsection
