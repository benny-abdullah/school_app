<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisciplineViolation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'discipline_rule_id',
        'reporter_id',
        'approved_by',
        'incident_date',
        'incident_time',
        'location',
        'description',
        'evidence_photo',
        'points_deducted',
        'approval_status',
        'approval_notes',
        'approved_at',
        'action_taken',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'approved_at'   => 'datetime',
            'points_deducted' => 'integer',
        ];
    }

    /**
     * Relasi ke Siswa Terlapor
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Relasi ke Master Aturan Tatib
     */
    public function rule(): BelongsTo
    {
        return $this->belongsTo(DisciplineRule::class, 'discipline_rule_id');
    }

    /**
     * Relasi ke Pelapor (Guru / Operator / Admin)
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * Relasi ke Pejabat yang Menyetujui (Kepala Sekolah)
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope Filter Pelanggaran
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->whereHas('student', function ($sq) use ($search) {
                $sq->where('name', 'like', "%{$search}%")
                   ->orWhere('nisn', 'like', "%{$search}%");
            })->orWhere('description', 'like', "%{$search}%");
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
                $q->where('approval_status', $status);
            }
        });

        $query->when($filters['category'] ?? null, function ($q, $category) {
            if ($category !== 'all') {
                $q->whereHas('rule', function ($rq) use ($category) {
                    $rq->where('category', $category);
                });
            }
        });
    }

    /**
     * Badge Status Approval
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->approval_status) {
            'approved' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Disetujui', 'icon' => 'bi-check-circle-fill'],
            'rejected' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200', 'label' => 'Ditolak', 'icon' => 'bi-x-circle-fill'],
            default    => ['class' => 'bg-amber-50 text-amber-700 border-amber-200', 'label' => 'Menunggu Approval', 'icon' => 'bi-hourglass-split'],
        };
    }
}
