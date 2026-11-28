@extends('layouts.app')

@section('title', 'Daftar Siswa Aktif - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Daftar Siswa"
    eyebrow="Direktori Peserta Didik"
    subtitle="Pilih rombel atau kelas untuk melihat daftar peserta didik aktif SDN 2 Karangsari."
    :breadcrumbs="[
        ['label' => 'Direktori'],
        ['label' => 'Daftar Siswa'],
    ]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16" x-data="{ activeTab: {{ $classes->first()?->id ?? 1 }} }">
    @if($classes->count())
        <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-6">
            @foreach($classes as $class)
                <button
                    type="button"
                    @click="activeTab = {{ $class->id }}"
                    :class="activeTab === {{ $class->id }}
                        ? 'bg-[#0B2A5B] text-white border-[#0B2A5B] font-semibold'
                        : 'bg-white text-[#0B2A5B] hover:bg-[#EEF4FF] border-blue-200 font-medium'"
                    class="px-4 py-2 rounded-lg text-sm border whitespace-nowrap transition-colors flex items-center gap-2 flex-shrink-0 cursor-pointer">
                    <span>{{ $class->name }}</span>
                    <span class="text-xs px-1.5 py-0.5 rounded"
                          :class="activeTab === {{ $class->id }} ? 'bg-white/20 text-white' : 'bg-[#EEF4FF] text-[#1E56B8]'">
                        {{ $class->students->count() }}
                    </span>
                </button>
            @endforeach
        </div>

        <div>
            @foreach($classes as $class)
                <div x-show="activeTab === {{ $class->id }}" x-cloak>
                    <div class="bg-white rounded-xl border border-blue-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-blue-100 flex flex-wrap items-center justify-between gap-3 bg-[#EEF4FF]">
                            <div>
                                <h2 class="font-serif font-bold text-[#0B2A5B] text-lg">{{ $class->name }}</h2>
                                @if($class->academic_year)
                                    <p class="text-xs text-slate-600">Tahun Ajaran {{ $class->academic_year }}</p>
                                @endif
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white border border-blue-200 text-[#0B2A5B]">
                                Total: {{ $class->students->count() }} Siswa
                            </span>
                        </div>

                        @if($class->students->count())
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm">
                                    <thead>
                                        <tr class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-blue-100">
                                            <th class="px-6 py-3.5 w-16 text-center">No</th>
                                            <th class="px-6 py-3.5">Nama Siswa</th>
                                            <th class="px-6 py-3.5">Jenis Kelamin</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-slate-700">
                                        @foreach($class->students as $i => $student)
                                            <tr class="hover:bg-[#EEF4FF]/50 transition-colors">
                                                <td class="px-6 py-3.5 text-center font-semibold text-slate-400 text-xs">{{ $i + 1 }}</td>
                                                <td class="px-6 py-3.5">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-8 h-8 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0 border border-blue-100">
                                                            @if($student->photo)
                                                                <img src="{{ asset('storage/' . $student->photo) }}" alt="" class="w-full h-full object-cover">
                                                            @else
                                                                <div class="w-full h-full flex items-center justify-center bg-[#EEF4FF] text-[#1E56B8] text-xs">
                                                                    <i class="fas fa-user"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <span class="font-semibold text-[#0B2A5B]">{{ $student->name }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-3.5 text-xs">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold {{ $student->gender === 'L' ? 'bg-[#EEF4FF] text-[#0B2A5B]' : 'bg-[#FFF9E6] text-[#0B2A5B]' }}">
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
                                <i class="fas fa-user-slash text-2xl mb-2 text-slate-300"></i>
                                <p class="text-sm font-medium">Belum ada siswa yang terdaftar di rombel ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl p-12 text-center border border-blue-100">
            <i class="fas fa-user-graduate text-slate-300 text-3xl mb-3"></i>
            <h3 class="font-serif text-lg font-bold text-[#0B2A5B]">Data Siswa Belum Tersedia</h3>
            <p class="text-slate-500 text-sm mt-1">Daftar kelas dan rombongan belajar akan diperbarui segera.</p>
        </div>
    @endif
</div>
@endsection
