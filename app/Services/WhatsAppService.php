<?php

namespace App\Services;

use App\Models\PpdbRegistration;
use App\Models\SchoolProfile;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Standardize Indonesian phone number to international format (628...).
     */
    public static function formatPhone(string $phone): string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($cleaned, '0')) {
            return '62' . substr($cleaned, 1);
        }

        if (str_starts_with($cleaned, '8')) {
            return '62' . $cleaned;
        }

        if (str_starts_with($cleaned, '62')) {
            return $cleaned;
        }

        return $cleaned;
    }

    /**
     * Format phone number for friendly human display (e.g. 0812-3456-7890).
     */
    public static function displayPhone(string $phone): string
    {
        $raw = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($raw, '62')) {
            $raw = '0' . substr($raw, 2);
        }

        if (strlen($raw) >= 10) {
            return substr($raw, 0, 4) . '-' . substr($raw, 4, 4) . '-' . substr($raw, 8);
        }

        return $phone;
    }

    /**
     * Get WhatsApp API Token from settings or environment.
     */
    public static function getToken(): ?string
    {
        $token = Setting::getValue('whatsapp_token');
        if (!empty($token)) {
            return trim($token);
        }

        return env('FONNTE_TOKEN') ?? env('WHATSAPP_TOKEN');
    }

    /**
     * Check if WhatsApp API token is configured.
     */
    public static function isConfigured(): bool
    {
        return !empty(static::getToken());
    }

    /**
     * Send OTP Verification Code to phone number.
     *
     * @return array{success: bool, message: string, mode: string, otp: string}
     */
    public static function sendOtp(string $phone, string $otp): array
    {
        $school = SchoolProfile::instance();
        $schoolName = $school ? $school->name : 'SDN 2 Karangsari';
        $target = static::formatPhone($phone);

        $message = "🔐 *KODE VERIFIKASI PPDB*\n"
            . "*{$schoolName}*\n\n"
            . "Halo Calon Pendaftar,\n"
            . "Kode verifikasi untuk melanjutkan formulir pendaftaran PPDB Anda adalah:\n\n"
            . "👉 *{$otp}*\n\n"
            . "⏳ *Kode ini berlaku selama 10 menit.*\n"
            . "⚠️ Jangan berikan kode ini kepada siapapun demi keamanan data Anda.\n\n"
            . "Jika Anda tidak merasa meminta kode ini, silakan abaikan pesan ini.\n"
            . "— Tim Panitia PPDB {$schoolName}";

        if (!static::isConfigured()) {
            Log::info("[PPDB WA OTP SIMULATION] Sending OTP to {$target}: {$otp}");
            return [
                'success' => true,
                'message' => 'Simulasi aktif (Token WhatsApp Gateway belum diatur di Pengaturan).',
                'mode'    => 'simulation',
                'otp'     => $otp,
            ];
        }

        $token = static::getToken();

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->timeout(15)->post('https://api.fonnte.com/send', [
                'target'      => $target,
                'message'     => $message,
                'countryCode' => '62',
            ]);

            $result = $response->json();

            if ($response->successful() && ($result['status'] ?? false)) {
                Log::info("[PPDB WA OTP SUCCESS] Sent OTP to {$target}");
                return [
                    'success' => true,
                    'message' => 'Kode verifikasi telah berhasil dikirim ke nomor WhatsApp Anda.',
                    'mode'    => 'api',
                    'otp'     => $otp,
                ];
            }

            Log::warning("[PPDB WA OTP FAILED] API response from Fonnte: " . json_encode($result));
            return [
                'success' => true, // Still allow fallback simulation so the applicant is never blocked
                'message' => 'Gagal mengirim pesan melalui gateway (' . ($result['reason'] ?? 'Koneksi Gateway bermasalah') . '). Beralih ke mode alternatif.',
                'mode'    => 'simulation',
                'otp'     => $otp,
            ];
        } catch (\Throwable $e) {
            Log::error("[PPDB WA OTP EXCEPTION] " . $e->getMessage());
            return [
                'success' => true,
                'message' => 'Terjadi kendala jaringan gateway WhatsApp. Beralih ke mode alternatif.',
                'mode'    => 'simulation',
                'otp'     => $otp,
            ];
        }
    }

    /**
     * Send notification on successful registration.
     */
    public static function sendRegistrationSuccess(PpdbRegistration $registration): bool
    {
        if (empty($registration->phone)) {
            return false;
        }

        $school = SchoolProfile::instance();
        $schoolName = $school ? $school->name : 'SDN 2 Karangsari';
        $target = static::formatPhone($registration->phone);
        $statusUrl = route('public.ppdb.status.result', ['registration_number' => $registration->registration_number]);
        $waveName = $registration->wave ? $registration->wave->name : '-';

        $message = "🎉 *PENDAFTARAN PPDB BERHASIL!*\n"
            . "*{$schoolName}*\n\n"
            . "Halo Ayah/Bunda dari ananda *{$registration->full_name}*,\n\n"
            . "Formulir pendaftaran PPDB calon peserta didik baru telah berhasil kami terima.\n\n"
            . "📋 *Detail Pendaftaran:*\n"
            . "• No. Registrasi: *{$registration->registration_number}*\n"
            . "• Nama Calon Siswa: *{$registration->full_name}*\n"
            . "• Gelombang: *{$waveName}*\n"
            . "• Tanggal Daftar: " . ($registration->submitted_at ? $registration->submitted_at->format('d/m/Y H:i') : date('d/m/Y H:i')) . "\n\n"
            . "🔍 Pantau status verifikasi berkas dan pengumuman secara berkala di:\n"
            . "{$statusUrl}\n\n"
            . "Simpan pesan ini dan nomor registrasi dengan baik sebagai bukti pendaftaran resmi.\n\n"
            . "Salam hangat,\n"
            . "Panitia PPDB {$schoolName}";

        if (!static::isConfigured()) {
            Log::info("[PPDB WA REGISTRATION SIMULATION] Sent to {$target} for {$registration->registration_number}");
            return true;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => static::getToken(),
            ])->timeout(15)->post('https://api.fonnte.com/send', [
                'target'      => $target,
                'message'     => $message,
                'countryCode' => '62',
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error("[PPDB WA REGISTRATION EXCEPTION] " . $e->getMessage());
            return false;
        }
    }

    /**
     * Test gateway connection.
     */
    public static function testMessage(string $phone, ?string $token = null): array
    {
        $token = $token ?: static::getToken();

        if (empty($token)) {
            return [
                'success' => false,
                'message' => 'Token API WhatsApp belum diisi.',
            ];
        }

        $target = static::formatPhone($phone);
        $school = SchoolProfile::instance();
        $schoolName = $school ? $school->name : 'SDN 2 Karangsari';

        $message = "✅ *UJI COBA WHATSAPP GATEWAY BERHASIL!*\n\n"
            . "Ini adalah pesan uji coba integrasi WhatsApp untuk sistem PPDB Online *{$schoolName}*.\n"
            . "Waktu: " . date('d M Y H:i:s') . "\n\n"
            . "Integrasi siap digunakan untuk mengirimkan kode OTP kepada calon pendaftar.";

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->timeout(15)->post('https://api.fonnte.com/send', [
                'target'      => $target,
                'message'     => $message,
                'countryCode' => '62',
            ]);

            $result = $response->json();

            if ($response->successful() && ($result['status'] ?? false)) {
                return [
                    'success' => true,
                    'message' => 'Pesan uji coba berhasil dikirim ke ' . $target,
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal mengirim pesan: ' . ($result['reason'] ?? 'Periksa kembali Token API dan nomor tujuan.'),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ];
        }
    }
}
