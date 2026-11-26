@extends('layouts.admin')
@section('title', 'Manajemen Rombel & Kelas')
@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/60">
                <i class="fas fa-chalkboard text-xs"></i> Rombongan Belajar
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ $classes->total() }} Kelas</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Rombongan Belajar (Kelas)</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola data pembagian kelas, tingkat pendidikan, dan tahun ajaran aktif</p>
    </div>
    
    <a href="{{ route('admin.classes.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-sky-500/20 hover:scale-[1.02] transition-all">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Kelas Baru</span>
    </a>
</div>

<!-- Filter Bar -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 shadow-sm">
    <form method="GET" action="{{ route('admin.classes.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <i class="fas fa-search text-xs"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama rombel / kelas..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all placeholder:text-slate-400">
        </div>
        
        <div class="sm:w-48">
            <select name="grade" class="w-full py-2.5 pl-3 pr-8 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all font-medium text-slate-700">
                <option value="">Semua Tingkat</option>
                @for($i = 1; $i <= 6; $i++)
                    <option value="{{ $i }}" {{ request('grade') == $i ? 'selected' : '' }}>Kelas {{ $i }}</option>
                @endfor
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-sm">
                <i class="fas fa-filter text-[11px]"></i>
                <span>Filter</span>
            </button>
            @if(request('search') || request('grade'))
                <a href="{{ route('admin.classes.index') }}" class="inline-flex items-center justify-center h-9 w-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Reset Filter">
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
                    <th class="px-6 py-4">Nama Kelas</th>
                    <th class="px-6 py-4">Tingkat</th>
                    <th class="px-6 py-4">Tahun Ajaran</th>
                    <th class="px-6 py-4 text-center">Jumlah Siswa</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($classes ?? [] as $class)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center text-sm font-black shadow-md shadow-sky-500/20">
                                {{ $class->grade }}
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 block leading-tight">{{ $class->name }}</span>
                                <span class="text-[11px] text-slate-400">Rombel SDN 2 Karangsari</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                            Kelas {{ $class->grade }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs font-semibold text-slate-600">
                        {{ $class->academic_year ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.students.index', ['class_id' => $class->id]) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/60 transition" title="Lihat Siswa di Kelas Ini">
                            <i class="fas fa-users text-[10px]"></i>
                            <span>{{ $class->students_count }} Siswa</span>
                        </a>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[11px] font-bold rounded-full {{ $class->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $class->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $class->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.classes.edit', $class) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200 shadow-sm" title="Edit Kelas">
                                <i class="fas fa-pen-to-square text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus kelas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200 shadow-sm" title="Hapus Kelas">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="h-16 w-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-chalkboard"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada data rombel / kelas</h4>
                        <p class="text-xs text-slate-400 mt-1">Tambahkan data rombel pertama untuk mulai mengelola pembagian kelas.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.classes.create') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-sky-700">
                                <i class="fas fa-plus"></i> Tambah Kelas Baru
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $classes->links() }}
</div>

@endsection
