<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HomepageSetting extends Model
{
    protected $table = 'homepage_settings';

    protected $fillable = [
        'hero_tagline',
        'hero_title',
        'hero_title_highlight',
        'hero_description',
        'hero_image',
        'hero_image_alt',
        'hero_video_url',
        'hero_video_file',
        'hero_badge_text',
        'hero_cta_primary_text',
        'hero_cta_primary_url',
        'hero_cta_secondary_text',
        'hero_layout_mode',
    ];

    /**
     * Singleton instance loader with default school configuration.
     */
    public static function instance(): self
    {
        return static::firstOrCreate([], [
            'hero_tagline' => 'Sekolah Ramah Anak • Ceria, Berkarakter & Berprestasi',
            'hero_title' => "Mendidik dengan Hati,\nMencetak Generasi",
            'hero_title_highlight' => 'Berkarakter & Unggul',
            'hero_description' => 'Mewujudkan ekosistem sekolah ramah anak yang berkarakter, berakhlak mulia, berwawasan lingkungan, serta berdaya saing tinggi berdasarkan iman dan taqwa.',
            'hero_image' => 'school/hero_guru_dan_murid.jpg', // Foto autentik guru dan murid SDN 2 Karangsari
            'hero_image_alt' => 'Kebersamaan Guru dan Murid SDN 2 Karangsari',
            'hero_video_url' => 'https://youtu.be/Nfi8qetqb_A?si=5aVW1q45k-FI4fw5',
            'hero_badge_text' => 'Sekolah Ramah Anak',
            'hero_cta_primary_text' => 'Profil Lengkap Sekolah',
            'hero_cta_primary_url' => '/profil',
            'hero_cta_secondary_text' => null,
            'hero_layout_mode' => 'photo',
        ]);
    }

    /**
     * Get the accessible URL of the hero image, falling back to authentic school photo or dummy if none found.
     */
    public function getHeroImageUrlAttribute(): string
    {
        if ($this->hero_image && Storage::disk('public')->exists($this->hero_image)) {
            return asset('storage/' . $this->hero_image);
        }

        if (Storage::disk('public')->exists('school/hero_guru_dan_murid.jpg')) {
            return asset('storage/school/hero_guru_dan_murid.jpg');
        }

        if (Storage::disk('public')->exists('school/hero_students_8.jpg')) {
            return asset('storage/school/hero_students_8.jpg');
        }

        if (Storage::disk('public')->exists('school/hero_students.jpg')) {
            return asset('storage/school/hero_students.jpg');
        }

        if (file_exists(public_path('image/hero-dummy-students.jpg'))) {
            return asset('image/hero-dummy-students.jpg');
        }

        return asset('image/default-hero.jpg');
    }

    /**
     * Check if a custom uploaded image exists (uploaded via admin, not the default preset).
     */
    public function hasCustomImage(): bool
    {
        return !empty($this->hero_image) && Storage::disk('public')->exists($this->hero_image) && !str_starts_with($this->hero_image, 'school/');
    }

    /**
     * Extract clean 11-character YouTube video ID from various URL formats.
     */
    public function getHeroVideoYoutubeIdAttribute(): ?string
    {
        if (empty($this->hero_video_url)) {
            return null;
        }

        $url = trim($this->hero_video_url);

        // Standard YouTube URL regex patterns (handles watch?v=, youtu.be/, embed/, shorts/, etc.)
        $pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|shorts)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i';
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }

        // Direct 11-character video ID (alphanumeric with hyphen/underscore, no slashes or dots)
        if (!str_contains($url, '/') && !str_contains($url, '.') && preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }

        return null;
    }

    /**
     * Check if a direct video file (MP4/WebM/OGG) is uploaded and exists on disk.
     */
    public function hasUploadedHeroVideo(): bool
    {
        return !empty($this->hero_video_file) && Storage::disk('public')->exists($this->hero_video_file);
    }

    /**
     * Get the public URL of the uploaded profile video file.
     */
    public function getHeroVideoFileUrlAttribute(): ?string
    {
        return $this->hasUploadedHeroVideo() ? asset('storage/' . $this->hero_video_file) : null;
    }

    /**
     * Get privacy-enhanced YouTube embed URL ready for inline autoplay.
     */
    public function getHeroVideoEmbedUrlAttribute(): ?string
    {
        $id = $this->hero_video_youtube_id;
        if (!$id) {
            return null;
        }

        $origin = '';
        if (function_exists('request') && request()) {
            $origin = '&origin=' . urlencode(request()->getSchemeAndHttpHost());
        }

        return "https://www.youtube.com/embed/{$id}?autoplay=1&rel=0&modestbranding=1&playsinline=1{$origin}";
    }

    /**
     * Determine if a valid profile video (uploaded file or YouTube) is configured.
     */
    public function hasHeroVideo(): bool
    {
        return $this->hasUploadedHeroVideo() || !empty($this->hero_video_youtube_id);
    }
}
