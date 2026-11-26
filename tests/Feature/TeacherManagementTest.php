<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherManagementTest extends TestCase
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

    public function test_can_create_teacher_without_bio_and_subject(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.teachers.store'), [
            'name' => 'Dewi Sartika, S.Pd.',
            'nip' => '198801012015012001',
            'position' => 'Guru Kelas 1',
            'is_active' => '1',
            'sort_order' => 1,
        ]);

        $response->assertRedirect(route('admin.teachers.index'));
        $this->assertDatabaseHas('teachers', [
            'name' => 'Dewi Sartika, S.Pd.',
            'nip' => '198801012015012001',
            'position' => 'Guru Kelas 1',
            'subject' => null,
            'bio' => null,
        ]);
    }

    public function test_can_update_teacher_position(): void
    {
        $teacher = Teacher::create([
            'name' => 'Ahmad Dahlan, S.Pd.',
            'nip' => '198502022010011002',
            'position' => 'Guru PJOK',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.teachers.update', $teacher), [
            'name' => 'Ahmad Dahlan, M.Pd.',
            'nip' => '198502022010011002',
            'position' => 'Guru Kelas 5',
            'is_active' => '1',
            'sort_order' => 2,
        ]);

        $response->assertRedirect(route('admin.teachers.index'));
        $this->assertDatabaseHas('teachers', [
            'id' => $teacher->id,
            'name' => 'Ahmad Dahlan, M.Pd.',
            'position' => 'Guru Kelas 5',
        ]);
    }

    public function test_public_teachers_page_displays_position_and_no_bio(): void
    {
        Teacher::create([
            'name' => 'Siti Nurhaliza, S.Pd.',
            'nip' => '199003032018022003',
            'position' => 'Guru PAI',
            'bio' => 'Biografi rahasia',
            'is_active' => true,
        ]);

        $response = $this->get(route('public.teachers.index'));

        $response->assertOk();
        $response->assertSee('Siti Nurhaliza, S.Pd.');
        $response->assertSee('Guru PAI');
        $response->assertDontSee('Biografi rahasia');
    }

    public function test_admin_teachers_index_page_displays_merged_column(): void
    {
        Teacher::create([
            'name' => 'Budi Santoso, S.Pd.',
            'nip' => '198704042012011004',
            'position' => 'Guru Matematika',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.teachers.index'));

        $response->assertOk();
        $response->assertSee('Jabatan / Mata Pelajaran');
        $response->assertSee('Guru Matematika');
    }
}
