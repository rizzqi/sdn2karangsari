<?php

namespace Tests\Feature;

use App\Models\Curriculum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCurriculumTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_curriculums_index_page(): void
    {
        Curriculum::create([
            'name' => 'Kurikulum Merdeka',
            'slug' => 'kurikulum-merdeka',
            'description' => 'Struktur kurikulum nasional berbasis kompetensi.',
            'content' => 'Detail kurikulum merdeka...',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $response = $this->get(route('public.curriculums.index'));

        $response->assertOk();
        $response->assertSee('Kurikulum Merdeka');
        // Ensure extracurriculars are not displayed on curriculums page
        $response->assertDontSee('Kegiatan Ekstrakurikuler');
    }

    public function test_can_view_curriculum_show_page(): void
    {
        $curriculum = Curriculum::create([
            'name' => 'Kurikulum Merdeka',
            'slug' => 'kurikulum-merdeka',
            'description' => 'Struktur kurikulum nasional.',
            'content' => 'Detail kurikulum merdeka...',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $curriculum2 = Curriculum::create([
            'name' => 'Kurikulum Muatan Lokal',
            'slug' => 'kurikulum-muatan-lokal',
            'description' => 'Struktur muatan lokal.',
            'content' => 'Detail muatan lokal...',
            'is_published' => true,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('public.curriculums.show', $curriculum->slug));

        $response->assertOk();
        $response->assertSee('Kurikulum Merdeka');
        $response->assertSee('Kurikulum Lainnya');
        $response->assertSee('Kurikulum Muatan Lokal');
    }
}
