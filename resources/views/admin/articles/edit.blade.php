@extends('layouts.admin')
@section('title', 'Edit Berita')
@section('content')
@php
    $isLive = $article->is_published && $article->published_at && $article->published_at <= now();
@endphp
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 max-w-5xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-100">
        <div class="flex items-center gap-3.5">
            <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg">
                <i class="fas fa-newspaper"></i>
            </div>
            <div>
                <h3 class="text-lg font-black text-slate-900">Edit Berita</h3>
                <p class="text-xs text-slate-400">Perbarui konten artikel atau informasi berita</p>
            </div>
        </div>
        @if($isLive)
            <a href="{{ route('public.articles.show', $article->slug) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i class="fas fa-arrow-up-right-from-square text-[11px]"></i>
                <span>Lihat di Website</span>
            </a>
        @endif
    </div>

    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Judul Berita <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('title') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                    @error('title') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Kategori Berita <span class="text-red-500">*</span></label>
                    <select name="category_id" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('category_id') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Isi Konten Berita <span class="text-red-500">*</span></label>
                    <textarea name="content" rows="12" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('content') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all leading-relaxed" required>{{ old('content', $article->content) }}</textarea>
                    @error('content') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="space-y-6">
                <div x-data="{ ...imageCropper({ aspectRatio: 16/9, fieldName: 'thumbnail', existingPreview: '{{ $article->thumbnail ? asset('storage/' . $article->thumbnail) : '' }}' }), removeExisting: false }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Thumbnail Gambar (16:9)</label>
                    <input type="hidden" name="remove_thumbnail" :value="removeExisting ? '1' : '0'">
                    <input type="file" name="thumbnail" accept="image/*" x-ref="hiddenInput" @change="removeExisting = false; selectFile($event)" class="hidden">
                    <div x-show="preview" class="mb-3 relative group inline-block w-full">
                        <img :src="preview" alt="Thumbnail" class="w-full h-44 object-cover rounded-2xl border border-slate-200 shadow-sm">
                        <button type="button" @click="removePreview(); removeExisting = true" class="absolute top-2 right-2 bg-rose-500 hover:bg-rose-700 text-white w-7 h-7 rounded-full text-xs flex items-center justify-center transition shadow" title="Hapus Thumbnail"><i class="fas fa-times"></i></button>
                    </div>
                    <p x-show="removeExisting && !preview" x-cloak class="mb-3 text-[11px] text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2 font-medium">
                        Thumbnail lama akan dihapus saat perubahan disimpan.
                    </p>
                    <button type="button" @click="$refs.hiddenInput.click()" class="w-full inline-flex items-center justify-center gap-2 border border-slate-200 hover:border-sky-400 bg-slate-50 hover:bg-sky-50/50 rounded-2xl px-4 py-3 text-xs font-bold text-slate-600 hover:text-sky-600 transition">
                        <i class="fas fa-cloud-upload-alt"></i> <span x-text="preview ? 'Ganti Thumbnail' : 'Pilih Gambar (16:9)'"></span>
                    </button>
                    @error('thumbnail') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror

                    <div x-show="showModal" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4" @keydown.escape.window="cancel()" style="display: none;">
                        <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
                            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                                <h3 class="font-bold text-slate-800 text-sm">Sesuaikan Gambar Thumbnail</h3>
                                <button type="button" @click="cancel()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
                            </div>
                            <div class="p-6 flex justify-center bg-slate-900/10">
                                <img x-ref="cropImage" x-bind:src="cropSource" class="max-h-[50vh] max-w-full">
                            </div>
                            <div class="px-6 py-4 border-t border-slate-100 flex justify-end gap-3">
                                <button @click="cancel()" type="button" class="px-5 py-2 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Batal</button>
                                <button @click="crop()" type="button" class="px-5 py-2 text-xs font-bold text-white bg-sky-600 hover:bg-sky-700 rounded-xl transition"><i class="fas fa-crop-alt mr-1"></i> Terapkan</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Tanggal Publikasi</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('published_at') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                    <p class="text-[11px] text-slate-400 mt-1">Jika dikosongkan saat publikasi aktif, waktu sekarang akan digunakan otomatis.</p>
                    @error('published_at') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                    <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $article->is_published) ? 'checked' : '' }} class="rounded-lg border-slate-300 text-sky-600 focus:ring-sky-500 h-4 w-4">
                    <label for="is_published" class="text-xs font-bold text-slate-700 cursor-pointer">Publikasikan Artikel Sekarang</label>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <a href="{{ route('admin.articles.index') }}" class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3.5 rounded-2xl text-xs transition">Batal</a>
                    <button type="submit" class="flex-1 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold py-3.5 rounded-2xl text-xs shadow-lg shadow-sky-500/20 transition">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
