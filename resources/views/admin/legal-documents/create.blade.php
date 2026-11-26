@extends('layouts.admin')
@section('title', 'Tambah Dokumen Hukum')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.legal-documents.index') }}" class="h-10 w-10 rounded-2xl bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:border-slate-300 flex items-center justify-center transition shadow-sm">
                <i class="fas fa-arrow-left text-xs"></i>
            </a>
            <div>
                <h1 class="text-xl font-black text-slate-900">Tambah Dokumen Hukum</h1>
                <p class="text-xs text-slate-500">Unggah berkas PDF dan kelola informasi metadata dokumen</p>
            </div>
        </div>
    </div>

    @if (isset($errors) && $errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl text-xs space-y-1">
            <div class="font-bold flex items-center gap-1.5 text-rose-800">
                <i class="fas fa-exclamation-circle"></i> Periksa kembali form input berikut:
            </div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.legal-documents.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Main Info & PDF Upload -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Metadata Card -->
                <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-5">
                    <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
                        <div class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xs">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <h2 class="text-sm font-bold text-slate-800">Informasi Metadata Dokumen</h2>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                            Judul Dokumen <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: SK Pendirian Sekolah / Izin Operasional"
                            class="w-full px-4 py-3 text-sm rounded-2xl border {{ (isset($errors) && $errors->has('title')) ? 'border-rose-300 ring-4 ring-rose-500/10' : 'border-slate-200' }} bg-slate-50/50 focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all placeholder:text-slate-400">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Ringkasan / Deskripsi Singkat</label>
                        <textarea name="description" rows="3" placeholder="Jelaskan ringkasan isi atau perihal surat keputusan / dokumen ini..."
                            class="w-full px-4 py-3 text-sm rounded-2xl border {{ (isset($errors) && $errors->has('description')) ? 'border-rose-300 ring-4 ring-rose-500/10' : 'border-slate-200' }} bg-slate-50/50 focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all placeholder:text-slate-400">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Catatan Tambahan (Opsional)</label>
                        <textarea name="content" rows="3" placeholder="Keterangan pasal, nomor lembaran daerah, atau catatan tambahan jika ada..."
                            class="w-full px-4 py-3 text-sm rounded-2xl border {{ (isset($errors) && $errors->has('content')) ? 'border-rose-300 ring-4 ring-rose-500/10' : 'border-slate-200' }} bg-slate-50/50 focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all placeholder:text-slate-400">{{ old('content') }}</textarea>
                    </div>
                </div>

                <!-- PDF File Upload Card -->
                <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-4" x-data="{ fileName: '', fileSize: '' }">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xs">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-800">Berkas Lampiran PDF</h2>
                                <p class="text-[11px] text-slate-400">File asli yang akan ditampilkan pada viewer online publik</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 border border-rose-100">PDF Only</span>
                    </div>

                    <div class="relative border-2 border-dashed border-slate-200 hover:border-rose-400 rounded-3xl p-6 text-center transition-all bg-slate-50/50 group cursor-pointer">
                        <input type="file" name="file_pdf" id="file_pdf" accept=".pdf,application/pdf"
                            @change="
                                if ($event.target.files.length > 0) {
                                    fileName = $event.target.files[0].name;
                                    fileSize = ($event.target.files[0].size / (1024 * 1024)).toFixed(2) + ' MB';
                                } else {
                                    fileName = '';
                                    fileSize = '';
                                }
                            "
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        
                        <div x-show="!fileName" class="space-y-3">
                            <div class="h-14 w-14 mx-auto rounded-2xl bg-rose-100/70 text-rose-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                                <i class="fas fa-cloud-arrow-up"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-700">Pilih berkas PDF atau seret & jatuhkan ke sini</p>
                                <p class="text-xs text-slate-400 mt-1">Format: <strong>.PDF</strong> (Maksimal 20 MB)</p>
                            </div>
                        </div>

                        <div x-show="fileName" class="space-y-2 py-2" style="display: none;">
                            <div class="h-12 w-12 mx-auto rounded-2xl bg-rose-600 text-white flex items-center justify-center text-xl shadow-lg shadow-rose-500/20">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-800" x-text="fileName"></p>
                            <p class="text-xs text-slate-400 font-medium" x-text="'Ukuran file: ' + fileSize"></p>
                            <span class="inline-block mt-2 text-xs text-sky-600 font-semibold hover:underline">Klik untuk mengganti file</span>
                        </div>
                    </div>

                    <div class="bg-amber-50/70 border border-amber-200/70 rounded-2xl p-3.5 flex items-start gap-3 text-xs text-amber-800">
                        <i class="fas fa-shield-halved text-amber-600 mt-0.5"></i>
                        <div>
                            <span class="font-bold">Mode Tampil Online:</span> Dokumen PDF ini akan disematkan di web publik dengan viewer khusus yang memproteksi dan menonaktifkan tombol unduh & cetak langsung browser.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 1 Col: Metadata Status & Publish -->
            <div class="space-y-6">
                <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm space-y-5">
                    <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
                        <div class="h-8 w-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fas fa-sliders"></i>
                        </div>
                        <h2 class="text-sm font-bold text-slate-800">Pengaturan & Atribut</h2>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Tipe Dokumen</label>
                        <select name="type" class="w-full px-4 py-3 text-sm rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
                            <option value="">-- Pilih Tipe Dokumen --</option>
                            <option value="sk" {{ old('type') === 'sk' ? 'selected' : '' }}>SK (Surat Keputusan)</option>
                            <option value="akta" {{ old('type') === 'akta' ? 'selected' : '' }}>Akta Notaris / Pendirian</option>
                            <option value="izin" {{ old('type') === 'izin' ? 'selected' : '' }}>Surat Izin Operasional</option>
                            <option value="peraturan" {{ old('type') === 'peraturan' ? 'selected' : '' }}>Peraturan & Tata Tertib</option>
                            <option value="lainnya" {{ old('type') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Tanggal Diterbitkan</label>
                        <input type="date" name="issued_date" value="{{ old('issued_date') }}"
                            class="w-full px-4 py-3 text-sm rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Penerbit / Instansi</label>
                        <input type="text" name="issued_by" value="{{ old('issued_by') }}" placeholder="Contoh: Dinas Pendidikan / Kepala Sekolah"
                            class="w-full px-4 py-3 text-sm rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all placeholder:text-slate-400">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Urutan Tampil (Sort Order)</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                            class="w-full px-4 py-3 text-sm rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
                        <p class="text-[11px] text-slate-400 mt-1">Angka lebih kecil akan tampil lebih awal</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <label class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50 hover:bg-slate-100/80 cursor-pointer transition">
                            <input type="checkbox" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Terbitkan Dokumen</span>
                                <span class="text-[11px] text-slate-400">Tampilkan ke masyarakat di halaman publik</span>
                            </div>
                        </label>
                    </div>

                    <div class="pt-4 flex flex-col gap-2">
                        <button type="submit" class="w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-xs shadow-lg shadow-sky-500/20 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i>
                            <span>Simpan Dokumen</span>
                        </button>
                        <a href="{{ route('admin.legal-documents.index') }}" class="w-full py-2.5 px-4 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs text-center transition">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
