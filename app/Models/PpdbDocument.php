<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpdbDocument extends Model
{
    protected $fillable = [
        'registration_id', 'document_type_id', 'file_path',
        'verification_status', 'reject_reason', 'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(PpdbRegistration::class, 'registration_id');
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(PpdbDocumentType::class, 'document_type_id');
    }
}
