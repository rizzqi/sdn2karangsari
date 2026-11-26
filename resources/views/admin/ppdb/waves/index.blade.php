@extends('layouts.admin')
@section('title', 'Gelombang Seleksi PPDB')
@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                <i class="fas fa-layer-group text-xs"></i> Periode Pendaftaran
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ count($waves ?? []) }} Gelombang</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Gelombang Penerimaan Siswa (PPDB)</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Atur jadwal pendaftaran, kuota daya tampung, dan status buka/tutup gelombang</p>
    </div>
    
    <div class="flex items-center gap-2.5">
        <a href="{{ route('admin.ppdb.dashboard') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition">
            <i class="fas fa-chart-line text-xs"></i>
            <span>Dashboard PPDB</span>
        </a>
        <a href="{{ route('admin.ppdb.waves.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 hover:scale-[1.02] transition-all">
            <i class="fas fa-plus text-xs"></i>
            <span>Tambah Gelombang</span>
        </a>
    </div>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Nama Gelombang</th>
                    <th class="px-6 py-4">Daya Tampung / Kuota</th>
                    <th class="px-6 py-4">Periode Pendaftaran</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($waves ?? [] as $wave)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-black shadow-xs flex-shrink-0">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 block hover:text-emerald-600 transition">{{ $wave->name }}</span>
                                <span class="text-[11px] text-slate-400">Total Pendaftar: {{ $wave->registrations->count() }} calon siswa</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs font-semibold text-slate-700">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-slate-100 text-slate-700 border border-slate-200/60 font-mono font-bold">
                            <i class="fas fa-users text-sky-500 text-[10px]"></i>
                            <span>{{ $wave->quota_total }} Siswa</span>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-600">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-slate-800">{{ $wave->start_date?->translatedFormat('d M Y') ?? '-' }}</span>
                            <span class="text-slate-400">s/d</span>
                            <span class="font-semibold text-slate-800">{{ $wave->end_date?->translatedFormat('d M Y') ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full {{ $wave->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $wave->is_active ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
                            <span>{{ $wave->is_active ? 'Dibuka (Aktif)' : 'Ditutup (Nonaktif)' }}</span>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.ppdb.waves.edit', $wave) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Edit Gelombang">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.ppdb.waves.destroy', $wave) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus gelombang PPDB ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Hapus Gelombang">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-14 text-center text-slate-400">
                        <div class="h-14 w-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada gelombang pendaftaran</h4>
                        <p class="text-xs text-slate-400 mt-1">Buat gelombang pendaftaran PPDB untuk memulai penerimaan calon siswa baru.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.ppdb.waves.create') }}" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
                                <i class="fas fa-plus"></i> Tambah Gelombang Baru
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
