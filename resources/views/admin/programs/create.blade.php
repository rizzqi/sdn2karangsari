@extends('layouts.admin')
@section('title', 'Tambah Program Sekolah')
@section('content')

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-slate-800 transition mb-2">
            <i class="fas fa-arrow-left text-xs"></i> Kembali ke Daftar Program
        </a>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Tambah Program Sekolah</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Formulir program unggulan, pembiasaan, atau kemitraan sekolah</p>
    </div>

    <form method="POST" action="{{ route('admin.programs.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Nama Program <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Gerakan Literasi Sekolah (GLS)" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('name') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition" required>
                    @error('name') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Kategori Program <span class="text-red-500">*</span>
                    </label>
                    <select name="category" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-semibold text-slate-700 focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Sasaran Peserta
                    </label>
                    <input type="text" name="target_audience" value="{{ old('target_audience') }}" placeholder="Contoh: Siswa Kelas 1 - 6" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition">
                    @error('target_audience') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Jadwal / Waktu Pelaksanaan
                    </label>
                    <input type="text" name="schedule_info" value="{{ old('schedule_info') }}" placeholder="Contoh: Setiap Hari Selasa & Kamis Pagi" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition">
                    @error('schedule_info') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Urutan Tampil
                    </label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition">
                    @error('sort_order') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Foto / Banner Program (Opsional)
                </label>
                <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 transition border border-slate-200 rounded-2xl p-2 bg-slate-50/50">
                @error('image') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Ringkasan Singkat
                </label>
                <textarea name="description" rows="3" placeholder="Jelaskan ringkasan program dalam 1-2 kalimat..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition">{{ old('description') }}</textarea>
                @error('description') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Uraian Lengkap Kegiatan & Capaian (HTML Didukung)
                </label>
                <textarea name="content" rows="12" placeholder="Tuliskan latar belakang, tujuan, tahapan kegiatan, dan dokumentasi program..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition leading-relaxed">{{ old('content') }}</textarea>
                @error('content') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', 1) ? 'checked' : '' }} class="h-5 w-5 rounded-lg border-slate-300 text-sky-600 focus:ring-sky-500">
                    <div>
                        <span class="text-sm font-bold text-slate-800 block">Terbitkan ke Halaman Publik</span>
                        <span class="text-xs text-slate-400">Program akan langsung tampil di menu Profil dan halaman Program Sekolah</span>
                    </div>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.programs.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-500/20 transition">
                    <i class="fas fa-save"></i>
                    <span>Simpan Program</span>
                </button>
            </div>

        </div>
    </form>
</div>

@endsection
