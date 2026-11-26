@extends('layouts.app')

@section('title', 'Hubungi Kami - SDN 2 Karangsari')

@section('content')
<!-- ===== HERO BANNER ===== -->
<div class="animated-bg text-white py-20 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="float-shape"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [['label' => 'Kontak & Lokasi']]])
        <div data-aos="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider mb-6 text-sky-200">
                <span class="h-2 w-2 rounded-full bg-sky-400 animate-pulse"></span>
                Layanan Informasi
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                Kontak & Lokasi
            </h1>
            <p class="text-slate-300 mt-4 text-base sm:text-lg max-w-2xl leading-relaxed">
                Punya pertanyaan mengenai program sekolah atau pendaftaran PPDB? Kami siap membantu Anda.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Formulir Kontak (7 cols) -->
        <div class="lg:col-span-7" data-aos="fade-right">
            <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-sm">
                <div class="flex items-center gap-3.5 mb-8 pb-4 border-b border-slate-100">
                    <div class="h-12 w-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-slate-900">Kirim Pesan</h2>
                        <p class="text-xs text-slate-400">Isi formulir berikut dan kami akan merespons secepatnya</p>
                    </div>
                </div>

                <form action="{{ route('public.contact.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama Anda" class="w-full px-4 py-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                            @error('name') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Alamat Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@domain.com" class="w-full px-4 py-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                            @error('email') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Subjek Pesan <span class="text-red-500">*</span></label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Pertanyaan PPDB / Kerjasama" class="w-full px-4 py-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                        @error('subject') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Isi Pesan <span class="text-red-500">*</span></label>
                        <textarea id="message" name="message" rows="5" placeholder="Tuliskan detail pertanyaan atau pesan Anda..." class="w-full px-4 py-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all resize-none" required>{{ old('message') }}</textarea>
                        @error('message') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn-shine w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600 text-white px-8 py-4 rounded-2xl font-black text-sm shadow-xl shadow-sky-500/20 hover:shadow-sky-500/40 hover:scale-[1.02] transition-all">
                        <i class="fas fa-paper-plane text-xs"></i>
                        <span>Kirim Pesan Sekarang</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Info Kontak & Lokasi (5 cols) -->
        <div class="lg:col-span-5 space-y-6" data-aos="fade-left">
            <div class="bg-white rounded-3xl border border-slate-100 p-8 shadow-sm">
                <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-slate-100">
                    <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg shadow-sm">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h3 class="font-black text-slate-900 text-lg">Alamat & Kantor</h3>
                        <p class="text-xs text-slate-400">Informasi operasional sekolah</p>
                    </div>
                </div>

                <div class="space-y-5">
                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm flex-shrink-0 mt-0.5">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Alamat Lengkap</span>
                            <p class="text-sm text-slate-800 leading-relaxed font-medium mt-0.5">{{ $profile->address ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm flex-shrink-0 mt-0.5">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Telepon / WhatsApp</span>
                            <p class="text-sm text-slate-800 font-bold mt-0.5">{{ $profile->phone ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm flex-shrink-0 mt-0.5">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Email Resmi</span>
                            <p class="text-sm text-slate-800 font-bold mt-0.5">{{ $profile->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm flex-shrink-0 mt-0.5">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Jam Operasional</span>
                            <p class="text-sm text-slate-800 font-medium mt-0.5">Senin - Sabtu: 07.00 - 13.30 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

