@extends('layouts.app')

@section('title', 'Transparansi Keuangan Sekolah - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Transparansi Keuangan"
    eyebrow="Tata Kelola Bersih &amp; Akuntabel"
    subtitle="Publikasi resmi rencana anggaran, realisasi penyerapan dana BOSP (BOS), dan komitmen tata kelola keuangan yang terbuka di SDN 2 Karangsari."
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Transparansi Keuangan'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">

    <!-- KPI Highlights (Serif Navy + Garis Kuning Pendek) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-9">
        <div class="bg-white rounded-xl border border-blue-100 p-5">
            <span class="block w-7 h-1 bg-[#FFC21A] rounded-full mb-2.5"></span>
            <div class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] leading-tight">
                Rp {{ number_format($totalBudgetYear, 0, ',', '.') }}
            </div>
            <span class="text-xs text-slate-600 block mt-1">Pagu TA {{ $statYear }}</span>
        </div>

        <div class="bg-white rounded-xl border border-blue-100 p-5">
            <span class="block w-7 h-1 bg-[#FFC21A] rounded-full mb-2.5"></span>
            <div class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] leading-tight">
                {{ $absorptionRate }}%
            </div>
            <span class="text-xs text-slate-600 block mt-1">Realisasi Serapan</span>
        </div>

        <div class="bg-white rounded-xl border border-blue-100 p-5">
            <span class="block w-7 h-1 bg-[#FFC21A] rounded-full mb-2.5"></span>
            <div class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] leading-tight">
                Sinkron 100%
            </div>
            <span class="text-xs text-slate-600 block mt-1">Sistem ARKAS</span>
        </div>

        <div class="bg-white rounded-xl border border-blue-100 p-5">
            <span class="block w-7 h-1 bg-[#FFC21A] rounded-full mb-2.5"></span>
            <div class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] leading-tight">
                100% Gratis
            </div>
            <span class="text-xs text-slate-600 block mt-1">Biaya Pendidikan</span>
        </div>
    </div>

    <!-- Filter & Toolbar -->
    <div class="bg-white rounded-xl border border-blue-100 p-4 sm:p-5 mb-9">
        <form method="GET" action="{{ route('public.finances.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
            
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2 bg-[#EEF4FF] border border-blue-100 px-3 py-1.5 rounded-lg">
                    <span class="text-xs font-semibold text-[#1E56B8]">Tahun:</span>
                    <select name="year" onchange="this.form.submit()" class="bg-transparent text-xs font-bold text-[#0B2A5B] border-0 p-0 pr-6 focus:ring-0 cursor-pointer">
                        <option value="Semua">Semua Tahun</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year', $statYear) == $yr ? 'selected' : '' }}>TA {{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2 bg-[#EEF4FF] border border-blue-100 px-3 py-1.5 rounded-lg">
                    <span class="text-xs font-semibold text-[#1E56B8]">Kategori:</span>
                    <select name="category" onchange="this.form.submit()" class="bg-transparent text-xs font-bold text-[#0B2A5B] border-0 p-0 pr-6 focus:ring-0 cursor-pointer">
                        <option value="Semua">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-between md:justify-end gap-3">
                <span class="text-xs text-slate-500 font-medium">
                    Total <strong>{{ $finances->total() }}</strong> Dokumen
                </span>

                @if(request('year') || request('category'))
                    <a href="{{ route('public.finances.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#EEF4FF] hover:bg-blue-100 text-[#0B2A5B] text-xs font-semibold transition-colors">
                        <i class="fas fa-rotate-left text-[10px]"></i> Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Financial Reports List -->
    <div class="space-y-6 mb-16">
        <div>
            <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B]">Dokumen Laporan &amp; Realisasi</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Rincian pertanggungjawaban penyerapan dana operasional sekolah yang telah dipublikasikan.</p>
        </div>

        @if($finances->count())
            <div class="grid grid-cols-1 gap-5">
                @foreach($finances as $finance)
                    <div class="card-hover bg-white rounded-xl border border-blue-100 p-5 sm:p-7">
                        
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-semibold bg-[#EEF4FF] text-[#1E56B8] border border-blue-100">
                                    {{ $finance->category }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full font-semibold bg-slate-100 text-[#0B2A5B]">
                                    TA {{ $finance->fiscal_year }}
                                </span>
                                @if($finance->period)
                                    <span class="text-slate-500">{{ $finance->period }}</span>
                                @endif
                                @if($finance->file_url)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#FFF9E6] text-[#0B2A5B] border border-[#F3DF99]">
                                        <i class="fas fa-file-pdf text-[#1E56B8]"></i> PDF
                                    </span>
                                @endif
                            </div>

                            @if($finance->total_budget)
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="font-semibold text-slate-500">Serapan:</span>
                                    <span class="px-2.5 py-0.5 rounded-full font-mono font-bold {{ $finance->percentage_spent >= 90 ? 'bg-[#0B2A5B] text-white' : 'bg-[#FFC21A] text-[#0B2A5B]' }}">
                                        {{ $finance->percentage_spent }}%
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="mb-5">
                            <h3 class="font-serif text-lg sm:text-xl font-bold text-[#0B2A5B] hover:text-[#1E56B8] transition-colors leading-snug">
                                <a href="{{ route('public.finances.show', $finance->slug) }}">
                                    {{ $finance->title }}
                                </a>
                            </h3>
                            @if($finance->description)
                                <p class="text-slate-600 text-xs sm:text-sm mt-1.5 leading-relaxed line-clamp-2">
                                    {{ $finance->description }}
                                </p>
                            @endif
                        </div>

                        @if($finance->total_budget)
                            <div class="p-4 rounded-xl bg-[#EEF4FF]/65 border border-blue-100 mb-5">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-3">
                                    <div>
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-[#1E56B8] block">Pagu Anggaran</span>
                                        <span class="font-serif text-base font-bold text-[#0B2A5B] block mt-0.5">
                                            Rp {{ number_format($finance->total_budget, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-[#1E56B8] block">Realisasi Belanja</span>
                                        <span class="font-serif text-base font-bold text-[#0B2A5B] block mt-0.5">
                                            Rp {{ number_format($finance->total_spent, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 block">Sisa Saldo Kas</span>
                                        <span class="font-serif text-base font-bold text-[#0B2A5B] block mt-0.5">
                                            Rp {{ number_format($finance->remaining_budget, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="pt-2 border-t border-blue-100">
                                    <div class="w-full bg-blue-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-[#0B2A5B] h-1.5 rounded-full" style="width: {{ $finance->percentage_spent }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-1">
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <i class="fas fa-shield-halved text-[#1E56B8] text-xs"></i>
                                <span>Terverifikasi Sistem ARKAS Kemendikbudristek</span>
                            </div>

                            <div class="flex items-center gap-2.5">
                                @if($finance->file_url)
                                    <a href="{{ route('public.finances.show', $finance->slug) }}#pdf-viewer" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-white hover:bg-[#EEF4FF] text-[#1E56B8] text-xs font-semibold transition-colors border border-[#1E56B8]">
                                        <i class="fas fa-eye"></i>
                                        <span>Lihat PDF</span>
                                    </a>
                                @endif
                                <a href="{{ route('public.finances.show', $finance->slug) }}" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#0B2A5B] hover:bg-[#082047] text-white text-xs font-semibold transition-colors">
                                    <span>Rincian Lengkap</span>
                                    <i class="fas fa-arrow-right text-[10px] text-[#FFC21A]"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach

                <div class="mt-6">
                    {{ $finances->links() }}
                </div>
            </div>
        @else
            <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
                <i class="fas fa-file-invoice-dollar text-slate-300 text-3xl mb-3"></i>
                <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Laporan Belum Tersedia</h3>
                <p class="text-slate-500 text-sm mt-1">Belum ada laporan keuangan untuk kriteria tahun dan kategori yang dipilih.</p>
                <div class="mt-4">
                    <a href="{{ route('public.finances.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0B2A5B] text-white text-xs font-semibold hover:bg-[#082047] transition-colors">
                        <i class="fas fa-rotate-left"></i> Tampilkan Semua
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Panduan Keterbukaan Informasi Publik -->
    <div class="bg-white rounded-2xl border border-blue-100 p-6 sm:p-10">
        <div class="max-w-3xl mb-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] mb-1.5">Standar Regulasi &amp; Transparansi</p>
            <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B]">
                Pedoman Keterbukaan Informasi Publik Keuangan Sekolah
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm mt-2 leading-relaxed">
                Pengelolaan dan publikasi informasi keuangan di SDN 2 Karangsari berpijak pada <strong>UU No. 14 Tahun 2008 (KIP)</strong>, 
                <strong>UU No. 27 Tahun 2022 (Perlindungan Data Pribadi)</strong>, dan <strong>Petunjuk Teknis BOSP Kemendikbudristek</strong>.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-[#EEF4FF]/65 rounded-xl border border-blue-100 p-6 flex flex-col justify-between">
                <div>
                    <div class="mb-5 pb-3 border-b border-blue-100">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-[#1E56B8] block">Informasi Terbuka</span>
                        <h3 class="font-serif text-base font-bold text-[#0B2A5B]">Hal yang BOLEH &amp; WAJIB Dipublikasikan</h3>
                    </div>

                    <ul class="space-y-3.5 text-xs sm:text-sm">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-[#1E56B8] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Ringkasan RKAS / RAPBS Tahunan:</strong>
                                <p class="text-slate-600 text-xs mt-0.5 leading-relaxed">Rencana pagu anggaran penerimaan sekolah (BOS Reguler, BOS Kinerja, BOSDA) serta alokasi per pos standar kegiatan sekolah.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-[#1E56B8] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Laporan Realisasi Penggunaan Dana BOS (Format K-7 Agregat):</strong>
                                <p class="text-slate-600 text-xs mt-0.5 leading-relaxed">Rekapitulasi penyerapan per tahap dalam bentuk total komponen (buku, ATK, daya &amp; jasa, pemeliharaan sarana prasarana).</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-[#1E56B8] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Rekapitulasi Sumbangan Suka Rela Komite &amp; CSR:</strong>
                                <p class="text-slate-600 text-xs mt-0.5 leading-relaxed">Nominal agregat sumbangan non-mengikat dari komite atau hibah CSR beserta peruntukan fisik barang/renovasinya.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-[#1E56B8] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Status Audit &amp; Sinkronisasi Sistem ARKAS:</strong>
                                <p class="text-slate-600 text-xs mt-0.5 leading-relaxed">Opini pemeriksaan Inspektorat Daerah/BPK dan bukti kepatuhan pelaporan digital di ARKAS Kemendikbudristek.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-[#1E56B8] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Maklumat Bebas Biaya SPP (Anti-Pungli):</strong>
                                <p class="text-slate-600 text-xs mt-0.5 leading-relaxed">Penegasan resmi bahwa sekolah tidak memungut uang gedung, SPP, atau iuran wajib lainnya sesuai amanat Wajib Belajar 9 Tahun.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="mt-5 pt-3 border-t border-blue-100 text-[11px] text-[#0B2A5B] font-medium">
                    Tersedia untuk diakses oleh wali murid &amp; publik secara terbuka.
                </div>
            </div>

            <div class="bg-[#FFF9E6] rounded-xl border border-[#F3DF99] p-6 flex flex-col justify-between">
                <div>
                    <div class="mb-5 pb-3 border-b border-[#F3DF99]">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-[#1E56B8] block">Informasi Dikecualikan</span>
                        <h3 class="font-serif text-base font-bold text-[#0B2A5B]">Hal yang DILARANG Dipublikasikan</h3>
                    </div>

                    <ul class="space-y-3.5 text-xs sm:text-sm">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-lock text-[#0B2A5B] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Slip Gaji / Honor Personal Tiap Guru:</strong>
                                <p class="text-slate-700 text-xs mt-0.5 leading-relaxed">Nominal pendapatan perorangan, NIK, dan nomor rekening guru/staf dilindungi UU Perlindungan Data Pribadi.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-lock text-[#0B2A5B] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Data Rekening &amp; Status Finansial Siswa Miskin (PIP):</strong>
                                <p class="text-slate-700 text-xs mt-0.5 leading-relaxed">Nomor rekening SimPel siswa penerima bantuan PIP dilarang dibuka untuk menjaga martabat anak.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-lock text-[#0B2A5B] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Kredensial &amp; Keamanan Perbankan Giro Sekolah:</strong>
                                <p class="text-slate-700 text-xs mt-0.5 leading-relaxed">Nomor PIN, kata sandi internet banking (CMS), token bendahara, dan spesimen tanda tangan cek kas sekolah.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-lock text-[#0B2A5B] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Data Rahasia Perjanjian Rekanan Vendor:</strong>
                                <p class="text-slate-700 text-xs mt-0.5 leading-relaxed">KTP pribadi penyedia barang, nomor rekening pribadi toko, atau data rahasia penawaran harga rekanan.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-lock text-[#0B2A5B] text-xs mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="text-[#0B2A5B]">Laporan Pemeriksaan Khusus / Sengketa Berjalan:</strong>
                                <p class="text-slate-700 text-xs mt-0.5 leading-relaxed">Dokumen audit investigasi internal yang belum berkekuatan hukum tetap demi menjaga asas praduga tak bersalah.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="mt-5 pt-3 border-t border-[#F3DF99] text-[11px] text-[#0B2A5B] font-medium">
                    Dilindungi UU No. 27/2022 tentang Perlindungan Data Pribadi (PDP).
                </div>
            </div>

        </div>

        <div class="mt-8 p-5 rounded-xl bg-[#EEF4FF] border border-blue-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div>
                <span class="font-bold text-[#0B2A5B] block">Pejabat Pengelola Informasi dan Dokumentasi (PPID)</span>
                <span class="text-slate-600">Masyarakat berhak mengajukan permohonan informasi publik secara resmi melalui sekolah.</span>
            </div>
            <a href="{{ route('public.contact.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white hover:bg-blue-50 text-[#1E56B8] font-semibold transition-colors border border-[#1E56B8] whitespace-nowrap">
                <span>Ajukan Permohonan Informasi</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

    </div>

</div>
@endsection
