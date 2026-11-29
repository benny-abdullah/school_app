<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'nip_nuptk',
        'nuptk',
        'nisn',
        'role',
        'phone',
        'avatar',
        'gender',
        'employment_status',
        'position',
        'status',
        'additional_info',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'additional_info' => 'array',
            'phone' => \App\Casts\MaskedPhone::class,
            'nip_nuptk' => \App\Casts\MaskedNik::class,
        ];
    }

    /**
     * Relasi ke Rombel yang Diampu (Jika User adalah Wali Kelas)
     */
    public function homeroomClassroom(): HasOne
    {
        return $this->hasOne(Classroom::class, 'homeroom_teacher_id');
    }

    /**
     * Relasi ke Data Siswa Anak Asuh (Jika User adalah Orang Tua / Wali Murid)
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class, 'nisn', 'nisn');
    }

    /**
     * Relasi ke Log Aktivitas yang Dilakukan User
     */
    public function activityLogs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Relasi ke Pelanggaran yang Dilaporkan oleh User
     */
    public function reportedViolations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DisciplineViolation::class, 'reporter_id');
    }

    /**
     * Relasi ke Pelanggaran yang Disetujui oleh User (Kepsek)
     */
    public function approvedViolations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DisciplineViolation::class, 'approved_by');
    }

    /**
     * Relasi ke Prestasi yang Dicatat oleh User
     */
    public function reportedMerits(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentMerit::class, 'reporter_id');
    }

    /**
     * Relasi ke Prestasi yang Disahkan oleh User (Kepsek)
     */
    public function approvedMerits(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentMerit::class, 'approved_by');
    }

    /**
     * Relasi ke Gate Pass yang Diterbitkan oleh User
     */
    public function issuedGatePasses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(GatePass::class, 'issued_by');
    }

    /**
     * Relasi ke Pengaduan yang Diajukan oleh Orang Tua
     */
    public function complaints(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SchoolComplaint::class, 'parent_user_id');
    }

    /**
     * Relasi ke Pengaduan yang Ditangani oleh Kepala Sekolah
     */
    public function handledComplaints(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SchoolComplaint::class, 'handled_by');
    }

    /**
     * Relasi ke Pendaftaran Ekskul yang Diajukan Orang Tua
     */
    public function submittedExtracurricularEnrollments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ExtracurricularEnrollment::class, 'parent_user_id');
    }

    /**
     * URL Avatar Foto Profil
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->avatar && file_exists(public_path('storage/' . $this->avatar))) {
            return asset('storage/' . $this->avatar);
        }
        return null;
    }

    /**
     * Role checking helpers
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    public function isGuru(): bool
    {
        return $this->role === 'guru/walikelas';
    }

    public function isOrangTua(): bool
    {
        return $this->role === 'orangtua';
    }

    /**
     * Display name with role title
     */
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Kepala Sekolah (Super Admin)',
            'operator' => 'Operator Sekolah & TU',
            'guru/walikelas' => 'Guru & Wali Kelas',
            'orangtua' => 'Orang Tua / Wali Murid',
            default => ucfirst($this->role),
        };
    }

    /**
     * Primary identifier for display
     */
    public function getIdentifierAttribute(): string
    {
        if ($this->role === 'orangtua') {
            return $this->nisn ?? $this->username ?? $this->email ?? '-';
        }
        $rawNip = $this->nip_nuptk instanceof \App\Casts\MaskedValue ? $this->nip_nuptk->raw() : $this->nip_nuptk;
        return $rawNip ?? $this->username ?? $this->email ?? '-';
    }

    /**
     * Accessor raw phone
     */
    public function getRawPhoneAttribute(): ?string
    {
        return $this->phone instanceof \App\Casts\MaskedValue ? $this->phone->raw() : $this->phone;
    }

    /**
     * Accessor raw NIP
     */
    public function getRawNipAttribute(): ?string
    {
        return $this->nip_nuptk instanceof \App\Casts\MaskedValue ? $this->nip_nuptk->raw() : $this->nip_nuptk;
    }
}
