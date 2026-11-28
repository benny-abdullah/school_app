<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use App\Services\ExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Tampilkan Direktori Rekapitulasi Presensi & Kehadiran Siswa
     * Akses: Role Admin (Kepala Sekolah) & Operator Sekolah
     */
    public function index(Request $request)
    {
        $selectedDate = $request->get('date', Carbon::today('Asia/Jakarta')->format('Y-m-d'));
        $selectedClassroom = $request->get('classroom_id', 'all');
        $selectedStatus = $request->get('status', 'all');
        $search = $request->get('search');

        $query = Attendance::with(['student.classroom', 'operator'])
            ->whereDate('date', $selectedDate);

        if ($selectedClassroom !== 'all') {
            $query->whereHas('student', function ($q) use ($selectedClassroom) {
                $q->where('classroom_id', $selectedClassroom);
            });
        }

        if ($selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhereHas('student', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $attendances = $query->orderBy('updated_at', 'desc')->paginate(20)->withQueryString();

        // Hitung statistik kehadiran pada tanggal terpilih
        $classroomsQuery = Student::where('status', 'active');
        if ($selectedClassroom !== 'all') {
            $classroomsQuery->where('classroom_id', $selectedClassroom);
        }
        $totalActiveStudents = $classroomsQuery->count();

        $allDateAttendances = Attendance::whereDate('date', $selectedDate);
        if ($selectedClassroom !== 'all') {
            $allDateAttendances->whereHas('student', function ($q) use ($selectedClassroom) {
                $q->where('classroom_id', $selectedClassroom);
            });
        }
        $dateAttendancesCollection = $allDateAttendances->get();

        $presentCount = $dateAttendancesCollection->where('status', 'Hadir')->count();
        $lateCount = $dateAttendancesCollection->where('status', 'Terlambat')->count();
        $sickCount = $dateAttendancesCollection->where('status', 'Sakit')->count();
        $permCount = $dateAttendancesCollection->where('status', 'Izin')->count();
        $alpaCount = $dateAttendancesCollection->where('status', 'Alpa')->count();
        $totalRecorded = $dateAttendancesCollection->count();
        $unattendedCount = max(0, $totalActiveStudents - $totalRecorded);
        $attendanceRate = $totalActiveStudents > 0 ? round((($presentCount + $lateCount) / $totalActiveStudents) * 100, 1) : 0;

        $stats = [
            'total_students'  => $totalActiveStudents,
            'total_recorded'  => $totalRecorded,
            'present'         => $presentCount,
            'late'            => $lateCount,
            'sick'            => $sickCount,
            'permission'      => $permCount,
            'alpa'            => $alpaCount,
            'unattended'      => $unattendedCount,
            'rate'            => $attendanceRate,
        ];

        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();

        return view('attendances.index', compact(
            'attendances',
            'stats',
            'classrooms',
            'selectedDate',
            'selectedClassroom',
            'selectedStatus',
            'search'
        ));
    }

    /**
     * Input Manual Presensi Siswa (Sakit, Izin, Hadir, Alpa) oleh Operator / Admin
     */
    public function storeManual(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date'       => 'required|date',
            'status'     => 'required|in:Hadir,Terlambat,Izin,Sakit,Alpa',
            'notes'      => 'nullable|string|max:255',
        ], [
            'student_id.required' => 'Pilih siswa terlebih dahulu.',
            'date.required'       => 'Tanggal presensi wajib diisi.',
            'status.required'     => 'Status kehadiran wajib dipilih.',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $operator = Auth::user();

        $attendance = Attendance::updateOrCreate(
            [
                'student_id' => $student->id,
                'date'       => $validated['date'],
            ],
            [
                'nisn'         => $student->nisn,
                'checkin_time' => Carbon::now('Asia/Jakarta')->format('H:i:s') . ' WIB',
                'status'       => $validated['status'],
                'late_level'   => $validated['status'] === 'Terlambat' ? 'T-1' : 'T-0',
                'method'       => 'manual_nisn',
                'notes'        => $validated['notes'] ?: ('Dicatat manual oleh ' . $operator->name),
                'operator_id'  => $operator->id,
            ]
        );

        ActivityLog::record(
            'MANUAL_ATTENDANCE',
            'Presensi Siswa',
            "Mencatat presensi manual: {$student->name} (NISN: {$student->nisn}) Status: {$validated['status']} tanggal {$validated['date']}"
        );

        return back()->with('success', "Presensi {$student->name} berhasil diperbarui menjadi status '{$validated['status']}'!");
    }

    /**
     * Ekspor Rekap Presensi ke Berkas Excel (.xlsx)
     */
    public function exportExcel(Request $request)
    {
        $selectedDate = $request->get('date', Carbon::today('Asia/Jakarta')->format('Y-m-d'));
        $selectedClassroom = $request->get('classroom_id', 'all');
        $selectedStatus = $request->get('status', 'all');
        $search = $request->get('search');

        $query = Attendance::with(['student.classroom', 'operator'])->whereDate('date', $selectedDate);

        if ($selectedClassroom !== 'all') {
            $query->whereHas('student', function ($q) use ($selectedClassroom) {
                $q->where('classroom_id', $selectedClassroom);
            });
        }
        if ($selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhereHas('student', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $attendances = $query->orderBy('updated_at', 'desc')->get();
        $classroom = $selectedClassroom !== 'all' ? Classroom::find($selectedClassroom) : null;

        $headers = [
            'no'           => 'No',
            'date'         => 'Tanggal',
            'nisn'         => 'NISN Siswa',
            'name'         => 'Nama Lengkap Siswa',
            'classroom'    => 'Rombel',
            'checkin_time' => 'Jam Masuk',
            'checkout_time'=> 'Jam Pulang',
            'status'       => 'Status Kehadiran',
            'method'       => 'Metode Scan',
            'notes'        => 'Keterangan',
        ];

        $rows = [];
        foreach ($attendances as $idx => $att) {
            $rows[] = [
                'no'           => $idx + 1,
                'date'         => Carbon::parse($att->date)->translatedFormat('d/m/Y'),
                'nisn'         => $att->nisn,
                'name'         => $att->student?->name ?? '-',
                'classroom'    => $att->student?->classroom?->code ?? '-',
                'checkin_time' => $att->checkin_time ?? '-',
                'checkout_time'=> $att->checkout_time ?? '-',
                'status'       => $att->status,
                'method'       => $att->method ?? 'Scanner',
                'notes'        => $att->notes ?? '-',
            ];
        }

        ActivityLog::record('EXPORT_EXCEL', 'Presensi Siswa', 'Mengunduh rekap presensi tanggal ' . $selectedDate);

        return ExportService::excel(
            'Rekap_Presensi_SDN_Kebonagung_' . date('Ymd_His'),
            'Jurnal Presensi Peserta Didik SDN Kebonagung',
            'Tanggal: ' . Carbon::parse($selectedDate)->translatedFormat('l, d F Y') . ' | Rombel: ' . ($classroom?->name ?? 'Seluruh Kelas'),
            $headers,
            $rows
        );
    }

    /**
     * Ekspor Laporan Presensi Resmi ke Format PDF Kop Surat
     */
    public function exportPdf(Request $request)
    {
        $selectedDate = $request->get('date', Carbon::today('Asia/Jakarta')->format('Y-m-d'));
        $selectedClassroom = $request->get('classroom_id', 'all');
        $selectedStatus = $request->get('status', 'all');
        $search = $request->get('search');

        $query = Attendance::with(['student.classroom', 'operator'])->whereDate('date', $selectedDate);

        if ($selectedClassroom !== 'all') {
            $query->whereHas('student', function ($q) use ($selectedClassroom) {
                $q->where('classroom_id', $selectedClassroom);
            });
        }
        if ($selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhereHas('student', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $attendances = $query->orderBy('updated_at', 'desc')->get();
        $currentClassroom = $selectedClassroom !== 'all' ? Classroom::find($selectedClassroom) : null;

        ActivityLog::record('EXPORT_PDF', 'Presensi Siswa', 'Mengunduh PDF presensi tanggal ' . $selectedDate);

        return ExportService::pdf(
            'Laporan_Presensi_SDN_Kebonagung_' . date('Ymd_His'),
            'exports.attendances_pdf',
            compact('attendances', 'selectedDate', 'currentClassroom', 'selectedStatus'),
            'landscape'
        );
    }
}
