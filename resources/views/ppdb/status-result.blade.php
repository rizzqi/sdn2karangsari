@extends('layouts.app')

@section('title', 'Status PPDB - ' . $registration->registration_number)

@section('content')
<div class="animated-bg text-white py-14 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="dots-pattern absolute inset-0"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'PPDB Online', 'url' => route('public.ppdb.landing')],
            ['label' => 'Cek Status', 'url' => route('public.ppdb.check-status')],
            ['label' => 'Status Pendaftaran'],
        ]])
        <div>
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 px-4 py-2 rounded-full text-sm font-medium mb-4">
                <div class="h-2 w-2 bg-sky-400 rounded-full animate-pulse"></div>
                Status Pendaftaran
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold">Status Pendaftaran</h1>
            <p class="text-blue-200/80 mt-1 font-mono font-medium">{{ $registration->registration_number }}</p>
        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-gray-100/80 p-7 glow-blue">
                <div class="flex items-center gap-3 mb-6">
                    <div class="h-11 w-11 bg-gradient-to-br from-sky-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/20">
                        <i class="fas fa-info-circle text-white"></i>
                    </div>
                    <h2 class="font-extrabold text-gray-900 text-lg">Informasi Pendaftaran</h2>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="bg-gray-50/80 rounded-2xl p-4 border border-gray-100/50">
                        <span class="text-gray-400 text-xs font-bold uppercase tracking-wider block mb-1">No. Registrasi</span>
                        <span class="font-extrabold text-sky-600 font-mono text-sm">{{ $registration->registration_number }}</span>
                    </div>
                    <div class="bg-gray-50/80 rounded-2xl p-4 border border-gray-100/50">
                        <span class="text-gray-400 text-xs font-bold uppercase tracking-wider block mb-1">Nama Lengkap</span>
                        <span class="font-extrabold text-gray-900 text-sm">{{ $registration->full_name }}</span>
                    </div>
                    <div class="bg-gray-50/80 rounded-2xl p-4 border border-gray-100/50">
                        <span class="text-gray-400 text-xs font-bold uppercase tracking-wider block mb-1">Gelombang</span>
                        <span class="font-extrabold text-gray-900 text-sm">{{ $registration->wave->name ?? '-' }}</span>
                    </div>
                    <div class="bg-gray-50/80 rounded-2xl p-4 border border-gray-100/50">
                        <span class="text-gray-400 text-xs font-bold uppercase tracking-wider block mb-1">Tanggal Daftar</span>
                        <span class="font-extrabold text-gray-900 text-sm">{{ $registration->submitted_at?->format('d M Y H:i') ?? '-' }}</span>
                    </div>
                    @if($registration->phone)
                        <div class="bg-gray-50/80 rounded-2xl p-4 border border-gray-100/50 col-span-2 flex items-center justify-between">
                            <div>
                                <span class="text-gray-400 text-xs font-bold uppercase tracking-wider block mb-1">WhatsApp Terdaftar</span>
                                <span class="font-extrabold text-slate-800 font-mono text-sm">{{ $registration->phone }}</span>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-3 py-1 rounded-full">
                                <i class="fas fa-check-circle"></i> Terverifikasi WA
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-gray-100/80 p-7">
                <div class="flex items-center gap-3 mb-6">
                    <div class="h-11 w-11 bg-gradient-to-br from-emerald-400 to-teal-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
                        <i class="fas fa-signal text-white"></i>
                    </div>
                    <h2 class="font-extrabold text-gray-900 text-lg">Status Saat Ini</h2>
                </div>
                @php
                    $colorMap = [
                        'gray' => 'bg-gray-100 text-gray-700 border-gray-200',
                        'blue' => 'bg-sky-100 text-sky-700 border-sky-200',
                        'yellow' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                        'green' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        'indigo' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                        'orange' => 'bg-orange-100 text-orange-700 border-orange-200',
                        'purple' => 'bg-purple-100 text-purple-700 border-purple-200',
                        'emerald' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        'red' => 'bg-red-100 text-red-700 border-red-200',
                    ];
                @endphp
                <div class="inline-flex items-center gap-2">
                    <span class="px-6 py-3 rounded-2xl font-extrabold text-sm border {{ $colorMap[$registration->statusColor()] ?? 'bg-gray-100 text-gray-700 border-gray-200' }}">
                        {{ $registration->statusLabel() }}
                    </span>
                </div>

                @if($registration->admin_note)
                    <div class="mt-5 bg-amber-50 border border-amber-200/60 rounded-2xl p-5 flex items-start gap-3.5">
                        <div class="h-9 w-9 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-info-circle text-amber-500 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-amber-800">Catatan Admin</p>
                            <p class="text-sm text-amber-700 mt-1 leading-relaxed">{{ $registration->admin_note }}</p>
                        </div>
                    </div>
                @endif
            </div>

            @if($registration->documents->count())
                <div class="bg-white rounded-3xl border border-gray-100/80 p-7">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="h-11 w-11 bg-gradient-to-br from-sky-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/20">
                            <i class="fas fa-file-alt text-white"></i>
                        </div>
                        <h2 class="font-extrabold text-gray-900 text-lg">Status Dokumen</h2>
                    </div>
                    <div class="space-y-3">
                        @foreach($registration->documents as $doc)
                            @php
                                $statusBadge = match($doc->verification_status) {
                                    'approved' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                    default => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                };
                                $statusIcon = match($doc->verification_status) {
                                    'approved' => 'fa-check-circle',
                                    'rejected' => 'fa-times-circle',
                                    default => 'fa-clock',
                                };
                                $statusText = match($doc->verification_status) {
                                    'approved' => 'Terverifikasi',
                                    'rejected' => 'Ditolak',
                                    default => 'Menunggu',
                                };
                            @endphp
                            <div class="flex items-center justify-between p-4 bg-gray-50/80 rounded-2xl border border-gray-100/50">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 bg-white rounded-xl flex items-center justify-center shadow-sm border border-gray-100">
                                        <i class="fas fa-file text-gray-400 text-sm"></i>
                                    </div>
                                    <span class="text-sm font-bold text-gray-900">{{ $doc->documentType->name ?? 'Dokumen' }}</span>
                                </div>
                                <span class="text-xs px-3.5 py-1.5 rounded-xl font-bold border {{ $statusBadge }}">
                                    <i class="fas {{ $statusIcon }} mr-1"></i>{{ $statusText }}
                                </span>
                            </div>
                            @if($doc->reject_reason)
                                <div class="ml-12 bg-red-50/80 rounded-xl p-3.5 border border-red-100/50">
                                    <p class="text-xs text-red-600 font-medium"><i class="fas fa-exclamation-circle mr-1"></i> Alasan: {{ $doc->reject_reason }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-gray-100/80 p-7 text-center">
                <div class="h-20 w-20 bg-gradient-to-br from-sky-400 to-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-sky-500/20">
                    <i class="fas fa-id-card text-white text-2xl"></i>
                </div>
                <h3 class="font-extrabold text-gray-900 text-lg">Kartu Pendaftaran</h3>
                <p class="text-gray-400 text-sm mt-1 font-medium">Cetak kartu pendaftaran Anda</p>
                <a href="{{ route('public.ppdb.card', $registration->registration_number) }}" target="_blank" class="btn-shine inline-flex items-center gap-2 mt-5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600 text-white px-7 py-3.5 rounded-2xl text-sm font-bold hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 hover:scale-105">
                    <i class="fas fa-print"></i> Lihat Kartu
                </a>
            </div>

            <div class="bg-white rounded-3xl border border-gray-100/80 p-7">
                <div class="flex items-center gap-3 mb-6">
                    <div class="h-11 w-11 bg-gradient-to-br from-purple-400 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/20">
                        <i class="fas fa-history text-white"></i>
                    </div>
                    <h3 class="font-extrabold text-gray-900">Riwayat Status</h3>
                </div>
                @if($registration->statusLogs->count())
                    <div class="relative">
                        <div class="absolute left-[15px] top-0 bottom-0 w-0.5 bg-gradient-to-b from-sky-500/20 via-purple-500/20 to-gray-200"></div>
                        <div class="space-y-4">
                            @foreach($registration->statusLogs->sortByDesc('created_at') as $log)
                                <div class="relative flex items-start gap-4 pl-1">
                                    <div class="h-8 w-8 bg-gradient-to-br from-sky-400 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0 z-10 shadow-sm shadow-sky-500/20">
                                        <i class="fas fa-circle text-white text-[6px]"></i>
                                    </div>
                                    <div class="flex-1 bg-gray-50/80 rounded-2xl p-4 border border-gray-100/50">
                                        <p class="text-xs text-gray-400 font-mono font-medium">{{ $log->created_at->format('d M Y H:i') }}</p>
                                        <p class="text-sm text-gray-700 mt-1.5 font-medium">
                                            <span class="font-bold">{{ $log->from_status ?: 'Baru' }}</span>
                                            <i class="fas fa-arrow-right mx-1.5 text-gray-300 text-[10px]"></i>
                                            <span class="font-bold text-sky-600">{{ $log->to_status }}</span>
                                        </p>
                                        @if($log->note)
                                            <p class="text-xs text-gray-500 mt-1.5 italic">{{ $log->note }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="h-14 w-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-history text-gray-300"></i>
                        </div>
                        <p class="text-gray-400 text-sm font-medium">Belum ada riwayat</p>
                    </div>
                @endif
            </div>

            <a href="{{ route('public.ppdb.check-status') }}" class="block text-center bg-gray-100 text-gray-600 px-6 py-3.5 rounded-2xl font-bold hover:bg-gray-200 transition-all duration-300 text-sm hover:-translate-y-0.5 flex items-center justify-center gap-2">
                <i class="fas fa-search"></i> Cek Status Lain
            </a>
        </div>
    </div>
</div>
@endsection
