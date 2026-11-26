@extends('layouts.admin')
@section('title', 'Pengaturan Beranda')

@section('content')
<div class="space-y-6 max-w-5xl" x-data="{
    imagePreview: '{{ $setting->hero_image_url }}',
    hasCustomImage: {{ $setting->hasCustomImage() ? 'true' : 'false' }},
    deleteModalOpen: false,
    fileName: '',
    fileSize: '',
    videoUrl: '{{ old('hero_video_url', $setting->hero_video_url ?? '') }}',
    videoPreviewUrl: '{{ $setting->hero_video_file_url ?? '' }}',
    videoFileName: '',
    videoFileSize: '',
    hasExistingVideoFile: {{ $setting->hasUploadedHeroVideo() ? 'true' : 'false' }},
    removeVideoFile: false,
    videoChosen(event) {
        const file = event.target.files[0];
        if (file) {
            if (this.videoPreviewUrl && this.videoPreviewUrl.startsWith('blob:')) {
                URL.revokeObjectURL(this.videoPreviewUrl);
            }
            this.videoFileName = file.name;
            this.videoFileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
            this.videoPreviewUrl = URL.createObjectURL(file);
            this.removeVideoFile = false;
        }
    },
    resetVideoSelection() {
        if (this.videoPreviewUrl && this.videoPreviewUrl.startsWith('blob:')) {
            URL.revokeObjectURL(this.videoPreviewUrl);
        }
        this.videoFileName = '';
        this.videoFileSize = '';
        this.videoPreviewUrl = this.hasExistingVideoFile && !this.removeVideoFile ? '{{ $setting->hero_video_file_url ?? '' }}' : '';
        const input = document.getElementById('hero_video_file_input');
        if (input) input.value = '';
    },
    toggleRemoveExistingVideo() {
        this.removeVideoFile = !this.removeVideoFile;
        if (this.removeVideoFile) {
            this.resetVideoSelection();
            this.videoPreviewUrl = '';
        } else if (this.hasExistingVideoFile) {
            this.videoPreviewUrl = '{{ $setting->hero_video_file_url ?? '' }}';
        }
    },
    fileChosen(event) {
        const file = event.target.files[0];
        if (file) {
            this.fileName = file.name;
            this.fileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
            const reader = new FileReader();
            reader.onload = (e) => {
                this.imagePreview = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    },
    resetFile() {
        this.imagePreview = '{{ $setting->hero_image_url }}';
        this.fileName = '';
        this.fileSize = '';
        const input = document.getElementById('hero_image_file');
        if (input) input.value = '';
    }
}">

    <!-- Top Banner (Navy & Blue Unified Theme) -->
    <div class="bg-gradient-to-r from-slate-950 via-slate-900 to-blue-950 rounded-2xl sm:rounded-3xl p-5 sm:p-6 text-white shadow-lg border border-slate-800/80 relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 text-sky-300 border border-white/10 px-3 py-1 rounded-full text-xs font-bold mb-2">
                    <i class="fas fa-camera text-[11px]"></i>
                    <span>Tampilan Utama Website</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">Pengaturan Beranda & Hero Section</h1>
                <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-2xl leading-relaxed">
                    Kelola foto siswa, judul headline, tagline ramah anak, serta deskripsi yang tampil di banner utama beranda SDN 2 Karangsari secara mandiri dengan live preview.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white font-bold px-4 py-2.5 rounded-xl text-xs sm:text-sm border border-white/20 transition shadow-xs group">
                    <i class="fas fa-globe text-sky-400 group-hover:rotate-45 transition-transform duration-300"></i>
                    <span>Lihat Website</span>
                    <i class="fas fa-arrow-up-right-from-square text-[10px] text-slate-300"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Form Pengaturan Beranda -->
    <form method="POST" action="{{ route('admin.homepage-settings.update') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- SECTION 1: KELOLA FOTO HERO BERANDA -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shadow-2xs">
                        <i class="fas fa-camera-retro"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Foto Hero Beranda (Sekolah Ramah Anak)</h2>
                        <p class="text-xs text-slate-500">Unggah foto asli siswa di depan sekolah atau saat kegiatan belajar (dengan badge lencana Sekolah Ramah Anak)</p>
                    </div>
                </div>

                <!-- Status Badge -->
                <div>
                    @if($setting->hasCustomImage())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Foto Kustom Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                            <i class="fas fa-circle-info text-blue-500 text-xs"></i>
                            Foto Bawaan Sekolah
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Kiri: Live Preview Foto Hero (Menyerupai Tampilan Asli Website) -->
                <div class="lg:col-span-5 space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Preview Tampilan Foto</label>
                    
                    <div class="relative w-full aspect-[4/3] rounded-3xl overflow-hidden shadow-xl shadow-slate-900/10 border-4 border-white bg-slate-100 group">
                        <img :src="imagePreview" 
                             alt="Preview Hero SDN 2 Karangsari" 
                             class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                        
                        <!-- Floating Badge Ramah Anak (Preview) -->
                        <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-md px-2.5 py-1 rounded-full border border-amber-200 shadow-sm flex items-center gap-1.5 text-[11px] font-black text-amber-900">
                            <i class="fas fa-star text-amber-500 text-[10px]"></i>
                            <span x-text="document.getElementById('hero_badge_text_input')?.value || 'Sekolah Ramah Anak'">Sekolah Ramah Anak</span>
                        </div>

                        <!-- Floating Label Guru & Murid (Preview) -->
                        <div class="absolute bottom-2.5 left-2.5 bg-slate-950/75 backdrop-blur-md px-2.5 py-1 rounded-lg border border-white/20 shadow-sm flex items-center gap-1.5 text-[10px] font-bold text-white">
                            <i class="fas fa-users text-amber-300 text-[10px]"></i>
                            <span>Guru & Murid Bersama</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-400 px-1 pt-1">
                        <span>Rasio optimal: <strong>4:3 (Landscape)</strong></span>
                        <span>Fokus utama: <strong>Wajah & Kegiatan Siswa</strong></span>
                    </div>

                    <!-- Tombol Hapus Foto Kustom (Jika Ada) -->
                    @if($setting->hasCustomImage())
                    <div class="pt-2">
                        <button type="button" 
                                @click="deleteModalOpen = true" 
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">
                            <i class="fas fa-trash-can text-xs"></i>
                            <span>Hapus Foto Kustom & Pakai Foto Bawaan</span>
                        </button>
                    </div>
                    @endif
                </div>

                <!-- Kanan: Form Upload & Pengaturan Foto -->
                <div class="lg:col-span-7 space-y-5">
                    
                    <!-- File Upload Input -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                Unggah / Ganti Foto Siswa <span class="text-xs font-normal text-slate-400">(Opsional jika tidak ingin mengubah)</span>
                            </label>
                            <span x-show="fileName" class="text-xs text-blue-600 font-bold" x-text="fileName + ' (' + fileSize + ')'"></span>
                        </div>

                        <!-- Feedback ketika file baru dipilih -->
                        <div x-show="fileName" class="mb-3 p-3 bg-blue-50 border border-blue-200 rounded-xl flex items-center justify-between text-xs text-blue-900">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-check-circle text-blue-600"></i>
                                <span>Foto baru siap disimpan! Periksa live preview di samping kiri.</span>
                            </div>
                            <button type="button" @click="resetFile()" class="text-xs font-bold text-rose-600 hover:text-rose-800 ml-2">
                                Batal
                            </button>
                        </div>

                        <div class="relative border-2 border-dashed border-slate-200 hover:border-blue-400 rounded-2xl p-5 text-center transition-all bg-slate-50/50 hover:bg-blue-50/20 group">
                            <input type="file" 
                                   name="hero_image" 
                                   id="hero_image_file" 
                                   accept="image/jpeg,image/png,image/jpg,image/webp" 
                                   @change="fileChosen($event)" 
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            
                            <div class="space-y-2 pointer-events-none">
                                <div class="h-12 w-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center mx-auto text-xl group-hover:scale-110 transition-transform shadow-2xs">
                                    <i class="fas fa-cloud-arrow-up"></i>
                                </div>
                                <div class="text-sm font-bold text-slate-800">
                                    Klik di sini untuk memilih foto baru dari komputer
                                </div>
                                <p class="text-xs text-slate-500">
                                    Mendukung format JPG, PNG, atau WebP (Maksimal 5 MB).
                                </p>
                            </div>
                        </div>
                        @error('hero_image') 
                            <span class="text-red-500 text-xs mt-1.5 block font-medium flex items-center gap-1">
                                <i class="fas fa-triangle-exclamation"></i> {{ $message }}
                            </span> 
                        @enderror
                    </div>

                    <!-- Teks Badge Pojok Foto -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Teks Badge Melayang di Pojok Foto
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-amber-500 text-sm">
                                <i class="fas fa-star"></i>
                            </span>
                            <input type="text" 
                                   name="hero_badge_text" 
                                   id="hero_badge_text_input" 
                                   value="{{ old('hero_badge_text', $setting->hero_badge_text ?? 'Sekolah Ramah Anak') }}" 
                                   placeholder="Contoh: Sekolah Ramah Anak" 
                                   class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-semibold focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition">
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Badge kecil dengan kelip bintang di sudut kanan atas foto.</p>
                        @error('hero_badge_text') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <!-- Keterangan Alt Foto (Untuk Aksesibilitas SEO) -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Keterangan Alt Foto (Aksesibilitas / SEO)
                        </label>
                        <input type="text" 
                               name="hero_image_alt" 
                               value="{{ old('hero_image_alt', $setting->hero_image_alt ?? 'Siswa-Siswi Ceria SDN 2 Karangsari') }}" 
                               placeholder="Deskripsi foto untuk pembaca layar & Google" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition">
                        @error('hero_image_alt') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <!-- Mode Tampilan Hero -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Mode Tampilan Sisi Kanan Hero
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition {{ old('hero_layout_mode', $setting->hero_layout_mode ?? 'photo') === 'photo' ? 'border-blue-500 bg-blue-50/40' : 'border-slate-200 bg-white hover:bg-slate-50' }}">
                                <input type="radio" name="hero_layout_mode" value="photo" {{ old('hero_layout_mode', $setting->hero_layout_mode ?? 'photo') === 'photo' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                                <div>
                                    <div class="text-xs font-bold text-slate-800">Mode Foto Siswa</div>
                                    <div class="text-[11px] text-slate-500">Foto siswa + kartu PPDB (Sangat disarankan)</div>
                                </div>
                            </label>

                            <label class="flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition {{ old('hero_layout_mode', $setting->hero_layout_mode ?? 'photo') === 'cards_only' ? 'border-blue-500 bg-blue-50/40' : 'border-slate-200 bg-white hover:bg-slate-50' }}">
                                <input type="radio" name="hero_layout_mode" value="cards_only" {{ old('hero_layout_mode', $setting->hero_layout_mode ?? 'photo') === 'cards_only' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                                <div>
                                    <div class="text-xs font-bold text-slate-800">Mode Kartu Saja</div>
                                    <div class="text-[11px] text-slate-500">Kartu PPDB besar tanpa bingkai foto</div>
                                </div>
                            </label>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- SECTION 2: VIDEO PROFIL SEKOLAH (PUTAR LANGSUNG DI WEBSITE) -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shadow-2xs">
                        <i class="fas fa-film"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Video Profil Sekolah (Putar Langsung di Website)</h2>
                        <p class="text-xs text-slate-500">Unggah file video MP4/WebM agar langsung diputar di website tanpa membuka YouTube, atau gunakan link YouTube sebagai alternatif.</p>
                    </div>
                </div>

                <!-- Status Video Badge & Link -->
                <div class="flex items-center gap-2.5">
                    @if($setting->hasUploadedHeroVideo())
                        <a href="{{ route('public.profile') }}#video-profil" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                            <i class="fas fa-circle-play text-emerald-600 text-sm"></i>
                            <span>Video Lokal Aktif</span>
                            <i class="fas fa-arrow-up-right-from-square text-[9px]"></i>
                        </a>
                    @elseif($setting->hasHeroVideo())
                        <a href="{{ route('public.profile') }}#video-profil" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 transition">
                            <i class="fas fa-play-circle text-blue-600 text-sm"></i>
                            <span>Link YouTube Aktif</span>
                            <i class="fas fa-arrow-up-right-from-square text-[9px]"></i>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-50 text-slate-500 border border-slate-200">
                            <i class="fas fa-video-slash text-slate-400"></i>
                            Belum Ada Video
                        </span>
                    @endif
                </div>
            </div>

            <div class="space-y-6">
                <input type="hidden" name="remove_hero_video_file" :value="removeVideoFile ? '1' : '0'">

                <!-- Upload File Video Langsung (Prioritas Utama) -->
                <div class="rounded-2xl border border-blue-200/80 bg-blue-50/30 p-4 sm:p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <label for="hero_video_file_input" class="block text-xs font-bold uppercase tracking-wider text-blue-900">
                                Unggah File Video Profil (MP4 / WebM / OGG) — Direkomendasikan
                            </label>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Video yang diunggah akan langsung diputar di pemutar internal website (Beranda &amp; Profil Sekolah) tanpa mengarahkan ke YouTube. Maksimal 50 MB.
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-blue-100 text-blue-800 border border-blue-200 self-start sm:self-auto">
                            <i class="fas fa-check-circle text-blue-600"></i>
                            Putar Langsung
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <label for="hero_video_file_input" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm cursor-pointer transition">
                            <i class="fas fa-upload"></i>
                            <span x-text="videoPreviewUrl ? 'Ganti File Video' : 'Pilih File Video MP4/WebM'"></span>
                        </label>
                        <input type="file"
                               name="hero_video_file"
                               id="hero_video_file_input"
                               accept="video/mp4,video/webm,video/ogg"
                               @change="videoChosen($event)"
                               class="hidden">

                        <template x-if="videoFileName">
                            <div class="flex items-center gap-2 text-xs text-slate-700 bg-white px-3 py-2 rounded-xl border border-slate-200">
                                <i class="fas fa-file-video text-blue-600"></i>
                                <span class="font-semibold truncate max-w-[200px]" x-text="videoFileName"></span>
                                <span class="text-slate-400" x-text="'(' + videoFileSize + ')'"></span>
                                <button type="button" @click="resetVideoSelection()" class="text-rose-500 hover:text-rose-700 ml-1" title="Batalkan pilihan">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </template>

                        <template x-if="hasExistingVideoFile && !videoFileName">
                            <button type="button"
                                    @click="toggleRemoveExistingVideo()"
                                    :class="removeVideoFile ? 'bg-slate-200 text-slate-700 hover:bg-slate-300' : 'bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200'"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition">
                                <i class="fas" :class="removeVideoFile ? 'fa-rotate-left' : 'fa-trash-can'"></i>
                                <span x-text="removeVideoFile ? 'Batal Hapus Video' : 'Hapus Video Terunggah'"></span>
                            </button>
                        </template>
                    </div>

                    @error('hero_video_file') <span class="text-red-500 text-xs block font-medium">{{ $message }}</span> @enderror

                    <template x-if="removeVideoFile">
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 font-medium flex items-center gap-2">
                            <i class="fas fa-triangle-exclamation text-amber-600"></i>
                            <span>File video lokal ditandai untuk dihapus. Klik <strong>Simpan Pengaturan</strong> untuk menerapkan.</span>
                        </div>
                    </template>

                    <!-- Pratinjau Video Player -->
                    <template x-if="videoPreviewUrl">
                        <div class="rounded-2xl overflow-hidden border border-slate-200 bg-black aspect-video max-w-xl shadow-md">
                            <video :src="videoPreviewUrl" controls playsinline preload="metadata" class="w-full h-full"></video>
                        </div>
                    </template>
                </div>

                <!-- Alternatif Link YouTube (Opsional) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Alternatif: Tautan / Link Video YouTube (Opsional)
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-base">
                            <i class="fab fa-youtube"></i>
                        </span>
                        <input type="text" 
                               name="hero_video_url" 
                               id="hero_video_url_input" 
                               x-model="videoUrl"
                               value="{{ old('hero_video_url', $setting->hero_video_url) }}" 
                               placeholder="Contoh: https://www.youtube.com/watch?v=... atau https://youtu.be/..." 
                               class="w-full pl-10 pr-4 py-3 rounded-2xl border @error('hero_video_url') border-red-500 @else border-slate-200 @enderror bg-slate-50/50 text-sm font-medium focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5">
                        Digunakan hanya jika file video MP4/WebM belum diunggah. Jika file video sudah diunggah, website otomatis memutar file video secara langsung.
                    </p>
                    @error('hero_video_url') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                @if(!$setting->hasUploadedHeroVideo() && $setting->hasHeroVideo())
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-play"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900 flex items-center gap-2">
                                <span>Menggunakan Fallback YouTube ID:</span>
                                <code class="text-blue-700 bg-blue-50 px-2 py-0.5 rounded font-mono font-bold border border-blue-200/60">{{ $setting->hero_video_youtube_id }}</code>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Unggah file MP4/WebM di atas jika ingin video 100% diputar dari server sendiri tanpa bergantung YouTube.</div>
                        </div>
                    </div>
                    <a href="{{ route('public.profile') }}#video-profil" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 transition border border-sky-200">
                        <i class="fas fa-eye"></i>
                        <span>Lihat di Halaman Profil</span>
                    </a>
                </div>
                @endif

                <!-- Tips Praktis Video Profil Sekolah -->
                <div class="bg-gradient-to-r from-amber-50/70 via-orange-50/50 to-white rounded-2xl p-4.5 border border-amber-200/80">
                    <div class="flex items-start gap-3">
                        <div class="h-8 w-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-sm flex-shrink-0 mt-0.5">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="space-y-1.5 text-xs text-slate-700">
                            <div class="font-bold text-amber-900">Tips Praktis Video Profil Sekolah:</div>
                            <ul class="list-disc list-inside space-y-1 text-slate-600 leading-relaxed text-[11px] sm:text-xs">
                                <li><strong>Durasi &amp; Ukuran Optimal:</strong> Durasi 1–2 menit dengan format MP4 (H.264) terkompresi sekitar 10–30 MB agar cepat diputar di HP pengunjung.</li>
                                <li><strong>Isi Video yang Menarik:</strong> Gerbang &amp; lingkungan asri sekolah, keceriaan kegiatan belajar di kelas, ekstrakurikuler unggulan, sapaan hangat kepala sekolah, dan ajakan mendaftar PPDB.</li>
                                <li><strong>Privasi &amp; Kejelasan:</strong> Tambahkan subtitle/teks berjalan dan pastikan mendapat izin orang tua murid bagi siswa yang tampil.</li>
                                <li><strong>Pemutar Langsung di Website:</strong> Pengunjung cukup klik tombol Play untuk memutar video langsung di Beranda maupun Halaman Profil tanpa keluar ke aplikasi lain.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- SECTION 3: JUDUL HEADLINE & DESKRIPSI HERO -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-slate-100">
                <div class="h-10 w-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg shadow-2xs">
                    <i class="fas fa-heading"></i>
                </div>
                <div>
                    <h2 class="text-lg font-black text-slate-900">Judul Headline & Teks Beranda</h2>
                    <p class="text-xs text-slate-500">Ubah tagline ramah anak, judul utama hero, dan deskripsi visi pembuka</p>
                </div>
            </div>

            <div class="space-y-6">
                
                <!-- Tagline Pill -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Tagline Pill Atas (Pita Ceria)
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-amber-500 text-sm">
                            <i class="fas fa-star"></i>
                        </span>
                        <input type="text" 
                               name="hero_tagline" 
                               value="{{ old('hero_tagline', $setting->hero_tagline ?? 'Sekolah Ramah Anak • Ceria, Berkarakter & Berprestasi') }}" 
                               placeholder="Contoh: Sekolah Ramah Anak • Ceria, Berkarakter & Berprestasi" 
                               class="w-full pl-10 pr-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-semibold focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Tagline berlatar oranye-kuning lembut tepat di atas judul utama.</p>
                    @error('hero_tagline') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- Judul Utama (Hero Headline) -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                    <div class="md:col-span-7">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Judul Utama Baris Pertama & Kedua <span class="text-red-500">*</span>
                        </label>
                        <textarea name="hero_title" 
                                  rows="3" 
                                  required 
                                  placeholder="Mendidik dengan Hati,&#10;Mencetak Generasi" 
                                  class="w-full px-4 py-3 rounded-2xl border @error('hero_title') border-red-500 @else border-slate-200 @enderror bg-slate-50/50 text-sm font-bold text-slate-900 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition leading-snug">{{ old('hero_title', $setting->hero_title ?? "Mendidik dengan Hati,\nMencetak Generasi") }}</textarea>
                        <p class="text-[11px] text-slate-400 mt-1">Gunakan tombol <em>Enter</em> untuk memisahkan baris judul agar rapi.</p>
                        @error('hero_title') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Teks Penutup Highlight (Gradient Ungu/Biru)
                        </label>
                        <input type="text" 
                               name="hero_title_highlight" 
                               value="{{ old('hero_title_highlight', $setting->hero_title_highlight ?? 'Berkarakter & Unggul') }}" 
                               placeholder="Contoh: Berkarakter & Unggul" 
                               class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-extrabold text-blue-700 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition">
                        <p class="text-[11px] text-slate-400 mt-1">Kata kunci ini akan tampil dengan efek warna gradien biru-indigo-ungu yang estetik.</p>
                        @error('hero_title_highlight') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Deskripsi Hero / Visi -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Deskripsi Penjelas / Visi Pembuka
                    </label>
                    <textarea name="hero_description" 
                              rows="3" 
                              placeholder="Mewujudkan ekosistem sekolah ramah anak yang berkarakter, berakhlak mulia, berwawasan lingkungan..." 
                              class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition leading-relaxed">{{ old('hero_description', $setting->hero_description ?? 'Mewujudkan ekosistem sekolah ramah anak yang berkarakter, berakhlak mulia, berwawasan lingkungan, serta berdaya saing tinggi berdasarkan iman dan taqwa.') }}</textarea>
                    <p class="text-[11px] text-slate-400 mt-1">Paragraf pengantar yang tampil di bawah judul utama hero.</p>
                    @error('hero_description') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- Tombol CTA Hero -->
                <div class="pt-2 border-t border-slate-100 max-w-md">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Teks Tombol Utama (Biru)
                        </label>
                        <input type="text" 
                               name="hero_cta_primary_text" 
                               value="{{ old('hero_cta_primary_text', $setting->hero_cta_primary_text ?? 'Profil Lengkap Sekolah') }}" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-semibold focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition">
                    </div>
                </div>

            </div>
        </div>

        <!-- SECTION 4: KETERANGAN KARTU YANG DIPERTAHANKAN -->
        <div class="bg-gradient-to-r from-emerald-50/60 via-blue-50/40 to-slate-50 rounded-3xl p-6 border border-emerald-200/70">
            <div class="flex items-start gap-3.5">
                <div class="h-9 w-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm flex-shrink-0 mt-0.5">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kartu Otomatis Tetap Dipertahankan Sesuai Desain</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Sesuai rekomendasi desain sekolah, kartu <strong>100% Bebas SPP (BOS Reguler)</strong>, 3 mini-stat (Siswa Aktif, Guru & Tendik, Akreditasi), dan <strong>Kartu PPDB Online</strong> di bawah foto tetap terhubung otomatis dengan database kesiswaan dan modul PPDB Anda.
                    </p>
                </div>
            </div>
        </div>

        <!-- Action Submit Bar -->
        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('admin.dashboard') }}" class="px-5 py-3 rounded-2xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-bold text-xs sm:text-sm transition">
                Kembali ke Dashboard
            </a>

            <button type="submit" class="inline-flex items-center gap-2.5 bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-800 hover:from-blue-600 hover:to-indigo-700 text-white font-bold px-7 py-3 rounded-2xl text-xs sm:text-sm shadow-lg shadow-blue-700/20 hover:shadow-xl hover:shadow-blue-700/30 transition-all duration-200">
                <i class="fas fa-check-circle text-amber-300"></i>
                <span>Simpan Pengaturan Beranda</span>
            </button>
        </div>

    </form>

    <!-- MODAL KONFIRMASI HAPUS FOTO KUSTOM -->
    <div x-show="deleteModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" 
         aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="deleteModalOpen" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" 
                 @click="deleteModalOpen = false"></div>

            <div x-show="deleteModalOpen" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-slate-100 text-left overflow-hidden">
                
                <div class="h-12 w-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl mb-4">
                    <i class="fas fa-triangle-exclamation"></i>
                </div>

                <h3 class="text-lg font-black text-slate-900 mb-2">Hapus Foto Kustom?</h3>
                <p class="text-xs text-slate-600 leading-relaxed mb-6">
                    Foto hero yang telah Anda unggah akan dihapus dari server. Tampilan beranda website akan otomatis kembali menggunakan foto resmi bawaan sekolah.
                </p>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" 
                            @click="deleteModalOpen = false" 
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                        Batal
                    </button>
                    
                    <form method="POST" action="{{ route('admin.homepage-settings.destroy-image') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-sm">
                            Ya, Hapus Foto
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
