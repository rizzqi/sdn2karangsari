@extends('layouts.app')

@section('title', $schoolFinance->title . ' - Transparansi Keuangan - SDN 2 Karangsari')

@push('styles')
<style>
    /* Proteksi cetak: dokumen keuangan resmi hanya untuk dilihat online */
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
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Profil', 'url' => route('public.profile')],
            ['label' => 'Transparansi Keuangan', 'url' => route('public.finances.index')],
            ['label' => $schoolFinance->title],
        ]])
        <div data-aos="fade-up">
            <a href="{{ route('public.finances.index') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white text-xs font-bold uppercase tracking-wider mb-6 transition">
                <i class="fas fa-arrow-left text-xs"></i> Kembali ke Transparansi Keuangan
            </a>
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-white/10 backdrop-blur-md border border-white/20 text-emerald-300">
                    <i class="fas fa-receipt mr-1.5 text-xs"></i> {{ $schoolFinance->category }}
                </span>
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/10 backdrop-blur-md text-slate-200">
                    Tahun Anggaran {{ $schoolFinance->fiscal_year }}
                </span>
                @if($schoolFinance->period)
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-medium bg-emerald-500/20 text-emerald-200 border border-emerald-400/30">
                        <i class="far fa-calendar-alt text-[10px]"></i> {{ $schoolFinance->period }}
                    </span>
                @endif
                @if($schoolFinance->file_url)
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-200 border border-emerald-400/30">
                        <i class="fas fa-file-shield text-[11px]"></i> Berkas PDF Terverifikasi
                    </span>
                @endif
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white max-w-4xl leading-tight">
                {{ $schoolFinance->title }}
            </h1>
            @if($schoolFinance->description)
                <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-3xl leading-relaxed">
                    {{ $schoolFinance->description }}
                </p>
            @endif
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Main Content (8 cols) -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Budget & Absorption Summary Card -->
            @if($schoolFinance->total_budget)
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs" data-aos="fade-up">
                    <div class="flex items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg shadow-2xs">
                                <i class="fas fa-chart-column"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-slate-900 text-base">Rekapitulasi Anggaran & Serapan</h3>
                                <p class="text-xs text-slate-400">Ikhtisar realisasi belanja operasional</p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-mono font-black {{ $schoolFinance->percentage_spent >= 90 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                            {{ $schoolFinance->percentage_spent }}% Terealisasi
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/80 border border-slate-100">
                            <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider block">Pagu Anggaran</span>
                            <span class="text-lg sm:text-xl font-mono font-black text-slate-900 block mt-1">
                                Rp {{ number_format($schoolFinance->total_budget, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                            <span class="text-[11px] text-emerald-700 font-bold uppercase tracking-wider block">Realisasi Belanja</span>
                            <span class="text-lg sm:text-xl font-mono font-black text-emerald-700 block mt-1">
                                Rp {{ number_format($schoolFinance->total_spent, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="p-4 sm:p-5 rounded-2xl bg-sky-50/60 border border-sky-100">
                            <span class="text-[11px] text-sky-700 font-bold uppercase tracking-wider block">Sisa Saldo Kas</span>
                            <span class="text-lg sm:text-xl font-mono font-black text-sky-800 block mt-1">
                                Rp {{ number_format($schoolFinance->remaining_budget, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="space-y-2 pt-1">
                        <div class="flex justify-between items-center text-xs font-bold text-slate-600">
                            <span>Tingkat Penyerapan Dana</span>
                            <span class="text-emerald-700 font-black text-sm">{{ $schoolFinance->percentage_spent }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-gradient-to-r from-sky-500 via-emerald-500 to-teal-500 h-2.5 rounded-full transition-all duration-700" style="width: {{ $schoolFinance->percentage_spent }}%"></div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- PDF Viewer Card (Read-Only Online Viewer) -->
            @if($schoolFinance->file_url)
                <div id="pdf-viewer" class="bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-800 transition-all select-none" data-aos="fade-up" oncontextmenu="return false;">
                    <!-- PDF Toolbar -->
                    <div class="bg-slate-950/95 px-4 sm:px-6 py-3.5 border-b border-slate-800 flex flex-wrap items-center justify-between gap-3 text-slate-300 select-none">
                        <!-- Left: Status & Total Pages -->
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm shadow-md shadow-emerald-600/30 flex-shrink-0">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div>
                                <div class="text-xs sm:text-sm font-bold text-white flex items-center gap-2">
                                    <span>Pratinjau Berkas Resmi Laporan</span>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 hidden sm:inline-block">
                                        Dokumen Sah
                                    </span>
                                </div>
                                <div class="text-[11px] text-slate-400">
                                    Total: <strong id="pdf-total-pages" class="text-slate-200">-</strong> Halaman
                                </div>
                            </div>
                        </div>

                        <!-- Right: Controls -->
                        <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1 text-[10px] text-amber-300 font-semibold px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 mr-1">
                                <i class="fas fa-lock text-[9px]"></i> Mode Baca Saja (Hanya Lihat)
                            </span>
                            <button id="btn-zoom-out" type="button" class="h-8 w-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-xs transition" title="Perkecil (-)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span id="pdf-zoom-level" class="text-[11px] font-bold text-slate-300 px-2 min-w-[48px] text-center">100%</span>
                            <button id="btn-zoom-in" type="button" class="h-8 w-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-xs transition" title="Perbesar (+)">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button id="btn-zoom-reset" type="button" class="px-2.5 h-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-[11px] font-bold transition hidden sm:inline-flex items-center gap-1" title="Sesuaikan Lebar">
                                <i class="fas fa-expand text-[10px]"></i>
                                <span>Fit</span>
                            </button>
                            <button id="btn-fullscreen" type="button" class="h-8 w-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-xs transition" title="Layar Penuh">
                                <i class="fas fa-maximize"></i>
                            </button>
                        </div>
                    </div>

                    <!-- PDF Scroll Viewport -->
                    <div id="pdf-scroll-viewport" class="relative bg-slate-900/95 overflow-y-auto max-h-[78vh] min-h-[520px] p-4 sm:p-8 flex flex-col items-center select-none" oncontextmenu="return false;">
                        <!-- Loading State -->
                        <div id="pdf-loading" class="py-24 text-center space-y-4">
                            <div class="h-14 w-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 flex items-center justify-center mx-auto text-2xl animate-pulse">
                                <i class="fas fa-circle-notch fa-spin"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-200">Memuat Dokumen Laporan Keuangan...</p>
                                <p class="text-xs text-slate-400 mt-1">Menyiapkan halaman berkas untuk dibaca secara online</p>
                            </div>
                        </div>

                        <!-- Canvas Container -->
                        <div id="pdf-render-container" class="w-full flex flex-col items-center space-y-6"></div>

                        <!-- Fallback Iframe with toolbar disabled -->
                        <iframe id="pdf-fallback-iframe"
                                src="{{ asset('storage/' . $schoolFinance->file_url) }}#toolbar=0&navpanes=0&scrollbar=1"
                                class="hidden w-full h-[75vh] min-h-[550px] rounded-2xl border-0 bg-white"
                                title="{{ $schoolFinance->title }}"
                                oncontextmenu="return false;">
                        </iframe>
                    </div>

                    <!-- Viewer Footer -->
                    <div class="bg-slate-950 px-4 sm:px-6 py-2.5 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-shield-check text-emerald-400 text-xs"></i>
                            <span>Arsip Keuangan SDN 2 Karangsari &bull; Dilihat dalam mode aman (Hanya Lihat)</span>
                        </div>
                        <div class="text-[10px] text-slate-500">
                            Gunakan scroll mouse atau layar sentuh untuk membaca lembar berikutnya
                        </div>
                    </div>
                </div>
            @endif

            <!-- Body Content / Table -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-8 sm:p-10 shadow-xs" data-aos="fade-up">
                <div class="flex items-center gap-3.5 mb-8 pb-6 border-b border-slate-100">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0 shadow-2xs">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-600">Rincian Pertanggungjawaban</span>
                        <h2 class="text-2xl font-black text-slate-900">Uraian Realisasi & Komponen</h2>
                    </div>
                </div>

                @if($schoolFinance->content)
                    <div class="prose prose-slate max-w-none prose-headings:font-black prose-h3:text-lg prose-h3:text-slate-900 prose-p:text-slate-600 prose-p:leading-relaxed prose-li:text-slate-600 prose-table:border-collapse prose-table:w-full prose-table:my-4 prose-th:bg-slate-100 prose-th:p-3 prose-th:text-xs prose-th:font-extrabold prose-th:text-slate-700 prose-th:border prose-th:border-slate-200 prose-td:p-3 prose-td:text-xs prose-td:text-slate-600 prose-td:border prose-td:border-slate-200">
                        {!! $schoolFinance->content !!}
                    </div>
                @else
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        {{ $schoolFinance->description }}
                    </p>
                @endif
            </div>

        </div>

        <!-- Sidebar (4 cols) -->
        <div class="lg:col-span-4 space-y-6" data-aos="fade-left">

            <!-- Official PDF Info Card (Hanya Lihat / Unduhan Dinonaktifkan) -->
            @if($schoolFinance->file_url)
                <div class="bg-gradient-to-br from-white to-emerald-50/50 rounded-3xl border border-emerald-200 p-6 sm:p-7 shadow-xs">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-12 w-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl flex-shrink-0 shadow-2xs">
                            <i class="fas fa-file-shield"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/60 px-2.5 py-0.5 rounded-md border border-emerald-200/60">Arsip Terverifikasi</span>
                            <h3 class="font-black text-base text-slate-900 mt-0.5">Berkas Resmi Laporan</h3>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                        Dokumen rekapitulasi pertanggungjawaban resmi yang telah disahkan Kepala Sekolah dan Komite Sekolah.
                    </p>

                    <div class="space-y-2.5 mb-5 text-xs">
                        <div class="flex items-center justify-between py-2 border-t border-emerald-100 text-slate-600">
                            <span class="text-slate-400">Akses Dokumen:</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1.5">
                                <i class="fas fa-eye text-xs"></i> Hanya Dilihat Online
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-t border-emerald-100 text-slate-600">
                            <span class="text-slate-400">Proteksi Berkas:</span>
                            <span class="font-bold text-amber-700 flex items-center gap-1.5">
                                <i class="fas fa-lock text-xs"></i> Unduhan Dinonaktifkan
                            </span>
                        </div>
                    </div>

                    <a href="#pdf-viewer" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white py-3.5 rounded-2xl font-bold text-xs shadow-md shadow-emerald-600/20 transition">
                        <i class="fas fa-eye"></i>
                        <span>Buka &amp; Baca Dokumen</span>
                    </a>
                </div>
            @endif

            <!-- Other Finance Reports Card -->
            @if($otherFinances->count())
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg shadow-2xs">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-base">Laporan Lainnya</h3>
                            <p class="text-xs text-slate-400">Dokumen transparansi terbit</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @foreach($otherFinances as $other)
                            <a href="{{ route('public.finances.show', $other->slug) }}" class="flex items-start gap-3 p-3 rounded-2xl hover:bg-sky-50/60 border border-transparent hover:border-sky-100 transition group">
                                <div class="h-8 w-8 rounded-xl bg-slate-100 group-hover:bg-sky-500 group-hover:text-white flex items-center justify-center text-xs font-bold text-slate-600 transition flex-shrink-0 mt-0.5 shadow-2xs">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h4 class="text-xs font-bold text-slate-800 group-hover:text-sky-600 transition line-clamp-2 leading-snug">
                                        {{ $other->title }}
                                    </h4>
                                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block mt-0.5">TA {{ $other->fiscal_year }} • {{ $other->category }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Integrity & Whistleblowing Card -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-9 w-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm shadow-2xs">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">Pengaduan & Aspirasi</h4>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed mb-4">
                    Wali murid dan masyarakat dapat menyampaikan tanggapan, pertanyaan, atau masukan mengenai pengelolaan dana sekolah.
                </p>
                <a href="{{ route('public.contact.index') }}" class="w-full inline-flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 py-3 rounded-2xl font-bold text-xs transition">
                    <i class="fas fa-comment-dots"></i> Layanan Kontak Sekolah
                </a>
            </div>

        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
// Keamanan: Blokir tombol pintas cetak & simpan dokumen (Ctrl+P, Ctrl+S, Cmd+P, Cmd+S)
window.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 's' || e.key === 'P' || e.key === 'S')) {
        e.preventDefault();
        return false;
    }
});

// Keamanan: Nonaktifkan klik kanan di dalam area viewer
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
<!-- PDF.js Library via CDN -->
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

    // Initialize worker
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    // Load PDF Document
    pdfjsLib.getDocument({
        url: pdfUrl,
        cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/cmaps/',
        cMapPacked: true
    }).promise.then(function (doc) {
        pdfDoc = doc;
        if (totalPagesEl) totalPagesEl.textContent = doc.numPages;
        if (loadingEl) loadingEl.classList.add('hidden');

        // Responsive auto-fit initial scale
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
            pageCard.className = 'relative shadow-2xl rounded-xl overflow-hidden bg-white max-w-full flex justify-center border border-slate-700/60';
            pageCard.dataset.page = pageNum;

            const canvas = document.createElement('canvas');
            canvas.className = 'block max-w-full h-auto select-none';
            canvas.oncontextmenu = function(e) { e.preventDefault(); return false; };
            pageCard.appendChild(canvas);

            // Watermark & Page label
            const pageLabel = document.createElement('div');
            pageLabel.className = 'absolute bottom-2.5 right-3 px-2 py-0.5 rounded bg-slate-900/70 text-white text-[10px] font-mono select-none pointer-events-none';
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

            const renderContext = {
                canvasContext: context,
                transform: transform,
                viewport: viewport
            };

            page.render(renderContext);
        });
    }

    // Zoom Controls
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

    // Fullscreen Controls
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
