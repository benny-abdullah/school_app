<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\SchoolComplaint;
use App\Models\Student;
use App\Services\ExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SchoolComplaintController extends Controller
{
    /**
     * =========================================================================
     * BAGIAN 1: RUANG KERJA PENGADUAN EKSKLUSIF KEPALA SEKOLAH (SUPER ADMIN)
     * Guru dan Operator 100% Dilarang Mengakses (Strict Need-to-Know)
     * =========================================================================
     */

    /**
     * Direktori Seluruh Pengaduan & Aspirasi Masuk (Hanya Kepala Sekolah)
     */
    public function indexAdmin(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Akses Ditolak: Modul ini memiliki tingkat kerahasiaan tertinggi dan hanya dapat diakses oleh Kepala Sekolah.');
        }

        $selectedCategory = $request->get('category', 'all');
        $selectedStatus = $request->get('status', 'all');
        $search = $request->get('search', '');

        $filters = [
            'category' => $selectedCategory,
            'status'   => $selectedStatus,
            'search'   => $search,
        ];

        $complaints = SchoolComplaint::with(['parentUser', 'student.classroom', 'handler'])
            ->filter($filters)
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'            => SchoolComplaint::count(),
            'pending'          => SchoolComplaint::where('status', 'pending')->count(),
            'in_investigation' => SchoolComplaint::where('status', 'in_investigation')->count(),
            'resolved'         => SchoolComplaint::where('status', 'resolved')->count(),
            'rejected'         => SchoolComplaint::where('status', 'rejected')->count(),
        ];

        return view('admin.complaints.index', compact(
            'complaints',
            'stats',
            'selectedCategory',
            'selectedStatus',
            'search',
            'user'
        ));
    }

    /**
     * Detail Pengaduan & Lembar Penanganan Kepala Sekolah
     */
    public function showAdmin(SchoolComplaint $complaint)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Akses Ditolak.');
        }

        $complaint->load(['parentUser', 'student.classroom', 'handler']);
        return view('admin.complaints.show', compact('complaint'));
    }

    /**
     * Input Hasil Tindak Lanjut & Bukti Dukung Penyelesaian Kasus oleh Kepala Sekolah
     */
    public function updateStatus(Request $request, SchoolComplaint $complaint)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Akses Ditolak.');
        }

        $validated = $request->validate([
            'status'              => 'required|in:in_investigation,resolved,rejected',
            'investigation_notes' => 'nullable|string|max:2000',
            'action_taken'        => 'nullable|string|max:2000',
            'follow_up_evidence'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'status.required' => 'Status tindak lanjut wajib dipilih.',
        ]);

        if ($request->hasFile('follow_up_evidence')) {
            if ($complaint->follow_up_evidence && Storage::disk('public')->exists($complaint->follow_up_evidence)) {
                Storage::disk('public')->delete($complaint->follow_up_evidence);
            }
            $complaint->follow_up_evidence = $request->file('follow_up_evidence')->store('complaints_evidence', 'public');
        }

        $complaint->status = $validated['status'];
        $complaint->investigation_notes = $validated['investigation_notes'] ?? $complaint->investigation_notes;
        $complaint->action_taken = $validated['action_taken'] ?? $complaint->action_taken;
        $complaint->handled_by = $user->id;

        if (in_array($validated['status'], ['resolved', 'rejected'])) {
            $complaint->resolved_at = Carbon::now('Asia/Jakarta');
        }

        $complaint->save();

        ActivityLog::record(
            'TINDAK_LANJUT_PENGADUAN',
            'Pusat Pengaduan',
            "Kepala Sekolah memperbarui status tiket {$complaint->ticket_number} menjadi: {$complaint->status_badge['label']}"
        );

        return back()->with('success', "Status dan hasil tindak lanjut tiket pengaduan {$complaint->ticket_number} berhasil diperbarui.");
    }

    /**
     * Ekspor Rekap Pengaduan ke Format Excel (.xlsx)
     */
    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Akses Ditolak.');
        }

        $complaints = SchoolComplaint::with(['parentUser', 'student.classroom', 'handler'])
            ->orderBy('created_at', 'desc')
            ->get();

        $headers = [
            'no'             => 'No',
            'ticket'         => 'Nomor Tiket',
            'date'           => 'Tanggal Masuk',
            'parent_name'    => 'Nama Pelapor',
            'student_name'   => 'Siswa Terkait',
            'class'          => 'Kelas',
            'category'       => 'Kategori',
            'title'          => 'Judul Aduan',
            'status'         => 'Status Penanganan',
            'action_taken'   => 'Tindakan Nyata Kepsek',
            'resolved_at'    => 'Waktu Selesai',
        ];

        $rows = $complaints->map(function ($c, $idx) {
            return [
                'no'           => $idx + 1,
                'ticket'       => $c->ticket_number,
                'date'         => $c->created_at->format('d/m/Y H:i'),
                'parent_name'  => $c->is_anonymous ? 'Rahasia / Anonim' : ($c->parentUser?->name ?? 'Wali Murid'),
                'student_name' => $c->is_anonymous ? 'Dirahasiakan' : ($c->student?->name ?? '-'),
                'class'        => $c->student?->classroom?->name ?? '-',
                'category'     => $c->category_label,
                'title'        => $c->title,
                'status'       => $c->status_badge['label'],
                'action_taken' => $c->action_taken ?? 'Dalam proses telaah',
                'resolved_at'  => $c->resolved_at ? $c->resolved_at->format('d/m/Y H:i') : '-',
            ];
        })->toArray();

        ActivityLog::record('EXPORT_EXCEL', 'Pusat Pengaduan', 'Mengunduh rekap pengaduan format Excel');

        return ExportService::excel(
            'Rekapitulasi_Pengaduan_Aspirasi_SDN_Kebonagung_' . date('Ymd_His'),
            $headers,
            $rows
        );
    }

    /**
     * Ekspor Dokumen Resmi Rekap Pengaduan ke PDF Kop Surat
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Akses Ditolak.');
        }

        $complaints = SchoolComplaint::with(['parentUser', 'student.classroom', 'handler'])
            ->orderBy('created_at', 'desc')
            ->get();

        $kepsek = ExportService::getKepalaSekolah();

        ActivityLog::record('EXPORT_PDF', 'Pusat Pengaduan', 'Mengunduh laporan rekapitulasi pengaduan format PDF');

        return ExportService::pdf(
            'Laporan_Pengaduan_Masyarakat_SDN_Kebonagung_' . date('Ymd_His'),
            'exports.complaints_pdf',
            compact('complaints', 'kepsek'),
            'landscape'
        );
    }

    /**
     * =========================================================================
     * BAGIAN 2: PORTAL ORANG TUA / WALI MURID (STRICT ZERO-IDOR)
     * Orang tua HANYA bisa mengakses aduan milik dirinya sendiri
     * =========================================================================
     */

    /**
     * Riwayat Pengaduan Saya (Portal Orang Tua)
     */
    public function indexOrtu()
    {
        $user = Auth::user();
        if (!$user->isOrangTua()) {
            abort(403, 'Akses Ditolak: Hanya akun orang tua yang berhak mengakses menu ini.');
        }

        $complaints = SchoolComplaint::where('parent_user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('ortu.complaints.index', compact('complaints', 'user'));
    }

    /**
     * Formulir Pengajuan Aduan / Aspirasi Baru oleh Orang Tua
     */
    public function createOrtu()
    {
        $user = Auth::user();
        if (!$user->isOrangTua()) {
            abort(403, 'Akses Ditolak.');
        }

        $studentNisn = $user->nisn ?? ($user->additional_info['student_nisn'] ?? $user->username);
        $student = Student::with('classroom')->where('nisn', $studentNisn)->first();

        return view('ortu.complaints.create', compact('user', 'student'));
    }

    /**
     * Simpan Pengaduan Baru dari Orang Tua
     */
    public function storeOrtu(Request $request)
    {
        $user = Auth::user();
        if (!$user->isOrangTua()) {
            abort(403, 'Akses Ditolak.');
        }

        $validated = $request->validate([
            'category'          => 'required|in:bullying_kekerasan,sarana_prasarana,layanan_akademik,tata_tertib,lainnya',
            'title'             => 'required|string|min:5|max:255',
            'description'       => 'required|string|min:15|max:3000',
            'incident_date'     => 'nullable|date',
            'incident_location' => 'nullable|string|max:150',
            'is_anonymous'      => 'nullable|boolean',
            'attachment_photo'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'category.required'    => 'Silakan pilih kategori pengaduan.',
            'title.required'       => 'Judul atau topik pengaduan wajib diisi.',
            'description.required' => 'Uraian kronologi kejadian wajib diisi minimal 15 karakter.',
        ]);

        $photoPath = null;
        if ($request->hasFile('attachment_photo')) {
            $photoPath = $request->file('attachment_photo')->store('complaints_attachments', 'public');
        }

        $studentNisn = $user->nisn ?? ($user->additional_info['student_nisn'] ?? $user->username);
        $student = Student::where('nisn', $studentNisn)->first();

        $complaint = new SchoolComplaint();
        $complaint->ticket_number = SchoolComplaint::generateTicketNumber();
        $complaint->parent_user_id = $user->id;
        $complaint->student_id = $student?->id;
        $complaint->category = $validated['category'];
        $complaint->title = $validated['title'];
        $complaint->description = $validated['description'];
        $complaint->incident_date = $validated['incident_date'] ?? null;
        $complaint->incident_location = $validated['incident_location'] ?? null;
        $complaint->is_anonymous = $request->boolean('is_anonymous');
        $complaint->attachment_photo = $photoPath;
        $complaint->status = 'pending';
        $complaint->save();

        ActivityLog::record(
            'KIRIM_PENGADUAN',
            'Kanal Pengaduan',
            "Wali Murid ({$user->name}) mengirimkan pengaduan [Tiket: {$complaint->ticket_number}] Kategori: {$complaint->category_label}"
        );

        return redirect()->route('ortu.complaints.show', $complaint->id)
            ->with('success', "Aduan Anda berhasil terkirim dengan Nomor Tiket {$complaint->ticket_number}. Laporan ini bersifat rahasia dan diteruskan langsung ke meja Kepala Sekolah.");
    }

    /**
     * Lihat Rincian & Pantauan Tindak Lanjut Tiket Pengaduan (Strict Zero-IDOR)
     */
    public function showOrtu(SchoolComplaint $complaint)
    {
        $user = Auth::user();
        if (!$user->isOrangTua()) {
            abort(403, 'Akses Ditolak.');
        }

        // Strict Zero-IDOR: Orang tua dilarang keras membuka tiket milik orang tua lain
        if ($complaint->parent_user_id !== $user->id) {
            abort(403, 'Akses Ditolak: Anda hanya berhak meninjau tiket pengaduan yang Anda ajukan sendiri.');
        }

        $complaint->load(['student.classroom', 'handler']);
        return view('ortu.complaints.show', compact('complaint', 'user'));
    }
}
