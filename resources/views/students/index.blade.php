@extends('layouts.app')

@section('title', 'Daftar Siswa Aktif - SDN 2 Karangsari')

@section('content')
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'Direktori'],
            ['label' => 'Daftar Siswa'],
        ]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-sky-200">
                <span class="h-2 w-2 rounded-full bg-sky-400 animate-pulse"></span>
                Peserta Didik
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Daftar Siswa
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Pilih rombel / kelas untuk melihat daftar peserta didik aktif SDN 2 Karangsari.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ activeTab: {{ $classes->first()?->id ?? 1 }} }">
    @if($classes->count())
        <div class="flex items-center gap-2 overflow-x-auto pb-4 mb-8 scrollbar-thin">
            @foreach($classes as $class)
                <button
                    type="button"
                    @click="activeTab = {{ $class->id }}"
                    :class="activeTab === {{ $class->id }}
                        ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-md shadow-sky-500/25 border-transparent font-bold'
                        : 'bg-white text-slate-600 hover:bg-slate-50 border-slate-200/80 font-semibold'"
                    class="px-5 py-2.5 rounded-2xl text-sm border whitespace-nowrap transition-all duration-300 flex items-center gap-2 flex-shrink-0 cursor-pointer">
                    <i class="fas fa-chalkboard text-xs" :class="activeTab === {{ $class->id }} ? 'text-white' : 'text-sky-500'"></i>
                    <span>{{ $class->name }}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full"
                          :class="activeTab === {{ $class->id }} ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'">
                        {{ $class->students->count() }}
                    </span>
                </button>
            @endforeach
        </div>

        <div>
            @foreach($classes as $class)
                <div x-show="activeTab === {{ $class->id }}" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm">
                        <div class="p-6 sm:p-7 border-b border-slate-100 bg-gradient-to-r from-sky-50/70 via-white to-blue-50/40 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5">
                                <div class="h-11 w-11 rounded-2xl bg-sky-500 text-white flex items-center justify-center text-lg shadow-md shadow-sky-500/20">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h2 class="font-black text-slate-900 text-lg sm:text-xl">{{ $class->name }}</h2>
                                    @if($class->academic_year)
                                        <p class="text-xs text-slate-400 font-medium">Tahun Ajaran {{ $class->academic_year }}</p>
                                    @endif
                                </div>
                            </div>
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-sky-100 text-sky-700 border border-sky-200">
                                Total: {{ $class->students->count() }} Siswa
                            </span>
                        </div>

                        @if($class->students->count())
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm">
                                    <thead>
                                        <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                            <th class="px-6 py-4 w-16 text-center">No</th>
                                            <th class="px-6 py-4">Nama Siswa</th>
                                            <th class="px-6 py-4">Jenis Kelamin</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-slate-700">
                                        @foreach($class->students as $i => $student)
                                            <tr class="hover:bg-slate-50/70 transition">
                                                <td class="px-6 py-4 text-center font-bold text-slate-400 text-xs">{{ $i + 1 }}</td>
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-9 h-9 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0 border border-slate-200/60">
                                                            @if($student->photo)
                                                                <img src="{{ asset('storage/' . $student->photo) }}" alt="" class="w-full h-full object-cover">
                                                            @else
                                                                <div class="w-full h-full flex items-center justify-center bg-sky-50 text-sky-500 text-xs">
                                                                    <i class="fas fa-user"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <span class="font-bold text-slate-900">{{ $student->name }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 text-xs">
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md font-semibold {{ $student->gender === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-pink-50 text-pink-700' }}">
                                                        {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-12 text-center text-slate-400">
                                <i class="fas fa-user-slash text-3xl mb-2 text-slate-300"></i>
                                <p class="text-sm font-medium">Belum ada siswa yang terdaftar di rombel ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm" data-aos="fade-up">
            <div class="h-20 w-20 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Data Siswa Belum Tersedia</h3>
            <p class="text-slate-400 text-sm mt-1">Daftar kelas dan rombongan belajar akan diperbarui segera.</p>
        </div>
    @endif
</div>
@endsection
