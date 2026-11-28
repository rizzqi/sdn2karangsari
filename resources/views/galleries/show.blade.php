@extends('layouts.app')

@section('title', $gallery->title . ' - Galeri - SDN 2 Karangsari')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 sm:pt-24 pb-14">
    <a href="{{ route('public.galleries.index') }}" class="inline-flex items-center gap-2 text-[#1E56B8] hover:text-[#0B2A5B] mb-6 text-sm font-semibold transition-colors">
        <i class="fas fa-arrow-left text-xs"></i>
        <span>Kembali ke Galeri</span>
    </a>

    <div class="bg-[#EEF4FF] rounded-2xl border border-blue-100 p-6 sm:p-8 mb-8">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] mb-1">Galeri Kegiatan</p>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#0B2A5B]">{{ $gallery->title }}</h1>
                @if($gallery->description)
                    <p class="text-slate-600 mt-2 text-sm leading-relaxed max-w-2xl">{!! nl2br(e($gallery->description)) !!}</p>
                @endif
            </div>
            <div class="flex items-center gap-2">
                @if($gallery->photos->count())
                    <span class="inline-flex items-center gap-1.5 bg-white text-[#0B2A5B] border border-blue-100 px-3 py-1 rounded-full text-xs font-semibold">
                        <i class="fas fa-camera text-[#1E56B8]"></i> {{ $gallery->photos->count() }} Foto
                    </span>
                @endif
                @if($gallery->videos->count())
                    <span class="inline-flex items-center gap-1.5 bg-white text-[#0B2A5B] border border-blue-100 px-3 py-1 rounded-full text-xs font-semibold">
                        <i class="fas fa-video text-[#1E56B8]"></i> {{ $gallery->videos->count() }} Video
                    </span>
                @endif
            </div>
        </div>
    </div>

    @if($gallery->photos->count())
        <h2 class="text-xs font-bold uppercase tracking-wider text-[#1E56B8] mb-4">Foto ({{ $gallery->photos->count() }})</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($gallery->photos as $i => $photo)
                <div class="aspect-square bg-slate-100 rounded-xl overflow-hidden cursor-pointer border border-blue-100 group relative shadow-[0_10px_25px_-14px_rgba(11,42,91,0.14)]" onclick="openLightbox({{ $i }})">
                    <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->caption ?? $gallery->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @if($photo->caption)
                        <div class="absolute bottom-2.5 left-2.5 right-2.5">
                            <p class="text-[#0B2A5B] text-[11px] font-semibold truncate bg-white/85 backdrop-blur-md border border-white/80 rounded-full px-3 py-1">{{ $photo->caption }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($gallery->videos->count())
        <div class="{{ $gallery->photos->count() ? 'mt-12' : '' }}">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#1E56B8] mb-4">Video ({{ $gallery->videos->count() }})</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($gallery->videos as $video)
                <div class="rounded-xl overflow-hidden border border-blue-100 bg-white">
                    <div class="aspect-video bg-black">
                        <video controls playsinline preload="metadata" style="width:100%;height:100%;">
                            <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                            Browser Anda tidak mendukung pemutar video.
                        </video>
                    </div>
                    @if($video->caption)
                        <div class="px-4 py-3">
                            <p class="text-sm text-[#0B2A5B] font-medium">{{ $video->caption }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if(!$gallery->photos->count() && !$gallery->videos->count())
        <div class="bg-white rounded-xl border border-blue-100 p-12 text-center">
            <i class="fas fa-photo-video text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif font-bold text-[#0B2A5B] text-lg mb-1">Belum ada konten</h3>
            <p class="text-slate-500 text-sm">Foto dan video akan ditambahkan segera.</p>
        </div>
    @endif
</div>

<!-- Lightbox Modal -->
<div id="lightbox" 
     class="fixed inset-0 bg-[#0B2A5B]/90 z-[9999] hidden items-center justify-center p-3 sm:p-6 select-none" 
     onclick="closeLightbox(event)"
     role="dialog"
     aria-modal="true">
    
    <button type="button" 
            onclick="closeLightbox(event)" 
            class="fixed top-4 right-4 sm:top-6 sm:right-6 z-[10010] flex items-center gap-2 px-3.5 py-2 rounded-lg bg-[#0B2A5B] hover:bg-[#1E56B8] text-white text-xs sm:text-sm font-semibold border border-white/20 cursor-pointer"
            aria-label="Tutup Pratinjau Foto">
        <i class="fas fa-times"></i>
        <span>Tutup</span>
    </button>

    <button type="button"
            id="lightbox-prev-btn"
            onclick="prevPhoto(event)"
            class="fixed left-3 sm:left-6 top-1/2 -translate-y-1/2 z-[10010] h-11 w-11 rounded-lg bg-[#0B2A5B] hover:bg-[#1E56B8] text-white flex items-center justify-center border border-white/20 cursor-pointer"
            aria-label="Foto Sebelumnya">
        <i class="fas fa-chevron-left"></i>
    </button>

    <button type="button"
            id="lightbox-next-btn"
            onclick="nextPhoto(event)"
            class="fixed right-3 sm:right-6 top-1/2 -translate-y-1/2 z-[10010] h-11 w-11 rounded-lg bg-[#0B2A5B] hover:bg-[#1E56B8] text-white flex items-center justify-center border border-white/20 cursor-pointer"
            aria-label="Foto Selanjutnya">
        <i class="fas fa-chevron-right"></i>
    </button>

    <div id="lightbox-counter" class="fixed top-4 left-4 sm:top-6 sm:left-6 z-[10010] px-3 py-1.5 rounded-lg bg-[#0B2A5B] border border-white/20 text-white text-xs font-semibold">
        <span id="lightbox-counter-text">1 / 1</span>
    </div>

    <div class="relative max-w-5xl max-h-[90vh] w-full flex flex-col items-center justify-center z-[10005] mx-auto px-10 sm:px-14" onclick="event.stopPropagation()">
        <div class="relative flex items-center justify-center overflow-hidden rounded-xl bg-black/40 border border-white/15">
            <img id="lightbox-img" 
                 src="" 
                 alt="Pratinjau Foto" 
                 class="max-h-[75vh] max-w-full w-auto h-auto object-contain">
        </div>
        
        <div id="lightbox-caption-wrapper" class="mt-3 text-center max-w-2xl px-2 hidden">
            <p id="lightbox-caption" class="text-white text-xs sm:text-sm font-medium bg-[#0B2A5B] px-4 py-2 rounded-lg inline-block border border-white/15"></p>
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
        if (event) event.stopPropagation();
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
