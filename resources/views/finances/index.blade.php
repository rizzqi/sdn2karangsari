@extends('layouts.app')

@section('title', 'Transparansi Keuangan Sekolah - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Profil', 'url' => route('public.profile')],
            ['label' => 'Transparansi Keuangan'],
        ]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-emerald-300">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Tata Kelola Bersih & Akuntabel
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Transparansi Keuangan
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Publikasi resmi rencana anggaran, realisasi penyerapan dana BOSP (BOS), dan komitmen tata kelola keuangan yang terbuka serta akuntabel di SDN 2 Karangsari.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    <!-- KPI & Accountability Highlights (Clean, Uniform, 4 Columns) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12" data-aos="fade-up">
        
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition card-hover flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pagu Anggaran {{ $statYear }}</span>
                    <div class="h-10 w-10 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <div class="text-2xl font-mono font-black text-slate-900 leading-tight">
                    Rp {{ number_format($totalBudgetYear, 0, ',', '.') }}
                </div>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center gap-1.5 text-xs text-slate-400">
                <i class="fas fa-check-circle text-sky-500 text-[11px]"></i>
                <span>Alokasi resmi tercatat</span>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition card-hover flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Realisasi Serapan</span>
                    <div class="h-10 w-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
                <div class="text-2xl font-mono font-black text-emerald-600 leading-tight">
                    {{ $absorptionRate }}%
                </div>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center gap-1.5 text-xs text-slate-400">
                <i class="fas fa-arrow-trend-up text-emerald-500 text-[11px]"></i>
                <span class="truncate">Rp {{ number_format($totalSpentYear, 0, ',', '.') }} teralokasi</span>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition card-hover flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Sistem ARKAS</span>
                    <div class="h-10 w-10 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                        <i class="fas fa-check-double"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-teal-700 leading-tight">
                    Sinkron 100%
                </div>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center gap-1.5 text-xs text-slate-400">
                <i class="fas fa-shield-check text-teal-500 text-[11px]"></i>
                <span>Markas Kemendikbud</span>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition card-hover flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Biaya Pendidikan</span>
                    <div class="h-10 w-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                        <i class="fas fa-shield-heart"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-slate-900 leading-tight">
                    100% Gratis
                </div>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center gap-1.5 text-xs text-amber-700 font-medium">
                <i class="fas fa-ban text-amber-500 text-[11px]"></i>
                <span>Bebas SPP & Pungli</span>
            </div>
        </div>

    </div>

    <!-- Filter & Toolbar (Refined Layout) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 mb-10 shadow-xs" data-aos="fade-up">
        <form method="GET" action="{{ route('public.finances.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
            
            <div class="flex flex-wrap items-center gap-3">
                <!-- Year Select -->
                <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-2xl">
                    <i class="far fa-calendar-alt text-slate-400 text-xs"></i>
                    <span class="text-xs font-bold text-slate-500">Tahun:</span>
                    <select name="year" onchange="this.form.submit()" class="bg-transparent text-xs font-bold text-slate-800 border-0 p-0 pr-6 focus:ring-0 cursor-pointer">
                        <option value="Semua">Semua Tahun</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year', $statYear) == $yr ? 'selected' : '' }}>TA {{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Category Select -->
                <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-2xl">
                    <i class="fas fa-layer-group text-slate-400 text-xs"></i>
                    <span class="text-xs font-bold text-slate-500">Kategori:</span>
                    <select name="category" onchange="this.form.submit()" class="bg-transparent text-xs font-bold text-slate-800 border-0 p-0 pr-6 focus:ring-0 cursor-pointer">
                        <option value="Semua">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-between md:justify-end gap-3">
                <span class="text-xs text-slate-400 font-medium">
                    Total <strong>{{ $finances->total() }}</strong> Dokumen
                </span>

                @if(request('year') || request('category'))
                    <a href="{{ route('public.finances.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                        <i class="fas fa-rotate-left text-[10px]"></i> Reset Filter
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Financial Reports List (Structured Card Design) -->
    <div class="space-y-6 mb-20">
        <div class="flex items-center justify-between mb-2">
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Dokumen Laporan & Realisasi</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Rincian pertanggungjawaban penyerapan dana operasional sekolah yang telah dipublikasikan</p>
            </div>
        </div>

        @if($finances->count())
            <div class="grid grid-cols-1 gap-6">
                @foreach($finances as $i => $finance)
                    <div class="card-hover bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs hover:shadow-md transition" data-aos="fade-up" data-aos-delay="{{ $i * 60 }}">
                        
                        <!-- Top Row: Badges & Absorption Tag -->
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $finance->category }}
                                </span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                                    TA {{ $finance->fiscal_year }}
                                </span>
                                @if($finance->period)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium bg-sky-50 text-sky-700 border border-sky-100">
                                        <i class="far fa-calendar-alt text-[10px]"></i> {{ $finance->period }}
                                    </span>
                                @endif
                                @if($finance->file_url)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200/80" title="Format PDF Resmi (Hanya Lihat)">
                                        <i class="fas fa-file-pdf text-emerald-600"></i> PDF
                                    </span>
                                @endif
                            </div>

                            @if($finance->total_budget)
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-slate-400">Serapan:</span>
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-mono font-black {{ $finance->percentage_spent >= 90 ? 'bg-emerald-600 text-white' : 'bg-amber-600 text-white' }} shadow-2xs">
                                        {{ $finance->percentage_spent }}%
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Middle: Title & Description -->
                        <div class="mb-5">
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 hover:text-sky-600 transition leading-snug">
                                <a href="{{ route('public.finances.show', $finance->slug) }}">
                                    {{ $finance->title }}
                                </a>
                            </h3>
                            @if($finance->description)
                                <p class="text-slate-500 text-xs sm:text-sm mt-2 leading-relaxed line-clamp-2">
                                    {{ $finance->description }}
                                </p>
                            @endif
                        </div>

                        <!-- 3-Column Financial Metrics Bar (If budget specified) -->
                        @if($finance->total_budget)
                            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/80 border border-slate-100 mb-5">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-3.5">
                                    <div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Pagu Anggaran</span>
                                        <span class="text-base sm:text-lg font-mono font-black text-slate-900 block mt-0.5">
                                            Rp {{ number_format($finance->total_budget, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 block">Realisasi Belanja</span>
                                        <span class="text-base sm:text-lg font-mono font-black text-emerald-700 block mt-0.5">
                                            Rp {{ number_format($finance->total_spent, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Sisa Saldo Kas</span>
                                        <span class="text-base sm:text-lg font-mono font-black text-slate-700 block mt-0.5">
                                            Rp {{ number_format($finance->remaining_budget, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Sleek Progress Bar -->
                                <div class="pt-2 border-t border-slate-200/60">
                                    <div class="w-full bg-slate-200/80 rounded-full h-2 overflow-hidden">
                                        <div class="bg-gradient-to-r from-sky-500 via-emerald-500 to-teal-500 h-2 rounded-full transition-all duration-700" style="width: {{ $finance->percentage_spent }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Footer Actions: Left Indicator, Right Buttons -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-1">
                            <div class="flex items-center gap-2 text-xs text-slate-400">
                                <i class="fas fa-shield-halved text-emerald-500 text-xs"></i>
                                <span>Terverifikasi Sistem ARKAS Kemendikbudristek</span>
                            </div>

                            <div class="flex items-center gap-2.5">
                                @if($finance->file_url)
                                    <a href="{{ route('public.finances.show', $finance->slug) }}#pdf-viewer" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 hover:text-emerald-900 text-xs font-bold transition border border-emerald-200/80" title="Buka &amp; Baca Dokumen PDF (Hanya Lihat)">
                                        <i class="fas fa-eye text-emerald-600"></i>
                                        <span>Lihat PDF</span>
                                    </a>
                                @endif
                                <a href="{{ route('public.finances.show', $finance->slug) }}" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-xs">
                                    <span>Rincian Lengkap</span>
                                    <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach

                <div class="mt-8">
                    {{ $finances->links() }}
                </div>
            </div>
        @else
            <div class="bg-white rounded-3xl p-16 text-center border border-slate-200/80 shadow-xs">
                <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Laporan Belum Tersedia</h3>
                <p class="text-slate-400 text-sm mt-1">Belum ada laporan keuangan untuk kriteria tahun dan kategori yang dipilih.</p>
                <div class="mt-4">
                    <a href="{{ route('public.finances.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-600 text-white text-xs font-bold hover:bg-sky-700 transition">
                        <i class="fas fa-rotate-left"></i> Tampilkan Semua
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- ========================================================================= -->
    <!-- SECTION PANDUAN: STANDAR KETERBUKAAN INFORMASI PUBLIK (MODERN & NEAT)     -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 sm:p-12 shadow-xs" data-aos="fade-up">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-200/80 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-4">
                <i class="fas fa-balance-scale"></i> Standar Regulasi & Transparansi
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Pedoman Keterbukaan Informasi Publik Keuangan Sekolah
            </h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-3 leading-relaxed">
                Pengelolaan dan publikasi informasi keuangan di SDN 2 Karangsari berpijak pada <strong>UU No. 14 Tahun 2008 (KIP)</strong>, 
                <strong>UU No. 27 Tahun 2022 (Perlindungan Data Pribadi)</strong>, dan <strong>Petunjuk Teknis BOSP Kemendikbudristek</strong>.
            </p>
        </div>

        <!-- 2 Clean Side-by-Side Comparison Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Card 1: Boleh & Wajib Dipublikasikan -->
            <div class="bg-slate-50/60 rounded-3xl border border-emerald-200/80 p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-emerald-100">
                        <div class="h-10 w-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg flex-shrink-0 shadow-2xs">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 block">Informasi Terbuka</span>
                            <h3 class="text-base sm:text-lg font-black text-slate-900">Hal yang BOLEH & WAJIB Dipublikasikan</h3>
                        </div>
                    </div>

                    <ul class="space-y-4 text-xs sm:text-sm">
                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-check"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Ringkasan RKAS / RAPBS Tahunan:</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">Rencana pagu anggaran penerimaan sekolah (BOS Reguler, BOS Kinerja, BOSDA) serta alokasi per pos standar kegiatan sekolah.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-check"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Laporan Realisasi Penggunaan Dana BOS (Format K-7 Agregat):</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">Rekapitulasi penyerapan per tahap dalam bentuk total komponen (buku, ATK, daya & jasa, pemeliharaan sarana prasarana).</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-check"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Rekapitulasi Sumbangan Suka Rela Komite & CSR:</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">Nominal agregat sumbangan non-mengikat dari komite atau hibah CSR beserta peruntukan fisik barang/renovasinya.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-check"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Status Audit & Sinkronisasi Sistem ARKAS:</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">Opini pemeriksaan Inspektorat Daerah/BPK dan bukti kepatuhan pelaporan digital di ARKAS Markas Kemendikbudristek.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-check"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Maklumat Bebas Biaya SPP (Anti-Pungli):</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">Penegasan resmi bahwa sekolah tidak memungut uang gedung, SPP, atau iuran wajib lainnya sesuai amanat Wajib Belajar 9 Tahun.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="mt-6 pt-4 border-t border-emerald-100/80 text-[11px] text-emerald-800 font-medium flex items-center gap-1.5">
                    <i class="fas fa-circle-info"></i>
                    <span>Tersedia untuk diakses oleh wali murid & publik secara terbuka.</span>
                </div>
            </div>

            <!-- Card 2: Dilarang Dipublikasikan -->
            <div class="bg-slate-50/60 rounded-3xl border border-rose-200/80 p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-rose-100">
                        <div class="h-10 w-10 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center text-lg flex-shrink-0 shadow-2xs">
                            <i class="fas fa-ban"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600 block">Informasi Dikecualikan</span>
                            <h3 class="text-base sm:text-lg font-black text-slate-900">Hal yang DILARANG Dipublikasikan</h3>
                        </div>
                    </div>

                    <ul class="space-y-4 text-xs sm:text-sm">
                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-rose-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-times"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Slip Gaji / Honor Personal Tiap Guru:</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">Nominal pendapatan perorangan, NIK, dan nomor rekening guru/staf dilindungi UU Perlindungan Data Pribadi (cukup tampilkan pos belanja honor secara gelondongan).</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-rose-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-times"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Data Rekening & Status Finansial Siswa Miskin (PIP):</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">Nomor rekening SimPel siswa penerima bantuan Program Indonesia Pintar (PIP) dilarang dibuka untuk menjaga martabat anak dan mencegah perundungan.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-rose-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-times"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Kredensial & Keamanan Perbankan Giro Sekolah:</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">Nomor PIN, kata sandi internet banking (CMS), token bendahara, dan spesimen tanda tangan cek kas sekolah.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-rose-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-times"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Data Rahasia Perjanjian Rekanan Vendor:</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">KTP pribadi penyedia barang, nomor rekening pribadi toko, atau data rahasia penawaran harga rekanan yang tertutup.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="h-5 w-5 rounded-full bg-rose-500 text-white flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5 shadow-2xs"><i class="fas fa-times"></i></span>
                            <div>
                                <strong class="text-slate-900 font-bold">Laporan Pemeriksaan Khusus / Sengketa Berjalan:</strong>
                                <p class="text-slate-500 text-xs mt-0.5 leading-relaxed">Dokumen audit investigasi internal yang belum berkekuatan hukum tetap demi menjaga asas praduga tak bersalah.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="mt-6 pt-4 border-t border-rose-100/80 text-[11px] text-rose-800 font-medium flex items-center gap-1.5">
                    <i class="fas fa-shield-alt"></i>
                    <span>Dilindungi UU No. 27/2022 tentang Perlindungan Data Pribadi (PDP).</span>
                </div>
            </div>

        </div>

        <!-- PPID / Feedback Banner -->
        <div class="mt-10 p-5 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3">
                <div class="h-9 w-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm flex-shrink-0">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div>
                    <span class="font-bold text-slate-800 block">Pejabat Pengelola Informasi dan Dokumentasi (PPID)</span>
                    <span class="text-slate-500">Masyarakat berhak mengajukan permohonan informasi publik secara resmi melalui sekolah.</span>
                </div>
            </div>
            <a href="{{ route('public.contact.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold transition border border-slate-200 shadow-2xs whitespace-nowrap">
                <span>Ajukan Permohonan Informasi</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

    </div>

</div>
@endsection
