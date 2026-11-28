<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Extracurricular extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category',
        'instructor_name',
        'instructor_phone',
        'schedule_day',
        'schedule_time_start',
        'schedule_time_end',
        'location',
        'quota',
        'target_grade_min',
        'target_grade_max',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_active'        => 'boolean',
            'quota'            => 'integer',
            'target_grade_min' => 'integer',
            'target_grade_max' => 'integer',
        ];
    }

    /**
     * Relasi ke Seluruh Pendaftaran Siswa
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(ExtracurricularEnrollment::class);
    }

    /**
     * Relasi ke Pendaftaran Siswa yang Sudah Disahkan Resmi (Approved)
     */
    public function approvedEnrollments(): HasMany
    {
        return $this->hasMany(ExtracurricularEnrollment::class)->where('final_status', 'approved');
    }

    /**
     * Relasi ke Seluruh Sesi Latihan Mingguan
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(ExtracurricularSession::class);
    }

    /**
     * Hitung sisa kuota yang masih tersedia
     */
    public function getRemainingQuotaAttribute(): int
    {
        $approvedCount = $this->approvedEnrollments()->count();
        return max(0, $this->quota - $approvedCount);
    }

    /**
     * Format jadwal lengkap (Hari & Jam)
     */
    public function getScheduleFormattedAttribute(): string
    {
        return "{$this->schedule_day}, {$this->schedule_time_start} - {$this->schedule_time_end} WIB";
    }
}
