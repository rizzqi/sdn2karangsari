<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpdbSchedule extends Model
{
    protected $fillable = ['registration_id', 'type', 'schedule_at', 'location', 'notes'];

    protected function casts(): array
    {
        return [
            'schedule_at' => 'datetime',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(PpdbRegistration::class, 'registration_id');
    }
}
