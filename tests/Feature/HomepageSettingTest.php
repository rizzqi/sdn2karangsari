<?php

namespace Tests\Feature;

use App\Models\HomepageSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomepageSettingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_guest_cannot_access_homepage_settings(): void
    {
        $response = $this->get(route('admin.homepage-settings.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_view_homepage_settings(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.homepage-settings.index'));

        $response->assertOk();
        $response->assertSee('Foto Hero Beranda');
        $response->assertSee('Pengaturan Beranda');
    }

    public function test_admin_can_update_homepage_text_settings(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.homepage-settings.update'), [
            'hero_tagline' => 'Sekolah Masa Depan Cerah',
            'hero_title' => "Mendidik dengan Hati,\nMencetak Juara",
            'hero_title_highlight' => 'Generasi Emas 2045',
            'hero_description' => 'SDN 2 Karangsari mencetak insan berbudi pekerti dan berprestasi.',
            'hero_badge_text' => 'Sekolah Adiwiyata & Ramah Anak',
            'hero_cta_primary_text' => 'Pelajari Profil Kami',
            'hero_cta_secondary_text' => 'Konsultasi Sekarang',
            'hero_image_alt' => 'Siswa-siswi Berprestasi SDN 2 Karangsari',
            'hero_layout_mode' => 'photo',
        ]);

        $response->assertRedirect(route('admin.homepage-settings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('homepage_settings', [
            'hero_tagline' => 'Sekolah Masa Depan Cerah',
            'hero_title_highlight' => 'Generasi Emas 2045',
            'hero_badge_text' => 'Sekolah Adiwiyata & Ramah Anak',
            'hero_layout_mode' => 'photo',
        ]);
    }

    public function test_admin_can_upload_custom_hero_image(): void
    {
        Storage::fake('public');

        $pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
        $tempFile = tempnam(sys_get_temp_dir(), 'test_img') . '.png';
        file_put_contents($tempFile, base64_decode($pngBase64));

        $file = new UploadedFile($tempFile, 'custom_hero.png', 'image/png', null, true);

        $response = $this->actingAs($this->admin)->put(route('admin.homepage-settings.update'), [
            'hero_title' => 'Mendidik Generasi Juara',
            'hero_layout_mode' => 'photo',
            'hero_image' => $file,
        ]);

        $response->assertRedirect(route('admin.homepage-settings.index'));

        $setting = HomepageSetting::instance()->fresh();
        $this->assertNotNull($setting->hero_image);
        $this->assertTrue(str_starts_with($setting->hero_image, 'homepage/'));
        Storage::disk('public')->assertExists($setting->hero_image);
        $this->assertTrue($setting->hasCustomImage());
    }

    public function test_admin_can_delete_custom_hero_image_and_reset_to_default(): void
    {
        Storage::fake('public');

        // Create an uploaded custom image first
        $path = 'homepage/test_hero.jpg';
        Storage::disk('public')->put($path, 'dummy content');

        $setting = HomepageSetting::instance();
        $setting->update(['hero_image' => $path]);
        $this->assertTrue($setting->hasCustomImage());

        $response = $this->actingAs($this->admin)->delete(route('admin.homepage-settings.destroy-image'));

        $response->assertRedirect(route('admin.homepage-settings.index'));
        $response->assertSessionHas('success');

        Storage::disk('public')->assertMissing($path);

        $setting->refresh();
        $this->assertEquals('school/hero_students.jpg', $setting->hero_image);
        $this->assertFalse($setting->hasCustomImage());
    }

    public function test_public_homepage_renders_with_homepage_setting_content(): void
    {
        HomepageSetting::instance()->update([
            'hero_tagline' => 'SD Ramah Anak Paling Favorit',
            'hero_title' => "Gerbang Prestasi,\nSekolah Unggulan",
            'hero_title_highlight' => 'Cerdas & Berkarakter',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('SD Ramah Anak Paling Favorit');
        $response->assertSee('Gerbang Prestasi');
        $response->assertSee('Cerdas &amp; Berkarakter', false);
    }

    public function test_admin_can_upload_and_remove_hero_video_file(): void
    {
        Storage::fake('public');

        $tempVideo = tempnam(sys_get_temp_dir(), 'test_vid') . '.mp4';
        $mp4Header = "\x00\x00\x00\x18ftypisom\x00\x00\x02\x00isomiso2mp41\x00\x00\x00\x08free";
        file_put_contents($tempVideo, $mp4Header);
        $videoFile = new UploadedFile($tempVideo, 'profil_sekolah.mp4', 'video/mp4', null, true);

        $response = $this->actingAs($this->admin)->put(route('admin.homepage-settings.update'), [
            'hero_title' => 'Mendidik Generasi Juara',
            'hero_layout_mode' => 'photo',
            'hero_video_file' => $videoFile,
        ]);

        $response->assertRedirect(route('admin.homepage-settings.index'));

        $setting = HomepageSetting::instance()->fresh();
        $this->assertNotNull($setting->hero_video_file);
        $this->assertTrue(str_starts_with($setting->hero_video_file, 'homepage/videos/'));
        Storage::disk('public')->assertExists($setting->hero_video_file);
        $this->assertTrue($setting->hasUploadedHeroVideo());
        $this->assertTrue($setting->hasHeroVideo());

        $uploadedPath = $setting->hero_video_file;

        $removeResponse = $this->actingAs($this->admin)->put(route('admin.homepage-settings.update'), [
            'hero_title' => 'Mendidik Generasi Juara',
            'hero_layout_mode' => 'photo',
            'remove_hero_video_file' => '1',
        ]);

        $removeResponse->assertRedirect(route('admin.homepage-settings.index'));
        Storage::disk('public')->assertMissing($uploadedPath);

        $setting->refresh();
        $this->assertNull($setting->hero_video_file);
        $this->assertFalse($setting->hasUploadedHeroVideo());
    }

    public function test_public_homepage_and_profile_render_direct_video_player_for_uploaded_video(): void
    {
        Storage::fake('public');

        $videoPath = 'homepage/videos/sample-profile.mp4';
        Storage::disk('public')->put($videoPath, 'dummy mp4 content');

        HomepageSetting::instance()->update([
            'hero_video_file' => $videoPath,
            'hero_video_url' => null,
        ]);

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee('Putar Video Profil Sekolah');
        $homeResponse->assertSee('home-video-modal-title');
        $homeResponse->assertSee($videoPath);

        $profileResponse = $this->get(route('public.profile'));
        $profileResponse->assertOk();
        $profileResponse->assertSee('Putar Langsung di Website');
        $profileResponse->assertSee($videoPath);
        $profileResponse->assertDontSee('Buka di YouTube');
    }
}
