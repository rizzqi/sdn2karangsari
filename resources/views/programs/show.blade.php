@extends('layouts.app')

@section('title', $schoolProgram->name . ' - Program Sekolah - SDN 2 Karangsari')

@section('content')
<x-page-header
    :title="$schoolProgram->name"
    :eyebrow="$schoolProgram->category"
    :subtitle="$schoolProgram->description"
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Program Sekolah', 'url' => route('public.programs.index')],
        ['label' => $schoolProgram->name],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-8 space-y-6">
            
            <div class="bg-white rounded-xl border border-blue-100 p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-lg bg-[#EEF4FF] border border-blue-100">
                    <span class="block w-6 h-1 bg-[#FFC21A] rounded-full mb-2"></span>
                    <span class="text-xs font-semibold text-[#1E56B8] block">Jadwal / Waktu Pelaksanaan</span>
                    <span class="text-sm font-bold text-[#0B2A5B] block mt-1">
                        {{ $schoolProgram->schedule_info ?: 'Rutin / Fleksibel Sepanjang Tahun' }}
                    </span>
                </div>

                <div class="p-4 rounded-lg bg-[#EEF4FF] border border-blue-100">
                    <span class="block w-6 h-1 bg-[#FFC21A] rounded-full mb-2"></span>
                    <span class="text-xs font-semibold text-[#1E56B8] block">Sasaran Peserta</span>
                    <span class="text-sm font-bold text-[#0B2A5B] block mt-1">
                        {{ $schoolProgram->target_audience ?: 'Seluruh Siswa SDN 2 Karangsari' }}
                    </span>
                </div>
            </div>

            @if($schoolProgram->image)
                <div class="bg-white rounded-2xl border border-blue-100 overflow-hidden shadow-[0_14px_34px_-16px_rgba(11,42,91,0.14)]">
                    <img src="{{ asset('storage/' . $schoolProgram->image) }}" alt="{{ $schoolProgram->name }}" class="w-full max-h-[460px] object-cover">
                </div>
            @endif

            <div class="bg-white rounded-xl border border-blue-100 p-6 sm:p-8">
                <div class="mb-6 pb-4 border-b border-blue-100">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8]">Silabus &amp; Pelaksanaan</p>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mt-1">Uraian Lengkap Kegiatan</h2>
                </div>

                @if($schoolProgram->content)
                    <div class="prose prose-slate max-w-none prose-headings:font-serif prose-headings:font-bold prose-headings:text-[#0B2A5B] prose-p:text-slate-700 prose-p:leading-relaxed prose-li:text-slate-700">
                        {!! $schoolProgram->content !!}
                    </div>
                @else
                    <div class="space-y-4 text-slate-700 leading-relaxed text-sm sm:text-base">
                        <p>{{ $schoolProgram->description }}</p>
                        <div class="p-4 rounded-lg bg-[#EEF4FF] border border-blue-100 text-slate-700">
                            <h4 class="font-bold text-[#0B2A5B] text-sm mb-1">Informasi Pelaksanaan</h4>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Program ini dikoordinasikan secara berkala oleh tim dewan guru SDN 2 Karangsari dengan mengedepankan suasana belajar yang inklusif, menyenangkan, serta ramah anak.
                            </p>
                        </div>
                    </div>
                @endif

                <div class="mt-8 pt-5 border-t border-blue-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bagikan Program Ini:</span>
                    <div class="flex items-center gap-2">
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($schoolProgram->name . ' - Program Sekolah di SDN 2 Karangsari ' . url()->current()) }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#EEF4FF] text-[#1E56B8] hover:bg-[#0B2A5B] hover:text-white text-xs font-semibold transition-colors">
                            <i class="fab fa-whatsapp text-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#EEF4FF] text-[#1E56B8] hover:bg-[#0B2A5B] hover:text-white text-xs font-semibold transition-colors">
                            <i class="fab fa-facebook text-sm"></i>
                            <span>Facebook</span>
                        </a>
                        <button type="button" 
                                onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan program berhasil disalin ke clipboard!');" 
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-blue-200 text-[#0B2A5B] hover:bg-[#EEF4FF] text-xs font-semibold transition-colors">
                            <i class="fas fa-link text-xs"></i>
                            <span>Salin Link</span>
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <a href="{{ route('public.programs.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">
                    <i class="fas fa-arrow-left text-[11px]"></i>
                    <span>Kembali ke Seluruh Program Sekolah</span>
                </a>
            </div>

        </div>

        <div class="lg:col-span-4 space-y-6">

            @if($otherPrograms->count())
                <div class="bg-white rounded-xl border border-blue-100 p-5 sm:p-6">
                    <div class="mb-4 pb-3 border-b border-blue-100">
                        <h3 class="font-serif font-bold text-[#0B2A5B] text-base">Program Sekolah Lainnya</h3>
                    </div>

                    <div class="space-y-2.5">
                        @foreach($otherPrograms as $other)
                            <a href="{{ route('public.programs.show', $other->slug) }}" class="block p-3 rounded-lg hover:bg-[#EEF4FF] border border-blue-100/70 transition-colors group">
                                <h4 class="text-xs sm:text-[13px] font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors line-clamp-2 leading-snug">
                                    {{ $other->name }}
                                </h4>
                                <span class="text-[11px] font-medium text-[#1E56B8] block mt-1">{{ $other->category }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 text-center">
                        <a href="{{ route('public.programs.index') }}" class="text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] transition-colors inline-flex items-center gap-1.5">
                            <span>Lihat Semua Program ({{ \App\Models\SchoolProgram::published()->count() }})</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Kartu PPDB Krem Kuning -->
            <div class="bg-[#FFF9E6] rounded-xl p-6 border border-[#F3DF99]">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FFC21A] text-[#0B2A5B] inline-block mb-3">PPDB Online</span>
                <h4 class="font-serif font-bold text-lg text-[#0B2A5B] mb-2">Informasi PPDB Sekolah</h4>
                <p class="text-xs text-slate-700 leading-relaxed mb-5">
                    Penerimaan Peserta Didik Baru (PPDB) SDN 2 Karangsari dilaksanakan secara transparan dan bebas biaya pendaftaran.
                </p>
                <div class="space-y-2.5">
                    <a href="{{ route('public.ppdb.landing') }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white py-2.5 rounded-lg font-semibold text-xs transition-colors">
                        <span>Informasi PPDB Online</span>
                    </a>
                    <a href="{{ route('public.contact.index') }}" class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-[#EEF4FF] text-[#1E56B8] py-2.5 rounded-lg font-semibold text-xs transition-colors border border-[#1E56B8]">
                        <span>Hubungi Sekolah</span>
                    </a>
                </div>
            </div>

            <div class="p-5 rounded-xl bg-[#EEF4FF] border border-blue-100">
                <h5 class="font-bold text-xs text-[#0B2A5B] uppercase tracking-wider mb-1.5">Akuntabilitas Sekolah</h5>
                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                    SDN 2 Karangsari berkomitmen bebas biaya SPP dan transparan dalam pengelolaan dana BOS.
                </p>
                <a href="{{ route('public.finances.index') }}" class="text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] transition-colors inline-flex items-center gap-1">
                    <span>Lihat Laporan Keuangan</span>
                    <i class="fas fa-chevron-right text-[9px]"></i>
                </a>
            </div>

        </div>

    </div>
</div>
@endsection
