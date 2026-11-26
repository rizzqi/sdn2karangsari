@extends('layouts.app')

@section('title', 'Penerimaan Peserta Didik Baru (PPDB) - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-24 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-up">
        @include('partials.hero-breadcrumb', ['centered' => true, 'items' => [['label' => 'PPDB Online']]])
        
        @if($currentWave)
            <div class="inline-flex items-center gap-2 bg-blue-500/20 backdrop-blur-md border border-blue-400/30 px-4 py-2 rounded-full text-xs sm:text-sm font-bold uppercase tracking-wider mb-6 text-blue-200">
                <span class="h-2 w-2 rounded-full bg-blue-400 animate-ping"></span>
                PPDB Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}
            </div>
        @else
            <div class="inline-flex items-center gap-2 bg-amber-500/20 backdrop-blur-md border border-amber-400/40 px-4 py-2 rounded-full text-xs sm:text-sm font-bold uppercase tracking-wider mb-6 text-amber-200">
                <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                PPDB Saat Ini Belum Dibuka
            </div>
        @endif

        <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black leading-[1.1] tracking-tight text-white mb-6">
            Penerimaan Peserta Didik Baru
        </h1>

        <p class="text-slate-200 text-base sm:text-xl max-w-2xl mx-auto leading-relaxed mb-10">
            Mari bergabung bersama keluarga besar {{ \App\Models\SchoolProfile::instance()->name ?? 'SDN 2 Karangsari' }} menuju masa depan berkarakter dan berprestasi.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            @if($currentWave)
                <a href="{{ route('public.ppdb.register.show') }}" class="btn-shine w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 text-white font-bold px-9 py-4 rounded-2xl text-base sm:text-lg shadow-xl shadow-blue-900/30 hover:scale-105 transition-all">
                    <i class="fas fa-user-plus text-white"></i>
                    <span>Daftar Sekarang</span>
                </a>
            @else
                <button disabled class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-slate-800/80 text-slate-300 font-bold px-8 py-4 rounded-2xl text-base cursor-not-allowed border border-slate-700/60 shadow-lg">
                    <i class="fas fa-lock text-amber-400"></i>
                    <span>Pendaftaran Belum Dibuka</span>
                </button>
            @endif

            @if($currentWave)
                <a href="{{ route('public.ppdb.check-status') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white font-bold px-8 py-4 rounded-2xl text-base sm:text-lg transition hover:scale-[1.02]">
                    <i class="fas fa-search text-sky-400"></i>
                    <span>Cek Status Pendaftaran</span>
                </a>
            @endif
        </div>

    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    
    <!-- GELOMBANG PENDAFTARAN ATAU PEMBERITAHUAN BELUM DIBUKA -->
    @if($waves->count())
        <div class="mb-20">
            <div class="text-center max-w-xl mx-auto mb-12" data-aos="fade-up">
                <span class="text-xs font-bold uppercase tracking-widest text-sky-600 bg-sky-50 px-3.5 py-1.5 rounded-full">Jadwal & Kuota</span>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mt-3">Gelombang Pendaftaran</h2>
                <p class="text-slate-500 text-sm sm:text-base mt-2">Pilih periode pendaftaran yang aktif dan sesuai jadwal Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($waves as $i => $wave)
                    @php $isActive = $currentWave && $currentWave->id === $wave->id; @endphp
                    <div class="bg-white rounded-3xl border {{ $isActive ? 'border-blue-300 ring-4 ring-blue-500/10 shadow-xl shadow-blue-500/5' : 'border-slate-100 shadow-sm' }} p-7 relative overflow-hidden card-hover" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}">
                        
                        @if($isActive)
                            <div class="absolute top-0 right-0">
                                <span class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-[11px] font-black px-4 py-1.5 rounded-bl-2xl uppercase tracking-wider">
                                    Dibuka
                                </span>
                            </div>
                        @else
                            <div class="absolute top-0 right-0">
                                <span class="bg-slate-100 text-slate-400 text-[10px] font-bold px-3 py-1 rounded-bl-xl uppercase">
                                    {{ $wave->isEnded() ? 'Berakhir' : 'Mendatang' }}
                                </span>
                            </div>
                        @endif

                        <h3 class="font-black text-slate-900 text-xl mb-4 pr-16">{{ $wave->name }}</h3>
                        
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50">
                                <div class="h-8 w-8 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center flex-shrink-0 text-xs">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Periode</span>
                                    <span class="text-slate-800 font-semibold">{{ $wave->start_date->format('d M Y') }} - {{ $wave->end_date->format('d M Y') }}</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50">
                                <div class="flex items-center gap-2.5">
                                    <i class="fas fa-users text-slate-400 text-xs"></i>
                                    <span class="text-xs text-slate-600 font-medium">Kuota Total</span>
                                </div>
                                <span class="font-bold text-slate-900">{{ $wave->quota_total }} Siswa</span>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-2xl {{ $isActive ? 'bg-blue-50/60 border border-blue-100' : 'bg-slate-50' }}">
                                <div class="flex items-center gap-2.5">
                                    <i class="fas fa-check-circle text-blue-600 text-xs"></i>
                                    <span class="text-xs text-slate-600 font-medium">Sisa Kuota</span>
                                </div>
                                <span class="font-extrabold text-blue-700">{{ $wave->remainingQuota() }} Kursi</span>
                            </div>
                        </div>

                        @if($isActive)
                            <div class="mt-6 pt-4 border-t border-slate-100">
                                <a href="{{ route('public.ppdb.register.show') }}" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 rounded-2xl text-xs hover:shadow-lg hover:shadow-blue-500/20 transition">
                                    <span>Isi Formulir</span>
                                    <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="mb-16 bg-white border border-slate-200/90 rounded-3xl p-8 sm:p-12 shadow-sm text-center max-w-3xl mx-auto" data-aos="fade-up">
            <div class="h-16 w-16 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-5 border border-amber-200/80 shadow-xs">
                <i class="fas fa-clock"></i>
            </div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-600 bg-amber-50 border border-amber-200/60 px-3.5 py-1.5 rounded-full inline-block mb-3">Status Layanan</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mb-3">Pendaftaran PPDB Sedang Dinonaktifkan</h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-xl mx-auto mb-6">
                Mohon maaf, sistem pendaftaran online Peserta Didik Baru (PPDB) saat ini belum dibuka karena masih dalam tahap persiapan. Silakan pelajari persyaratan berkas dan alur pendaftaran di bawah ini untuk persiapan awal. Jadwal pembukaan resmi akan diumumkan melalui website ini.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('public.contact.index') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-xl text-sm transition shadow-sm">
                    <i class="fas fa-headset text-base"></i>
                    <span>Hubungi Kontak Sekolah</span>
                </a>
                <a href="{{ route('public.profile') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-6 py-3 rounded-xl text-sm transition">
                    <i class="fas fa-school text-slate-500"></i>
                    <span>Lihat Profil Sekolah</span>
                </a>
            </div>
        </div>
    @endif

    <!-- PERSYARATAN & ALUR (2 COLS) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
        
        <!-- Persyaratan Card -->
        <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-sm" data-aos="fade-right">
            <div class="flex items-center gap-3.5 mb-6">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-600">Dokumen Berkas</span>
                    <h2 class="text-2xl font-black text-slate-900">Persyaratan Pendaftaran</h2>
                </div>
            </div>

            <div class="space-y-3.5">
                @foreach([
                    'Fotokopi Akta Kelahiran Calon Siswa (1 lembar)',
                    'Fotokopi Kartu Keluarga / KK (1 lembar)',
                    'Fotokopi KTP Kedua Orang Tua / Wali',
                    'Pas Foto Berwarna Ukuran 3x4 (3 lembar)',
                    'Ijazah / Surat Keterangan Lulus TK/RA (jika ada)'
                ] as $item)
                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="h-6 w-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs flex-shrink-0 mt-0.5">
                            <i class="fas fa-check text-[10px]"></i>
                        </div>
                        <span class="text-slate-700 text-sm font-medium">{{ $item }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Alur Pendaftaran Card -->
        <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-sm" data-aos="fade-left">
            <div class="flex items-center gap-3.5 mb-6">
                <div class="h-12 w-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                    <i class="fas fa-route"></i>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Langkah Mudah</span>
                    <h2 class="text-2xl font-black text-slate-900">Alur PPDB Online</h2>
                </div>
            </div>

            <div class="space-y-4">
                @php
                    $steps = [
                        ['num' => 1, 'title' => 'Pengisian Formulir', 'desc' => 'Lengkapi data calon siswa, orang tua/wali, dan kontak WhatsApp aktif.'],
                        ['num' => 2, 'title' => 'Upload Dokumen Sah', 'desc' => 'Unggah scan dokumen resmi berupa akta kelahiran dan kartu keluarga asli.'],
                        ['num' => 3, 'title' => 'Verifikasi & Bukti', 'desc' => 'Selesaikan verifikasi keamanan dan dapatkan nomor registrasi resmi.'],
                        ['num' => 4, 'title' => 'Pemeriksaan Berkas', 'desc' => 'Panitia PPDB memeriksa kelayakan dan keabsahan berkas yang masuk.'],
                        ['num' => 5, 'title' => 'Pengumuman Hasil', 'desc' => 'Pantau status kelulusan secara online melalui menu Cek Status PPDB.'],
                    ];
                @endphp
                @foreach($steps as $s)
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 bg-sky-50 text-sky-600 border border-sky-100 rounded-2xl flex items-center justify-center font-black text-sm flex-shrink-0 shadow-sm">
                            {{ $s['num'] }}
                        </div>
                        <div class="flex-1 bg-slate-50/80 rounded-2xl p-3.5 border border-slate-100">
                            <p class="font-bold text-slate-900 text-sm">{{ $s['title'] }}</p>
                            <p class="text-slate-500 text-xs mt-0.5">{{ $s['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- FAQ SECTION -->
    <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 mb-16 shadow-sm" data-aos="fade-up">
        <div class="flex items-center gap-3.5 mb-8">
            <div class="h-12 w-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                <i class="fas fa-question-circle"></i>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-purple-600">Bantuan & FAQ</span>
                <h2 class="text-2xl font-black text-slate-900">Pertanyaan Sering Diajukan</h2>
            </div>
        </div>
        <div class="space-y-3" id="faq-accordion">
            @php
                $faqs = [
                    ['q' => 'Bagaimana cara mendaftar PPDB di SDN 2 Karangsari?', 'a' => 'Pendaftaran dilakukan secara online melalui website ini dengan menekan tombol "Daftar Sekarang" pada gelombang yang masih aktif.'],
                    ['q' => 'Apakah ada batas usia minimum untuk mendaftar?', 'a' => 'Sesuai ketentuan Kemendikbud, calon peserta didik kelas 1 SD diprioritaskan berusia 7 tahun atau paling rendah 6 tahun pada 1 Juli tahun berjalan.'],
                    ['q' => 'Bagaimana jika belum memiliki ijazah TK?', 'a' => 'Ijazah TK/RA bersifat opsional. Calon siswa tetap dapat mendaftar dengan menggunakan Akta Kelahiran dan Kartu Keluarga.'],
                    ['q' => 'Bagaimana cara mengetahui kelulusan atau status berkas?', 'a' => 'Anda dapat membuka menu "Cek Status PPDB" dan memasukkan nomor registrasi serta tanggal lahir pendaftar.'],
                ];
            @endphp
            @foreach($faqs as $i => $faq)
                <div class="border border-slate-100 rounded-2xl overflow-hidden faq-item {{ $i === 0 ? 'faq-open' : '' }}" data-index="{{ $i }}">
                    <button onclick="toggleFaq({{ $i }})" class="w-full flex items-center justify-between p-5 text-left hover:bg-slate-50/80 transition-colors">
                        <span class="font-bold text-slate-900 text-sm sm:text-base pr-4">{{ $faq['q'] }}</span>
                        <div class="h-8 w-8 bg-slate-100 rounded-xl flex items-center justify-center flex-shrink-0 faq-icon transition-transform duration-300">
                            <i class="fas fa-plus text-slate-500 text-xs"></i>
                        </div>
                    </button>
                    <div class="faq-answer px-5 pb-5 {{ $i === 0 ? '' : 'hidden' }}">
                        <p class="text-slate-600 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>

@push('scripts')
<script>
    function toggleFaq(index) {
        const item = document.querySelector(`.faq-item[data-index="${index}"]`);
        const answer = item.querySelector('.faq-answer');
        const icon = item.querySelector('.faq-icon');
        const isOpen = !answer.classList.contains('hidden');

        document.querySelectorAll('.faq-answer').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.faq-icon').forEach(el => el.style.transform = 'rotate(0deg)');

        if (!isOpen) {
            answer.classList.remove('hidden');
            icon.style.transform = 'rotate(45deg)';
        }
    }
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.faq-open .faq-icon').forEach(el => el.style.transform = 'rotate(45deg)');
    });
</script>
@endpush
@endsection
