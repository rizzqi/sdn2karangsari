<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PpdbWave extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'is_active', 'quota_total',
        'start_date', 'end_date',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'quota_total' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(PpdbRegistration::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCurrent($query)
    {
        return $query->active()
                     ->where('start_date', '<=', now())
                     ->where('end_date', '>=', now());
    }

    public function isEnded(): bool
    {
        return $this->end_date && $this->end_date->endOfDay()->isPast();
    }

    public function isUpcoming(): bool
    {
        return $this->start_date && $this->start_date->startOfDay()->isFuture();
    }

    public function isOpen(): bool
    {
        return (bool) $this->is_active && !$this->isEnded() && !$this->isUpcoming();
    }

    public function acceptedCount(): int
    {
        return $this->registrations()->where('status', 'accepted')->count();
    }

    public function remainingQuota(): int
    {
        return max(0, $this->quota_total - $this->acceptedCount());
    }
}
