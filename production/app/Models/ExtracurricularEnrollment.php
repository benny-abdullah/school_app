<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExtracurricularEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'extracurricular_id',
        'academic_year',
        'registration_date',
        'parent_user_id',
        'parent_notes',
        'homeroom_status',
        'homeroom_teacher_id',
        'homeroom_approved_at',
        'homeroom_notes',
        'admin_status',
        'admin_approved_by',
        'admin_approved_at',
        'admin_notes',
        'final_status',
    ];

    protected function casts(): array
    {
        return [
            'registration_date'    => 'date',
            'homeroom_approved_at' => 'datetime',
            'admin_approved_at'    => 'datetime',
        ];
    }

    /**
     * Relasi ke Siswa Pendaftar
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Relasi ke Ekstrakurikuler yang Dipilih
     */
    public function extracurricular(): BelongsTo
    {
        return $this->belongsTo(Extracurricular::class);
    }

    /**
     * Relasi ke Akun Orang Tua yang Mengajukan
     */
    public function parentUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_user_id');
    }

    /**
     * Relasi ke Wali Kelas yang Memverifikasi
     */
    public function homeroomTeacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'homeroom_teacher_id');
    }

    /**
     * Relasi ke Kepala Sekolah / Admin yang Mengesahkan
     */
    public function adminApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_approved_by');
    }

    /**
     * Relasi ke Riwayat Presensi Siswa pada Ekskul Ini
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(ExtracurricularAttendance::class, 'enrollment_id');
    }

    /**
     * Label Status Badge yang Rapi
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->final_status) {
            'approved'  => 'Disetujui Resmi',
            'rejected'  => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            default     => ($this->homeroom_status === 'approved' ? 'Menunggu Pengesahan Kepsek' : 'Menunggu Verifikasi Wali Kelas'),
        };
    }
}
