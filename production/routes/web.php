<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - STAR-KIDS SDN Kebonagung
|--------------------------------------------------------------------------
*/

// Root URL mengarah langsung ke login atau ke dashboard jika sudah login
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        return match ($user->role) {
            'admin'          => redirect()->route('admin.dashboard'),
            'operator'       => redirect()->route('operator.dashboard'),
            'guru/walikelas' => redirect()->route('guru.dashboard'),
            'orangtua'       => redirect()->route('ortu.dashboard'),
            default          => redirect()->route('login'),
        };
    }
    return redirect()->route('login');
})->name('home');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/login/refresh-captcha', [AuthController::class, 'refreshCaptcha'])->name('captcha.refresh');
});

// Verifikasi Publik Keabsahan Kartu Siswa (Otentikasi Scan QR Code)
Route::get('/card/verify/{student}', [\App\Http\Controllers\CardController::class, 'verify'])->name('cards.verify');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil Pengguna (Dapat Diakses Seluruh Role)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Buku Panduan Pengoperasian & SOP Lengkap (Dapat Diakses Seluruh Role)
    Route::get('/panduan', [\App\Http\Controllers\GuideController::class, 'index'])->name('guide.index');
    Route::get('/panduan-export/pdf', [\App\Http\Controllers\GuideController::class, 'exportPdf'])->name('guide.export.pdf');
    Route::get('/sop', fn() => redirect()->route('guide.index'));

    // AI Copilot & Asisten Pedagogis Kesiswaan
    Route::post('/ai/copilot/chat', [\App\Http\Controllers\AiAnalyticsController::class, 'chat'])->name('ai.copilot.chat');

    // Dashboard Super Admin / Kepala Sekolah
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
        Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'));

        // Master Manajemen User (Eksklusif Admin / Kepala Sekolah)
        Route::get('admin/users-export/pdf', [\App\Http\Controllers\Admin\UserController::class, 'exportPdf'])->name('admin.users.export.pdf');
        Route::get('admin/users-export/excel', [\App\Http\Controllers\Admin\UserController::class, 'exportExcel'])->name('admin.users.export.excel');
        Route::resource('admin/users', \App\Http\Controllers\Admin\UserController::class)->names('admin.users');
        Route::post('admin/users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
        Route::post('admin/users/{user}/reset-password', [\App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('admin.users.reset-password');

        // Log Aktifitas Sistem & Jejak Audit ISO 27001 (Eksklusif Admin)
        Route::get('/admin/logs-export/pdf', [\App\Http\Controllers\Admin\ActivityLogController::class, 'exportPdf'])->name('admin.logs.export.pdf');
        Route::get('/admin/logs-export/excel', [\App\Http\Controllers\Admin\ActivityLogController::class, 'exportExcel'])->name('admin.logs.export.excel');
        Route::get('/admin/logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('admin.logs.index');

        // Master Aturan Tata Tertib & Approval Kedisiplinan (Eksklusif Admin / Kepala Sekolah)
        Route::resource('admin/discipline-rules', \App\Http\Controllers\Admin\DisciplineRuleController::class)->names('admin.discipline-rules');
        Route::post('admin/discipline-rules/{discipline_rule}/toggle', [\App\Http\Controllers\Admin\DisciplineRuleController::class, 'toggle'])->name('admin.discipline-rules.toggle');
        Route::post('/violations/{violation}/approve', [\App\Http\Controllers\DisciplineViolationController::class, 'approve'])->name('violations.approve');
        Route::post('/violations/{violation}/reject', [\App\Http\Controllers\DisciplineViolationController::class, 'reject'])->name('violations.reject');

        // Pusat Pengaduan Rahasia & Tindak Lanjut Aspirasi (Eksklusif Kepala Sekolah)
        Route::get('/admin/complaints-export/excel', [\App\Http\Controllers\SchoolComplaintController::class, 'exportExcel'])->name('admin.complaints.export.excel');
        Route::get('/admin/complaints-export/pdf', [\App\Http\Controllers\SchoolComplaintController::class, 'exportPdf'])->name('admin.complaints.export.pdf');
        Route::get('/admin/complaints', [\App\Http\Controllers\SchoolComplaintController::class, 'indexAdmin'])->name('admin.complaints.index');
        Route::get('/admin/complaints/{complaint}', [\App\Http\Controllers\SchoolComplaintController::class, 'showAdmin'])->name('admin.complaints.show');
        Route::patch('/admin/complaints/{complaint}', [\App\Http\Controllers\SchoolComplaintController::class, 'updateStatus'])->name('admin.complaints.update_status');

        // Pengesahan Resmi Pendaftaran Ekstrakurikuler (Eksklusif Kepala Sekolah / Admin)
        Route::get('/admin/extracurricular-dashboard', [\App\Http\Controllers\ExtracurricularController::class, 'dashboardAdmin'])->name('admin.extracurriculars.dashboard');
        Route::post('admin/extracurricular-enrollments/{enrollment}/approve', [\App\Http\Controllers\ExtracurricularController::class, 'approveAdmin'])->name('extracurriculars.enrollments.approve');
        Route::post('admin/extracurricular-enrollments/{enrollment}/reject', [\App\Http\Controllers\ExtracurricularController::class, 'rejectAdmin'])->name('extracurriculars.enrollments.reject');

        // Verifikasi & Pengesahan Kinerja GTK (Khusus Kepala Sekolah / Admin)
        Route::get('/admin/performances/verification', [\App\Http\Controllers\GtkPerformanceController::class, 'adminVerification'])->name('admin.performances.verification');
        Route::post('/admin/performances/{performance}/approve', [\App\Http\Controllers\GtkPerformanceController::class, 'approve'])->name('admin.performances.approve');
        Route::post('/admin/performances/{performance}/reject', [\App\Http\Controllers\GtkPerformanceController::class, 'reject'])->name('admin.performances.reject');
        Route::post('/admin/performances/bulk-approve', [\App\Http\Controllers\GtkPerformanceController::class, 'bulkApprove'])->name('admin.performances.bulk-approve');

        // Manajemen Snapshot Backup 3-2-1 & Disaster Recovery (ISO 27001 Klausul A.8.13)
        Route::get('/admin/backups', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('admin.backups.index');
        Route::post('/admin/backups', [\App\Http\Controllers\Admin\BackupController::class, 'store'])->name('admin.backups.store');
        Route::get('/admin/backups/{backup}/download', [\App\Http\Controllers\Admin\BackupController::class, 'download'])->name('admin.backups.download');
        Route::post('/admin/backups/{backup}/restore', [\App\Http\Controllers\Admin\BackupController::class, 'restore'])->name('admin.backups.restore');
        Route::delete('/admin/backups/{backup}', [\App\Http\Controllers\Admin\BackupController::class, 'destroy'])->name('admin.backups.destroy');
    });

    // Modul Operasional & Kesiswaan (Operator & Supervisi Kepala Sekolah/Admin)
    Route::middleware('role:operator,admin')->group(function () {
        Route::get('/operator/dashboard', [DashboardController::class, 'operator'])->name('operator.dashboard');

        // Monitoring & Rekapitulasi Presensi Kesiswaan (Operator & Admin)
        Route::get('operator/attendances-export/pdf', [\App\Http\Controllers\AttendanceController::class, 'exportPdf'])->name('attendances.export.pdf');
        Route::get('operator/attendances-export/excel', [\App\Http\Controllers\AttendanceController::class, 'exportExcel'])->name('attendances.export.excel');
        Route::post('operator/attendances/manual', [\App\Http\Controllers\AttendanceController::class, 'storeManual'])->name('attendances.manual');
        Route::get('operator/attendances', [\App\Http\Controllers\AttendanceController::class, 'index'])->name('attendances.index');

        // Direktori Izin & Sakit Siswa Seluruh Sekolah (Operator & Admin)
        Route::get('operator/permissions-export/pdf', [\App\Http\Controllers\StudentPermissionController::class, 'exportPdf'])->name('permissions.export.pdf');
        Route::get('operator/permissions-export/excel', [\App\Http\Controllers\StudentPermissionController::class, 'exportExcel'])->name('permissions.export.excel');
        Route::get('operator/permissions', [\App\Http\Controllers\StudentPermissionController::class, 'indexAdmin'])->name('permissions.index');

        // Master Data GTK (Guru & Tenaga Kependidikan - Operator & Admin)
        Route::get('operator/gtk-export/pdf', [\App\Http\Controllers\GtkController::class, 'exportPdf'])->name('gtk.export.pdf');
        Route::get('operator/gtk-export/excel', [\App\Http\Controllers\GtkController::class, 'exportExcel'])->name('gtk.export.excel');
        Route::resource('operator/gtk', \App\Http\Controllers\GtkController::class)->names('gtk');
        Route::post('operator/gtk/{gtk}/reset-password', [\App\Http\Controllers\GtkController::class, 'resetPassword'])->name('gtk.reset-password');

        // Master CRUD Rombel Kelas & Relasi Wali Kelas (Operator & Admin)
        Route::get('operator/classrooms-export/pdf', [\App\Http\Controllers\ClassroomController::class, 'exportPdf'])->name('classrooms.export.pdf');
        Route::get('operator/classrooms-export/excel', [\App\Http\Controllers\ClassroomController::class, 'exportExcel'])->name('classrooms.export.excel');
        Route::get('operator/classrooms/{classroom}/students-data', [\App\Http\Controllers\ClassroomController::class, 'studentsJson'])->name('classrooms.students.json');
        Route::resource('operator/classrooms', \App\Http\Controllers\ClassroomController::class)->names('classrooms');

        // Generator & Cetak Kartu Pelajar Digital ISO CR-80 (Operator & Admin)
        Route::get('operator/cards', [\App\Http\Controllers\CardController::class, 'index'])->name('cards.index');
        Route::get('operator/cards/print-single/{student}', [\App\Http\Controllers\CardController::class, 'printSingle'])->name('cards.print.single');
        Route::get('operator/cards/print-bulk', [\App\Http\Controllers\CardController::class, 'printBulk'])->name('cards.print.bulk');

        // Master CRUD Data Siswa & Mutasi Rombel
        Route::get('operator/students-export/pdf', [\App\Http\Controllers\Operator\StudentController::class, 'exportPdf'])->name('operator.students.export.pdf');
        Route::get('operator/students-export/excel', [\App\Http\Controllers\Operator\StudentController::class, 'exportExcel'])->name('operator.students.export.excel');
        Route::resource('operator/students', \App\Http\Controllers\Operator\StudentController::class)->names([
            'index'   => 'operator.students.index',
            'create'  => 'operator.students.create',
            'store'   => 'operator.students.store',
            'edit'    => 'operator.students.edit',
            'update'  => 'operator.students.update',
            'destroy' => 'operator.students.destroy',
        ]);

        // Modul Master, Monitoring Usulan, Sesi & Presensi Ekstrakurikuler (Operator & Admin)
        Route::get('operator/extracurriculars-export/excel', [\App\Http\Controllers\ExtracurricularController::class, 'exportEnrollmentsExcel'])->name('extracurriculars.export.excel');
        Route::get('operator/extracurriculars-export/pdf', [\App\Http\Controllers\ExtracurricularController::class, 'exportEnrollmentsPdf'])->name('extracurriculars.export.pdf');
        Route::get('operator/extracurricular-enrollments', [\App\Http\Controllers\ExtracurricularController::class, 'enrollmentsIndex'])->name('extracurriculars.enrollments');
        Route::resource('operator/extracurriculars', \App\Http\Controllers\ExtracurricularController::class)->names('extracurriculars');
        Route::get('operator/extracurriculars/{extracurricular}/sessions', [\App\Http\Controllers\ExtracurricularController::class, 'sessionsIndex'])->name('extracurriculars.sessions.index');
        Route::get('operator/extracurriculars/{extracurricular}/sessions/create', [\App\Http\Controllers\ExtracurricularController::class, 'sessionsCreate'])->name('extracurriculars.sessions.create');
        Route::post('operator/extracurriculars/{extracurricular}/sessions', [\App\Http\Controllers\ExtracurricularController::class, 'sessionsStore'])->name('extracurriculars.sessions.store');
        Route::get('operator/extracurricular-sessions/{session}/attendance', [\App\Http\Controllers\ExtracurricularController::class, 'attendanceSheet'])->name('extracurriculars.sessions.attendance');
        Route::post('operator/extracurricular-sessions/{session}/attendance', [\App\Http\Controllers\ExtracurricularController::class, 'attendanceSave'])->name('extracurriculars.sessions.attendance.save');
        Route::post('operator/extracurricular-sessions/{session}/attendance-scan', [\App\Http\Controllers\ExtracurricularController::class, 'attendanceScan'])->name('extracurriculars.sessions.attendance.scan');
        Route::post('operator/extracurricular-sessions/{session}/sheet-upload', [\App\Http\Controllers\ExtracurricularController::class, 'uploadAttendanceSheet'])->name('extracurriculars.sessions.sheet.upload');
        Route::get('operator/extracurricular-sessions/{session}/attendance-pdf', [\App\Http\Controllers\ExtracurricularController::class, 'exportAttendancePdf'])->name('extracurriculars.sessions.attendance.pdf');
        Route::get('operator/extracurriculars/{extracurricular}/blank-sheet-pdf', [\App\Http\Controllers\ExtracurricularController::class, 'printBlankSheet'])->name('extracurriculars.blank_sheet.pdf');

        // Master Data Kategori Kegiatan Kedinasan GTK (Operator & Admin)
        Route::patch('operator/performance-categories/{category}/toggle', [\App\Http\Controllers\GtkActivityCategoryController::class, 'toggle'])->name('performance-categories.toggle');
        Route::resource('operator/performance-categories', \App\Http\Controllers\GtkActivityCategoryController::class)->names('performance-categories');
    });

    // Dashboard Guru & Wali Kelas
    Route::middleware('role:guru/walikelas')->group(function () {
        Route::get('/guru/dashboard', [DashboardController::class, 'guru'])->name('guru.dashboard');
        Route::get('/guru/attendance-export/pdf', [DashboardController::class, 'exportGuruAttendancePdf'])->name('guru.attendance.export.pdf');
        Route::get('/guru/attendance-export/excel', [DashboardController::class, 'exportGuruAttendanceExcel'])->name('guru.attendance.export.excel');
        Route::get('/guru/pengajuan-izin', [\App\Http\Controllers\StudentPermissionController::class, 'indexWalikelas'])->name('guru.permissions.index');

        // Rekapitulasi Presensi Bulanan Siswa Rombel Binaan (Wali Kelas)
        Route::get('/guru/rekap-kehadiran', [\App\Http\Controllers\AttendanceController::class, 'rekapWalikelas'])->name('guru.attendance.rekap');
        Route::get('/guru/rekap-kehadiran-export/excel', [\App\Http\Controllers\AttendanceController::class, 'exportWalikelasExcel'])->name('guru.attendance.rekap.excel');
        Route::get('/guru/rekap-kehadiran-export/pdf', [\App\Http\Controllers\AttendanceController::class, 'exportWalikelasPdf'])->name('guru.attendance.rekap.pdf');

        // Verifikasi Usulan Pendaftaran Ekstrakurikuler Siswa Rombel Binaan (Wali Kelas)
        Route::get('/guru/ekstrakurikuler', [\App\Http\Controllers\ExtracurricularController::class, 'indexWalikelas'])->name('guru.extracurriculars.index');
        Route::post('/guru/ekstrakurikuler/{enrollment}/approve', [\App\Http\Controllers\ExtracurricularController::class, 'approveWalikelas'])->name('guru.extracurriculars.approve');
        Route::post('/guru/ekstrakurikuler/{enrollment}/reject', [\App\Http\Controllers\ExtracurricularController::class, 'rejectWalikelas'])->name('guru.extracurriculars.reject');
    });

    // Modul Presensi Gerbang 3-Mode & Pemindai Barcode (Admin, Operator, & Guru/Wali Kelas)
    Route::middleware('role:admin,operator,guru/walikelas')->group(function () {
        Route::get('/scanner', [\App\Http\Controllers\ScannerController::class, 'index'])->name('scanner.index');
        Route::post('/scanner/scan', [\App\Http\Controllers\ScannerController::class, 'scan'])->name('scanner.scan');
        Route::get('/scanner/search-students', [\App\Http\Controllers\ScannerController::class, 'searchStudents'])->name('scanner.search');

        // Approval Izin Siswa (Wali Kelas, Operator & Admin)
        Route::post('/permissions/{permission}/approve', [\App\Http\Controllers\StudentPermissionController::class, 'approve'])->name('permissions.approve');
        Route::post('/permissions/{permission}/reject', [\App\Http\Controllers\StudentPermissionController::class, 'reject'])->name('permissions.reject');

        // Halaman Khusus Mandiri Analisis Data AI & Kesiswaan (Eksklusif Admin, Operator, Guru)
        Route::get('/ai-analytics', [\App\Http\Controllers\AiAnalyticsController::class, 'index'])->name('ai.analytics.index');
        Route::post('/ai-analytics/chat', [\App\Http\Controllers\AiAnalyticsController::class, 'chat'])->name('ai.analytics.chat');
        Route::post('/ai-analytics/test-connection', [\App\Http\Controllers\AiAnalyticsController::class, 'testConnection'])->name('ai.analytics.test');
        Route::post('/ai-analytics/save-settings', [\App\Http\Controllers\AiAnalyticsController::class, 'saveSettings'])->name('ai.analytics.settings');

        // Modul Pencatatan Pelanggaran Kedisiplinan Siswa (Admin, Operator, Guru)
        Route::get('/violations', [\App\Http\Controllers\DisciplineViolationController::class, 'index'])->name('violations.index');
        Route::get('/violations/create', [\App\Http\Controllers\DisciplineViolationController::class, 'create'])->name('violations.create');
        Route::post('/violations', [\App\Http\Controllers\DisciplineViolationController::class, 'store'])->name('violations.store');
        Route::delete('/violations/{violation}', [\App\Http\Controllers\DisciplineViolationController::class, 'destroy'])->name('violations.destroy');
        Route::get('/violations/{violation}/sp-pdf', [\App\Http\Controllers\DisciplineViolationController::class, 'exportSpPdf'])->name('violations.sp_pdf');

        // Modul Portofolio & Bank Prestasi Siswa (Merits)
        Route::get('/merits', [\App\Http\Controllers\StudentMeritController::class, 'index'])->name('merits.index');
        Route::get('/merits-export/excel', [\App\Http\Controllers\StudentMeritController::class, 'exportExcel'])->name('merits.export.excel');
        Route::get('/merits-export/pdf', [\App\Http\Controllers\StudentMeritController::class, 'exportPdf'])->name('merits.export.pdf');
        Route::get('/merits/create', [\App\Http\Controllers\StudentMeritController::class, 'create'])->name('merits.create');
        Route::post('/merits', [\App\Http\Controllers\StudentMeritController::class, 'store'])->name('merits.store');
        Route::get('/merits/{merit}', [\App\Http\Controllers\StudentMeritController::class, 'show'])->name('merits.show');
        Route::get('/merits/{merit}/edit', [\App\Http\Controllers\StudentMeritController::class, 'edit'])->name('merits.edit');
        Route::put('/merits/{merit}', [\App\Http\Controllers\StudentMeritController::class, 'update'])->name('merits.update');
        Route::delete('/merits/{merit}', [\App\Http\Controllers\StudentMeritController::class, 'destroy'])->name('merits.destroy');
        Route::post('/merits/{merit}/approve', [\App\Http\Controllers\StudentMeritController::class, 'approve'])->name('merits.approve');
        Route::post('/merits/{merit}/reject', [\App\Http\Controllers\StudentMeritController::class, 'reject'])->name('merits.reject');

        // Modul Izin Keluar Lingkungan Sekolah (Gate Passes)
        Route::get('/gate-passes', [\App\Http\Controllers\GatePassController::class, 'index'])->name('gate_passes.index');
        Route::get('/gate-passes-export/excel', [\App\Http\Controllers\GatePassController::class, 'exportExcel'])->name('gate_passes.export.excel');
        Route::get('/gate-passes-export/pdf', [\App\Http\Controllers\GatePassController::class, 'exportPdf'])->name('gate_passes.export.pdf');
        Route::get('/gate-passes/create', [\App\Http\Controllers\GatePassController::class, 'create'])->name('gate_passes.create');
        Route::post('/gate-passes', [\App\Http\Controllers\GatePassController::class, 'store'])->name('gate_passes.store');
        Route::get('/gate-passes/{gatePass}', [\App\Http\Controllers\GatePassController::class, 'show'])->name('gate_passes.show');
        Route::post('/gate-passes/{gatePass}/depart', [\App\Http\Controllers\GatePassController::class, 'depart'])->name('gate_passes.depart');
        Route::post('/gate-passes/{gatePass}/cancel', [\App\Http\Controllers\GatePassController::class, 'cancel'])->name('gate_passes.cancel');

        // Modul E-Kinerja & Jurnal Aktivitas Harian GTK
        Route::get('/performances/export/pdf', [\App\Http\Controllers\GtkPerformanceController::class, 'exportPdf'])->name('performances.export.pdf');
        Route::get('/performances/export/excel', [\App\Http\Controllers\GtkPerformanceController::class, 'exportExcel'])->name('performances.export.excel');
        Route::resource('performances', \App\Http\Controllers\GtkPerformanceController::class);
    });

    // Dashboard Orang Tua Murid / Siswa & Profil Anak
    Route::middleware('role:orangtua')->group(function () {
        Route::get('/ortu/dashboard', [DashboardController::class, 'orangtua'])->name('ortu.dashboard');
        Route::get('/ortu/rekap-kehadiran', [\App\Http\Controllers\AttendanceController::class, 'rekapOrtu'])->name('ortu.attendance.rekap');
        Route::get('/ortu/rekap-kehadiran-export/pdf', [\App\Http\Controllers\AttendanceController::class, 'exportOrtuPdf'])->name('ortu.attendance.rekap.pdf');
        Route::get('/ortu/profil-anak', [\App\Http\Controllers\Ortu\ChildProfileController::class, 'show'])->name('ortu.child.profile');
        Route::post('/ortu/profil-anak/update-photo', [\App\Http\Controllers\Ortu\ChildProfileController::class, 'updatePhoto'])->name('ortu.child.update_photo');
        Route::delete('/ortu/profil-anak', [\App\Http\Controllers\Ortu\ChildProfileController::class, 'destroy'])->name('ortu.child.destroy');
        Route::get('/ortu/pelanggaran-anak', [\App\Http\Controllers\Ortu\ChildProfileController::class, 'violations'])->name('ortu.child.violations');
        Route::get('/ortu/prestasi-anak', [\App\Http\Controllers\StudentMeritController::class, 'indexOrtu'])->name('ortu.child.merits');
        Route::get('/ortu/pengajuan-izin', [\App\Http\Controllers\StudentPermissionController::class, 'indexOrtu'])->name('ortu.permissions.index');
        Route::get('/ortu/pengajuan-izin/tambah', [\App\Http\Controllers\StudentPermissionController::class, 'createOrtu'])->name('ortu.permissions.create');
        Route::post('/ortu/pengajuan-izin', [\App\Http\Controllers\StudentPermissionController::class, 'storeOrtu'])->name('ortu.permissions.store');

        // Kanal Pengaduan Aman & Aspirasi Orang Tua
        Route::get('/ortu/pengaduan', [\App\Http\Controllers\SchoolComplaintController::class, 'indexOrtu'])->name('ortu.complaints.index');
        Route::get('/ortu/pengaduan/tambah', [\App\Http\Controllers\SchoolComplaintController::class, 'createOrtu'])->name('ortu.complaints.create');
        Route::post('/ortu/pengaduan', [\App\Http\Controllers\SchoolComplaintController::class, 'storeOrtu'])->name('ortu.complaints.store');
        Route::get('/ortu/pengaduan/{complaint}', [\App\Http\Controllers\SchoolComplaintController::class, 'showOrtu'])->name('ortu.complaints.show');

        // Portal Pendaftaran & Pantauan Ekstrakurikuler Anak
        Route::get('/ortu/ekstrakurikuler', [\App\Http\Controllers\ExtracurricularController::class, 'indexOrtu'])->name('ortu.extracurriculars.index');
        Route::get('/ortu/ekstrakurikuler/daftar', [\App\Http\Controllers\ExtracurricularController::class, 'createOrtu'])->name('ortu.extracurriculars.create');
        Route::post('/ortu/ekstrakurikuler', [\App\Http\Controllers\ExtracurricularController::class, 'storeOrtu'])->name('ortu.extracurriculars.store');
        Route::post('/ortu/ekstrakurikuler/{enrollment}/cancel', [\App\Http\Controllers\ExtracurricularController::class, 'cancelOrtu'])->name('ortu.extracurriculars.cancel');
    });
});
