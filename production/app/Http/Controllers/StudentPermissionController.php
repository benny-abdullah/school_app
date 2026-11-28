<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\StudentPermission;
use App\Services\ExportService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentPermissionController extends Controller
{
    /**
     * Tampilan Pengajuan Izin untuk Orang Tua / Wali Murid
     */
    public function indexOrtu()
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student && !empty($user->username)) {
            $student = Student::where('nisn', $user->username)->first();
        }

        $permissions = StudentPermission::where('student_id', $student?->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('ortu.permissions.index', compact('student', 'permissions'));
    }

    /**
     * Form Pengajuan Izin / Sakit Baru oleh Orang Tua
     */
    public function createOrtu()
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student && !empty($user->username)) {
            $student = Student::where('nisn', $user->username)->first();
        }

        return view('ortu.permissions.create', compact('student'));
    }

    /**
     * Simpan Pengajuan Izin oleh Orang Tua
     */
    public function storeOrtu(Request $request)
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student && !empty($user->username)) {
            $student = Student::where('nisn', $user->username)->first();
        }

        if (!$student) {
            return back()->with('error', 'Data ananda tidak ditemukan.');
        }

        $validated = $request->validate([
            'type'        => 'required|in:izin,sakit',
            'start_date'  => 'required|date|after_or_equal:today',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'reason'      => 'required|string|min:5|max:500',
            'attachment'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'type.required'       => 'Pilih jenis permohonan (Izin atau Sakit).',
            'start_date.required' => 'Tanggal mulai izin wajib diisi.',
            'start_date.after_or_equal' => 'Tanggal izin minimal hari ini.',
            'end_date.required'   => 'Tanggal selesai izin wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'reason.required'     => 'Alasan atau keterangan izin wajib dijelaskan.',
            'reason.min'          => 'Alasan minimal 5 karakter.',
            'attachment.image'    => 'Berkas lampiran harus berupa gambar.',
            'attachment.max'      => 'Ukuran foto surat maksimal 3 MB.',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('permissions', 'public');
        }

        $permission = StudentPermission::create([
            'student_id'     => $student->id,
            'parent_user_id' => $user->id,
            'type'           => $validated['type'],
            'start_date'     => $validated['start_date'],
            'end_date'       => $validated['end_date'],
            'reason'         => $validated['reason'],
            'attachment'     => $attachmentPath,
            'status'         => 'pending',
        ]);

        ActivityLog::record(
            'AJUKAN_IZIN',
            'Izin Siswa',
            "Wali murid mengajukan {$validated['type']} ananda {$student->name} ({$validated['start_date']} s/d {$validated['end_date']})"
        );

        return redirect()->route('ortu.permissions.index')
            ->with('success', "Surat izin ananda {$student->name} berhasil dikirimkan ke Wali Kelas! Menunggu persetujuan.");
    }

    /**
     * Halaman Pengajuan Izin Siswa Kelas Binaan (Khusus Guru / Wali Kelas)
     */
    public function indexWalikelas(Request $request)
    {
        $user = Auth::user();
        $classroom = $user->homeroomClassroom 
            ?? (isset($user->additional_info['classroom']) ? Classroom::where('code', $user->additional_info['classroom'])->first() : null);

        $selectedStatus = $request->get('status', 'all');

        $query = StudentPermission::with(['student', 'parent', 'approver'])
            ->whereHas('student', function ($q) use ($classroom) {
                $q->where('classroom_id', $classroom?->id);
            });

        if ($selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }

        $permissions = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $stats = [
            'total'    => StudentPermission::whereHas('student', fn($q) => $q->where('classroom_id', $classroom?->id))->count(),
            'pending'  => StudentPermission::whereHas('student', fn($q) => $q->where('classroom_id', $classroom?->id))->where('status', 'pending')->count(),
            'approved' => StudentPermission::whereHas('student', fn($q) => $q->where('classroom_id', $classroom?->id))->where('status', 'approved')->count(),
            'rejected' => StudentPermission::whereHas('student', fn($q) => $q->where('classroom_id', $classroom?->id))->where('status', 'rejected')->count(),
        ];

        return view('guru.permissions.index', compact('classroom', 'permissions', 'stats', 'selectedStatus'));
    }

    /**
     * Halaman Pengajuan Izin Seluruh Sekolah (Admin & Operator)
     */
    public function indexAdmin(Request $request)
    {
        $selectedClassroom = $request->get('classroom_id', 'all');
        $selectedStatus = $request->get('status', 'all');
        $selectedType = $request->get('type', 'all');
        $search = $request->get('search');

        $filters = [
            'classroom_id' => $selectedClassroom,
            'status'       => $selectedStatus,
            'type'         => $selectedType,
            'search'       => $search,
        ];

        $permissions = StudentPermission::with(['student.classroom', 'parent', 'approver'])
            ->filter($filters)
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();

        $stats = [
            'total'    => StudentPermission::count(),
            'pending'  => StudentPermission::where('status', 'pending')->count(),
            'approved' => StudentPermission::where('status', 'approved')->count(),
            'rejected' => StudentPermission::where('status', 'rejected')->count(),
        ];

        return view('permissions.index', compact(
            'permissions',
            'classrooms',
            'stats',
            'selectedClassroom',
            'selectedStatus',
            'selectedType',
            'search'
        ));
    }

    /**
     * Pengesahan / Approval Izin oleh Wali Kelas atau Admin
     */
    public function approve(StudentPermission $permission)
    {
        $user = Auth::user();

        $permission->status = 'approved';
        $permission->approved_by = $user->id;
        $permission->approved_at = Carbon::now('Asia/Jakarta');
        $permission->approval_notes = 'Disetujui oleh ' . $user->name;
        $permission->save();

        // Otomatis sinkronisasi ke tabel presensi (attendances) untuk setiap tanggal izin
        $period = CarbonPeriod::create($permission->start_date, $permission->end_date);
        $student = $permission->student;
        $attendanceStatus = $permission->type === 'sakit' ? 'Sakit' : 'Izin';

        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            Attendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'date'       => $dateStr,
                ],
                [
                    'nisn'         => $student->nisn,
                    'checkin_time' => '07:00:00 WIB',
                    'status'       => $attendanceStatus,
                    'late_level'   => 'T-0',
                    'method'       => 'manual_nisn',
                    'notes'        => "Surat Izin Disetujui ({$permission->reason})",
                    'operator_id'  => $user->id,
                ]
            );
        }

        ActivityLog::record(
            'APPROVE_IZIN',
            'Izin Siswa',
            "Menyetujui permohonan {$permission->type} siswa: {$student->name} ({$permission->start_date->format('d/m/Y')} - {$permission->end_date->format('d/m/Y')})"
        );

        return back()->with('success', "Permohonan {$permission->type} ananda {$student->name} berhasil disahkan! Data kehadiran telah disinkronkan.");
    }

    /**
     * Penolakan Permohonan Izin
     */
    public function reject(Request $request, StudentPermission $permission)
    {
        $request->validate([
            'notes' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $student = $permission->student;

        $permission->status = 'rejected';
        $permission->approved_by = $user->id;
        $permission->approved_at = Carbon::now('Asia/Jakarta');
        $permission->approval_notes = $request->input('notes') ?: 'Permohonan ditolak oleh ' . $user->name;
        $permission->save();

        ActivityLog::record(
            'REJECT_IZIN',
            'Izin Siswa',
            "Menolak permohonan {$permission->type} siswa: {$student->name}. Alasan: {$permission->approval_notes}"
        );

        return back()->with('info', "Permohonan izin ananda {$student->name} telah ditolak.");
    }

    /**
     * Ekspor Laporan Izin Siswa ke Excel (.xlsx)
     */
    public function exportExcel(Request $request)
    {
        $selectedClassroom = $request->get('classroom_id', 'all');
        $selectedStatus = $request->get('status', 'all');
        $selectedType = $request->get('type', 'all');
        $search = $request->get('search');

        $filters = [
            'classroom_id' => $selectedClassroom,
            'status'       => $selectedStatus,
            'type'         => $selectedType,
            'search'       => $search,
        ];

        // Jika wali kelas, batasi hanya kelas asuhannya
        if (Auth::user()->isGuru()) {
            $classroom = Auth::user()->homeroomClassroom ?? (isset(Auth::user()->additional_info['classroom']) ? Classroom::where('code', Auth::user()->additional_info['classroom'])->first() : null);
            $filters['classroom_id'] = $classroom?->id ?? 'none';
        }

        $permissions = StudentPermission::with(['student.classroom', 'parent', 'approver'])
            ->filter($filters)
            ->orderBy('created_at', 'desc')
            ->get();

        $headers = [
            'no'             => 'No',
            'date_submitted' => 'Tanggal Pengajuan',
            'nisn'           => 'NISN Siswa',
            'student_name'   => 'Nama Lengkap Siswa',
            'classroom'      => 'Rombel',
            'type'           => 'Jenis Permohonan',
            'start_date'     => 'Tgl Mulai',
            'end_date'       => 'Tgl Selesai',
            'duration'       => 'Durasi (Hari)',
            'reason'         => 'Alasan / Keterangan',
            'status'         => 'Status Persetujuan',
            'approver'       => 'Disahkan Oleh',
        ];

        $rows = [];
        foreach ($permissions as $idx => $p) {
            $rows[] = [
                'no'             => $idx + 1,
                'date_submitted' => $p->created_at->translatedFormat('d/m/Y H:i'),
                'nisn'           => $p->student?->nisn ?? '-',
                'student_name'   => $p->student?->name ?? '-',
                'classroom'      => $p->student?->classroom?->code ?? '-',
                'type'           => ucfirst($p->type),
                'start_date'     => $p->start_date?->format('d/m/Y') ?? '-',
                'end_date'       => $p->end_date?->format('d/m/Y') ?? '-',
                'duration'       => $p->duration_days . ' Hari',
                'reason'         => $p->reason,
                'status'         => ucfirst($p->status),
                'approver'       => $p->approver?->name ?? '-',
            ];
        }

        ActivityLog::record('EXPORT_EXCEL', 'Izin Siswa', 'Mengunduh berkas Excel rekap izin kesiswaan');

        return ExportService::excel(
            'Rekap_Izin_Siswa_SDN_Kebonagung_' . date('Ymd_His'),
            'Rekapitulasi Permohonan Izin & Sakit Peserta Didik',
            'Dicetak: ' . date('d/m/Y H:i') . ' WIB | Total: ' . count($rows) . ' Data',
            $headers,
            $rows
        );
    }

    /**
     * Ekspor Laporan Izin Siswa ke PDF Resmi Kop Surat
     */
    public function exportPdf(Request $request)
    {
        $selectedClassroom = $request->get('classroom_id', 'all');
        $selectedStatus = $request->get('status', 'all');
        $selectedType = $request->get('type', 'all');
        $search = $request->get('search');

        $filters = [
            'classroom_id' => $selectedClassroom,
            'status'       => $selectedStatus,
            'type'         => $selectedType,
            'search'       => $search,
        ];

        if (Auth::user()->isGuru()) {
            $classroom = Auth::user()->homeroomClassroom ?? (isset(Auth::user()->additional_info['classroom']) ? Classroom::where('code', Auth::user()->additional_info['classroom'])->first() : null);
            $filters['classroom_id'] = $classroom?->id ?? 'none';
        }

        $permissions = StudentPermission::with(['student.classroom', 'parent', 'approver'])
            ->filter($filters)
            ->orderBy('created_at', 'desc')
            ->get();

        $currentClassroom = $selectedClassroom !== 'all' ? Classroom::find($selectedClassroom) : null;

        ActivityLog::record('EXPORT_PDF', 'Izin Siswa', 'Mengunduh PDF rekap izin kesiswaan');

        return ExportService::pdf(
            'Laporan_Izin_Siswa_SDN_Kebonagung_' . date('Ymd_His'),
            'exports.permissions_pdf',
            compact('permissions', 'currentClassroom', 'selectedStatus', 'selectedType'),
            'landscape'
        );
    }
}
