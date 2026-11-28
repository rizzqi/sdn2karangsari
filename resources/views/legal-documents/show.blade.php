@extends('layouts.app')

@php
    $school = \App\Models\SchoolProfile::instance();
    $settings = \App\Models\Setting::getMany(['site_phone', 'site_email', 'site_address', 'whatsapp_number']);
    $typeLower = strtolower($document->type ?? '');

    if (str_contains($typeLower, 'sk')) {
        $typeLabel = 'Surat Keputusan (SK)';
    } elseif (str_contains($typeLower, 'izin')) {
        $typeLabel = 'Izin Operasional';
    } elseif (str_contains($typeLower, 'peraturan') || str_contains($typeLower, 'tertib')) {
        $typeLabel = 'Tata Tertib & Peraturan';
    } elseif (str_contains($typeLower, 'akta')) {
        $typeLabel = 'Akta Pendirian';
    } else {
        $typeLabel = ucfirst($document->type ?: 'Dokumen Resmi');
    }

    $hasPdf = !empty($document->file_url);
    $hasContent = !empty(trim($document->content ?? ''));
@endphp

@section('title', $document->title . ' - Hukum & Legalitas - SDN 2 Karangsari')

@push('styles')
<style>
    @media print {
        html, body {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<x-page-header
    :title="$document->title"
    :eyebrow="$typeLabel"
    :subtitle="$document->issued_by ? 'Diterbitkan oleh: ' . $document->issued_by : null"
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Hukum & Legal', 'url' => route('public.legal.index')],
        ['label' => $document->title],
    ]"
/>

<!-- Quick Action Toolbar -->
<div id="action-toolbar" class="bg-white border-b border-blue-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('public.legal.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] px-2.5 py-1.5 rounded-lg hover:bg-[#EEF4FF] transition-colors">
            <i class="fas fa-arrow-left text-[11px]"></i> Kembali ke Daftar Dokumen
        </a>

        <div class="flex items-center gap-2.5 flex-wrap">
            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#EEF4FF] text-[#0B2A5B] text-xs font-medium border border-blue-100">
                <i class="fas fa-eye text-[#1E56B8] text-[11px]"></i>
                <span>Hanya Dapat Dibaca Online</span>
            </div>

            <div x-data="{ copied: false }" class="relative">
                <button type="button"
                        @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2500)"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] bg-white hover:bg-[#EEF4FF] border border-[#1E56B8] px-3 py-1.5 rounded-lg transition-colors">
                    <i class="fas fa-share-nodes text-[11px]"></i>
                    <span x-text="copied ? 'Tersalin!' : 'Bagikan'"></span>
                </button>
                <div x-show="copied" x-transition class="absolute right-0 -bottom-8 bg-[#0B2A5B] text-white text-[10px] font-semibold px-2.5 py-1 rounded whitespace-nowrap z-50">
                    Tautan berhasil disalin!
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Area -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <div class="lg:col-span-8 space-y-6">
            
            @if($document->description)
                <div class="bg-white rounded-xl border border-blue-100 p-5 sm:p-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] mb-1">Ringkasan Dokumen</p>
                    <p class="text-slate-700 leading-relaxed text-sm sm:text-base">
                        {{ $document->description }}
                    </p>
                </div>
            @endif

            @if($hasPdf)
                <div id="pdf-viewer-card" class="bg-slate-900 rounded-xl overflow-hidden border border-[#0B2A5B] select-none" oncontextmenu="return false;">
                    <div class="bg-[#0B2A5B] px-4 sm:px-6 py-3 border-b border-white/10 flex flex-wrap items-center justify-between gap-3 text-blue-100 select-none">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-[#FFC21A] text-lg"></i>
                            <div>
                                <div class="text-xs sm:text-sm font-bold text-white">Pratinjau Dokumen Online</div>
                                <div class="text-[11px] text-blue-200">
                                    Total: <strong id="pdf-total-pages" class="text-white">-</strong> Halaman
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                            <span class="hidden md:inline-flex items-center gap-1 text-[10px] text-[#FFC21A] font-semibold px-2.5 py-1 rounded bg-white/10 border border-white/15 mr-1">
                                <i class="fas fa-lock text-[9px]"></i> Mode Baca Saja
                            </span>
                            <button id="btn-zoom-out" type="button" class="h-8 w-8 rounded bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs transition" title="Perkecil (-)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span id="pdf-zoom-level" class="text-[11px] font-bold text-white px-2 min-w-[48px] text-center">100%</span>
                            <button id="btn-zoom-in" type="button" class="h-8 w-8 rounded bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs transition" title="Perbesar (+)">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button id="btn-zoom-reset" type="button" class="px-2.5 h-8 rounded bg-white/10 hover:bg-white/20 text-white text-[11px] font-semibold transition hidden sm:inline-flex items-center gap-1" title="Sesuaikan Lebar">
                                <i class="fas fa-expand text-[10px]"></i>
                                <span>Fit</span>
                            </button>
                            <button id="btn-fullscreen" type="button" class="h-8 w-8 rounded bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs transition" title="Layar Penuh">
                                <i class="fas fa-maximize"></i>
                            </button>
                        </div>
                    </div>

                    <div id="pdf-scroll-viewport" class="relative bg-slate-900 overflow-y-auto max-h-[78vh] min-h-[520px] p-4 sm:p-8 flex flex-col items-center select-none" oncontextmenu="return false;">
                        <div id="pdf-loading" class="py-24 text-center space-y-3">
                            <i class="fas fa-circle-notch fa-spin text-[#FFC21A] text-2xl"></i>
                            <div>
                                <p class="text-sm font-semibold text-white">Memuat Dokumen Resmi...</p>
                                <p class="text-xs text-blue-200 mt-1">Menyiapkan halaman dokumen untuk dibaca secara online</p>
                            </div>
                        </div>

                        <div id="pdf-render-container" class="w-full flex flex-col items-center space-y-6"></div>

                        <iframe id="pdf-fallback-iframe"
                                src="{{ asset('storage/' . $document->file_url) }}#toolbar=0&navpanes=0&scrollbar=1"
                                class="hidden w-full h-[75vh] min-h-[550px] rounded border-0 bg-white"
                                title="{{ $document->title }}"
                                oncontextmenu="return false;">
                        </iframe>
                    </div>

                    <div class="bg-[#0B2A5B] px-4 sm:px-6 py-2.5 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-[11px] text-blue-200">
                        <span>Arsip Dokumen Legal SDN 2 Karangsari &bull; Dilihat dalam mode aman</span>
                        <span class="text-[10px] text-blue-200/80">Scroll untuk membaca halaman berikutnya</span>
                    </div>
                </div>
            @endif

            @if($hasContent)
                <div class="official-document-sheet bg-white rounded-xl border border-blue-200 p-6 sm:p-10 md:p-12 select-none" oncontextmenu="return false;">
                    
                    <div class="pb-5 mb-7 border-b-4 border-[#0B2A5B]">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                            <div class="flex items-center gap-4">
                                @if($school->logo)
                                    <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo {{ $school->name }}" class="h-16 w-16 sm:h-20 sm:w-20 object-contain flex-shrink-0 pointer-events-none">
                                @else
                                    <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-lg bg-[#0B2A5B] text-[#FFC21A] flex items-center justify-center text-2xl flex-shrink-0">
                                        <i class="fas fa-school"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600 leading-tight">Pemerintah Kabupaten • Dinas Pendidikan</p>
                                    <h2 class="font-serif text-lg sm:text-2xl font-bold uppercase text-[#0B2A5B] leading-tight mt-0.5">
                                        {{ $school->name }}
                                    </h2>
                                    <p class="text-xs text-slate-600 mt-1 leading-snug">
                                        {{ $settings['site_address'] ?? $school->address }}
                                        @if($school->npsn) &bull; NPSN: {{ $school->npsn }} @endif
                                    </p>
                                    <p class="text-[11px] text-slate-500">
                                        @if($settings['site_phone'] ?? $school->phone) Telp: {{ $settings['site_phone'] ?? $school->phone }} @endif
                                        @if($settings['site_email'] ?? $school->email) &bull; Email: {{ $settings['site_email'] ?? $school->email }} @endif
                                    </p>
                                </div>
                            </div>
                            
                            <div class="hidden md:flex flex-col items-end text-right">
                                <div class="px-3 py-1 bg-[#EEF4FF] rounded text-[11px] font-bold text-[#0B2A5B] border border-blue-100">
                                    Naskah Resmi
                                </div>
                                <span class="text-[10px] text-slate-500 mt-1">Dokumen No. #{{ $document->id }}</span>
                            </div>
                        </div>
                        <div class="h-0.5 bg-[#FFC21A] mt-2"></div>
                    </div>

                    <div class="text-center mb-7">
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#1E56B8] mb-1">
                            {{ $typeLabel }}
                        </span>
                        <h3 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] uppercase max-w-2xl mx-auto leading-snug">
                            {{ $document->title }}
                        </h3>
                        @if($document->issued_by)
                            <p class="text-xs text-slate-600 mt-2">
                                Ditetapkan oleh: <span class="font-semibold text-[#0B2A5B]">{{ $document->issued_by }}</span>
                            </p>
                        @endif
                    </div>

                    <div class="bg-[#EEF4FF]/60 p-6 sm:p-8 rounded-xl border border-blue-100 font-sans whitespace-pre-line leading-relaxed text-slate-800 text-sm sm:text-base">
                        {{ $document->content }}
                    </div>

                    <div class="mt-8 pt-6 border-t border-blue-100 grid grid-cols-1 sm:grid-cols-2 gap-6 items-end">
                        <div class="text-xs text-slate-600 space-y-1">
                            <p class="font-bold text-[#0B2A5B]">Terdaftar dalam Registrasi Arsip</p>
                            <p>Status: <span class="text-[#1E56B8] font-bold">Sah &amp; Berlaku</span></p>
                            <p class="text-[11px] text-slate-500">Dipublikasikan pada portal resmi SDN 2 Karangsari untuk keterbukaan informasi.</p>
                        </div>

                        <div class="text-left sm:text-right text-xs text-slate-700 space-y-1">
                            <p>Ditetapkan di: <strong>Karangsari</strong></p>
                            <p>Pada tanggal: <strong>{{ $document->issued_date ? $document->issued_date->format('d F Y') : '-' }}</strong></p>
                            <div class="pt-2 pb-1">
                                <span class="inline-block px-3 py-1 rounded bg-[#FFF9E6] border border-[#F3DF99] text-[#0B2A5B] font-bold text-xs">
                                    TERVERIFIKASI RESMI
                                </span>
                            </div>
                            <p class="font-bold text-[#0B2A5B] mt-1">{{ $document->issued_by ?? 'Kepala SDN 2 Karangsari' }}</p>
                        </div>
                    </div>

                </div>
            @elseif(!$hasPdf)
                <div class="bg-white rounded-xl border border-blue-100 p-12 text-center space-y-4">
                    <i class="fas fa-file-circle-question text-slate-300 text-3xl"></i>
                    <div>
                        <h3 class="font-serif text-base font-bold text-[#0B2A5B]">Naskah Digital Dalam Proses Pengarsipan</h3>
                        <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto mt-1.5 leading-relaxed">
                            Dokumen ini telah tercatat secara resmi dalam sistem administrasi sekolah. Untuk informasi lebih lanjut, silakan menghubungi Tata Usaha sekolah.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('public.contact.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#0B2A5B] text-white text-xs font-semibold hover:bg-[#082047] transition-colors">
                            <i class="fas fa-envelope text-[#FFC21A]"></i> Hubungi Tata Usaha
                        </a>
                    </div>
                </div>
            @endif

        </div>

        <div id="sidebar-col" class="lg:col-span-4 space-y-6">
            
            <div class="bg-white rounded-xl border border-blue-100 p-6">
                <div class="pb-3 mb-4 border-b border-blue-100">
                    <h3 class="font-serif font-bold text-[#0B2A5B] text-base">Spesifikasi Dokumen</h3>
                    <p class="text-[11px] text-slate-500">Data legalitas terverifikasi</p>
                </div>

                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="text-slate-500 font-semibold mb-0.5">Judul Resmi</dt>
                        <dd class="font-bold text-[#0B2A5B] leading-snug">{{ $document->title }}</dd>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-slate-500 font-semibold mb-1">Klasifikasi / Jenis</dt>
                        <dd>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#EEF4FF] text-[#1E56B8] border border-blue-100">
                                {{ $typeLabel }}
                            </span>
                        </dd>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-slate-500 font-semibold mb-0.5">Tanggal Penetapan</dt>
                        <dd class="font-semibold text-[#0B2A5B]">
                            {{ $document->issued_date ? $document->issued_date->format('d F Y') : 'Tidak tercatat' }}
                        </dd>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-slate-500 font-semibold mb-0.5">Instansi / Pejabat Pengesah</dt>
                        <dd class="font-semibold text-[#0B2A5B]">
                            {{ $document->issued_by ?? $school->name }}
                        </dd>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <dt class="text-slate-500 font-semibold mb-0.5">Status Keabsahan</dt>
                        <dd class="font-bold text-[#1E56B8]">Sah &amp; Berlaku</dd>
                    </div>
                </dl>
            </div>

            @if(isset($otherDocuments) && $otherDocuments->count())
                <div class="bg-white rounded-xl border border-blue-100 p-6">
                    <div class="pb-3 mb-4 border-b border-blue-100">
                        <h3 class="font-serif font-bold text-[#0B2A5B] text-base">Dokumen Lainnya</h3>
                    </div>

                    <div class="space-y-2.5">
                        @foreach($otherDocuments as $other)
                            <a href="{{ route('public.legal.show', $other->slug) }}" class="block p-3 rounded-lg hover:bg-[#EEF4FF] border border-blue-100/70 transition-colors group">
                                <p class="text-xs font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors line-clamp-2 leading-snug">
                                    {{ $other->title }}
                                </p>
                                <span class="text-[11px] text-slate-500 block mt-0.5">
                                    {{ $other->issued_date ? $other->issued_date->format('d M Y') : ucfirst($other->type ?? 'Dokumen') }}
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('public.legal.index') }}" class="w-full py-2 px-3 rounded-lg bg-[#EEF4FF] hover:bg-blue-100 text-[#0B2A5B] text-xs font-semibold transition-colors flex items-center justify-center gap-2">
                            <span>Lihat Semua Dokumen</span>
                            <i class="fas fa-arrow-right text-[10px] text-[#1E56B8]"></i>
                        </a>
                    </div>
                </div>
            @endif

            <div class="bg-[#0B2A5B] text-white rounded-xl p-6 border border-[#0B2A5B]">
                <h4 class="font-serif font-bold text-base text-white mb-1.5">Butuh Legalisir Fisik?</h4>
                <p class="text-xs text-blue-100 leading-relaxed mb-4">
                    Layanan tata usaha SDN 2 Karangsari siap melayani verifikasi keaslian dan legalisir dokumen resmi untuk keperluan kedinasan atau pendaftaran.
                </p>

                <div class="space-y-1.5 text-xs text-blue-100 pt-3 border-t border-white/15 mb-4">
                    <div>Senin – Jumat: 07.30 – 14.00 WIB</div>
                    @if($settings['site_phone'] ?? $school->phone)
                        <div>Telp: {{ $settings['site_phone'] ?? $school->phone }}</div>
                    @endif
                </div>

                <a href="{{ route('public.contact.index') }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#FFC21A] hover:bg-[#f0b40e] text-[#0B2A5B] font-bold text-xs py-2.5 px-4 rounded-lg transition-colors">
                    <i class="fas fa-paper-plane text-[11px]"></i> Hubungi Tata Usaha
                </a>
            </div>

        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
window.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 's' || e.key === 'P' || e.key === 'S')) {
        e.preventDefault();
        return false;
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const protectCards = document.querySelectorAll('#pdf-viewer-card, .official-document-sheet');
    protectCards.forEach(function (card) {
        card.addEventListener('contextmenu', function (e) {
            e.preventDefault();
            return false;
        });
    });
});
</script>

