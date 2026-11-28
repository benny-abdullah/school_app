<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Classroom;
use App\Models\DisciplineRule;
use App\Models\DisciplineViolation;
use App\Models\Student;
use App\Services\ExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DisciplineViolationController extends Controller
{
    /**
     * Tampilkan Direktori Rekapitulasi Pelanggaran Kedisiplinan Siswa
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();

        $filters = [
            'search'       => $request->get('search'),
            'classroom_id' => $request->get('classroom_id', 'all'),
            'status'       => $request->get('status', 'all'),
            'category'     => $request->get('category', 'all'),
        ];

        // Jika Guru bukan admin/operator, default filter ke kelas asuhannya jika ada
        if ($user->isGuru() && $filters['classroom_id'] === 'all' && $user->homeroomClassroom) {
            $filters['classroom_id'] = (string) $user->homeroomClassroom->id;
        }

        $query = DisciplineViolation::with(['student.classroom', 'rule', 'reporter', 'approver'])
            ->filter($filters)
            ->orderBy('incident_date', 'desc')
            ->orderBy('id', 'desc');

        $violations = $query->paginate(15)->withQueryString();

        $stats = [
            'total'    => DisciplineViolation::count(),
            'pending'  => DisciplineViolation::where('approval_status', 'pending')->count(),
            'approved' => DisciplineViolation::where('approval_status', 'approved')->count(),
            'rejected' => DisciplineViolation::where('approval_status', 'rejected')->count(),
        ];

        return view('violations.index', compact('violations', 'classrooms', 'filters', 'stats', 'user'));
    }

    /**
     * Tampilkan Form Pencatatan Pelanggaran Siswa Baru
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();

        $selectedStudentId = $request->get('student_id');
        $selectedStudent = $selectedStudentId ? Student::with('classroom')->find($selectedStudentId) : null;

        // Aturan tatib aktif dikelompokkan per kategori
        $rules = DisciplineRule::active()->orderBy('category')->orderBy('points_deduction')->get();

        // Siswa aktif untuk dropdown pemilihan cepat
        $students = Student::active()->with('classroom')->orderBy('name')->get();

        return view('violations.create', compact('classrooms', 'rules', 'students', 'selectedStudent', 'user'));
    }

    /**
     * Simpan Laporan Pelanggaran Siswa
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'student_id'         => 'required|exists:students,id',
            'discipline_rule_id' => 'required|exists:discipline_rules,id',
            'incident_date'      => 'required|date',
            'incident_time'      => 'nullable|string',
            'location'           => 'nullable|string|max:100',
            'description'        => 'required|string',
            'evidence_photo'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'action_taken'       => 'nullable|string|max:255',
        ], [
            'student_id.required'         => 'Peserta didik wajib dipilih.',
            'discipline_rule_id.required' => 'Jenis aturan pelanggaran wajib dipilih.',
            'incident_date.required'      => 'Tanggal kejadian wajib diisi.',
            'description.required'        => 'Kronologi catatan kejadian wajib diisi.',
            'evidence_photo.image'        => 'Berkas bukti harus berupa gambar.',
        ]);

        $rule = DisciplineRule::findOrFail($validated['discipline_rule_id']);
        $student = Student::findOrFail($validated['student_id']);

        if ($request->hasFile('evidence_photo')) {
            $validated['evidence_photo'] = $request->file('evidence_photo')->store('violations', 'public');
        }

        $validated['reporter_id'] = $user->id;
        $validated['points_deducted'] = $rule->points_deduction;

        // Jika yang input adalah Kepala Sekolah (Admin), bisa langsung Approved
        if ($user->isAdmin() && $request->has('auto_approve')) {
            $validated['approval_status'] = 'approved';
            $validated['approved_by'] = $user->id;
            $validated['approved_at'] = Carbon::now();
            $validated['approval_notes'] = 'Disetujui langsung oleh Kepala Sekolah.';

            // Potong saldo poin tatib siswa
            $student->decrement('point_balance', $rule->points_deduction);
        } else {
            // Status awal pending, menunggu review & approval Kepala Sekolah
            $validated['approval_status'] = 'pending';
        }

        $violation = DisciplineViolation::create($validated);

        ActivityLog::record(
            'RECORD_VIOLATION',
            'Kedisiplinan',
            "Mencatat pelanggaran kesiswaan: {$student->name} ({$rule->code} - {$rule->name}) oleh {$user->name} [Status: {$violation->approval_status}]"
        );

        $msg = ($violation->approval_status === 'approved')
            ? "Pelanggaran ananda {$student->name} berhasil dicatat & disetujui. Poin tatib berkurang -{$rule->points_deduction} Pt."
            : "Laporan pelanggaran ananda {$student->name} berhasil dicatat dan menunggu verifikasi (approval) Kepala Sekolah.";

        return redirect()->route('violations.index')->with('success', $msg);
    }

    /**
     * Wewenang Khusus Kepala Sekolah (Admin): Setujui (Approve) Pelanggaran
     */
    public function approve(Request $request, DisciplineViolation $violation)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Hanya Kepala Sekolah yang memiliki wewenang untuk menyetujui laporan pelanggaran.');
        }

        if ($violation->approval_status === 'approved') {
            return back()->with('info', 'Laporan pelanggaran ini sudah berstatus disetujui sebelumnya.');
        }

        $student = $violation->student;

        // Potong saldo poin tatib siswa
        $student->decrement('point_balance', $violation->points_deducted);

        $violation->update([
            'approval_status' => 'approved',
            'approved_by'     => $user->id,
            'approved_at'     => Carbon::now(),
            'approval_notes'  => $request->input('approval_notes', 'Disetujui oleh Kepala Sekolah.'),
        ]);

        ActivityLog::record(
            'APPROVE_VIOLATION',
            'Kedisiplinan',
            "Kepala Sekolah ({$user->name}) menyetujui pelanggaran siswa: {$student->name} (-{$violation->points_deducted} Pt, Sisa Saldo: {$student->point_balance} Pt)"
        );

        return redirect()->route('violations.index')
            ->with('success', "Pelanggaran ananda {$student->name} telah disetujui. Saldo poin berkurang -{$violation->points_deducted} Pt (Sisa: {$student->point_balance} Pt).");
    }

    /**
     * Wewenang Khusus Kepala Sekolah (Admin): Tolak (Reject) Pelanggaran
     */
    public function reject(Request $request, DisciplineViolation $violation)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Hanya Kepala Sekolah yang memiliki wewenang untuk menolak laporan pelanggaran.');
        }

        $student = $violation->student;

        // Jika sebelumnya sudah pernah approved, kembalikan poin siswa
        if ($violation->approval_status === 'approved') {
            $student->increment('point_balance', $violation->points_deducted);
        }

        $violation->update([
            'approval_status' => 'rejected',
            'approved_by'     => $user->id,
            'approved_at'     => Carbon::now(),
            'approval_notes'  => $request->input('approval_notes', 'Ditolak / tidak terbukti setelah peninjauan Kepala Sekolah.'),
        ]);

        ActivityLog::record(
            'REJECT_VIOLATION',
            'Kedisiplinan',
            "Kepala Sekolah ({$user->name}) menolak laporan pelanggaran siswa: {$student->name}"
        );

        return redirect()->route('violations.index')
            ->with('info', "Laporan pelanggaran ananda {$student->name} telah ditolak. Saldo poin siswa tidak dipotong.");
    }

    /**
     * Hapus Catatan Pelanggaran
     */
    public function destroy(DisciplineViolation $violation)
    {
        $user = Auth::user();

        // Hanya Admin atau pelapor yang bersangkutan jika status masih pending
        if (!$user->isAdmin() && !($violation->reporter_id === $user->id && $violation->approval_status === 'pending')) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus rekaman pelanggaran ini.');
        }

        $student = $violation->student;

        // Jika pernah approved, kembalikan saldo poin siswa
        if ($violation->approval_status === 'approved') {
            $student->increment('point_balance', $violation->points_deducted);
        }

        if ($violation->evidence_photo && Storage::disk('public')->exists($violation->evidence_photo)) {
            Storage::disk('public')->delete($violation->evidence_photo);
        }

        $violation->delete();

        ActivityLog::record(
            'DELETE_VIOLATION',
            'Kedisiplinan',
            "Menghapus rekaman pelanggaran siswa: {$student->name} (Poin dikembalikan jika sebelumnya terpotong)"
        );

        return redirect()->route('violations.index')
            ->with('info', "Rekaman pelanggaran ananda {$student->name} berhasil dihapus.");
    }

    /**
     * Cetak Surat Panggilan Orang Tua / Surat Peringatan (SP) Format PDF
     */
    public function exportSpPdf(DisciplineViolation $violation)
    {
        $student = $violation->student->load('classroom');
        $rule = $violation->rule;
        $classroom = $student->classroom;

        // Tentukan tingkat SP berdasarkan sisa saldo poin
        $spLevel = match (true) {
            $student->point_balance <= 25 => 'Surat Panggilan Orang Tua (SP-3)',
            $student->point_balance <= 50 => 'Surat Peringatan 2 (SP-2)',
            default                       => 'Surat Peringatan 1 (SP-1)',
        };

        ActivityLog::record(
            'PRINT_SP',
            'Kedisiplinan',
            "Mencetak {$spLevel} untuk wali murid dari {$student->name} (NISN: {$student->nisn})"
        );

        return ExportService::pdf(
            "Surat_Panggilan_{$student->nisn}_" . date('Ymd_His'),
            'exports.sp_letter_pdf',
            compact('violation', 'student', 'rule', 'classroom', 'spLevel'),
            'portrait'
        );
    }
}
