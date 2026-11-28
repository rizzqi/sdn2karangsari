<x-guest-layout>
    @php
        $profile = \App\Models\SchoolProfile::instance();
    @endphp

    <div class="min-h-screen flex items-center justify-center p-6 bg-[#EEF4FF]">
        <div class="w-full max-w-md bg-white border border-blue-100 p-8 rounded-2xl shadow-[0_18px_40px_-14px_rgba(11,42,91,0.14)]">
            
            <div class="text-center mb-6">
                <a href="{{ route('login') }}" class="inline-flex justify-center mb-3">
                    @if($profile->logo)
                        <img src="{{ asset('storage/' . $profile->logo) }}" alt="{{ $profile->name }}" class="h-14 w-14 rounded-lg object-cover border border-blue-100">
                    @else
                        <div class="h-14 w-14 bg-[#0B2A5B] rounded-lg flex items-center justify-center text-[#FFC21A] text-xl">
                            <i class="fas fa-lock-open"></i>
                        </div>
                    @endif
                </a>
                <h2 class="font-serif text-2xl font-bold text-[#0B2A5B]">Buat Kata Sandi Baru</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-1">
                    Silakan atur kata sandi baru untuk akun Anda.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-slate-900 text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 placeholder-slate-400">
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs" />
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-slate-900 text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 placeholder-slate-400">
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-lg border border-blue-200 bg-white text-slate-900 text-sm focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 placeholder-slate-400">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs" />
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-[#0B2A5B] hover:bg-[#082047] text-white py-2.5 rounded-lg font-semibold text-sm transition-colors">
                    <span>Simpan Kata Sandi Baru</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-blue-100 text-center">
                <a href="{{ route('login') }}" class="text-xs font-semibold text-[#1E56B8] hover:text-[#0B2A5B] inline-flex items-center gap-1.5 transition-colors">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    <span>Kembali ke Halaman Masuk</span>
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
