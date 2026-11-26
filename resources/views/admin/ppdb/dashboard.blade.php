@extends('layouts.admin')
@section('title', 'Dashboard PPDB Online')
@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-8">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                <i class="fas fa-chart-line text-xs"></i> Monitoring PPDB
            </span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Rekap Penerimaan Peserta Didik Baru</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Pantau statistik pendaftaran, kuota daya tampung, dan status verifikasi berkas</p>
    </div>
    <div class="flex items-center flex-wrap gap-2.5">
        <a href="{{ route('admin.ppdb.export') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 hover:scale-[1.02] transition-all">
            <i class="fas fa-file-excel text-xs"></i>
            <span>Export Rekap Excel</span>
        </a>
        <a href="{{ route('admin.ppdb.waves.index') }}" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-sm">
            <i class="fas fa-layer-group text-xs text-sky-400"></i>
            <span>Kelola Gelombang</span>
        </a>
    </div>
</div>

<!-- Stats Bento Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition duration-200 group flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider block">Total Pendaftar</span>
                <p class="text-3xl font-black text-slate-900 mt-1.5">{{ number_format($totalRegistrations ?? 0) }}</p>
                <span class="text-xs font-bold text-sky-600 mt-2 block flex items-center gap-1">
                    <i class="fas fa-users text-[10px]"></i> Semua Gelombang
                </span>
            </div>
            <div class="h-14 w-14 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-2xl group-hover:scale-110 transition shadow-xs">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition duration-200 group flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider block">Perlu Verifikasi</span>
                <p class="text-3xl font-black text-amber-600 mt-1.5">{{ number_format($statusCounts->get('submitted', 0)) }}</p>
                <span class="text-xs font-bold text-amber-600 mt-2 block flex items-center gap-1">
                    <i class="fas fa-clock text-[10px]"></i> Menunggu Konfirmasi
                </span>
            </div>
            <div class="h-14 w-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl group-hover:scale-110 transition shadow-xs">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition duration-200 group flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider block">Siswa Diterima</span>
                <p class="text-3xl font-black text-emerald-600 mt-1.5">{{ number_format($statusCounts->get('accepted', 0)) }}</p>
                <span class="text-xs font-bold text-emerald-600 mt-2 block flex items-center gap-1">
                    <i class="fas fa-check-circle text-[10px]"></i> Lolos Seleksi
                </span>
            </div>
            <div class="h-14 w-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:scale-110 transition shadow-xs">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md transition duration-200 group flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider block">Ditolak / Gugur</span>
                <p class="text-3xl font-black text-rose-600 mt-1.5">{{ number_format($statusCounts->get('rejected', 0)) }}</p>
                <span class="text-xs font-bold text-rose-600 mt-2 block flex items-center gap-1">
                    <i class="fas fa-times-circle text-[10px]"></i> Tidak Memenuhi Syarat
                </span>
            </div>
            <div class="h-14 w-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl group-hover:scale-110 transition shadow-xs">
                <i class="fas fa-times-circle"></i>
            </div>
        </div>
    </div>
</div>

<!-- Table Pendaftar Terbaru -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
    <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-black text-slate-900 leading-tight">Pendaftaran Terbaru</h3>
            <p class="text-slate-400 text-xs mt-0.5">Daftar calon siswa yang masuk dalam antrean seleksi</p>
        </div>
        <a href="{{ route('admin.ppdb.registrations.index') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-sky-50 hover:text-sky-600 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl transition">
            <span>Buka Semua Data Pendaftar</span>
            <i class="fas fa-arrow-right text-[10px]"></i>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4 font-mono">No. Registrasi</th>
                    <th class="px-6 py-4">Nama Calon Siswa</th>
                    <th class="px-6 py-4">Gelombang</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Tanggal Daftar</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($recentRegistrations ?? [] as $registration)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4 font-mono font-bold text-sky-600 text-xs">
                        <span class="bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-100">
                            {{ $registration->registration_number }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center font-black text-xs border border-slate-200 flex-shrink-0">
                                {{ strtoupper(substr($registration->full_name, 0, 2)) }}
                            </div>
                            <span class="font-bold text-slate-900">{{ $registration->full_name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-500 font-medium">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold border border-slate-200/60">
                            {{ $registration->wave->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs">
                        @php
                            $colorMap = [
                                'draft' => 'bg-slate-100 text-slate-600 border-slate-200',
                                'submitted' => 'bg-sky-50 text-sky-700 border-sky-200',
                                'document_review' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'document_revision' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'scheduled_test' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'passed_test' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'failed_test' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'accepted' => 'bg-emerald-100 text-emerald-800 border-emerald-300 font-bold',
                                'rejected' => 'bg-rose-100 text-rose-800 border-rose-300 font-bold',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full border {{ $colorMap[$registration->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                            <span>{{ $registration->statusLabel() }}</span>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-400">{{ $registration->created_at->translatedFormat('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.ppdb.registrations.show', $registration) }}" class="inline-flex items-center justify-center h-8 w-8 rounded-xl bg-slate-100 hover:bg-sky-500 hover:text-white text-slate-600 transition shadow-xs" title="Lihat Detail & Verifikasi">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-14 text-center text-slate-400">
                        <i class="fas fa-folder-open text-3xl mb-2 block text-slate-300"></i>
                        Belum ada data pendaftaran PPDB terbaru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection


