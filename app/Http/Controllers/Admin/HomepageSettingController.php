<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageSettingController extends Controller
{
    /**
     * Display the homepage settings form.
     */
    public function index()
    {
        $setting = HomepageSetting::instance();

        return view('admin.homepage-settings.index', compact('setting'));
    }

    /**
     * Update homepage text settings and hero photo.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero_tagline' => 'nullable|string|max:255',
            'hero_title' => 'required|string|max:500',
            'hero_title_highlight' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string|max:1000',
            'hero_badge_text' => 'nullable|string|max:100',
            'hero_cta_primary_text' => 'nullable|string|max:100',
            'hero_cta_secondary_text' => 'nullable|string|max:100',
            'hero_video_url' => 'nullable|string|max:500',
            'hero_video_file' => 'nullable|file|mimes:mp4,webm,ogg|max:51200',
            'remove_hero_video_file' => 'nullable|boolean',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'hero_image_alt' => 'nullable|string|max:255',
            'hero_layout_mode' => 'required|in:photo,cards_only',
        ], [
            'hero_title.required' => 'Judul utama Hero wajib diisi.',
            'hero_video_file.file' => 'File video profil tidak valid.',
            'hero_video_file.mimes' => 'Format video harus mp4, webm, atau ogg.',
            'hero_video_file.max' => 'Ukuran file video maksimal adalah 50 MB.',
            'hero_image.image' => 'File yang diunggah harus berupa gambar.',
            'hero_image.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'hero_image.max' => 'Ukuran gambar maksimal adalah 5 MB.',
        ]);

        $setting = HomepageSetting::instance();

        $data = [
            'hero_tagline' => $validated['hero_tagline'] ?? null,
            'hero_title' => $validated['hero_title'],
            'hero_title_highlight' => $validated['hero_title_highlight'] ?? null,
            'hero_description' => $validated['hero_description'] ?? null,
            'hero_badge_text' => $validated['hero_badge_text'] ?? null,
            'hero_cta_primary_text' => $validated['hero_cta_primary_text'] ?? null,
            'hero_cta_secondary_text' => $validated['hero_cta_secondary_text'] ?? null,
            'hero_video_url' => !empty($validated['hero_video_url']) ? trim($validated['hero_video_url']) : null,
            'hero_image_alt' => $validated['hero_image_alt'] ?? 'Siswa-Siswi SDN 2 Karangsari',
            'hero_layout_mode' => $validated['hero_layout_mode'],
        ];

        // Handle Image Upload & Replacement
        if ($request->hasFile('hero_image')) {
            $oldImage = $setting->hero_image;

            // Store in storage/app/public/homepage
            $path = $request->file('hero_image')->store('homepage', 'public');
            $data['hero_image'] = $path;

            // Delete old custom image if it was in homepage directory
            if ($oldImage && str_starts_with($oldImage, 'homepage/') && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        // Handle Profile Video File Upload / Removal
        if ($request->hasFile('hero_video_file')) {
            $oldVideo = $setting->hero_video_file;
            $videoPath = $request->file('hero_video_file')->store('homepage/videos', 'public');
            $data['hero_video_file'] = $videoPath;

            if ($oldVideo && Storage::disk('public')->exists($oldVideo)) {
                Storage::disk('public')->delete($oldVideo);
            }
        } elseif ($request->boolean('remove_hero_video_file')) {
            if ($setting->hero_video_file && Storage::disk('public')->exists($setting->hero_video_file)) {
                Storage::disk('public')->delete($setting->hero_video_file);
            }
            $data['hero_video_file'] = null;
        }

        $setting->update($data);

        return redirect()->route('admin.homepage-settings.index')
            ->with('success', 'Pengaturan beranda, foto hero, dan video profil berhasil disimpan.');
    }

    /**
     * Update hero image only (from quick modal or standalone form).
     */
    public function updateHeroImage(Request $request)
    {
        $request->validate([
            'hero_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'hero_badge_text' => 'nullable|string|max:100',
        ], [
            'hero_image.required' => 'Silakan pilih file foto terlebih dahulu.',
            'hero_image.image' => 'File yang diunggah harus berupa gambar.',
            'hero_image.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'hero_image.max' => 'Ukuran gambar maksimal adalah 5 MB.',
        ]);

        $setting = HomepageSetting::instance();
        $oldImage = $setting->hero_image;

        $path = $request->file('hero_image')->store('homepage', 'public');
        $data = ['hero_image' => $path];

        if ($request->filled('hero_badge_text')) {
            $data['hero_badge_text'] = $request->input('hero_badge_text');
        }

        if ($oldImage && str_starts_with($oldImage, 'homepage/') && Storage::disk('public')->exists($oldImage)) {
            Storage::disk('public')->delete($oldImage);
        }

        $setting->update($data);

        return back()->with('success', 'Foto hero beranda berhasil diperbarui.');
    }

    /**
     * Delete custom hero photo and reset to default.
     */
    public function destroyImage()
    {
        $setting = HomepageSetting::instance();

        if ($setting->hero_image) {
            $oldImage = $setting->hero_image;
            if (str_starts_with($oldImage, 'homepage/') && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            $setting->update([
                'hero_image' => 'school/hero_guru_dan_murid.jpg',
                'hero_image_alt' => 'Kebersamaan Guru dan Murid SDN 2 Karangsari',
            ]);
        }

        return redirect()->route('admin.homepage-settings.index')
            ->with('success', 'Foto hero kustom berhasil dihapus dan dikembalikan ke foto bawaan.');
    }
}
