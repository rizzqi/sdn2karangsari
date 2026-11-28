@extends('layouts.app')

@section('title', $schoolFinance->title . ' - Transparansi Keuangan - SDN 2 Karangsari')

@push('styles')
<style>
    @media print {
        html, body {
            display: none !important;
        }
    }
    #pdf-viewer, #pdf-scroll-viewport, #pdf-render-container canvas {
        user-select: none;
        -webkit-user-select: none;
        -webkit-touch-callout: none;
    }
</style>
@endpush

@section('content')
<x-page-header
    :title="$schoolFinance->title"
    :eyebrow="$schoolFinance->category . ' • TA ' . $schoolFinance->fiscal_year"
    :subtitle="$schoolFinance->description"
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Transparansi Keuangan', 'url' => route('public.finances.index')],
        ['label' => $schoolFinance->title],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-8 space-y-6">
            
            @if($schoolFinance->total_budget)
                <div class="bg-white rounded-xl border border-blue-100 p-6 sm:p-7">
                    <div class="flex items-center justify-between gap-3 mb-5 pb-4 border-b border-blue-100">
                        <div>
                            <h3 class="font-serif font-bold text-[#0B2A5B] text-base">Rekapitulasi Anggaran &amp; Serapan</h3>
                            <p class="text-xs text-slate-500">Ikhtisar realisasi belanja operasional</p>
                        </div>

                        <span class="px-3 py-1 rounded-full text-xs font-mono font-bold {{ $schoolFinance->percentage_spent >= 90 ? 'bg-[#0B2A5B] text-white' : 'bg-[#FFC21A] text-[#0B2A5B]' }}">
                            {{ $schoolFinance->percentage_spent }}% Terealisasi
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                        <div class="p-4 rounded-xl bg-[#EEF4FF] border border-blue-100">
                            <span class="block w-6 h-1 bg-[#FFC21A] rounded-full mb-2"></span>
                            <span class="text-[11px] text-[#1E56B8] font-semibold uppercase tracking-wider block">Pagu Anggaran</span>
                            <span class="font-serif text-lg font-bold text-[#0B2A5B] block mt-1">
                                Rp {{ number_format($schoolFinance->total_budget, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="p-4 rounded-xl bg-[#EEF4FF] border border-blue-100">
                            <span class="block w-6 h-1 bg-[#FFC21A] rounded-full mb-2"></span>
                            <span class="text-[11px] text-[#1E56B8] font-semibold uppercase tracking-wider block">Realisasi Belanja</span>
                            <span class="font-serif text-lg font-bold text-[#0B2A5B] block mt-1">
                                Rp {{ number_format($schoolFinance->total_spent, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="p-4 rounded-xl bg-[#EEF4FF] border border-blue-100">
                            <span class="block w-6 h-1 bg-[#FFC21A] rounded-full mb-2"></span>
                            <span class="text-[11px] text-[#1E56B8] font-semibold uppercase tracking-wider block">Sisa Saldo Kas</span>
                            <span class="font-serif text-lg font-bold text-[#0B2A5B] block mt-1">
                                Rp {{ number_format($schoolFinance->remaining_budget, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2 pt-1">
                        <div class="flex justify-between items-center text-xs font-semibold text-slate-600">
                            <span>Tingkat Penyerapan Dana</span>
                            <span class="text-[#0B2A5B] font-bold">{{ $schoolFinance->percentage_spent }}%</span>
                        </div>
                        <div class="w-full bg-blue-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-[#0B2A5B] h-2 rounded-full" style="width: {{ $schoolFinance->percentage_spent }}%"></div>
                        </div>
                    </div>
                </div>
            @endif

            @if($schoolFinance->file_url)
                <div id="pdf-viewer" class="bg-slate-900 rounded-xl overflow-hidden border border-[#0B2A5B] select-none" oncontextmenu="return false;">
                    <div class="bg-[#0B2A5B] px-4 sm:px-6 py-3 border-b border-white/10 flex flex-wrap items-center justify-between gap-3 text-blue-100 select-none">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-[#FFC21A] text-lg"></i>
                            <div>
                                <div class="text-xs sm:text-sm font-bold text-white">Pratinjau Berkas Resmi Laporan</div>
                                <div class="text-[11px] text-blue-200">
                                    Total: <strong id="pdf-total-pages" class="text-white">-</strong> Halaman
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1 text-[10px] text-[#FFC21A] font-semibold px-2.5 py-1 rounded bg-white/10 border border-white/15 mr-1">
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
                                <p class="text-sm font-semibold text-white">Memuat Dokumen Laporan Keuangan...</p>
                                <p class="text-xs text-blue-200 mt-1">Menyiapkan halaman berkas untuk dibaca secara online</p>
                            </div>
                        </div>

                        <div id="pdf-render-container" class="w-full flex flex-col items-center space-y-6"></div>

                        <iframe id="pdf-fallback-iframe"
                                src="{{ asset('storage/' . $schoolFinance->file_url) }}#toolbar=0&navpanes=0&scrollbar=1"
                                class="hidden w-full h-[75vh] min-h-[550px] rounded border-0 bg-white"
                                title="{{ $schoolFinance->title }}"
                                oncontextmenu="return false;">
                        </iframe>
                    </div>

                    <div class="bg-[#0B2A5B] px-4 sm:px-6 py-2.5 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-[11px] text-blue-200">
                        <span>Arsip Keuangan SDN 2 Karangsari &bull; Mode aman (Hanya Lihat)</span>
                        <span class="text-[10px] text-blue-200/80">Scroll untuk membaca halaman berikutnya</span>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-xl border border-blue-100 p-6 sm:p-8">
                <div class="mb-6 pb-4 border-b border-blue-100">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8]">Rincian Pertanggungjawaban</p>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mt-1">Uraian Realisasi &amp; Komponen</h2>
                </div>

                @if($schoolFinance->content)
                    <div class="prose prose-slate max-w-none prose-headings:font-serif prose-headings:font-bold prose-headings:text-[#0B2A5B] prose-p:text-slate-700 prose-p:leading-relaxed prose-table:border-collapse prose-table:w-full prose-table:my-4 prose-th:bg-[#EEF4FF] prose-th:p-3 prose-th:text-xs prose-th:font-bold prose-th:text-[#0B2A5B] prose-th:border prose-th:border-blue-100 prose-td:p-3 prose-td:text-xs prose-td:text-slate-600 prose-td:border prose-td:border-blue-100">
                        {!! $schoolFinance->content !!}
                    </div>
                @else
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        {{ $schoolFinance->description }}
                    </p>
                @endif
            </div>

        </div>

        <div class="lg:col-span-4 space-y-6">

            @if($schoolFinance->file_url)
                <div class="bg-[#FFF9E6] rounded-xl border border-[#F3DF99] p-6">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FFC21A] text-[#0B2A5B] inline-block mb-2.5">Arsip Terverifikasi</span>
                    <h3 class="font-serif font-bold text-base text-[#0B2A5B] mb-2">Berkas Resmi Laporan</h3>
                    <p class="text-xs text-slate-700 leading-relaxed mb-4">
                        Dokumen rekapitulasi pertanggungjawaban resmi yang telah disahkan Kepala Sekolah dan Komite Sekolah.
                    </p>

                    <div class="space-y-2 mb-5 text-xs">
                        <div class="flex items-center justify-between py-2 border-t border-[#F3DF99] text-slate-700">
                            <span>Akses Dokumen:</span>
                            <span class="font-semibold text-[#0B2A5B]">Hanya Dilihat Online</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-t border-[#F3DF99] text-slate-700">
                            <span>Proteksi Berkas:</span>
                            <span class="font-semibold text-[#1E56B8]">Unduhan Dinonaktifkan</span>
                        </div>
                    </div>

                    <a href="#pdf-viewer" class="w-full inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white py-2.5 rounded-lg font-semibold text-xs transition-colors">
                        <i class="fas fa-eye text-[#FFC21A]"></i>
                        <span>Buka &amp; Baca Dokumen</span>
                    </a>
                </div>
            @endif

            @if($otherFinances->count())
                <div class="bg-white rounded-xl border border-blue-100 p-6">
                    <div class="mb-4 pb-3 border-b border-blue-100">
                        <h3 class="font-serif font-bold text-[#0B2A5B] text-base">Laporan Lainnya</h3>
                        <p class="text-xs text-slate-500">Dokumen transparansi terbit</p>
                    </div>

                    <div class="space-y-2.5">
                        @foreach($otherFinances as $other)
                            <a href="{{ route('public.finances.show', $other->slug) }}" class="block p-3 rounded-lg hover:bg-[#EEF4FF] border border-blue-100/70 transition-colors group">
                                <h4 class="text-xs font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors line-clamp-2 leading-snug">
                                    {{ $other->title }}
                                </h4>
                                <span class="text-[11px] text-slate-500 block mt-0.5">TA {{ $other->fiscal_year }} • {{ $other->category }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-[#EEF4FF] rounded-xl border border-blue-100 p-6">
                <h4 class="font-serif font-bold text-[#0B2A5B] text-base mb-2">Pengaduan &amp; Aspirasi</h4>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Wali murid dan masyarakat dapat menyampaikan tanggapan, pertanyaan, atau masukan mengenai pengelolaan dana sekolah.
                </p>
                <a href="{{ route('public.contact.index') }}" class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-blue-50 border border-[#1E56B8] text-[#1E56B8] py-2.5 rounded-lg font-semibold text-xs transition-colors">
                    <span>Layanan Kontak Sekolah</span>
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
    const protectCards = document.querySelectorAll('#pdf-viewer, #pdf-scroll-viewport');
    protectCards.forEach(function (card) {
        card.addEventListener('contextmenu', function (e) {
            e.preventDefault();
            return false;
        });
    });
});
</script>

@if($schoolFinance->file_url)
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pdfUrl = "{{ asset('storage/' . $schoolFinance->file_url) }}";
    let pdfDoc = null;
    let currentScale = 1.25;
    const minScale = 0.6;
    const maxScale = 2.4;

    const container = document.getElementById('pdf-render-container');
    const loadingEl = document.getElementById('pdf-loading');
    const totalPagesEl = document.getElementById('pdf-total-pages');
    const zoomLevelEl = document.getElementById('pdf-zoom-level');
    const fallbackIframe = document.getElementById('pdf-fallback-iframe');
    const viewerCard = document.getElementById('pdf-viewer');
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
            canvas.oncontextmenu = function(e) { e.preventDefault(); return false; };
            pageCard.appendChild(canvas);

            const pageLabel = document.createElement('div');
            pageLabel.className = 'absolute bottom-2.5 right-3 px-2 py-0.5 rounded bg-[#0B2A5B]/85 text-white text-[10px] font-mono select-none pointer-events-none';
            pageLabel.textContent = 'Hal ' + pageNum + ' / ' + pdfDoc.numPages;
            pageCard.appendChild(pageLabel);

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
