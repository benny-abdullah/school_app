@extends('layouts.app')

@section('title', 'Dasbor Eksekutif Kepala Sekolah')

@section('content')
<div class="space-y-6">
    <!-- Top Welcome Banner -->
    <div class="bg-gradient-to-r from-rose-600 via-rose-700 to-rose-800 rounded-2xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden">
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-semibold mb-3">
                <i class="bi bi-shield-check"></i> Hak Akses: Super Admin / Kepala Sekolah
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}</h1>
            <p class="text-rose-100 text-sm mt-1 max-w-2xl">
                Pantauan eksekutif kesiswaan, kepegawaian, dan kehadiran realtime 29 rombongan belajar SDN Kebonagung Kota Pasuruan.
            </p>
            <div class="flex flex-wrap items-center gap-4 mt-4 pt-3 border-t border-white/20 text-xs font-medium text-rose-100">
                <div class="flex items-center gap-1.5">
                    <i class="bi bi-clock-history"></i> Realtime: <span class="font-bold text-white">{{ $currentTimeWib }}</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <i class="bi bi-geo-alt"></i> Lokasi: <span class="font-bold text-white">SDN Kebonagung Kota Pasuruan</span>
                </div>
            </div>
        </div>
        <!-- Decorative Circle -->
        <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
    </div>

    <!-- Executive KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Siswa -->
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Siswa Aktif</span>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format($totalStudents) }}</span>
                <span class="text-xs font-semibold text-emerald-600 flex items-center">
                    <i class="bi bi-arrow-up-short text-base"></i> 100% Dapodik
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Tersebar di {{ $totalClasses }} Rombel Kelas</p>
        </div>

        <!-- Card 2: Kehadiran Hari Ini -->
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Tingkat Kehadiran</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ $attendanceStats['rate'] }}%</span>
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                    Sangat Baik
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">{{ $attendanceStats['present'] }} siswa hadir tepat waktu</p>
        </div>

        <!-- Card 3: Total Rombel Master -->
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Rombongan Belajar</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                    <i class="bi bi-diagram-3-fill"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ $totalClasses }} Kelas</span>
                <span class="text-xs font-medium text-slate-500">Tingkat 1 - 6</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">{{ $totalClasses }} Rombel Aktif (Tingkat 1 - 6)</p>
        </div>

        <!-- Card 4: GTK & Tenaga Pendidik -->
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Guru & GTK</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                    <i class="bi bi-person-workspace"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ $totalTeachers }} Orang</span>
                <span class="text-xs font-semibold text-emerald-600">Aktif Mengajar</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Wali Kelas, Guru Mapel & TU</p>
        </div>
    </div>

    <!-- AI Pedagogical Analysis Banner (Tahap 7) -->
    <div class="bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 rounded-2xl p-5 text-white shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4 border border-purple-800/40">
        <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-amber-400 to-rose-400 p-0.5 flex items-center justify-center text-slate-950 font-black text-xl shrink-0 shadow-sm mt-0.5">
                <i class="bi bi-stars"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-[10px] font-black uppercase tracking-wider bg-purple-500/30 border border-purple-400/40 text-purple-200 px-2 py-0.5 rounded-full">
                        AI Pedagogic Insight &bull; Gemini 1.5 Flash
                    </span>
                    <span class="text-xs text-slate-400 font-mono">Realtime Monitoring</span>
                </div>
                <h3 class="text-sm font-bold text-white">Analisis Kecerdasan Artifisial Kedisiplinan & Iklim Belajar Sekolah</h3>
                <p class="text-xs text-slate-300 mt-1 leading-relaxed max-w-2xl">
                    Tingkat kedisiplinan gerbang SDN Kebonagung hari ini terpantau <strong>{{ $attendanceStats['rate'] }}%</strong>. Sistem mendeteksi kestabilan kehadiran di seluruh rombel, dengan rekomendasi pendekatan disiplin positif untuk siswa dengan riwayat terlambat.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('ai.analytics.index') }}" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/20 transition flex items-center gap-1.5 cursor-pointer">
                <i class="bi bi-stars text-amber-300"></i>
                <span>Buka Pusat Analisis AI</span>
            </a>
        </div>
    </div>

    <!-- Statistik Interaktif & Grafik Chart.js Dapodik (Tahap 2) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Grafik 1: Distribusi Siswa di 28 Rombel (8 Kolom) -->
        <div class="lg:col-span-8 card p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <i class="bi bi-bar-chart-line-fill text-rose-600"></i> Distribusi Siswa Riil di 28 Rombel
                    </h3>
                    <p class="text-xs text-slate-500">Jumlah peserta didik per rombongan belajar (Tingkat 1A s/d 6E)</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                    Total {{ number_format($totalStudents) }} Siswa
                </span>
            </div>

            <!-- Canvas Chart -->
            <div class="h-64 sm:h-72 w-full">
                <canvas id="rombelBarChart"></canvas>
            </div>
        </div>

        <!-- Grafik 2: Komposisi Gender & Kuota Sekolah (4 Kolom) -->
        <div class="lg:col-span-4 space-y-4">
            <!-- Doughnut Chart Gender Siswa -->
            <div class="card p-5 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wide flex items-center gap-1.5">
                        <i class="bi bi-pie-chart-fill text-indigo-600"></i> Rasio Gender Siswa
                    </h3>
                    <span class="text-[11px] font-mono font-bold text-slate-500">791 Siswa</span>
                </div>

                <div class="h-44 w-full flex items-center justify-center">
                    <canvas id="genderDoughnutChart"></canvas>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-center">
                    <div class="p-2 rounded-xl bg-blue-50/70 border border-blue-100">
                        <span class="text-[10px] font-bold text-blue-700 uppercase">Laki-Laki</span>
                        <div class="text-lg font-black text-blue-900">{{ $genderStats['male'] }}</div>
                        <span class="text-[10px] text-blue-600 font-semibold">{{ round($genderStats['male'] / max(1, $totalStudents) * 100, 1) }}%</span>
                    </div>
                    <div class="p-2 rounded-xl bg-pink-50/70 border border-pink-100">
                        <span class="text-[10px] font-bold text-pink-700 uppercase">Perempuan</span>
                        <div class="text-lg font-black text-pink-900">{{ $genderStats['female'] }}</div>
                        <span class="text-[10px] text-pink-600 font-semibold">{{ round($genderStats['female'] / max(1, $totalStudents) * 100, 1) }}%</span>
                    </div>
                </div>
            </div>

            <!-- Info Card Daya Tampung Kuota Sekolah -->
            <div class="card p-4.5 bg-gradient-to-br from-slate-900 to-slate-800 text-white space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-300 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="bi bi-buildings-fill text-amber-400"></i> Kuota & Daya Tampung
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                        {{ $occupancyRate }}% Terisi
                    </span>
                </div>

                <div>
                    <div class="flex items-baseline justify-between text-xs mb-1">
                        <span class="text-slate-300">Total Terisi:</span>
                        <span class="font-extrabold text-white font-mono">{{ $totalStudents }} / {{ $totalCapacity }} Kursi</span>
                    </div>
                    <!-- Progress Bar Kuota -->
                    <div class="w-full bg-slate-700 rounded-full h-2 overflow-hidden">
                        <div class="bg-gradient-to-r from-emerald-400 to-teal-300 h-2 rounded-full" style="width: {{ $occupancyRate }}%"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-700 text-xs">
                    <div>
                        <span class="text-[10px] text-slate-400 block">Sisa Kuota:</span>
                        <span class="font-bold text-amber-300">{{ $totalCapacity - $totalStudents }} Kursi</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block">Kapasitas Maks:</span>
                        <span class="font-bold text-slate-200">32 Siswa / Kelas</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Master Rombel Overview -->
    <div class="card overflow-hidden">
        <div class="card-header flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-grid-3x3-gap-fill text-rose-600"></i>
                    Distribusi Master Rombongan Belajar
                </h2>
                <p class="text-xs text-slate-500">Seluruh kelas telah terdaftar di database MySQL <span class="font-mono text-rose-600 font-bold">db_starkids</span> (Klik kotak atau icon detail untuk melihat data siswa)</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Search Box for Classrooms -->
                <div class="relative w-full sm:w-56">
                    <i class="bi bi-search absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                    <input type="text" id="rombelCardSearch" placeholder="Cari rombel / nama wali..." 
                        class="w-full pl-8 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none"
                        oninput="filterRombelCards()">
                </div>
                <span class="status-badge status-active">
                    <i class="bi bi-database-check"></i> {{ $totalClasses }} Rombel Terverifikasi
                </span>
            </div>
        </div>

        <div class="p-5">
            <div id="rombelCardGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @foreach($classrooms as $cls)
                    <div class="rombel-card p-3 rounded-xl border border-slate-200 bg-white hover:border-rose-400 hover:shadow-md transition-all group flex flex-col justify-between cursor-pointer"
                         data-code="{{ strtolower($cls->code) }}"
                         data-name="{{ strtolower($cls->name) }}"
                         data-teacher="{{ strtolower($cls->homeroom_teacher ?? '') }}"
                         onclick="openClassroomDetailModal({{ $cls->id }})"
                         title="Klik untuk melihat siswa {{ $cls->name }}">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-extrabold text-sm text-slate-900 group-hover:text-rose-600 transition">{{ $cls->code }}</span>
                                    <!-- Icon Detail -->
                                    <button type="button" 
                                        onclick="event.stopPropagation(); openClassroomDetailModal({{ $cls->id }})"
                                        class="w-6 h-6 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center text-xs transition shadow-2xs"
                                        title="Lihat Detail Siswa {{ $cls->name }}">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                </div>
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600 group-hover:bg-rose-50 group-hover:text-rose-600 transition">
                                    {{ $cls->total_students }} Siswa
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500 truncate" title="{{ $cls->homeroom_teacher }}">
                                <i class="bi bi-person text-slate-400"></i> {{ $cls->homeroom_teacher ?? 'Belum Ditugaskan' }}
                            </div>
                        </div>
                        <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[10px]">
                            <span class="text-emerald-600 font-bold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> 100%
                            </span>
                            <span class="text-rose-600 group-hover:text-rose-700 font-bold flex items-center gap-0.5">
                                <i class="bi bi-people-fill text-[11px]"></i> Detail &rarr;
                            </span>
                        </div>
                    </div>
                @endforeach

                <!-- Empty State jika pencarian rombel tidak ditemukan -->
                <div id="rombelNoCardFound" class="hidden col-span-full py-10 text-center text-slate-400">
                    <i class="bi bi-search text-2xl text-slate-300 mb-2 block"></i>
                    <p class="text-xs font-bold text-slate-600">Rombel tidak ditemukan</p>
                    <p class="text-[11px] text-slate-400">Tidak ada rombel yang cocok dengan kata kunci tersebut</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- Modal Detail Siswa Rombel (Live Search & Fast Filter)                     -->
