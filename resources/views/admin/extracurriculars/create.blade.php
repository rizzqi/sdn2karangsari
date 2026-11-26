@extends('layouts.admin')
@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Tambah Ekstrakurikuler</h3>
    <form method="POST" action="{{ route('admin.extracurriculars.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ekskul</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="4" class="border {{ $errors->has('description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                    @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div x-data="imageCropper({ aspectRatio: 16/9, fieldName: 'image', previewHeight: 'h-40' })">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                        <input type="file" name="image" accept="image/*" x-ref="hiddenInput" @change="selectFile($event)" class="hidden">
                        <div class="flex items-center gap-3">
                            <button type="button" @click="$refs.hiddenInput.click()" class="border border-dashed border-gray-300 hover:border-blue-400 rounded-lg px-4 py-3 w-full text-left text-sm text-gray-500 hover:text-blue-600 transition">
                                <i class="fas fa-cloud-upload-alt mr-2"></i> Pilih Gambar (16:9)
                            </button>
                            <button type="button" x-show="preview" @click="removePreview()" class="text-red-500 hover:text-red-700 text-sm"><i class="fas fa-times"></i> Hapus</button>
                        </div>
                        <div x-show="preview" class="mt-2">
                            <img :src="preview" class="w-full h-40 object-cover rounded-lg">
                        </div>
                        @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                        <div x-show="showModal" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4" @keydown.escape.window="cancel()">
                            <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden">
                                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-800">Crop Gambar</h3>
                                    <button @click="cancel()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-lg"></i></button>
                                </div>
                                <div class="p-6 flex justify-center bg-gray-50">
                                    <img x-ref="cropImage" x-bind:src="cropSource" class="max-h-[60vh] max-w-full">
                                </div>
                                <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                                    <button @click="cancel()" type="button" class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Batal</button>
                                    <button @click="crop()" type="button" class="px-5 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition"><i class="fas fa-crop-alt mr-1"></i> Gunakan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal</label>
                            <input type="text" name="schedule" value="{{ old('schedule') }}" placeholder="contoh: Sabtu, 07.00 - 09.00" class="border {{ $errors->has('schedule') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('schedule') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pembina</label>
                            <input type="text" name="coach" value="{{ old('coach') }}" class="border {{ $errors->has('coach') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('coach') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="border {{ $errors->has('sort_order') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('sort_order') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', 0) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label class="text-sm font-medium text-gray-700">Aktifkan</label>
                </div>
                <div class="flex gap-2 pt-4">
                    <a href="{{ route('admin.extracurriculars.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">Batal</a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
