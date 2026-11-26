@extends('layouts.admin')
@section('title', 'Manajemen Dokumen Hukum')

@section('content')
<div class="space-y-6">
    <!-- Top Bar: Filters & Actions -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.legal-documents.index') }}" class="flex flex-wrap items-center gap-2 max-w-xl w-full">
            <div class="relative flex-1 min-w-[200px]">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fas fa-search text-xs"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul dokumen..."
                    class="w-full pl-9 pr-4 py-2.5 rounded-2xl border border-slate-200 bg-white text-xs focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
            </div>

            <select name="type" class="px-3.5 py-2.5 rounded-2xl border border-slate-200 bg-white text-xs text-slate-700 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
                <option value="">Semua Tipe</option>
                <option value="sk" {{ request('type') === 'sk' ? 'selected' : '' }}>SK</option>
                <option value="akta" {{ request('type') === 'akta' ? 'selected' : '' }}>Akta</option>
                <option value="izin" {{ request('type') === 'izin' ? 'selected' : '' }}>Izin</option>
                <option value="peraturan" {{ request('type') === 'peraturan' ? 'selected' : '' }}>Peraturan</option>
                <option value="lainnya" {{ request('type') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>

            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2.5 rounded-2xl transition">
                Filter
            </button>

            @if(request('search') || request('type'))
                <a href="{{ route('admin.legal-documents.index') }}" class="text-xs text-slate-500 hover:text-rose-600 px-2 py-2 transition" title="Reset filter">
                    <i class="fas fa-rotate-left"></i>
                </a>
            @endif
        </form>

        <a href="{{ route('admin.legal-documents.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold px-5 py-2.5 rounded-2xl shadow-lg shadow-sky-500/20 hover:scale-[1.02] active:scale-[0.98] transition-all">
            <i class="fas fa-plus text-xs"></i>
            <span>Tambah Dokumen</span>
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="px-6 py-4">Judul Dokumen</th>
                        <th class="px-6 py-4">Tipe</th>
                        <th class="px-6 py-4">Berkas PDF</th>
                        <th class="px-6 py-4">Penerbit</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($legalDocuments ?? [] as $doc)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900 line-clamp-1 max-w-sm">{{ $doc->title }}</div>
                            @if($doc->issued_date)
                                <div class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                                    <i class="fas fa-calendar-alt text-[10px]"></i>
                                    {{ $doc->issued_date->format('d M Y') }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs">
                            <span class="px-2.5 py-1 rounded-lg font-bold text-[11px] uppercase bg-sky-50 text-sky-700 border border-sky-100">
                                {{ $doc->type ? ucfirst($doc->type) : 'Umum' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs">
                            @if($doc->file_url)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold text-[11px] bg-rose-50 text-rose-700 border border-rose-200">
                                    <i class="fas fa-file-pdf text-rose-500"></i> PDF Terlampir
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-medium text-[11px] bg-slate-100 text-slate-500">
                                    <i class="fas fa-minus text-[10px]"></i> Belum ada PDF
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-600 font-medium whitespace-nowrap">
                            {{ $doc->issued_by ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs">
                            <span class="inline-flex items-center px-3 py-1 text-[11px] font-bold rounded-full {{ $doc->is_published ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                                {{ $doc->is_published ? 'Diterbitkan' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('public.legal.show', $doc->slug) }}" target="_blank" class="h-8 w-8 rounded-xl bg-slate-100 text-slate-600 hover:bg-sky-50 hover:text-sky-600 flex items-center justify-center transition" title="Lihat Tampilan Publik">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.legal-documents.edit', $doc) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition" title="Edit Dokumen">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                @if($doc->file_url)
                                    <form method="POST" action="{{ route('admin.legal-documents.destroyPdf', $doc) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus berkas PDF dari dokumen ini? (Dokumen akan tetap tersimpan sebagai naskah teks)', 'Hapus Berkas PDF')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-8 w-8 rounded-xl bg-amber-50 text-amber-700 hover:bg-amber-500 hover:text-white flex items-center justify-center transition" title="Hapus Berkas PDF Saja">
                                            <i class="fas fa-file-circle-xmark text-xs"></i>
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.legal-documents.destroy', $doc) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus dokumen hukum ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition" title="Hapus Dokumen">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            <i class="fas fa-folder-open text-3xl mb-2 block text-slate-300"></i>
                            Belum ada data dokumen hukum.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(isset($legalDocuments) && $legalDocuments->hasPages())
        <div class="mt-4">
            {{ $legalDocuments->links() }}
        </div>
    @endif
</div>
@endsection
