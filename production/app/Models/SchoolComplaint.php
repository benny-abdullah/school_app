<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolComplaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'parent_user_id',
        'student_id',
        'category',
        'title',
        'description',
        'incident_date',
        'incident_location',
        'is_anonymous',
        'attachment_photo',
        'status',
        'investigation_notes',
        'action_taken',
        'follow_up_evidence',
        'handled_by',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'resolved_at'   => 'datetime',
            'is_anonymous'  => 'boolean',
        ];
    }

    public function parentUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_user_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'bullying_kekerasan' => 'Perundungan & Kekerasan',
            'sarana_prasarana'   => 'Sarana & Prasarana',
            'layanan_akademik'   => 'Layanan KBM & Guru',
            'tata_tertib'        => 'Tata Tertib Sekolah',
            default              => 'Aspirasi / Masukan Umum',
        };
    }

    public function getCategoryBadgeAttribute(): array
    {
        return match ($this->category) {
            'bullying_kekerasan' => [
                'label' => 'Perundungan / Bullying',
                'icon'  => 'bi-shield-exclamation',
                'class' => 'bg-rose-50 text-rose-700 border-rose-200 font-bold',
            ],
            'sarana_prasarana' => [
                'label' => 'Sarana & Fasilitas',
                'icon'  => 'bi-building-fill-exclamation',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200',
            ],
            'layanan_akademik' => [
                'label' => 'Layanan KBM',
                'icon'  => 'bi-book-half',
                'class' => 'bg-blue-50 text-blue-700 border-blue-200',
            ],
            'tata_tertib' => [
                'label' => 'Tata Tertib',
                'icon'  => 'bi-journal-text',
                'class' => 'bg-purple-50 text-purple-700 border-purple-200',
            ],
            default => [
                'label' => 'Aspirasi Umum',
                'icon'  => 'bi-chat-heart-fill',
                'class' => 'bg-slate-50 text-slate-700 border-slate-200',
            ],
        };
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'resolved' => [
                'label' => 'Selesai Ditindaklanjuti',
                'icon'  => 'bi-check-circle-fill',
                'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            'in_investigation' => [
                'label' => 'Sedang Ditelaah Kepsek',
                'icon'  => 'bi-search',
                'class' => 'bg-blue-50 text-blue-700 border-blue-200 font-bold animate-pulse',
            ],
            'rejected' => [
                'label' => 'Ditolak / Tidak Terbukti',
                'icon'  => 'bi-x-circle-fill',
                'class' => 'bg-slate-100 text-slate-600 border-slate-200',
            ],
            default => [
                'label' => 'Menunggu Telaah Kepsek',
                'icon'  => 'bi-hourglass-split',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200 font-bold',
            ],
        };
    }

    public static function generateTicketNumber(): string
    {
        $ym = Carbon::now('Asia/Jakarta')->format('Ym');
        $prefix = "ADU-{$ym}-";
        $lastComplaint = self::where('ticket_number', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        if ($lastComplaint) {
            $lastSeq = (int) substr($lastComplaint->ticket_number, -4);
            $seq = str_pad($lastSeq + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $seq = '0001';
        }

        return $prefix . $seq;
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        if ($this->attachment_photo && file_exists(public_path('storage/' . $this->attachment_photo))) {
            return asset('storage/' . $this->attachment_photo);
        }
        return null;
    }

    public function getFollowUpEvidenceUrlAttribute(): ?string
    {
        if ($this->follow_up_evidence && file_exists(public_path('storage/' . $this->follow_up_evidence))) {
            return asset('storage/' . $this->follow_up_evidence);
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

        $query->when($filters['status'] ?? null, function ($q, $st) {
            if ($st !== 'all') {
                $q->where('status', $st);
            }
        });

        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where(function ($sq) use ($search) {
                $sq->where('ticket_number', 'like', "%{$search}%")
                   ->orWhere('title', 'like', "%{$search}%")
                   ->orWhere('description', 'like', "%{$search}%")
                   ->orWhereHas('parentUser', fn($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        });

        return $query;
    }
}
