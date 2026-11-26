@extends('layouts.app')

@section('title', 'Pengumuman & Informasi Resmi - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Informasi'],
            ['label' => 'Pengumuman Sekolah'],
        ]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-rose-300">
                <span class="h-2 w-2 rounded-full bg-rose-400 animate-pulse"></span>
                Pemberitahuan Resmi
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Pengumuman Sekolah
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Informasi penting, surat edaran resmi, dan jadwal kegiatan penting SDN 2 Karangsari.
            </p>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    @if($announcements->count())
        <div class="space-y-6">
            @foreach($announcements as $i => $announcement)
                <div class="card-hover group bg-white rounded-3xl border border-slate-100 p-7 sm:p-8 shadow-sm" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                    <div class="flex items-start gap-5">
                        <div class="h-12 w-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-3 flex-wrap mb-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600 bg-rose-50 px-3 py-1 rounded-full border border-rose-100">
                                    <i class="far fa-calendar-alt mr-1"></i> {{ $announcement->published_at ? $announcement->published_at->format('d M Y') : '-' }}
                                </span>
                                @if($announcement->expired_at)
                                    <span class="text-xs text-amber-600 font-semibold bg-amber-50 px-3 py-1 rounded-full border border-amber-100">
                                        <i class="far fa-clock mr-1"></i> Berakhir: {{ $announcement->expired_at->format('d M Y') }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-xl font-black text-slate-900 leading-snug group-hover:text-rose-600 transition mb-3">
                                {{ $announcement->title }}
                            </h2>

                            <div class="prose prose-slate max-w-none text-slate-600 text-sm leading-relaxed mb-6">
                                {!! $announcement->content !!}
                            </div>

                            @if($announcement->attachment_file)
                                <div class="pt-4 border-t border-slate-100">
                                    <a href="{{ asset('storage/' . $announcement->attachment_file) }}" target="_blank" class="inline-flex items-center gap-2 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold px-4 py-2.5 rounded-xl transition">
                                        <i class="fas fa-paperclip"></i>
                                        <span>Unduh Berkas Lampiran</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $announcements->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fas fa-bullhorn"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Tidak Ada Pengumuman Aktif</h3>
            <p class="text-slate-400 text-sm mt-1">Saat ini belum ada surat edaran atau pengumuman penting yang dipublikasikan.</p>
        </div>
    @endif
</div>
@endsection
