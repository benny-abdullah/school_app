<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BackupController extends Controller
{
    /**
     * Tampilkan Direktori Snapshot Cadangan (ISO 27001 A.8.13)
     */
    public function index(Request $request)
    {
        $typeFilter = $request->get('type', 'all');

        $query = Backup::with('creator')->latest();

        if ($typeFilter !== 'all') {
            $query->where('type', $typeFilter);
        }

        $backups = $query->paginate(10)->withQueryString();

        $totalBytes = Backup::sum('file_size');
        $totalStorageReadable = $totalBytes >= 1048576 
            ? number_format($totalBytes / 1048576, 2) . ' MB' 
            : number_format($totalBytes / 1024, 2) . ' KB';

        $stats = [
            'total_count'   => Backup::count(),
            'total_storage' => $totalStorageReadable,
            'last_backup'   => Backup::latest()->first(),
            'automated'     => Backup::where('type', 'automated_daily')->count(),
            'manual'        => Backup::where('type', 'manual_snapshot')->count(),
            'pre_restore'   => Backup::where('type', 'pre_restore_backup')->count(),
        ];

        return view('admin.backups.index', compact('backups', 'stats', 'typeFilter'));
    }

    /**
     * Buat Snapshot Manual Baru
     */
    public function store(Request $request)
    {
        $notes = $request->input('notes', 'Snapshot manual dibuat oleh Kepala Sekolah / Super Admin');

        try {
            $backup = BackupService::createBackup(Auth::id(), 'manual_snapshot', $notes);

            return redirect()->route('admin.backups.index')
                ->with('success', "Snapshot cadangan '{$backup->filename}' ({$backup->readable_size}) berhasil dibuat dan diverifikasi SHA-256!");
        } catch (Throwable $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', "Gagal membuat snapshot cadangan: " . $e->getMessage());
        }
    }

    /**
     * Unduh Berkas Snapshot Cadangan (.sql.gz)
     */
    public function download(Backup $backup)
    {
        if (!Storage::disk($backup->disk)->exists($backup->file_path)) {
            return back()->with('error', "Berkas cadangan {$backup->filename} tidak ditemukan di server.");
        }

        return Storage::disk($backup->disk)->download(
            $backup->file_path,
            $backup->filename,
            ['Content-Type' => 'application/gzip']
        );
    }

    /**
     * Pulihkan Basis Data dari Snapshot Terpilih (One-Click Disaster Recovery)
     */
    public function restore(Request $request, Backup $backup)
    {
        $request->validate([
            'confirm_text' => 'required|in:PULIHKAN-SEKARANG',
        ], [
            'confirm_text.in' => 'Konfirmasi tidak sesuai. Ketik persis kata PULIHKAN-SEKARANG untuk mengonfirmasi pemulihan bencana.',
        ]);

        try {
            BackupService::restoreBackup($backup, Auth::id());

            return redirect()->route('admin.backups.index')
                ->with('success', "Basis data berhasil dipulihkan dari snapshot '{$backup->filename}'! Cadangan keselamatan otomatis pra-pemulihan telah disimpan.");
        } catch (Throwable $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', "Gagal memulihkan basis data: " . $e->getMessage());
        }
    }

    /**
     * Hapus Snapshot Cadangan
     */
    public function destroy(Backup $backup)
    {
        try {
            BackupService::deleteBackup($backup);

            return redirect()->route('admin.backups.index')
                ->with('success', "Berkas snapshot '{$backup->filename}' berhasil dihapus dari sistem.");
        } catch (Throwable $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', "Gagal menghapus berkas cadangan: " . $e->getMessage());
        }
    }
}
