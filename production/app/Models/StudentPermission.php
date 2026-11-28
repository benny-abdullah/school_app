<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentPermission extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'parent_user_id',
        'type',
        'start_date',
        'end_date',
        'reason',
        'attachment',
        'status',
        'approved_by',
        'approved_at',
        'approval_notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date'  => 'date',
            'end_date'    => 'date',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke Data Siswa
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Relasi ke Orang Tua / Pemohon
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_user_id');
    }

    /**
     * Relasi ke Guru / Walikelas / Admin yang menyetujui
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Durasi hari izin
     */
    public function getDurationDaysAttribute(): int
    {
        if (!$this->start_date || !$this->end_date) {
            return 1;
        }
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Format rentang tanggal ramah manusia
     */
    public function getDateRangeFormattedAttribute(): string
    {
        if (!$this->start_date) return '-';
        if ($this->start_date->equalTo($this->end_date)) {
            return $this->start_date->translatedFormat('d M Y');
        }
        return $this->start_date->translatedFormat('d M Y') . ' s/d ' . $this->end_date->translatedFormat('d M Y') . ' (' . $this->duration_days . ' Hari)';
    }

    /**
     * Badge visual status permohonan
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'approved' => [
                'label' => 'Disetujui',
                'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'icon'  => 'bi-check-circle-fill',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'class' => 'bg-rose-50 text-rose-700 border-rose-200',
                'icon'  => 'bi-x-circle-fill',
            ],
            default => [
                'label' => 'Menunggu Verifikasi',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200',
                'icon'  => 'bi-clock-history',
            ],
        };
    }

    /**
     * Badge tipe (Izin / Sakit)
     */
    public function getTypeBadgeAttribute(): array
    {
        return match ($this->type) {
            'sakit' => [
                'label' => 'Sakit',
                'class' => 'bg-blue-50 text-blue-700 border-blue-200',
                'icon'  => 'bi-bandaid-fill',
            ],
            default => [
                'label' => 'Izin',
                'class' => 'bg-purple-50 text-purple-700 border-purple-200',
                'icon'  => 'bi-envelope-paper-fill',
            ],
        };
    }

    /**
     * Scope filter pencarian
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->whereHas('student', function ($sq) use ($search) {
                $sq->where('name', 'like', "%{$search}%")
                   ->orWhere('nisn', 'like', "%{$search}%");
            })->orWhere('reason', 'like', "%{$search}%");
        });

        $query->when($filters['classroom_id'] ?? null, function ($q, $classroomId) {
            if ($classroomId !== 'all') {
                $q->whereHas('student', function ($sq) use ($classroomId) {
                    $sq->where('classroom_id', $classroomId);
                });
            }
        });

        $query->when($filters['status'] ?? null, function ($q, $status) {
            if ($status !== 'all') {
                $q->where('status', $status);
            }
        });

        $query->when($filters['type'] ?? null, function ($q, $type) {
            if ($type !== 'all') {
                $q->where('type', $type);
            }
        });

        $query->when($filters['date'] ?? null, function ($q, $date) {
            $q->where('start_date', '<=', $date)
              ->where('end_date', '>=', $date);
        });
    }
}