@if($hasPdf)
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pdfUrl = "{{ asset('storage/' . $document->file_url) }}";
    let pdfDoc = null;
    let currentScale = 1.25;
    const minScale = 0.6;
    const maxScale = 2.4;

    const container = document.getElementById('pdf-render-container');
    const loadingEl = document.getElementById('pdf-loading');
    const totalPagesEl = document.getElementById('pdf-total-pages');
    const zoomLevelEl = document.getElementById('pdf-zoom-level');
    const fallbackIframe = document.getElementById('pdf-fallback-iframe');
    const viewerCard = document.getElementById('pdf-viewer-card');
    const scrollViewport = document.getElementById('pdf-scroll-viewport');

    function showFallback() {
        if (loadingEl) loadingEl.classList.add('hidden');
        if (container) container.classList.add('hidden');
        if (fallbackIframe) fallbackIframe.classList.remove('hidden');
    }

    if (typeof pdfjsLib === 'undefined') {
        showFallback();
        return;
    }

    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    pdfjsLib.getDocument({
        url: pdfUrl,
        cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/cmaps/',
        cMapPacked: true
    }).promise.then(function (doc) {
        pdfDoc = doc;
        if (totalPagesEl) totalPagesEl.textContent = doc.numPages;
        if (loadingEl) loadingEl.classList.add('hidden');

        const availableWidth = scrollViewport ? scrollViewport.clientWidth - 48 : 750;
        doc.getPage(1).then(function(firstPage) {
            const unscaledViewport = firstPage.getViewport({ scale: 1.0 });
            if (availableWidth > 0 && unscaledViewport.width > 0) {
                const fitScale = Math.min(1.4, Math.max(0.65, availableWidth / unscaledViewport.width));
                currentScale = Math.round(fitScale * 10) / 10;
            }
            updateZoomDisplay();
            renderAllPages();
        });
    }).catch(function (err) {
        console.warn('PDF.js render fallback triggered:', err);
        showFallback();
    });

    function updateZoomDisplay() {
        if (zoomLevelEl) {
            zoomLevelEl.textContent = Math.round((currentScale / 1.25) * 100) + '%';
        }
    }

    function renderAllPages() {
        if (!pdfDoc || !container) return;
        container.innerHTML = '';

        for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
            const pageCard = document.createElement('div');
            pageCard.className = 'relative shadow-lg rounded overflow-hidden bg-white max-w-full flex justify-center border border-slate-700';
            pageCard.dataset.page = pageNum;

            const canvas = document.createElement('canvas');
            canvas.className = 'block max-w-full h-auto select-none';
            pageCard.appendChild(canvas);
            container.appendChild(pageCard);

            renderPage(pageNum, canvas);
        }
    }

    function renderPage(pageNum, canvas) {
        pdfDoc.getPage(pageNum).then(function (page) {
            const viewport = page.getViewport({ scale: currentScale });
            const outputScale = window.devicePixelRatio || 1;
            const context = canvas.getContext('2d');

            canvas.width = Math.floor(viewport.width * outputScale);
            canvas.height = Math.floor(viewport.height * outputScale);
            canvas.style.width = Math.floor(viewport.width) + 'px';
            canvas.style.height = Math.floor(viewport.height) + 'px';

            const transform = outputScale !== 1
                ? [outputScale, 0, 0, outputScale, 0, 0]
                : null;

            page.render({
                canvasContext: context,
                transform: transform,
                viewport: viewport
            });
        });
    }

    document.getElementById('btn-zoom-in')?.addEventListener('click', function () {
        if (currentScale < maxScale) {
            currentScale = Math.min(maxScale, currentScale + 0.2);
            updateZoomDisplay();
            renderAllPages();
        }
    });

    document.getElementById('btn-zoom-out')?.addEventListener('click', function () {
        if (currentScale > minScale) {
            currentScale = Math.max(minScale, currentScale - 0.2);
            updateZoomDisplay();
            renderAllPages();
        }
    });

    document.getElementById('btn-zoom-reset')?.addEventListener('click', function () {
        currentScale = 1.25;
        updateZoomDisplay();
        renderAllPages();
    });

    document.getElementById('btn-fullscreen')?.addEventListener('click', function () {
        if (!document.fullscreenElement) {
            if (viewerCard.requestFullscreen) {
                viewerCard.requestFullscreen();
            } else if (viewerCard.webkitRequestFullscreen) {
                viewerCard.webkitRequestFullscreen();
            }
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    });
});
</script>
@endif
@endpush
