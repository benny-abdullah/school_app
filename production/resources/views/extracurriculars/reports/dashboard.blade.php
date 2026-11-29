@extends('layouts.app')

@section('title', 'Dasbor Rekapitulasi Ekstrakurikuler - SDN Kebonagung')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-2">
                <i class="bi bi-shield-check"></i> Supervisi Eksekutif Kepala Sekolah
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dasbor Analitik & Rekap Ekstrakurikuler</h1>
            <p class="text-xs text-slate-500 mt-1">
                Pemantauan menyeluruh tingkat partisipasi 28 rombel, rata-rata kehadiran siswa, serta kepatuhan unggah berkas presensi fisik bertanda tangan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('extracurriculars.export.excel') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-emerald-200 text-emerald-700 hover:bg-emerald-50">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600"></i>
                <span>Unduh Laporan Excel</span>
            </a>
            <a href="{{ route('extracurriculars.export.pdf') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh Rekap PDF</span>
            </a>
            <a href="{{ route('extracurriculars.index') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs">
                <i class="bi bi-gear"></i> Katalog Master
            </a>
        </div>
    </div>

    <!-- 4 KPI Eksekutif Utama -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Partisipasi Siswa Sekolah -->
        <div class="card p-5 border border-slate-200">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Partisipasi Siswa</span>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-indigo-600">{{ $kpis['unique_enrolled'] }}</span>
                <span class="text-xs text-slate-400 font-bold">/ {{ $kpis['total_students'] }} Siswa</span>
            </div>
            <div class="mt-2 w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $kpis['participation_rate'] }}%"></div>
            </div>
            <p class="text-[11px] text-indigo-700 font-bold mt-1.5">{{ $kpis['participation_rate'] }}% Peserta Didik Aktif</p>
        </div>

        <!-- 2. Sesi Pertemuan Terselenggara -->
        <div class="card p-5 border border-slate-200">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Sesi Terlaksana</span>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ $kpis['total_sessions'] }}</span>
                <span class="text-xs text-slate-400 font-bold">Pertemuan</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-3 flex items-center gap-1">
                <i class="bi bi-calendar3 text-slate-400"></i>
                <span>Dari {{ $kpis['active_programs'] }} program aktif</span>
            </p>
        </div>

        <!-- 3. Kepatuhan Unggah Bukti Fisik -->
        <div class="card p-5 border border-slate-200">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Kepatuhan Berkas Fisik</span>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold {{ $kpis['upload_compliance_rate'] >= 80 ? 'text-emerald-600' : 'text-amber-500' }}">
                    {{ $kpis['upload_compliance_rate'] }}%
                </span>
                <span class="text-xs text-slate-400 font-bold">({{ $kpis['uploaded_sheets'] }}/{{ max(1, $kpis['total_sessions']) }})</span>
            </div>
            <div class="mt-2 w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="{{ $kpis['upload_compliance_rate'] >= 80 ? 'bg-emerald-500' : 'bg-amber-500' }} h-1.5 rounded-full" style="width: {{ $kpis['upload_compliance_rate'] }}%"></div>
            </div>
            <p class="text-[11px] {{ $kpis['upload_compliance_rate'] >= 80 ? 'text-emerald-700 font-bold' : 'text-amber-600 font-bold' }} mt-1.5">
                Scan bertanda tangan pembina
            </p>
        </div>

        <!-- 4. Rata-rata Kehadiran Kumulatif -->
        <div class="card p-5 border border-slate-200">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Rata-rata Kehadiran</span>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-rose-600">{{ $kpis['avg_attendance_rate'] }}%</span>
                <span class="text-xs text-slate-400 font-bold">Hadir di Lapangan</span>
            </div>
            <div class="mt-2 w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-rose-500 h-1.5 rounded-full" style="width: {{ $kpis['avg_attendance_rate'] }}%"></div>
            </div>
            <p class="text-[11px] text-slate-500 mt-1.5">Akumulasi seluruh sesi</p>
        </div>
    </div>

    <!-- Tabel Rekapitulasi Komprehensif per Program Ekstrakurikuler -->
    <div class="card overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-trophy-fill text-amber-500"></i>
                    Evaluasi Kinerja Seluruh Program Ekstrakurikuler
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Ringkasan kuota, jumlah sesi, tingkat kehadiran, dan kelengkapan bukti scan dokumen.</p>
            </div>
            <span class="text-xs font-bold text-slate-600">{{ count($programs) }} Program Terdaftar</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4 w-10 text-center">No</th>
                        <th class="py-3 px-4">Program & Kategori</th>
                        <th class="py-3 px-4">Pembina / Pelatih</th>
                        <th class="py-3 px-4">Kapasitas & Kuota</th>
                        <th class="py-3 px-4 text-center">Sesi Latihan</th>
                        <th class="py-3 px-4 text-center">Rata-rata Hadir</th>
                        <th class="py-3 px-4 text-center">Kelengkapan Bukti Fisik</th>
                        <th class="py-3 px-4 text-center">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($programs as $idx => $prog)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-extrabold text-slate-900">{{ $prog['name'] }}</div>
                                <div class="text-[10px] text-rose-600 font-mono font-bold mt-0.5">{{ $prog['code'] }} &bull; <span class="text-slate-500">{{ $prog['category'] }}</span></div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $prog['instructor_name'] }}</div>
                                @if($prog['instructor_phone'])
                                    <div class="text-[10px] text-emerald-600 font-medium mt-0.5">
                                        <i class="bi bi-whatsapp"></i> {{ $prog['instructor_phone'] }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                    <span class="text-slate-700">{{ $prog['approved_count'] }} / {{ $prog['quota'] }} Siswa</span>
                                    <span class="{{ $prog['remaining_quota'] <= 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                        {{ $prog['remaining_quota'] <= 0 ? 'Penuh' : 'Sisa ' . $prog['remaining_quota'] }}
                                    </span>
                                </div>
                                @php
                                    $pct = min(100, round(($prog['approved_count'] / max(1, $prog['quota'])) * 100));
                                    $color = $pct >= 90 ? 'bg-rose-500' : ($pct >= 60 ? 'bg-amber-500' : 'bg-emerald-500');
                                @endphp
                                <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                    <div class="{{ $color }} h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-extrabold">
                                    {{ $prog['sessions_count'] }} Sesi
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-extrabold text-sm {{ $prog['attendance_rate'] >= 75 ? 'text-emerald-600' : ($prog['attendance_rate'] >= 50 ? 'text-amber-600' : 'text-slate-400') }}">
                                    {{ $prog['sessions_count'] > 0 ? $prog['attendance_rate'] . '%' : '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($prog['sessions_count'] == 0)
                                    <span class="text-[10px] text-slate-400">Belum ada sesi</span>
                                @elseif($prog['uploaded_count'] == $prog['sessions_count'])
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="bi bi-check-all"></i> Lengkap ({{ $prog['uploaded_count'] }}/{{ $prog['sessions_count'] }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="bi bi-exclamation-triangle"></i> {{ $prog['uploaded_count'] }}/{{ $prog['sessions_count'] }} Terunggah
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('extracurriculars.sessions.index', $prog['id']) }}" class="btn-secondary px-2.5 py-1 text-xs text-indigo-700 hover:bg-indigo-50 border border-indigo-200" title="Buka Riwayat Sesi & Presensi">
                                        <i class="bi bi-eye"></i> Sesi
                                    </a>
                                    <a href="{{ route('extracurriculars.blank_sheet.pdf', $prog['id']) }}" class="btn-secondary px-2 py-1 text-xs text-slate-600 hover:bg-slate-100" target="_blank" title="Cetak Blanko Hadir Lapangan">
                                        <i class="bi bi-printer"></i> Blanko
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">Belum ada program ekstrakurikuler.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Matriks Partisipasi Siswa per Rombel (28 Rombel Kelas 1A s/d 6E) -->
    <div class="card p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-diagram-3-fill text-indigo-600"></i> Sebaran Partisipasi Siswa per Rombel (28 Kelas)
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Jumlah siswa yang telah disetujui wali kelas untuk mengikuti ekstrakurikuler.</p>
            </div>
            <span class="text-xs text-slate-500 font-medium">Total: 791 Peserta Didik</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-3">
            @foreach($classrooms as $cls)
                @php
                    $clsTotal = max(1, $cls->students_count);
                    $clsEnrolled = $cls->enrolled_students_count;
                    $clsPct = round(($clsEnrolled / $clsTotal) * 100);
                @endphp
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50/40 hover:border-indigo-300 transition-all">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-black text-slate-800">Kelas {{ $cls->code }}</span>
                        <span class="text-[10px] font-bold text-indigo-600">{{ $clsPct }}%</span>
                    </div>
                    <div class="text-[11px] text-slate-500 font-medium">
                        <strong class="text-slate-900">{{ $clsEnrolled }}</strong> / {{ $cls->students_count }} Siswa
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-1 mt-1.5 overflow-hidden">
                        <div class="bg-indigo-600 h-1 rounded-full" style="width: {{ $clsPct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Riwayat Sesi Latihan Terbaru & Status Berkas Scan Lapangan -->
    <div class="card overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="text-xs font-black uppercase text-slate-600 tracking-wider flex items-center gap-2">
                <i class="bi bi-clock-history text-indigo-600"></i> 10 Sesi Latihan Terbaru & Berkas Bukti Scan
            </h3>
            <span class="text-xs text-slate-400 font-medium">Arsip Dokumen Otentik</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4">Tanggal & Waktu</th>
                        <th class="py-3 px-4">Ekstrakurikuler</th>
                        <th class="py-3 px-4">Pembina di Lapangan</th>
                        <th class="py-3 px-4 text-center">Kehadiran</th>
                        <th class="py-3 px-4 text-center">Status Berkas Scan Fisik</th>
                        <th class="py-3 px-4 text-center">Aksi Berkas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentSessions as $session)
                        @php
                            $attCount = $session->attendances->count();
                            $hadir = $session->attendances->where('status', 'Hadir')->count();
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="font-extrabold text-slate-900">{{ $session->session_date->format('d/m/Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $session->start_time }} - {{ $session->end_time }} WIB</div>
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-800">{{ $session->extracurricular?->name }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $session->instructor_present }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-extrabold text-emerald-600">{{ $hadir }}</span> / <span class="text-slate-400">{{ $attCount }} Siswa</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($session->attendance_sheet_file)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <i class="bi bi-file-earmark-check-fill text-emerald-600"></i> Terunggah
                                    </span>
                                    <div class="text-[9px] text-slate-400 mt-0.5">Oleh: {{ $session->sheetUploader?->name ?? 'Operator' }}</div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="bi bi-x-circle"></i> Belum Diunggah
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($session->attendance_sheet_file)
                                        <a href="{{ $session->attendance_sheet_url }}" target="_blank" class="btn-primary px-2.5 py-1 text-[11px] bg-emerald-600 hover:bg-emerald-700 text-white flex items-center gap-1" title="Lihat Bukti Scan Pembina">
                                            <i class="bi bi-eye-fill"></i> Bukti Scan
                                        </a>
                                    @endif
                                    <a href="{{ route('extracurriculars.sessions.attendance', $session) }}" class="btn-secondary px-2 py-1 text-[11px] text-indigo-700 hover:bg-indigo-50 border border-indigo-200" title="Buka Lembar Presensi Sistem">
                                        <i class="bi bi-card-checklist"></i> Presensi
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada sesi latihan yang diselenggarakan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
