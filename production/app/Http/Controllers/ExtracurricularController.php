<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Classroom;
use App\Models\Extracurricular;
use App\Models\ExtracurricularAttendance;
use App\Models\ExtracurricularEnrollment;
use App\Models\ExtracurricularSession;
use App\Models\Student;
use App\Models\User;
use App\Services\ExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ExtracurricularController extends Controller
{
    /**
     * =========================================================================
     * 1. MASTER EKSTRAKURIKULER (ADMIN & OPERATOR SEKOLAH)
     * =========================================================================
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $selectedCategory = $request->get('category', 'all');

        $query = Extracurricular::withCount(['approvedEnrollments', 'sessions']);

        if ($selectedCategory !== 'all') {
            $query->where('category', $selectedCategory);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('instructor_name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $extracurriculars = $query->orderBy('name')->get();

        $stats = [
            'total_ekskul'     => Extracurricular::count(),
            'active_ekskul'    => Extracurricular::where('is_active', true)->count(),
            'total_registered' => ExtracurricularEnrollment::where('final_status', 'approved')->count(),
            'pending_approval' => ExtracurricularEnrollment::where('final_status', 'submitted')->count(),
        ];

        return view('extracurriculars.index', compact('extracurriculars', 'stats', 'search', 'selectedCategory'));
    }

    public function create()
    {
        $teachers = User::whereIn('role', ['guru/walikelas', 'operator', 'admin'])
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'position', 'role', 'additional_info']);

        return view('extracurriculars.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'                => 'required|string|max:50|unique:extracurriculars,code',
            'name'                => 'required|string|max:150',
            'category'            => 'required|string|max:100',
            'instructor_name'     => 'required|string|max:150',
            'instructor_phone'    => 'nullable|string|max:30',
            'schedule_day'        => 'required|string|max:30',
            'schedule_time_start' => 'required|string|max:10',
            'schedule_time_end'   => 'required|string|max:10',
            'location'            => 'required|string|max:150',
            'quota'               => 'required|integer|min:1|max:500',
            'target_grade_min'    => 'required|integer|min:1|max:6',
            'target_grade_max'    => 'required|integer|min:1|max:6',
            'description'         => 'nullable|string',
            'is_active'           => 'nullable',
        ], [
            'code.required'               => 'Kode unik ekstrakurikuler wajib diisi.',
            'code.unique'                 => 'Kode unik ini sudah pernah digunakan oleh ekskul lain. Silakan gunakan kode unik lain.',
            'name.required'               => 'Nama kegiatan ekstrakurikuler wajib diisi.',
            'category.required'           => 'Pilih kategori bidang ekstrakurikuler.',
            'instructor_name.required'    => 'Nama pelatih / pembina wajib diisi.',
            'schedule_day.required'       => 'Pilih hari pelaksanaan latihan rutin.',
            'schedule_time_start.required'=> 'Waktu mulai latihan wajib diisi.',
            'schedule_time_end.required'  => 'Waktu selesai latihan wajib diisi.',
            'location.required'           => 'Tempat / lokasi latihan wajib diisi.',
            'quota.required'              => 'Kapasitas kuota siswa wajib diisi.',
            'quota.min'                   => 'Kapasitas kuota minimal 1 siswa.',
            'target_grade_min.required'   => 'Pilih batas minimal jenjang kelas sasaran.',
            'target_grade_max.required'   => 'Pilih batas maksimal jenjang kelas sasaran.',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $ekskul = Extracurricular::create($validated);

        ActivityLog::record(
            'CREATE_EXTRACURRICULAR',
            'Master Ekstrakurikuler',
            "Menambahkan master ekstrakurikuler baru: {$ekskul->name} ({$ekskul->code})"
        );

        return redirect()->route('extracurriculars.index')->with('success', "Ekstrakurikuler '{$ekskul->name}' berhasil ditambahkan!");
    }

    public function show(Extracurricular $extracurricular)
    {
        $extracurricular->load([
            'approvedEnrollments.student.classroom',
            'sessions' => fn($q) => $q->orderBy('session_date', 'desc')->withCount('attendances')
        ]);

        return view('extracurriculars.show', compact('extracurricular'));
    }

    public function edit(Extracurricular $extracurricular)
    {
        $teachers = User::whereIn('role', ['guru/walikelas', 'operator', 'admin'])
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'position', 'role', 'additional_info']);

        return view('extracurriculars.edit', compact('extracurricular', 'teachers'));
    }

    public function update(Request $request, Extracurricular $extracurricular)
    {
        $validated = $request->validate([
            'code'                => 'required|string|max:50|unique:extracurriculars,code,' . $extracurricular->id,
            'name'                => 'required|string|max:150',
            'category'            => 'required|string|max:100',
            'instructor_name'     => 'required|string|max:150',
            'instructor_phone'    => 'nullable|string|max:30',
            'schedule_day'        => 'required|string|max:30',
            'schedule_time_start' => 'required|string|max:10',
            'schedule_time_end'   => 'required|string|max:10',
            'location'            => 'required|string|max:150',
            'quota'               => 'required|integer|min:1|max:500',
            'target_grade_min'    => 'required|integer|min:1|max:6',
            'target_grade_max'    => 'required|integer|min:1|max:6',
            'description'         => 'nullable|string',
            'is_active'           => 'nullable',
        ], [
            'code.required'               => 'Kode unik ekstrakurikuler wajib diisi.',
            'code.unique'                 => 'Kode unik ini sudah digunakan oleh ekskul lain.',
            'name.required'               => 'Nama kegiatan ekstrakurikuler wajib diisi.',
            'category.required'           => 'Pilih kategori bidang ekstrakurikuler.',
            'instructor_name.required'    => 'Nama pelatih / pembina wajib diisi.',
            'schedule_day.required'       => 'Pilih hari pelaksanaan latihan rutin.',
            'schedule_time_start.required'=> 'Waktu mulai latihan wajib diisi.',
            'schedule_time_end.required'  => 'Waktu selesai latihan wajib diisi.',
            'location.required'           => 'Tempat / lokasi latihan wajib diisi.',
            'quota.required'              => 'Kapasitas kuota siswa wajib diisi.',
            'quota.min'                   => 'Kapasitas kuota minimal 1 siswa.',
            'target_grade_min.required'   => 'Pilih batas minimal jenjang kelas sasaran.',
            'target_grade_max.required'   => 'Pilih batas maksimal jenjang kelas sasaran.',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $extracurricular->update($validated);

        ActivityLog::record(
            'UPDATE_EXTRACURRICULAR',
            'Master Ekstrakurikuler',
            "Memperbarui data ekstrakurikuler: {$extracurricular->name}"
        );

        return redirect()->route('extracurriculars.index')->with('success', "Ekstrakurikuler '{$extracurricular->name}' berhasil diperbarui!");
    }

    public function destroy(Extracurricular $extracurricular)
    {
        $name = $extracurricular->name;
        $extracurricular->delete();

        ActivityLog::record(
            'DELETE_EXTRACURRICULAR',
            'Master Ekstrakurikuler',
            "Menghapus data ekstrakurikuler: {$name}"
        );

        return redirect()->route('extracurriculars.index')->with('success', "Ekstrakurikuler '{$name}' berhasil dihapus.");
    }

    /**
     * =========================================================================
     * 2. MONITORING USULAN PENDAFTARAN & APPROVAL TAHAP 2 (KEPALA SEKOLAH & OPERATOR)
     * =========================================================================
     */
    public function enrollmentsIndex(Request $request)
    {
        $selectedClassroom = $request->get('classroom_id', 'all');
        $selectedEkskul = $request->get('extracurricular_id', 'all');
        $selectedStatus = $request->get('status', 'all');
        $search = $request->get('search');

        $query = ExtracurricularEnrollment::with([
            'student.classroom',
            'extracurricular',
            'parentUser',
            'homeroomTeacher',
            'adminApprover'
        ]);

        if ($selectedClassroom !== 'all') {
            $query->whereHas('student', fn($q) => $q->where('classroom_id', $selectedClassroom));
        }

        if ($selectedEkskul !== 'all') {
            $query->where('extracurricular_id', $selectedEkskul);
        }

        if ($selectedStatus !== 'all') {
            if ($selectedStatus === 'pending_homeroom') {
                $query->where('homeroom_status', 'pending');
            } elseif ($selectedStatus === 'pending_admin') {
                $query->where('homeroom_status', 'approved')->where('admin_status', 'pending');
            } elseif ($selectedStatus === 'approved') {
                $query->where('final_status', 'approved');
            } elseif ($selectedStatus === 'rejected') {
                $query->where('final_status', 'rejected');
            }
        }

        if ($search) {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        $enrollments = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $stats = [
            'total'            => ExtracurricularEnrollment::count(),
            'pending_homeroom' => ExtracurricularEnrollment::where('final_status', 'submitted')->count(),
            'pending_admin'    => ExtracurricularEnrollment::where('homeroom_status', 'approved')->where('admin_status', 'pending')->count(),
            'approved'         => ExtracurricularEnrollment::where('final_status', 'approved')->count(),
            'rejected'         => ExtracurricularEnrollment::where('final_status', 'rejected')->count(),
        ];

        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();
        $extracurriculars = Extracurricular::where('is_active', true)->orderBy('name')->get();

        return view('extracurriculars.enrollments', compact(
            'enrollments',
            'stats',
            'classrooms',
            'extracurriculars',
            'selectedClassroom',
            'selectedEkskul',
            'selectedStatus',
            'search'
        ));
    }

    /**
     * Pengesahan Akhir Pendaftaran oleh Kepala Sekolah (Admin)
     */
    public function approveAdmin(Request $request, ExtracurricularEnrollment $enrollment)
    {
        abort_if(!Auth::user()->isAdmin(), 403, 'Hanya Kepala Sekolah (Super Admin) yang berhak mengesahkan pendaftaran ekskul.');

        // Cek sisa kuota
        $ekskul = $enrollment->extracurricular;
        if ($ekskul->remaining_quota <= 0) {
            return back()->with('error', "Kuota untuk ekstrakurikuler '{$ekskul->name}' sudah penuh (Maksimal {$ekskul->quota} siswa)!");
        }

        $enrollment->update([
            'admin_status'      => 'approved',
            'admin_approved_by' => Auth::id(),
            'admin_approved_at' => now(),
            'admin_notes'       => $request->input('notes', 'Disahkan resmi oleh Kepala Sekolah'),
            'final_status'      => 'approved',
        ]);

        // Otomatis sinkronisasi siswa ke seluruh sesi latihan yang sudah dibuka untuk ekskul ini
        $sessions = $ekskul->sessions()->get();
        foreach ($sessions as $ses) {
            ExtracurricularAttendance::firstOrCreate(
                [
                    'session_id' => $ses->id,
                    'student_id' => $enrollment->student_id,
                ],
                [
                    'enrollment_id' => $enrollment->id,
                    'status'        => 'Hadir',
                    'notes'         => null,
                    'recorded_by'   => Auth::id(),
                ]
            );
        }

        ActivityLog::record(
            'APPROVE_ENROLLMENT_ADMIN',
            'Ekstrakurikuler',
            "Mengesahkan pendaftaran ekskul: {$enrollment->student->name} ({$enrollment->student->classroom->code}) -> {$ekskul->name}"
        );

        return back()->with('success', "Pendaftaran '{$enrollment->student->name}' pada ekskul '{$ekskul->name}' berhasil disahkan resmi!");
    }

    /**
     * Penolakan Pendaftaran oleh Kepala Sekolah (Admin)
     */
    public function rejectAdmin(Request $request, ExtracurricularEnrollment $enrollment)
    {
        abort_if(!Auth::user()->isAdmin(), 403, 'Hanya Kepala Sekolah yang berhak menolak pendaftaran ekskul.');

        $reason = $request->input('notes', 'Tidak disetujui Kepala Sekolah');

        $enrollment->update([
            'admin_status'      => 'rejected',
            'admin_approved_by' => Auth::id(),
            'admin_approved_at' => now(),
            'admin_notes'       => $reason,
            'final_status'      => 'rejected',
        ]);

        ActivityLog::record(
            'REJECT_ENROLLMENT_ADMIN',
            'Ekstrakurikuler',
            "Menolak pendaftaran ekskul: {$enrollment->student->name} -> Alasan: {$reason}"
        );

        return back()->with('info', "Pendaftaran '{$enrollment->student->name}' ditolak.");
    }

    /**
     * =========================================================================
     * 3. VERIFIKASI TAHAP 1 OLEH WALI KELAS (GURU) - STRICT ZERO-IDOR
     * =========================================================================
     */
    public function indexWalikelas(Request $request)
    {
        $user = Auth::user();
        abort_if(!$user->isGuru(), 403, 'Akses khusus Guru / Wali Kelas.');

        $classroom = $user->homeroomClassroom 
            ?? Classroom::where('code', $user->additional_info['classroom'] ?? '5A')->first();

        if (!$classroom) {
            $classroom = Classroom::first();
        }

        $selectedStatus = $request->get('status', 'all');
        $search = $request->get('search');

        $query = ExtracurricularEnrollment::with(['student', 'extracurricular', 'parentUser'])
            ->whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id));

        if ($selectedStatus !== 'all') {
            $query->where('homeroom_status', $selectedStatus);
        }

        if ($search) {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        $enrollments = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $stats = [
            'total'    => ExtracurricularEnrollment::whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))->count(),
            'pending'  => ExtracurricularEnrollment::whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))->where('homeroom_status', 'pending')->count(),
            'approved' => ExtracurricularEnrollment::whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))->where('homeroom_status', 'approved')->count(),
            'rejected' => ExtracurricularEnrollment::whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))->where('homeroom_status', 'rejected')->count(),
        ];

        return view('guru.extracurriculars.index', compact('classroom', 'enrollments', 'stats', 'selectedStatus', 'search'));
    }

    public function approveWalikelas(Request $request, ExtracurricularEnrollment $enrollment)
    {
        $user = Auth::user();
        $classroom = $user->homeroomClassroom 
            ?? Classroom::where('code', $user->additional_info['classroom'] ?? '5A')->first();

        // Keamanan Zero-IDOR: Pastikan siswa benar-benar anak didik di rombel wali kelas ini
        abort_if($enrollment->student->classroom_id !== $classroom?->id, 403, 'Anda tidak berhak memverifikasi siswa di luar rombel binaan Anda.');

        // Cek sisa kuota ekstrakurikuler
        $ekskul = $enrollment->extracurricular;
        if ($ekskul->remaining_quota <= 0 && $enrollment->final_status !== 'approved') {
            return back()->with('error', "Mohon maaf, kuota peserta untuk '{$ekskul->name}' sudah penuh (Maksimal {$ekskul->quota} siswa)!");
        }

        // Approval tunggal oleh Wali Kelas langsung mengesahkan kepesertaan siswa secara resmi
        $enrollment->update([
            'homeroom_status'      => 'approved',
            'homeroom_teacher_id'  => $user->id,
            'homeroom_approved_at' => now(),
            'homeroom_notes'       => $request->input('notes', 'Disetujui dan disahkan oleh Wali Kelas'),
            'admin_status'         => 'approved',
            'admin_approved_at'    => now(),
            'final_status'         => 'approved',
        ]);

        // Otomatis sinkronisasi siswa ke seluruh sesi latihan yang sudah dibuka untuk ekskul ini
        $sessions = $ekskul->sessions()->get();
        foreach ($sessions as $ses) {
            ExtracurricularAttendance::firstOrCreate(
                [
                    'session_id' => $ses->id,
                    'student_id' => $enrollment->student_id,
                ],
                [
                    'enrollment_id' => $enrollment->id,
                    'status'        => 'Hadir',
                    'notes'         => null,
                    'recorded_by'   => $user->id,
                ]
            );
        }

        ActivityLog::record(
            'APPROVE_ENROLLMENT_GURU',
            'Verifikasi Ekskul Wali Kelas',
            "Wali kelas menyetujui & mengesahkan usulan ekskul: {$enrollment->student->name} ({$classroom->code}) -> {$ekskul->name}"
        );

        return back()->with('success', "Pendaftaran ekskul ananda {$enrollment->student->name} berhasil disetujui & disahkan oleh Wali Kelas!");
    }

    public function rejectWalikelas(Request $request, ExtracurricularEnrollment $enrollment)
    {
        $user = Auth::user();
        $classroom = $user->homeroomClassroom 
            ?? Classroom::where('code', $user->additional_info['classroom'] ?? '5A')->first();

        abort_if($enrollment->student->classroom_id !== $classroom?->id, 403, 'Anda tidak berhak memverifikasi siswa di luar rombel binaan Anda.');

        $reason = $request->input('notes', 'Tidak direkomendasikan wali kelas');

        $enrollment->update([
            'homeroom_status'      => 'rejected',
            'homeroom_teacher_id'  => $user->id,
            'homeroom_approved_at' => now(),
            'homeroom_notes'       => $reason,
            'final_status'         => 'rejected',
        ]);

        ActivityLog::record(
            'REJECT_ENROLLMENT_GURU',
            'Verifikasi Ekskul Wali Kelas',
            "Wali kelas menolak usulan ekskul: {$enrollment->student->name} -> Alasan: {$reason}"
        );

        return back()->with('info', "Usulan pendaftaran ekskul {$enrollment->student->name} telah ditolak.");
    }

    /**
     * =========================================================================
     * 4. PORTAL ORANG TUA / WALI MURID - STRICT ZERO-IDOR
     * =========================================================================
     */
    public function indexOrtu(Request $request)
    {
        $user = Auth::user();
        $studentNisn = $user->nisn ?? ($user->additional_info['student_nisn'] ?? $user->username);

        $student = Student::with(['classroom', 'extracurricularEnrollments.extracurricular'])
            ->where('nisn', $studentNisn)
            ->first();

        if (!$student && isset($user->additional_info['student_name'])) {
            $student = Student::with(['classroom', 'extracurricularEnrollments.extracurricular'])
                ->where('name', $user->additional_info['student_name'])
                ->first();
        }

        $enrollments = $student
            ? ExtracurricularEnrollment::with(['extracurricular', 'attendances.session'])
                ->where('student_id', $student->id)
                ->orderBy('created_at', 'desc')
                ->get()
            : collect();

        $activeEkskulList = Extracurricular::where('is_active', true)->get();

        return view('ortu.extracurriculars.index', compact('student', 'enrollments', 'activeEkskulList'));
    }

    public function createOrtu()
    {
        $user = Auth::user();
        $studentNisn = $user->nisn ?? ($user->additional_info['student_nisn'] ?? $user->username);

        $student = Student::with('classroom')->where('nisn', $studentNisn)->first();
        if (!$student && isset($user->additional_info['student_name'])) {
            $student = Student::with('classroom')->where('name', $user->additional_info['student_name'])->first();
        }

        abort_if(!$student, 404, 'Profil ananda belum ditautkan ke akun wali murid.');

        // Ambil daftar ekskul aktif yang kuotanya masih ada dan sesuai jenjang kelas ananda
        $studentGrade = (int)($student->classroom?->grade_level ?? 3);
        $extracurriculars = Extracurricular::where('is_active', true)
            ->where('target_grade_min', '<=', $studentGrade)
            ->where('target_grade_max', '>=', $studentGrade)
            ->withCount('approvedEnrollments')
            ->get();

        // Ekskul yang sudah didaftarkan ananda pada tahun ajaran ini
        $registeredEkskulIds = ExtracurricularEnrollment::where('student_id', $student->id)
            ->whereIn('final_status', ['submitted', 'approved'])
            ->pluck('extracurricular_id')
            ->toArray();

        return view('ortu.extracurriculars.create', compact('student', 'extracurriculars', 'registeredEkskulIds'));
    }

    public function storeOrtu(Request $request)
    {
        $user = Auth::user();
        $studentNisn = $user->nisn ?? ($user->additional_info['student_nisn'] ?? $user->username);

        $student = Student::where('nisn', $studentNisn)->first();
        if (!$student && isset($user->additional_info['student_name'])) {
            $student = Student::where('name', $user->additional_info['student_name'])->first();
        }

        abort_if(!$student, 404, 'Data anak asuh tidak ditemukan.');

        $validated = $request->validate([
            'extracurricular_id' => 'required|exists:extracurriculars,id',
            'parent_notes'       => 'nullable|string|max:500',
        ], [
            'extracurricular_id.required' => 'Pilih kegiatan ekstrakurikuler yang diminati.',
        ]);

        $ekskul = Extracurricular::findOrFail($validated['extracurricular_id']);

        // Cek apakah sudah pernah daftar
        $existing = ExtracurricularEnrollment::where('student_id', $student->id)
            ->where('extracurricular_id', $ekskul->id)
            ->whereIn('final_status', ['submitted', 'approved'])
            ->first();

        if ($existing) {
            return back()->with('error', "Ananda {$student->name} sudah terdaftar atau sedang dalam proses verifikasi pada ekstrakurikuler '{$ekskul->name}'.");
        }

        // Cek sisa kuota
        if ($ekskul->remaining_quota <= 0) {
            return back()->with('error', "Mohon maaf, kuota peserta untuk '{$ekskul->name}' sudah penuh.");
        }

        $enrollment = ExtracurricularEnrollment::create([
            'student_id'         => $student->id,
            'extracurricular_id' => $ekskul->id,
            'academic_year'      => '2025/2026',
            'registration_date'  => Carbon::today('Asia/Jakarta'),
            'parent_user_id'     => $user->id,
            'parent_notes'       => $validated['parent_notes'],
            'homeroom_status'    => 'pending',
            'admin_status'       => 'pending',
            'final_status'       => 'submitted',
        ]);

        ActivityLog::record(
            'ENROLL_EXTRACURRICULAR_PARENT',
            'Pendaftaran Ekskul Wali Murid',
            "Orang tua mendaftarkan {$student->name} ke ekskul {$ekskul->name}"
        );

        return redirect()->route('ortu.extracurriculars.index')->with('success', "Permohonan pendaftaran ananda ke '{$ekskul->name}' berhasil diajukan! Menunggu verifikasi dari wali kelas.");
    }

    public function cancelOrtu(ExtracurricularEnrollment $enrollment)
    {
        $user = Auth::user();
        abort_if($enrollment->parent_user_id !== $user->id, 403, 'Akses ditolak.');

        if ($enrollment->final_status === 'approved') {
            return back()->with('error', 'Pendaftaran yang sudah disahkan resmi oleh Kepala Sekolah tidak dapat dibatalkan secara mandiri. Silakan hubungi wali kelas.');
        }

        $enrollment->update(['final_status' => 'cancelled']);

        return back()->with('info', 'Permohonan pendaftaran ekstrakurikuler telah dibatalkan.');
    }

    /**
     * =========================================================================
     * 5. MANAJEMEN SESI LATIHAN & PRESENSI EKSKUL (OPERATOR & ADMIN)
     * =========================================================================
     */
    public function sessionsIndex(Extracurricular $extracurricular)
    {
        $sessions = $extracurricular->sessions()
            ->with(['creator', 'attendances'])
            ->orderBy('session_date', 'desc')
            ->paginate(15);

        return view('extracurriculars.sessions.index', compact('extracurricular', 'sessions'));
    }

    public function sessionsCreate(Extracurricular $extracurricular)
    {
        $teachers = User::whereIn('role', ['guru/walikelas', 'operator', 'admin'])
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'position', 'role', 'additional_info']);

        return view('extracurriculars.sessions.create', compact('extracurricular', 'teachers'));
    }

    public function sessionsStore(Request $request, Extracurricular $extracurricular)
    {
        $validated = $request->validate([
            'session_date'       => 'required|date',
            'start_time'         => 'required|string|max:10',
            'end_time'           => 'required|string|max:10',
            'instructor_present' => 'required|string|max:150',
            'activity_summary'   => 'nullable|string',
        ]);

        $session = ExtracurricularSession::create([
            'extracurricular_id' => $extracurricular->id,
            'session_date'       => $validated['session_date'],
            'start_time'         => $validated['start_time'],
            'end_time'           => $validated['end_time'],
            'instructor_present' => $validated['instructor_present'],
            'activity_summary'   => $validated['activity_summary'],
            'created_by'         => Auth::id(),
        ]);

        // Otomatis buat lembar presensi default (Hadir) untuk seluruh siswa yang berstatus 'approved' di ekskul ini
        $approvedEnrollments = $extracurricular->approvedEnrollments()->with('student')->get();
        foreach ($approvedEnrollments as $enr) {
            ExtracurricularAttendance::create([
                'session_id'    => $session->id,
                'enrollment_id' => $enr->id,
                'student_id'    => $enr->student_id,
                'status'        => 'Hadir',
                'notes'         => null,
                'recorded_by'   => Auth::id(),
            ]);
        }

        ActivityLog::record(
            'CREATE_EKUSKUL_SESSION',
            'Sesi Latihan Ekskul',
            "Membuat sesi latihan: {$extracurricular->name} tanggal {$validated['session_date']}"
        );

        return redirect()->route('extracurriculars.sessions.attendance', $session)
            ->with('success', "Sesi latihan berhasil dibuat dengan {$approvedEnrollments->count()} peserta otomatis dimuat di lembar presensi!");
    }

    public function attendanceSheet(ExtracurricularSession $session)
    {
        // Auto-sync: Pastikan seluruh siswa yang telah disetujui (approved) otomatis terdaftar pada lembar presensi sesi ini
        $approvedEnrollments = $session->extracurricular->approvedEnrollments()->get();
        $existingStudentIds = $session->attendances()->pluck('student_id')->toArray();

        foreach ($approvedEnrollments as $enr) {
            if (!in_array($enr->student_id, $existingStudentIds)) {
                ExtracurricularAttendance::create([
                    'session_id'    => $session->id,
                    'enrollment_id' => $enr->id,
                    'student_id'    => $enr->student_id,
                    'status'        => 'Hadir',
                    'notes'         => null,
                    'recorded_by'   => Auth::id() ?? $session->created_by,
                ]);
            }
        }

        $session->load([
            'extracurricular',
            'attendances.student.classroom'
        ]);

        $attendances = $session->attendances()->with('student.classroom')->get();

        $stats = [
            'total'   => $attendances->count(),
            'present' => $attendances->where('status', 'Hadir')->count(),
            'sick'    => $attendances->where('status', 'Sakit')->count(),
            'perm'    => $attendances->where('status', 'Izin')->count(),
            'alpa'    => $attendances->where('status', 'Alpa')->count(),
        ];

        return view('extracurriculars.sessions.attendance', compact('session', 'attendances', 'stats'));
    }

    public function attendanceSave(Request $request, ExtracurricularSession $session)
    {
        $attendancesInput = $request->input('attendances', []);

        foreach ($attendancesInput as $attId => $data) {
            ExtracurricularAttendance::where('id', $attId)
                ->where('session_id', $session->id)
                ->update([
                    'status'      => $data['status'] ?? 'Hadir',
                    'notes'       => $data['notes'] ?? null,
                    'recorded_by' => Auth::id(),
                ]);
        }

        // Upload berkas scan / foto presensi fisik bertanda tangan jika disertakan
        if ($request->hasFile('attendance_sheet')) {
            $request->validate([
                'attendance_sheet' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
            ], [
                'attendance_sheet.mimes' => 'Format berkas bukti presensi harus berupa JPG, PNG, atau PDF.',
                'attendance_sheet.max'   => 'Ukuran berkas scan maksimal 5 MB.',
            ]);

            if ($session->attendance_sheet_file && Storage::disk('public')->exists($session->attendance_sheet_file)) {
                Storage::disk('public')->delete($session->attendance_sheet_file);
            }

            $path = $request->file('attendance_sheet')->store('extracurricular_sheets', 'public');
            $session->update([
                'attendance_sheet_file'        => $path,
                'attendance_sheet_uploaded_at' => now(),
                'attendance_sheet_uploaded_by' => Auth::id(),
            ]);
        }

        ActivityLog::record(
            'UPDATE_EKUSKUL_ATTENDANCE',
            'Presensi Latihan Ekskul',
            "Memperbarui presensi latihan {$session->extracurricular->name} sesi {$session->session_date->format('d/m/Y')}"
        );

        return back()->with('success', 'Presensi sesi latihan ekstrakurikuler & berkas dokumen berhasil disimpan!');
    }

    /**
     * Upload mandiri berkas scan daftar hadir fisik bertanda tangan
     */
    public function uploadAttendanceSheet(Request $request, ExtracurricularSession $session)
    {
        $request->validate([
            'attendance_sheet' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'attendance_sheet.required' => 'Pilih berkas foto/scan daftar hadir fisik bertanda tangan.',
            'attendance_sheet.mimes'    => 'Format berkas harus berupa JPG, PNG, atau PDF.',
            'attendance_sheet.max'      => 'Ukuran berkas maksimal 5 MB.',
        ]);

        if ($session->attendance_sheet_file && Storage::disk('public')->exists($session->attendance_sheet_file)) {
            Storage::disk('public')->delete($session->attendance_sheet_file);
        }

        $path = $request->file('attendance_sheet')->store('extracurricular_sheets', 'public');

        $session->update([
            'attendance_sheet_file'        => $path,
            'attendance_sheet_uploaded_at' => now(),
            'attendance_sheet_uploaded_by' => Auth::id(),
        ]);

        ActivityLog::record(
            'UPLOAD_EKUSKUL_ATTENDANCE_SHEET',
            'Unggah Bukti Presensi Fisik',
            "Mengunggah bukti scan presensi fisik {$session->extracurricular->name} tanggal {$session->session_date->format('d/m/Y')}"
        );

        return back()->with('success', 'Berkas scan daftar hadir fisik bertanda tangan berhasil diunggah!');
    }

    /**
     * Scan cepat Barcode / RFID untuk tap presensi ekskul
     */
    public function attendanceScan(Request $request, ExtracurricularSession $session)
    {
        $identifier = trim($request->input('identifier', ''));
        if (empty($identifier)) {
            return response()->json(['success' => false, 'message' => 'Kode barcode / NISN kosong.'], 422);
        }

        $student = Student::where('nisn', $identifier)
            ->orWhere('nis', $identifier)
            ->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => "Siswa dengan kode '{$identifier}' tidak ditemukan."], 404);
        }

        $attendance = ExtracurricularAttendance::where('session_id', $session->id)
            ->where('student_id', $student->id)
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => "Siswa {$student->name} ({$student->classroom->code}) tidak terdaftar resmi di ekskul ini."
            ], 403);
        }

        $attendance->update([
            'status'      => 'Hadir',
            'notes'       => 'Tap pemindai barcode ' . Carbon::now('Asia/Jakarta')->format('H:i') . ' WIB',
            'recorded_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Presensi '{$student->name}' berhasil dicatat: HADIR",
            'student' => [
                'name'      => $student->name,
                'nisn'      => $student->nisn,
                'classroom' => $student->classroom?->code,
                'time'      => Carbon::now('Asia/Jakarta')->format('H:i:s'),
            ]
        ]);
    }

    /**
     * =========================================================================
     * 6. EKSPOR REKAPITULASI EXCEL & PDF KOP SURAT
     * =========================================================================
     */
    public function exportEnrollmentsExcel(Request $request)
    {
        $enrollments = ExtracurricularEnrollment::with(['student.classroom', 'extracurricular'])
            ->where('final_status', 'approved')
            ->orderBy('extracurricular_id')
            ->get();

        $headers = [
            'no'        => 'No',
            'nisn'      => 'NISN',
            'name'      => 'Nama Siswa',
            'classroom' => 'Kelas / Rombel',
            'ekskul'    => 'Ekstrakurikuler',
            'pelatih'   => 'Pelatih / Pembina',
            'jadwal'    => 'Jadwal Latihan',
        ];

        $rows = [];
        foreach ($enrollments as $idx => $enr) {
            $rows[] = [
                'no'        => $idx + 1,
                'nisn'      => $enr->student?->nisn ?? '-',
                'name'      => $enr->student?->name ?? '-',
                'classroom' => $enr->student?->classroom?->code ?? '-',
                'ekskul'    => $enr->extracurricular?->name ?? '-',
                'pelatih'   => $enr->extracurricular?->instructor_name ?? '-',
                'jadwal'    => $enr->extracurricular?->schedule_formatted ?? '-',
            ];
        }

        return ExportService::excel(
            'Rekap_Peserta_Ekstrakurikuler_' . date('Ymd_His'),
            'Daftar Resmi Peserta Ekstrakurikuler SDN Kebonagung',
            'Tahun Ajaran 2025/2026 &bull; Dicetak: ' . date('d/m/Y H:i'),
            $headers,
            $rows
        );
    }

    public function exportEnrollmentsPdf(Request $request)
    {
        $enrollments = ExtracurricularEnrollment::with(['student.classroom', 'extracurricular'])
            ->where('final_status', 'approved')
            ->orderBy('extracurricular_id')
            ->get();

        return ExportService::pdf(
            'Laporan_Peserta_Ekstrakurikuler_' . date('Ymd_His'),
            'exports.extracurricular_roster_pdf',
            compact('enrollments'),
            'landscape'
        );
    }

    public function exportAttendancePdf(ExtracurricularSession $session)
    {
        // Auto-sync presensi sebelum cetak Berita Acara Presensi Resmi
        $approvedEnrollments = $session->extracurricular->approvedEnrollments()->get();
        $existingStudentIds = $session->attendances()->pluck('student_id')->toArray();

        foreach ($approvedEnrollments as $enr) {
            if (!in_array($enr->student_id, $existingStudentIds)) {
                ExtracurricularAttendance::create([
                    'session_id'    => $session->id,
                    'enrollment_id' => $enr->id,
                    'student_id'    => $enr->student_id,
                    'status'        => 'Hadir',
                    'notes'         => null,
                    'recorded_by'   => Auth::id() ?? $session->created_by,
                ]);
            }
        }

        $session->load(['extracurricular', 'attendances.student.classroom', 'creator']);
        $attendances = $session->attendances()->with('student.classroom')->get();

        return ExportService::pdf(
            'Presensi_Ekskul_' . $session->extracurricular->code . '_' . $session->session_date->format('Ymd'),
            'exports.extracurricular_attendance_pdf',
            compact('session', 'attendances'),
            'portrait'
        );
    }

    /**
     * Cetak Blanko Lembar Hadir Fisik Manual Lapangan untuk Pembina (PDF Siap Pakai)
     */
    public function printBlankSheet(Extracurricular $extracurricular)
    {
        $extracurricular->load(['approvedEnrollments.student.classroom']);
        $students = $extracurricular->approvedEnrollments->map(fn($enr) => $enr->student)->filter()->sortBy('name');

        return ExportService::pdf(
            'Blanko_Presensi_Lapangan_' . $extracurricular->code,
            'exports.extracurricular_blank_attendance_pdf',
            compact('extracurricular', 'students'),
            'portrait'
        );
    }

    /**
     * =========================================================================
     * 7. DASBOR & ANALITIK REKAPITULASI EKSTRAKURIKULER (EKSKLUSIF ROLE ADMIN)
     * =========================================================================
     */
    public function dashboardAdmin(Request $request)
    {
        abort_if(!Auth::user()->isAdmin(), 403, 'Akses khusus Kepala Sekolah (Super Admin).');

        $totalStudents = Student::count();
        $totalApprovedEnrollments = ExtracurricularEnrollment::where('final_status', 'approved')->count();
        $uniqueEnrolledStudents = ExtracurricularEnrollment::where('final_status', 'approved')->distinct('student_id')->count('student_id');
        $participationRate = $totalStudents > 0 ? round(($uniqueEnrolledStudents / $totalStudents) * 100, 1) : 0;

        $totalSessions = ExtracurricularSession::count();
        $uploadedSheetsCount = ExtracurricularSession::whereNotNull('attendance_sheet_file')->count();
        $uploadComplianceRate = $totalSessions > 0 ? round(($uploadedSheetsCount / $totalSessions) * 100, 1) : 0;

        $totalAttendances = ExtracurricularAttendance::count();
        $totalPresent = ExtracurricularAttendance::where('status', 'Hadir')->count();
        $avgAttendanceRate = $totalAttendances > 0 ? round(($totalPresent / $totalAttendances) * 100, 1) : 0;

        // Rekap performa dan kepatuhan per program ekstrakurikuler
        $programs = Extracurricular::withCount(['approvedEnrollments', 'sessions'])
            ->with(['sessions.attendances', 'sessions.sheetUploader'])
            ->get()
            ->map(function ($program) {
                $sessions = $program->sessions;
                $uploadedCount = $sessions->whereNotNull('attendance_sheet_file')->count();
                $allAttendances = $sessions->flatMap->attendances;
                $totalAtt = $allAttendances->count();
                $presentAtt = $allAttendances->where('status', 'Hadir')->count();
                $rate = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100, 1) : 0;

                return [
                    'id'               => $program->id,
                    'code'             => $program->code,
                    'name'             => $program->name,
                    'category'         => $program->category,
                    'instructor_name'  => $program->instructor_name,
                    'instructor_phone' => $program->instructor_phone,
                    'quota'            => $program->quota,
                    'approved_count'   => $program->approved_enrollments_count,
                    'remaining_quota'  => $program->remaining_quota,
                    'sessions_count'   => $program->sessions_count,
                    'uploaded_count'   => $uploadedCount,
                    'attendance_rate'  => $rate,
                    'is_active'        => $program->is_active,
                ];
            });

        // Rekap Partisipasi per Rombel (28 Kelas: 1A s/d 6E)
        $classrooms = Classroom::withCount(['students', 'students as enrolled_students_count' => function ($query) {
            $query->whereHas('extracurricularEnrollments', fn($q) => $q->where('final_status', 'approved'));
        }])->orderBy('grade_level')->orderBy('section')->get();

        // Kategori Sebaran Ekstrakurikuler
        $categories = Extracurricular::selectRaw('category, count(*) as total_programs')
            ->groupBy('category')
            ->get();

        // Riwayat Sesi Latihan Terbaru Beserta Status Berkas Bukti Fisik
        $recentSessions = ExtracurricularSession::with(['extracurricular', 'sheetUploader', 'attendances'])
            ->orderBy('session_date', 'desc')
            ->limit(10)
            ->get();

        $kpis = [
            'total_students'         => $totalStudents,
            'unique_enrolled'        => $uniqueEnrolledStudents,
            'total_approved'         => $totalApprovedEnrollments,
            'participation_rate'     => $participationRate,
            'total_sessions'         => $totalSessions,
            'uploaded_sheets'        => $uploadedSheetsCount,
            'upload_compliance_rate' => $uploadComplianceRate,
            'avg_attendance_rate'    => $avgAttendanceRate,
            'total_programs'         => Extracurricular::count(),
            'active_programs'        => Extracurricular::where('is_active', true)->count(),
        ];

        return view('extracurriculars.reports.dashboard', compact('kpis', 'programs', 'classrooms', 'categories', 'recentSessions'));
    }
}
