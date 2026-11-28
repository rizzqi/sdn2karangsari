@extends('layouts.app')

@section('title', 'Pengumuman & Informasi Resmi - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Pengumuman Sekolah"
    eyebrow="Pemberitahuan Resmi"
    subtitle="Informasi penting, surat edaran resmi, dan jadwal kegiatan SDN 2 Karangsari."
    :breadcrumbs="[
        ['label' => 'Informasi'],
        ['label' => 'Pengumuman Sekolah'],
    ]"
/>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    @if($announcements->count())
        <div class="space-y-5">
            @foreach($announcements as $announcement)
                <div class="bg-white rounded-xl border border-blue-100 p-6 card-hover">
                    <div class="flex items-center justify-between gap-3 flex-wrap mb-2.5">
                        <span class="text-xs font-semibold text-[#1E56B8]">
                            <i class="far fa-calendar-alt mr-1"></i> {{ $announcement->published_at ? $announcement->published_at->format('d M Y') : '-' }}
                        </span>
                        @if($announcement->expired_at)
                            <span class="text-xs text-[#0B2A5B] font-semibold bg-[#FFF9E6] border border-[#F3DF99] px-2.5 py-0.5 rounded-full">
                                Berakhir: {{ $announcement->expired_at->format('d M Y') }}
                            </span>
                        @endif
                    </div>

                    <h2 class="font-serif text-lg sm:text-xl font-bold text-[#0B2A5B] leading-snug mb-2.5">
                        {{ $announcement->title }}
                    </h2>

                    <div class="prose prose-slate max-w-none text-slate-600 text-sm leading-relaxed">
                        {!! $announcement->content !!}
                    </div>

                    @if($announcement->attachment_file)
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <a href="{{ asset('storage/' . $announcement->attachment_file) }}" target="_blank" class="inline-flex items-center gap-2 bg-[#EEF4FF] hover:bg-blue-100 text-[#0B2A5B] text-xs font-semibold px-3.5 py-2 rounded-lg transition-colors">
                                <i class="fas fa-paperclip text-[#1E56B8]"></i>
                                <span>Unduh Berkas Lampiran</span>
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $announcements->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
            <i class="fas fa-bullhorn text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Tidak Ada Pengumuman Aktif</h3>
            <p class="text-slate-500 text-sm mt-1">Saat ini belum ada surat edaran atau pengumuman penting yang dipublikasikan.</p>
        </div>
    @endif
</div>
@endsection
