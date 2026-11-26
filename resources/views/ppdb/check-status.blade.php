@extends('layouts.app')

@section('title', 'Cek Status PPDB - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div data-aos="fade-up" class="text-center max-w-2xl mx-auto">
            @include('partials.hero-breadcrumb', ['centered' => true, 'items' => [
                ['label' => 'PPDB Online', 'url' => route('public.ppdb.landing')],
                ['label' => 'Cek Status PPDB'],
            ]])
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-sky-200">
                <span class="h-2 w-2 rounded-full bg-sky-400 animate-pulse"></span>
                Pelacakan Berkas
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Cek Status PPDB
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg leading-relaxed">
                Pantau proses verifikasi berkas dan kelulusan pendaftaran calon peserta didik secara real-time.
            </p>
        </div>
    </div>
</div>

<div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-xl shadow-slate-200/50" data-aos="zoom-in">
        <div class="text-center mb-8">
            <div class="h-16 w-16 bg-sky-50 text-sky-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-sm">
                <i class="fas fa-id-card"></i>
            </div>
            <h2 class="font-black text-slate-900 text-2xl">Lacak Berkas</h2>
            <p class="text-slate-400 text-xs sm:text-sm mt-1">Masukkan data pendaftaran calon siswa</p>
        </div>

        <form action="{{ route('public.ppdb.check-status.process') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="registration_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nomor Registrasi <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-hashtag text-xs"></i>
                    </div>
                    <input type="text" id="registration_number" name="registration_number" value="{{ old('registration_number') }}" placeholder="Contoh: PPDB/2026/01/0001" class="w-full pl-10 pr-4 py-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm font-mono focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all uppercase" required>
                </div>
                @error('registration_number') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="birth_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Tanggal Lahir Calon Siswa <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="far fa-calendar-alt text-xs"></i>
                    </div>
                    <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" class="w-full pl-10 pr-4 py-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                </div>
                @error('birth_date') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn-shine w-full inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600 text-white py-4 rounded-2xl font-black text-sm shadow-xl shadow-sky-500/20 hover:shadow-sky-500/40 hover:scale-[1.02] transition-all mt-2">
                <i class="fas fa-search text-xs"></i>
                <span>Cek Status Sekarang</span>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-400 mb-3">Belum mendaftar PPDB?</p>
            <a href="{{ route('public.ppdb.landing') }}" class="inline-flex items-center gap-2 text-xs font-bold text-sky-600 hover:text-sky-700">
                <span>Daftar Sekarang Melalui Gelombang Aktif</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>
</div>
@endsection
