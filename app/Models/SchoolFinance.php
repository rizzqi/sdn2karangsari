<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SchoolFinance extends Model
{
    use HasFactory;

    protected $table = 'school_finances';

    protected $fillable = [
        'title',
        'slug',
        'fiscal_year',
        'period',
        'category',
        'total_budget',
        'total_spent',
        'description',
        'content',
        'file_url',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'total_budget' => 'decimal:2',
            'total_spent' => 'decimal:2',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (SchoolFinance $model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });

        static::updating(function (SchoolFinance $model) {
            if ($model->isDirty('title') && empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('fiscal_year')->orderByDesc('created_at');
    }

    public function scopeByYear($query, ?string $year)
    {
        if ($year && $year !== 'Semua') {
            return $query->where('fiscal_year', $year);
        }
        return $query;
    }

    public function scopeByCategory($query, ?string $category)
    {
        if ($category && $category !== 'Semua') {
            return $query->where('category', $category);
        }
        return $query;
    }

    public function getPercentageSpentAttribute(): float
    {
        if (!$this->total_budget || (float)$this->total_budget <= 0) {
            return 0.0;
        }

        $percentage = ((float)$this->total_spent / (float)$this->total_budget) * 100;
        return round(min(100, max(0, $percentage)), 1);
    }

    public function getRemainingBudgetAttribute(): float
    {
        $budget = (float) ($this->total_budget ?? 0);
        $spent = (float) ($this->total_spent ?? 0);
        return max(0, $budget - $spent);
    }
}
