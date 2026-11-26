@extends('layouts.admin')
@section('title', 'Edit Galeri')
@section('content')
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 max-w-5xl">
    <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-slate-100">
        <div class="h-10 w-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
            <i class="fas fa-images"></i>
        </div>
        <div>
            <h3 class="text-lg font-black text-slate-900">Edit Album Galeri</h3>
            <p class="text-xs text-slate-400">Kelola foto dan video dokumentasi kegiatan</p>
        </div>
    </div>

    <!-- Main Update Form -->
    <form id="gallery-update-form" method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Judul Album <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $gallery->title) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('title') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                    @error('title') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('category_id') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $gallery->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <div x-data="imageCropper({ aspectRatio: 1/1, fieldName: 'cover_image', existingPreview: '{{ $gallery->cover_image ? asset('storage/' . $gallery->cover_image) : '' }}' })">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Cover Album (1:1 Persegi)</label>
                <input type="file" name="cover_image" accept="image/*" x-ref="hiddenInput" @change="selectFile($event)" class="hidden">
                <div x-show="preview" class="mb-3 relative group inline-block">
                    <img :src="preview" alt="Cover" class="w-40 h-40 object-cover rounded-2xl border border-slate-200 shadow-sm">
                    <button type="button" @click="removePreview()" class="absolute top-2 right-2 bg-rose-500 hover:bg-rose-700 text-white w-7 h-7 rounded-full text-xs flex items-center justify-center transition shadow"><i class="fas fa-times"></i></button>
                </div>
                <div>
                    <button type="button" @click="$refs.hiddenInput.click()" class="inline-flex items-center gap-2 border border-slate-200 hover:border-purple-400 bg-slate-50 hover:bg-purple-50/50 rounded-2xl px-4 py-3 text-xs font-bold text-slate-600 hover:text-purple-600 transition">
                        <i class="fas fa-cloud-upload-alt"></i> <span x-text="preview ? 'Ganti Gambar Cover' : 'Pilih Gambar Cover (1:1)'"></span>
                    </button>
                </div>
                @error('cover_image') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror

                <div x-show="showModal" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4" @keydown.escape.window="cancel()" style="display: none;">
                    <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <h3 class="font-bold text-slate-800 text-sm">Sesuaikan Cover Album</h3>
                            <button @click="cancel()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="p-6 flex justify-center bg-slate-900/10">
                            <img x-ref="cropImage" x-bind:src="cropSource" class="max-h-[50vh] max-w-full">
                        </div>
                        <div class="px-6 py-4 border-t border-slate-100 flex justify-end gap-3">
                            <button @click="cancel()" type="button" class="px-5 py-2 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Batal</button>
                            <button @click="crop()" type="button" class="px-5 py-2 text-xs font-bold text-white bg-purple-600 hover:bg-purple-700 rounded-xl transition"><i class="fas fa-crop-alt mr-1"></i> Terapkan</button>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Deskripsi / Keterangan</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('description') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all leading-relaxed">{{ old('description', $gallery->description) }}</textarea>
                @error('description') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <!-- Upload File Baru -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                <div x-data="{ previewPhotos: [] }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Tambah Foto Baru (Pilih Banyak)</label>
                    <input type="file" name="photos[]" multiple accept="image/*" @change="
                        previewPhotos = [];
                        Array.from($event.target.files).forEach(file => {
                            const reader = new FileReader();
                            reader.onload = e => previewPhotos.push(e.target.result);
                            reader.readAsDataURL(file);
                        });
                    " class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 border border-slate-200 rounded-2xl p-2 bg-slate-50/50">
                    <div x-show="previewPhotos.length > 0" class="mt-3 grid grid-cols-3 gap-2">
                        <template x-for="(photo, index) in previewPhotos" :key="index">
                            <div class="relative">
                                <img :src="photo" class="w-full h-20 object-cover rounded-xl border border-slate-200">
                            </div>
                        </template>
                    </div>
                    @error('photos') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div x-data="{ previewVideos: [] }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Tambah Video Baru (MP4 / WebM)</label>
                    <input type="file" name="videos[]" multiple accept="video/mp4,video/webm" @change="
                        previewVideos = [];
                        Array.from($event.target.files).forEach(file => {
                            previewVideos.push({ name: file.name, size: (file.size / 1024 / 1024).toFixed(1) + ' MB' });
                        });
                    " class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-200 rounded-2xl p-2 bg-slate-50/50">
                    <div x-show="previewVideos.length > 0" class="mt-3 space-y-2">
                        <template x-for="(video, index) in previewVideos" :key="index">
                            <div class="flex items-center gap-2 bg-slate-50 rounded-xl p-2 border border-slate-100 text-xs">
                                <i class="fas fa-video text-blue-500"></i>
                                <span class="truncate flex-1 font-medium text-slate-700" x-text="video.name"></span>
                                <span class="text-slate-400" x-text="video.size"></span>
                            </div>
                        </template>
                    </div>
                    @error('videos') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Submit Button (Di luar nested forms) -->
            <div class="flex items-center gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.galleries.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-6 py-3 rounded-2xl text-xs transition">Batal</a>
                <button type="submit" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold px-8 py-3 rounded-2xl text-xs shadow-lg shadow-purple-500/20 transition">Update Galeri</button>
            </div>
        </div>
    </form>

    <!-- Foto & Video yang Sudah Ada (Ditempatkan TERPISAH di luar <form> update utama) -->
    @if($gallery->photos->count())
    <div class="mt-10 pt-8 border-t border-slate-100">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-4">Foto Saat Ini ({{ $gallery->photos->count() }})</h4>
        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
            @foreach($gallery->photos as $photo)
                <div class="relative group rounded-2xl overflow-hidden border border-slate-200 aspect-square">
                    <img src="{{ asset('storage/' . $photo->image_path) }}" alt="" class="w-full h-full object-cover">
                    <form method="POST" action="{{ route('admin.galleries.photo.destroy', [$gallery, $photo]) }}" class="absolute top-2 right-2" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus foto ini dari galeri?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-rose-500 hover:bg-rose-700 text-white w-7 h-7 rounded-full text-xs flex items-center justify-center shadow transition" title="Hapus foto">
                            <i class="fas fa-trash text-[10px]"></i>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($gallery->videos->count())
    <div class="mt-8 pt-8 border-t border-slate-100">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-4">Video Saat Ini ({{ $gallery->videos->count() }})</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($gallery->videos as $video)
                <div class="relative group bg-slate-900 rounded-2xl overflow-hidden border border-slate-200">
                    <video class="w-full aspect-video object-contain" controls preload="metadata">
                        <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                    </video>
                    <form method="POST" action="{{ route('admin.galleries.video.destroy', [$gallery, $video]) }}" class="absolute top-2 right-2 z-10" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus video ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-rose-500 hover:bg-rose-700 text-white w-7 h-7 rounded-full text-xs flex items-center justify-center shadow transition" title="Hapus video">
                            <i class="fas fa-trash text-[10px]"></i>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

