@extends('layouts.admin')
@section('title', 'Manajemen Berita & Artikel')
@section('content')
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <form method="GET" action="{{ route('admin.articles.index') }}" class="flex items-center gap-2 max-w-md w-full">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <i class="fas fa-search text-xs"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita..." class="w-full pl-9 pr-4 py-2.5 rounded-2xl border border-slate-200 bg-white text-xs focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
        </div>
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2.5 rounded-2xl transition">
            Cari
        </button>
    </form>
    <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition">
        <i class="fas fa-plus text-[10px]"></i>
        <span>Tulis Berita</span>
    </a>
</div>

<div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Judul Berita</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Views</th>
                    <th class="px-6 py-4">Tanggal Publikasi</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($articles ?? [] as $article)
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900 line-clamp-1 max-w-sm">{{ $article->title }}</div>
                    </td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-600">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">{{ $article->category->name ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 text-xs">
                        <span class="inline-flex items-center px-3 py-1 text-[11px] font-bold rounded-full {{ $article->is_published ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                            {{ $article->is_published ? 'Diterbitkan' : 'Draft' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-center font-bold text-slate-600">{{ number_format($article->views ?? 0) }}</td>
                    <td class="px-6 py-4 text-xs text-slate-400">{{ $article->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus berita ini?')">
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
                    <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                        <i class="fas fa-newspaper text-3xl mb-2 block text-slate-300"></i>
                        Belum ada data berita.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $articles->links() }}
</div>
@endsection

