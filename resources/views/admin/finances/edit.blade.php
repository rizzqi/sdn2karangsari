@extends('layouts.admin')
@section('title', 'Edit Laporan Keuangan')
@section('content')

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.finances.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-slate-800 transition mb-2">
            <i class="fas fa-arrow-left text-xs"></i> Kembali ke Daftar Laporan
        </a>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Edit Laporan Keuangan</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Perbarui rincian {{ $finance->title }}</p>
    </div>

    <form method="POST" action="{{ route('admin.finances.update', $finance) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Judul Dokumen / Laporan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title', $finance->title) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('title') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition" required>
                    @error('title') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Tahun Anggaran <span class="text-red-500">*</span>
                    </label>
                    <select name="fiscal_year" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-semibold text-slate-700 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition" required>
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ old('fiscal_year', $finance->fiscal_year) == $year ? 'selected' : '' }}>Tahun {{ $year }}</option>
                        @endforeach
                    </select>
                    @error('fiscal_year') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Kategori Sumber Dana <span class="text-red-500">*</span>
                    </label>
                    <select name="category" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-semibold text-slate-700 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $finance->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Periode Pelaporan
                    </label>
                    <input type="text" name="period" value="{{ old('period', $finance->period) }}" placeholder="Contoh: Tahap I (Januari - Juni) atau Semester 1" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">
                    @error('period') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Urutan Tampil
                    </label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $finance->sort_order) }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">
                    @error('sort_order') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Total Pagu Anggaran (Rp)
                    </label>
                    <input type="number" step="0.01" name="total_budget" value="{{ old('total_budget', $finance->total_budget) }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">
                    @error('total_budget') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Realisasi Belanja (Rp)
                    </label>
                    <input type="number" step="0.01" name="total_spent" value="{{ old('total_spent', $finance->total_spent) }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">
                    @error('total_spent') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Berkas Laporan Resmi (PDF)
                </label>
                @if($finance->file_url)
                    <div class="mb-3 flex items-center justify-between p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-rose-500 text-lg"></i>
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Berkas PDF terlampir</span>
                                <a href="{{ asset('storage/' . $finance->file_url) }}" target="_blank" class="text-[11px] text-emerald-700 hover:underline">Lihat Pratinjau Berkas</a>
                            </div>
                        </div>
                        <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 font-bold cursor-pointer">
                            <input type="checkbox" name="remove_pdf" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                            <span>Hapus Berkas</span>
                        </label>
                    </div>
                @endif
                <input type="file" name="file_pdf" accept="application/pdf" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition border border-slate-200 rounded-2xl p-2 bg-slate-50/50">
                <span class="text-[11px] text-slate-400 mt-1 block">Pilih file PDF baru jika ingin memperbarui berkas.</span>
                @error('file_pdf') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Ringkasan Laporan
                </label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">{{ old('description', $finance->description) }}</textarea>
                @error('description') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Uraian Pos Belanja & Komponen (Tabel HTML Didukung)
                </label>
                <textarea name="content" rows="12" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition leading-relaxed">{{ old('content', $finance->content) }}</textarea>
                @error('content') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $finance->is_published) ? 'checked' : '' }} class="h-5 w-5 rounded-lg border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <div>
                        <span class="text-sm font-bold text-slate-800 block">Terbitkan ke Portal Transparansi Publik</span>
                        <span class="text-xs text-slate-400">Laporan akan langsung dapat diakses oleh wali murid dan masyarakat luas</span>
                    </div>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.finances.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-500/20 transition">
                    <i class="fas fa-save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </div>
    </form>
</div>

@endsection
