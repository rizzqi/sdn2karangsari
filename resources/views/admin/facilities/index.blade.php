@extends('layouts.admin')
@section('title', 'Manajemen Fasilitas & Sarana')
@section('content')

@include('admin.partials.content-tabs')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                <i class="fas fa-building text-xs"></i> Sarana & Prasarana
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ count($facilities ?? []) }} Fasilitas</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Sarana & Fasilitas Sekolah</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola dokumentasi gedung, laboratorium, perpustakaan, dan fasilitas penunjang</p>
    </div>
    
    <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-amber-500/20 hover:scale-[1.02] transition-all">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Fasilitas</span>
    </a>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Fasilitas & Gambar</th>
                    <th class="px-6 py-4">Keterangan</th>
                    <th class="px-6 py-4 text-center">Urutan Tampil</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($facilities ?? [] as $facility)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-14 h-11 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0 shadow-xs">
                                @if($facility->image)
                                    <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                                        <i class="fas fa-building"></i>
                                    </div>
                                @endif
                            </div>
                            <span class="font-bold text-slate-900 block hover:text-amber-600 transition">{{ $facility->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-500 max-w-sm">
                        <span class="line-clamp-2">{{ $facility->description ?: 'Tidak ada deskripsi tambahan.' }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                            #{{ $facility->sort_order }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.facilities.edit', $facility) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Edit Fasilitas">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus fasilitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Hapus Fasilitas">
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
                            <i class="fas fa-building"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada data fasilitas</h4>
                        <p class="text-xs text-slate-400 mt-1">Tambahkan informasi sarana gedung atau perlengkapan sekolah.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
                                <i class="fas fa-plus"></i> Tambah Fasilitas Baru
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
