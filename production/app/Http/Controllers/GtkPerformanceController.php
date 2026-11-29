<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\GtkActivityCategory;
use App\Models\GtkPerformance;
use App\Models\User;
use App\Services\ExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GtkPerformanceController extends Controller
{
    /**
     * =========================================================================
     * 1. FITUR ROLE GURU & PEGAWAI (GTK) - STRICT ZERO-IDOR
     * =========================================================================
     */

    /**
     * Direktori Riwayat Jurnal Kinerja Pribadi Guru / Pegawai
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $filters = [
            'user_id'     => $user->id, // Strict Zero-IDOR: hanya data miliknya sendiri
            'category_id' => $request->input('category_id', 'all'),
            'status'      => $request->input('status', 'all'),
            'month'       => $request->input('month', Carbon::now('Asia/Jakarta')->format('Y-m')),
            'search'      => $request->input('search'),
        ];

        $query = GtkPerformance::with(['category', 'approver'])
            ->filter($filters)
            ->orderBy('activity_date', 'desc')
            ->orderBy('start_time', 'desc');

        $performances = $query->paginate(12)->withQueryString();

        // Statistik Kinerja Pribadi Bulan Ini
        $monthQuery = GtkPerformance::where('user_id', $user->id)
            ->whereMonth('activity_date', Carbon::parse($filters['month'])->month)
            ->whereYear('activity_date', Carbon::parse($filters['month'])->year);

        $totalMinutes = (clone $monthQuery)->where('status', 'approved')->sum('duration_minutes');
        $totalHours = round($totalMinutes / 60, 1);

        $stats = [
            'total'          => (clone $monthQuery)->count(),
            'approved'       => (clone $monthQuery)->where('status', 'approved')->count(),
            'pending'        => (clone $monthQuery)->where('status', 'pending')->count(),
            'rejected'       => (clone $monthQuery)->where('status', 'rejected')->count(),
            'approved_hours' => $totalHours,
        ];

        $categories = GtkActivityCategory::active()->get();

        return view('performances.index', compact('performances', 'stats', 'filters', 'categories'));
    }

    /**
     * Form Pelaporan Kinerja Harian Baru + Modul Kamera Selfie
     */
    public function create()
    {
        $categories = GtkActivityCategory::active()->get();

        if ($categories->isEmpty()) {
            return redirect()->route('performances.index')
                ->with('error', 'Belum ada kategori kegiatan kedinasan aktif di sistem. Silakan hubungi Administrator.');
        }

        return view('performances.create', compact('categories'));
    }

    /**
     * Simpan Laporan Kinerja Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'      => 'required|exists:gtk_activity_categories,id',
            'activity_date'    => 'required|date|before_or_equal:today',
            'start_time'       => 'required|date_format:H:i',
            'end_time'         => 'required|date_format:H:i|after:start_time',
            'title'            => 'required|string|max:255',
            'description'      => 'required|string|min:10',
            'location_tag'     => 'nullable|string|max:150',
            'photo_file'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'selfie_data'      => 'nullable|string', // Base64 dataURL dari tangkapan webcam
            'capture_method'   => 'required|in:camera_selfie,file_upload',
        ], [
            'category_id.required'   => 'Pilih kategori kegiatan kedinasan.',
            'activity_date.required' => 'Pilih tanggal pelaksanaan kegiatan.',
            'activity_date.before_or_equal' => 'Tanggal kegiatan tidak boleh di masa depan.',
            'start_time.required'    => 'Waktu mulai kegiatan wajib diisi.',
            'end_time.required'      => 'Waktu selesai kegiatan wajib diisi.',
            'end_time.after'         => 'Waktu selesai harus lebih akhir dari waktu mulai.',
            'title.required'         => 'Judul kegiatan wajib diisi.',
            'description.required'   => 'Uraian rincian kegiatan & capaian hasil wajib diisi.',
            'description.min'        => 'Uraian kegiatan minimal 10 karakter.',
        ]);

        // Hitung durasi kegiatan dalam menit
        $startTime = Carbon::createFromFormat('H:i', $validated['start_time']);
        $endTime = Carbon::createFromFormat('H:i', $validated['end_time']);
        $durationMinutes = $endTime->diffInMinutes($startTime);

        // Pengolahan Bukti Foto (Upload Berkas atau Kamera Selfie Base64)
        $photoPath = null;
        if ($validated['capture_method'] === 'camera_selfie' && !empty($validated['selfie_data'])) {
            // Simpan gambar base64 ke storage
            $imageParts = explode(';base64,', $validated['selfie_data']);
            if (count($imageParts) === 2) {
                $imageDecoded = base64_decode($imageParts[1]);
                $filename = 'selfie_' . Auth::id() . '_' . date('Ymd_His') . '_' . Str::random(6) . '.jpg';
                Storage::disk('public')->put('performance_evidences/' . $filename, $imageDecoded);
                $photoPath = 'performance_evidences/' . $filename;
            }
        } elseif ($request->hasFile('photo_file')) {
            $photoPath = $request->file('photo_file')->store('performance_evidences', 'public');
        }

        if (!$photoPath) {
            return back()->withInput()->with('error', 'Bukti foto selfie atau foto kegiatan wajib disertakan.');
        }

        $performance = GtkPerformance::create([
            'user_id'          => Auth::id(),
            'category_id'      => $validated['category_id'],
            'activity_date'    => $validated['activity_date'],
            'start_time'       => $validated['start_time'],
            'end_time'         => $validated['end_time'],
            'duration_minutes' => $durationMinutes,
            'title'            => $validated['title'],
            'description'      => $validated['description'],
            'photo_evidence'   => $photoPath,
            'capture_method'   => $validated['capture_method'],
            'location_tag'     => $validated['location_tag'] ?? null,
            'status'           => 'pending',
        ]);

        ActivityLog::record(
            'SUBMIT_PERFORMANCE_JOURNAL',
            'E-Kinerja GTK',
            "Guru " . Auth::user()->name . " mengajukan laporan kinerja: {$performance->title} ({$durationMinutes} menit)"
        );

        return redirect()->route('performances.index')
            ->with('success', "Laporan kinerja harian berhasil diajukan dan sedang menunggu verifikasi Kepala Sekolah!");
    }

    /**
     * Detail Laporan Kinerja & Bukti Foto
     */
    public function show(GtkPerformance $performance)
    {
        $user = Auth::user();

        // Strict Zero-IDOR: hanya pemilik laporan atau Kepala Sekolah/Admin yang boleh membuka
        if ($performance->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Anda tidak berhak melihat laporan kinerja rekan sejawat.');
        }

        $performance->load(['user.homeroomClassroom', 'category', 'approver']);

        return view('performances.show', compact('performance'));
    }

    /**
     * Form Edit Laporan (Hanya jika belum disetujui)
     */
    public function edit(GtkPerformance $performance)
    {
        abort_if($performance->user_id !== Auth::id(), 403, 'Akses ditolak.');

        if ($performance->status === 'approved') {
            return redirect()->route('performances.index')
                ->with('error', 'Laporan yang telah disahkan resmi oleh Kepala Sekolah terkunci secara permanen demi integritas arsip.');
        }

        $categories = GtkActivityCategory::active()->get();

        return view('performances.edit', compact('performance', 'categories'));
    }

    /**
     * Perbarui Laporan Kinerja
     */
    public function update(Request $request, GtkPerformance $performance)
    {
        abort_if($performance->user_id !== Auth::id(), 403, 'Akses ditolak.');

        if ($performance->status === 'approved') {
            return redirect()->route('performances.index')
                ->with('error', 'Laporan yang telah disahkan resmi tidak dapat diubah.');
        }

        $validated = $request->validate([
            'category_id'      => 'required|exists:gtk_activity_categories,id',
            'activity_date'    => 'required|date|before_or_equal:today',
            'start_time'       => 'required|date_format:H:i',
            'end_time'         => 'required|date_format:H:i|after:start_time',
            'title'            => 'required|string|max:255',
            'description'      => 'required|string|min:10',
            'location_tag'     => 'nullable|string|max:150',
            'photo_file'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'selfie_data'      => 'nullable|string',
            'capture_method'   => 'required|in:camera_selfie,file_upload',
        ]);

        $startTime = Carbon::createFromFormat('H:i', $validated['start_time']);
        $endTime = Carbon::createFromFormat('H:i', $validated['end_time']);
        $durationMinutes = $endTime->diffInMinutes($startTime);

        $photoPath = $performance->photo_evidence;

        if ($validated['capture_method'] === 'camera_selfie' && !empty($validated['selfie_data'])) {
            $imageParts = explode(';base64,', $validated['selfie_data']);
            if (count($imageParts) === 2) {
                // Hapus foto lama jika ada
                if ($performance->photo_evidence && Storage::disk('public')->exists($performance->photo_evidence)) {
                    Storage::disk('public')->delete($performance->photo_evidence);
                }
                $imageDecoded = base64_decode($imageParts[1]);
                $filename = 'selfie_' . Auth::id() . '_' . date('Ymd_His') . '_' . Str::random(6) . '.jpg';
                Storage::disk('public')->put('performance_evidences/' . $filename, $imageDecoded);
                $photoPath = 'performance_evidences/' . $filename;
            }
        } elseif ($request->hasFile('photo_file')) {
            if ($performance->photo_evidence && Storage::disk('public')->exists($performance->photo_evidence)) {
                Storage::disk('public')->delete($performance->photo_evidence);
            }
            $photoPath = $request->file('photo_file')->store('performance_evidences', 'public');
        }

        $performance->update([
            'category_id'      => $validated['category_id'],
            'activity_date'    => $validated['activity_date'],
            'start_time'       => $validated['start_time'],
            'end_time'         => $validated['end_time'],
            'duration_minutes' => $durationMinutes,
            'title'            => $validated['title'],
            'description'      => $validated['description'],
            'photo_evidence'   => $photoPath,
            'capture_method'   => $validated['capture_method'],
            'location_tag'     => $validated['location_tag'] ?? null,
            'status'           => 'pending', // Reset ke pending jika sebelumnya ditolak
            'approval_notes'   => null,
        ]);

        ActivityLog::record(
            'UPDATE_PERFORMANCE_JOURNAL',
            'E-Kinerja GTK',
            "Memperbarui laporan kinerja: {$performance->title}"
        );

        return redirect()->route('performances.index')
            ->with('success', 'Laporan kinerja harian berhasil diperbarui dan diajukan ulang ke Kepala Sekolah!');
    }

    /**
     * Hapus Laporan Kinerja (Hanya jika belum disetujui)
     */
    public function destroy(GtkPerformance $performance)
    {
        abort_if($performance->user_id !== Auth::id(), 403, 'Akses ditolak.');

        if ($performance->status === 'approved') {
            return back()->with('error', 'Laporan yang telah disahkan resmi oleh Kepala Sekolah tidak dapat dihapus.');
        }

        if ($performance->photo_evidence && Storage::disk('public')->exists($performance->photo_evidence)) {
            Storage::disk('public')->delete($performance->photo_evidence);
        }

        $title = $performance->title;
        $performance->delete();

        ActivityLog::record(
            'DELETE_PERFORMANCE_JOURNAL',
            'E-Kinerja GTK',
            "Menghapus laporan kinerja: {$title}"
        );

        return back()->with('success', "Laporan kinerja '{$title}' berhasil dihapus.");
    }

    /**
     * =========================================================================
     * 2. FITUR ROLE ADMIN (KEPALA SEKOLAH) - APPROVAL TUNGGAL & MONITORING
     * =========================================================================
     */

    /**
     * Dasbor Verifikasi Kinerja Seluruh GTK (Khusus Kepala Sekolah / Admin)
     */
    public function adminVerification(Request $request)
    {
        abort_if(!Auth::user()->isAdmin(), 403, 'Hanya Kepala Sekolah (Super Admin) yang berhak mengakses dasbor verifikasi kinerja.');

        $filters = [
            'user_id'     => $request->input('user_id', 'all'),
            'category_id' => $request->input('category_id', 'all'),
            'status'      => $request->input('status', 'all'),
            'month'       => $request->input('month', Carbon::now('Asia/Jakarta')->format('Y-m')),
            'search'      => $request->input('search'),
        ];

        $query = GtkPerformance::with(['user.homeroomClassroom', 'category', 'approver'])
            ->filter($filters)
            ->orderBy('activity_date', 'desc')
            ->orderBy('start_time', 'desc');

        $performances = $query->paginate(20)->withQueryString();

        // Statistik Keseluruhan Sekolah Bulan Terpilih
        $monthQuery = GtkPerformance::whereMonth('activity_date', Carbon::parse($filters['month'])->month)
            ->whereYear('activity_date', Carbon::parse($filters['month'])->year);

        $totalMinutes = (clone $monthQuery)->where('status', 'approved')->sum('duration_minutes');
        $totalHours = round($totalMinutes / 60, 1);

        $stats = [
            'total'          => (clone $monthQuery)->count(),
            'pending'        => (clone $monthQuery)->where('status', 'pending')->count(),
            'approved'       => (clone $monthQuery)->where('status', 'approved')->count(),
            'rejected'       => (clone $monthQuery)->where('status', 'rejected')->count(),
            'approved_hours' => $totalHours,
        ];

        $categories = GtkActivityCategory::active()->get();
        $teachers = User::whereIn('role', ['guru/walikelas', 'operator'])->orderBy('name')->get();

        return view('performances.admin_verification', compact('performances', 'stats', 'filters', 'categories', 'teachers'));
    }

    /**
     * Setujui (Approve) Laporan Kinerja Guru
     */
    public function approve(Request $request, GtkPerformance $performance)
    {
        abort_if(!Auth::user()->isAdmin(), 403, 'Akses ditolak.');

        $performance->update([
            'status'         => 'approved',
            'approved_by'    => Auth::id(),
            'approved_at'    => now(),
            'approval_notes' => $request->input('notes', 'Disahkan resmi oleh Kepala UPTD SDN Kebonagung'),
        ]);

        ActivityLog::record(
            'APPROVE_PERFORMANCE_JOURNAL',
            'Verifikasi E-Kinerja',
            "Kepala Sekolah mengesahkan kinerja {$performance->user->name}: {$performance->title}"
        );

        return back()->with('success', "Laporan kinerja {$performance->user->name} berhasil disahkan resmi!");
    }

    /**
     * Tolak / Minta Revisi Laporan Kinerja Guru
     */
    public function reject(Request $request, GtkPerformance $performance)
    {
        abort_if(!Auth::user()->isAdmin(), 403, 'Akses ditolak.');

        $validated = $request->validate([
            'notes' => 'required|string|min:5|max:500',
        ], [
            'notes.required' => 'Wajib menyertakan alasan penolakan / instruksi revisi.',
            'notes.min'      => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $performance->update([
            'status'         => 'rejected',
            'approved_by'    => Auth::id(),
            'approved_at'    => now(),
            'approval_notes' => $validated['notes'],
        ]);

        ActivityLog::record(
            'REJECT_PERFORMANCE_JOURNAL',
            'Verifikasi E-Kinerja',
            "Kepala Sekolah menolak laporan kinerja {$performance->user->name} -> Alasan: {$validated['notes']}"
        );

        return back()->with('info', "Laporan kinerja {$performance->user->name} ditolak. Catatan perbaikan telah dikirim ke akun guru bersangkutan.");
    }

    /**
     * Setujui Massal (Bulk Approve)
     */
    public function bulkApprove(Request $request)
    {
        abort_if(!Auth::user()->isAdmin(), 403, 'Akses ditolak.');

        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'Pilih minimal satu laporan kinerja untuk disetujui massal.');
        }

        $count = GtkPerformance::whereIn('id', $ids)
            ->where('status', 'pending')
            ->update([
                'status'         => 'approved',
                'approved_by'    => Auth::id(),
                'approved_at'    => now(),
                'approval_notes' => 'Disahkan resmi secara massal oleh Kepala Sekolah',
            ]);

        ActivityLog::record(
            'BULK_APPROVE_PERFORMANCE_JOURNAL',
            'Verifikasi E-Kinerja',
            "Kepala Sekolah mengesahkan {$count} laporan kinerja GTK secara massal"
        );

        return back()->with('success', "Sebanyak {$count} laporan kinerja berhasil disahkan resmi sekaligus!");
    }

    /**
     * =========================================================================
     * 3. EKSPOR REKAPITULASI JURNAL KINERJA RESMI (PDF & EXCEL)
     * =========================================================================
     */

    public function exportPdf(Request $request)
    {
        $user = Auth::user();

        $filters = [
            'user_id'     => $user->isAdmin() ? $request->input('user_id', 'all') : $user->id,
            'category_id' => $request->input('category_id', 'all'),
            'status'      => $request->input('status', 'approved'),
            'month'       => $request->input('month', Carbon::now('Asia/Jakarta')->format('Y-m')),
            'search'      => $request->input('search'),
        ];

        $performances = GtkPerformance::with(['user.homeroomClassroom', 'category', 'approver'])
            ->filter($filters)
            ->orderBy('activity_date')
            ->orderBy('start_time')
            ->get();

        $selectedTeacher = ($filters['user_id'] !== 'all') ? User::find($filters['user_id']) : null;
        $monthLabel = Carbon::parse($filters['month'])->translatedFormat('F Y');

        $totalMinutes = $performances->sum('duration_minutes');
        $totalHours = round($totalMinutes / 60, 1);

        return ExportService::pdf(
            'Jurnal_Kinerja_GTK_' . ($selectedTeacher ? Str::slug($selectedTeacher->name) . '_' : '') . date('Ymd_His'),
            'exports.performances_pdf',
            compact('performances', 'selectedTeacher', 'monthLabel', 'totalMinutes', 'totalHours', 'filters'),
            'landscape'
        );
    }

    public function exportExcel(Request $request)
    {
        $user = Auth::user();

        $filters = [
            'user_id'     => $user->isAdmin() ? $request->input('user_id', 'all') : $user->id,
            'category_id' => $request->input('category_id', 'all'),
            'status'      => $request->input('status', 'approved'),
            'month'       => $request->input('month', Carbon::now('Asia/Jakarta')->format('Y-m')),
            'search'      => $request->input('search'),
        ];

        $performances = GtkPerformance::with(['user.homeroomClassroom', 'category', 'approver'])
            ->filter($filters)
            ->orderBy('activity_date')
            ->orderBy('start_time')
            ->get();

        $selectedTeacher = ($filters['user_id'] !== 'all') ? User::find($filters['user_id']) : null;
        $monthLabel = Carbon::parse($filters['month'])->translatedFormat('F Y');

        $headers = [
            'no'          => 'No',
            'date'        => 'Tanggal Kegiatan',
            'time'        => 'Waktu (WIB)',
            'duration'    => 'Durasi (Menit)',
            'teacher'     => 'Nama Guru / Pegawai',
            'nip'         => 'NIP / ID',
            'category'    => 'Kategori Kegiatan',
            'title'       => 'Judul / Pokok Kegiatan',
            'description' => 'Uraian Capaian Hasil Kegiatan',
            'location'    => 'Lokasi Kegiatan',
            'status'      => 'Status Approval',
            'approver'    => 'Pengesah (Kepsek)',
        ];

        $rows = [];
        foreach ($performances as $idx => $perf) {
            $rows[] = [
                'no'          => $idx + 1,
                'date'        => $perf->activity_date->translatedFormat('d/m/Y'),
                'time'        => substr($perf->start_time, 0, 5) . ' - ' . substr($perf->end_time, 0, 5),
                'duration'    => $perf->duration_minutes,
                'teacher'     => $perf->user?->name ?? '-',
                'nip'         => $perf->user?->nip_nuptk ?? '-',
                'category'    => $perf->category?->name ?? '-',
                'title'       => $perf->title,
                'description' => $perf->description,
                'location'    => $perf->location_tag ?? 'Lingkungan Sekolah',
                'status'      => strtoupper($perf->status),
                'approver'    => $perf->approver?->name ?? 'Wahyu Agung Setiyawan, S.Pd.',
            ];
        }

        return ExportService::excel(
            'Rekap_Kinerja_GTK_' . ($selectedTeacher ? Str::slug($selectedTeacher->name) . '_' : '') . date('Ymd_His'),
            'Laporan Rekapitulasi Jurnal Kinerja Harian GTK',
            'Periode: ' . $monthLabel . ' • UPTD SDN Kebonagung',
            $headers,
            $rows
        );
    }
}
