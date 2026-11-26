@extends('layouts.app')
@section('title', '500 - Terjadi Kendala Server | SDN 2 Karangsari')
@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-16 px-4 bg-slate-50">
    <div class="max-w-md w-full text-center bg-white rounded-3xl p-8 sm:p-10 border border-slate-200 shadow-xl" data-aos="fade-up">
        <div class="h-20 w-20 rounded-3xl bg-rose-100 text-rose-700 flex items-center justify-center text-3xl mx-auto mb-6 shadow-xs">
            <i class="fas fa-triangle-exclamation"></i>
        </div>
        <span class="text-xs font-black uppercase tracking-widest text-rose-700 bg-rose-100 px-3.5 py-1.5 rounded-full">Error 500</span>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-4 mb-2">Terjadi Kendala Sistem</h1>
        <p class="text-slate-600 text-sm leading-relaxed mb-8">
            Mohon maaf, server sedang mengalami sedikit kendala teknis. Tim kami sedang menanganinya. Silakan coba muat ulang beberapa saat lagi.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-shine w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-sky-600 to-blue-700 text-white font-bold px-7 py-3 rounded-full text-xs shadow-md hover:shadow-lg transition">
                <i class="fas fa-home text-xs"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <button onclick="window.location.reload()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-6 py-3 rounded-full text-xs transition">
                <i class="fas fa-rotate-right text-xs"></i>
                <span>Muat Ulang</span>
            </button>
        </div>
    </div>
</div>
@endsection
