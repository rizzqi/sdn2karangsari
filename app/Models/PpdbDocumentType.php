<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PpdbDocumentType extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['name', 'is_required', 'allowed_formats', 'max_size_kb', 'sort_order'];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'max_size_kb' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PpdbDocument::class, 'document_type_id');
    }
}
