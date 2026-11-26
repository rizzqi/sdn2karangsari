@extends('layouts.admin')
@section('title', 'Data Peserta Didik')
@section('content')

<!-- Header Section -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200/60">
                <i class="fas fa-user-graduate text-xs"></i> Kesiswaan
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ number_format($students->total()) }} Siswa</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Manajemen Peserta Didik</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola data siswa, NIS, rombongan belajar, dan import data massal</p>
    </div>
    
    <div class="flex items-center flex-wrap gap-2.5">
        @if($students->total() > 0)
            <form method="POST" action="{{ route('admin.students.destroyAll', ['class_id' => request('class_id')]) }}" onsubmit="return confirmDelete(event, '{{ request('class_id') ? 'PERINGATAN: Yakin ingin menghapus SELURUH siswa di kelas yang sedang dipilih ini? Tindakan ini tidak dapat dibatalkan!' : 'PERINGATAN: Yakin ingin MENGHAPUS SEMUA DATA SISWA di seluruh kelas? Tindakan ini tidak dapat dibatalkan!' }}', 'Peringatan Hapus Massal')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 transition shadow-sm">
                    <i class="fas fa-trash-alt text-xs"></i>
                    <span>{{ request('class_id') ? 'Kosongkan Kelas Ini' : 'Hapus Semua' }}</span>
                </button>
            </form>
        @endif
        <a href="{{ route('admin.students.import.form') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition">
            <i class="fa-solid fa-file-excel text-slate-500"></i>
            <span>Import Excel</span>
        </a>
        <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition">
            <i class="fas fa-plus text-[10px]"></i>
            <span>Tambah Siswa</span>
        </a>
    </div>
</div>

<!-- Filter & Search Bar Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 shadow-sm">
    <form method="GET" action="{{ route('admin.students.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <i class="fas fa-search text-xs"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa atau NIS..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all placeholder:text-slate-400">
        </div>
        
        <div class="sm:w-56">
            <select name="class_id" class="w-full py-2.5 pl-3 pr-8 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all font-medium text-slate-700">
                <option value="">Semua Rombel / Kelas</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>
                        {{ $cls->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-sm">
                <i class="fas fa-filter text-[11px]"></i>
                <span>Filter</span>
            </button>
            @if(request('search') || request('class_id'))
                <a href="{{ route('admin.students.index') }}" class="inline-flex items-center justify-center h-9 w-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Reset Filter">
                    <i class="fas fa-rotate-left text-xs"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Import Errors Notice if any -->
@if(session('import_errors'))
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 mb-6 shadow-sm">
        <div class="flex items-center gap-3 mb-3">
            <div class="h-8 w-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-xs"></i>
            </div>
            <h4 class="font-bold text-amber-900 text-sm">Catatan Import Siswa:</h4>
        </div>
        <div class="max-h-52 overflow-y-auto space-y-2 text-xs custom-scrollbar">
            @foreach(session('import_errors') as $err)
                <div class="bg-white/80 p-3 rounded-xl border border-amber-200/60">
                    <span class="font-bold text-slate-800">Baris {{ $err['row'] }} ({{ $err['name'] }}):</span>
                    <ul class="list-disc list-inside text-rose-600 mt-1 space-y-0.5 font-medium">
                        @foreach($err['errors'] as $msg)
                            <li>{{ $msg }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Students Table Card -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4 w-12 text-center">No</th>
                    <th class="px-6 py-4">Nama Siswa</th>
                    <th class="px-6 py-4 font-mono">NIS / NISN</th>
                    <th class="px-6 py-4">Rombel / Kelas</th>
                    <th class="px-6 py-4">Jenis Kelamin</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($students ?? [] as $index => $student)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4 text-center text-xs font-bold text-slate-400">
                        {{ ($students->currentPage() - 1) * $students->perPage() + $index + 1 }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0 shadow-sm">
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-sky-50 to-blue-100 text-sky-600 flex items-center justify-center font-black text-xs">
                                        {{ strtoupper(substr($student->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 block leading-tight hover:text-sky-600 transition">{{ $student->name }}</span>
                                @if($student->birth_date)
                                    <span class="text-[11px] text-slate-400 font-medium">Lahir: {{ $student->birth_date->format('d/m/Y') }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-mono text-xs font-bold text-slate-700">{{ $student->nis ?: '-' }}</div>
                        <div class="font-mono text-[11px] text-slate-400 mt-0.5">NISN: {{ $student->nisn ?: '-' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                            <i class="fas fa-chalkboard text-[10px] text-sky-500"></i>
                            {{ $student->classRoom->name ?? 'Belum Ada' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold {{ $student->gender === 'L' ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'bg-pink-50 text-pink-700 border border-pink-100' }}">
                            <i class="fas {{ $student->gender === 'L' ? 'fa-mars text-blue-500' : 'fa-venus text-pink-500' }} text-[11px]"></i>
                            {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[11px] font-bold rounded-full {{ $student->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $student->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.students.edit', $student) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200 shadow-sm" title="Edit Data Siswa">
                                <i class="fas fa-pen-to-square text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.students.destroy', $student) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus data siswa {{ addslashes($student->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200 shadow-sm" title="Hapus Siswa">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center">
                        <div class="h-16 w-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-user-slash"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Tidak ada data siswa</h4>
                        <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian atau tambah data baru.</p>
                        <div class="mt-4 flex items-center justify-center gap-3">
                            <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-sky-700">
                                <i class="fas fa-plus"></i> Tambah Siswa
                            </a>
                            <span class="text-slate-300">|</span>
                            <a href="{{ route('admin.students.import.form') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700">
                                <i class="fas fa-file-excel"></i> Import Dapodik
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
    {{ $students->links() }}
</div>

@endsection
