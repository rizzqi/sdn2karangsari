@extends('layouts.app')

@section('title', $gallery->title . ' - Galeri - SDN 2 Karangsari')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="{{ route('public.galleries.index') }}" class="inline-flex items-center gap-2.5 text-gray-500 hover:text-purple-600 mb-8 transition-all duration-300 group">
        <div class="h-10 w-10 bg-gray-100 group-hover:bg-purple-50 rounded-xl flex items-center justify-center transition-all duration-300 group-hover:shadow-sm">
            <i class="fas fa-arrow-left text-sm group-hover:-translate-x-0.5 transition-transform"></i>
        </div>
        <span class="text-sm font-semibold underline-hover">Kembali ke Galeri</span>
    </a>

    <div class="bg-white rounded-3xl border border-gray-100/80 p-8 md:p-10 mb-8 glow-blue" data-aos="fade-up">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="h-1 w-6 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full"></div>
                    <span class="text-xs font-bold uppercase tracking-wider text-purple-600">Galeri</span>
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">{{ $gallery->title }}</h1>
                @if($gallery->description)
                    <p class="text-gray-500 mt-3 text-sm leading-relaxed max-w-2xl">{!! nl2br(e($gallery->description)) !!}</p>
                @endif
            </div>
            <div class="flex items-center gap-3">
                @if($gallery->photos->count())
                    <div class="flex items-center gap-2.5 bg-gradient-to-r from-purple-500 to-indigo-600 text-white px-5 py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-purple-500/20">
                        <i class="fas fa-camera"></i>
                        {{ $gallery->photos->count() }} foto
                    </div>
                @endif
                @if($gallery->videos->count())
                    <div class="flex items-center gap-2.5 bg-gradient-to-r from-blue-500 to-cyan-600 text-white px-5 py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-blue-500/20">
                        <i class="fas fa-video"></i>
                        {{ $gallery->videos->count() }} video
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($gallery->photos->count())
        <div>
            <div class="flex items-center gap-3 mb-6">
                <div class="h-1 w-8 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full"></div>
                <span class="text-xs font-bold uppercase tracking-wider text-purple-600">Semua Foto</span>
                <span class="text-xs text-gray-400 font-medium">({{ $gallery->photos->count() }})</span>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($gallery->photos as $i => $photo)
                <div class="aspect-square bg-gray-100 rounded-2xl overflow-hidden cursor-pointer border border-gray-100/80 card-hover group relative" onclick="openLightbox({{ $i }})" data-aos="zoom-in" data-aos-delay="{{ ($i % 4) * 100 }}">
                    <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->caption ?? $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-all duration-500 flex items-center justify-center">
                        <div class="h-12 w-12 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 scale-75 group-hover:scale-100 shadow-xl">
                            <i class="fas fa-expand text-gray-700 text-sm"></i>
                        </div>
                    </div>
                    @if($photo->caption)
                        <div class="absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/60 to-transparent translate-y-full group-hover:translate-y-0 transition-all duration-500">
                            <p class="text-white text-xs font-medium truncate">{{ $photo->caption }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($gallery->videos->count())
        <div class="{{ $gallery->photos->count() ? 'mt-12' : '' }}">
            <div class="flex items-center gap-3 mb-6">
                <div class="h-1 w-8 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-full"></div>
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Semua Video</span>
                <span class="text-xs text-gray-400 font-medium">({{ $gallery->videos->count() }})</span>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($gallery->videos as $i => $video)
                <div class="rounded-2xl overflow-hidden border border-gray-100/80" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}">
                    <div class="aspect-video bg-black">
                        <video controls playsinline preload="metadata" style="width:100%;height:100%;">
                            <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                            Browser Anda tidak mendukung pemutar video.
                        </video>
                    </div>
                    @if($video->caption)
                        <div class="px-4 py-3 bg-white">
                            <p class="text-sm text-gray-700 font-medium">{{ $video->caption }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if(!$gallery->photos->count() && !$gallery->videos->count())
        <div class="bg-white rounded-3xl border border-gray-100/80 p-20 text-center">
            <div class="h-24 w-24 bg-gradient-to-br from-purple-100 to-indigo-50 rounded-3xl flex items-center justify-center mx-auto mb-5 border border-purple-200/50">
                <i class="fas fa-photo-video text-purple-300 text-4xl"></i>
            </div>
            <h3 class="font-extrabold text-gray-700 text-xl mb-2">Belum ada konten</h3>
            <p class="text-gray-400 text-sm">Foto dan video akan ditambahkan segera</p>
        </div>
    @endif
</div>

<!-- ===== LIGHTBOX MODAL POPUP ===== -->
<div id="lightbox" 
     class="fixed inset-0 bg-black/90 backdrop-blur-md z-[9999] hidden items-center justify-center p-3 sm:p-6 select-none transition-all duration-300" 
     onclick="closeLightbox(event)"
     role="dialog"
     aria-modal="true">
    
    <!-- Tombol Tutup (Silang) Permanen di Pojok Kanan Atas Layar -->
    <button type="button" 
            onclick="closeLightbox(event)" 
            class="fixed top-4 right-4 sm:top-6 sm:right-6 z-[10010] flex items-center gap-2 px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-full bg-slate-900/85 hover:bg-slate-900 text-white text-xs sm:text-sm font-bold backdrop-blur-md border border-white/20 shadow-2xl transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer"
            aria-label="Tutup Pratinjau Foto"
            title="Tutup (Tekan ESC)">
        <i class="fas fa-times text-base text-rose-400"></i>
        <span>Tutup</span>
        <span class="text-[10px] bg-white/20 px-1.5 py-0.5 rounded text-slate-300 font-mono hidden sm:inline">ESC</span>
    </button>

    <!-- Tombol Foto Sebelumnya (Kiri) -->
    <button type="button"
            id="lightbox-prev-btn"
            onclick="prevPhoto(event)"
            class="fixed left-3 sm:left-6 top-1/2 -translate-y-1/2 z-[10010] h-11 w-11 sm:h-12 sm:w-12 rounded-full bg-slate-900/85 hover:bg-slate-900 text-white flex items-center justify-center backdrop-blur-md border border-white/20 shadow-xl transition-all duration-200 hover:scale-110 active:scale-95 cursor-pointer"
            aria-label="Foto Sebelumnya"
            title="Sebelumnya (Panah Kiri)">
        <i class="fas fa-chevron-left text-base sm:text-lg"></i>
    </button>

    <!-- Tombol Foto Selanjutnya (Kanan) -->
    <button type="button"
            id="lightbox-next-btn"
            onclick="nextPhoto(event)"
            class="fixed right-3 sm:right-6 top-1/2 -translate-y-1/2 z-[10010] h-11 w-11 sm:h-12 sm:w-12 rounded-full bg-slate-900/85 hover:bg-slate-900 text-white flex items-center justify-center backdrop-blur-md border border-white/20 shadow-xl transition-all duration-200 hover:scale-110 active:scale-95 cursor-pointer"
            aria-label="Foto Selanjutnya"
            title="Selanjutnya (Panah Kanan)">
        <i class="fas fa-chevron-right text-base sm:text-lg"></i>
    </button>

    <!-- Indikator Jumlah Foto (Pojok Kiri Atas) -->
    <div id="lightbox-counter" class="fixed top-4 left-4 sm:top-6 sm:left-6 z-[10010] px-3.5 py-1.5 rounded-full bg-slate-900/85 backdrop-blur-md border border-white/20 text-white/80 text-xs font-semibold shadow-lg">
        <i class="fas fa-camera mr-1.5 text-purple-400"></i>
        <span id="lightbox-counter-text">1 / 1</span>
    </div>

    <!-- Konten Gambar (Stop propagation agar klik foto tidak menutup modal) -->
    <div class="relative max-w-5xl max-h-[90vh] w-full flex flex-col items-center justify-center z-[10005] mx-auto px-10 sm:px-14" onclick="event.stopPropagation()">
        <div class="relative flex items-center justify-center overflow-hidden rounded-2xl shadow-2xl bg-black/40 border border-white/10">
            <img id="lightbox-img" 
                 src="" 
                 alt="Pratinjau Foto" 
                 class="max-h-[75vh] max-w-full w-auto h-auto object-contain rounded-2xl transition-all duration-200">
        </div>
        
        <div id="lightbox-caption-wrapper" class="mt-3 text-center max-w-2xl px-2 hidden">
            <p id="lightbox-caption" class="text-white/95 text-xs sm:text-sm font-medium bg-slate-900/85 backdrop-blur-md px-4 py-2 rounded-xl inline-block border border-white/10 shadow-lg leading-relaxed"></p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const galleryPhotos = @json($gallery->photos->map(function($p) {
        return [
            'src' => asset('storage/' . $p->image_path),
            'caption' => $p->caption ?? ''
        ];
    }));

    let currentPhotoIndex = 0;

    function openLightbox(input, caption) {
        if (typeof input === 'number') {
            currentPhotoIndex = input;
        } else if (typeof input === 'string') {
            const found = galleryPhotos.findIndex(p => p.src === input);
            if (found !== -1) {
                currentPhotoIndex = found;
            } else {
                displaySinglePhoto(input, caption || '');
                showLightboxModal();
                return;
            }
        }

        updateLightboxUI();
        showLightboxModal();
    }

    function updateLightboxUI() {
        if (!galleryPhotos.length) return;
        if (currentPhotoIndex < 0) currentPhotoIndex = 0;
        if (currentPhotoIndex >= galleryPhotos.length) currentPhotoIndex = galleryPhotos.length - 1;

        const photo = galleryPhotos[currentPhotoIndex];
        displaySinglePhoto(photo.src, photo.caption);

        // Update counter
        const counterEl = document.getElementById('lightbox-counter');
        const counterText = document.getElementById('lightbox-counter-text');
        if (counterEl && counterText) {
            if (galleryPhotos.length > 1) {
                counterEl.classList.remove('hidden');
                counterText.textContent = `${currentPhotoIndex + 1} / ${galleryPhotos.length}`;
            } else {
                counterEl.classList.add('hidden');
            }
        }

        // Toggle prev & next buttons
        const prevBtn = document.getElementById('lightbox-prev-btn');
        const nextBtn = document.getElementById('lightbox-next-btn');
        if (prevBtn && nextBtn) {
            if (galleryPhotos.length > 1) {
                prevBtn.classList.remove('hidden');
                nextBtn.classList.remove('hidden');
            } else {
                prevBtn.classList.add('hidden');
                nextBtn.classList.add('hidden');
            }
        }
    }

    function displaySinglePhoto(src, caption) {
        const img = document.getElementById('lightbox-img');
        const capWrapper = document.getElementById('lightbox-caption-wrapper');
        const capText = document.getElementById('lightbox-caption');

        img.src = src;
        if (caption && caption.trim()) {
            capText.textContent = caption;
            capWrapper.classList.remove('hidden');
        } else {
            capWrapper.classList.add('hidden');
        }
    }

    function showLightboxModal() {
        const lb = document.getElementById('lightbox');
        lb.classList.remove('hidden');
        lb.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox(event) {
        if (event) {
            event.stopPropagation();
        }
        const lb = document.getElementById('lightbox');
        lb.classList.add('hidden');
        lb.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function prevPhoto(event) {
        if (event) event.stopPropagation();
        if (!galleryPhotos.length) return;
        currentPhotoIndex = (currentPhotoIndex - 1 + galleryPhotos.length) % galleryPhotos.length;
        updateLightboxUI();
    }

    function nextPhoto(event) {
        if (event) event.stopPropagation();
        if (!galleryPhotos.length) return;
        currentPhotoIndex = (currentPhotoIndex + 1) % galleryPhotos.length;
        updateLightboxUI();
    }

    // Keyboard support: Escape (tutup), Panah Kiri (sebelumnya), Panah Kanan (selanjutnya)
    document.addEventListener('keydown', function(e) {
        const lb = document.getElementById('lightbox');
        if (!lb || lb.classList.contains('hidden')) return;

        if (e.key === 'Escape' || e.keyCode === 27) {
            closeLightbox(e);
        } else if (e.key === 'ArrowLeft' || e.keyCode === 37) {
            prevPhoto(e);
        } else if (e.key === 'ArrowRight' || e.keyCode === 39) {
            nextPhoto(e);
        }
    });
</script>
@endpush
@endsection
