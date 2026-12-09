@extends('layouts.admin')
@section('title', 'Manajemen Berita & Artikel')
@section('content')

@include('admin.partials.content-tabs')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/60">
                <i class="fas fa-newspaper text-xs"></i> Publikasi &amp; Warta
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ number_format($articles->total()) }} Berita</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Daftar Berita Sekolah</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola berita kegiatan siswa, prestasi, dan artikel resmi yang tampil di beranda &amp; halaman berita</p>
    </div>

    <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-xs transition flex-shrink-0">
        <i class="fas fa-plus text-[10px]"></i>
        <span>Tulis Berita Baru</span>
    </a>
</div>

<!-- Filter & Search Bar Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 shadow-xs">
    <form method="GET" action="{{ route('admin.articles.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <i class="fas fa-search text-xs"></i>
            </div>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari judul atau isi berita..."
                   class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all placeholder:text-slate-400">
        </div>

        <div class="sm:w-48">
            <select name="category_id" class="w-full py-2.5 pl-3 pr-8 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all font-medium text-slate-700">
                <option value="">Semua Kategori</option>
                @foreach($categories ?? [] as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:w-44">
            <select name="status" class="w-full py-2.5 pl-3 pr-8 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all font-medium text-slate-700">
                <option value="">Semua Status</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Tayang</option>
                <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 lg:flex-none bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
                Terapkan
            </button>
            @if(request()->hasAny(['search', 'category_id', 'status']) && (request('search') || request('category_id') || request('status')))
                <a href="{{ route('admin.articles.index') }}" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Reset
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
                    <th class="px-6 py-4">Berita</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Views</th>
                    <th class="px-6 py-4">Tanggal Publikasi</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($articles ?? [] as $article)
                @php
                    $isLive = $article->is_published && $article->published_at && $article->published_at <= now();
                    $isScheduled = $article->is_published && $article->published_at && $article->published_at > now();
                @endphp
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3.5 min-w-[240px]">
                            <div class="w-16 h-11 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0">
                                @if($article->thumbnail)
                                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-blue-50 text-blue-500 flex items-center justify-center text-sm">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0 max-w-md">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="font-bold text-slate-900 hover:text-blue-600 transition line-clamp-1 block">
                                    {{ $article->title }}
                                </a>
                                <p class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">
                                    {{ Str::limit(strip_tags($article->content), 85) }}
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-600 whitespace-nowrap">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">{{ $article->category->name ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 text-xs whitespace-nowrap">
                        @if($isLive)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Tayang
                            </span>
                        @elseif($isScheduled)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold rounded-full bg-sky-50 text-sky-700 border border-sky-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                Terjadwal
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                Draft
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-xs text-center font-bold text-slate-600 tabular-nums whitespace-nowrap">{{ number_format($article->views ?? 0) }}</td>
                    <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                        @if($article->published_at)
                            <span class="font-medium text-slate-700">{{ $article->published_at->translatedFormat('d M Y, H:i') }}</span>
                        @else
                            <span class="text-slate-400 italic">Belum dijadwalkan</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center whitespace-nowrap">
                        <div class="flex items-center justify-center gap-1.5">
                            @if($isLive)
                                <a href="{{ route('public.articles.show', $article->slug) }}" target="_blank" rel="noopener noreferrer" class="h-8 w-8 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-800 hover:text-white flex items-center justify-center transition" title="Lihat di Website">
                                    <i class="fas fa-arrow-up-right-from-square text-xs"></i>
                                </a>
                            @endif
                            <a href="{{ route('admin.articles.edit', $article) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition" title="Edit Berita">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition" title="Hapus Berita">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-14 text-center text-slate-400">
                        <div class="h-14 w-14 rounded-2xl bg-blue-50 text-blue-400 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada berita ditemukan</h4>
                        <p class="text-xs text-slate-400 mt-1">Tulis berita baru atau ubah kata kunci/filter pencarian Anda.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-xs">
                                <i class="fas fa-plus"></i> Tulis Berita Baru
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
    {{ $articles->links() }}
</div>
@endsection
