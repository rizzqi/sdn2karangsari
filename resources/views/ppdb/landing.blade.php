@extends('layouts.app')

@section('title', 'Penerimaan Peserta Didik Baru (PPDB) - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Penerimaan Peserta Didik Baru"
    :eyebrow="$currentWave ? 'PPDB Tahun Ajaran ' . date('Y') . '/' . (date('Y') + 1) . ' • Dibuka' : 'PPDB Saat Ini Belum Dibuka'"
    :subtitle="'Informasi pendaftaran calon peserta didik baru ' . (\App\Models\SchoolProfile::instance()->name ?? 'SDN 2 Karangsari') . ' secara daring dan transparan.'"
    :centered="true"
    :breadcrumbs="[['label' => 'PPDB Online']]"
>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-7">
        @if($currentWave)
            <a href="{{ route('public.ppdb.register.show') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#FFC21A] hover:bg-[#f0b40e] text-[#0B2A5B] font-bold px-6 py-3 rounded-2xl shadow-[0_4px_0_#d49b00] active:translate-y-0.5 text-sm transition-all">
                <i class="fas fa-user-plus text-xs"></i>
                <span>Daftar Sekarang</span>
            </a>
            <a href="{{ route('public.ppdb.check-status') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-[#EEF4FF] border-2 border-[#1E56B8] text-[#1E56B8] font-semibold px-6 py-3 rounded-2xl text-sm transition-colors">
                <i class="fas fa-search text-xs"></i>
                <span>Cek Status Pendaftaran</span>
            </a>
        @else
            <button disabled class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-slate-200 text-slate-500 font-semibold px-6 py-2.5 rounded-lg text-sm cursor-not-allowed">
                <i class="fas fa-lock text-xs"></i>
                <span>Pendaftaran Belum Dibuka</span>
            </button>
        @endif
    </div>
</x-page-header>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    
    @if($waves->count())
        <div class="mb-16">
            <div class="max-w-xl mb-8">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] mb-1">Jadwal &amp; Kuota</p>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-[#0B2A5B]">Gelombang Pendaftaran</h2>
                <p class="text-slate-600 text-sm mt-1">Pilih periode pendaftaran yang aktif dan sesuai jadwal Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($waves as $wave)
                    @php $isActive = $currentWave && $currentWave->id === $wave->id; @endphp
                    <div class="{{ $isActive ? 'bg-[#FFF9E6] border-[#F3DF99]' : 'bg-white border-blue-100' }} rounded-2xl border p-6 card-hover">
                        
                        <div class="flex items-start justify-between gap-2 mb-4">
                            <h3 class="font-serif font-bold text-[#0B2A5B] text-xl">{{ $wave->name }}</h3>
                            @if($isActive)
                                <span class="bg-emerald-100 text-emerald-800 border border-emerald-200 text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase">
                                    Dibuka
                                </span>
                            @else
                                <span class="bg-[#EEF4FF] text-[#1E56B8] text-[11px] font-semibold px-2.5 py-0.5 rounded-full uppercase">
                                    {{ $wave->isEnded() ? 'Berakhir' : 'Mendatang' }}
                                </span>
                            @endif
                        </div>
                        
                        <div class="space-y-2.5 text-sm">
                            <div class="p-3 rounded-lg {{ $isActive ? 'bg-white/80 border border-[#F3DF99]' : 'bg-[#EEF4FF]/60 border border-blue-100' }}">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#1E56B8] block">Periode Pendaftaran</span>
                                <span class="text-[#0B2A5B] font-semibold text-xs sm:text-sm">{{ $wave->start_date->format('d M Y') }} – {{ $wave->end_date->format('d M Y') }}</span>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-lg {{ $isActive ? 'bg-white/80 border border-[#F3DF99]' : 'bg-[#EEF4FF]/60 border border-blue-100' }}">
                                <span class="text-xs text-slate-600 font-medium">Kuota Total</span>
                                <span class="font-serif font-bold text-[#0B2A5B] text-base">{{ $wave->quota_total }} Siswa</span>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-lg {{ $isActive ? 'bg-white border border-[#F3DF99]' : 'bg-[#EEF4FF]/60 border border-blue-100' }}">
                                <span class="text-xs text-slate-700 font-medium">Sisa Kuota</span>
                                <span class="font-serif font-bold text-[#0B2A5B] text-base">{{ $wave->remainingQuota() }} Kursi</span>
                            </div>
                        </div>

                        @if($isActive)
                            <div class="mt-5 pt-4 border-t border-[#F3DF99]">
                                <a href="{{ route('public.ppdb.register.show') }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white font-semibold py-2.5 rounded-lg text-xs transition-colors">
                                    <span>Daftar Sekarang</span>
                                    <i class="fas fa-arrow-right text-[10px] text-[#FFC21A]"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="mb-14 bg-[#FFF9E6] border border-[#F3DF99] rounded-2xl p-8 sm:p-10 text-center max-w-3xl mx-auto">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8] block mb-2">Status Layanan</span>
            <h2 class="font-serif text-2xl font-bold text-[#0B2A5B] mb-2.5">Pendaftaran PPDB Belum Dibuka</h2>
            <p class="text-slate-700 text-sm leading-relaxed max-w-xl mx-auto mb-6">
                Sistem pendaftaran online Peserta Didik Baru (PPDB) saat ini belum dibuka. Silakan pelajari persyaratan berkas dan alur pendaftaran di bawah ini untuk persiapan awal.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('public.contact.index') }}" class="inline-flex items-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition-colors">
                    <span>Hubungi Sekolah</span>
                </a>
                <a href="{{ route('public.profile') }}" class="inline-flex items-center gap-2 bg-white hover:bg-[#EEF4FF] border border-[#1E56B8] text-[#1E56B8] font-semibold px-5 py-2.5 rounded-lg text-sm transition-colors">
                    <span>Lihat Profil Sekolah</span>
                </a>
            </div>
        </div>
    @endif

    <!-- PERSYARATAN & ALUR -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
        
        <div class="bg-white rounded-2xl border border-blue-100 p-6 sm:p-8">
            <div class="mb-5 pb-4 border-b border-blue-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8]">Dokumen Berkas</p>
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mt-0.5">Persyaratan Pendaftaran</h2>
            </div>

            <ul class="space-y-3">
                @foreach([
                    'Fotokopi Akta Kelahiran Calon Siswa (1 lembar)',
                    'Fotokopi Kartu Keluarga / KK (1 lembar)',
                    'Fotokopi KTP Kedua Orang Tua / Wali',
                    'Pas Foto Berwarna Ukuran 3x4 (3 lembar)',
                    'Ijazah / Surat Keterangan Lulus TK/RA (jika ada)'
                ] as $item)
                    <li class="flex items-start gap-3 p-3.5 rounded-lg bg-[#EEF4FF]/65 border border-blue-100">
                        <i class="fas fa-check text-[#1E56B8] text-xs mt-1 flex-shrink-0"></i>
                        <span class="text-slate-700 text-sm font-medium">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white rounded-2xl border border-blue-100 p-6 sm:p-8">
            <div class="mb-5 pb-4 border-b border-blue-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8]">Langkah Pendaftaran</p>
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mt-0.5">Alur PPDB Online</h2>
            </div>

            <div class="space-y-3">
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
                    <div class="flex items-start gap-3.5 p-3.5 rounded-lg bg-[#EEF4FF]/65 border border-blue-100">
                        <div class="h-7 w-7 bg-[#0B2A5B] text-[#FFC21A] rounded-md flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">
                            {{ $s['num'] }}
                        </div>
                        <div>
                            <p class="font-bold text-[#0B2A5B] text-sm">{{ $s['title'] }}</p>
                            <p class="text-slate-600 text-xs mt-0.5">{{ $s['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- FAQ SECTION -->
    <div class="bg-white rounded-2xl border border-blue-100 p-6 sm:p-8">
        <div class="mb-6 pb-4 border-b border-blue-100">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#1E56B8]">Bantuan &amp; FAQ</p>
            <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#0B2A5B] mt-0.5">Pertanyaan yang Sering Diajukan</h2>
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
                <div class="border border-blue-100 rounded-xl overflow-hidden faq-item" data-index="{{ $i }}">
                    <button onclick="toggleFaq({{ $i }})" class="w-full flex items-center justify-between p-4 text-left hover:bg-[#EEF4FF]/50 transition-colors cursor-pointer">
                        <span class="font-bold text-[#0B2A5B] text-sm sm:text-base pr-4">{{ $faq['q'] }}</span>
                        <div class="h-7 w-7 bg-[#EEF4FF] rounded-md flex items-center justify-center flex-shrink-0 faq-icon transition-transform duration-200">
                            <i class="fas fa-plus text-[#1E56B8] text-xs"></i>
                        </div>
                    </button>
                    <div class="faq-answer px-4 pb-4 {{ $i === 0 ? '' : 'hidden' }}">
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
</script>
@endpush
@endsection
