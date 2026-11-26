<x-guest-layout>
    @php
        $profile = \App\Models\SchoolProfile::instance();
    @endphp

    <div class="min-h-screen flex items-center justify-center p-6 bg-slate-950 relative overflow-hidden">
        <!-- Glows -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="w-full max-w-md bg-slate-900/90 backdrop-blur-xl border border-white/10 p-8 sm:p-10 rounded-3xl shadow-2xl relative z-10">
            
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex justify-center mb-4">
                    @if($profile->logo)
                        <img src="{{ asset('storage/' . $profile->logo) }}" alt="{{ $profile->name }}" class="h-16 w-16 rounded-2xl object-cover shadow-xl shadow-sky-500/20 border-2 border-white/20">
                    @else
                        <div class="h-16 w-16 bg-gradient-to-br from-sky-500 to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-xl shadow-sky-500/20 border-2 border-white/20">
                            <i class="fas fa-user-plus"></i>
                        </div>
                    @endif
                </a>
                <h2 class="text-2xl font-black text-white">Buat Akun Baru</h2>
                <p class="text-slate-400 text-xs sm:text-sm mt-1.5 leading-relaxed">
                    Daftar akun untuk mengakses layanan sistem sekolah
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fas fa-user text-xs"></i>
                        </div>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama Anda" class="w-full pl-10 pr-4 py-3 rounded-2xl border border-white/10 bg-slate-800/80 text-white text-sm focus:border-sky-500 focus:bg-slate-800 focus:ring-4 focus:ring-sky-500/20 transition-all placeholder-slate-500">
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs" />
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fas fa-envelope text-xs"></i>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="email@domain.com" class="w-full pl-10 pr-4 py-3 rounded-2xl border border-white/10 bg-slate-800/80 text-white text-sm focus:border-sky-500 focus:bg-slate-800 focus:ring-4 focus:ring-sky-500/20 transition-all placeholder-slate-500">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fas fa-lock text-xs"></i>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" class="w-full pl-10 pr-4 py-3 rounded-2xl border border-white/10 bg-slate-800/80 text-white text-sm focus:border-sky-500 focus:bg-slate-800 focus:ring-4 focus:ring-sky-500/20 transition-all placeholder-slate-500">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                        Konfirmasi Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fas fa-check-double text-xs"></i>
                        </div>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" class="w-full pl-10 pr-4 py-3 rounded-2xl border border-white/10 bg-slate-800/80 text-white text-sm focus:border-sky-500 focus:bg-slate-800 focus:ring-4 focus:ring-sky-500/20 transition-all placeholder-slate-500">
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs" />
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-shine w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600 text-white py-3.5 rounded-2xl font-black text-sm shadow-xl shadow-sky-500/20 hover:shadow-sky-500/40 hover:scale-[1.02] transition-all mt-2">
                    <i class="fas fa-user-check text-xs"></i>
                    <span>Daftar Sekarang</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/10 text-center">
                <a href="{{ route('login') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300 inline-flex items-center gap-1.5 transition">
                    <span>Sudah memiliki akun? Masuk di sini</span>
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>

