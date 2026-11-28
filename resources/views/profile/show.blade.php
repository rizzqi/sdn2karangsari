@extends('layouts.app')

@section('title', 'Profil Sekolah - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Profil Sekolah"
    eyebrow="Tentang Sekolah"
    :subtitle="'Mengenal lebih dekat sejarah, visi, misi, dan komitmen ' . $profile->name . ' dalam mencerdaskan tunas bangsa.'"
    :breadcrumbs="[['label' => 'Profil Sekolah']]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <div class="lg:col-span-8 space-y-7">

            @php
                $profileVideoSetting = $homepageSetting ?? \App\Models\HomepageSetting::instance();
            @endphp

            @if($profileVideoSetting->hasHeroVideo())
            <div id="video-profil" class="bg-white rounded-2xl border border-blue-100 p-6 sm:p-8 scroll-mt-24">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-blue-100">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8]">Dokumenter &amp; Tur Sekolah</p>
                        <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mt-0.5">Video Profil Resmi Sekolah</h2>
                    </div>
                    <span class="inline-flex items-center gap-2 text-xs font-semibold text-[#0B2A5B] bg-[#EEF4FF] px-3 py-1.5 rounded-full border border-blue-100 self-start sm:self-auto">
                        Putar Langsung di Website
                    </span>
                </div>

                <p class="text-slate-600 text-sm leading-relaxed mb-5">
                    Mengenal lebih dekat suasana belajar yang ceria, lingkungan sekolah yang ramah anak, serta dedikasi pendidik {{ $profile->name }} melalui tayangan video profil berikut.
                </p>

                <div x-data="{
                    isPlaying: false,
                    playVideo() {
                        this.isPlaying = true;
                        this.$nextTick(() => {
                            if (this.$refs.profileHeroVideo) {
                                this.$refs.profileHeroVideo.play().catch(() => {});
                            }
                        });
                    }
                }" 
                x-init="
                    if (window.location.hash === '#video-profil' || new URLSearchParams(window.location.search).get('play') === '1') {
                        setTimeout(() => { playVideo(); }, 400);
                    }
                "
                x-on:play-profile-video.window="playVideo()"
                class="relative w-full aspect-video rounded-2xl overflow-hidden border border-blue-100 bg-slate-950 group shadow-[0_18px_40px_-14px_rgba(11,42,91,0.18)]">
                    
                    <template x-if="!isPlaying">
                        <div class="relative w-full h-full cursor-pointer select-none" @click="playVideo()">
                            @if($profileVideoSetting->hasUploadedHeroVideo())
                                <img src="{{ $profileVideoSetting->hero_image_url }}" 
                                     alt="Thumbnail Video Profil {{ $profile->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     loading="lazy">
                            @else
                                <img src="https://img.youtube.com/vi/{{ $profileVideoSetting->hero_video_youtube_id }}/maxresdefault.jpg" 
                                     onerror="this.src='https://img.youtube.com/vi/{{ $profileVideoSetting->hero_video_youtube_id }}/hqdefault.jpg'"
                                     alt="Thumbnail Video Profil {{ $profile->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     loading="lazy">
                            @endif
                            
                            <div class="absolute inset-0 bg-[#0B2A5B]/35 group-hover:bg-[#0B2A5B]/45 transition-colors"></div>

                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-3">
                                <div class="w-16 h-16 rounded-full bg-[#FFC21A] text-[#0B2A5B] flex items-center justify-center border-2 border-white shadow-lg group-hover:scale-105 transition-transform">
                                    <i class="fas fa-play text-xl ml-1"></i>
                                </div>
                                <span class="bg-white/85 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/80 text-[#0B2A5B] text-xs sm:text-sm font-semibold">
                                    Putar Video Profil
                                </span>
                            </div>
                        </div>
                    </template>

                    <template x-if="isPlaying">
                        @if($profileVideoSetting->hasUploadedHeroVideo())
                            <video x-ref="profileHeroVideo"
                                   controls
                                   autoplay
                                   playsinline
                                   preload="auto"
                                   poster="{{ $profileVideoSetting->hero_image_url }}"
                                   class="w-full h-full object-contain bg-black">
                                <source src="{{ $profileVideoSetting->hero_video_file_url }}" type="video/mp4">
                                Browser Anda tidak mendukung pemutar video.
                            </video>
                        @else
                            <iframe src="{{ $profileVideoSetting->hero_video_embed_url }}" 
                                    title="Video Profil Resmi {{ $profile->name }}" 
                                    class="w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                    allowfullscreen>
                            </iframe>
                        @endif
                    </template>

                </div>
            </div>
            @endif

            @if($profile->vision || $profile->mission)
            <div class="bg-white rounded-2xl border border-blue-100 p-6 sm:p-8">

                @if($profile->vision)
                <div class="mb-8">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] mb-1">Arah &amp; Cita-Cita</p>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mb-4">Visi Sekolah</h2>
                    <blockquote class="p-5 rounded-xl bg-[#EEF4FF] border-l-4 border-[#FFC21A] text-[#0B2A5B] font-serif italic leading-relaxed sm:text-lg">
                        "{!! nl2br(e($profile->vision)) !!}"
                    </blockquote>
                </div>
                @endif

                @if($profile->mission)
                <div class="pt-7 border-t border-blue-100">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] mb-1">Langkah Nyata</p>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mb-4">Misi Sekolah</h2>
                    <ol class="space-y-3">
                        @foreach(explode("\n", $profile->mission) as $m)
                            @if(trim($m))
                                <li class="flex items-start gap-3 p-3.5 rounded-xl bg-[#EEF4FF]/60 border border-blue-100">
                                    <i class="fas fa-check text-[#1E56B8] text-xs mt-1.5 flex-shrink-0"></i>
                                    <span class="text-slate-700 text-sm sm:text-[15px] leading-relaxed">{{ trim($m, "0123456789. ") }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ol>
                </div>
                @endif

            </div>
            @endif

            @if($profile->principal_welcome)
            <div class="bg-white rounded-2xl border border-blue-100 p-6 sm:p-8">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] mb-1">Sambutan Resmi</p>
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mb-5 pb-4 border-b border-blue-100">Sambutan Kepala Sekolah</h2>
                <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed text-sm sm:text-[15px]">
                    {!! nl2br(e($profile->principal_welcome)) !!}
                </div>
            </div>
            @endif

            @if(isset($featuredPrograms) && $featuredPrograms->count())
            <div class="bg-white rounded-2xl border border-blue-100 p-6 sm:p-8">
                <div class="flex items-center justify-between gap-4 mb-5 pb-4 border-b border-blue-100">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8]">Inovasi &amp; Karakter</p>
                        <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mt-0.5">Program Unggulan Sekolah</h2>
                    </div>
                    <a href="{{ route('public.programs.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">
                        <span>Semua Program</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    {{ $profile->name }} mengintegrasikan program unggulan intrakurikuler dan kokurikuler dengan pembiasaan budi pekerti sehari-hari sesuai Profil Pelajar Pancasila.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    @foreach($featuredPrograms as $prog)
                        <div class="p-4 sm:p-5 rounded-xl bg-[#EEF4FF]/55 hover:bg-white border border-blue-100 hover:border-[#1E56B8]/40 transition-colors flex flex-col justify-between group">
                            <div>
                                <span class="text-[11px] font-semibold text-[#1E56B8] block mb-1">{{ $prog->category }}</span>
                                <h3 class="font-serif font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors text-base leading-snug mb-2">
                                    <a href="{{ route('public.programs.show', $prog->slug) }}">
                                        {{ $prog->name }}
                                    </a>
                                </h3>

                                @if($prog->description)
                                    <p class="text-slate-600 text-xs leading-relaxed line-clamp-2 mb-3">
                                        {{ $prog->description }}
                                    </p>
                                @endif

                                @if($prog->schedule_info || $prog->target_audience)
                                    <div class="space-y-1 pt-2.5 border-t border-blue-100 mb-3 text-[11px] text-slate-600">
                                        @if($prog->schedule_info)
                                            <div class="truncate"><i class="far fa-calendar-alt text-[#1E56B8] mr-1.5"></i>{{ $prog->schedule_info }}</div>
                                        @endif
                                        @if($prog->target_audience)
                                            <div class="truncate"><i class="fas fa-users text-[#1E56B8] mr-1.5"></i>{{ $prog->target_audience }}</div>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('public.programs.show', $prog->slug) }}" class="inline-flex items-center justify-between text-xs font-semibold text-[#1E56B8] pt-1">
                                <span>Lihat Rincian</span>
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="text-center pt-2">
                    <a href="{{ route('public.programs.index') }}" class="inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white px-6 py-2.5 rounded-lg font-semibold text-xs sm:text-sm transition-colors">
                        <span>Jelajahi Seluruh Program Sekolah</span>
                        <i class="fas fa-arrow-right text-[10px] text-[#FFC21A]"></i>
                    </a>
                </div>
            </div>
            @endif

            <div class="bg-white rounded-2xl border border-blue-100 p-6 sm:p-8">
                <div class="flex items-center justify-between gap-4 mb-5 pb-4 border-b border-blue-100">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8]">Akuntabilitas &amp; Integritas</p>
                        <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mt-0.5">Transparansi Keuangan</h2>
                    </div>
                    <a href="{{ route('public.finances.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] transition-colors">
                        <span>Portal Keuangan</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    Sebagai satuan pendidikan negeri, {{ $profile->name }} menjunjung tinggi asas keterbukaan informasi publik (UU KIP No. 14/2008) dalam pengelolaan anggaran BOSP (BOS) serta komitmen penuh <strong>100% Bebas Biaya SPP &amp; Bebas Pungutan Liar</strong>.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <div class="p-4 rounded-xl bg-[#EEF4FF] border border-blue-100">
                        <span class="block w-6 h-1 bg-[#FFC21A] rounded-full mb-2"></span>
                        <span class="text-[11px] font-semibold text-[#1E56B8] uppercase tracking-wider block mb-1">Pagu BOS TA {{ $currentYear }}</span>
                        <div class="font-serif text-lg font-bold text-[#0B2A5B]">
                            @if($totalBudget > 0)
                                Rp {{ number_format($totalBudget, 0, ',', '.') }}
                            @else
                                Sesuai RKAS
                            @endif
                        </div>
                        <span class="text-[11px] text-slate-600 block mt-0.5">Alokasi resmi terdata</span>
                    </div>

                    <div class="p-4 rounded-xl bg-[#EEF4FF] border border-blue-100">
                        <span class="block w-6 h-1 bg-[#FFC21A] rounded-full mb-2"></span>
                        <span class="text-[11px] font-semibold text-[#1E56B8] uppercase tracking-wider block mb-1">Serapan Berjalan</span>
                        <div class="font-serif text-lg font-bold text-[#0B2A5B]">
                            {{ $absorptionRate }}%
                        </div>
                        <span class="text-[11px] text-slate-600 block mt-0.5">
                            @if($totalSpent > 0)
                                Rp {{ number_format($totalSpent, 0, ',', '.') }} terserap
                            @else
                                Realisasi aktif
                            @endif
                        </span>
                    </div>

                    <div class="p-4 rounded-xl bg-[#EEF4FF] border border-blue-100">
                        <span class="block w-6 h-1 bg-[#FFC21A] rounded-full mb-2"></span>
                        <span class="text-[11px] font-semibold text-[#1E56B8] uppercase tracking-wider block mb-1">Biaya Pendidikan</span>
                        <div class="font-serif text-lg font-bold text-[#0B2A5B]">
                            100% Gratis
                        </div>
                        <span class="text-[11px] text-[#1E56B8] font-medium block mt-0.5">Bebas SPP &amp; Tanpa Pungli</span>
                    </div>
                </div>

                @if(isset($latestFinances) && $latestFinances->count())
                    <div class="space-y-2.5 mb-6">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-2">Laporan Realisasi Terakhir:</span>
                        @foreach($latestFinances as $fin)
                            <a href="{{ route('public.finances.show', $fin->slug) }}" class="flex flex-col sm:flex-row sm:items-center justify-between p-3.5 rounded-xl bg-[#EEF4FF]/55 hover:bg-white border border-blue-100 hover:border-[#1E56B8]/40 transition-colors group gap-2">
                                <div class="min-w-0">
                                    <h4 class="text-xs sm:text-sm font-bold text-[#0B2A5B] group-hover:text-[#1E56B8] transition-colors line-clamp-1">{{ $fin->title }}</h4>
                                    <span class="text-[11px] text-slate-500">{{ $fin->category }} • TA {{ $fin->fiscal_year }}</span>
                                </div>
                                <div class="flex items-center gap-3 flex-shrink-0">
                                    @if($fin->total_budget)
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-mono font-semibold bg-white text-[#0B2A5B] border border-blue-100">
                                            {{ $fin->percentage_spent }}% Serapan
                                        </span>
                                    @endif
                                    <span class="text-xs font-semibold text-[#1E56B8]">Rincian &rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="text-center pt-2">
                    <a href="{{ route('public.finances.index') }}" class="inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white px-6 py-2.5 rounded-lg font-semibold text-xs sm:text-sm transition-colors">
                        <span>Buka Portal Transparansi Keuangan</span>
                    </a>
                </div>
            </div>

        </div>

        <div class="lg:col-span-4 space-y-6">

            @if($profile->principal_name)
            <div class="bg-white rounded-2xl border border-blue-100 p-6 text-center shadow-[0_14px_34px_-16px_rgba(11,42,91,0.12)]">
                <div class="w-28 h-32 mx-auto mb-3.5 rounded-xl overflow-hidden border border-blue-100 bg-slate-100">
                    @if($profile->principal_photo)
                        <img src="{{ Storage::url($profile->principal_photo) }}" alt="{{ $profile->principal_name }}" class="w-full h-full object-cover object-top">
                    @else
                        <div class="w-full h-full bg-[#0B2A5B] flex items-center justify-center text-blue-200 text-2xl">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    @endif
                </div>
                <h3 class="font-serif font-bold text-[#0B2A5B] text-lg">{{ $profile->principal_name }}</h3>
                <p class="text-xs font-semibold text-[#1E56B8] mt-0.5">Kepala Sekolah</p>
                <p class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-500">
                    Mendedikasikan diri untuk kemajuan literasi dan karakter peserta didik.
                </p>
            </div>
            @endif

            <div class="bg-white rounded-2xl border border-blue-100 p-6">
                <div class="mb-4 pb-3 border-b border-blue-100">
                    <h4 class="font-serif font-bold text-[#0B2A5B] text-base">Identitas Sekolah</h4>
                    <p class="text-xs text-slate-500">Data legalitas &amp; kontak resmi</p>
                </div>

                <dl class="space-y-3.5 text-sm">
                    <div>
                        <dt class="text-[11px] text-slate-500 font-semibold uppercase tracking-wider">NPSN</dt>
                        <dd class="font-mono font-bold text-[#0B2A5B]">{{ $profile->npsn ?? '-' }}</dd>
                    </div>
                    <div class="pt-2.5 border-t border-slate-100">
                        <dt class="text-[11px] text-slate-500 font-semibold uppercase tracking-wider">Akreditasi</dt>
                        <dd class="font-bold text-[#0B2A5B]">Peringkat {{ $profile->accreditation ?? 'A' }}</dd>
                    </div>
                    <div class="pt-2.5 border-t border-slate-100">
                        <dt class="text-[11px] text-slate-500 font-semibold uppercase tracking-wider">Telepon</dt>
                        <dd class="font-semibold text-[#0B2A5B]">{{ $profile->phone ?? '-' }}</dd>
                    </div>
                    <div class="pt-2.5 border-t border-slate-100">
                        <dt class="text-[11px] text-slate-500 font-semibold uppercase tracking-wider">Email Resmi</dt>
                        <dd class="font-semibold text-[#0B2A5B] truncate">{{ $profile->email ?? '-' }}</dd>
                    </div>
                    <div class="pt-2.5 border-t border-slate-100">
                        <dt class="text-[11px] text-slate-500 font-semibold uppercase tracking-wider">Alamat</dt>
                        <dd class="text-slate-700 text-xs sm:text-sm leading-relaxed">{{ $profile->address ?? '-' }}</dd>
                    </div>
                </dl>

                <div class="mt-5 pt-4 border-t border-blue-100">
                    <a href="{{ route('public.contact.index') }}" class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-[#EEF4FF] border border-[#1E56B8] text-[#1E56B8] py-2.5 rounded-lg font-semibold text-xs transition-colors">
                        <i class="fas fa-paper-plane"></i>
                        <span>Kirim Pesan ke Sekolah</span>
                    </a>
                </div>
            </div>

            <div class="bg-[#EEF4FF] rounded-2xl border border-blue-100 p-6">
                <h4 class="font-serif font-bold text-[#0B2A5B] text-base mb-3 pb-2.5 border-b border-blue-200/70">Informasi Terkait</h4>
                <div class="space-y-1.5">
                    @if($profileVideoSetting->hasHeroVideo())
                    <a href="#video-profil" 
                       @click="$dispatch('play-profile-video')"
                       class="flex items-center justify-between p-2.5 rounded-lg bg-[#FFC21A] hover:bg-[#f0b40e] text-[#0B2A5B] transition-colors text-xs font-bold">
                        <span>Tonton Video Profil</span>
                        <i class="fas fa-play text-[9px]"></i>
                    </a>
                    @endif
                    <a href="{{ route('public.programs.index') }}" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-white text-[#0B2A5B] transition-colors text-xs font-semibold">
                        <span>Program Sekolah</span>
                        <i class="fas fa-chevron-right text-[10px] text-[#1E56B8]"></i>
                    </a>
                    <a href="{{ route('public.finances.index') }}" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-white text-[#0B2A5B] transition-colors text-xs font-semibold">
                        <span>Transparansi Keuangan</span>
                        <i class="fas fa-chevron-right text-[10px] text-[#1E56B8]"></i>
                    </a>
                    <a href="{{ route('public.curriculums.index') }}" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-white text-[#0B2A5B] transition-colors text-xs font-semibold">
                        <span>Struktur Kurikulum</span>
                        <i class="fas fa-chevron-right text-[10px] text-[#1E56B8]"></i>
                    </a>
                    <a href="{{ route('public.legal.index') }}" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-white text-[#0B2A5B] transition-colors text-xs font-semibold">
                        <span>Dokumen Hukum &amp; Legal</span>
                        <i class="fas fa-chevron-right text-[10px] text-[#1E56B8]"></i>
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
