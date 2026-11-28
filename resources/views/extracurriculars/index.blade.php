@extends('layouts.app')

@section('title', 'Ekstrakurikuler - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Ekstrakurikuler"
    eyebrow="Pengembangan Diri"
    subtitle="Wadah penyaluran bakat, kreativitas, seni, dan olahraga bagi seluruh siswa SDN 2 Karangsari."
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Ekstrakurikuler'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    @if($extracurriculars->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($extracurriculars as $eks)
                <div class="group bg-white rounded-2xl border border-blue-100 overflow-hidden card-hover flex flex-col justify-between shadow-[0_10px_28px_-14px_rgba(11,42,91,0.12)]">
                    <div>
                        <div class="aspect-video bg-slate-100 overflow-hidden img-zoom">
                            @if($eks->image)
                                <img src="{{ asset('storage/' . $eks->image) }}" alt="{{ $eks->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-3xl">
                                    <i class="fas fa-shapes"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-5">
                            <h3 class="font-serif font-bold text-[#0B2A5B] text-lg mb-1.5">
                                {{ $eks->name }}
                            </h3>
                            @if($eks->description)
                                <p class="text-slate-600 text-sm leading-relaxed line-clamp-3">
                                    {{ $eks->description }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        @if($eks->schedule)
                            <span class="flex items-center gap-1.5 text-[#1E56B8] font-semibold"><i class="far fa-clock"></i> {{ $eks->schedule }}</span>
                        @else
                            <span>Jadwal berkala</span>
                        @endif

                        @if($eks->coach)
                            <span class="font-medium text-slate-700 truncate max-w-[140px]">{{ $eks->coach }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
            <i class="fas fa-people-group text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Belum Ada Data Ekstrakurikuler</h3>
            <p class="text-slate-500 text-sm mt-1">Kegiatan ekstrakurikuler akan ditambahkan segera.</p>
        </div>
    @endif
</div>
@endsection
