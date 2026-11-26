@extends('layouts.admin')
@section('title', 'Tambah Laporan Keuangan')
@section('content')

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.finances.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-slate-800 transition mb-2">
            <i class="fas fa-arrow-left text-xs"></i> Kembali ke Daftar Laporan
        </a>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Tambah Dokumen Keuangan</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Formulir publikasi ringkasan anggaran dan realisasi dana BOS/sekolah</p>
    </div>

    <form method="POST" action="{{ route('admin.finances.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Judul Dokumen / Laporan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Laporan Realisasi Penggunaan Dana BOS Reguler Tahap I TA 2026" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('title') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition" required>
                    @error('title') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Tahun Anggaran <span class="text-red-500">*</span>
                    </label>
                    <select name="fiscal_year" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-semibold text-slate-700 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition" required>
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ old('fiscal_year', date('Y')) == $year ? 'selected' : '' }}>Tahun {{ $year }}</option>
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
                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Periode Pelaporan
                    </label>
                    <input type="text" name="period" value="{{ old('period') }}" placeholder="Contoh: Tahap I (Januari - Juni) atau Semester 1" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">
                    @error('period') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Urutan Tampil
                    </label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">
                    @error('sort_order') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Total Pagu Anggaran (Rp)
                    </label>
                    <input type="number" step="0.01" name="total_budget" value="{{ old('total_budget') }}" placeholder="Contoh: 75000000" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">
                    @error('total_budget') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Realisasi Belanja (Rp)
                    </label>
                    <input type="number" step="0.01" name="total_spent" value="{{ old('total_spent') }}" placeholder="Contoh: 72400000" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">
                    @error('total_spent') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Berkas Laporan Resmi (PDF Maks. 20MB)
                </label>
                <input type="file" name="file_pdf" accept="application/pdf" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition border border-slate-200 rounded-2xl p-2 bg-slate-50/50">
                <span class="text-[11px] text-slate-400 mt-1 block">Unggah pindaian format K-7 / RKAS yang sudah disahkan dan ditandatangani.</span>
                @error('file_pdf') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Ringkasan Laporan
                </label>
                <textarea name="description" rows="3" placeholder="Jelaskan intisari realisasi anggaran secara singkat..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition">{{ old('description') }}</textarea>
                @error('description') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Uraian Pos Belanja & Komponen (Tabel HTML Didukung)
                </label>
                <textarea name="content" rows="12" placeholder="Tuliskan rekapitulasi komponen pos belanja, persentase serapan, atau catatan penatausahaan..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 transition leading-relaxed">{{ old('content') }}</textarea>
                @error('content') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', 1) ? 'checked' : '' }} class="h-5 w-5 rounded-lg border-slate-300 text-emerald-600 focus:ring-emerald-500">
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
                    <span>Simpan Laporan Keuangan</span>
                </button>
            </div>

        </div>
    </form>
</div>

@endsection
