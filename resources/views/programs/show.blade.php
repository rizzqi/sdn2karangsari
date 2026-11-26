@extends('layouts.app')

@section('title', $schoolProgram->name . ' - Program Sekolah - SDN 2 Karangsari')

@section('content')
@php
    $catThemes = [
        'Program Unggulan' => ['icon' => 'fas fa-award', 'badge' => 'bg-amber-500/20 text-amber-200 border-amber-400/30', 'accent' => 'amber', 'icon_bg' => 'bg-amber-50 text-amber-600'],
        'Pembiasaan Karakter' => ['icon' => 'fas fa-heart', 'badge' => 'bg-purple-500/20 text-purple-200 border-purple-400/30', 'accent' => 'purple', 'icon_bg' => 'bg-purple-50 text-purple-600'],
        'Program Akademik' => ['icon' => 'fas fa-book-open-reader', 'badge' => 'bg-sky-500/20 text-sky-200 border-sky-400/30', 'accent' => 'sky', 'icon_bg' => 'bg-sky-50 text-sky-600'],
        'Lingkungan & Adiwiyata' => ['icon' => 'fas fa-leaf', 'badge' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30', 'accent' => 'emerald', 'icon_bg' => 'bg-emerald-50 text-emerald-600'],
        'Kemitraan & Parenting' => ['icon' => 'fas fa-handshake-angle', 'badge' => 'bg-rose-500/20 text-rose-200 border-rose-400/30', 'accent' => 'rose', 'icon_bg' => 'bg-rose-50 text-rose-600'],
    ];
    $theme = $catThemes[$schoolProgram->category] ?? ['icon' => 'fas fa-star', 'badge' => 'bg-white/10 text-white border-white/20', 'accent' => 'sky', 'icon_bg' => 'bg-sky-50 text-sky-600'];
@endphp

<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-16 sm:py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div data-aos="fade-up">
            @include('partials.hero-breadcrumb', ['items' => [
                ['label' => 'Profil', 'url' => route('public.profile')],
                ['label' => 'Program Sekolah', 'url' => route('public.programs.index')],
                ['label' => $schoolProgram->name],
            ]])

            <div class="flex flex-wrap items-center gap-2.5 mb-4">
                <span class="inline-flex items-center gap-1.5 backdrop-blur-md {{ $theme['badge'] }} border px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    <i class="{{ $theme['icon'] }} text-xs"></i>
                    <span>{{ $schoolProgram->category }}</span>
                </span>
                <span class="inline-flex items-center gap-1 bg-white/10 backdrop-blur-md px-3 py-1 rounded-full text-xs font-semibold text-slate-300 border border-white/10">
                    <i class="fas fa-check-circle text-emerald-400 text-[11px]"></i>
                    <span>Program Aktif</span>
                </span>
            </div>

            <h1 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl font-black tracking-tight text-white max-w-4xl leading-tight">
                {{ $schoolProgram->name }}
            </h1>

            @if($schoolProgram->description)
                <p class="text-slate-200 mt-4 text-sm sm:text-base lg:text-lg max-w-3xl leading-relaxed">
                    {{ $schoolProgram->description }}
                </p>
            @endif
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Main Content (8 cols) -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Quick Summary KPI Grid -->
            <div class="bg-white rounded-3xl border border-slate-100 p-6 sm:p-8 shadow-sm grid grid-cols-1 sm:grid-cols-2 gap-5" data-aos="fade-up">
                <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50/80 border border-slate-100/80">
                    <div class="h-11 w-11 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg flex-shrink-0 shadow-2xs">
                        <i class="far fa-calendar-check"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Jadwal / Waktu Pelaksanaan</span>
                        <span class="text-sm sm:text-base font-extrabold text-slate-900 block mt-0.5">
                            {{ $schoolProgram->schedule_info ?: 'Rutin / Fleksibel Sepanjang Tahun' }}
                        </span>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50/80 border border-slate-100/80">
                    <div class="h-11 w-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg flex-shrink-0 shadow-2xs">
                        <i class="fas fa-user-group"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Sasaran Peserta</span>
                        <span class="text-sm sm:text-base font-extrabold text-slate-900 block mt-0.5">
                            {{ $schoolProgram->target_audience ?: 'Seluruh Siswa SDN 2 Karangsari' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Optional Featured Photo -->
            @if($schoolProgram->image)
                <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm" data-aos="fade-up">
                    <img src="{{ asset('storage/' . $schoolProgram->image) }}" alt="{{ $schoolProgram->name }}" class="w-full max-h-[460px] object-cover">
                </div>
            @endif

            <!-- Rich Body Content -->
            <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-sm" data-aos="fade-up">
                <div class="flex items-center gap-3.5 mb-8 pb-5 border-b border-slate-100">
                    <div class="h-12 w-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl flex-shrink-0 shadow-2xs">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Silabus & Pelaksanaan</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Uraian Lengkap Kegiatan</h2>
                    </div>
                </div>

                @if($schoolProgram->content)
                    <div class="prose prose-slate max-w-none prose-headings:font-black prose-headings:text-slate-900 prose-h3:text-lg prose-h3:mt-8 prose-h3:mb-3 prose-p:text-slate-600 prose-p:leading-relaxed prose-li:text-slate-600 prose-strong:text-slate-900 prose-strong:font-bold prose-ul:my-4 prose-li:my-1">
                        {!! $schoolProgram->content !!}
                    </div>
                @else
                    <div class="space-y-6 text-slate-600 leading-relaxed text-sm sm:text-base">
                        <p>
                            {{ $schoolProgram->description }}
                        </p>

                        <div class="p-5 rounded-2xl bg-sky-50/50 border border-sky-100 text-slate-700">
                            <h4 class="font-black text-slate-900 text-sm mb-1.5 flex items-center gap-2">
                                <i class="fas fa-info-circle text-sky-600"></i>
                                Informasi Pelaksanaan
                            </h4>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Program ini dikoordinasikan secara berkala oleh tim dewan guru SDN 2 Karangsari dengan mengedepankan suasana belajar yang inklusif, menyenangkan, serta ramah anak.
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Sharing & Interaction Bar -->
                <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Bagikan Program Ini:</span>
                    <div class="flex items-center gap-2">
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($schoolProgram->name . ' - Program Sekolah di SDN 2 Karangsari ' . url()->current()) }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white text-xs font-bold transition">
                            <i class="fab fa-whatsapp text-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white text-xs font-bold transition">
                            <i class="fab fa-facebook text-sm"></i>
                            <span>Facebook</span>
                        </a>
                        <button type="button" 
                                onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan program berhasil disalin ke clipboard!');" 
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold transition">
                            <i class="fas fa-link text-xs"></i>
                            <span>Salin Link</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Back navigation button -->
            <div>
                <a href="{{ route('public.programs.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-sky-600 transition">
                    <i class="fas fa-arrow-left text-[11px]"></i>
                    <span>Kembali ke Seluruh Program Sekolah</span>
                </a>
            </div>

        </div>

        <!-- Sidebar (4 cols) -->
        <div class="lg:col-span-4 space-y-6" data-aos="fade-left">

            <!-- Other Programs Card -->
            @if($otherPrograms->count())
                <div class="bg-white rounded-3xl border border-slate-100 p-6 sm:p-7 shadow-sm">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg">
                            <i class="fas fa-cubes"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-base">Program Sekolah Lainnya</h3>
                            <p class="text-xs text-slate-400">Inovasi pendidikan di sekolah</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @foreach($otherPrograms as $other)
                            <a href="{{ route('public.programs.show', $other->slug) }}" class="flex items-start gap-3 p-3.5 rounded-2xl hover:bg-sky-50/70 border border-slate-100 hover:border-sky-200 transition group">
                                <div class="h-8 w-8 rounded-xl bg-slate-100 group-hover:bg-sky-600 group-hover:text-white flex items-center justify-center text-xs font-bold text-slate-600 transition flex-shrink-0 mt-0.5">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h4 class="text-xs font-bold text-slate-900 group-hover:text-sky-600 transition line-clamp-2 leading-snug">
                                        {{ $other->name }}
                                    </h4>
                                    <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider block mt-1">{{ $other->category }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                        <a href="{{ route('public.programs.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 transition inline-flex items-center gap-1.5">
                            <span>Lihat Semua Program ({{ \App\Models\SchoolProgram::published()->count() }})</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Callout Card: PPDB & Kontak -->
            <div class="bg-gradient-to-br from-slate-900 via-sky-950 to-blue-950 text-white rounded-3xl p-7 shadow-xl relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-sky-500/15 rounded-full blur-2xl pointer-events-none"></div>

                <div class="h-12 w-12 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center text-xl text-sky-400 mb-5 border border-white/10">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h4 class="font-black text-lg text-white mb-2">Ingin Bergabung Bersama Kami?</h4>
                <p class="text-xs text-slate-300 leading-relaxed mb-6">
                    Penerimaan Peserta Didik Baru (PPDB) SDN 2 Karangsari membuka kesempatan bagi putra-putri Anda untuk belajar dengan kurikulum unggul dan pembiasaan budi pekerti luhur.
                </p>
                <div class="space-y-2.5">
                    <a href="{{ route('public.ppdb.landing') }}" class="w-full inline-flex items-center justify-center gap-2 bg-sky-500 hover:bg-sky-400 text-white py-3 rounded-2xl font-bold text-xs shadow-lg shadow-sky-500/25 transition">
                        <i class="fas fa-rocket"></i> Informasi PPDB Online
                    </a>
                    <a href="{{ route('public.contact.index') }}" class="w-full inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white py-3 rounded-2xl font-bold text-xs transition border border-white/10">
                        <i class="fas fa-envelope"></i> Hubungi Sekolah
                    </a>
                </div>
            </div>

            <!-- Transparansi Keuangan Callout Card -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80">
                <div class="flex items-center gap-3 mb-2">
                    <div class="h-8 w-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs">
                        <i class="fas fa-hand-holding-dollar"></i>
                    </div>
                    <h5 class="font-black text-xs text-slate-900 uppercase tracking-wider">Akuntabilitas Sekolah</h5>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed mb-3">
                    SDN 2 Karangsari berkomitmen 100% bebas biaya SPP dan transparan dalam penggunaan dana BOS.
                </p>
                <a href="{{ route('public.finances.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 transition inline-flex items-center gap-1">
                    <span>Lihat Laporan Keuangan</span>
                    <i class="fas fa-chevron-right text-[9px]"></i>
                </a>
            </div>

        </div>

    </div>
</div>
@endsection
