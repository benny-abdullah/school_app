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
     * Menampilkan seluruh siswa aktif sesuai filter (baik yang sudah scan maupun yang belum)
     * Akses: Role Admin (Kepala Sekolah) & Operator Sekolah
     */
    public function index(Request $request)
    {
        $selectedDate = $request->get('date', Carbon::today('Asia/Jakarta')->format('Y-m-d'));
        $selectedClassroom = $request->get('classroom_id', 'all');
        $selectedStatus = $request->get('status', 'all');
        $search = trim($request->get('search', ''));

        // Query basis: Seluruh siswa aktif, dimuat bersama kelas dan presensi pada tanggal terpilih
        $query = Student::with([
            'classroom',
            'attendances' => function ($q) use ($selectedDate) {
                $q->whereDate('date', $selectedDate)->with('operator');
            }
        ])->where('status', 'active');

        // Filter Rombongan Belajar (Kelas)
        if ($selectedClassroom !== 'all') {
            $query->where('classroom_id', $selectedClassroom);
        }

        // Filter Pencarian Nama / NISN
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Filter Status Kehadiran
        if ($selectedStatus === 'Belum') {
            // Hanya siswa yang BELUM presensi pada tanggal tersebut
            $query->whereDoesntHave('attendances', function ($q) use ($selectedDate) {
                $q->whereDate('date', $selectedDate);
            });
        } elseif ($selectedStatus !== 'all') {
            // Siswa yang sudah memiliki status tertentu pada tanggal tersebut
            $query->whereHas('attendances', function ($q) use ($selectedDate, $selectedStatus) {
                $q->whereDate('date', $selectedDate)->where('status', $selectedStatus);
            });
        }

        $students = $query->orderBy('classroom_id')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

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
            'students',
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
        $search = trim($request->get('search', ''));

        $query = Student::with([
            'classroom',
            'attendances' => function ($q) use ($selectedDate) {
                $q->whereDate('date', $selectedDate)->with('operator');
            }
        ])->where('status', 'active');

        if ($selectedClassroom !== 'all') {
            $query->where('classroom_id', $selectedClassroom);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }
        if ($selectedStatus === 'Belum') {
            $query->whereDoesntHave('attendances', function ($q) use ($selectedDate) {
                $q->whereDate('date', $selectedDate);
            });
        } elseif ($selectedStatus !== 'all') {
            $query->whereHas('attendances', function ($q) use ($selectedDate, $selectedStatus) {
                $q->whereDate('date', $selectedDate)->where('status', $selectedStatus);
            });
        }

        $students = $query->orderBy('classroom_id')->orderBy('name')->get();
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
        foreach ($students as $idx => $st) {
            $att = $st->attendances->first();
            $rows[] = [
                'no'           => $idx + 1,
                'date'         => Carbon::parse($selectedDate)->translatedFormat('d/m/Y'),
                'nisn'         => $st->nisn,
                'name'         => $st->name,
                'classroom'    => $st->classroom?->code ?? '-',
                'checkin_time' => $att?->checkin_time ?? '-',
                'checkout_time'=> $att?->checkout_time ?? '-',
                'status'       => $att?->status ?? 'Belum Presensi',
                'method'       => $att ? str_replace('_', ' ', $att->method ?? 'Scanner') : 'Belum Scan',
                'notes'        => $att?->notes ?? '-',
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
        $search = trim($request->get('search', ''));

        $query = Student::with([
            'classroom',
            'attendances' => function ($q) use ($selectedDate) {
                $q->whereDate('date', $selectedDate)->with('operator');
            }
        ])->where('status', 'active');

        if ($selectedClassroom !== 'all') {
            $query->where('classroom_id', $selectedClassroom);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }
        if ($selectedStatus === 'Belum') {
            $query->whereDoesntHave('attendances', function ($q) use ($selectedDate) {
                $q->whereDate('date', $selectedDate);
            });
        } elseif ($selectedStatus !== 'all') {
            $query->whereHas('attendances', function ($q) use ($selectedDate, $selectedStatus) {
                $q->whereDate('date', $selectedDate)->where('status', $selectedStatus);
            });
        }

        $students = $query->orderBy('classroom_id')->orderBy('name')->get();
        $currentClassroom = $selectedClassroom !== 'all' ? Classroom::find($selectedClassroom) : null;

        $attendances = $students->map(function ($student) {
            $att = $student->attendances->first();
            return (object) [
                'nisn'          => $student->nisn,
                'student'       => $student,
                'checkin_time'  => $att?->checkin_time ?? '-',
                'checkout_time' => $att?->checkout_time ?? '-',
                'status'        => $att?->status ?? 'Belum Hadir',
                'method'        => $att ? str_replace('_', ' ', $att->method ?? 'Scanner') : 'Belum Scan',
                'notes'         => $att?->notes ?? '-',
            ];
        });

        ActivityLog::record('EXPORT_PDF', 'Presensi Siswa', 'Mengunduh PDF presensi tanggal ' . $selectedDate);

        return ExportService::pdf(
            'Laporan_Presensi_SDN_Kebonagung_' . date('Ymd_His'),
            'exports.attendances_pdf',
            compact('attendances', 'selectedDate', 'currentClassroom', 'selectedStatus'),
            'landscape'
        );
    }

    /**
     * Tampilkan Rekapitulasi Presensi Khusus Rombel Binaan Wali Kelas
     * Akses: Role Guru / Wali Kelas (Data Terisolasi Hanya Siswa di Rombelnya)
     */
    public function rekapWalikelas(Request $request)
    {
        $user = Auth::user();
        $classroom = $user->homeroomClassroom 
            ?? Classroom::where('code', $user->additional_info['classroom'] ?? '5A')->first();

        if (!$classroom) {
            $classroom = Classroom::first();
        }

        $selectedMonth = $request->get('month', Carbon::today('Asia/Jakarta')->format('Y-m'));
        $selectedStatus = $request->get('status', 'all');
        $search = $request->get('search');

        $yearMonth = explode('-', $selectedMonth);
        $year = (int)($yearMonth[0] ?? date('Y'));
        $month = (int)($yearMonth[1] ?? date('m'));

        $query = Attendance::with(['student', 'operator'])
            ->whereHas('student', function ($q) use ($classroom) {
                $q->where('classroom_id', $classroom->id);
            })
            ->whereYear('date', $year)
            ->whereMonth('date', $month);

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

        $attendances = $query->orderBy('date', 'desc')->orderBy('checkin_time', 'desc')->paginate(25)->withQueryString();

        // Statistik Bulanan Rombel
        $monthRecords = Attendance::whereHas('student', function ($q) use ($classroom) {
            $q->where('classroom_id', $classroom->id);
        })
        ->whereYear('date', $year)
        ->whereMonth('date', $month)
        ->get();

        $totalActiveStudents = Student::where('classroom_id', $classroom->id)->where('status', 'active')->count();
        $totalPresent = $monthRecords->where('status', 'Hadir')->count();
        $totalLate = $monthRecords->where('status', 'Terlambat')->count();
        $totalSick = $monthRecords->where('status', 'Sakit')->count();
        $totalPermission = $monthRecords->where('status', 'Izin')->count();
        $totalAlpa = $monthRecords->where('status', 'Alpa')->count();
        $totalRecords = $monthRecords->count();

        $stats = [
            'total_students'   => $totalActiveStudents,
            'total_records'    => $totalRecords,
            'present'          => $totalPresent,
            'late'             => $totalLate,
            'sick'             => $totalSick,
            'permission'       => $totalPermission,
            'alpa'             => $totalAlpa,
            'ontime_rate'      => $totalRecords > 0 ? round(($totalPresent / $totalRecords) * 100, 1) : 100,
        ];

        $monthLabel = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        return view('guru.attendances.rekap', compact(
            'classroom',
            'attendances',
            'stats',
            'selectedMonth',
            'selectedStatus',
            'search',
            'monthLabel'
        ));
    }

    /**
     * Ekspor Rekap Presensi Rombel Wali Kelas ke Excel (.xlsx)
     */
    public function exportWalikelasExcel(Request $request)
    {
        $user = Auth::user();
        $classroom = $user->homeroomClassroom 
            ?? Classroom::where('code', $user->additional_info['classroom'] ?? '5A')->first();

        $selectedMonth = $request->get('month', Carbon::today('Asia/Jakarta')->format('Y-m'));
        $selectedStatus = $request->get('status', 'all');
        $search = $request->get('search');

        $yearMonth = explode('-', $selectedMonth);
        $year = (int)($yearMonth[0] ?? date('Y'));
        $month = (int)($yearMonth[1] ?? date('m'));

        $query = Attendance::with(['student', 'operator'])
            ->whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))
            ->whereYear('date', $year)
            ->whereMonth('date', $month);

        if ($selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhereHas('student', fn($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        $attendances = $query->orderBy('date', 'desc')->get();

        $headers = [
            'no'           => 'No',
            'date'         => 'Tanggal',
            'nisn'         => 'NISN Siswa',
            'name'         => 'Nama Lengkap Siswa',
            'checkin_time' => 'Jam Masuk',
            'checkout_time'=> 'Jam Pulang',
            'status'       => 'Status Kehadiran',
            'late_minutes' => 'Keterlambatan (Mnt)',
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
                'checkin_time' => $att->checkin_time ?? '-',
                'checkout_time'=> $att->checkout_time ?? '-',
                'status'       => $att->status,
                'late_minutes' => $att->late_minutes ?? 0,
                'method'       => $att->method ?? 'Scanner',
                'notes'        => $att->notes ?? '-',
            ];
        }

        $monthLabel = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');
        ActivityLog::record('EXPORT_EXCEL', 'Rekap Presensi Guru', "Mengunduh rekap presensi kelas {$classroom->code} periode {$monthLabel}");

        return ExportService::excel(
            "Rekap_Presensi_Kelas_{$classroom->code}_{$selectedMonth}",
            "Rekapitulasi Presensi Siswa Kelas {$classroom->name}",
            "Bulan: {$monthLabel} | Wali Kelas: {$user->name}",
            $headers,
            $rows
        );
    }

    /**
     * Ekspor Rekap Presensi Rombel Wali Kelas ke PDF Kop Surat
     */
    public function exportWalikelasPdf(Request $request)
    {
        $user = Auth::user();
        $classroom = $user->homeroomClassroom 
            ?? Classroom::where('code', $user->additional_info['classroom'] ?? '5A')->first();

        $selectedMonth = $request->get('month', Carbon::today('Asia/Jakarta')->format('Y-m'));
        $selectedStatus = $request->get('status', 'all');
        $search = $request->get('search');

        $yearMonth = explode('-', $selectedMonth);
        $year = (int)($yearMonth[0] ?? date('Y'));
        $month = (int)($yearMonth[1] ?? date('m'));

        $query = Attendance::with(['student', 'operator'])
            ->whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))
            ->whereYear('date', $year)
            ->whereMonth('date', $month);

        if ($selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nisn', 'like', "%{$search}%")
                  ->orWhereHas('student', fn($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        $attendances = $query->orderBy('date', 'desc')->get();
        $monthLabel = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        ActivityLog::record('EXPORT_PDF', 'Rekap Presensi Guru', "Mengunduh PDF rekap presensi kelas {$classroom->code} periode {$monthLabel}");

        return ExportService::pdf(
            "Laporan_Presensi_Kelas_{$classroom->code}_{$selectedMonth}",
            'exports.walikelas_attendance_pdf',
            compact('attendances', 'classroom', 'user', 'monthLabel', 'selectedMonth', 'selectedStatus'),
            'landscape'
        );
    }

    /**
     * Tampilkan Rekapitulasi Presensi Khusus Anak Kandung / Wali Murid
     * Akses: Role Orang Tua / Wali Murid (Zero IDOR - Terisolasi 100% Hanya Anak Sendiri)
     */
    public function rekapOrtu(Request $request)
    {
        $user = Auth::user();
        $studentNisn = $user->nisn ?? ($user->additional_info['student_nisn'] ?? $user->username);

        $student = Student::with('classroom')->where('nisn', $studentNisn)->first();
        if (!$student && isset($user->additional_info['student_name'])) {
            $student = Student::with('classroom')->where('name', $user->additional_info['student_name'])->first();
        }

        $selectedMonth = $request->get('month', Carbon::today('Asia/Jakarta')->format('Y-m'));
        $selectedStatus = $request->get('status', 'all');

        $yearMonth = explode('-', $selectedMonth);
        $year = (int)($yearMonth[0] ?? date('Y'));
        $month = (int)($yearMonth[1] ?? date('m'));

        $attendances = collect();
        $stats = [
            'total_recorded' => 0,
            'present'        => 0,
            'late'           => 0,
            'sick'           => 0,
            'permission'     => 0,
            'alpa'           => 0,
            'rate'           => 100,
        ];

        if ($student) {
            $query = Attendance::where('student_id', $student->id)
                ->whereYear('date', $year)
                ->whereMonth('date', $month);

            if ($selectedStatus !== 'all') {
                $query->where('status', $selectedStatus);
            }

            $attendances = $query->orderBy('date', 'desc')->paginate(31)->withQueryString();

            // Hitung statistik bulanan
            $allMonthly = Attendance::where('student_id', $student->id)
                ->whereYear('date', $year)
                ->whereMonth('date', $month)
                ->get();

            $totalRec = $allMonthly->count();
            $pres = $allMonthly->where('status', 'Hadir')->count();
            $late = $allMonthly->where('status', 'Terlambat')->count();
            $sick = $allMonthly->where('status', 'Sakit')->count();
            $perm = $allMonthly->where('status', 'Izin')->count();
            $alpa = $allMonthly->where('status', 'Alpa')->count();

            $stats = [
                'total_recorded' => $totalRec,
                'present'        => $pres,
                'late'           => $late,
                'sick'           => $sick,
                'permission'     => $perm,
                'alpa'           => $alpa,
                'rate'           => $totalRec > 0 ? round((($pres + $late) / $totalRec) * 100, 1) : 100,
            ];
        }

        $monthLabel = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        return view('ortu.attendances.rekap', compact(
            'student',
            'attendances',
            'stats',
            'selectedMonth',
            'selectedStatus',
            'monthLabel'
        ));
    }

    /**
     * Ekspor Slip Presensi Bulanan Siswa (Orang Tua) ke PDF Kop Surat
     */
    public function exportOrtuPdf(Request $request)
    {
        $user = Auth::user();
        $studentNisn = $user->nisn ?? ($user->additional_info['student_nisn'] ?? $user->username);

        $student = Student::with('classroom')->where('nisn', $studentNisn)->first();
        if (!$student && isset($user->additional_info['student_name'])) {
            $student = Student::with('classroom')->where('name', $user->additional_info['student_name'])->first();
        }

        abort_if(!$student, 404, 'Data ananda peserta didik tidak ditemukan.');

        $selectedMonth = $request->get('month', Carbon::today('Asia/Jakarta')->format('Y-m'));
        $yearMonth = explode('-', $selectedMonth);
        $year = (int)($yearMonth[0] ?? date('Y'));
        $month = (int)($yearMonth[1] ?? date('m'));

        $attendances = Attendance::where('student_id', $student->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'asc')
            ->get();

        $monthLabel = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        ActivityLog::record('EXPORT_PDF', 'Rekap Presensi Ortu', "Mengunduh slip presensi ananda {$student->name} bulan {$monthLabel}");

        return ExportService::pdf(
            "Slip_Presensi_{$student->nisn}_{$selectedMonth}",
            'exports.ortu_attendance_pdf',
            compact('attendances', 'student', 'user', 'monthLabel', 'selectedMonth'),
            'portrait'
        );
    }
}
