@extends('layouts.admin')
@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Tambah Pengumuman Baru</h3>
    <form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                <input type="text" name="title" value="{{ old('title') }}" class="border {{ $errors->has('title') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konten</label>
                <textarea name="content" rows="8" class="border {{ $errors->has('content') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('content') }}</textarea>
                @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">File Lampiran</label>
                <input type="file" name="attachment_file" class="border {{ $errors->has('attachment_file') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full">
                @error('attachment_file') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Terbit</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="border {{ $errors->has('published_at') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('published_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Expired</label>
                    <input type="datetime-local" name="expired_at" value="{{ old('expired_at') }}" class="border {{ $errors->has('expired_at') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('expired_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.announcements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection
