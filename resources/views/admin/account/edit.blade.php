@extends('layouts.admin')
@section('title', 'Akun & Keamanan Admin')
@section('content')
<div class="space-y-8 max-w-5xl">

    <!-- Ringkasan Akun Aktif -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-blue-950 rounded-3xl p-6 sm:p-7 text-white shadow-lg border border-slate-700/70">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="h-14 w-14 rounded-2xl bg-gradient-to-tr from-sky-500 to-blue-600 text-white font-black text-xl flex items-center justify-center shadow-md flex-shrink-0">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg sm:text-xl font-black text-white">{{ $user->name }}</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-sky-400/20 text-sky-300 border border-sky-400/30">
                            {{ $user->role ?? 'Administrator' }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-300 mt-1">{{ $user->email }}</p>
                </div>
            </div>
            <div class="text-xs text-slate-300 bg-white/5 border border-white/10 rounded-2xl px-4 py-3 max-w-xs leading-relaxed">
                <i class="fas fa-shield-halved text-amber-400 mr-1.5"></i>
                Gunakan halaman ini untuk memperbarui email login atau mengganti kata sandi akun admin secara berkala.
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

        <!-- Form 1: Ubah Nama & Email Login -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-7">
            <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-slate-100">
                <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base">
                    <i class="fas fa-user-pen"></i>
                </div>
                <div>
                    <h3 class="text-base font-black text-slate-900">Profil &amp; Email Login</h3>
                    <p class="text-xs text-slate-400">Ubah nama tampilan atau alamat email untuk masuk</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.account.profile.update') }}" class="space-y-4" x-data="{ originalEmail: @js(mb_strtolower($user->email)), emailInput: @js(old('email', $user->email)), showPass: false }">
                @csrf
                @method('PUT')

                <div>
                    <label for="account_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input id="account_name"
                           type="text"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           class="w-full px-4 py-2.5 rounded-2xl border {{ $errors->updateProfile->has('name') ? 'border-rose-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                    @if($errors->updateProfile->has('name'))
                        <p class="text-rose-600 text-xs mt-1 font-medium">{{ $errors->updateProfile->first('name') }}</p>
                    @endif
                </div>

                <div>
                    <label for="account_email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Email Login <span class="text-rose-500">*</span>
                    </label>
                    <input id="account_email"
                           type="email"
                           name="email"
                           x-model="emailInput"
                           required
                           class="w-full px-4 py-2.5 rounded-2xl border {{ $errors->updateProfile->has('email') ? 'border-rose-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                    @if($errors->updateProfile->has('email'))
                        <p class="text-rose-600 text-xs mt-1 font-medium">{{ $errors->updateProfile->first('email') }}</p>
                    @endif
                </div>

                <div x-show="emailInput.trim().toLowerCase() !== originalEmail || {{ $errors->updateProfile->has('current_password') ? 'true' : 'false' }}"
                     x-cloak
                     class="rounded-2xl bg-amber-50/70 border border-amber-200 p-4 space-y-2">
                    <label for="profile_current_password" class="block text-xs font-bold uppercase tracking-wider text-amber-900">
                        Konfirmasi Password Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="profile_current_password"
                               :type="showPass ? 'text' : 'password'"
                               name="current_password"
                               autocomplete="current-password"
                               placeholder="Masukkan password saat ini"
                               class="w-full px-4 py-2.5 pr-11 rounded-xl border {{ $errors->updateProfile->has('current_password') ? 'border-rose-500' : 'border-amber-200' }} bg-white text-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
                        <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1" aria-label="Tampilkan atau sembunyikan password">
                            <i class="fas text-xs" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    <p class="text-[11px] text-amber-800">Wajib diisi saat mengubah alamat email login demi keamanan akun.</p>
                    @if($errors->updateProfile->has('current_password'))
                        <p class="text-rose-600 text-xs font-medium">{{ $errors->updateProfile->first('current_password') }}</p>
                    @endif
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-2xl text-xs sm:text-sm shadow-sm shadow-blue-600/20 transition">
                        <i class="fas fa-save"></i>
                        <span>Simpan Perubahan Akun</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Form 2: Ubah Password -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-7">
            <div class="flex items-center gap-3.5 mb-6 pb-4 border-b border-slate-100">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                    <i class="fas fa-key"></i>
                </div>
                <div>
                    <h3 class="text-base font-black text-slate-900">Ubah Password</h3>
                    <p class="text-xs text-slate-400">Minimal 8 karakter dengan kombinasi yang kuat</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.account.password.update') }}" class="space-y-4" x-data="{ showCur: false, showNew: false, showConf: false }">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Password Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="current_password"
                               :type="showCur ? 'text' : 'password'"
                               name="current_password"
                               required
                               autocomplete="current-password"
                               class="w-full px-4 py-2.5 pr-11 rounded-2xl border {{ $errors->updatePassword->has('current_password') ? 'border-rose-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                        <button type="button" @click="showCur = !showCur" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1" aria-label="Tampilkan atau sembunyikan password">
                            <i class="fas text-xs" :class="showCur ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @if($errors->updatePassword->has('current_password'))
                        <p class="text-rose-600 text-xs mt-1 font-medium">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="new_password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="new_password"
                               :type="showNew ? 'text' : 'password'"
                               name="password"
                               required
                               minlength="8"
                               autocomplete="new-password"
                               class="w-full px-4 py-2.5 pr-11 rounded-2xl border {{ $errors->updatePassword->has('password') ? 'border-rose-500' : 'border-slate-200' }} bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                        <button type="button" @click="showNew = !showNew" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1" aria-label="Tampilkan atau sembunyikan password">
                            <i class="fas text-xs" :class="showNew ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @if($errors->updatePassword->has('password'))
                        <p class="text-rose-600 text-xs mt-1 font-medium">{{ $errors->updatePassword->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Ulangi Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="new_password_confirmation"
                               :type="showConf ? 'text' : 'password'"
                               name="password_confirmation"
                               required
                               minlength="8"
                               autocomplete="new-password"
                               class="w-full px-4 py-2.5 pr-11 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">
                        <button type="button" @click="showConf = !showConf" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1" aria-label="Tampilkan atau sembunyikan password">
                            <i class="fas text-xs" :class="showConf ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold px-6 py-2.5 rounded-2xl text-xs sm:text-sm shadow-sm transition">
                        <i class="fas fa-lock"></i>
                        <span>Perbarui Password</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
