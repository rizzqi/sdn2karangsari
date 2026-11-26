@extends('layouts.admin')
@section('title', 'Tambah Siswa')
@section('content')

<div class="max-w-4xl mx-auto space-y-6" x-data="{
    step: 1,
    photoPreview: null,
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
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Tambah Siswa</h1>
            <p class="text-xs text-slate-500 mt-0.5">Cukup isi data pokok untuk mendaftarkan siswa baru secara cepat</p>
        </div>
    </div>

    <!-- Opsi Import Excel Cepat (Sangat Terlihat & Praktis) -->
    <div class="p-4 sm:p-5 rounded-2xl bg-blue-50/70 border border-blue-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-3.5">
            <div class="h-10 w-10 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0 text-base shadow-xs">
                <i class="fa-solid fa-file-excel"></i>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900">Punya data siswa banyak dari Dapodik?</h4>
                <p class="text-xs text-slate-500 mt-0.5">Unggah file Excel langsung tanpa perlu mengisi form satu per satu.</p>
            </div>
        </div>
        <a href="{{ route('admin.students.import.form') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex-shrink-0">
            <i class="fas fa-upload text-[11px]"></i>
            <span>Import File Excel</span>
        </a>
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

        <form method="POST" action="{{ route('admin.students.store') }}" enctype="multipart/form-data" class="p-6 sm:p-8">
            @csrf

            <!-- ================= LANGKAH 1: DATA POKOK (MINIMAL) ================= -->
            <div x-show="step === 1" class="space-y-5">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-800">1. Data Pokok Peserta Didik</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Isian wajib hanya nama dan kelas. Sisanya bisa dilengkapi nanti.</p>
                </div>

                <!-- Nama Siswa -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                        Nama Lengkap Siswa <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Muhammad Rizki Pratama" class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200 bg-slate-50/30' }} text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition font-medium" required autofocus>
                    @error('name') <span class="text-rose-500 text-xs mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Kelas -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                            Rombel / Kelas <span class="text-rose-500">*</span>
                        </label>
                        <select name="class_id" class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('class_id') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200 bg-slate-50/30' }} text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition font-medium text-slate-700" required>
                            <option value="">-- Pilih Rombel / Kelas --</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}" {{ old('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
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
                                <input type="radio" name="gender" value="L" {{ old('gender', 'L') === 'L' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                                <span>Laki-laki</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition text-xs font-semibold text-slate-700">
                                <input type="radio" name="gender" value="P" {{ old('gender') === 'P' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                                <span>Perempuan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Langkah 1 -->
                <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-slate-400">
                        <i class="fas fa-info-circle text-blue-500 mr-1"></i> NIS otomatis dibuatkan sistem jika tidak diisi manual.
                    </p>
                    <div class="flex items-center gap-2.5 w-full sm:w-auto">
                        <button type="button" @click="step = 2" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                            <span>Tambah Foto & NIS &rarr;</span>
                        </button>
                        <button type="submit" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition">
                            <i class="fas fa-check text-xs"></i>
                            <span>Simpan Siswa</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ================= LANGKAH 2: DATA TAMBAHAN & FOTO (OPSIONAL) ================= -->
            <div x-show="step === 2" class="space-y-5" style="display: none;">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-800">2. Identitas Tambahan & Pas Foto (Opsional)</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Boleh dilewati jika belum memiliki kelengkapan NISN atau foto.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">NIS / NIPD</label>
                        <input type="text" name="nis" value="{{ old('nis') }}" placeholder="Otomatis jika kosong" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/30 text-sm font-mono focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                        @error('nis') <span class="text-rose-500 text-xs mt-1 block font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">NISN (10 Digit)</label>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" placeholder="Nomor Induk Nasional" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/30 text-sm font-mono focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/30 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition text-slate-700">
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
                                    Pilih Foto dari Komputer / HP
                                </button>
                                <p class="text-[11px] text-slate-400">
                                    ✓ Foto otomatis diperkecil & dioptimalkan agar hemat penyimpanan
                                </p>
                            </div>
                        </template>

                        <template x-if="photoPreview">
                            <div class="space-y-3">
                                <img :src="photoPreview" class="h-28 w-28 rounded-xl object-cover mx-auto border-2 border-blue-400 shadow-sm">
                                <div class="flex items-center justify-center gap-2">
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                                        <i class="fas fa-check text-[10px]"></i> Siap diupload (<span x-text="photoSize"></span>)
                                    </span>
                                    <button type="button" @click="$refs.photoChooser.click()" class="text-xs font-bold text-slate-600 hover:text-slate-800 px-2.5 py-1 rounded-md bg-slate-100 hover:bg-slate-200 transition">Ganti</button>
                                    <button type="button" @click="removePhoto()" class="text-xs font-bold text-rose-600 hover:text-rose-700 px-2.5 py-1 rounded-md bg-rose-50 hover:bg-rose-100 transition">Hapus</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Status Aktif -->
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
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
                        <span>Simpan Data Siswa</span>
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

@endsection
