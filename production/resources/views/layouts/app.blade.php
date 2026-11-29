<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - STAR-KIDS SDN Kebonagung</title>

    <!-- Favicon Resmi SDN Kebonagung -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Google Font Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">
    <div class="admin-app admin-wrapper" :class="{ 'sidebar-collapsed': sidebarCollapsed }" x-data="{ sidebarOpen: false, sidebarCollapsed: localStorage.getItem('sidebar_collapsed') === 'true' }">
        <!-- Backdrop Mobile -->
        <div class="sidebar-backdrop" :class="{ 'show': sidebarOpen }" @click="sidebarOpen = false"></div>

        <!-- Sticky Header Glassmorphism -->
        <header class="admin-header flex items-center justify-between px-4 sm:px-6 shadow-xs border-b border-slate-200 bg-white/95 backdrop-blur-md">
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Desktop Sidebar Toggle (Collapse / Expand Mini Mode) -->
                <button type="button" 
                        @click="sidebarCollapsed = !sidebarCollapsed; localStorage.setItem('sidebar_collapsed', sidebarCollapsed)" 
                        class="hidden lg:flex items-center justify-center w-8 h-8 text-slate-500 hover:text-slate-800 rounded-lg hover:bg-slate-100 transition cursor-pointer" 
                        :title="sidebarCollapsed ? 'Perlebar Sidebar (Buka Menu)' : 'Kecilkan Sidebar (Mini Mode)'">
                    <i class="bi text-lg transition-transform duration-200" :class="sidebarCollapsed ? 'bi-layout-sidebar-inset-reverse text-rose-600' : 'bi-layout-sidebar-inset'"></i>
                </button>

                <!-- Mobile Menu Button (Off-canvas Drawer) -->
                <button type="button" 
                        @click="sidebarOpen = !sidebarOpen" 
                        class="lg:hidden flex items-center justify-center w-9 h-9 text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-100 transition cursor-pointer" 
                        title="Buka Menu Navigasi">
                    <i class="bi bi-list text-2xl"></i>
                </button>

                <!-- Brand Logo & School Title -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group">
                    <img src="{{ asset('images/logo_sdnkebonagung.jpeg') }}" alt="Logo SDN Kebonagung" class="w-8 h-8 sm:w-9 sm:h-9 object-contain rounded-lg border border-slate-200 shadow-xs group-hover:scale-105 transition">
                    <div class="hidden sm:block">
                        <span class="block font-black text-sm tracking-tight text-slate-900 group-hover:text-rose-600 transition leading-tight">STAR-KIDS</span>
                        <span class="block text-[11px] font-semibold text-slate-500 leading-tight">Sistem Tata Tertib & Apresiasi Karakter Digital SDN Kebonagung</span>
                    </div>
                </a>
            </div>

            <!-- Header Right: User Info & Actions -->
            <div class="flex items-center gap-3">
                <!-- Status Realtime Clock -->
                <div class="hidden md:flex items-center gap-2 px-3 py-1 bg-slate-100 rounded-full text-xs font-semibold text-slate-600 border border-slate-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>WIB (UTC+7) Live</span>
                </div>

                <!-- Tombol Pintasan SOP & Panduan -->
                <a href="{{ route('guide.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-full text-xs font-bold border border-rose-200 transition" title="Buku Panduan & SOP Pengoperasian Sistem">
                    <i class="bi bi-book-half text-rose-600"></i>
                    <span>Panduan & SOP</span>
                </a>

                <!-- User Profile Dropdown Pill -->
                <div class="flex items-center gap-2 pl-2">
                    <a href="{{ route('profile.show') }}" title="Lihat Profil Saya" class="flex items-center gap-2.5 p-1.5 rounded-xl hover:bg-slate-100 transition group">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-bold text-slate-800 leading-tight group-hover:text-rose-600 transition">{{ Auth::user()->name }}</div>
                            <div class="text-[11px] font-medium text-slate-500">
                                @if(Auth::user()->isAdmin())
                                    <span class="text-rose-600 font-bold"><i class="bi bi-shield-check"></i> Kepala Sekolah</span>
                                @elseif(Auth::user()->isOperator())
                                    <span class="text-indigo-600 font-bold"><i class="bi bi-gear-fill"></i> Operator Sekolah</span>
                                @elseif(Auth::user()->isGuru())
                                    @php
                                        $headerGuruClass = Auth::user()->homeroomClassroom?->code ?? (Auth::user()->additional_info['classroom'] ?? null);
                                    @endphp
                                    <span class="text-emerald-600 font-bold"><i class="bi bi-person-video3"></i> Guru / {{ $headerGuruClass ? 'Wali ' . $headerGuruClass : 'Pendidik' }}</span>
                                @elseif(Auth::user()->isOrangTua())
                                    <span class="text-amber-600 font-bold"><i class="bi bi-people-fill"></i> Wali Murid</span>
                                @endif
                            </div>
                        </div>

                        <div class="w-9 h-9 rounded-full bg-rose-50 border border-rose-200 flex items-center justify-center text-rose-600 font-bold text-sm shadow-xs group-hover:scale-105 transition">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                    </a>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" title="Keluar / Logout" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
                            <i class="bi bi-box-arrow-right text-lg"></i>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar" :class="{ 'show': sidebarOpen }">
            <!-- Box Akun Aktif & Tombol Tutup Mobile -->
            <div class="sidebar-account-box p-3.5 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
                <div class="account-details min-w-0 flex-1 mr-2">
                    <div class="text-[10px] font-bold tracking-wider uppercase text-slate-400 mb-0.5">Akun Aktif</div>
                    <div class="flex items-center gap-1.5">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0 animate-pulse"></span>
                        <span class="text-xs font-bold text-slate-700 truncate block">{{ Auth::user()->role_label }}</span>
                    </div>
                    <div class="text-[10px] text-slate-400 font-mono truncate">ID: {{ Auth::user()->identifier }}</div>
                </div>
                <!-- Tombol Tutup Menu (Khusus Mobile Drawer) -->
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-200 transition cursor-pointer" title="Tutup Menu">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <nav class="sidebar-nav py-3 space-y-1">
                @if(Auth::user()->isAdmin())
                    <!-- ========================================================= -->
                    <!-- 1. ROLE KEPALA SEKOLAH (SUPER ADMIN)                      -->
                    <!-- ========================================================= -->

                    <!-- Kelompok: Eksekutif & Analisis AI -->
                    <div class="sidebar-heading px-3 pt-2 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Eksekutif & AI</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dasbor Eksekutif">
                        <i class="bi bi-speedometer2 text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Dasbor Eksekutif</span>
                    </a>
                    <a href="{{ route('ai.analytics.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ai.analytics.*') ? 'active' : '' }}" title="Analisis AI Kesiswaan">
                        <i class="bi bi-stars text-base mr-3 text-violet-600"></i>
                        <span class="sidebar-text">Analisis AI Kesiswaan</span>
                        <span class="ml-auto text-[10px] bg-violet-50 text-violet-700 px-2 py-0.5 rounded-full font-bold">Live AI</span>
                    </a>
                    <a href="{{ route('admin.extracurriculars.dashboard') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('admin.extracurriculars.dashboard') ? 'active' : '' }}" title="Dasbor & Rekapitulasi Ekstrakurikuler">
                        <i class="bi bi-bar-chart-line-fill text-base mr-3 text-indigo-600"></i>
                        <span class="sidebar-text">Dasbor Rekap Ekskul</span>
                        <span class="ml-auto text-[10px] bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full font-bold">Rekap</span>
                    </a>

                    <!-- Kelompok: Tata Kelola & Keamanan Sistem -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Tata Kelola & Tatib</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('admin.users.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" title="Manajemen User Sistem">
                        <i class="bi bi-shield-lock-fill text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Manajemen User</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Admin</span>
                    </a>
                    <a href="{{ route('admin.discipline-rules.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('admin.discipline-rules.*') ? 'active' : '' }}" title="Master Aturan Tata Tertib">
                        <i class="bi bi-shield-check text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Master Aturan Tatib</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Tatib</span>
                    </a>
                    <a href="{{ route('admin.logs.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}" title="Log Jejak Audit Forensik ISO 27001">
                        <i class="bi bi-journal-text text-base mr-3 text-indigo-500"></i>
                        <span class="sidebar-text">Log Audit ISO 27001</span>
                        <span class="ml-auto text-[10px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full font-bold">Audit</span>
                    </a>
                    <a href="{{ route('admin.backups.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('admin.backups.*') ? 'active' : '' }}" title="Manajemen Snapshot Cadangan & Recovery (ISO 27001 A.8.13)">
                        <i class="bi bi-hdd-network-fill text-base mr-3 text-purple-600"></i>
                        <span class="sidebar-text">Backup & Recovery</span>
                        <span class="ml-auto text-[10px] bg-purple-50 text-purple-700 px-2 py-0.5 rounded-full font-bold">3-2-1</span>
                    </a>

                    <!-- Kelompok: Pembinaan, Ekskul & Pengaduan -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Pembinaan & Kesiswaan</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('extracurriculars.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('extracurriculars.*') ? 'active' : '' }}" title="Master & Monitoring Ekstrakurikuler">
                        <i class="bi bi-stars text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Ekstrakurikuler</span>
                        @php
                            $sidebarPendingEkskul = 0;
                            if (Auth::user()?->role === 'guru') {
                                $myClassroom = Auth::user()->homeroomClassroom ?? \App\Models\Classroom::where('code', Auth::user()->additional_info['classroom'] ?? '5A')->first();
                                if ($myClassroom) {
                                    $sidebarPendingEkskul = \App\Models\ExtracurricularEnrollment::whereHas('student', fn($q) => $q->where('classroom_id', $myClassroom->id))
                                        ->where('final_status', 'submitted')
                                        ->count();
                                }
                            } elseif (in_array(Auth::user()?->role, ['admin', 'operator', 'kepala_sekolah'])) {
                                $sidebarPendingEkskul = \App\Models\ExtracurricularEnrollment::where('final_status', 'submitted')->count();
                            }
                        @endphp
                        @if($sidebarPendingEkskul > 0)
                            <span class="ml-auto text-[10px] bg-amber-500 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarPendingEkskul }} Usul</span>
                        @else
                            <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Ekskul</span>
                        @endif
                    </a>
                    <a href="{{ route('violations.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('violations.*') ? 'active' : '' }}" title="Pelanggaran Tata Tertib Kesiswaan">
                        <i class="bi bi-journal-check text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Pelanggaran Tatib</span>
                        @php $sidebarPendingViolations = \App\Models\DisciplineViolation::where('approval_status', 'pending')->count(); @endphp
                        @if($sidebarPendingViolations > 0)
                            <span class="ml-auto text-[10px] bg-amber-500 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarPendingViolations }} Pnd</span>
                        @else
                            <span class="ml-auto text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full font-bold">Tatib</span>
                        @endif
                    </a>
                    <a href="{{ route('merits.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('merits.*') ? 'active' : '' }}" title="Bank Prestasi & Apresiasi Karakter">
                        <i class="bi bi-trophy-fill text-base mr-3 text-amber-500"></i>
                        <span class="sidebar-text">Prestasi Siswa</span>
                        @php $sidebarPendingMerits = \App\Models\StudentMerit::where('approval_status', 'pending')->count(); @endphp
                        @if($sidebarPendingMerits > 0)
                            <span class="ml-auto text-[10px] bg-amber-500 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarPendingMerits }} Pnd</span>
                        @else
                            <span class="ml-auto text-[10px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full font-bold">Merit</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.complaints.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}" title="Pusat Pengaduan Rahasia & Anti-Bullying">
                        <i class="bi bi-shield-shaded text-base mr-3 text-rose-600"></i>
                        <span class="sidebar-text">Pusat Pengaduan & Bullying</span>
                        @php $sidebarPendingComplaints = \App\Models\SchoolComplaint::where('status', 'pending')->count(); @endphp
                        @if($sidebarPendingComplaints > 0)
                            <span class="ml-auto text-[10px] bg-rose-600 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarPendingComplaints }} Baru</span>
                        @else
                            <span class="ml-auto text-[10px] bg-rose-50 text-rose-700 px-2 py-0.5 rounded-full font-bold">Aduan</span>
                        @endif
                    </a>

                    <!-- Kelompok: Supervisi Operasional & Presensi Gerbang -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Operasional & Gerbang</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('gtk.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('gtk.*') ? 'active' : '' }}" title="Master Data GTK (Guru & Pegawai)">
                        <i class="bi bi-people-fill text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Master Data GTK</span>
                        <span class="ml-auto text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-bold">{{ $sidebarGtkCount ?? \App\Models\User::whereIn('role', ['guru/walikelas', 'operator', 'admin'])->count() }}</span>
                    </a>
                    <a href="{{ route('operator.students.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('operator.students.*') ? 'active' : '' }}" title="Master Data Peserta Didik">
                        <i class="bi bi-mortarboard-fill text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Master Data Siswa</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">{{ $sidebarStudentCount ?? \App\Models\Student::count() }}</span>
                    </a>
                    <a href="{{ route('classrooms.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}" title="Master Rombel Kelas (28 Rombel)">
                        <i class="bi bi-diagram-3 text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Master Rombel</span>
                        <span class="ml-auto text-[10px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full font-bold">{{ $sidebarClassroomCount ?? \App\Models\Classroom::count() }}</span>
                    </a>
                    <a href="{{ route('cards.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('cards.*') ? 'active' : '' }}" title="Cetak Kartu Siswa Digital ISO CR-80">
                        <i class="bi bi-person-badge-fill text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Cetak Kartu Siswa (CR-80)</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">CR-80</span>
                    </a>
                    <a href="{{ route('attendances.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}" title="Rekapitulasi Presensi Siswa">
                        <i class="bi bi-calendar-check text-base mr-3 text-emerald-500"></i>
                        <span class="sidebar-text">Rekap Presensi Siswa</span>
                        <span class="ml-auto text-[10px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold">Presensi</span>
                    </a>
                    <a href="{{ route('permissions.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}" title="Direktori Izin & Sakit Siswa">
                        <i class="bi bi-file-earmark-medical text-base mr-3 text-purple-500"></i>
                        <span class="sidebar-text">Izin & Sakit Siswa</span>
                        @php $sidebarPendingPerms = \App\Models\StudentPermission::where('status', 'pending')->count(); @endphp
                        @if($sidebarPendingPerms > 0)
                            <span class="ml-auto text-[10px] bg-amber-500 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarPendingPerms }} Izin</span>
                        @else
                            <span class="ml-auto text-[10px] bg-purple-50 text-purple-600 px-2 py-0.5 rounded-full font-bold">Izin</span>
                        @endif
                    </a>
                    <a href="{{ route('gate_passes.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('gate_passes.*') ? 'active' : '' }}" title="Surat Jalan Izin Keluar Lingkungan Sekolah">
                        <i class="bi bi-door-open-fill text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Gate Pass (Izin Keluar)</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Pass</span>
                    </a>
                    <a href="{{ route('scanner.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('scanner.*') ? 'active' : '' }}" title="Pemindai Barcode Presensi Gerbang 3-Mode">
                        <i class="bi bi-upc-scan text-base mr-3 text-emerald-500"></i>
                        <span class="sidebar-text">Scanner Gerbang</span>
                        <span class="ml-auto text-[10px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold">Live</span>
                    </a>

                    <!-- Kelompok: E-Kinerja & Aktivitas GTK -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>E-Kinerja & Aktivitas GTK</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('admin.performances.verification') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('admin.performances.*') ? 'active' : '' }}" title="Verifikasi & Pengesahan Kinerja GTK">
                        <i class="bi bi-patch-check-fill text-base mr-3 text-rose-600"></i>
                        <span class="sidebar-text">Verifikasi Kinerja GTK</span>
                        @php $sidebarPendingPerf = \App\Models\GtkPerformance::where('status', 'pending')->count(); @endphp
                        @if($sidebarPendingPerf > 0)
                            <span class="ml-auto text-[10px] bg-rose-600 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarPendingPerf }} Usul</span>
                        @else
                            <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Verif</span>
                        @endif
                    </a>
                    <a href="{{ route('performances.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('performances.*') ? 'active' : '' }}" title="Jurnal Aktivitas & Kinerja Saya">
                        <i class="bi bi-journal-bookmark-fill text-base mr-3 text-indigo-500"></i>
                        <span class="sidebar-text">Jurnal Kinerja Saya</span>
                        <span class="ml-auto text-[10px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full font-bold">Jurnal</span>
                    </a>
                    <a href="{{ route('performance-categories.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('performance-categories.*') ? 'active' : '' }}" title="Master Kategori Kegiatan Kedinasan">
                        <i class="bi bi-tags-fill text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Kategori Kinerja</span>
                        <span class="ml-auto text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full font-bold">Master</span>
                    </a>

                @elseif(Auth::user()->isOperator())
                    <!-- ========================================================= -->
                    <!-- 2. ROLE OPERATOR SEKOLAH                                  -->
                    <!-- ========================================================= -->

                    <!-- Kelompok: Dasbor & Analitik AI -->
                    <div class="sidebar-heading px-3 pt-2 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Dasbor & Analitik</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('operator.dashboard') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('operator.dashboard') ? 'active' : '' }}" title="Dasbor Operator">
                        <i class="bi bi-grid-1x2 text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Dasbor Operator</span>
                    </a>
                    <a href="{{ route('ai.analytics.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ai.analytics.*') ? 'active' : '' }}" title="Analisis AI Kesiswaan">
                        <i class="bi bi-stars text-base mr-3 text-violet-600"></i>
                        <span class="sidebar-text">Analisis AI Kesiswaan</span>
                        <span class="ml-auto text-[10px] bg-violet-50 text-violet-700 px-2 py-0.5 rounded-full font-bold">AI</span>
                    </a>

                    <!-- Kelompok: Data Pokok Pendidikan (Dapodik) -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Data Pokok (Dapodik)</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('gtk.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('gtk.*') ? 'active' : '' }}" title="Master Data GTK (Guru & Tenaga Kependidikan)">
                        <i class="bi bi-people-fill text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Master Data GTK</span>
                        <span class="ml-auto text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-bold">{{ $sidebarGtkCount ?? \App\Models\User::whereIn('role', ['guru/walikelas', 'operator', 'admin'])->count() }}</span>
                    </a>
                    <a href="{{ route('operator.students.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('operator.students.*') ? 'active' : '' }}" title="Master Data Siswa">
                        <i class="bi bi-mortarboard-fill text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Master Data Siswa</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">{{ $sidebarStudentCount ?? \App\Models\Student::count() }}</span>
                    </a>
                    <a href="{{ route('classrooms.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}" title="Master Rombel Kelas (28 Rombel)">
                        <i class="bi bi-diagram-3 text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Master Rombel</span>
                        <span class="ml-auto text-[10px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full font-bold">{{ $sidebarClassroomCount ?? \App\Models\Classroom::count() }}</span>
                    </a>
                    <a href="{{ route('cards.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('cards.*') ? 'active' : '' }}" title="Generator Kartu Siswa Digital CR-80">
                        <i class="bi bi-person-badge-fill text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Cetak Kartu Siswa (CR-80)</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">CR-80</span>
                    </a>

                    <!-- Kelompok: Presensi & Operasional Harian -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Presensi & Gerbang</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('attendances.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}" title="Rekap Presensi Siswa">
                        <i class="bi bi-calendar-check text-base mr-3 text-emerald-500"></i>
                        <span class="sidebar-text">Rekap Presensi Siswa</span>
                        <span class="ml-auto text-[10px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold">Presensi</span>
                    </a>
                    <a href="{{ route('permissions.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}" title="Direktori Izin & Sakit Siswa">
                        <i class="bi bi-file-earmark-medical text-base mr-3 text-purple-500"></i>
                        <span class="sidebar-text">Izin & Sakit Siswa</span>
                        @php $sidebarPendingPerms = \App\Models\StudentPermission::where('status', 'pending')->count(); @endphp
                        @if($sidebarPendingPerms > 0)
                            <span class="ml-auto text-[10px] bg-amber-500 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarPendingPerms }} Izin</span>
                        @else
                            <span class="ml-auto text-[10px] bg-purple-50 text-purple-600 px-2 py-0.5 rounded-full font-bold">Izin</span>
                        @endif
                    </a>
                    <a href="{{ route('gate_passes.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('gate_passes.*') ? 'active' : '' }}" title="Gate Pass Izin Keluar Lingkungan Sekolah">
                        <i class="bi bi-door-open-fill text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Gate Pass (Izin Keluar)</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Pass</span>
                    </a>
                    <a href="{{ route('scanner.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('scanner.*') ? 'active' : '' }}" title="Scanner Gerbang Presensi Siswa">
                        <i class="bi bi-upc-scan text-base mr-3 text-emerald-500"></i>
                        <span class="sidebar-text">Scanner Gerbang</span>
                        <span class="ml-auto text-[10px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold">Live</span>
                    </a>

                    <!-- Kelompok: Pembinaan, Tatib & Ekskul -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Pembinaan & Ekskul</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('extracurriculars.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('extracurriculars.*') ? 'active' : '' }}" title="Master Ekstrakurikuler & Sesi Latihan">
                        <i class="bi bi-stars text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Ekstrakurikuler</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Ekskul</span>
                    </a>
                    <a href="{{ route('violations.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('violations.*') ? 'active' : '' }}" title="Pelanggaran Kedisiplinan Siswa">
                        <i class="bi bi-journal-check text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Pelanggaran Kesiswaan</span>
                        @php $sidebarPendingViolations = \App\Models\DisciplineViolation::where('approval_status', 'pending')->count(); @endphp
                        @if($sidebarPendingViolations > 0)
                            <span class="ml-auto text-[10px] bg-amber-500 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarPendingViolations }} Pnd</span>
                        @else
                            <span class="ml-auto text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full font-bold">Tatib</span>
                        @endif
                    </a>
                    <a href="{{ route('merits.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('merits.*') ? 'active' : '' }}" title="Portofolio Prestasi Siswa">
                        <i class="bi bi-trophy-fill text-base mr-3 text-amber-500"></i>
                        <span class="sidebar-text">Prestasi Siswa</span>
                        @php $sidebarPendingMerits = \App\Models\StudentMerit::where('approval_status', 'pending')->count(); @endphp
                        @if($sidebarPendingMerits > 0)
                            <span class="ml-auto text-[10px] bg-amber-500 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarPendingMerits }} Pnd</span>
                        @else
                            <span class="ml-auto text-[10px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full font-bold">Merit</span>
                        @endif
                    </a>

                    <!-- Kelompok: E-Kinerja & Aktivitas GTK -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>E-Kinerja & Aktivitas GTK</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('performances.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('performances.*') ? 'active' : '' }}" title="Jurnal Aktivitas & Kinerja Saya">
                        <i class="bi bi-journal-bookmark-fill text-base mr-3 text-indigo-500"></i>
                        <span class="sidebar-text">Jurnal Kinerja Saya</span>
                        <span class="ml-auto text-[10px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full font-bold">Jurnal</span>
                    </a>
                    <a href="{{ route('performance-categories.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('performance-categories.*') ? 'active' : '' }}" title="Master Kategori Kegiatan Kedinasan">
                        <i class="bi bi-tags-fill text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Kategori Kinerja</span>
                        <span class="ml-auto text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full font-bold">Master</span>
                    </a>

                @elseif(Auth::user()->isGuru())
                    <!-- ========================================================= -->
                    <!-- 3. ROLE GURU / WALI KELAS                                 -->
                    <!-- ========================================================= -->
                    @php
                        $sidebarGuruClass = Auth::user()->homeroomClassroom?->code ?? (Auth::user()->additional_info['classroom'] ?? null);
                        $guruClassId = Auth::user()->homeroomClassroom?->id ?? \App\Models\Classroom::where('code', Auth::user()->additional_info['classroom'] ?? '5A')->value('id');
                    @endphp

                    <!-- Kelompok: Rombel Binaan & Presensi -->
                    <div class="sidebar-heading px-3 pt-2 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Rombel {{ $sidebarGuruClass ? 'Kelas ' . $sidebarGuruClass : 'Binaan' }}</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('guru.dashboard') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}" title="Dasbor Kelas {{ $sidebarGuruClass ? 'Kelas ' . $sidebarGuruClass : 'Guru' }}">
                        <i class="bi bi-mortarboard text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Dasbor {{ $sidebarGuruClass ? 'Kelas ' . $sidebarGuruClass : 'Guru' }}</span>
                    </a>
                    <a href="{{ route('guru.attendance.rekap') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('guru.attendance.rekap*') ? 'active' : '' }}" title="Rekap Presensi Siswa Rombel Binaan">
                        <i class="bi bi-calendar-check text-base mr-3 text-emerald-500"></i>
                        <span class="sidebar-text">Rekap Presensi Siswa</span>
                        <span class="ml-auto text-[10px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold">Rekap</span>
                    </a>
                    <a href="{{ route('scanner.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('scanner.*') ? 'active' : '' }}" title="Scan Barcode Siswa Kelas Binaan">
                        <i class="bi bi-upc-scan text-base mr-3 text-emerald-500"></i>
                        <span class="sidebar-text">Scan Barcode Siswa</span>
                        <span class="ml-auto text-[10px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold">Live</span>
                    </a>
                    <a href="{{ route('ai.analytics.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ai.analytics.*') ? 'active' : '' }}" title="Analisis AI Kesiswaan">
                        <i class="bi bi-stars text-base mr-3 text-violet-600"></i>
                        <span class="sidebar-text">Analisis AI Kesiswaan</span>
                        <span class="ml-auto text-[10px] bg-violet-50 text-violet-700 px-2 py-0.5 rounded-full font-bold">AI</span>
                    </a>

                    <!-- Kelompok: Verifikasi & Persetujuan Kelas (Tahap 1) -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Verifikasi Tahap 1</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('guru.permissions.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('guru.permissions.*') ? 'active' : '' }}" title="Verifikasi Permohonan Izin / Sakit Murid Kelas">
                        <i class="bi bi-file-earmark-medical text-base mr-3 text-purple-500"></i>
                        <span class="sidebar-text">Verifikasi Izin Siswa</span>
                        @php 
                            $sidebarGuruPendingPerms = \App\Models\StudentPermission::whereHas('student', fn($q) => $q->where('classroom_id', $guruClassId))->where('status', 'pending')->count();
                        @endphp
                        @if($sidebarGuruPendingPerms > 0)
                            <span class="ml-auto text-[10px] bg-amber-500 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarGuruPendingPerms }} Pnd</span>
                        @else
                            <span class="ml-auto text-[10px] bg-purple-50 text-purple-600 px-2 py-0.5 rounded-full font-bold">Izin</span>
                        @endif
                    </a>
                    <a href="{{ route('guru.extracurriculars.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('guru.extracurriculars.*') ? 'active' : '' }}" title="Verifikasi Pendaftaran Ekstrakurikuler Siswa Rombel">
                        <i class="bi bi-stars text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Verifikasi Ekskul Siswa</span>
                        @php 
                            $sidebarGuruPendingEks = \App\Models\ExtracurricularEnrollment::whereHas('student', fn($q) => $q->where('classroom_id', $guruClassId))->where('homeroom_status', 'pending')->count();
                        @endphp
                        @if($sidebarGuruPendingEks > 0)
                            <span class="ml-auto text-[10px] bg-amber-500 text-white px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $sidebarGuruPendingEks }} Pnd</span>
                        @else
                            <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Ekskul</span>
                        @endif
                    </a>

                    <!-- Kelompok: Kedisiplinan & Prestasi Murid -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Kedisiplinan & Prestasi</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('violations.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('violations.*') ? 'active' : '' }}" title="Catatan & Pelanggaran Tata Tertib Murid">
                        <i class="bi bi-journal-check text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Catatan & Pelanggaran</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Tatib</span>
                    </a>
                    <a href="{{ route('merits.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('merits.*') ? 'active' : '' }}" title="Prestasi & Merit Points Murid Kelas">
                        <i class="bi bi-trophy-fill text-base mr-3 text-amber-500"></i>
                        <span class="sidebar-text">Prestasi Murid Kelas</span>
                        <span class="ml-auto text-[10px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full font-bold">Merit</span>
                    </a>
                    <a href="{{ route('gate_passes.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('gate_passes.*') ? 'active' : '' }}" title="Surat Izin Keluar Lingkungan Sekolah (Gate Pass)">
                        <i class="bi bi-door-open-fill text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Gate Pass (Izin Keluar)</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Pass</span>
                    </a>

                    <!-- Kelompok: E-Kinerja & Tugas Kedinasan -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>E-Kinerja & Kedinasan</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('performances.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('performances.*') ? 'active' : '' }}" title="Jurnal Aktivitas & Kinerja Saya">
                        <i class="bi bi-journal-bookmark-fill text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Jurnal Kinerja Saya</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">E-Kinerja</span>
                    </a>

                @elseif(Auth::user()->isOrangTua())
                    <!-- ========================================================= -->
                    <!-- 4. ROLE ORANG TUA (WALI MURID)                            -->
                    <!-- ========================================================= -->

                    <!-- Kelompok: Pantauan Utama Ananda -->
                    <div class="sidebar-heading px-3 pt-2 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Pantauan Ananda</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('ortu.dashboard') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ortu.dashboard') ? 'active' : '' }}" title="Dasbor Presensi Ananda">
                        <i class="bi bi-house-door text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Dasbor Presensi Anak</span>
                    </a>
                    <a href="{{ route('ortu.attendance.rekap') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ortu.attendance.rekap*') ? 'active' : '' }}" title="Rekapitulasi Presensi Kehadiran Bulanan">
                        <i class="bi bi-calendar-check text-base mr-3 text-emerald-500"></i>
                        <span class="sidebar-text">Rekap Presensi Anak</span>
                        <span class="ml-auto text-[10px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold">Bulan Ini</span>
                    </a>
                    <a href="{{ route('ortu.child.profile') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ortu.child.*') ? 'active' : '' }}" title="Biodata & Profil Dapodik Ananda">
                        <i class="bi bi-person-vcard text-base mr-3 text-slate-400"></i>
                        <span class="sidebar-text">Biodata & Profil Anak</span>
                    </a>

                    <!-- Kelompok: Karakter, Tatib & Ekstrakurikuler -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Karakter & Ekskul</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('ortu.child.merits') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ortu.child.merits') ? 'active' : '' }}" title="Prestasi & Piagam Apresiasi Ananda">
                        <i class="bi bi-trophy-fill text-base mr-3 text-amber-500"></i>
                        <span class="sidebar-text">Prestasi & Karakter Anak</span>
                        <span class="ml-auto text-[10px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full font-bold">Bintang</span>
                    </a>
                    <a href="{{ route('ortu.child.violations') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ortu.child.violations') ? 'active' : '' }}" title="Buku Saku Digital & Tata Tertib Ananda">
                        <i class="bi bi-book-half text-base mr-3 text-amber-500"></i>
                        <span class="sidebar-text">Buku Saku & Tatib Anak</span>
                    </a>
                    <a href="{{ route('ortu.extracurriculars.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ortu.extracurriculars.*') ? 'active' : '' }}" title="Pendaftaran & Presensi Ekstrakurikuler Ananda">
                        <i class="bi bi-stars text-base mr-3 text-rose-500"></i>
                        <span class="sidebar-text">Ekstrakurikuler Anak</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full font-bold">Minat</span>
                    </a>

                    <!-- Kelompok: Layanan & Aspirasi Wali Murid -->
                    <div class="sidebar-heading px-3 pt-3 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        <span>Layanan & Aspirasi</span>
                        <i class="bi bi-dash opacity-30 text-xs"></i>
                    </div>
                    <a href="{{ route('ortu.permissions.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ortu.permissions.*') ? 'active' : '' }}" title="Formulir Pengajuan Izin / Sakit Ananda">
                        <i class="bi bi-file-earmark-medical text-base mr-3 text-purple-500"></i>
                        <span class="sidebar-text">Pengajuan Izin / Sakit</span>
                        <span class="ml-auto text-[10px] bg-purple-50 text-purple-600 px-2 py-0.5 rounded-full font-bold">Aktif</span>
                    </a>
                    <a href="{{ route('ortu.complaints.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('ortu.complaints.*') ? 'active' : '' }}" title="Kanal Pengaduan Aman & Rahasia (Anti-Bullying)">
                        <i class="bi bi-shield-shaded text-base mr-3 text-rose-600"></i>
                        <span class="sidebar-text">Kanal Pengaduan Aman</span>
                        <span class="ml-auto text-[10px] bg-rose-50 text-rose-700 px-2 py-0.5 rounded-full font-bold">Rahasia</span>
                    </a>
                @endif

                <!-- ========================================================= -->
                <!-- 5. AKUN PENGGUNA (SEMUA ROLE)                             -->
                <!-- ========================================================= -->
                <div class="sidebar-heading px-3 pt-3.5 pb-1 flex items-center justify-between text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                    <span>Panduan & Akun</span>
                    <i class="bi bi-dash opacity-30 text-xs"></i>
                </div>
                <a href="{{ route('guide.index') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('guide.*') ? 'active' : '' }}" title="Buku Panduan & SOP Pengoperasian Sistem">
                    <i class="bi bi-book-half text-base mr-3 text-rose-500"></i>
                    <span class="sidebar-text">Buku Panduan (SOP)</span>
                    <span class="ml-auto text-[10px] bg-rose-50 text-rose-700 px-2 py-0.5 rounded-full font-bold">SOP</span>
                </a>
                <a href="{{ route('profile.show') }}" @click="if (window.innerWidth < 992) sidebarOpen = false" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" title="Lihat & Perbarui Profil Saya">
                    <i class="bi bi-person-circle text-base mr-3 text-slate-400"></i>
                    <span class="sidebar-text">Lihat Profil Saya</span>
                </a>

                <!-- Branding Footer Card (Otomatis Disembunyikan Saat Mini/Collapsed) -->
                <div class="pt-5 px-3 sidebar-footer-card">
                    <div class="p-3 bg-rose-50/70 border border-rose-100 rounded-xl text-center">
                        <div class="text-[11px] font-bold text-rose-800">SDN Kebonagung</div>
                        <div class="text-[10px] text-rose-600 mt-0.5">Kota Pasuruan, Jawa Timur</div>
                        <div class="text-[9px] text-slate-500 mt-2 font-mono">STAR KIDS v1.0</div>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="admin-main p-4 sm:p-6 lg:p-8">
            <!-- Flash Message Alerts -->
            @if(session('success'))
                <div class="mb-5 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium shadow-xs">
                    <i class="bi bi-check-circle-fill text-emerald-600 text-lg flex-shrink-0"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium shadow-xs">
                    <i class="bi bi-exclamation-triangle-fill text-rose-600 text-lg flex-shrink-0"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-5 flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-sm font-medium shadow-xs">
                    <i class="bi bi-exclamation-circle-fill text-amber-600 text-lg flex-shrink-0"></i>
                    <div>{{ session('warning') }}</div>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-5 flex items-center gap-3 p-4 bg-blue-50 border border-blue-200 text-blue-800 rounded-xl text-sm font-medium shadow-xs">
                    <i class="bi bi-info-circle-fill text-blue-600 text-lg flex-shrink-0"></i>
                    <div>{{ session('info') }}</div>
                </div>
            @endif

            <!-- View Yield -->
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
