@extends('layouts.app')

@section('title', 'Kurikulum & Program Belajar - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Kurikulum Sekolah"
    eyebrow="Struktur Pembelajaran"
    subtitle="Penerapan Kurikulum Merdeka yang berpusat pada minat, bakat, serta penguatan Profil Pelajar Pancasila."
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Kurikulum Sekolah'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    @if($curriculums->count())
        <div class="grid sm:grid-cols-2 gap-6">
            @foreach($curriculums as $curriculum)
                <a href="{{ route('public.curriculums.show', $curriculum->slug) }}" class="group bg-white rounded-xl border border-blue-100 p-6 card-hover flex flex-col justify-between">
                    <div>
                        <span class="block w-7 h-1 bg-[#FFC21A] rounded-full mb-3"></span>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] block mb-1.5">Kurikulum</span>
                        <h3 class="font-serif text-lg font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors leading-snug mb-2">
                            {{ $curriculum->name }}
                        </h3>
                        @if($curriculum->description)
                            <p class="text-slate-600 text-sm leading-relaxed line-clamp-3">
                                {{ $curriculum->description }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-[#1E56B8]">
                        <span>Pelajari Struktur Kurikulum</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
            <i class="fas fa-book text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Data Kurikulum Belum Ditambahkan</h3>
            <p class="text-slate-500 text-sm mt-1">Struktur kurikulum akan segera diperbarui oleh pihak sekolah.</p>
        </div>
    @endif
</div>
@endsection
