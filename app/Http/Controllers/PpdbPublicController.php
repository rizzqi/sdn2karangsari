<?php

namespace App\Http\Controllers;

use App\Models\PpdbWave;
use App\Models\PpdbRegistration;
use App\Models\PpdbDocumentType;
use App\Models\PpdbDocument;
use App\Models\Setting;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PpdbPublicController extends Controller
{
    public function landing()
    {
        $isPpdbEnabled = Setting::getValue('ppdb_is_active', '1') !== '0';

        $waves = $isPpdbEnabled
            ? PpdbWave::active()
                ->where('end_date', '>=', now())
                ->orderBy('start_date')
                ->get()
            : collect();

        $currentWave = $isPpdbEnabled ? PpdbWave::current()->first() : null;

        return view('ppdb.landing', compact('waves', 'currentWave', 'isPpdbEnabled'));
    }

    /**
     * Show the multi-step registration form.
     */
    public function registerShow()
    {
        $isPpdbEnabled = Setting::getValue('ppdb_is_active', '1') !== '0';
        $wave = $isPpdbEnabled ? PpdbWave::current()->first() : null;

        if (!$wave) {
            return redirect()->route('public.ppdb.landing')
                ->with('error', 'Pendaftaran PPDB saat ini belum dibuka atau masih dalam tahap persiapan.');
        }

        $documentTypes = PpdbDocumentType::orderBy('sort_order')->get();
        $step = session('ppdb_step', 1);
        $data = (array) session('ppdb_data', []);

        // If trying to jump steps without prior data
        if ($step > 1 && empty($data)) {
            session(['ppdb_step' => 1]);
            return redirect()->route('public.ppdb.register.show');
        }

        // Generate Math Captcha for Step 5 Anti-Spam protection
        if (!session('ppdb_captcha_ans') || $step === 5) {
            $num1 = random_int(2, 9);
            $num2 = random_int(2, 9);
            session([
                'ppdb_captcha_q' => "{$num1} + {$num2}",
                'ppdb_captcha_ans' => $num1 + $num2,
            ]);
        }

        return view('ppdb.register', compact('wave', 'documentTypes', 'step', 'data'));
    }

    /**
     * Process each step with anti-spam / anti-bot safeguards.
     */
    public function registerProcess(Request $request)
    {
        $isPpdbEnabled = Setting::getValue('ppdb_is_active', '1') !== '0';
        $wave = $isPpdbEnabled ? PpdbWave::current()->first() : null;

        if (!$wave) {
            return redirect()->route('public.ppdb.landing')
                ->with('error', 'Pendaftaran PPDB saat ini belum dibuka atau masih dalam tahap persiapan.');
        }

        // 1. HONEYPOT CHECK (Invisible field filled only by bots)
        if (!empty($request->input('system_security_check'))) {
            Log::warning('[PPDB BOT ATTEMPT BLOCKED] Honeypot triggered by IP: ' . $request->ip());
            return back()->with('error', 'Permintaan Anda terdeteksi tidak valid.');
        }

        $step = (int) $request->input('step', session('ppdb_step', 1));
        $data = (array) session('ppdb_data', []);

        // Validate current step
        match ($step) {
            1 => $this->validateStep1($request, $wave),
            2 => $this->validateStep2($request),
            3 => $this->validateStep3($request),
            4 => $this->handleStep4($request),
            default => null,
        };

        // Merge form fields into session data
        foreach ($request->except(['step', '_token', 'documents', 'system_security_check', 'security_captcha', 'confirm_truth']) as $key => $value) {
            $data[$key] = is_string($value) ? trim($value) : $value;
        }

        // Step 4 finishes documents upload -> proceed to Step 5 (Preview)
        if ($step === 4) {
            $documentTypes = PpdbDocumentType::orderBy('sort_order')->get();
            $step = 5;
            session(['ppdb_step' => $step, 'ppdb_data' => $data]);
            return view('ppdb.register', compact('wave', 'documentTypes', 'step', 'data'));
        }

        // Step 5 Submit
        if ($step === 5 && $request->input('action') === 'submit') {
            return $this->submitRegistration($wave, $data, $request);
        }

        $nextStep = $step + 1;
        session(['ppdb_step' => $nextStep, 'ppdb_data' => $data]);

        return redirect()->route('public.ppdb.register.show')
            ->withInput(['step' => $nextStep]);
    }

    /**
     * Step 1: Data Calon Siswa (Validasi ketat terhadap data iseng/usil).
     */
    protected function validateStep1(Request $request, PpdbWave $wave): void
    {
        $request->validate([
            'full_name'   => ['required', 'string', 'min:3', 'max:150', 'regex:/^[a-zA-Z\s\.\'\,\-]+$/'],
            'nik'         => ['required', 'string', 'digits:16'],
            'nisn'        => ['nullable', 'string', 'digits_between:8,12'],
            'birth_place' => ['required', 'string', 'min:3', 'max:100'],
            'birth_date'  => ['required', 'date', 'before:today', 'after:2010-01-01'],
            'gender'      => ['required', 'in:Laki-laki,Perempuan'],
            'religion'    => ['required', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu'],
            'address'     => ['required', 'string', 'min:8', 'max:1000'],
            'phone'       => ['required', 'string', 'min:10', 'max:16'],
            'child_order' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'full_name.required' => 'Nama lengkap calon siswa wajib diisi.',
            'full_name.min'      => 'Nama lengkap minimal 3 karakter.',
            'full_name.regex'    => 'Nama hanya boleh berupa huruf dan tanda baca nama wajar.',
            'nik.required'       => 'Nomor Induk Kependudukan (NIK) 16 digit wajib diisi.',
            'nik.digits'         => 'NIK harus tepat 16 digit angka sesuai Kartu Keluarga.',
            'birth_date.before'  => 'Tanggal lahir harus sebelum hari ini.',
            'birth_date.after'   => 'Tanggal lahir calon siswa tidak valid untuk usia pendaftaran SD.',
            'address.min'        => 'Alamat lengkap domisili minimal 8 karakter.',
            'phone.required'     => 'Nomor WhatsApp / HP aktif wajib diisi.',
            'phone.min'          => 'Nomor WhatsApp / HP minimal 10 digit.',
        ]);

        $nik = $request->nik;

        // Anti-Usil 1: Cegah NIK palsu berulang seperti 0000000000000000, 1234567890123456, 1111111111111111
        $dummyPatterns = [
            '0000000000000000', '1111111111111111', '2222222222222222', '3333333333333333',
            '4444444444444444', '5555555555555555', '6666666666666666', '7777777777777777',
            '8888888888888888', '9999999999999999', '1234567890123456', '1234567891234567',
        ];
        if (in_array($nik, $dummyPatterns) || preg_match('/^(.)\1{15}$/', $nik)) {
            throw ValidationException::withMessages([
                'nik' => 'NIK yang Anda masukkan terdeteksi bukan NIK valid. Harap masukkan NIK resmi sesuai KK/Akta.',
            ]);
        }

        // Anti-Usil 2: Cegah NIK ganda (NIK sudah terdaftar sebelumnya di PPDB)
        $existingRegistration = PpdbRegistration::where('nik', $nik)->first();
        if ($existingRegistration) {
            throw ValidationException::withMessages([
                'nik' => "NIK {$nik} sudah terdaftar pada sistem PPDB (No. Registrasi: {$existingRegistration->registration_number}). Setiap calon siswa hanya dapat mendaftar 1 kali. Silakan pantau pendaftaran di menu Cek Status.",
            ]);
        }

        // Anti-Usil 3: Validasi format nomor seluler Indonesia (08... atau 628...)
        $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone);
        if (!preg_match('/^(08|628)[0-9]{8,12}$/', $cleanPhone)) {
            throw ValidationException::withMessages([
                'phone' => 'Nomor WhatsApp / HP tidak valid. Masukkan nomor seluler Indonesia yang aktif (contoh: 081234567890).',
            ]);
        }

        // Cegah nomor HP dummy seperti 08000000000 atau 081111111111
        if (preg_match('/^(08|628)(.)\2{6,}$/', $cleanPhone)) {
            throw ValidationException::withMessages([
                'phone' => 'Nomor WhatsApp / HP terdeteksi tidak valid. Harap gunakan nomor asli yang dapat dihubungi.',
            ]);
        }
    }

    /**
     * Step 2: Data Orang Tua / Wali.
     */
    protected function validateStep2(Request $request): void
    {
        $request->validate([
            'father_name'       => ['required', 'string', 'min:3', 'max:150', 'regex:/^[a-zA-Z\s\.\'\,\-]+$/'],
            'father_job'        => ['required', 'string', 'min:2', 'max:100'],
            'father_education'  => ['required', 'string', 'max:50'],
            'mother_name'       => ['required', 'string', 'min:3', 'max:150', 'regex:/^[a-zA-Z\s\.\'\,\-]+$/'],
            'mother_job'        => ['required', 'string', 'min:2', 'max:100'],
            'mother_education'  => ['required', 'string', 'max:50'],
            'parent_income'     => ['required', 'string', 'max:100'],
        ], [
            'father_name.required' => 'Nama ayah wajib diisi.',
            'father_name.min'      => 'Nama ayah minimal 3 karakter.',
            'father_name.regex'    => 'Nama ayah hanya boleh berisi huruf dan tanda baca nama.',
            'mother_name.required' => 'Nama ibu wajib diisi.',
            'mother_name.min'      => 'Nama ibu minimal 3 karakter.',
            'mother_name.regex'    => 'Nama ibu hanya boleh berisi huruf dan tanda baca nama.',
            'parent_income.required' => 'Kisaran penghasilan orang tua wajib dipilih.',
        ]);
    }

    /**
     * Step 3: Riwayat Sekolah Asal (Opsional).
     */
    protected function validateStep3(Request $request): void
    {
        $request->validate([
            'previous_school'      => ['nullable', 'string', 'max:200'],
            'previous_school_npsn' => ['nullable', 'string', 'digits_between:7,10'],
            'graduation_year'      => ['nullable', 'integer', 'min:2020', 'max:' . (date('Y') + 1)],
        ]);
    }

    /**
     * Step 4: Upload Dokumen Persyaratan Asli.
     */
    protected function handleStep4(Request $request): void
    {
        $documentTypes = PpdbDocumentType::where('is_required', true)->get();

        foreach ($documentTypes as $dt) {
            $maxKb = $dt->max_size_kb ?? 2048;
            $request->validate([
                "documents.{$dt->id}" => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,pdf',
                    "max:{$maxKb}",
                ],
            ], [
                "documents.{$dt->id}.required" => "Berkas '{$dt->name}' wajib diunggah.",
                "documents.{$dt->id}.mimes"    => "Format berkas '{$dt->name}' harus berupa gambar (JPG, PNG) atau dokumen PDF.",
                "documents.{$dt->id}.max"      => "Ukuran berkas '{$dt->name}' tidak boleh melebihi {$maxKb} KB.",
            ]);
        }

        $filePaths = session('ppdb_document_paths', []);
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $typeId => $file) {
                $path = $file->store('ppdb/documents', 'public');
                $filePaths[$typeId] = $path;
            }
        }

        session(['ppdb_document_paths' => $filePaths]);
    }

    /**
     * Step 5: Final Submission with Anti-Spam (Rate Limiting & Security Question).
     */
    protected function submitRegistration(PpdbWave $wave, array $data, Request $request)
    {
        // Anti-Usil 1: Rate Limiting per IP Address (Cegah spam pendaftaran berulang)
        $ip = $request->ip();
        $recentFromIp = PpdbRegistration::where('ip_address', $ip)
            ->where('created_at', '>=', now()->subMinutes(15))
            ->count();

        if ($recentFromIp >= 3) {
            return back()->with('error', 'Terlalu banyak formulir yang dikirim dari jaringan/perangkat Anda dalam 15 menit terakhir. Sistem membatasi pengiriman untuk mencegah penyalahgunaan data.');
        }

        // Anti-Usil 2: Pertanyaan Keamanan Matematika Sederhana & Pernyataan Sah
        $request->validate([
            'security_captcha' => ['required', 'numeric'],
            'confirm_truth'    => ['accepted'],
        ], [
            'security_captcha.required' => 'Pertanyaan keamanan anti-spam wajib dijawab.',
            'security_captcha.numeric'  => 'Jawaban pertanyaan keamanan harus berupa angka.',
            'confirm_truth.accepted'    => 'Anda wajib mencentang pernyataan bahwa data yang dikirimkan adalah benar dan sah.',
        ]);

        $expectedCaptcha = session('ppdb_captcha_ans');
        if (is_null($expectedCaptcha) || (int) $request->security_captcha !== (int) $expectedCaptcha) {
            // Regenerate captcha
            $num1 = random_int(2, 9);
            $num2 = random_int(2, 9);
            session([
                'ppdb_captcha_q' => "{$num1} + {$num2}",
                'ppdb_captcha_ans' => $num1 + $num2,
            ]);

            return back()->with('error', 'Jawaban pertanyaan keamanan salah. Silakan jawab kembali.');
        }

        // Normalisasi format nomor telepon
        $rawPhone = $data['phone'] ?? '';
        $normalizedPhone = WhatsAppService::formatPhone($rawPhone);
        $displayPhone = WhatsAppService::displayPhone($rawPhone);

        // Simpan pendaftaran ke database
        $registration = PpdbRegistration::create([
            'ppdb_wave_id'         => $wave->id,
            'full_name'            => $data['full_name'],
            'nik'                  => $data['nik'],
            'nisn'                 => $data['nisn'] ?? null,
            'birth_place'          => $data['birth_place'],
            'birth_date'           => $data['birth_date'],
            'gender'               => $data['gender'],
            'religion'             => $data['religion'],
            'address'              => $data['address'],
            'phone'                => $displayPhone,
            'whatsapp_verified_at' => null, // Tidak menggunakan OTP WA lagi
            'child_order'          => $data['child_order'],
            'father_name'          => $data['father_name'],
            'father_job'           => $data['father_job'],
            'father_education'     => $data['father_education'],
            'mother_name'          => $data['mother_name'],
            'mother_job'           => $data['mother_job'],
            'mother_education'     => $data['mother_education'],
            'parent_income'        => $data['parent_income'],
            'previous_school'      => $data['previous_school'] ?? null,
            'previous_school_npsn' => $data['previous_school_npsn'] ?? null,
            'graduation_year'      => $data['graduation_year'] ?? null,
            'email'                => null,
            'password'             => null,
            'status'               => 'submitted',
            'ip_address'           => $ip,
            'user_agent'           => substr((string) $request->userAgent(), 0, 500),
            'submitted_at'         => now(),
        ]);

        // Simpan dokumen terupload
        $filePaths = session('ppdb_document_paths', []);
        foreach ($filePaths as $typeId => $path) {
            PpdbDocument::create([
                'registration_id'     => $registration->id,
                'document_type_id'    => $typeId,
                'file_path'           => $path,
                'verification_status' => 'pending',
                'uploaded_at'         => now(),
            ]);
        }

        // Kirim notifikasi konfirmasi ke WhatsApp orang tua jika token aktif (opsional tanpa OTP)
        if (WhatsAppService::isConfigured()) {
            WhatsAppService::sendRegistrationSuccess($registration);
        }

        // Bersihkan sesi pendaftaran
        session()->forget([
            'ppdb_step',
            'ppdb_data',
            'ppdb_document_paths',
            'ppdb_captcha_q',
            'ppdb_captcha_ans',
        ]);

        return redirect()->route('public.ppdb.status.result', [
            'registration_number' => $registration->registration_number,
        ])->with('success', 'Pendaftaran PPDB berhasil dikirim! Silakan simpan dan catat nomor registrasi Anda.');
    }

    /**
     * Reset formulir jika pendaftar ingin mengulang dari awal.
     */
    public function resetRegistration()
    {
        session()->forget([
            'ppdb_step',
            'ppdb_data',
            'ppdb_document_paths',
            'ppdb_captcha_q',
            'ppdb_captcha_ans',
        ]);

        return redirect()->route('public.ppdb.register.show')
            ->with('info', 'Formulir pendaftaran telah direset.');
    }

    public function checkStatus()
    {
        $isPpdbEnabled = Setting::getValue('ppdb_is_active', '1') !== '0';
        $currentWave = $isPpdbEnabled ? (PpdbWave::current()->first() ?: PpdbWave::active()->where('end_date', '>=', now())->first()) : null;

        if (!$isPpdbEnabled || !$currentWave) {
            return redirect()->route('public.ppdb.landing')
                ->with('error', 'Layanan cek status PPDB belum dibuka karena pendaftaran belum diaktifkan.');
        }

        return view('ppdb.check-status');
    }

    public function checkStatusProcess(Request $request)
    {
        $isPpdbEnabled = Setting::getValue('ppdb_is_active', '1') !== '0';
        $currentWave = $isPpdbEnabled ? (PpdbWave::current()->first() ?: PpdbWave::active()->where('end_date', '>=', now())->first()) : null;

        if (!$isPpdbEnabled || !$currentWave) {
            return redirect()->route('public.ppdb.landing')
                ->with('error', 'Layanan cek status PPDB belum dibuka karena pendaftaran belum diaktifkan.');
        }

        $request->validate([
            'registration_number' => 'required|string',
            'birth_date'          => 'required|date',
        ]);

        $registration = PpdbRegistration::where('registration_number', $request->registration_number)
            ->where('birth_date', $request->birth_date)
            ->first();

        if (!$registration) {
            return back()->with('error', 'Nomor registrasi atau tanggal lahir tidak cocok dalam sistem.');
        }

        return redirect()->route('public.ppdb.status.result', [
            'registration_number' => $registration->registration_number,
        ]);
    }

    public function statusResult(string $registration_number)
    {
        $registration = PpdbRegistration::where('registration_number', $registration_number)
            ->with('documents.documentType', 'wave')
            ->firstOrFail();

        return view('ppdb.status-result', compact('registration'));
    }

    public function card(string $registration_number)
    {
        $registration = PpdbRegistration::where('registration_number', $registration_number)
            ->with('wave')
            ->firstOrFail();

        return view('ppdb.card', compact('registration'));
    }
}
