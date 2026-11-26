@extends('layouts.admin')
@section('title', 'Manajemen Halaman Informasi')
@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                <i class="fas fa-file-alt text-xs"></i> Konten Statis
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ $pages->total() }} Halaman</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Halaman Informasi</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola halaman profil, sambutan, tata tertib, dan informasi khusus lainnya</p>
    </div>
    
    <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-amber-500/20 hover:scale-[1.02] transition-all">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Halaman</span>
    </a>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Judul Halaman</th>
                    <th class="px-6 py-4">Tautan URL (Slug)</th>
                    <th class="px-6 py-4">Terakhir Diperbarui</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($pages ?? [] as $page)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                <i class="fas fa-file-lines"></i>
                            </div>
                            <span class="font-bold text-slate-900 hover:text-amber-600 transition">{{ $page->title }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs font-mono">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold border border-slate-200/60">
                            /halaman/{{ $page->slug }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-500 font-medium">
                        {{ $page->updated_at->translatedFormat('d M Y, H:i') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Edit Halaman">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus halaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Hapus Halaman">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-14 text-center text-slate-400">
                        <div class="h-14 w-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada data halaman</h4>
                        <p class="text-xs text-slate-400 mt-1">Buat halaman informasi atau profil khusus untuk website.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
                                <i class="fas fa-plus"></i> Tambah Halaman Baru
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
    {{ $pages->links() }}
</div>

@endsection
