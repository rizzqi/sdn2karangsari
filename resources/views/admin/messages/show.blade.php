@extends('layouts.admin')
@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.messages.index') }}" class="h-9 w-9 bg-gray-100 rounded-lg flex items-center justify-center hover:bg-gray-200 transition">
        <i class="fas fa-arrow-left text-gray-500 text-sm"></i>
    </a>
    <div>
        <h3 class="text-lg font-semibold text-gray-800">Detail Pesan</h3>
        <p class="text-gray-400 text-xs">Dari {{ $message->name }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
                @if(!$message->is_read)
                    <span class="w-3 h-3 bg-blue-500 rounded-full inline-block"></span>
                    <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Baru</span>
                @else
                    <span class="w-3 h-3 bg-gray-300 rounded-full inline-block"></span>
                    <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded-full">Sudah dibaca</span>
                @endif
                @if($message->isReplied())
                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full"><i class="fas fa-check mr-1"></i>Sudah Dibalas</span>
                @endif
            </div>
            <span class="text-sm text-gray-400">{{ $message->created_at?->format('d/m/Y H:i') ?? '-' }}</span>
        </div>

        <div class="space-y-3">
            <div>
                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Nama</label>
                <p class="text-gray-800 font-medium">{{ $message->name }}</p>
            </div>
            <div>
                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Email</label>
                <p class="text-gray-800 font-medium">{{ $message->email }}</p>
            </div>
            <div>
                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Subjek</label>
                <p class="text-gray-800 font-medium">{{ $message->subject ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="p-6">
        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Pesan</label>
        <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
            <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
        </div>
    </div>

    @if($message->isReplied())
    <div class="p-6 border-t border-gray-100">
        <label class="text-xs font-bold text-emerald-500 uppercase tracking-wider block mb-2"><i class="fas fa-reply mr-1"></i> Balasan</label>
        <div class="bg-emerald-50 rounded-xl p-5 border border-emerald-100">
            <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $message->reply }}</p>
        </div>
        <p class="text-gray-400 text-xs mt-2">Dibalas {{ $message->replied_at?->format('d/m/Y H:i') ?? '-' }}</p>
    </div>
    @endif

    <div class="p-6 border-t border-gray-100">
        @if(!$message->isReplied())
        <!-- Form Balasan -->
        <div class="mb-6">
            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Balas Pesan</label>
            <form action="{{ route('admin.messages.reply', $message) }}" method="POST">
                @csrf
                <textarea name="reply" rows="4" placeholder="Tuliskan balasan Anda..." class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 text-sm p-4 resize-none" required>{{ old('reply') }}</textarea>
                @error('reply') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                <div class="flex items-center gap-3 mt-3">
                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:shadow-lg hover:shadow-blue-500/25 transition-all duration-300">
                        <i class="fas fa-paper-plane mr-1"></i> Kirim Balasan
                    </button>
                    <span class="text-gray-400 text-xs">Balasan akan dikirim ke <strong>{{ $message->email }}</strong></span>
                </div>
            </form>
        </div>
        @endif

        <div class="flex items-center gap-3">
            @if(!$message->is_read)
                <form method="POST" action="{{ route('admin.messages.read', $message) }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-100 transition">
                        <i class="fas fa-check mr-1"></i> Tandai Sudah Dibaca
                    </button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-100 transition">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
