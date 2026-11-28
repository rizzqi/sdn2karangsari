@extends('layouts.app')

@section('title', 'Guru & Tenaga Kependidikan - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Guru &amp; Tenaga Kependidikan"
    eyebrow="Direktori Pendidik"
    subtitle="Tenaga pendidik dan kependidikan yang membimbing peserta didik di SDN 2 Karangsari."
    :breadcrumbs="[
        ['label' => 'Direktori'],
        ['label' => 'Guru & Staf'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    @if($teachers->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($teachers as $teacher)
                @php $pos = $teacher->position ?: $teacher->subject; @endphp
                <div class="group bg-white rounded-2xl border border-blue-100 overflow-hidden card-hover flex flex-col justify-between shadow-[0_10px_28px_-14px_rgba(11,42,91,0.12)]">
                    <div>
                        <div class="aspect-square bg-slate-100 overflow-hidden img-zoom">
                            @if($teacher->photo)
                                <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover object-top">
                            @else
                                <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-4xl">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-4 text-center">
                            <h3 class="font-serif font-bold text-[#0B2A5B] text-base leading-snug">
                                {{ $teacher->name }}
                            </h3>
                            <p class="mt-1 text-xs font-semibold text-[#1E56B8] truncate">
                                {{ $pos ?: 'Tenaga Pendidik' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
            <i class="fas fa-chalkboard-teacher text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Data Pendidik Belum Tersedia</h3>
            <p class="text-slate-500 text-sm mt-1">Data guru dan staf pengajar sedang dalam proses pembaruan.</p>
        </div>
    @endif
</div>
@endsection
