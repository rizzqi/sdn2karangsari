@extends('layouts.app')

@section('title', 'Guru & Tenaga Kependidikan - SDN 2 Karangsari')

@section('content')
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Direktori'],
            ['label' => 'Guru & Staf'],
        ]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-emerald-300">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Pendidik Profesional
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Guru & Staf
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Tenaga pendidik dan kependidikan yang berdedikasi tinggi membimbing putra-putri meraih potensi terbaiknya.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    @if($teachers->count())
        <div class="flex items-center justify-between mb-10" data-aos="fade-up">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shadow-sm">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div>
                    <h2 class="font-black text-slate-900 text-xl">Daftar Pendidik</h2>
                    <p class="text-xs text-slate-400">Total {{ $teachers->count() }} Pendidik & Tenaga Kependidikan Aktif</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($teachers as $i => $teacher)
                @php $pos = $teacher->position ?: $teacher->subject; @endphp
                <div class="card-hover group bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 80 }}">
                    <div>
                        <div class="aspect-square bg-slate-100 overflow-hidden img-zoom relative">
                            @if($teacher->photo)
                                <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center text-white text-5xl">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 text-center">
                            <h3 class="font-black text-slate-900 text-base group-hover:text-emerald-600 transition leading-snug">
                                {{ $teacher->name }}
                            </h3>
                            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/80 max-w-full truncate">
                                {{ $pos ?: 'Tenaga Pendidik' }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Data Pendidik Belum Tersedia</h3>
            <p class="text-slate-400 text-sm mt-1">Data guru dan staf pengajar sedang dalam proses pembaruan.</p>
        </div>
    @endif
</div>
@endsection
