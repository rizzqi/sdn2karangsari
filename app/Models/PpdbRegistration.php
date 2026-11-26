<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PpdbRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_number', 'ppdb_wave_id',
        'full_name', 'nik', 'nisn', 'birth_place', 'birth_date', 'gender', 'religion',
        'address', 'phone', 'whatsapp_verified_at', 'email', 'password', 'child_order',
        'father_name', 'father_job', 'father_education',
        'mother_name', 'mother_job', 'mother_education',
        'parent_income', 'previous_school', 'previous_school_npsn',
        'graduation_year', 'photo_path', 'status', 'ip_address', 'user_agent', 'admin_note', 'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'graduation_year' => 'integer',
            'submitted_at' => 'datetime',
            'whatsapp_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PpdbRegistration $reg) {
            if (empty($reg->registration_number)) {
                $reg->registration_number = static::generateNumber($reg->ppdb_wave_id);
            }
        });
    }

    public static function generateNumber(int $waveId): string
    {
        $wave = PpdbWave::find($waveId);
        $year = date('Y');
        $waveNum = str_pad($waveId, 2, '0', STR_PAD_LEFT);
        $count = static::where('ppdb_wave_id', $waveId)->count() + 1;
        $seq = str_pad($count, 4, '0', STR_PAD_LEFT);
        return "PPDB/{$year}/{$waveNum}/{$seq}";
    }

    public function wave(): BelongsTo
    {
        return $this->belongsTo(PpdbWave::class, 'ppdb_wave_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PpdbDocument::class, 'registration_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(PpdbSchedule::class, 'registration_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(PpdbStatusLog::class, 'registration_id');
    }

    public function scopeByWave($query, int $waveId)
    {
        return $query->where('ppdb_wave_id', $waveId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function statusLabel(): string
    {
        $labels = [
            'draft' => 'Draft',
            'submitted' => 'Terkirim',
            'document_review' => 'Review Dokumen',
            'document_revision' => 'Revisi Dokumen',
            'scheduled_test' => 'Dijadwalkan Tes',
            'passed_test' => 'Lulus Tes',
            'failed_test' => 'Tidak Lulus Tes',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function statusColor(): string
    {
        $colors = [
            'draft' => 'gray',
            'submitted' => 'blue',
            'document_review' => 'indigo',
            'document_revision' => 'orange',
            'scheduled_test' => 'purple',
            'passed_test' => 'emerald',
            'failed_test' => 'red',
            'accepted' => 'green',
            'rejected' => 'red',
        ];
        return $colors[$this->status] ?? 'gray';
    }
}
