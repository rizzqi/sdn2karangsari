<?php

namespace Tests\Feature;

use App\Models\PpdbRegistration;
use App\Models\PpdbWave;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PpdbRegistrationAntiSpamTest extends TestCase
{
    use RefreshDatabase;

    protected PpdbWave $wave;

    protected function setUp(): void
    {
        parent::setUp();

        $this->wave = PpdbWave::create([
            'name' => 'Gelombang 1 Reguler',
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(30),
            'quota_total' => 60,
            'is_active' => true,
        ]);
    }

    public function test_can_access_register_page_directly(): void
    {
        $response = $this->get(route('public.ppdb.register.show'));

        $response->assertOk();
        $response->assertSee('Pendaftaran PPDB');
        $response->assertSee('Data Siswa');
    }

    public function test_honeypot_blocks_bot_submissions(): void
    {
        $response = $this->post(route('public.ppdb.register.process'), [
            'step' => 1,
            'system_security_check' => 'I am a spam bot',
            'full_name' => 'Spam Bot',
            'nik' => '3201012345670001',
            'birth_place' => 'Bandung',
            'birth_date' => '2018-05-10',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'address' => 'Jl. Merdeka No. 123',
            'phone' => '081234567890',
            'child_order' => 1,
        ]);

        $response->assertSessionHas('error', 'Permintaan Anda terdeteksi tidak valid.');
    }

    public function test_rejects_dummy_or_fake_nik(): void
    {
        $response = $this->post(route('public.ppdb.register.process'), [
            'step' => 1,
            'full_name' => 'Budi Santoso',
            'nik' => '0000000000000000',
            'birth_place' => 'Bandung',
            'birth_date' => '2018-05-10',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'address' => 'Jl. Merdeka No. 123',
            'phone' => '081234567890',
            'child_order' => 1,
        ]);

        $response->assertSessionHasErrors(['nik']);
    }

    public function test_rejects_duplicate_nik_already_registered(): void
    {
        // Existing registration
        PpdbRegistration::create([
            'ppdb_wave_id' => $this->wave->id,
            'full_name' => 'Siswa Pertama',
            'nik' => '3201015505180001',
            'birth_place' => 'Bandung',
            'birth_date' => '2018-05-15',
            'gender' => 'Laki-laki',
            'address' => 'Jl. Sukajadi No. 10',
            'phone' => '081234567890',
            'status' => 'submitted',
        ]);

        // Try to register with same NIK
        $response = $this->post(route('public.ppdb.register.process'), [
            'step' => 1,
            'full_name' => 'Orang Usil',
            'nik' => '3201015505180001',
            'birth_place' => 'Bandung',
            'birth_date' => '2018-05-15',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'address' => 'Jl. Sukajadi No. 10',
            'phone' => '081234567890',
            'child_order' => 1,
        ]);

        $response->assertSessionHasErrors(['nik']);
    }

    public function test_rejects_invalid_indonesian_phone_number(): void
    {
        $response = $this->post(route('public.ppdb.register.process'), [
            'step' => 1,
            'full_name' => 'Budi Santoso',
            'nik' => '3201015505180002',
            'birth_place' => 'Bandung',
            'birth_date' => '2018-05-10',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'address' => 'Jl. Merdeka No. 123',
            'phone' => '12345',
            'child_order' => 1,
        ]);

        $response->assertSessionHasErrors(['phone']);
    }

    public function test_step5_requires_correct_math_captcha(): void
    {
        $sessionData = [
            'full_name' => 'Ananda Rizqi',
            'nik' => '3201015505180003',
            'birth_place' => 'Bandung',
            'birth_date' => '2018-05-10',
            'gender' => 'Laki-laki',
            'religion' => 'Islam',
            'address' => 'Jl. Karangsari Indah',
            'phone' => '081234567890',
            'child_order' => 1,
            'father_name' => 'Ayah Budi',
            'father_job' => 'Wiraswasta',
            'father_education' => 'S1',
            'mother_name' => 'Ibu Siti',
            'mother_job' => 'Guru',
            'mother_education' => 'S1',
            'parent_income' => '3-5 Juta',
        ];

        // Submit with incorrect captcha
        $response = $this->withSession([
            'ppdb_step' => 5,
            'ppdb_data' => $sessionData,
            'ppdb_captcha_ans' => 12,
        ])->post(route('public.ppdb.register.process'), [
            'step' => 5,
            'action' => 'submit',
            'security_captcha' => 99,
            'confirm_truth' => '1',
        ]);

        $response->assertSessionHas('error', 'Jawaban pertanyaan keamanan salah. Silakan jawab kembali.');
        $this->assertDatabaseMissing('ppdb_registrations', [
            'nik' => '3201015505180003',
        ]);

        // Submit with correct captcha
        $responseSuccess = $this->withSession([
            'ppdb_step' => 5,
            'ppdb_data' => $sessionData,
            'ppdb_captcha_ans' => 12,
        ])->post(route('public.ppdb.register.process'), [
            'step' => 5,
            'action' => 'submit',
            'security_captcha' => 12,
            'confirm_truth' => '1',
        ]);

        $responseSuccess->assertRedirect();
        $this->assertDatabaseHas('ppdb_registrations', [
            'nik' => '3201015505180003',
            'full_name' => 'Ananda Rizqi',
        ]);
    }
}
