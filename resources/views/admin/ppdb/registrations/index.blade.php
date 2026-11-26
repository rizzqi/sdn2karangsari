@extends('layouts.admin')
@section('title', 'Data Pendaftar PPDB')
@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                <i class="fas fa-id-card-clip text-xs"></i> PPDB Online
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ $registrations->total() }} Pendaftar</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Data Pendaftar PPDB</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Pantau dan verifikasi berkas formulir calon siswa baru</p>
    </div>

    <div class="flex items-center gap-2.5">
        <a href="{{ route('admin.ppdb.export') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-600/20 transition">
            <i class="fas fa-file-excel text-xs"></i>
            <span>Export Rekap</span>
        </a>
        <a href="{{ route('admin.ppdb.dashboard') }}" class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
            <i class="fas fa-chart-pie text-xs"></i>
            <span>Statistik PPDB</span>
        </a>
    </div>
</div>

<!-- Filter Bar Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 shadow-sm">
    <form method="GET" action="{{ route('admin.ppdb.registrations.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <i class="fas fa-search text-xs"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor registrasi atau nama calon siswa..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition placeholder:text-slate-400">
        </div>

        <div class="lg:w-48">
            <select name="wave_id" class="w-full py-2.5 pl-3 pr-8 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition font-medium text-slate-700">
                <option value="">Semua Gelombang</option>
                @foreach($waves ?? [] as $wave)
                    <option value="{{ $wave->id }}" {{ request('wave_id') == $wave->id ? 'selected' : '' }}>{{ $wave->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="lg:w-48">
            <select name="status" class="w-full py-2.5 pl-3 pr-8 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition font-medium text-slate-700">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Terkirim</option>
                <option value="document_review" {{ request('status') === 'document_review' ? 'selected' : '' }}>Review Dokumen</option>
                <option value="document_revision" {{ request('status') === 'document_revision' ? 'selected' : '' }}>Revisi Dokumen</option>
                <option value="scheduled_test" {{ request('status') === 'scheduled_test' ? 'selected' : '' }}>Dijadwalkan Tes</option>
                <option value="passed_test" {{ request('status') === 'passed_test' ? 'selected' : '' }}>Lulus Tes</option>
                <option value="failed_test" {{ request('status') === 'failed_test' ? 'selected' : '' }}>Tidak Lulus Tes</option>
                <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Diterima</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 lg:flex-initial inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-sm">
                <i class="fas fa-filter text-[11px]"></i>
                <span>Filter</span>
            </button>
            @if(request('search') || request('wave_id') || request('status'))
                <a href="{{ route('admin.ppdb.registrations.index') }}" class="inline-flex items-center justify-center h-9 w-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Reset Filter">
                    <i class="fas fa-rotate-left text-xs"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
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
                @forelse($registrations ?? [] as $registration)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4 font-mono font-bold text-sky-600 text-xs">
                        {{ $registration->registration_number }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ $registration->full_name }}</div>
                        <div class="text-[11px] text-slate-400 font-medium">Asal: {{ $registration->previous_school ?: '-' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                            {{ $registration->wave->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs">
                        @php
                            $statusColors = [
                                'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                                'submitted' => 'bg-sky-50 text-sky-700 border-sky-200',
                                'document_review' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'document_revision' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'scheduled_test' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'passed_test' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'failed_test' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'accepted' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'rejected' => 'bg-rose-100 text-rose-800 border-rose-200',
                            ];
                        @endphp
                        <span class="inline-block px-3 py-1 text-[11px] font-bold rounded-full border {{ $statusColors[$registration->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                            {{ $registration->statusLabel() }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-500 font-medium">
                        {{ $registration->created_at->format('d M Y, H:i') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.ppdb.registrations.show', $registration) }}" class="inline-flex items-center justify-center h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white transition duration-200 shadow-sm" title="Lihat Detail Formulir & Verifikasi">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="h-16 w-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-id-card-clip"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada data pendaftar</h4>
                        <p class="text-xs text-slate-400 mt-1">Belum ada calon peserta didik yang terdaftar dengan filter ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $registrations->links() }}
</div>

@endsection
