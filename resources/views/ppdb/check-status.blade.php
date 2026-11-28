@extends('layouts.app')

@section('title', 'Cek Status PPDB - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Cek Status PPDB"
    eyebrow="Pelacakan Berkas"
    subtitle="Pantau proses verifikasi berkas dan hasil pendaftaran calon peserta didik."
    :centered="true"
    :breadcrumbs="[
        ['label' => 'PPDB Online', 'url' => route('public.ppdb.landing')],
        ['label' => 'Cek Status PPDB'],
    ]"
/>

<div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="bg-white rounded-xl border border-blue-100 p-6 sm:p-8 shadow-[0_14px_34px_-16px_rgba(11,42,91,0.12)]">
        <div class="mb-6 pb-4 border-b border-blue-100">
            <h2 class="font-serif font-bold text-[#0B2A5B] text-xl">Lacak Berkas Pendaftaran</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Masukkan nomor registrasi dan tanggal lahir calon siswa.</p>
        </div>

        <form action="{{ route('public.ppdb.check-status.process') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="registration_number" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Registrasi <span class="text-[#1E56B8]">*</span></label>
                <input type="text" id="registration_number" name="registration_number" value="{{ old('registration_number') }}" placeholder="Contoh: PPDB/2026/01/0001" class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-sm font-mono focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 uppercase" required>
                @error('registration_number') <span class="text-[#0B2A5B] text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="birth_date" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Lahir Calon Siswa <span class="text-[#1E56B8]">*</span></label>
                <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                @error('birth_date') <span class="text-[#0B2A5B] text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white py-2.5 rounded-lg font-semibold text-sm transition-colors mt-2">
                <i class="fas fa-search text-xs text-[#FFC21A]"></i>
                <span>Cek Status Sekarang</span>
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center">
            <a href="{{ route('public.ppdb.landing') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B]">
                <span>Belum mendaftar? Lihat info PPDB</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>
</div>
@endsection
