<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nisn',
        'nis',
        'name',
        'gender',
        'classroom_id',
        'birth_place',
        'birth_date',
        'religion',
        'address',
        'guardian_name',
        'guardian_relation',
        'guardian_phone',
        'guardian_email',
        'status',
        'point_balance',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'point_balance' => 'integer',
            'guardian_phone' => \App\Casts\MaskedPhone::class,
        ];
    }

    /**
     * Relasi ke Rombel Kelas
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Relasi ke Riwayat Presensi Siswa
     */
    public function attendances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Relasi ke Catatan Pelanggaran Kedisiplinan Siswa
     */
    public function violations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DisciplineViolation::class);
    }

    /**
     * Relasi ke Pengajuan Izin / Sakit Siswa
     */
    public function permissions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentPermission::class);
    }

    /**
     * Relasi ke Pendaftaran Ekstrakurikuler Siswa
     */
    public function extracurricularEnrollments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ExtracurricularEnrollment::class);
    }

    /**
     * Relasi ke Catatan Prestasi & Apresiasi Karakter Siswa
     */
    public function merits(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentMerit::class);
    }

    /**
     * Relasi ke Prestasi Siswa yang Telah Disahkan Resmi oleh Kepala Sekolah
     */
    public function approvedMerits(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentMerit::class)->where('approval_status', 'approved');
    }

    /**
     * Relasi ke Surat Izin Keluar Gerbang (Gate Pass) Siswa
     */
    public function gatePasses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(GatePass::class);
    }

    /**
     * Relasi ke Pengaduan Terkait Siswa
     */
    public function complaints(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SchoolComplaint::class);
    }

    /**
     * Presensi Hari Ini
     */
    public function todayAttendance(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Attendance::class)->whereDate('date', \Carbon\Carbon::today('Asia/Jakarta'));
    }

    /**
     * Relasi ke Akun Pengguna Orang Tua Siswa
     */
    public function parentUser(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(User::class, 'nisn', 'nisn')->where('role', 'orangtua');
    }

    /**
     * Scope untuk siswa aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope pencarian cerdas
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('guardian_name', 'like', "%{$search}%");
            });
        });

        $query->when($filters['classroom_id'] ?? null, function ($q, $classroomId) {
            if ($classroomId !== 'all') {
                $q->where('classroom_id', $classroomId);
            }
        });

        $query->when($filters['status'] ?? null, function ($q, $status) {
            if ($status !== 'all') {
                $q->where('status', $status);
            }
        });

        $query->when($filters['gender'] ?? null, function ($q, $gender) {
            if ($gender !== 'all') {
                $q->where('gender', $gender);
            }
        });
    }

    /**
     * Badge visual status kesiswaan
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => 'Aktif Belajar',
            'graduated' => 'Lulus / Alumni',
            'moved' => 'Mutasi / Pindah',
            'inactive' => 'Nonaktif',
            default => ucfirst($this->status),
        };
    }

    /**
     * Raw Guardian Phone Accessor
     */
    public function getRawGuardianPhoneAttribute(): ?string
    {
        return $this->guardian_phone instanceof \App\Casts\MaskedValue ? $this->guardian_phone->raw() : $this->guardian_phone;
    }
}
