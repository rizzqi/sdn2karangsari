@extends('layouts.admin')
@section('title', 'Edit Program Sekolah')
@section('content')

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-slate-800 transition mb-2">
            <i class="fas fa-arrow-left text-xs"></i> Kembali ke Daftar Program
        </a>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Edit Program Sekolah</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Perbarui rincian program {{ $program->name }}</p>
    </div>

    <form method="POST" action="{{ route('admin.programs.update', $program) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Nama Program <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $program->name) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('name') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition" required>
                    @error('name') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Kategori Program <span class="text-red-500">*</span>
                    </label>
                    <select name="category" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-semibold text-slate-700 focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $program->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Sasaran Peserta
                    </label>
                    <input type="text" name="target_audience" value="{{ old('target_audience', $program->target_audience) }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition">
                    @error('target_audience') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Jadwal / Waktu Pelaksanaan
                    </label>
                    <input type="text" name="schedule_info" value="{{ old('schedule_info', $program->schedule_info) }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition">
                    @error('schedule_info') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Urutan Tampil
                    </label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $program->sort_order) }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition">
                    @error('sort_order') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Foto / Banner Program
                </label>
                @if($program->image)
                    <div class="mb-3 flex items-center gap-4 p-3 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->name }}" class="h-16 w-24 object-cover rounded-xl shadow-xs">
                        <div class="text-xs">
                            <span class="font-bold text-slate-700 block">Foto Saat Ini</span>
                            <label class="inline-flex items-center gap-1.5 text-rose-600 font-bold mt-1 cursor-pointer">
                                <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                <span>Hapus Foto</span>
                            </label>
                        </div>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 transition border border-slate-200 rounded-2xl p-2 bg-slate-50/50">
                @error('image') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Ringkasan Singkat
                </label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition">{{ old('description', $program->description) }}</textarea>
                @error('description') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Uraian Lengkap Kegiatan & Capaian (HTML Didukung)
                </label>
                <textarea name="content" rows="12" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition leading-relaxed">{{ old('content', $program->content) }}</textarea>
                @error('content') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $program->is_published) ? 'checked' : '' }} class="h-5 w-5 rounded-lg border-slate-300 text-sky-600 focus:ring-sky-500">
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
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </div>
    </form>
</div>

@endsection
