<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Tampilkan halaman pengaturan akun dan password admin.
     */
    public function edit(Request $request): View
    {
        return view('admin.account.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Perbarui nama dan email login admin.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $incomingEmail = mb_strtolower(trim((string) $request->input('email')));
        $emailChanged = $incomingEmail !== mb_strtolower((string) $user->email);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
        ];

        if ($emailChanged) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $request->validateWithBag('updateProfile', $rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email login wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
            'current_password.required' => 'Masukkan password saat ini untuk mengonfirmasi perubahan email.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('admin.account.edit')
            ->with('success', 'Profil dan email akun berhasil diperbarui.');
    }

    /**
     * Perbarui password login admin.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::min(8), 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.account.edit')
            ->with('success', 'Password berhasil diperbarui. Gunakan password baru saat login berikutnya.');
    }
}
