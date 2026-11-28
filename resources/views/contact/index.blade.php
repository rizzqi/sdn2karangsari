@extends('layouts.app')

@section('title', 'Hubungi Kami - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Kontak &amp; Lokasi"
    eyebrow="Layanan Informasi"
    subtitle="Punya pertanyaan mengenai program sekolah atau pendaftaran PPDB? Kami siap membantu Anda."
    :breadcrumbs="[['label' => 'Kontak & Lokasi']]"
/>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-7">
            <div class="bg-white rounded-xl border border-blue-100 p-6 sm:p-8">
                <div class="mb-6 pb-4 border-b border-blue-100">
                    <h2 class="font-serif text-xl font-bold text-[#0B2A5B]">Kirim Pesan</h2>
                    <p class="text-xs text-slate-500 mt-1">Isi formulir berikut dan kami akan merespons pada jam kerja sekolah.</p>
                </div>

                <form action="{{ route('public.contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-[#1E56B8]">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama Anda" class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 transition-colors" required>
                            @error('name') <span class="text-[#0B2A5B] text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email <span class="text-[#1E56B8]">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@domain.com" class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 transition-colors" required>
                            @error('email') <span class="text-[#0B2A5B] text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-xs font-semibold text-slate-700 mb-1.5">Subjek Pesan <span class="text-[#1E56B8]">*</span></label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Pertanyaan PPDB / Kerjasama" class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 transition-colors" required>
                        @error('subject') <span class="text-[#0B2A5B] text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-semibold text-slate-700 mb-1.5">Isi Pesan <span class="text-[#1E56B8]">*</span></label>
                        <textarea id="message" name="message" rows="4" placeholder="Tuliskan detail pertanyaan atau pesan Anda..." class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 transition-colors resize-none" required>{{ old('message') }}</textarea>
                        @error('message') <span class="text-[#0B2A5B] text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white px-6 py-2.5 rounded-lg font-semibold text-sm transition-colors">
                        <i class="fas fa-paper-plane text-xs text-[#FFC21A]"></i>
                        <span>Kirim Pesan</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-[#EEF4FF] rounded-xl border border-blue-100 p-6 sm:p-8">
                <h3 class="font-serif font-bold text-[#0B2A5B] text-lg pb-4 mb-5 border-b border-blue-200/70">Alamat &amp; Kantor Sekolah</h3>

                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-[#1E56B8] mt-1 w-4 text-center flex-shrink-0"></i>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Alamat Lengkap</span>
                            <p class="text-sm text-[#0B2A5B] leading-relaxed font-medium mt-0.5">{{ $profile->address ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i class="fas fa-phone text-[#1E56B8] mt-1 w-4 text-center flex-shrink-0"></i>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Telepon / WhatsApp</span>
                            <p class="text-sm text-[#0B2A5B] font-semibold mt-0.5">{{ $profile->phone ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i class="fas fa-envelope text-[#1E56B8] mt-1 w-4 text-center flex-shrink-0"></i>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Email Resmi</span>
                            <p class="text-sm text-[#0B2A5B] font-semibold mt-0.5">{{ $profile->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i class="far fa-clock text-[#1E56B8] mt-1 w-4 text-center flex-shrink-0"></i>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Jam Operasional</span>
                            <p class="text-sm text-[#0B2A5B] font-medium mt-0.5">Senin – Sabtu: 07.00 – 13.30 WIB</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 pt-2 border-t border-blue-200/60">
                        <i class="fas fa-award text-[#1E56B8] mt-1 w-4 text-center flex-shrink-0"></i>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Identitas Resmi Sekolah</span>
                            <p class="text-sm text-[#0B2A5B] font-semibold mt-0.5">
                                NPSN {{ $profile->npsn ?? '20334567' }} &middot; Akreditasi {{ $profile->accreditation ?? 'A' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
