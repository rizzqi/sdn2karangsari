<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'attachment_file', 'published_at', 'expired_at'];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('published_at', '<=', now())
                     ->where(function ($q) {
                         $q->whereNull('expired_at')
                           ->orWhere('expired_at', '>', now());
                     });
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('published_at');
    }
}
