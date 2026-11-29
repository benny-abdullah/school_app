<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuideController extends Controller
{
    /**
     * Tampilkan Manual Book Pengoperasian Per Role (Hanya Role Sendiri)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Tentukan role secara ketat dari user login, abaikan parameter ?tab=
        $activeTab = match (true) {
            $user->isAdmin() => 'kepsek',
            $user->isOperator() => 'operator',
            $user->isGuru() => 'guru',
            $user->isOrangTua() => 'ortu',
            default => 'kepsek',
        };

        $search = trim($request->get('search', ''));

        ActivityLog::record(
            'VIEW_GUIDE',
            'Buku Panduan & SOP',
            "Pengguna {$user->name} mengakses Manual Book Pengoperasian (Role: {$activeTab})",
            ['role' => $activeTab, 'search' => $search],
            $user
        );

        return view('guide.index', compact('activeTab', 'search', 'user'));
    }

    /**
     * Ekspor Dokumen Resmi SOP STAR-KIDS ke Format PDF Kop Surat Sekolah
     * (Hanya role pengguna yang login yang boleh diekspor)
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();

        $targetRole = match (true) {
            $user->isAdmin() => 'kepsek',
            $user->isOperator() => 'operator',
            $user->isGuru() => 'guru',
            $user->isOrangTua() => 'ortu',
            default => 'kepsek',
        };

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
