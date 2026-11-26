@extends('layouts.admin')
@section('title', 'Profil & Pengaturan Sekolah')
@section('content')
<div class="space-y-8 max-w-5xl">

    <!-- Quick Access: Program Sekolah & Transparansi Keuangan -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 rounded-3xl p-6 sm:p-7 text-white shadow-lg border border-slate-700/70">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 pb-4 border-b border-slate-700/60">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-sky-400 bg-sky-400/10 px-2.5 py-1 rounded-full border border-sky-400/20">Modul Terintegrasi Profil</span>
                <h2 class="text-base sm:text-lg font-black text-white mt-1.5">Program Sekolah & Transparansi Keuangan</h2>
                <p class="text-xs text-slate-300 mt-0.5">Kelola data program unggulan dan laporan akuntabilitas dana BOS yang tampil di halaman Profil Sekolah publik.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white/5 hover:bg-white/10 transition border border-white/10 rounded-2xl p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2 text-sky-400 font-bold text-sm">
                            <i class="fas fa-chalkboard-user"></i>
                            <span>Program Sekolah</span>
                        </div>
                        <span class="text-xs font-mono font-bold bg-sky-500/20 text-sky-300 px-2.5 py-0.5 rounded-md border border-sky-500/30">
                            {{ $programCount ?? 0 }} Program
                        </span>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed mb-4">
                        Program unggulan, pembiasaan karakter, adiwiyata, dan kegiatan kemitraan sekolah.
                    </p>
                </div>
                <div class="flex items-center gap-2 pt-2 border-t border-white/10">
                    <a href="{{ route('admin.programs.index') }}" class="flex-1 text-center bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold py-2 px-3 rounded-xl transition shadow-xs">
                        <i class="fas fa-list-check mr-1 text-[11px]"></i> Kelola Program
                    </a>
                    <a href="{{ route('admin.programs.create') }}" class="text-center bg-white/10 hover:bg-white/20 text-white text-xs font-bold py-2 px-3 rounded-xl border border-white/20 transition">
                        <i class="fas fa-plus mr-1 text-[10px]"></i> Tambah
                    </a>
                </div>
            </div>

            <div class="bg-white/5 hover:bg-white/10 transition border border-white/10 rounded-2xl p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2 text-emerald-400 font-bold text-sm">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <span>Transparansi Keuangan</span>
                        </div>
                        <span class="text-xs font-mono font-bold bg-emerald-500/20 text-emerald-300 px-2.5 py-0.5 rounded-md border border-emerald-500/30">
                            {{ $financeCount ?? 0 }} Laporan
                        </span>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed mb-4">
                        Pagu & realisasi dana BOS, RKAS, serta unduhan dokumen PDF akuntabilitas publik.
                    </p>
                </div>
                <div class="flex items-center gap-2 pt-2 border-t border-white/10">
                    <a href="{{ route('admin.finances.index') }}" class="flex-1 text-center bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold py-2 px-3 rounded-xl transition shadow-xs">
                        <i class="fas fa-coins mr-1 text-[11px]"></i> Kelola Keuangan
                    </a>
                    <a href="{{ route('admin.finances.create') }}" class="text-center bg-white/10 hover:bg-white/20 text-white text-xs font-bold py-2 px-3 rounded-xl border border-white/20 transition">
                        <i class="fas fa-plus mr-1 text-[10px]"></i> Tambah
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access: Foto Hero Beranda (Guru & Murid) & Video Profil Sekolah -->
    <div class="bg-gradient-to-r from-amber-500/15 via-amber-500/5 to-slate-900/40 rounded-3xl p-5 sm:p-6 text-white border border-amber-400/40 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="relative w-20 h-16 sm:w-24 sm:h-18 rounded-2xl overflow-hidden border-2 border-amber-400 shadow-md flex-shrink-0 bg-slate-800">
                <img src="{{ $homepageSetting->hero_image_url }}" alt="Foto Hero Beranda" class="w-full h-full object-cover">
                <div class="absolute top-1 right-1 bg-white/95 px-1 py-0.2 rounded-full text-[8px] font-black text-amber-900 border border-amber-200">
                    ★
                </div>
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400/20 text-amber-300 border border-amber-400/30 mb-1">
                    <i class="fas fa-camera text-amber-300"></i>
                    <span>Tampilan Depan Website</span>
                </div>
                <h3 class="text-sm sm:text-base font-black text-white">Foto Hero Beranda & Video Profil Sekolah</h3>
                <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">
                    Kelola foto autentik kebersamaan guru dan murid di hero beranda, video profil resmi (tampil di Profil Sekolah), serta headline sekolah ramah anak.
                </p>
            </div>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('admin.homepage-settings.index') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black px-5 py-2.5 rounded-xl text-xs shadow-md shadow-amber-500/25 transition">
                <i class="fas fa-sliders text-xs"></i>
                <span>Kelola Foto Hero & Video Profil</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="space-y-8">
        
        <!-- Identitas Sekolah -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-slate-100">
                <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg">
                    <i class="fas fa-school"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Identitas Sekolah</h3>
                    <p class="text-xs text-slate-400">Informasi umum dan legalitas sekolah</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Sekolah <span class="text-red-500">*</span></label>
                    <input type="text" name="school_name" value="{{ old('school_name', $profile->name) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('school_name') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                    @error('school_name') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">NPSN</label>
                    <input type="text" name="npsn" value="{{ old('npsn', $profile->npsn) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('npsn') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm font-mono focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                    @error('npsn') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Alamat Lengkap</label>
                    <input type="text" name="address" value="{{ old('address', $profile->address) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('address') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                    @error('address') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nomor Telepon / WA</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('phone') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                    @error('phone') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Email Resmi</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('email') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                    @error('email') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Peringkat Akreditasi</label>
                    <input type="text" name="accreditation" value="{{ old('accreditation', $profile->accreditation ?? 'A') }}" placeholder="Contoh: A (Unggul)" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                </div>
                <div x-data="imageCropper({ aspectRatio: NaN, fieldName: 'logo', previewHeight: 'h-16' })">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Logo Resmi Sekolah</label>
                    <input type="file" name="logo" accept="image/*" x-ref="hiddenInput" @change="selectFile($event)" class="hidden">
                    @if($profile->logo)
                        <div x-show="!preview" class="mb-3 flex items-center gap-3">
                            <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" class="h-14 w-14 rounded-xl object-cover border border-slate-200 shadow-sm">
                            <span class="text-xs text-slate-500 font-medium">Logo saat ini</span>
                        </div>
                    @endif
                    <div x-show="preview" class="mb-3 relative group inline-block">
                        <img :src="preview" alt="Logo" class="h-14 w-14 rounded-xl object-cover border border-slate-200 shadow-sm">
                        <button type="button" @click="removePreview()" class="absolute -top-2 -right-2 bg-rose-500 hover:bg-rose-700 text-white w-5 h-5 rounded-full text-[10px] flex items-center justify-center transition"><i class="fas fa-times"></i></button>
                    </div>
                    <button type="button" @click="$refs.hiddenInput.click()" class="inline-flex items-center gap-2 border border-slate-200 hover:border-sky-400 bg-slate-50 hover:bg-sky-50/50 rounded-2xl px-4 py-2.5 text-xs font-bold text-slate-600 hover:text-sky-600 transition">
                        <i class="fas fa-cloud-upload-alt"></i> <span x-text="preview ? 'Ganti File Logo' : 'Unggah Logo Baru'"></span>
                    </button>
                    @error('logo') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror

                    <div x-show="showModal" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4" @keydown.escape.window="cancel()" style="display: none;">
                        <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
                            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                                <h3 class="font-bold text-slate-800 text-sm">Sesuaikan Ukuran Logo</h3>
                                <button @click="cancel()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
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
            </div>
        </div>

        <!-- Foto Hero Beranda (Sekolah Ramah Anak) -->
        <div class="bg-white rounded-3xl border-2 border-amber-200/90 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg shadow-2xs">
                        <i class="fas fa-camera-retro"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-lg font-black text-slate-900">Foto Utama Beranda (Sekolah Ramah Anak)</h3>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-300">
                                <i class="fas fa-star text-amber-500 text-[9px]"></i> {{ $homepageSetting->hero_badge_text ?: 'Sekolah Ramah Anak' }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">Unggah foto baru langsung di sini atau kelola lebih detail di menu Beranda</p>
                    </div>
                </div>

                <a href="{{ route('admin.homepage-settings.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-950 text-xs font-bold border border-amber-200 transition">
                    <i class="fas fa-sliders text-xs text-amber-600"></i>
                    <span>Pengaturan Beranda Lengkap</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <div class="md:col-span-5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Foto Saat Ini</label>
                    <div class="relative w-full aspect-[4/3] rounded-2xl overflow-hidden border-2 border-amber-300 shadow-md bg-slate-100">
                        <img src="{{ $homepageSetting->hero_image_url }}" alt="Foto Hero Beranda" class="w-full h-full object-cover">
                        <div class="absolute top-2.5 right-2.5 bg-white/95 backdrop-blur-md px-2.5 py-1 rounded-full border border-amber-200 shadow-xs flex items-center gap-1.5 text-[10px] font-black text-amber-900">
                            <i class="fas fa-star text-amber-500 text-[9px]"></i>
                            <span>{{ $homepageSetting->hero_badge_text ?: 'Sekolah Ramah Anak' }}</span>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Tampil di beranda utama di samping judul headline.</p>
                </div>

                <div class="md:col-span-7 space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Pilih Foto Siswa / Sekolah Baru
                        </label>
                        <input type="file" 
                               name="hero_image" 
                               accept="image/jpeg,image/png,image/jpg,image/webp" 
                               class="w-full px-3 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-slate-950 hover:file:bg-amber-600 transition">
                        <p class="text-[11px] text-slate-400 mt-1">Format gambar: JPG, PNG, atau WebP (maksimal 5 MB). Rasio optimal landscape 4:3.</p>
                        @error('hero_image') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Teks Badge Pojok Foto
                        </label>
                        <input type="text" 
                               name="hero_badge_text" 
                               value="{{ old('hero_badge_text', $homepageSetting->hero_badge_text ?? 'Sekolah Ramah Anak') }}" 
                               placeholder="Contoh: Sekolah Ramah Anak" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-bold text-amber-900 focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-500/10 transition">
                        <p class="text-[11px] text-slate-400 mt-1">Lencana melayang di pojok kanan atas foto hero beranda.</p>
                        @error('hero_badge_text') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-3.5 mb-5 pb-3 border-b border-slate-100">
                    <div class="h-9 w-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900">Visi Sekolah</h3>
                </div>
                <div>
                    <textarea name="vision" rows="6" placeholder="Tuliskan visi sekolah..." class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('vision') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all leading-relaxed">{{ old('vision', $profile->vision) }}</textarea>
                    @error('vision') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-3.5 mb-5 pb-3 border-b border-slate-100">
                    <div class="h-9 w-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900">Misi Sekolah</h3>
                </div>
                <div>
                    <textarea name="mission" rows="6" placeholder="Tuliskan butir-butir misi sekolah per baris..." class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('mission') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all leading-relaxed">{{ old('mission', $profile->mission) }}</textarea>
                    @error('mission') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Sambutan & Kepala Sekolah -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-slate-100">
                <div class="h-10 w-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Kepala Sekolah & Sambutan</h3>
                    <p class="text-xs text-slate-400">Data pimpinan dan sambutan di halaman utama</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Kepala Sekolah</label>
                        <input type="text" name="principal_name" value="{{ old('principal_name', $profile->principal_name) }}" placeholder="Contoh: Budi Santoso, S.Pd., M.Pd." class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('principal_name') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                        @error('principal_name') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div x-data="imageCropper({ aspectRatio: 3/4, fieldName: 'principal_photo', previewHeight: 'h-16' })">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Foto Kepala Sekolah (Rasio 3:4)</label>
                        <input type="file" name="principal_photo" accept="image/*" x-ref="hiddenInput" @change="selectFile($event)" class="hidden">
                        @if($profile->principal_photo)
                            <div x-show="!preview" class="mb-3 flex items-center gap-3">
                                <img src="{{ asset('storage/' . $profile->principal_photo) }}" alt="Foto" class="h-14 w-12 rounded-xl object-cover border border-slate-200 shadow-sm">
                                <span class="text-xs text-slate-500 font-medium">Foto saat ini</span>
                            </div>
                        @endif
                        <div x-show="preview" class="mb-3 relative group inline-block">
                            <img :src="preview" alt="Foto" class="h-14 w-12 rounded-xl object-cover border border-slate-200 shadow-sm">
                            <button type="button" @click="removePreview()" class="absolute -top-2 -right-2 bg-rose-500 hover:bg-rose-700 text-white w-5 h-5 rounded-full text-[10px] flex items-center justify-center transition"><i class="fas fa-times"></i></button>
                        </div>
                        <button type="button" @click="$refs.hiddenInput.click()" class="inline-flex items-center gap-2 border border-slate-200 hover:border-purple-400 bg-slate-50 hover:bg-purple-50/50 rounded-2xl px-4 py-2.5 text-xs font-bold text-slate-600 hover:text-purple-600 transition">
                            <i class="fas fa-cloud-upload-alt"></i> <span x-text="preview ? 'Ganti Foto' : 'Unggah Foto Kepsek'"></span>
                        </button>
                        @error('principal_photo') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror

                        <div x-show="showModal" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4" @keydown.escape.window="cancel()" style="display: none;">
                            <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
                                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                                    <h3 class="font-bold text-slate-800 text-sm">Sesuaikan Foto Kepala Sekolah</h3>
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
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Teks Sambutan Kepala Sekolah</label>
                    <textarea name="principal_welcome" rows="6" placeholder="Tuliskan kata sambutan kepala sekolah..." class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('principal_welcome') ? 'border-red-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all leading-relaxed">{{ old('principal_welcome', $profile->principal_welcome) }}</textarea>
                    @error('principal_welcome') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Social Media Settings -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-slate-100">
                <div class="h-10 w-10 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center text-lg">
                    <i class="fas fa-share-nodes"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Tautan Media Sosial</h3>
                    <p class="text-xs text-slate-400">Akun media sosial resmi yang ditampilkan di footer</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        <i class="fab fa-facebook text-blue-600 mr-1"></i> Facebook URL
                    </label>
                    <input type="text" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}" placeholder="https://facebook.com/..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        <i class="fab fa-instagram text-pink-600 mr-1"></i> Instagram URL
                    </label>
                    <input type="text" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}" placeholder="https://instagram.com/..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        <i class="fab fa-youtube text-red-600 mr-1"></i> YouTube URL
                    </label>
                    <input type="text" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube'] ?? '') }}" placeholder="https://youtube.com/..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                </div>
            </div>
        </div>

        <!-- Submit Button Action -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600 text-white font-black text-sm px-8 py-4 rounded-2xl shadow-xl shadow-sky-500/20 hover:shadow-sky-500/40 hover:scale-[1.02] transition-all">
                <i class="fas fa-save"></i>
                <span>Simpan Semua Perubahan</span>
            </button>
        </div>

    </div>
</form>
</div>
@endsection

