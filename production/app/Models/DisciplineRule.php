<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DisciplineRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'category',
        'name',
        'points_deduction',
        'recommended_action',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'points_deduction' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke Pelanggaran Siswa yang Mengacu pada Aturan Ini
     */
    public function violations(): HasMany
    {
        return $this->hasMany(DisciplineViolation::class);
    }

    /**
     * Scope Aturan Aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope Kategori
     */
    public function scopeCategory($query, $category)
    {
        if ($category && in_array($category, ['ringan', 'sedang', 'berat'])) {
            return $query->where('category', $category);
        }
        return $query;
    }

    /**
     * Label Kategori Indah
     */
    public function getCategoryBadgeAttribute(): string
    {
        return match ($this->category) {
            'ringan' => 'bg-amber-50 text-amber-700 border-amber-200',
            'sedang' => 'bg-orange-50 text-orange-700 border-orange-200',
            'berat'  => 'bg-rose-50 text-rose-700 border-rose-200',
            default  => 'bg-slate-50 text-slate-700 border-slate-200',
        };
    }
}
