@extends('layouts.admin')
@section('title', 'Edit Data Siswa')
@section('content')

<div class="max-w-4xl mx-auto space-y-6" x-data="{
    step: 1,
    photoPreview: '{{ $student->photo ? asset('storage/' . $student->photo) : '' }}',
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
                <a href="{{ route('admin.students.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1">
                    <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke Data Siswa
                </a>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Edit Siswa: {{ $student->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi pokok, kelas, atau pas foto siswa</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold rounded-full {{ $student->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
            <span class="h-2 w-2 rounded-full {{ $student->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
            {{ $student->is_active ? 'Siswa Aktif' : 'Nonaktif' }}
        </span>
    </div>

    <!-- Form Bertahap -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        
        <!-- Tab Navigasi Langkah -->
        <div class="flex border-b border-slate-200/80 bg-slate-50/60 text-xs font-semibold">
            <button type="button" @click="step = 1" class="flex-1 py-3 px-4 text-center border-b-2 transition flex items-center justify-center gap-2" :class="step === 1 ? 'border-blue-600 text-blue-700 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'">
                <span class="h-5 w-5 rounded-full flex items-center justify-center text-[10px]" :class="step === 1 ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-600'">1</span>
                <span>Data Pokok (Wajib)</span>
            </button>
            <button type="button" @click="step = 2" class="flex-1 py-3 px-4 text-center border-b-2 transition flex items-center justify-center gap-2" :class="step === 2 ? 'border-blue-600 text-blue-700 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'">
                <span class="h-5 w-5 rounded-full flex items-center justify-center text-[10px]" :class="step === 2 ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-600'">2</span>
                <span>Data Tambahan & Foto (Opsional)</span>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.students.update', $student) }}" enctype="multipart/form-data" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <!-- ================= LANGKAH 1: DATA POKOK ================= -->
            <div x-show="step === 1" class="space-y-5">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-800">1. Data Pokok Peserta Didik</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Nama dan kelas wajib diisi.</p>
                </div>

                <!-- Nama Siswa -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                        Nama Lengkap Siswa <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200 bg-slate-50/30' }} text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition font-medium" required>
                    @error('name') <span class="text-rose-500 text-xs mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Kelas -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                            Rombel / Kelas <span class="text-rose-500">*</span>
                        </label>
                        <select name="class_id" class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('class_id') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200 bg-slate-50/30' }} text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition font-medium text-slate-700" required>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}" {{ old('class_id', $student->class_id) == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                            @endforeach
                        </select>
                        @error('class_id') <span class="text-rose-500 text-xs mt-1 block font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Jenis Kelamin -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                            Jenis Kelamin <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-3 mt-1">
                            <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition text-xs font-semibold text-slate-700">
                                <input type="radio" name="gender" value="L" {{ old('gender', $student->gender) === 'L' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                                <span>Laki-laki</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition text-xs font-semibold text-slate-700">
                                <input type="radio" name="gender" value="P" {{ old('gender', $student->gender) === 'P' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                                <span>Perempuan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Langkah 1 -->
                <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <button type="button" @click="step = 2" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                        <span>Lanjut ke Foto & NIS &rarr;</span>
                    </button>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition">
                        <i class="fas fa-check text-xs"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>

            <!-- ================= LANGKAH 2: DATA TAMBAHAN & FOTO ================= -->
            <div x-show="step === 2" class="space-y-5" style="display: none;">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-800">2. Identitas Tambahan & Pas Foto (Opsional)</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Lengkapi NIS, NISN, atau ganti pas foto siswa.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">NIS / NIPD <span class="text-rose-500">*</span></label>
                        <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/30 text-sm font-mono focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition" required>
                        @error('nis') <span class="text-rose-500 text-xs mt-1 block font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">NISN (10 Digit)</label>
                        <input type="text" name="nisn" value="{{ old('nisn', $student->nisn) }}" placeholder="Nomor Induk Nasional" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/30 text-sm font-mono focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/30 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition text-slate-700">
                    </div>
                </div>

                <!-- Upload Pas Foto dengan Otomatis Diperkecil (Auto-Resize Canvas) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                        Pas Foto Siswa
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
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $student->is_active) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                        <span class="text-xs font-semibold text-slate-700">Status Siswa Aktif</span>
                    </label>
                </div>

                <!-- Tombol Aksi Langkah 2 -->
                <div class="pt-6 border-t border-slate-100 flex items-center justify-between gap-3">
                    <button type="button" @click="step = 1" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                        <i class="fas fa-arrow-left text-[10px]"></i>
                        <span>Kembali ke Data Pokok</span>
                    </button>
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition">
                        <i class="fas fa-check text-xs"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

@endsection
