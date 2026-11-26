<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbPhoneVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone',
        'otp',
        'expires_at',
        'verified_at',
        'ip_address',
        'attempts',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'verified_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isVerified(): bool
    {
        return !is_null($this->verified_at);
    }

    public function isValidOtp(string $inputOtp): bool
    {
        if ($this->isExpired() || $this->isVerified()) {
            return false;
        }

        return hash_equals($this->otp, trim($inputOtp));
    }

    public function markAsVerified(): void
    {
        $this->update([
            'verified_at' => now(),
        ]);
    }

    public static function generateOtp(string $phone, ?string $ipAddress = null): self
    {
        $otp = (string) random_int(100000, 999999);

        return static::create([
            'phone' => $phone,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
            'ip_address' => $ipAddress,
            'attempts' => 0,
        ]);
    }

    public static function getLatestPending(string $phone): ?self
    {
        return static::where('phone', $phone)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();
    }
}
