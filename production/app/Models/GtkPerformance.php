<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GtkPerformance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'activity_date',
        'start_time',
        'end_time',
        'duration_minutes',
        'title',
        'description',
        'photo_evidence',
        'capture_method',
        'location_tag',
        'status',
        'approved_by',
        'approved_at',
        'approval_notes',
    ];

    protected $casts = [
        'activity_date'    => 'date',
        'approved_at'      => 'datetime',
        'duration_minutes' => 'integer',
    ];

    /**
     * Relasi ke Guru / Pegawai yang membuat laporan
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Master Kategori Kegiatan Kedinasan
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(GtkActivityCategory::class, 'category_id');
    }

    /**
     * Relasi ke Kepala Sekolah yang menyetujui
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * URL Foto Bukti Kegiatan / Selfie
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_evidence && Storage::disk('public')->exists($this->photo_evidence)) {
            return asset('storage/' . $this->photo_evidence);
        }
        return asset('images/default_activity.png');
    }

    /**
     * Format rentang waktu kegiatan
     */
    public function getTimeRangeFormattedAttribute(): string
    {
        $start = substr($this->start_time, 0, 5);
        $end = substr($this->end_time, 0, 5);
        return "{$start} - {$end} WIB ({$this->duration_minutes} Menit)";
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['user_id']) && $filters['user_id'] !== 'all') {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['category_id']) && $filters['category_id'] !== 'all') {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['month'])) {
            $query->whereMonth('activity_date', Carbon::parse($filters['month'])->month)
                  ->whereYear('activity_date', Carbon::parse($filters['month'])->year);
        }

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('location_tag', 'like', "%{$s}%")
                  ->orWhereHas('user', fn($qu) => $qu->where('name', 'like', "%{$s}%"));
            });
        }

        return $query;
    }
}
