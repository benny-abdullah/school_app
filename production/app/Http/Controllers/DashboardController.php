<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\User;
use App\Services\CardService;
use App\Services\ExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Dashboard Kepala Sekolah (Super Admin)
     */
    public function admin()
    {
        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();
        $totalStudents = Student::where('status', 'active')->count();
        $totalClasses = Classroom::count();
        $totalTeachers = User::whereIn('role', ['guru/walikelas', 'operator', 'admin'])->count();
        $totalCapacity = Classroom::sum('capacity');
        $occupancyRate = $totalCapacity > 0 ? round(($totalStudents / $totalCapacity) * 100, 1) : 0;

        $currentTimeWib = Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y - H:i:s') . ' WIB';

        // Statistik Gender Siswa Riil
        $genderStats = [
            'male'   => Student::where('gender', 'L')->count(),
            'female' => Student::where('gender', 'P')->count(),
        ];

        // Statistik Agama Siswa Riil
        $religionStats = Student::selectRaw('religion, COUNT(*) as count')
            ->groupBy('religion')
            ->orderBy('count', 'desc')
            ->pluck('count', 'religion')
            ->toArray();

        // Distribusi 28 Rombel
        $rombelLabels = $classrooms->pluck('code')->toArray();
        $rombelData = $classrooms->pluck('total_students')->toArray();

        // Statistik GTK Riil
        $gtkStats = [
            'pns'     => User::whereIn('role', ['guru/walikelas', 'operator', 'admin'])->where('employment_status', 'PNS')->count(),
            'pppk'    => User::whereIn('role', ['guru/walikelas', 'operator', 'admin'])->where('employment_status', 'like', 'PPPK%')->count(),
            'wali'    => Classroom::whereNotNull('homeroom_teacher_id')->count(),
        ];

        // Statistik Presensi Riil Hari Ini dari Database MySQL
        $today = Carbon::today('Asia/Jakarta');
        $todayAttendances = Attendance::whereDate('date', $today)->get();
        $presentCount = $todayAttendances->where('status', 'Hadir')->count();
        $lateCount = $todayAttendances->where('status', 'Terlambat')->count();
        $sickPermCount = $todayAttendances->whereIn('status', ['Izin', 'Sakit'])->count();
        $alpaCount = $todayAttendances->where('status', 'Alpa')->count();
        $attendanceRate = $totalStudents > 0 ? round((($presentCount + $lateCount) / $totalStudents) * 100, 1) : 0;

        $attendanceStats = [
            'total'           => $totalStudents,
            'present'         => $presentCount,
            'late'            => $lateCount,
            'sick_permission' => $sickPermCount,
            'absent'          => $alpaCount,
            'rate'            => $attendanceRate,
        ];

        return view('admin.dashboard', compact(
            'classrooms',
            'totalStudents',
            'totalClasses',
            'totalTeachers',
            'totalCapacity',
            'occupancyRate',
            'currentTimeWib',
            'attendanceStats',
            'genderStats',
            'religionStats',
            'rombelLabels',
            'rombelData',
            'gtkStats'
        ));
    }

    /**
     * Dashboard Operator Sekolah & Tata Usaha (Dapodik, Master 29 Kelas, Kartu)
     */
    public function operator(Request $request)
    {
        $selectedGrade = $request->get('grade', 'all');

        $query = Classroom::orderBy('grade_level')->orderBy('section');
        if ($selectedGrade !== 'all') {
            $query->where('grade_level', $selectedGrade);
        }
        $classrooms = $query->get();

        $totalStudents = Student::where('status', 'active')->count();
        $totalClasses = Classroom::count();
        $totalGtk = User::whereIn('role', ['guru/walikelas', 'operator', 'admin'])->count();
        $totalCapacity = Classroom::sum('capacity');

        // Statistik Gender Siswa
        $genderStats = [
            'male'   => Student::where('gender', 'L')->count(),
            'female' => Student::where('gender', 'P')->count(),
        ];

        $allClassrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();
        $rombelLabels = $allClassrooms->pluck('code')->toArray();
        $rombelData = $allClassrooms->pluck('total_students')->toArray();

        // Breakdown per tingkat
        $gradeCounts = Classroom::selectRaw('grade_level, COUNT(*) as total_classes, SUM(total_students) as students_count')
            ->groupBy('grade_level')
            ->orderBy('grade_level')
            ->get();

        return view('operator.dashboard', compact(
            'classrooms',
            'totalStudents',
            'totalClasses',
            'totalGtk',
            'totalCapacity',
            'genderStats',
            'rombelLabels',
            'rombelData',
            'gradeCounts',
            'selectedGrade'
        ));
    }

    /**
     * Resolusi rombel dan presensi kesiswaan guru yang sedang aktif
     */
    protected function getGuruClassroomAndStudents(): array
    {
        $user = Auth::user();
        $classroom = $user->homeroomClassroom 
            ?? Classroom::where('code', $user->additional_info['classroom'] ?? '5A')->first();

        if (!$classroom) {
            $classroom = Classroom::first();
        }

        $today = Carbon::today('Asia/Jakarta');

        // Ambil seluruh siswa aktif di rombel binaan beserta data presensi riil hari ini
        $realStudents = \App\Models\Student::where('classroom_id', $classroom?->id)
            ->with(['todayAttendance'])
            ->orderBy('name')
            ->get();

        $students = $realStudents->map(function ($s) {
            $att = $s->todayAttendance;

            if ($att) {
                $status = $att->status; // 'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'
                $time = $att->checkin_time ? ($att->checkin_time . (str_contains($att->checkin_time, 'WIB') ? '' : ' WIB')) : '-';
                $notes = $att->notes ?? ($att->status === 'Terlambat' ? 'Terlambat ' . ($att->late_minutes ?? 0) . ' Menit' : 'Tepat Waktu');
            } else {
                $status = 'Belum Hadir';
                $time = '--:-- WIB';
                $notes = 'Belum Melakukan Presensi';
            }

            return [
                'id'     => $s->id,
                'nisn'   => $s->nisn,
                'name'   => $s->name,
                'gender' => $s->gender,
                'status' => $status,
                'time'   => $time,
                'notes'  => $notes,
                'photo'  => $s->photo,
            ];
        })->toArray();

        // Hitung statistik presensi rombel hari ini dari basis data
        $stats = [
            'total_students' => count($students),
            'present_count'  => collect($students)->where('status', 'Hadir')->count(),
            'late_count'     => collect($students)->where('status', 'Terlambat')->count(),
            'sick_permission'=> collect($students)->whereIn('status', ['Izin', 'Sakit'])->count(),
            'unattended'     => collect($students)->where('status', 'Belum Hadir')->count(),
        ];

        return [$user, $classroom, $students, $stats];
    }

    /**
     * Dashboard Guru & Wali Kelas (Dinamis Berdasarkan Relasi Database Rombel & Tabel Attendances)
     */
    public function guru()
    {
        [$user, $classroom, $students5A, $stats] = $this->getGuruClassroomAndStudents();
        return view('guru.dashboard', compact('classroom', 'students5A', 'stats'));
    }

    /**
     * Ekspor Jurnal Presensi Kelas ke Format PDF Resmi Kop Surat
     */
    public function exportGuruAttendancePdf()
    {
        [$teacher, $classroom, $students] = $this->getGuruClassroomAndStudents();
        $classCode = $classroom->code ?? 'Binaan';

        return ExportService::pdf(
            "Jurnal_Presensi_Kelas_{$classCode}_" . date('Ymd_His'),
            'exports.guru_attendance_pdf',
            compact('teacher', 'classroom', 'students'),
            'portrait'
        );
    }

    /**
     * Ekspor Jurnal Presensi Kelas ke Format Excel (.xlsx)
     */
    public function exportGuruAttendanceExcel()
    {
        [$teacher, $classroom, $students] = $this->getGuruClassroomAndStudents();
        $classCode = $classroom->code ?? 'Binaan';

        $headers = [
            'no'     => 'No',
            'nisn'   => 'NISN Siswa',
            'name'   => 'Nama Lengkap Siswa',
            'gender' => 'L/P',
            'time'   => 'Waktu Scan Presensi',
            'status' => 'Status Kehadiran',
            'notes'  => 'Catatan / Keterangan',
        ];

        $rows = array_map(function ($s, $idx) {
            return [
                'no'     => $idx + 1,
                'nisn'   => $s['nisn'],
                'name'   => $s['name'],
                'gender' => $s['gender'],
                'time'   => $s['time'],
                'status' => $s['status'],
                'notes'  => $s['notes'] ?? '-',
            ];
        }, $students, array_keys($students));

        return ExportService::excel(
            "Jurnal_Presensi_Kelas_{$classCode}_" . date('Ymd_His'),
            "Jurnal Presensi & Kehadiran Siswa Kelas {$classCode}",
            "Wali Kelas: {$teacher->name} (NIP. " . ($teacher->nip_nuptk ?? '-') . ")",
            $headers,
            $rows
        );
    }

    /**
     * Dashboard Portal Orang Tua & Siswa (100% Dinamis dari Tabel Attendances & Students)
     */
    public function orangtua()
    {
        $user = Auth::user();
        $studentNisn = $user->nisn ?? ($user->additional_info['student_nisn'] ?? $user->username);

        $student = Student::with(['classroom', 'todayAttendance.operator'])
            ->where('nisn', $studentNisn)
            ->first();

        // Fallback jika belum terikat
        if (!$student && isset($user->additional_info['student_name'])) {
            $student = Student::with(['classroom', 'todayAttendance.operator'])
                ->where('name', $user->additional_info['student_name'])
                ->first();
        }

        if (!$student) {
            $student = Student::with(['classroom', 'todayAttendance.operator'])->first();
        }

        $studentName = $student?->name ?? 'Ananda';
        $studentNisn = $student?->nisn ?? '-';
        $classroom = $student?->classroom;
        $classroomCode = $classroom?->code ?? '-';

        // 1. Presensi Riil Hari Ini
        $todayAttendance = $student 
            ? Attendance::where('student_id', $student->id)
                ->whereDate('date', Carbon::today('Asia/Jakarta'))
                ->first()
            : null;

        // 2. Riwayat Kehadiran Riil Siswa (Paling Baru)
        $attendanceHistory = $student 
            ? Attendance::where('student_id', $student->id)
                ->orderBy('date', 'desc')
                ->orderBy('checkin_time', 'desc')
                ->take(7)
                ->get()
            : collect();

        // 3. Statistik Kehadiran Siswa
        $totalScanned = $student ? Attendance::where('student_id', $student->id)->count() : 0;
        $totalOntime = $student ? Attendance::where('student_id', $student->id)->where('status', 'Hadir')->where('late_level', 'T-0')->count() : 0;
        $attendanceRate = $totalScanned > 0 ? round(($totalOntime / $totalScanned) * 100, 1) : 100;

        // 4. Pratinjau Kartu Siswa Digital CR-80
        $barcodeSvg = $student ? CardService::generateBarcodeSvg($student->nisn) : null;
        $qrCodeSvg = $student ? CardService::generateQrCodeSvg(CardService::getStudentPayload($student)) : null;

        return view('ortu.dashboard', compact(
            'user',
            'student',
            'studentName',
            'studentNisn',
            'classroomCode',
            'classroom',
            'todayAttendance',
            'attendanceHistory',
            'attendanceRate',
            'totalScanned',
            'barcodeSvg',
            'qrCodeSvg'
        ));
    }
}
