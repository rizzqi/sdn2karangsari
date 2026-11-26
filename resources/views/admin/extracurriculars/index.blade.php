@extends('layouts.admin')
@section('title', 'Manajemen Ekstrakurikuler')
@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-violet-50 text-violet-700 border border-violet-200/60">
                <i class="fas fa-people-group text-xs"></i> Pengembangan Minat & Bakat
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ $extracurriculars->total() }} Ekstrakurikuler</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Ekstrakurikuler Sekolah</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola kegiatan pengembangan bakat seperti Pramuka, Seni Tari, Olahraga, dan Drumband</p>
    </div>
    
    <a href="{{ route('admin.extracurriculars.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-violet-500/20 hover:scale-[1.02] transition-all">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Ekskul</span>
    </a>
</div>

<!-- Search Bar Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 shadow-sm">
    <form method="GET" action="{{ route('admin.extracurriculars.index') }}" class="flex items-center gap-3 max-w-lg w-full">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <i class="fas fa-search text-xs"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama ekskul atau nama pembina..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 transition-all placeholder:text-slate-400">
        </div>
        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-sm">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('admin.extracurriculars.index') }}" class="inline-flex items-center justify-center h-9 w-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Reset Pencarian">
                <i class="fas fa-rotate-left text-xs"></i>
            </a>
        @endif
    </form>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Ekstrakurikuler</th>
                    <th class="px-6 py-4">Jadwal Latihan</th>
                    <th class="px-6 py-4">Pembina / Pelatih</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($extracurriculars ?? [] as $eks)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0 shadow-xs">
                                @if($eks->image)
                                    <img src="{{ asset('storage/' . $eks->image) }}" alt="{{ $eks->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-violet-50 text-violet-600 flex items-center justify-center text-sm">
                                        <i class="fas fa-medal"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 block hover:text-violet-600 transition">{{ $eks->name }}</span>
                                @if($eks->description)
                                    <p class="text-xs text-slate-400 mt-0.5 line-clamp-1 max-w-xs">{{ $eks->description }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs font-semibold text-slate-700">
                        <div class="flex items-center gap-1.5 text-slate-600">
                            <i class="fas fa-calendar-week text-violet-500 text-xs"></i>
                            <span>{{ $eks->schedule ?? 'Belum dijadwalkan' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-700">
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-user-tie text-slate-400 text-xs"></i>
                            <span>{{ $eks->coach ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full {{ $eks->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $eks->is_published ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <span>{{ $eks->is_published ? 'Aktif' : 'Draft' }}</span>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.extracurriculars.edit', $eks) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Edit Ekskul">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.extracurriculars.destroy', $eks) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus ekstrakurikuler ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Hapus Ekskul">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-14 text-center text-slate-400">
                        <div class="h-14 w-14 rounded-2xl bg-violet-50 text-violet-500 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-people-group"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada data ekstrakurikuler</h4>
                        <p class="text-xs text-slate-400 mt-1">Tambahkan informasi kegiatan ekskul untuk siswa.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.extracurriculars.create') }}" class="inline-flex items-center gap-1.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
                                <i class="fas fa-plus"></i> Tambah Ekskul Baru
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $extracurriculars->links() }}
</div>

@endsection
