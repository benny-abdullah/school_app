<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\StudentMerit;
use App\Services\ExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentMeritController extends Controller
{
    /**
     * Direktori Prestasi Kesiswaan (Multi-Role)
     * - Admin & Operator: Melihat seluruh prestasi sekolah (1A - 6E) + Kontrol CRUD + Approval
     * - Guru / Wali Kelas: Melihat data prestasi murid di rombel binaannya saja (Read-Only)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $selectedCategory = $request->get('category', 'all');
        $selectedLevel = $request->get('level', 'all');
        $selectedStatus = $request->get('status', 'all');
        $selectedClassroom = $request->get('classroom_id', 'all');
        $search = $request->get('search', '');

        $filters = [
            'category'     => $selectedCategory,
            'level'        => $selectedLevel,
            'status'       => $selectedStatus,
            'classroom_id' => $selectedClassroom,
            'search'       => $search,
        ];

        // Jika Guru / Wali Kelas: Paksa hanya melihat murid di rombel binaannya saja
        if ($user->isGuru()) {
            $classroom = $user->homeroomClassroom 
                ?? (isset($user->additional_info['classroom']) ? Classroom::where('code', $user->additional_info['classroom'])->first() : null);
            $filters['classroom_id'] = $classroom?->id ?? 'none';
        }

        $merits = StudentMerit::with(['student.classroom', 'reporter', 'approver'])
            ->filter($filters)
            ->orderBy('award_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();

        // Statistik Prestasi
        $baseQuery = StudentMerit::query();
        if ($user->isGuru()) {
            $baseQuery->whereHas('student', fn($q) => $q->where('classroom_id', $filters['classroom_id']));
        }

        $stats = [
            'total'    => (clone $baseQuery)->count(),
            'pending'  => (clone $baseQuery)->where('approval_status', 'pending')->count(),
            'approved' => (clone $baseQuery)->where('approval_status', 'approved')->count(),
            'points'   => (clone $baseQuery)->where('approval_status', 'approved')->sum('points_reward'),
        ];

        return view('merits.index', compact(
            'merits',
            'classrooms',
            'stats',
            'selectedCategory',
            'selectedLevel',
            'selectedStatus',
            'selectedClassroom',
            'search',
            'user'
        ));
    }

    /**
     * Formulir Catat Prestasi Baru (Hanya Admin & Operator)
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isOperator()) {
            abort(403, 'Akses ditolak: Hanya Admin (Kepala Sekolah) dan Operator yang berhak mencatat prestasi.');
        }

        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();
        $selectedStudentId = $request->get('student_id');
        $selectedStudent = $selectedStudentId ? Student::with('classroom')->find($selectedStudentId) : null;

        return view('merits.create', compact('classrooms', 'selectedStudent'));
    }

    /**
     * Simpan Pencatatan Prestasi Baru (Admin & Operator)
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isOperator()) {
            abort(403, 'Akses ditolak: Hanya Admin dan Operator yang berhak menambah data prestasi.');
        }

        $validated = $request->validate([
            'student_id'        => 'required|exists:students,id',
            'category'          => 'required|in:akademik,non_akademik,karakter_teladan,kepramukaan_keagamaan',
            'level'             => 'required|in:sekolah,kecamatan,kota,provinsi,nasional',
            'title'             => 'required|string|max:255',
            'organizer'         => 'nullable|string|max:255',
            'award_date'        => 'required|date',
            'points_reward'     => 'required|integer|min:1|max:100',
            'certificate_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'description'       => 'nullable|string|max:1000',
            'auto_approve'      => 'nullable|boolean',
        ]);

        $photoPath = null;
        if ($request->hasFile('certificate_photo')) {
            $photoPath = $request->file('certificate_photo')->store('merits', 'public');
        }

        $student = Student::findOrFail($validated['student_id']);

        $merit = new StudentMerit();
        $merit->student_id = $student->id;
        $merit->category = $validated['category'];
        $merit->level = $validated['level'];
        $merit->title = $validated['title'];
        $merit->organizer = $validated['organizer'] ?? null;
        $merit->award_date = $validated['award_date'];
        $merit->points_reward = $validated['points_reward'];
        $merit->certificate_photo = $photoPath;
        $merit->description = $validated['description'] ?? null;
        $merit->reporter_id = $user->id;

        // Jika Kepala Sekolah (Admin) langsung menginput & memilih auto-approve
        if ($user->isAdmin() && $request->boolean('auto_approve')) {
            $merit->approval_status = 'approved';
            $merit->approved_by = $user->id;
            $merit->approved_at = Carbon::now('Asia/Jakarta');
            $merit->approval_notes = 'Disahkan langsung oleh Kepala Sekolah.';
            
            // Tambahkan saldo poin reward ke siswa
            $student->increment('point_balance', $merit->points_reward);
        } else {
            $merit->approval_status = 'pending';
        }

        $merit->save();

        ActivityLog::record(
            'CATAT_PRESTASI',
            'Prestasi Siswa',
            "Mencatat prestasi {$merit->title} ananda {$student->name} (+{$merit->points_reward} Poin) oleh {$user->name}"
        );

        return redirect()->route('merits.index')
            ->with('success', "Capaian prestasi ananda {$student->name} berhasil dicatat!" . ($merit->approval_status === 'approved' ? " Saldo poin bertambah +{$merit->points_reward}." : " Menunggu pengesahan Kepala Sekolah."));
    }

    /**
     * Tampilkan Detail Prestasi
     */
    public function show(StudentMerit $merit)
    {
        $user = Auth::user();

        // Proteksi guru: hanya boleh melihat detail jika siswa di kelasnya
        if ($user->isGuru()) {
            $classroom = $user->homeroomClassroom 
                ?? (isset($user->additional_info['classroom']) ? Classroom::where('code', $user->additional_info['classroom'])->first() : null);
            if ($merit->student->classroom_id !== $classroom?->id) {
                abort(403, 'Akses ditolak: Anda hanya berhak melihat prestasi siswa di kelas binaan Anda.');
            }
        }

        $merit->load(['student.classroom', 'reporter', 'approver']);
        return view('merits.show', compact('merit'));
    }

    /**
     * Form Edit Prestasi (Hanya Admin & Operator)
     */
    public function edit(StudentMerit $merit)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isOperator()) {
            abort(403, 'Akses ditolak: Hanya Admin dan Operator yang dapat mengubah data prestasi.');
        }

        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();
        $merit->load('student.classroom');

        return view('merits.edit', compact('merit', 'classrooms'));
    }

    /**
     * Perbarui Data Prestasi (Admin & Operator)
     */
    public function update(Request $request, StudentMerit $merit)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isOperator()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'category'          => 'required|in:akademik,non_akademik,karakter_teladan,kepramukaan_keagamaan',
            'level'             => 'required|in:sekolah,kecamatan,kota,provinsi,nasional',
            'title'             => 'required|string|max:255',
            'organizer'         => 'nullable|string|max:255',
            'award_date'        => 'required|date',
            'points_reward'     => 'required|integer|min:1|max:100',
            'certificate_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'description'       => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('certificate_photo')) {
            if ($merit->certificate_photo && Storage::disk('public')->exists($merit->certificate_photo)) {
                Storage::disk('public')->delete($merit->certificate_photo);
            }
            $merit->certificate_photo = $request->file('certificate_photo')->store('merits', 'public');
        }

        // Jika sudah pernah approved dan poin diubah, selaraskan saldo poin siswa
        if ($merit->approval_status === 'approved' && $merit->points_reward !== (int)$validated['points_reward']) {
            $diff = (int)$validated['points_reward'] - $merit->points_reward;
            $merit->student->increment('point_balance', $diff);
        }

        $merit->category = $validated['category'];
        $merit->level = $validated['level'];
        $merit->title = $validated['title'];
        $merit->organizer = $validated['organizer'] ?? null;
        $merit->award_date = $validated['award_date'];
        $merit->points_reward = $validated['points_reward'];
        $merit->description = $validated['description'] ?? null;
        $merit->save();

        ActivityLog::record(
            'UPDATE_PRESTASI',
            'Prestasi Siswa',
            "Memperbarui data prestasi {$merit->title} ananda {$merit->student->name}"
        );

        return redirect()->route('merits.index')
            ->with('success', "Data prestasi {$merit->title} berhasil diperbarui.");
    }

    /**
     * Hapus Data Prestasi (Admin & Operator)
     */
    public function destroy(StudentMerit $merit)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isOperator()) {
            abort(403, 'Akses ditolak: Hanya Admin dan Operator yang berhak menghapus data prestasi.');
        }

        $student = $merit->student;
        $title = $merit->title;

        // Jika sebelumnya disetujui, kembalikan saldo poin
        if ($merit->approval_status === 'approved') {
            $student->decrement('point_balance', $merit->points_reward);
        }

        if ($merit->certificate_photo && Storage::disk('public')->exists($merit->certificate_photo)) {
            Storage::disk('public')->delete($merit->certificate_photo);
        }

        $merit->delete();

        ActivityLog::record(
            'HAPUS_PRESTASI',
            'Prestasi Siswa',
            "Menghapus rekaman prestasi {$title} ananda {$student->name} oleh {$user->name}"
        );

        return back()->with('info', "Rekaman prestasi {$title} berhasil dihapus dari sistem.");
    }

    /**
     * Wewenang Eksklusif Kepala Sekolah (Admin): Pengesahan (Approval) Prestasi
     */
    public function approve(Request $request, StudentMerit $merit)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Akses ditolak: Hanya Kepala Sekolah (Admin) yang berhak mengesahkan prestasi siswa.');
        }

        if ($merit->approval_status === 'approved') {
            return back()->with('info', 'Prestasi ini telah disahkan sebelumnya.');
        }

        $merit->approval_status = 'approved';
        $merit->approved_by = $user->id;
        $merit->approved_at = Carbon::now('Asia/Jakarta');
        $merit->approval_notes = $request->input('notes', 'Disahkan resmi oleh Kepala Sekolah Wahyu Agung Setiyawan, S.Pd.');
        $merit->save();

        // Tambah saldo poin reward ke akun siswa
        $merit->student->increment('point_balance', $merit->points_reward);

        ActivityLog::record(
            'APPROVE_PRESTASI',
            'Prestasi Siswa',
            "Kepala Sekolah mengesahkan prestasi {$merit->title} ananda {$merit->student->name} (+{$merit->points_reward} Poin)"
        );

        return back()->with('success', "Prestasi {$merit->title} resmi disahkan! Saldo poin siswa bertambah +{$merit->points_reward}.");
    }

    /**
     * Wewenang Eksklusif Kepala Sekolah (Admin): Penolakan Prestasi
     */
    public function reject(Request $request, StudentMerit $merit)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Akses ditolak: Hanya Kepala Sekolah yang berhak menolak usulan prestasi.');
        }

        $request->validate([
            'notes' => 'required|string|max:255',
        ]);

        // Jika sebelumnya sudah disahkan, tarik kembali poinnya
        if ($merit->approval_status === 'approved') {
            $merit->student->decrement('point_balance', $merit->points_reward);
        }

        $merit->approval_status = 'rejected';
        $merit->approved_by = $user->id;
        $merit->approved_at = Carbon::now('Asia/Jakarta');
        $merit->approval_notes = $request->input('notes');
        $merit->save();

        ActivityLog::record(
            'REJECT_PRESTASI',
            'Prestasi Siswa',
            "Kepala Sekolah menolak usulan prestasi {$merit->title} ananda {$merit->student->name}. Alasan: {$merit->approval_notes}"
        );

        return back()->with('info', "Usulan prestasi ananda {$merit->student->name} telah ditolak.");
    }

    /**
     * Portal Orang Tua: Buku Portofolio Prestasi Anak (Strict Zero-IDOR)
     */
    public function indexOrtu()
    {
        $user = Auth::user();
        if (!$user->isOrangTua()) {
            abort(403, 'Hanya akun wali murid yang berhak mengakses menu ini.');
        }

        $studentNisn = $user->nisn ?? ($user->additional_info['student_nisn'] ?? $user->username);
        $student = Student::with(['classroom'])->where('nisn', $studentNisn)->first();

        if (!$student) {
            return redirect()->route('ortu.dashboard')
                ->with('error', 'Data ananda belum terikat dalam basis data sekolah.');
        }

        // Tampilkan hanya prestasi ananda yang telah disetujui resmi oleh Kepala Sekolah
        $merits = StudentMerit::where('student_id', $student->id)
            ->where('approval_status', 'approved')
            ->orderBy('award_date', 'desc')
            ->get();

        $stats = [
            'total_awards' => $merits->count(),
            'total_points' => $merits->sum('points_reward'),
            'balance'      => $student->point_balance,
        ];

        return view('ortu.merits', compact('user', 'student', 'merits', 'stats'));
    }

    /**
     * Ekspor Rekap Prestasi ke Format Excel (.xlsx)
     */
    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $filters = [
            'category'     => $request->get('category', 'all'),
            'level'        => $request->get('level', 'all'),
            'status'       => $request->get('status', 'all'),
            'classroom_id' => $request->get('classroom_id', 'all'),
            'search'       => $request->get('search', ''),
        ];

        if ($user->isGuru()) {
            $classroom = $user->homeroomClassroom 
                ?? (isset($user->additional_info['classroom']) ? Classroom::where('code', $user->additional_info['classroom'])->first() : null);
            $filters['classroom_id'] = $classroom?->id ?? 'none';
        }

        $merits = StudentMerit::with(['student.classroom', 'reporter', 'approver'])
            ->filter($filters)
            ->orderBy('award_date', 'desc')
            ->get();

        $headers = [
            'no'           => 'No',
            'student_name' => 'Nama Siswa',
            'nisn'         => 'NISN',
            'class'        => 'Kelas',
            'title'        => 'Nama Kejuaraan / Prestasi',
            'category'     => 'Kategori',
            'level'        => 'Tingkat',
            'award_date'   => 'Tanggal Penghargaan',
            'organizer'    => 'Penyelenggara',
            'points'       => 'Poin Reward',
            'status'       => 'Status Pengesahan',
            'approver'     => 'Pejabat Pengesah',
        ];

        $rows = $merits->map(function ($m, $idx) {
            return [
                'no'           => $idx + 1,
                'student_name' => $m->student?->name ?? '-',
                'nisn'         => $m->student?->nisn ?? '-',
                'class'        => $m->student?->classroom?->name ?? '-',
                'title'        => $m->title,
                'category'     => $m->category_label,
                'level'        => ucfirst($m->level),
                'award_date'   => Carbon::parse($m->award_date)->format('d/m/Y'),
                'organizer'    => $m->organizer ?? '-',
                'points'       => '+' . $m->points_reward,
                'status'       => $m->status_badge['label'],
                'approver'     => $m->approver?->name ?? '-',
            ];
        })->toArray();

        ActivityLog::record('EXPORT_EXCEL', 'Prestasi Siswa', 'Mengunduh data rekap prestasi siswa format Excel');

        return ExportService::excel(
            'Rekap_Prestasi_Siswa_SDN_Kebonagung_' . date('Ymd_His'),
            $headers,
            $rows
        );
    }

    /**
     * Ekspor Dokumen Resmi PDF Rekap Prestasi Kop Surat
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $filters = [
            'category'     => $request->get('category', 'all'),
            'level'        => $request->get('level', 'all'),
            'status'       => $request->get('status', 'all'),
            'classroom_id' => $request->get('classroom_id', 'all'),
            'search'       => $request->get('search', ''),
        ];

        if ($user->isGuru()) {
            $classroom = $user->homeroomClassroom 
                ?? (isset($user->additional_info['classroom']) ? Classroom::where('code', $user->additional_info['classroom'])->first() : null);
            $filters['classroom_id'] = $classroom?->id ?? 'none';
        }

        $merits = StudentMerit::with(['student.classroom', 'reporter', 'approver'])
            ->filter($filters)
            ->orderBy('award_date', 'desc')
            ->get();

        $kepsek = ExportService::getKepalaSekolah();

        ActivityLog::record('EXPORT_PDF', 'Prestasi Siswa', 'Mengunduh laporan prestasi siswa resmi format PDF');

        return ExportService::pdf(
            'Laporan_Prestasi_Siswa_SDN_Kebonagung_' . date('Ymd_His'),
            'exports.merits_pdf',
            compact('merits', 'kepsek', 'filters'),
            'landscape'
        );
    }
}
