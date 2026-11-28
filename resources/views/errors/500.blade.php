@extends('layouts.app')
@section('title', '500 - Terjadi Kendala Server | SDN 2 Karangsari')
@section('content')
<div class="min-h-[65vh] flex items-center justify-center pt-20 pb-16 px-4 bg-[#EEF4FF]">
    <div class="max-w-md w-full text-center bg-white rounded-2xl p-8 sm:p-10 border border-blue-100 shadow-[0_14px_34px_-16px_rgba(11,42,91,0.12)]">
        <span class="block w-8 h-1 bg-[#FFC21A] rounded-full mx-auto mb-3"></span>
        <span class="text-xs font-bold uppercase tracking-wider text-[#1E56B8]">Error 500</span>
        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#0B2A5B] mt-2 mb-2">Terjadi Kendala Sistem</h1>
        <p class="text-slate-600 text-sm leading-relaxed mb-7">
            Mohon maaf, server sedang mengalami kendala teknis. Silakan coba muat ulang halaman beberapa saat lagi.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white font-semibold px-6 py-2.5 rounded-lg text-xs transition-colors">
                <i class="fas fa-home text-xs text-[#FFC21A]"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <button onclick="window.location.reload()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-[#EEF4FF] border border-[#1E56B8] text-[#1E56B8] font-semibold px-6 py-2.5 rounded-lg text-xs transition-colors">
                <i class="fas fa-rotate-right text-xs"></i>
                <span>Muat Ulang</span>
            </button>
        </div>
    </div>
</div>
@endsection
