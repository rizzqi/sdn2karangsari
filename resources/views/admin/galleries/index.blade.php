@extends('layouts.admin')
@section('title', 'Manajemen Galeri')
@section('content')
@include('admin.partials.content-tabs')

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-black text-slate-900">Daftar Album Galeri</h3>
        <p class="text-xs text-slate-400 mt-0.5">Kelola dokumentasi foto dan video kegiatan sekolah</p>
    </div>
    <a href="{{ route('admin.galleries.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-xs font-bold px-5 py-2.5 rounded-2xl shadow-lg shadow-purple-500/20 hover:scale-[1.02] transition-all">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Galeri Baru</span>
    </a>
</div>

<div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Album & Cover</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4 text-center">Foto</th>
                    <th class="px-6 py-4 text-center">Video</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($galleries ?? [] as $gallery)
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0">
                                @if($gallery->cover_image)
                                    <img src="{{ asset('storage/' . $gallery->cover_image) }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-purple-50 flex items-center justify-center text-purple-500 text-sm">
                                        <i class="fas fa-images"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">{{ $gallery->title }}</h4>
                                <span class="text-xs text-slate-400">{{ $gallery->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-medium">{{ $gallery->category->name ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 text-xs text-center font-bold text-purple-600">
                        <span class="px-2.5 py-1 rounded-full bg-purple-50 border border-purple-100">{{ $gallery->photos->count() }} Foto</span>
                    </td>
                    <td class="px-6 py-4 text-xs text-center font-bold text-blue-600">
                        <span class="px-2.5 py-1 rounded-full bg-blue-50 border border-blue-100">{{ $gallery->videos->count() }} Video</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="h-8 w-8 rounded-xl bg-purple-50 text-purple-600 hover:bg-purple-600 hover:text-white flex items-center justify-center transition" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus album ini beserta seluruh foto/video di dalamnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                        <i class="fas fa-images text-3xl mb-2 block text-slate-300"></i>
                        Belum ada data galeri.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">
    {{ $galleries->links() }}
</div>
@endsection

