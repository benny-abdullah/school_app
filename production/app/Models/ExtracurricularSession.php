<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExtracurricularSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'extracurricular_id',
        'session_date',
        'start_time',
        'end_time',
        'activity_summary',
        'instructor_present',
        'attendance_sheet_file',
        'attendance_sheet_uploaded_at',
        'attendance_sheet_uploaded_by',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'attendance_sheet_uploaded_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke Ekstrakurikuler
     */
    public function extracurricular(): BelongsTo
    {
        return $this->belongsTo(Extracurricular::class);
    }

    /**
     * Relasi ke Petugas yang Membuat Sesi (Operator / Admin)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke Data Presensi Seluruh Siswa pada Sesi Ini
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(ExtracurricularAttendance::class, 'session_id');
    }

    /**
     * Relasi ke Petugas yang Mengunggah Berkas Scan Presensi Fisik
     */
    public function sheetUploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attendance_sheet_uploaded_by');
    }

    /**
     * Accessor URL Berkas Scan Presensi Fisik
     */
    public function getAttendanceSheetUrlAttribute(): ?string
    {
        return $this->attendance_sheet_file ? asset('storage/' . $this->attendance_sheet_file) : null;
    }

    /**
     * Hitung total hadir pada sesi ini
     */
    public function getPresentCountAttribute(): int
    {
        return $this->attendances()->where('status', 'Hadir')->count();
    }
}
