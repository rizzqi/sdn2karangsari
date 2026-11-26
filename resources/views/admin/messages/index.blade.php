@extends('layouts.admin')
@section('title', 'Pesan Masuk Pengunjung')
@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200/60">
                <i class="fas fa-envelope text-xs"></i> Kotak Masuk
            </span>
            @if(isset($unreadCount) && $unreadCount > 0)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-black bg-rose-500 text-white shadow-sm shadow-rose-500/30 animate-pulse">
                    {{ $unreadCount }} Pesan Baru
                </span>
            @else
                <span class="text-xs text-slate-400 font-semibold">• Semua pesan sudah dibaca</span>
            @endif
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Pesan & Aspirasi Masuk</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Daftar pertanyaan, kritik, dan saran yang dikirim masyarakat lewat website</p>
    </div>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4 w-28">Status</th>
                    <th class="px-6 py-4">Pengirim</th>
                    <th class="px-6 py-4">Subjek / Topik</th>
                    <th class="px-6 py-4">Waktu Diterima</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($messages ?? [] as $message)
                <tr class="hover:bg-slate-50/70 transition duration-150 {{ !$message->is_read ? 'bg-sky-50/40 font-semibold' : '' }}">
                    <td class="px-6 py-4">
                        @if(!$message->is_read)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-sky-500 text-white shadow-sm shadow-sky-500/30">
                                <span class="h-1.5 w-1.5 rounded-full bg-white animate-ping"></span>
                                Baru
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                                <i class="fas fa-check text-[9px]"></i> Dibaca
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-xl flex items-center justify-center text-xs font-black flex-shrink-0 {{ !$message->is_read ? 'bg-sky-500 text-white shadow-md shadow-sky-500/20' : 'bg-slate-100 text-slate-600' }}">
                                {{ strtoupper(substr($message->name, 0, 2)) }}
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 block leading-tight">{{ $message->name }}</span>
                                <span class="text-xs text-slate-400 font-normal">{{ $message->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-slate-800 line-clamp-1 max-w-md">
                            {{ $message->subject ?: '(Tanpa Subjek)' }}
                        </div>
                        @if($message->isReplied())
                            <span class="inline-flex items-center gap-1 mt-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/60 px-2 py-0.5 rounded-full">
                                <i class="fas fa-reply text-[9px]"></i> Sudah Dibalas
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-500 font-medium">
                        {{ $message->created_at?->format('d M Y, H:i') ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.messages.show', $message) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200 shadow-sm" title="Baca & Balas Pesan">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200 shadow-sm" title="Hapus Pesan">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center">
                        <div class="h-16 w-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Kotak masuk masih kosong</h4>
                        <p class="text-xs text-slate-400 mt-1">Belum ada pesan dari formulir kontak publik.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $messages->links() }}
</div>

@endsection
