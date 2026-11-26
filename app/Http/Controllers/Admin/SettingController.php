<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use App\Models\SchoolFinance;
use App\Models\SchoolProgram;
use App\Models\HomepageSetting;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::instance();
        $homepageSetting = HomepageSetting::instance();
        $settings = Setting::getMany([
            'social_facebook', 'social_instagram', 'social_youtube',
            'seo_title', 'seo_description', 'seo_keywords',
            'whatsapp_token',
        ]);

        $programCount = SchoolProgram::count();
        $financeCount = SchoolFinance::count();

        return view('admin.settings.index', compact('profile', 'settings', 'programCount', 'financeCount', 'homepageSetting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'npsn' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'hero_badge_text' => 'nullable|string|max:100',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'principal_welcome' => 'nullable|string',
            'principal_name' => 'nullable|string|max:255',
            'principal_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'accreditation' => 'nullable|string|max:255',
            'social_facebook' => 'nullable|string|max:255',
            'social_instagram' => 'nullable|string|max:255',
            'social_youtube' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:255',
            'seo_keywords' => 'nullable|string|max:255',
            'whatsapp_token' => 'nullable|string|max:500',
        ]);

        $profile = SchoolProfile::instance();

        $profileData = [
            'name' => $validated['school_name'],
            'npsn' => $validated['npsn'] ?? null,
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'vision' => $validated['vision'] ?? null,
            'mission' => $validated['mission'] ?? null,
            'principal_welcome' => $validated['principal_welcome'] ?? null,
            'principal_name' => $validated['principal_name'] ?? null,
            'accreditation' => $validated['accreditation'] ?? null,
        ];

        if ($request->hasFile('logo')) {
            $oldLogo = $profile->logo;
            $profileData['logo'] = $request->file('logo')->store('school', 'public');
            if ($oldLogo && \Storage::disk('public')->exists($oldLogo)) {
                \Storage::disk('public')->delete($oldLogo);
            }
        }

        if ($request->hasFile('principal_photo')) {
            $oldPhoto = $profile->principal_photo;
            $profileData['principal_photo'] = $request->file('principal_photo')->store('school', 'public');
            if ($oldPhoto && \Storage::disk('public')->exists($oldPhoto)) {
                \Storage::disk('public')->delete($oldPhoto);
            }
        }

        $profile->update($profileData);

        $socialSettings = [
            'social_facebook' => $request->input('social_facebook'),
            'social_instagram' => $request->input('social_instagram'),
            'social_youtube' => $request->input('social_youtube'),
            'seo_title' => $request->input('seo_title'),
            'seo_description' => $request->input('seo_description'),
            'seo_keywords' => $request->input('seo_keywords'),
        ];

        if ($request->has('whatsapp_token')) {
            $socialSettings['whatsapp_token'] = $request->input('whatsapp_token');
        }

        foreach ($socialSettings as $settingKey => $value) {
            Setting::setValue($settingKey, $value ?? '');
        }

        // Handle Update Foto Hero Beranda (Sekolah Ramah Anak) jika diunggah dari halaman ini
        $homepageSetting = HomepageSetting::instance();
        if ($request->hasFile('hero_image')) {
            $oldHeroImage = $homepageSetting->hero_image;
            $heroPath = $request->file('hero_image')->store('homepage', 'public');
            $homepageSetting->update(['hero_image' => $heroPath]);

            if ($oldHeroImage && str_starts_with($oldHeroImage, 'homepage/') && Storage::disk('public')->exists($oldHeroImage)) {
                Storage::disk('public')->delete($oldHeroImage);
            }
        }

        if ($request->filled('hero_badge_text')) {
            $homepageSetting->update(['hero_badge_text' => $request->input('hero_badge_text')]);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan, profil sekolah, dan foto beranda berhasil disimpan.');
    }

    public function testWhatsApp(Request $request)
    {
        $request->validate([
            'test_phone' => 'required|string|min:9|max:20',
        ], [
            'test_phone.required' => 'Nomor WhatsApp tujuan uji coba wajib diisi.',
        ]);

        $token = $request->input('whatsapp_token') ?: Setting::getValue('whatsapp_token');
        $result = \App\Services\WhatsAppService::testMessage($request->test_phone, $token);

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }
}