<!-- ========================================================================= -->
<div id="classroomDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeClassroomDetailModal()"></div>

    <!-- Modal Box Container -->
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4 text-center">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-4xl border border-slate-100 flex flex-col max-h-[90vh]">
            
            <!-- Modal Header -->
            <div class="p-4 sm:p-5 border-b border-slate-100 bg-linear-to-r from-rose-50/60 via-white to-white flex items-start justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-linear-to-br from-rose-500 to-rose-600 text-white flex items-center justify-center text-xl shadow-sm shrink-0">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base sm:text-lg font-bold text-slate-900" id="modalClassTitle">Daftar Siswa Kelas ...</h3>
                            <span id="modalClassBadge" class="text-xs font-mono font-extrabold px-2 py-0.5 rounded-full bg-rose-100 text-rose-700">--</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5" id="modalClassSubtitle">Memuat informasi rombel...</p>
                    </div>
                </div>
                <button type="button" onclick="closeClassroomDetailModal()" 
                    class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition"
                    title="Tutup (Esc)">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <!-- Stats Bar -->
            <div class="px-5 py-3 bg-slate-50/80 border-b border-slate-100 grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 text-center shrink-0">
                <div class="bg-white p-2.5 rounded-xl border border-slate-200/70 shadow-2xs">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Terdaftar</span>
                    <span class="text-base font-extrabold text-slate-900" id="modalStatTotal">0</span>
                    <span class="text-[10px] text-slate-400 block" id="modalStatCapacity">Kapasitas: 32</span>
                </div>
                <div class="bg-white p-2.5 rounded-xl border border-slate-200/70 shadow-2xs">
                    <span class="text-[10px] font-bold text-blue-500 uppercase tracking-wider block">Laki-Laki (L)</span>
                    <span class="text-base font-extrabold text-blue-600" id="modalStatMale">0</span>
                    <span class="text-[10px] text-blue-400 block" id="modalStatMalePct">0%</span>
                </div>
                <div class="bg-white p-2.5 rounded-xl border border-slate-200/70 shadow-2xs">
                    <span class="text-[10px] font-bold text-pink-500 uppercase tracking-wider block">Perempuan (P)</span>
                    <span class="text-base font-extrabold text-pink-600" id="modalStatFemale">0</span>
                    <span class="text-[10px] text-pink-400 block" id="modalStatFemalePct">0%</span>
                </div>
                <div class="bg-white p-2.5 rounded-xl border border-slate-200/70 shadow-2xs">
                    <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block">Rata-Rata Poin</span>
                    <span class="text-base font-extrabold text-emerald-600" id="modalStatPoints">100</span>
                    <span class="text-[10px] text-emerald-500 block">Karakter & Tatib</span>
                </div>
            </div>

            <!-- Search & Filter Controls -->
            <div class="p-3 sm:p-4 border-b border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 bg-white shrink-0">
                <!-- Search Box Siswa -->
                <div class="relative flex-1">
                    <i class="bi bi-search absolute left-3 top-2.5 text-slate-400 text-sm"></i>
                    <input type="text" id="modalStudentSearchInput" 
                        placeholder="Ketik nama siswa, NISN, atau NIS untuk mencari..." 
                        class="w-full pl-9 pr-8 py-2 text-xs sm:text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition outline-none"
                        oninput="filterModalStudents()">
                    <button type="button" id="modalSearchClearBtn" onclick="clearModalSearch()" class="hidden absolute right-2.5 top-2.5 text-slate-400 hover:text-slate-600 text-xs">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                </div>

                <!-- Gender Filter Buttons -->
                <div class="flex items-center gap-1.5 self-start sm:self-auto shrink-0">
                    <button type="button" onclick="setModalGenderFilter('all')" id="btnGenderAll" 
                        class="modal-gender-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-600 text-white transition shadow-2xs">
                        Semua (<span id="countAll">0</span>)
                    </button>
                    <button type="button" onclick="setModalGenderFilter('L')" id="btnGenderL" 
                        class="modal-gender-btn px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition">
                        L (<span id="countL">0</span>)
                    </button>
                    <button type="button" onclick="setModalGenderFilter('P')" id="btnGenderP" 
                        class="modal-gender-btn px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 hover:bg-pink-50 hover:text-pink-600 transition">
                        P (<span id="countP">0</span>)
                    </button>
                </div>
            </div>

            <!-- Result Counter Bar -->
            <div class="px-5 py-2 bg-slate-50/60 border-b border-slate-100 text-[11px] text-slate-500 flex items-center justify-between shrink-0">
                <span>Menampilkan <strong id="modalShownCount" class="text-slate-900 font-extrabold">0</strong> dari <strong id="modalTotalCount" class="text-slate-900 font-extrabold">0</strong> siswa</span>
                <span class="text-slate-400 font-mono text-[10px]">UPTD SDN Kebonagung Kota Pasuruan</span>
            </div>

            <!-- Modal Content Area (Scrollable Table) -->
            <div class="flex-1 overflow-y-auto p-4 sm:p-5">
                <!-- Loading State -->
                <div id="modalLoadingState" class="py-12 text-center">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-3 border-rose-600 border-t-transparent mb-3"></div>
                    <p class="text-xs text-slate-500 font-semibold">Mengambil data peserta didik dari MySQL database...</p>
                </div>

                <!-- Error State -->
                <div id="modalErrorState" class="hidden py-10 text-center">
                    <i class="bi bi-exclamation-triangle text-3xl text-amber-500 mb-2 block"></i>
                    <p class="text-sm font-bold text-slate-800" id="modalErrorMessage">Gagal memuat data siswa</p>
                    <button type="button" onclick="retryLoadModal()" class="mt-3 px-3 py-1.5 bg-rose-600 text-white rounded-lg text-xs font-bold shadow-2xs">Coba Lagi</button>
                </div>

                <!-- Table Container -->
                <div id="modalTableArea" class="hidden overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider bg-slate-50">
                                <th class="py-2.5 px-3 text-center w-10">No</th>
                                <th class="py-2.5 px-3">Nama Siswa</th>
                                <th class="py-2.5 px-3">NISN / NIS</th>
                                <th class="py-2.5 px-3 text-center">L/P</th>
                                <th class="py-2.5 px-3">Agama</th>
                                <th class="py-2.5 px-3 text-center">Poin Disiplin</th>
                                <th class="py-2.5 px-3 text-center">Status</th>
                                <th class="py-2.5 px-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="modalStudentTableBody" class="divide-y divide-slate-100">
                            <!-- Injected by JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Empty Search State -->
                <div id="modalEmptySearchState" class="hidden py-10 text-center">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-xl">
                        <i class="bi bi-search"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-700">Tidak ada siswa yang cocok</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Silakan sesuaikan kata kunci atau bersihkan pencarian</p>
                    <button type="button" onclick="clearModalSearch()" class="mt-3 px-3 py-1 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition">
                        Reset Pencarian
                    </button>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-3 sm:p-4 border-t border-slate-100 bg-slate-50/80 flex flex-col sm:flex-row items-center justify-between gap-2.5 shrink-0">
                <a id="modalFullClassroomLink" href="#" 
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-2 rounded-xl transition">
                    <i class="bi bi-box-arrow-up-right"></i> Buka Halaman Lengkap & Ekspor Rombel Ini
                </a>
                <button type="button" onclick="closeClassroomDetailModal()" 
                    class="w-full sm:w-auto px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition shadow-2xs">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ChartClass = window.Chart;
    if (!ChartClass) return;

    // 1. Bar Chart: Distribusi 28 Rombel
    const ctxBar = document.getElementById('rombelBarChart');
    if (ctxBar) {
        new ChartClass(ctxBar, {
            type: 'bar',
            data: {
                labels: @json($rombelLabels),
                datasets: [{
                    label: 'Jumlah Siswa (Kapasitas 32)',
                    data: @json($rombelData),
                    backgroundColor: 'rgba(225, 29, 72, 0.8)',
                    hoverBackgroundColor: '#e11d48',
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.raw + ' Siswa (Maks 32)';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 35,
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { size: 10 } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 9, weight: 'bold' } }
                    }
                }
            }
        });
    }

    // 2. Doughnut Chart: Rasio Gender Siswa
    const ctxDoughnut = document.getElementById('genderDoughnutChart');
    if (ctxDoughnut) {
        new ChartClass(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: ['Laki-Laki', 'Perempuan'],
                datasets: [{
                    data: [{{ $genderStats['male'] }}, {{ $genderStats['female'] }}],
                    backgroundColor: ['#2563eb', '#db2777'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, font: { size: 10, weight: 'bold' } }
                    }
                },
                cutout: '65%'
            }
        });
    }
});

