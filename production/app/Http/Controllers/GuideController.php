<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuideController extends Controller
{
    /**
     * Tampilkan Modul Buku Panduan Pengoperasian & SOP Lengkap (Semua Role)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Tentukan role default aktif sesuai login pengguna
        $defaultTab = match (true) {
            $user->isAdmin() => 'kepsek',
            $user->isOperator() => 'operator',
            $user->isGuru() => 'guru',
            $user->isOrangTua() => 'ortu',
            default => 'kepsek',
        };

        $activeTab = $request->get('tab', $defaultTab);
        $search = trim($request->get('search', ''));

        ActivityLog::record(
            'VIEW_GUIDE',
            'Buku Panduan & SOP',
            "Pengguna {$user->name} mengakses Buku Panduan Pengoperasian (Tab: {$activeTab})",
            ['tab' => $activeTab, 'search' => $search],
            $user
        );

        return view('guide.index', compact('activeTab', 'search', 'user'));
    }

    /**
     * Ekspor Dokumen Resmi SOP STAR-KIDS ke Format PDF Kop Surat Sekolah
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $targetRole = $request->get('role', 'all');

        ActivityLog::record(
            'EXPORT_GUIDE_PDF',
            'Buku Panduan & SOP',
            "Pengguna {$user->name} mengunduh Dokumen Resmi SOP Sistem format PDF (Role: {$targetRole})",
            ['target_role' => $targetRole],
            $user
        );

        $filename = 'SOP_Panduan_Pengoperasian_STAR-KIDS_SDN_Kebonagung_' . date('Ymd_His');

        return ExportService::pdf(
            $filename,
            'exports.guide_pdf',
            compact('targetRole', 'user'),
            'portrait'
        );
    }
}
