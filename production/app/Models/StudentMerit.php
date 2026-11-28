<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentMerit extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'category',
        'level',
        'title',
        'organizer',
        'award_date',
        'points_reward',
        'certificate_photo',
        'description',
        'reporter_id',
        'approved_by',
        'approval_status',
        'approval_notes',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'award_date'    => 'date',
            'approved_at'   => 'datetime',
            'points_reward' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'akademik' => 'Akademik & Sains',
            'non_akademik' => 'Olahraga & Seni',
            'karakter_teladan' => 'Karakter & Budi Pekerti',
            'kepramukaan_keagamaan' => 'Pramuka & Keagamaan',
            default => ucfirst(str_replace('_', ' ', $this->category)),
        };
    }

    public function getCategoryBadgeAttribute(): array
    {
        return match ($this->category) {
            'akademik' => [
                'label' => 'Akademik',
                'icon'  => 'bi-mortarboard-fill',
                'class' => 'bg-blue-50 text-blue-700 border-blue-200',
            ],
            'non_akademik' => [
                'label' => 'Olahraga & Seni',
                'icon'  => 'bi-trophy-fill',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200',
            ],
            'karakter_teladan' => [
                'label' => 'Karakter Mulia',
                'icon'  => 'bi-star-fill',
                'class' => 'bg-purple-50 text-purple-700 border-purple-200',
            ],
            'kepramukaan_keagamaan' => [
                'label' => 'Pramuka & Religi',
                'icon'  => 'bi-award-fill',
                'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            default => [
                'label' => ucfirst($this->category),
                'icon'  => 'bi-patch-check-fill',
                'class' => 'bg-slate-50 text-slate-700 border-slate-200',
            ],
        };
    }

    public function getLevelBadgeAttribute(): array
    {
        return match ($this->level) {
            'sekolah'   => ['label' => 'Tk. Sekolah', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
            'kecamatan' => ['label' => 'Tk. Kecamatan', 'class' => 'bg-cyan-50 text-cyan-700 border-cyan-200'],
            'kota'      => ['label' => 'Kota Pasuruan', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200 font-bold'],
            'provinsi'  => ['label' => 'Jawa Timur', 'class' => 'bg-purple-50 text-purple-700 border-purple-200 font-bold'],
            'nasional'  => ['label' => 'Nasional', 'class' => 'bg-rose-50 text-rose-700 border-rose-200 font-black'],
            default     => ['label' => ucfirst($this->level), 'class' => 'bg-slate-50 text-slate-600 border-slate-200'],
        };
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->approval_status) {
            'approved' => [
                'label' => 'Disahkan Resmi',
                'icon'  => 'bi-check-circle-fill',
                'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'icon'  => 'bi-x-circle-fill',
                'class' => 'bg-rose-50 text-rose-700 border-rose-200',
            ],
            default => [
                'label' => 'Menunggu Kepsek',
                'icon'  => 'bi-hourglass-split',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200',
            ],
        };
    }

    public function getCertificateUrlAttribute(): ?string
    {
        if ($this->certificate_photo && file_exists(public_path('storage/' . $this->certificate_photo))) {
            return asset('storage/' . $this->certificate_photo);
        }
        return null;
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['category'] ?? null, function ($q, $cat) {
            if ($cat !== 'all') {
                $q->where('category', $cat);
            }
        });

        $query->when($filters['level'] ?? null, function ($q, $lvl) {
            if ($lvl !== 'all') {
                $q->where('level', $lvl);
            }
        });

        $query->when($filters['status'] ?? null, function ($q, $stat) {
            if ($stat !== 'all') {
                $q->where('approval_status', $stat);
            }
        });

        $query->when($filters['classroom_id'] ?? null, function ($q, $cls) {
            if ($cls !== 'all') {
                $q->whereHas('student', fn($sq) => $sq->where('classroom_id', $cls));
            }
        });

        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where(function ($sq) use ($search) {
                $sq->where('title', 'like', "%{$search}%")
                   ->orWhere('organizer', 'like', "%{$search}%")
                   ->orWhereHas('student', function ($ssq) use ($search) {
                       $ssq->where('name', 'like', "%{$search}%")
                           ->orWhere('nisn', 'like', "%{$search}%");
                   });
            });
        });

        return $query;
    }
}
