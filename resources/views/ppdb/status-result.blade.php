@extends('layouts.app')

@section('title', 'Status PPDB - ' . $registration->registration_number)

@section('content')
<x-page-header
    title="Status Pendaftaran"
    eyebrow="Pelacakan Berkas"
    :subtitle="'Nomor Registrasi: ' . $registration->registration_number"
    :breadcrumbs="[
        ['label' => 'PPDB Online', 'url' => route('public.ppdb.landing')],
        ['label' => 'Cek Status', 'url' => route('public.ppdb.check-status')],
        ['label' => 'Status Pendaftaran'],
    ]"
/>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-blue-100 p-6">
                <h2 class="font-serif font-bold text-[#0B2A5B] text-lg mb-4 pb-3 border-b border-blue-100">Informasi Pendaftaran</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="bg-[#EEF4FF]/65 rounded-lg p-3.5 border border-blue-100">
                        <span class="text-[#1E56B8] text-xs font-semibold block mb-0.5">No. Registrasi</span>
                        <span class="font-bold text-[#0B2A5B] font-mono text-sm">{{ $registration->registration_number }}</span>
                    </div>
                    <div class="bg-[#EEF4FF]/65 rounded-lg p-3.5 border border-blue-100">
                        <span class="text-[#1E56B8] text-xs font-semibold block mb-0.5">Nama Lengkap</span>
                        <span class="font-bold text-[#0B2A5B] text-sm">{{ $registration->full_name }}</span>
                    </div>
                    <div class="bg-[#EEF4FF]/65 rounded-lg p-3.5 border border-blue-100">
                        <span class="text-[#1E56B8] text-xs font-semibold block mb-0.5">Gelombang</span>
                        <span class="font-bold text-[#0B2A5B] text-sm">{{ $registration->wave->name ?? '-' }}</span>
                    </div>
                    <div class="bg-[#EEF4FF]/65 rounded-lg p-3.5 border border-blue-100">
                        <span class="text-[#1E56B8] text-xs font-semibold block mb-0.5">Tanggal Daftar</span>
                        <span class="font-bold text-[#0B2A5B] text-sm">{{ $registration->submitted_at?->format('d M Y H:i') ?? '-' }}</span>
                    </div>
                    @if($registration->phone)
                        <div class="bg-[#EEF4FF]/65 rounded-lg p-3.5 border border-blue-100 sm:col-span-2 flex items-center justify-between">
                            <div>
                                <span class="text-[#1E56B8] text-xs font-semibold block mb-0.5">WhatsApp Terdaftar</span>
                                <span class="font-bold text-[#0B2A5B] font-mono text-sm">{{ $registration->phone }}</span>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0B2A5B] bg-white border border-blue-100 px-2.5 py-1 rounded-full">
                                <i class="fas fa-check-circle text-[#1E56B8]"></i> Terdaftar
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl border border-blue-100 p-6">
                <h2 class="font-serif font-bold text-[#0B2A5B] text-lg mb-4 pb-3 border-b border-blue-100">Status Saat Ini</h2>
                @php
                    $colorMap = [
                        'gray' => 'bg-slate-100 text-slate-700 border-slate-200',
                        'blue' => 'bg-[#EEF4FF] text-[#1E56B8] border-blue-200',
                        'yellow' => 'bg-[#FFF9E6] text-[#0B2A5B] border-[#F3DF99]',
                        'green' => 'bg-[#EEF4FF] text-[#0B2A5B] border-blue-200',
                        'indigo' => 'bg-[#0B2A5B] text-white border-[#0B2A5B]',
                        'orange' => 'bg-[#FFF9E6] text-[#0B2A5B] border-[#F3DF99]',
                        'purple' => 'bg-[#EEF4FF] text-[#0B2A5B] border-blue-200',
                        'emerald' => 'bg-[#0B2A5B] text-[#FFC21A] border-[#0B2A5B]',
                        'red' => 'bg-[#FFF9E6] text-[#0B2A5B] border-[#F3DF99]',
                    ];
                @endphp
                <div>
                    <span class="inline-block px-4 py-2 rounded-lg font-bold text-sm border {{ $colorMap[$registration->statusColor()] ?? 'bg-[#EEF4FF] text-[#0B2A5B] border-blue-200' }}">
                        {{ $registration->statusLabel() }}
                    </span>
                </div>

                @if($registration->admin_note)
                    <div class="mt-4 bg-[#FFF9E6] border border-[#F3DF99] rounded-lg p-4">
                        <p class="text-xs font-bold text-[#0B2A5B]">Catatan Panitia PPDB</p>
                        <p class="text-sm text-slate-700 mt-1 leading-relaxed">{{ $registration->admin_note }}</p>
                    </div>
                @endif
            </div>

            @if($registration->documents->count())
                <div class="bg-white rounded-xl border border-blue-100 p-6">
                    <h2 class="font-serif font-bold text-[#0B2A5B] text-lg mb-4 pb-3 border-b border-blue-100">Status Dokumen</h2>
                    <div class="space-y-3">
                        @foreach($registration->documents as $doc)
                            @php
                                $statusBadge = match($doc->verification_status) {
                                    'approved' => 'bg-[#0B2A5B] text-white border-[#0B2A5B]',
                                    'rejected' => 'bg-[#FFF9E6] text-[#0B2A5B] border-[#F3DF99]',
                                    default => 'bg-[#EEF4FF] text-[#1E56B8] border-blue-200',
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
                            <div class="flex items-center justify-between p-3.5 bg-[#EEF4FF]/65 rounded-lg border border-blue-100">
                                <span class="text-sm font-semibold text-[#0B2A5B]">{{ $doc->documentType->name ?? 'Dokumen' }}</span>
                                <span class="text-xs px-3 py-1 rounded-full font-semibold border {{ $statusBadge }}">
                                    <i class="fas {{ $statusIcon }} mr-1"></i>{{ $statusText }}
                                </span>
                            </div>
                            @if($doc->reject_reason)
                                <div class="ml-4 bg-[#FFF9E6] rounded-lg p-3 border border-[#F3DF99]">
                                    <p class="text-xs text-[#0B2A5B] font-medium"><i class="fas fa-exclamation-circle mr-1"></i> Alasan: {{ $doc->reject_reason }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-[#FFF9E6] rounded-xl border border-[#F3DF99] p-6 text-center">
                <h3 class="font-serif font-bold text-[#0B2A5B] text-lg">Kartu Pendaftaran</h3>
                <p class="text-slate-700 text-xs mt-1">Cetak bukti kartu pendaftaran Anda</p>
                <a href="{{ route('public.ppdb.card', $registration->registration_number) }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 mt-4 bg-[#0B2A5B] hover:bg-[#082047] text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-colors">
                    <i class="fas fa-print text-xs text-[#FFC21A]"></i> Lihat &amp; Cetak Kartu
                </a>
            </div>

            <div class="bg-white rounded-xl border border-blue-100 p-6">
                <h3 class="font-serif font-bold text-[#0B2A5B] text-base mb-4 pb-3 border-b border-blue-100">Riwayat Status</h3>
                @if($registration->statusLogs->count())
                    <div class="space-y-3">
                        @foreach($registration->statusLogs->sortByDesc('created_at') as $log)
                            <div class="p-3 bg-[#EEF4FF]/65 rounded-lg border border-blue-100">
                                <p class="text-[11px] text-slate-500 font-mono">{{ $log->created_at->format('d M Y H:i') }}</p>
                                <p class="text-xs text-slate-700 mt-1">
                                    <span class="font-semibold">{{ $log->from_status ?: 'Baru' }}</span>
                                    <i class="fas fa-arrow-right mx-1.5 text-slate-400 text-[10px]"></i>
                                    <span class="font-bold text-[#0B2A5B]">{{ $log->to_status }}</span>
                                </p>
                                @if($log->note)
                                    <p class="text-xs text-slate-500 mt-1 italic">{{ $log->note }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-400 text-xs text-center py-4">Belum ada riwayat perubahan status.</p>
                @endif
            </div>

            <a href="{{ route('public.ppdb.check-status') }}" class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-[#EEF4FF] border border-[#1E56B8] text-[#1E56B8] px-5 py-2.5 rounded-lg font-semibold transition-colors text-xs">
                <i class="fas fa-search"></i> Cek Status Pendaftar Lain
            </a>
        </div>
    </div>
</div>
@endsection
