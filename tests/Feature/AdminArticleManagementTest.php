<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminArticleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $categoryKegiatan;
    protected Category $categoryPrestasi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->categoryKegiatan = Category::create([
            'name' => 'Kegiatan',
            'slug' => 'kegiatan',
            'type' => 'berita',
        ]);

        $this->categoryPrestasi = Category::create([
            'name' => 'Prestasi',
            'slug' => 'prestasi',
            'type' => 'berita',
        ]);
    }

    public function test_content_hub_pages_display_shared_navigation_tabs(): void
    {
        $routes = [
            'admin.articles.index',
            'admin.announcements.index',
            'admin.galleries.index',
            'admin.facilities.index',
        ];

        foreach ($routes as $routeName) {
            $response = $this->actingAs($this->admin)->get(route($routeName));

            $response->assertOk();
            $response->assertSee('Berita Sekolah');
            $response->assertSee('Pengumuman');
            $response->assertSee('Galeri Foto &amp; Video', false);
            $response->assertSee('Sarana &amp; Fasilitas', false);
        }
    }

    public function test_admin_can_filter_articles_by_search_category_and_status(): void
    {
        $published = Article::create([
            'user_id' => $this->admin->id,
            'category_id' => $this->categoryKegiatan->id,
            'title' => 'Upacara Hari Kemerdekaan',
            'slug' => 'upacara-hari-kemerdekaan',
            'content' => 'Pelaksanaan upacara bendera berjalan khidmat.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $scheduled = Article::create([
            'user_id' => $this->admin->id,
            'category_id' => $this->categoryPrestasi->id,
            'title' => 'Jadwal Lomba Sains Mendatang',
            'slug' => 'jadwal-lomba-sains-mendatang',
            'content' => 'Persiapan siswa menuju lomba tingkat kabupaten.',
            'is_published' => true,
            'published_at' => now()->addDays(3),
        ]);

        $draft = Article::create([
            'user_id' => $this->admin->id,
            'category_id' => $this->categoryPrestasi->id,
            'title' => 'Draft Catatan Rapat Guru',
            'slug' => 'draft-catatan-rapat-guru',
            'content' => 'Belum siap diterbitkan.',
            'is_published' => false,
            'published_at' => null,
        ]);

        // Filter by category
        $this->actingAs($this->admin)
            ->get(route('admin.articles.index', ['category_id' => $this->categoryKegiatan->id]))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($scheduled->title)
            ->assertDontSee($draft->title);

        // Filter by status: scheduled
        $this->actingAs($this->admin)
            ->get(route('admin.articles.index', ['status' => 'scheduled']))
            ->assertOk()
            ->assertSee($scheduled->title)
            ->assertDontSee($published->title)
            ->assertDontSee($draft->title);

        // Filter by status: draft
        $this->actingAs($this->admin)
            ->get(route('admin.articles.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee($draft->title)
            ->assertDontSee($published->title)
            ->assertDontSee($scheduled->title);

        // Filter by search on content
        $this->actingAs($this->admin)
            ->get(route('admin.articles.index', ['search' => 'tingkat kabupaten']))
            ->assertOk()
            ->assertSee($scheduled->title)
            ->assertDontSee($published->title);
    }

    public function test_creating_published_article_without_published_at_autofills_timestamp_and_shows_publicly(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.articles.store'), [
            'title' => 'Peringatan Hari Pendidikan Nasional',
            'category_id' => $this->categoryKegiatan->id,
            'content' => 'Seluruh warga sekolah mengikuti kegiatan literasi bersama.',
            'is_published' => '1',
            'published_at' => '',
        ]);

        $response->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Peringatan Hari Pendidikan Nasional')->firstOrFail();
        $this->assertTrue($article->is_published);
        $this->assertNotNull($article->published_at);

        $this->get(route('public.articles.index'))
            ->assertOk()
            ->assertSee('Peringatan Hari Pendidikan Nasional')
            ->assertDontSee('&amp;amp;', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Peringatan Hari Pendidikan Nasional');
    }

    public function test_creating_articles_with_duplicate_titles_generates_unique_slugs(): void
    {
        $payload = [
            'title' => 'Juara Lomba Pramuka',
            'category_id' => $this->categoryPrestasi->id,
            'content' => 'Tim pramuka meraih juara umum tingkat kecamatan.',
            'is_published' => '1',
        ];

        $this->actingAs($this->admin)->post(route('admin.articles.store'), $payload)
            ->assertRedirect(route('admin.articles.index'));

        $this->actingAs($this->admin)->post(route('admin.articles.store'), $payload)
            ->assertRedirect(route('admin.articles.index'));

        $slugs = Article::orderBy('id')->pluck('slug')->all();

        $this->assertSame(['juara-lomba-pramuka', 'juara-lomba-pramuka-2'], $slugs);
    }

    public function test_updating_article_can_replace_and_remove_thumbnail_in_storage(): void
    {
        Storage::fake('public');

        $initialThumb = UploadedFile::fake()->image('initial.jpg', 800, 450);

        $this->actingAs($this->admin)->post(route('admin.articles.store'), [
            'title' => 'Berita Awal',
            'category_id' => $this->categoryKegiatan->id,
            'content' => 'Konten awal berita sekolah.',
            'thumbnail' => $initialThumb,
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::firstOrFail();
        $firstPath = $article->thumbnail;
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        // Replace thumbnail
        $replacementThumb = UploadedFile::fake()->image('replacement.jpg', 800, 450);

        $this->actingAs($this->admin)->put(route('admin.articles.update', $article), [
            'title' => 'Berita Diperbarui',
            'category_id' => $this->categoryPrestasi->id,
            'content' => 'Konten berita setelah diedit.',
            'thumbnail' => $replacementThumb,
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $secondPath = $article->thumbnail;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Remove thumbnail explicitly
        $this->actingAs($this->admin)->put(route('admin.articles.update', $article), [
            'title' => 'Berita Tanpa Thumbnail',
            'category_id' => $this->categoryPrestasi->id,
            'content' => 'Konten berita tanpa gambar.',
            'remove_thumbnail' => '1',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $this->assertNull($article->thumbnail);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_deleting_article_removes_stored_thumbnail(): void
    {
        Storage::fake('public');

        $thumb = UploadedFile::fake()->image('delete-me.jpg', 800, 450);

        $this->actingAs($this->admin)->post(route('admin.articles.store'), [
            'title' => 'Berita Untuk Dihapus',
            'category_id' => $this->categoryKegiatan->id,
            'content' => 'Konten sementara.',
            'thumbnail' => $thumb,
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::firstOrFail();
        $path = $article->thumbnail;
        Storage::disk('public')->assertExists($path);

        $this->actingAs($this->admin)
            ->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
