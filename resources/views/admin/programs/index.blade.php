@extends('layouts.admin')
@section('title', 'Manajemen Program Sekolah')
@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200/60">
                <i class="fas fa-chalkboard-user text-xs"></i> Program & Pembiasaan
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ $programs->total() }} Program</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Program Sekolah</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola program unggulan, pembiasaan karakter, dan inovasi pendidikan sekolah</p>
    </div>
    
    <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-700 hover:to-blue-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-sky-500/20 hover:scale-[1.02] transition-all">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Program</span>
    </a>
</div>

<!-- Search & Filter Bar Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 shadow-sm">
    <form method="GET" action="{{ route('admin.programs.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <div class="flex flex-1 items-center gap-3">
            <div class="relative flex-1 max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fas fa-search text-xs"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau rincian program..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all placeholder:text-slate-400">
            </div>

            <select name="category" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs font-bold text-slate-700 focus:bg-white focus:border-sky-500 transition">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-sm">
                Filter
            </button>
        </div>

        @if(request('search') || request('category'))
            <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                <i class="fas fa-rotate-left text-[11px]"></i> Reset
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
                    <th class="px-6 py-4">Nama Program</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Sasaran / Waktu</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Urutan</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($programs ?? [] as $program)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                                <i class="fas fa-chalkboard-user"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm hover:text-sky-600 transition">{{ $program->name }}</h4>
                                @if($program->description)
                                    <p class="text-xs text-slate-400 mt-0.5 line-clamp-1 max-w-md">{{ $program->description }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs font-semibold">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-800">
                            {{ $program->category }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-500">
                        @if($program->target_audience)
                            <div class="font-medium text-slate-700 truncate max-w-[180px]"><i class="fas fa-users text-[10px] text-slate-400 mr-1"></i>{{ $program->target_audience }}</div>
                        @endif
                        @if($program->schedule_info)
                            <div class="text-[11px] text-slate-400 truncate max-w-[180px] mt-0.5"><i class="far fa-clock text-[10px] text-slate-400 mr-1"></i>{{ $program->schedule_info }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-xs">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full {{ $program->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $program->is_published ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <span>{{ $program->is_published ? 'Diterbitkan' : 'Draft' }}</span>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                            #{{ $program->sort_order }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('public.programs.show', $program->slug) }}" target="_blank" class="h-8 w-8 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center justify-center transition duration-200" title="Pratinjau Publik">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <a href="{{ route('admin.programs.edit', $program) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200" title="Edit Program">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" class="inline" onsubmit="return confirmDelete(event, 'Hapus program sekolah ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200" title="Hapus Program">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-14 text-center text-slate-400">
                        <div class="h-14 w-14 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-chalkboard-user"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada program sekolah</h4>
                        <p class="text-xs text-slate-400 mt-1">Tambahkan program unggulan atau pembiasaan karakter sekolah Anda.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center gap-1.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
                                <i class="fas fa-plus"></i> Tambah Program Baru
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
    {{ $programs->links() }}
</div>

@endsection
