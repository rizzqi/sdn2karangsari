<x-guest-layout>
    @php
        $profile = \App\Models\SchoolProfile::instance();
    @endphp

    <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6 lg:p-10 bg-[#EEF4FF]">
        
        <div class="w-full max-w-4xl mx-auto flex items-center justify-between mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                @if($profile->logo)
                    <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo {{ $profile->name }}" class="h-10 w-10 rounded-lg object-cover border border-blue-100">
                @else
                    <div class="h-10 w-10 rounded-lg bg-[#0B2A5B] flex items-center justify-center text-[#FFC21A]">
                        <i class="fas fa-school text-base"></i>
                    </div>
                @endif
                <div class="hidden sm:block">
                    <span class="font-serif font-bold text-[#0B2A5B] text-base block leading-tight">{{ $profile->name }}</span>
                    <span class="text-[11px] font-medium text-[#1E56B8] block">Terakreditasi {{ $profile->accreditation ?? 'A' }}</span>
                </div>
            </a>

            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-white hover:bg-[#EEF4FF] text-[#1E56B8] hover:text-[#0B2A5B] border border-[#1E56B8] px-4 py-2 rounded-lg text-xs font-semibold transition-colors">
                <i class="fas fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <div class="w-full max-w-4xl bg-white rounded-2xl border border-blue-100 shadow-[0_18px_40px_-14px_rgba(11,42,91,0.14)] overflow-hidden grid lg:grid-cols-12">
            
            <div class="lg:col-span-5 bg-[#0B2A5B] text-white p-8 sm:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-[#0B2A5B]">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#FFC21A] mb-3">
                        Portal Administrator &amp; Guru
                    </p>

                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-white leading-snug mb-3">
                        Sistem Informasi Sekolah
                    </h2>
                    <p class="text-blue-100 text-xs sm:text-sm leading-relaxed">
                        Pengelolaan warta kegiatan, transparansi anggaran sekolah, arsip dokumen, serta verifikasi pendaftaran PPDB.
                    </p>
                </div>

                <div class="my-8 space-y-3 text-xs text-blue-100">
                    <div class="flex items-start gap-2.5">
                        <i class="fas fa-check text-[#FFC21A] mt-0.5"></i>
                        <span>Publikasi berita, pengumuman, dan galeri kegiatan</span>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <i class="fas fa-check text-[#FFC21A] mt-0.5"></i>
                        <span>Verifikasi pendaftaran dan berkas calon siswa PPDB</span>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <i class="fas fa-check text-[#FFC21A] mt-0.5"></i>
                        <span>Pengelolaan data guru, kelas, dan laporan BOS</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-white/15 flex items-center justify-between text-xs text-blue-200">
                    <span>Terakreditasi {{ $profile->accreditation ?? 'A' }}</span>
                    <span>NPSN: {{ $profile->npsn ?? '20334567' }}</span>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
                <div class="max-w-md mx-auto w-full">
                    <div class="mb-7">
                        <span class="block w-8 h-1 bg-[#FFC21A] rounded-full mb-3"></span>
                        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#0B2A5B]">
                            Masuk Akun
                        </h1>
                        <p class="text-slate-500 text-xs sm:text-sm mt-1">
                            Masukkan alamat email dan kata sandi Anda untuk mengakses panel admin.
                        </p>
                    </div>

                    <x-auth-session-status class="mb-5" :status="session('status')" />

                    @if(session('success'))
                        <div class="mb-5 p-3.5 rounded-lg bg-[#EEF4FF] border border-blue-200 text-[#0B2A5B] text-xs font-medium flex items-center gap-2.5">
                            <i class="fas fa-check-circle text-[#1E56B8]"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{ showPass: false }">
                        @csrf

                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Alamat Email
                            </label>
                            <input id="email" 
                                   type="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="username" 
                                   placeholder="admin@sdn2karangsari.sch.id" 
                                   class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-slate-900 text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 placeholder:text-slate-400">
                            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-[#0B2A5B]" />
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-xs font-semibold text-slate-700">
                                    Kata Sandi
                                </label>
                                @if (Route::has('password.request'))
                                    <a class="text-xs text-[#1E56B8] hover:text-[#0B2A5B] font-semibold transition-colors" href="{{ route('password.request') }}">
                                        Lupa sandi?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <input id="password" 
                                       :type="showPass ? 'text' : 'password'" 
                                       name="password" 
                                       required 
                                       autocomplete="current-password" 
                                       placeholder="••••••••" 
                                       class="w-full px-3.5 pr-11 py-2.5 rounded-lg border border-blue-200 bg-white text-slate-900 text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 placeholder:text-slate-400">
                                <button type="button" 
                                        @click="showPass = !showPass" 
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#1E56B8] transition-colors" 
                                        tabindex="-1"
                                        title="Tampilkan / Sembunyikan sandi">
                                    <i class="fas" :class="showPass ? 'fa-eye-slash text-[#1E56B8]' : 'fa-eye'"></i>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-[#0B2A5B]" />
                        </div>

                        <div class="pt-1">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                                <input id="remember_me" 
                                       type="checkbox" 
                                       class="rounded border-blue-300 text-[#0B2A5B] focus:ring-[#1E56B8] h-4 w-4" 
                                       name="remember">
                                <span class="ms-2 text-xs text-slate-600 font-medium">Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white py-3 rounded-lg font-semibold text-sm transition-colors">
                            <i class="fas fa-sign-in-alt text-xs text-[#FFC21A]"></i>
                            <span>Masuk ke Dashboard</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <div class="mt-6 text-center text-xs text-slate-500">
            <span>&copy; {{ date('Y') }} {{ $profile->name }}. Hak Cipta Dilindungi Undang-Undang.</span>
        </div>

    </div>
</x-guest-layout>
