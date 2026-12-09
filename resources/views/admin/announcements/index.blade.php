@extends('layouts.admin')
@section('title', 'Manajemen Pengumuman')
@section('content')

@include('admin.partials.content-tabs')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/60">
                <i class="fas fa-bullhorn text-xs"></i> Publikasi & Edaran
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ $announcements->total() }} Pengumuman</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Daftar Pengumuman Sekolah</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola surat edaran resmi, jadwal kegiatan, dan informasi penting</p>
    </div>
    
    <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-rose-500 to-pink-600 hover:from-rose-600 hover:to-pink-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-rose-500/20 hover:scale-[1.02] transition-all">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Pengumuman</span>
    </a>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Judul Pengumuman</th>
                    <th class="px-6 py-4">Lampiran</th>
                    <th class="px-6 py-4">Tanggal Terbit</th>
                    <th class="px-6 py-4">Tanggal Berakhir</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($announcements ?? [] as $announcement)
                @php
                    $isLive = $announcement->published_at && $announcement->published_at <= now() && (!$announcement->expired_at || $announcement->expired_at > now());
                @endphp
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900 line-clamp-1 max-w-md hover:text-rose-600 transition">
                            {{ $announcement->title }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs">
                        @if($announcement->attachment_file)
                            <a href="{{ asset('storage/' . $announcement->attachment_file) }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-sky-50 text-sky-700 hover:bg-sky-100 transition border border-sky-200/60">
                                <i class="fas fa-paperclip text-[11px]"></i>
                                <span>Berkas</span>
                            </a>
                        @else
                            <span class="text-slate-400 text-xs">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-600">
                        {{ $announcement->published_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-600">
                        {{ $announcement->expired_at?->translatedFormat('d M Y, H:i') ?? 'Selamanya' }}
                    </td>
                    <td class="px-6 py-4 text-xs">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full {{ $isLive ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $isLive ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
                            <span>{{ $isLive ? 'Sedang Aktif' : 'Kedaluwarsa / Belum Terbit' }}</span>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Edit Pengumuman">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200 shadow-xs" title="Hapus Pengumuman">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-14 text-center text-slate-400">
                        <div class="h-14 w-14 rounded-2xl bg-rose-50 text-rose-400 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada data pengumuman</h4>
                        <p class="text-xs text-slate-400 mt-1">Buat pengumuman baru untuk menyampaikan informasi penting ke publik.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center gap-1.5 bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
                                <i class="fas fa-plus"></i> Tambah Pengumuman Baru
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
    {{ $announcements->links() }}
</div>

@endsection
