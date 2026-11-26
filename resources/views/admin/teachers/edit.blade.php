@extends('layouts.admin')
@section('title', 'Edit Data Guru')
@section('content')

<div class="max-w-4xl mx-auto space-y-6" x-data="{
    photoPreview: '{{ $teacher->photo ? asset('storage/' . $teacher->photo) : '' }}',
    photoSize: null,
    isResizing: false,
    processPhoto(event) {
        const file = event.target.files[0];
        if (!file) return;
        this.isResizing = true;
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = new Image();
            img.onload = () => {
                const canvas = document.createElement('canvas');
                const maxDim = 600;
                let w = img.width;
                let h = img.height;
                if (w > maxDim || h > maxDim) {
                    if (w > h) {
                        h = Math.round((h * maxDim) / w);
                        w = maxDim;
                    } else {
                        w = Math.round((w * maxDim) / h);
                        h = maxDim;
                    }
                }
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);
                canvas.toBlob((blob) => {
                    const resizedFile = new File([blob], file.name.replace(/\.[^/.]+$/, '') + '.jpg', {
                        type: 'image/jpeg',
                        lastModified: Date.now()
                    });
                    const dt = new DataTransfer();
                    dt.items.add(resizedFile);
                    this.$refs.actualPhotoInput.files = dt.files;
                    this.photoPreview = canvas.toDataURL('image/jpeg', 0.85);
                    this.photoSize = (blob.size / 1024).toFixed(0) + ' KB';
                    this.isResizing = false;
                }, 'image/jpeg', 0.85);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    },
    removePhoto() {
        this.photoPreview = null;
        this.photoSize = null;
        this.$refs.actualPhotoInput.value = '';
    }
}">

    <!-- Header & Navigasi Balik -->
    <div class="flex items-center justify-between pb-4 border-b border-slate-200/90">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('admin.teachers.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1">
                    <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke Data Guru
                </a>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Edit Guru: {{ $teacher->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui profil atau foto tenaga pendidik</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold rounded-full {{ $teacher->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
            <span class="h-2 w-2 rounded-full {{ $teacher->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
            {{ $teacher->is_active ? 'Guru Aktif' : 'Nonaktif' }}
        </span>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-xs">
        <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                        Nama Lengkap Beserta Gelar <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200 bg-slate-50/30' }} text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition font-medium" required>
                    @error('name') <span class="text-rose-500 text-xs mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">NIP / NUPTK (Opsional)</label>
                    <input type="text" name="nip" value="{{ old('nip', $teacher->nip) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/30 text-sm font-mono focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Jabatan / Guru Mapel</label>
                    <input type="text" name="position" value="{{ old('position', $teacher->position ?: $teacher->subject) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/30 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition font-medium">
                </div>
            </div>

            <!-- Upload Pas Foto dengan Otomatis Diperkecil (Auto-Resize Canvas) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                    Foto Profil Guru
                </label>
                <input type="file" accept="image/*" @change="processPhoto($event)" class="hidden" x-ref="photoChooser">
                <input type="file" name="photo" class="hidden" x-ref="actualPhotoInput">

                <div class="border-2 border-dashed border-slate-200 hover:border-blue-400 rounded-2xl p-5 text-center bg-slate-50/40 transition">
                    <template x-if="!photoPreview">
                        <div class="space-y-2">
                            <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto text-lg">
                                <i class="fa-solid fa-camera"></i>
                            </div>
                            <button type="button" @click="$refs.photoChooser.click()" class="text-xs font-bold text-blue-600 hover:text-blue-700 underline block mx-auto">
                                Unggah Foto Baru
                            </button>
                            <p class="text-[11px] text-slate-400">
                                ✓ Foto otomatis diperkecil & dioptimalkan
                            </p>
                        </div>
                    </template>

                    <template x-if="photoPreview">
                        <div class="space-y-3">
                            <img :src="photoPreview" class="h-28 w-28 rounded-xl object-cover mx-auto border-2 border-blue-400 shadow-sm">
                            <div class="flex items-center justify-center gap-2">
                                <template x-if="photoSize">
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                                        <i class="fas fa-check text-[10px]"></i> Siap diupload (<span x-text="photoSize"></span>)
                                    </span>
                                </template>
                                <button type="button" @click="$refs.photoChooser.click()" class="text-xs font-bold text-slate-600 hover:text-slate-800 px-2.5 py-1 rounded-md bg-slate-100 hover:bg-slate-200 transition">Ganti Foto</button>
                                <button type="button" @click="removePhoto()" class="text-xs font-bold text-rose-600 hover:text-rose-700 px-2.5 py-1 rounded-md bg-rose-50 hover:bg-rose-100 transition">Hapus Foto</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Status Aktif -->
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $teacher->is_active) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                    <span class="text-xs font-semibold text-slate-700">Status Guru Aktif Mengajar</span>
                </label>
            </div>

            <!-- Tombol Simpan -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-between gap-3">
                <a href="{{ route('admin.teachers.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition">
                    <i class="fas fa-check text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
