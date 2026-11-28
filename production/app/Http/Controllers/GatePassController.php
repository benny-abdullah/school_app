<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\GatePass;
use App\Models\Student;
use App\Services\ExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GatePassController extends Controller
{
    /**
     * Direktori Surat Izin Keluar Gerbang (Gate Passes)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $selectedStatus = $request->get('status', 'all');
        $selectedReason = $request->get('reason', 'all');
        $selectedClassroom = $request->get('classroom_id', 'all');
        $selectedDate = $request->get('date', Carbon::today('Asia/Jakarta')->format('Y-m-d'));
        $search = $request->get('search', '');

        $filters = [
            'status'       => $selectedStatus,
            'reason'       => $selectedReason,
            'classroom_id' => $selectedClassroom,
            'date'         => $selectedDate,
            'search'       => $search,
        ];

        // Jika Guru / Wali Kelas bukan admin/operator, filter ke kelas binaannya
        if ($user->isGuru() && !$request->has('all_classes')) {
            $classroom = $user->homeroomClassroom 
                ?? (isset($user->additional_info['classroom']) ? Classroom::where('code', $user->additional_info['classroom'])->first() : null);
            if ($classroom) {
                $filters['classroom_id'] = $classroom->id;
            }
        }

        $passes = GatePass::with(['student.classroom', 'issuer', 'gateOperator'])
            ->filter($filters)
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();

        // Statistik Gate Pass Hari Ini
        $todayPasses = GatePass::whereDate('created_at', $selectedDate)->get();
        $stats = [
            'total'     => $todayPasses->count(),
            'issued'    => $todayPasses->where('status', 'issued')->count(),
            'departed'  => $todayPasses->where('status', 'departed')->count(),
            'cancelled' => $todayPasses->where('status', 'cancelled')->count(),
        ];

        return view('gate_passes.index', compact(
            'passes',
            'classrooms',
            'stats',
            'selectedStatus',
            'selectedReason',
            'selectedClassroom',
            'selectedDate',
            'search',
            'user'
        ));
    }

    /**
     * Formulir Penerbitan Gate Pass Baru
     */
    public function create(Request $request)
    {
        $classrooms = Classroom::orderBy('grade_level')->orderBy('section')->get();
        $selectedStudentId = $request->get('student_id');
        $selectedStudent = $selectedStudentId ? Student::with('classroom')->find($selectedStudentId) : null;
        $defaultTime = Carbon::now('Asia/Jakarta')->format('H:i');

        return view('gate_passes.create', compact('classrooms', 'selectedStudent', 'defaultTime'));
    }

    /**
     * Simpan & Terbitkan Gate Pass Baru
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'student_id'      => 'required|exists:students,id',
            'reason_category' => 'required|in:sakit_uks,keperluan_keluarga,tugas_sekolah_lomba,dispensasi_khusus',
            'departure_time'  => 'required',
            'escort_name'     => 'required|string|max:150',
            'escort_relation' => 'required|string|max:100',
            'escort_phone'    => 'nullable|string|max:30',
            'notes'           => 'nullable|string|max:500',
        ]);

        $student = Student::with('classroom')->findOrFail($validated['student_id']);

        $gatePass = new GatePass();
        $gatePass->pass_number = GatePass::generatePassNumber();
        $gatePass->student_id = $student->id;
        $gatePass->classroom_id = $student->classroom_id ?? 1;
        $gatePass->reason_category = $validated['reason_category'];
        $gatePass->departure_time = $validated['departure_time'];
        $gatePass->escort_name = $validated['escort_name'];
        $gatePass->escort_relation = $validated['escort_relation'];
        $gatePass->escort_phone = $validated['escort_phone'] ?? null;
        $gatePass->notes = $validated['notes'] ?? null;
        $gatePass->issued_by = $user->id;
        $gatePass->status = 'issued';
        $gatePass->save();

        ActivityLog::record(
            'TERBITKAN_GATE_PASS',
            'Gate Pass Gerbang',
            "Menerbitkan Izin Keluar Gerbang {$gatePass->pass_number} untuk ananda {$student->name} (Penjemput: {$gatePass->escort_name})"
        );

        return redirect()->route('gate_passes.show', $gatePass->id)
            ->with('success', "Surat Izin Keluar Gerbang ({$gatePass->pass_number}) berhasil diterbitkan! Siswa dapat diverifikasi di pos gerbang.");
    }

    /**
     * Tampilkan Detail & Lembar Izin Keluar Digital
     */
    public function show(GatePass $gatePass)
    {
        $gatePass->load(['student.classroom', 'issuer', 'gateOperator']);
        return view('gate_passes.show', compact('gatePass'));
    }

    /**
     * Konfirmasi Siswa Telah Keluar Gerbang (Aksi Satpam / Petugas Scanner)
     * Otomatis menyinkronkan jam kepulangan (checkout_time) ke tabel attendances
     */
    public function depart(Request $request, GatePass $gatePass)
    {
        $user = Auth::user();

        if ($gatePass->status === 'departed') {
            return back()->with('info', 'Surat jalan ini sudah pernah dikonfirmasi keluar sebelumnya.');
        }

        $now = Carbon::now('Asia/Jakarta');
        $currentTimeStr = $now->format('H:i:s') . ' WIB';

        $gatePass->status = 'departed';
        $gatePass->actual_departure_time = $now->format('H:i:s');
        $gatePass->gate_operator_id = $user->id;
        $gatePass->save();

        $student = $gatePass->student;

        // Sinkronisasi otomatis ke tabel attendances hari ini
        $attendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', $now->toDateString())
            ->first();

        if ($attendance) {
            $attendance->checkout_time = $currentTimeStr;
            $passNote = "[Izin Gate Pass: {$gatePass->reason_badge['label']} - Dijemput: {$gatePass->escort_name}]";
            $attendance->notes = $attendance->notes ? ($attendance->notes . ' ' . $passNote) : $passNote;
            $attendance->save();
        } else {
            // Jika siswa belum sempat scan gerbang pagi (misal langsung masuk atau izin darurat)
            Attendance::create([
                'student_id'    => $student->id,
                'nisn'          => $student->nisn,
                'date'          => $now->toDateString(),
                'checkin_time'  => '07:00:00 WIB',
                'checkout_time' => $currentTimeStr,
                'status'        => 'Izin',
                'late_level'    => 'T-0',
                'late_minutes'  => 0,
                'method'        => 'manual_nisn',
                'notes'         => "Surat Izin Gate Pass ({$gatePass->reason_badge['label']} - Penjemput: {$gatePass->escort_name})",
                'operator_id'   => $user->id,
            ]);
        }

        ActivityLog::record(
            'KONFIRMASI_KELUAR_GERBANG',
            'Gate Pass Gerbang',
            "Petugas ({$user->name}) mengonfirmasi ananda {$student->name} telah keluar gerbang pada pukul {$currentTimeStr} bersama {$gatePass->escort_name}"
        );

        return back()->with('success', "Konfirmasi sukses! Ananda {$student->name} tercatat resmi telah meninggalkan sekolah pada pukul {$currentTimeStr}. Presensi kepulangan telah disinkronkan.");
    }

    /**
     * Batalkan Gate Pass
     */
    public function cancel(Request $request, GatePass $gatePass)
    {
        $user = Auth::user();

        if ($gatePass->status === 'departed') {
            return back()->with('error', 'Surat jalan yang sudah selesai keluar gerbang tidak dapat dibatalkan.');
        }

        $gatePass->status = 'cancelled';
        $gatePass->notes = ($gatePass->notes ? $gatePass->notes . ' ' : '') . "[Dibatalkan oleh {$user->name}]";
        $gatePass->save();

        ActivityLog::record(
            'BATAL_GATE_PASS',
            'Gate Pass Gerbang',
            "Membatalkan izin keluar gerbang {$gatePass->pass_number} ananda {$gatePass->student?->name}"
        );

        return back()->with('info', "Surat Izin Keluar ({$gatePass->pass_number}) berhasil dibatalkan.");
    }

    /**
     * Ekspor Laporan Gate Pass ke Excel
     */
    public function exportExcel(Request $request)
    {
        $selectedDate = $request->get('date', Carbon::today('Asia/Jakarta')->format('Y-m-d'));
        $passes = GatePass::with(['student.classroom', 'issuer', 'gateOperator'])
            ->whereDate('created_at', $selectedDate)
            ->orderBy('created_at', 'desc')
            ->get();

        $headers = [
            'no'             => 'No',
            'pass_number'    => 'Nomor Gate Pass',
            'student_name'   => 'Nama Siswa',
            'nisn'           => 'NISN',
            'class'          => 'Kelas',
            'reason'         => 'Alasan Keluar',
            'dep_plan'       => 'Rencana Jam Keluar',
            'dep_actual'     => 'Jam Riil Keluar',
            'escort'         => 'Nama Penjemput',
            'relation'       => 'Hubungan Penjemput',
            'phone'          => 'No Telepon',
            'issuer'         => 'Guru Pembuat Izin',
            'gate_officer'   => 'Petugas Gerbang',
            'status'         => 'Status',
        ];

        $rows = $passes->map(function ($p, $idx) {
            return [
                'no'           => $idx + 1,
                'pass_number'  => $p->pass_number,
                'student_name' => $p->student?->name ?? '-',
                'nisn'         => $p->student?->nisn ?? '-',
                'class'        => $p->student?->classroom?->name ?? '-',
                'reason'       => $p->reason_badge['label'],
                'dep_plan'     => $p->departure_time,
                'dep_actual'   => $p->actual_departure_time ?? '-',
                'escort'       => $p->escort_name,
                'relation'     => $p->escort_relation,
                'phone'        => $p->escort_phone ?? '-',
                'issuer'       => $p->issuer?->name ?? '-',
                'gate_officer' => $p->gateOperator?->name ?? '-',
                'status'       => $p->status_badge['label'],
            ];
        })->toArray();

        ActivityLog::record('EXPORT_EXCEL', 'Gate Pass Gerbang', "Mengunduh rekap Gate Pass tanggal {$selectedDate} format Excel");

        return ExportService::excel(
            "Rekap_Gate_Pass_SDN_Kebonagung_{$selectedDate}",
            $headers,
            $rows
        );
    }

    /**
     * Ekspor Laporan Gate Pass ke PDF Kop Surat
     */
    public function exportPdf(Request $request)
    {
        $selectedDate = $request->get('date', Carbon::today('Asia/Jakarta')->format('Y-m-d'));
        $passes = GatePass::with(['student.classroom', 'issuer', 'gateOperator'])
            ->whereDate('created_at', $selectedDate)
            ->orderBy('created_at', 'desc')
            ->get();

        $kepsek = ExportService::getKepalaSekolah();

        ActivityLog::record('EXPORT_PDF', 'Gate Pass Gerbang', "Mengunduh rekap Gate Pass tanggal {$selectedDate} format PDF");

        return ExportService::pdf(
            "Laporan_Gate_Pass_SDN_Kebonagung_{$selectedDate}",
            'exports.gate_passes_pdf',
            compact('passes', 'selectedDate', 'kepsek'),
            'landscape'
        );
    }
}
