<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Backup extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'disk',
        'file_path',
        'file_size',
        'type',
        'status',
        'checksum',
        'tables_count',
        'records_count',
        'created_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'file_size'     => 'integer',
            'tables_count'  => 'integer',
            'records_count' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getReadableSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'manual_snapshot'    => 'Snapshot Manual Admin',
            'automated_daily'    => 'Snapshot Harian Otomatis',
            'pre_restore_backup' => 'Cadangan Pra-Pemulihan (Safety)',
            default              => ucfirst(str_replace('_', ' ', $this->type)),
        };
    }

    public function getTypeBadgeAttribute(): string
    {
        return match ($this->type) {
            'manual_snapshot'    => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'automated_daily'    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'pre_restore_backup' => 'bg-amber-50 text-amber-700 border-amber-200',
            default              => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function verifyIntegrity(): bool
    {
        if (!Storage::disk($this->disk)->exists($this->file_path)) {
            return false;
        }

        $fullPath = Storage::disk($this->disk)->path($this->file_path);
        $currentHash = hash_file('sha256', $fullPath);

        return hash_equals($this->checksum, $currentHash);
    }
}
