<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryPhoto extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = ['gallery_id', 'image_path', 'caption', 'sort_order'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function gallery(): BelongsTo
    {
        return $this->belongsTo(Gallery::class);
    }
}
