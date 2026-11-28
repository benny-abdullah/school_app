<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GatePass extends Model
{
    use HasFactory;

    protected $fillable = [
        'pass_number',
        'student_id',
        'classroom_id',
        'reason_category',
        'departure_time',
        'actual_departure_time',
        'escort_name',
        'escort_relation',
        'escort_phone',
        'notes',
        'issued_by',
        'gate_operator_id',
        'status',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function gateOperator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gate_operator_id');
    }

    public function getReasonBadgeAttribute(): array
    {
        return match ($this->reason_category) {
            'sakit_uks' => [
                'label' => 'Sakit di UKS',
                'icon'  => 'bi-heart-pulse-fill',
                'class' => 'bg-rose-50 text-rose-700 border-rose-200',
            ],
            'keperluan_keluarga' => [
                'label' => 'Urusan Keluarga',
                'icon'  => 'bi-people-fill',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200',
            ],
            'tugas_sekolah_lomba' => [
                'label' => 'Tugas / Lomba Luar',
                'icon'  => 'bi-trophy-fill',
                'class' => 'bg-blue-50 text-blue-700 border-blue-200',
            ],
            default => [
                'label' => 'Dispensasi Khusus',
                'icon'  => 'bi-file-earmark-text-fill',
                'class' => 'bg-slate-50 text-slate-700 border-slate-200',
            ],
        };
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'departed' => [
                'label' => 'Telah Keluar Gerbang',
                'icon'  => 'bi-box-arrow-right',
                'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'icon'  => 'bi-x-circle-fill',
                'class' => 'bg-slate-100 text-slate-500 border-slate-200',
            ],
            default => [
                'label' => 'Menunggu di Gerbang',
                'icon'  => 'bi-hourglass-split',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200 animate-pulse',
            ],
        };
    }

    public static function generatePassNumber(): string
    {
        $todayStr = Carbon::now('Asia/Jakarta')->format('Ymd');
        $prefix = "GP-{$todayStr}-";
        $lastPass = self::where('pass_number', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        if ($lastPass) {
            $lastSeq = (int) substr($lastPass->pass_number, -4);
            $seq = str_pad($lastSeq + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $seq = '0001';
        }

        return $prefix . $seq;
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['status'] ?? null, function ($q, $st) {
            if ($st !== 'all') {
                $q->where('status', $st);
            }
        });

        $query->when($filters['reason'] ?? null, function ($q, $rs) {
            if ($rs !== 'all') {
                $q->where('reason_category', $rs);
            }
        });

        $query->when($filters['classroom_id'] ?? null, function ($q, $cls) {
            if ($cls !== 'all') {
                $q->where('classroom_id', $cls);
            }
        });

        $query->when($filters['date'] ?? null, function ($q, $date) {
            $q->whereDate('created_at', $date);
        });

        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where(function ($sq) use ($search) {
                $sq->where('pass_number', 'like', "%{$search}%")
                   ->orWhere('escort_name', 'like', "%{$search}%")
                   ->orWhereHas('student', function ($ssq) use ($search) {
                       $ssq->where('name', 'like', "%{$search}%")
                           ->orWhere('nisn', 'like', "%{$search}%");
                   });
            });
        });

        return $query;
    }
}