// =========================================================================
// Filter Kartu Rombongan Belajar di Dashboard
// =========================================================================
function filterRombelCards() {
    const q = (document.getElementById('rombelCardSearch').value || '').toLowerCase().trim();
    const cards = document.querySelectorAll('.rombel-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const code = card.getAttribute('data-code') || '';
        const name = card.getAttribute('data-name') || '';
        const teacher = card.getAttribute('data-teacher') || '';
        if (!q || code.includes(q) || name.includes(q) || teacher.includes(q)) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    const noCard = document.getElementById('rombelNoCardFound');
    if (noCard) {
        if (visibleCount === 0) {
            noCard.classList.remove('hidden');
        } else {
            noCard.classList.add('hidden');
        }
    }
}

// =========================================================================
// Modal Detail Siswa Rombel (Data Fetching & Live Search)
// =========================================================================
let currentClassroomStudents = [];
let currentGenderFilter = 'all';
let currentLoadedClassroomId = null;

function openClassroomDetailModal(classroomId) {
    currentLoadedClassroomId = classroomId;
    const modal = document.getElementById('classroomDetailModal');
    if (!modal) return;

    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');

    // Reset controls
    document.getElementById('modalStudentSearchInput').value = '';
    document.getElementById('modalSearchClearBtn').classList.add('hidden');
    currentGenderFilter = 'all';
    updateGenderButtonUI();

    document.getElementById('modalLoadingState').classList.remove('hidden');
    document.getElementById('modalErrorState').classList.add('hidden');
    document.getElementById('modalTableArea').classList.add('hidden');
    document.getElementById('modalEmptySearchState').classList.add('hidden');

    // Fetch data via JSON API
    fetch(`/operator/classrooms/${classroomId}/students-data`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(data => {
        if (!data.success) throw new Error(data.message || 'Gagal memuat');

        const cls = data.classroom;
        currentClassroomStudents = data.students || [];

        // Update header & badges
        document.getElementById('modalClassTitle').textContent = `Daftar Siswa ${cls.name}`;
        document.getElementById('modalClassBadge').textContent = cls.code;
        document.getElementById('modalClassSubtitle').textContent = `Wali Kelas: ${cls.homeroom_teacher} • Ruangan: ${cls.room_name}`;

        document.getElementById('modalStatTotal').textContent = cls.total_students;
        document.getElementById('modalStatCapacity').textContent = `Kapasitas: ${cls.capacity} Siswa`;
        document.getElementById('modalStatMale').textContent = cls.male_count;
        document.getElementById('modalStatMalePct').textContent = cls.total_students > 0 ? Math.round((cls.male_count / cls.total_students) * 100) + '%' : '0%';
        document.getElementById('modalStatFemale').textContent = cls.female_count;
        document.getElementById('modalStatFemalePct').textContent = cls.total_students > 0 ? Math.round((cls.female_count / cls.total_students) * 100) + '%' : '0%';
        document.getElementById('modalStatPoints').textContent = cls.avg_points + ' Pts';

        document.getElementById('countAll').textContent = cls.total_students;
        document.getElementById('countL').textContent = cls.male_count;
        document.getElementById('countP').textContent = cls.female_count;

        document.getElementById('modalFullClassroomLink').href = cls.full_url;

        document.getElementById('modalLoadingState').classList.add('hidden');
        document.getElementById('modalTableArea').classList.remove('hidden');

        renderModalStudentRows(currentClassroomStudents);
    })
    .catch(err => {
        document.getElementById('modalLoadingState').classList.add('hidden');
        document.getElementById('modalErrorState').classList.remove('hidden');
        document.getElementById('modalErrorMessage').textContent = 'Gagal memuat data rombel: ' + err.message;
    });
}

function retryLoadModal() {
    if (currentLoadedClassroomId) {
        openClassroomDetailModal(currentLoadedClassroomId);
    }
}

function closeClassroomDetailModal() {
    const modal = document.getElementById('classroomDetailModal');
    if (modal) {
        modal.classList.add('hidden');
    }
    document.body.classList.remove('overflow-hidden');
}

function setModalGenderFilter(gender) {
    currentGenderFilter = gender;
    updateGenderButtonUI();
    filterModalStudents();
}

function updateGenderButtonUI() {
    ['all', 'L', 'P'].forEach(g => {
        const btn = document.getElementById('btnGender' + (g === 'all' ? 'All' : g));
        if (btn) {
            if (currentGenderFilter === g) {
                btn.className = 'modal-gender-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-600 text-white transition shadow-2xs';
            } else {
                btn.className = 'modal-gender-btn px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition';
            }
        }
    });
}

function filterModalStudents() {
    const searchVal = (document.getElementById('modalStudentSearchInput').value || '').toLowerCase().trim();
    const clearBtn = document.getElementById('modalSearchClearBtn');
    if (searchVal) {
        clearBtn.classList.remove('hidden');
    } else {
        clearBtn.classList.add('hidden');
    }

    const filtered = currentClassroomStudents.filter(s => {
        const matchGender = (currentGenderFilter === 'all') || (s.gender === currentGenderFilter);
        const matchSearch = !searchVal || 
            (s.name && s.name.toLowerCase().includes(searchVal)) || 
            (s.nisn && s.nisn.toLowerCase().includes(searchVal)) || 
            (s.nis && s.nis.toLowerCase().includes(searchVal)) ||
            (s.religion && s.religion.toLowerCase().includes(searchVal));
        return matchGender && matchSearch;
    });

    renderModalStudentRows(filtered);
}

function clearModalSearch() {
    document.getElementById('modalStudentSearchInput').value = '';
    document.getElementById('modalSearchClearBtn').classList.add('hidden');
    filterModalStudents();
}

function renderModalStudentRows(students) {
    const tbody = document.getElementById('modalStudentTableBody');
    const emptyState = document.getElementById('modalEmptySearchState');
    const tableArea = document.getElementById('modalTableArea');

    document.getElementById('modalShownCount').textContent = students.length;
    document.getElementById('modalTotalCount').textContent = currentClassroomStudents.length;

    if (students.length === 0) {
        tbody.innerHTML = '';
        tableArea.classList.add('hidden');
        emptyState.classList.remove('hidden');
        return;
    }

    tableArea.classList.remove('hidden');
    emptyState.classList.add('hidden');

    tbody.innerHTML = students.map((s, idx) => {
        const genderBadge = s.gender === 'L' 
            ? '<span class="px-2 py-0.5 rounded-md font-bold text-[10px] bg-blue-50 text-blue-700 border border-blue-200">L</span>'
            : '<span class="px-2 py-0.5 rounded-md font-bold text-[10px] bg-pink-50 text-pink-700 border border-pink-200">P</span>';

        const pointColor = s.point_balance >= 80 
            ? 'bg-emerald-50 text-emerald-700 border-emerald-200' 
            : (s.point_balance >= 50 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-rose-700 border-rose-200');

        const avatar = s.photo_url 
            ? `<img src="${s.photo_url}" class="w-7 h-7 rounded-full object-cover border border-slate-200" alt="">`
            : `<div class="w-7 h-7 rounded-full bg-rose-50 text-rose-600 font-bold text-[10px] flex items-center justify-center border border-rose-100">${escapeHtml(s.name.charAt(0))}</div>`;

        return `
            <tr class="hover:bg-slate-50/80 transition">
                <td class="py-2.5 px-3 text-center text-slate-400 font-mono">${idx + 1}</td>
                <td class="py-2.5 px-3">
                    <div class="flex items-center gap-2.5">
                        ${avatar}
                        <div class="font-bold text-slate-900">${escapeHtml(s.name)}</div>
                    </div>
                </td>
                <td class="py-2.5 px-3">
                    <span class="font-mono text-slate-700 font-semibold">${escapeHtml(s.nisn)}</span>
                    ${s.nis && s.nis !== s.nisn ? `<span class="block text-[10px] text-slate-400 font-mono">NIS: ${escapeHtml(s.nis)}</span>` : ''}
                </td>
                <td class="py-2.5 px-3 text-center">${genderBadge}</td>
                <td class="py-2.5 px-3 text-slate-600">${escapeHtml(s.religion || '-')}</td>
                <td class="py-2.5 px-3 text-center">
                    <span class="px-2.5 py-0.5 rounded-full font-bold text-[10px] border ${pointColor}">
                        ${s.point_balance} Poin
                    </span>
                </td>
                <td class="py-2.5 px-3 text-center">
                    <span class="px-2 py-0.5 rounded-full font-bold text-[10px] bg-emerald-50 text-emerald-700 border border-emerald-200">
                        ${escapeHtml(s.status_label)}
                    </span>
                </td>
                <td class="py-2.5 px-3 text-center">
                    <div class="flex items-center justify-center gap-1.5">
                        <a href="${s.print_card_url}" target="_blank" 
                           class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 flex items-center justify-center transition"
                           title="Cetak Kartu Pelajar CR-80">
                            <i class="bi bi-printer"></i>
                        </a>
                        <a href="${s.edit_url}" 
                           class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 flex items-center justify-center transition"
                           title="Edit Biodata Siswa">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function escapeHtml(text) {
    if (!text) return '';
    return text.toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeClassroomDetailModal();
    }
});
</script>
@endpush
@endsection
