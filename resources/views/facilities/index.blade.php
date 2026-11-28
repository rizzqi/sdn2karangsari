@extends('layouts.app')

@section('title', 'Fasilitas & Sarana - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Fasilitas Sekolah"
    eyebrow="Sarana &amp; Prasarana"
    subtitle="Infrastruktur dan sarana prasarana untuk mendukung ekosistem belajar yang nyaman dan kondusif."
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => route('public.profile')],
        ['label' => 'Fasilitas Sekolah'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    @if($facilities->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($facilities as $facility)
                <div class="group bg-white rounded-2xl border border-blue-100 overflow-hidden card-hover flex flex-col justify-between shadow-[0_10px_28px_-14px_rgba(11,42,91,0.12)]">
                    <div>
                        <div class="aspect-[16/10] bg-slate-100 overflow-hidden img-zoom">
                            @if($facility->image)
                                <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-3xl">
                                    <i class="fas fa-building"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-5">
                            <h3 class="font-serif font-bold text-[#0B2A5B] text-lg leading-snug">
                                {{ $facility->name }}
                            </h3>
                            @if($facility->description)
                                <p class="text-slate-600 text-sm leading-relaxed mt-2">
                                    {{ $facility->description }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
            <i class="fas fa-building text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Data Fasilitas Belum Ditambahkan</h3>
            <p class="text-slate-500 text-sm mt-1">Data sarana prasarana sekolah akan segera diperbarui.</p>
        </div>
    @endif
</div>
@endsection
