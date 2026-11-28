<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExtracurricularAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'enrollment_id',
        'student_id',
        'status',
        'notes',
        'recorded_by',
    ];

    /**
     * Relasi ke Sesi Pertemuan
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(ExtracurricularSession::class, 'session_id');
    }

    /**
     * Relasi ke Data Pendaftaran Peserta
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(ExtracurricularEnrollment::class, 'enrollment_id');
    }

    /**
     * Relasi ke Siswa
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Relasi ke Petugas Pencatat (Operator / Admin)
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
