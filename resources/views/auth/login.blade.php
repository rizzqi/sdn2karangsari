<x-guest-layout>
    @php
        $profile = \App\Models\SchoolProfile::instance();
    @endphp

    <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6 lg:p-10 relative overflow-hidden bg-[#f8fafd]">
        
        <!-- Soft Ambient Light Glows -->
        <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-blue-200/40 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-indigo-200/30 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-sky-100/30 rounded-full blur-[150px] pointer-events-none"></div>
        
        <!-- Subtle Pattern -->
        <div class="absolute inset-0 opacity-[0.25] pointer-events-none" style="background-image: radial-gradient(rgba(148, 163, 184, 0.3) 1px, transparent 1px); background-size: 24px 24px;"></div>

        <!-- Top Navigation Strip -->
        <div class="w-full max-w-5xl mx-auto flex items-center justify-between mb-6 relative z-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                @if($profile->logo)
                    <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo {{ $profile->name }}" class="h-10 w-10 rounded-xl object-cover shadow-sm group-hover:scale-105 transition ring-1 ring-slate-900/10">
                @else
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-blue-700 to-indigo-800 flex items-center justify-center text-white shadow-sm group-hover:scale-105 transition">
                        <i class="fas fa-graduation-cap text-base text-blue-200"></i>
                    </div>
                @endif
                <div class="hidden sm:block">
                    <span class="font-extrabold text-slate-900 text-sm block leading-tight group-hover:text-blue-700 transition">{{ $profile->name }}</span>
                    <span class="text-[11px] font-bold text-blue-600 block">Terakreditasi {{ $profile->accreditation ?? 'A' }}</span>
                </div>
            </a>

            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 hover:text-blue-700 border border-slate-200/90 px-4 py-2 rounded-full text-xs font-bold shadow-xs hover:shadow transition">
                <i class="fas fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <!-- Main Card Container (Split-Panel Elevated Frame) -->
        <div class="w-full max-w-5xl bg-white rounded-3xl sm:rounded-[32px] border border-slate-200/90 shadow-2xl shadow-blue-900/5 overflow-hidden grid lg:grid-cols-12 relative z-10">
            
            <!-- Left Side: Educational Branding (Col 5) -->
            <div class="lg:col-span-5 bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-900 text-white p-8 sm:p-12 flex flex-col justify-between relative overflow-hidden">
                <!-- Ambient Glow inside left panel -->
                <div class="absolute -top-20 -left-20 w-64 h-64 bg-sky-400/25 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-indigo-400/25 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute inset-0 opacity-[0.08] pointer-events-none" style="background-image: radial-gradient(rgba(255, 255, 255, 0.6) 1px, transparent 1px); background-size: 20px 20px;"></div>

                <!-- Top Info -->
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/20 px-3.5 py-1.5 rounded-full text-xs font-bold text-blue-100 mb-6">
                        <span class="h-2 w-2 rounded-full bg-sky-300 animate-pulse"></span>
                        Portal Resmi Administrator
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-black text-white leading-tight mb-3">
                        Sistem Informasi Terpadu
                    </h2>
                    <p class="text-blue-100/90 text-xs sm:text-sm leading-relaxed font-normal">
                        Manajemen konten website, agenda kegiatan kependidikan, transparansi anggaran, serta verifikasi pendaftaran PPDB daring.
                    </p>
                </div>

                <!-- Middle: 3 Pillars Highlight -->
                <div class="relative z-10 my-8 sm:my-10 space-y-3.5">
                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                        <div class="h-8 w-8 rounded-xl bg-white/20 flex items-center justify-center text-sky-200 text-xs flex-shrink-0">
                            <i class="fas fa-shield-halved"></i>
                        </div>
                        <div>
                            <span class="font-bold text-white text-xs block">Keamanan Data Terpusat</span>
                            <span class="text-[11px] text-blue-100/80 block">Autentikasi terenkripsi & proteksi hak akses</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                        <div class="h-8 w-8 rounded-xl bg-white/20 flex items-center justify-center text-sky-200 text-xs flex-shrink-0">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <span class="font-bold text-white text-xs block">Verifikasi PPDB Real-Time</span>
                            <span class="text-[11px] text-blue-100/80 block">Validasi calon murid & penerbitan kartu seleksi</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                        <div class="h-8 w-8 rounded-xl bg-white/20 flex items-center justify-center text-sky-200 text-xs flex-shrink-0">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div>
                            <span class="font-bold text-white text-xs block">Publikasi Warta & Berkas BOS</span>
                            <span class="text-[11px] text-blue-100/80 block">Keterbukaan informasi publik & akuntabilitas</span>
                        </div>
                    </div>
                </div>

                <!-- Bottom Accreditation -->
                <div class="relative z-10 pt-4 border-t border-white/15 flex items-center justify-between text-[11px] text-blue-200 font-medium">
                    <span class="flex items-center gap-1.5"><i class="fas fa-award text-amber-300"></i> Terakreditasi {{ $profile->accreditation ?? 'A' }}</span>
                    <span>NPSN: {{ $profile->npsn ?? '20334567' }}</span>
                </div>
            </div>

            <!-- Right Side: Login Form (Col 7 - Pure Clean White) -->
            <div class="lg:col-span-7 bg-white p-8 sm:p-12 lg:p-14 flex flex-col justify-center">
                
                <div class="max-w-md mx-auto w-full">
                    
                    <!-- Header -->
                    <div class="mb-8">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-800 border border-blue-200/80 mb-3">
                            <i class="fas fa-lock text-[10px] text-blue-600"></i>
                            <span>Autentikasi Pengguna</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                            Masuk Akun
                        </h1>
                        <p class="text-slate-500 text-xs sm:text-sm mt-1.5">
                            Silakan masukkan alamat email dan kata sandi Anda untuk mengakses panel admin.
                        </p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-5" :status="session('status')" />

                    @if(session('success'))
                        <div class="mb-5 p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-900 text-xs font-semibold flex items-center gap-3 shadow-xs">
                            <div class="h-8 w-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check-circle text-sm"></i>
                            </div>
                            <span class="leading-relaxed">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPass: false }">
                        @csrf

                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Alamat Email
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                    <i class="fas fa-envelope text-xs"></i>
                                </div>
                                <input id="email" 
                                       type="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autofocus 
                                       autocomplete="username" 
                                       placeholder="admin@sdn2karangsari.sch.id" 
                                       class="w-full pl-11 pr-4 py-3.5 rounded-2xl border border-slate-200/90 bg-slate-50/70 text-slate-900 text-sm font-medium focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all placeholder:text-slate-400">
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-600" />
                        </div>

                        <!-- Password with Show/Hide Toggle -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Kata Sandi
                                </label>
                                @if (Route::has('password.request'))
                                    <a class="text-xs text-blue-600 hover:text-blue-800 font-bold transition" href="{{ route('password.request') }}">
                                        Lupa sandi?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                    <i class="fas fa-lock text-xs"></i>
                                </div>
                                <input id="password" 
                                       :type="showPass ? 'text' : 'password'" 
                                       name="password" 
                                       required 
                                       autocomplete="current-password" 
                                       placeholder="••••••••" 
                                       class="w-full pl-11 pr-12 py-3.5 rounded-2xl border border-slate-200/90 bg-slate-50/70 text-slate-900 text-sm font-medium focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all placeholder:text-slate-400">
                                <button type="button" 
                                        @click="showPass = !showPass" 
                                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 transition" 
                                        tabindex="-1"
                                        title="Tampilkan / Sembunyikan sandi">
                                    <i class="fas" :class="showPass ? 'fa-eye-slash text-blue-600' : 'fa-eye'"></i>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-rose-600" />
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between pt-1">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                                <input id="remember_me" 
                                       type="checkbox" 
                                       class="rounded-lg border-slate-300 text-blue-600 shadow-xs focus:ring-blue-500 h-4 w-4" 
                                       name="remember">
                                <span class="ms-2.5 text-xs text-slate-600 font-semibold">Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-shine w-full inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 hover:from-blue-500 hover:to-indigo-600 text-white py-3.5 sm:py-4 rounded-2xl font-bold text-sm shadow-xl shadow-blue-600/25 hover:shadow-blue-600/35 hover:-translate-y-0.5 transition-all">
                            <i class="fas fa-sign-in-alt text-xs"></i>
                            <span>Masuk ke Dashboard</span>
                        </button>
                    </form>

                    <!-- Security Note -->
                    <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-center gap-2 text-xs text-slate-400">
                        <i class="fas fa-shield-halved text-blue-600"></i>
                        <span>Dilindungi Enkripsi SSL 256-bit Resmi</span>
                    </div>

                </div>

            </div>

        </div>

        <!-- Footer Copyright -->
        <div class="mt-8 text-center text-xs text-slate-400 relative z-10">
            <span>&copy; {{ date('Y') }} {{ $profile->name }}. Hak Cipta Dilindungi Undang-Undang.</span>
        </div>

    </div>
</x-guest-layout>
