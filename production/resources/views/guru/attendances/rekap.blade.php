@extends('layouts.app')

@section('title', 'Rekapitulasi Presensi Siswa Kelas ' . ($classroom->code ?? 'Binaan'))

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold mb-2">
                <i class="bi bi-calendar2-check-fill"></i> Jurnal Presensi Bulanan Wali Kelas
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Rekap Presensi Siswa Kelas {{ $classroom->name ?? 'Binaan' }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                Wali Kelas: <span class="font-bold text-slate-800">{{ Auth::user()->name }}</span> (NIP: {{ Auth::user()->nip_nuptk ?? '-' }}) &bull; Periode: <strong class="text-emerald-700">{{ $monthLabel }}</strong>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('guru.attendance.rekap.pdf', ['month' => $selectedMonth, 'status' => $selectedStatus, 'search' => $search]) }}" class="btn-secondary px-3 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('guru.attendance.rekap.excel', ['month' => $selectedMonth, 'status' => $selectedStatus, 'search' => $search]) }}" class="btn-secondary px-3 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-emerald-200 text-emerald-700 hover:bg-emerald-50">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600"></i>
                <span>Unduh Excel</span>
            </a>
            <button type="button" onclick="window.print()" class="btn-secondary px-3 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer">
                <i class="bi bi-printer-fill text-slate-600"></i>
                <span>Cetak Rekap</span>
            </button>
            <a href="{{ route('guru.dashboard') }}" class="btn-outline-primary px-3 py-2 text-xs flex items-center gap-1.5">
                <i class="bi bi-arrow-left"></i>
                <span>Dasbor Kelas</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards (Dinamis Periode Terpilih) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
        <div class="card p-4 bg-white border border-slate-200">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Siswa Aktif</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900">{{ $stats['total_students'] }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Kapasitas {{ $classroom->capacity ?? 32 }} Siswa</p>
        </div>

        <div class="card p-4 bg-white border border-slate-200">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Presensi</span>
            <div class="mt-2 text-2xl font-extrabold text-indigo-600">{{ $stats['total_records'] }}</div>
            <p class="text-[10px] text-indigo-600/80 font-semibold mt-0.5">Bulan {{ $monthLabel }}</p>
        </div>

        <div class="card p-4 bg-white border border-slate-200">
            <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Hadir Tepat Waktu</span>
            <div class="mt-2 text-2xl font-extrabold text-emerald-600">{{ $stats['present'] }}</div>
            <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">Tingkat: {{ $stats['ontime_rate'] }}%</p>
        </div>

        <div class="card p-4 bg-white border border-slate-200">
            <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider">Terlambat</span>
            <div class="mt-2 text-2xl font-extrabold text-amber-600">{{ $stats['late'] }}</div>
            <p class="text-[10px] text-amber-600/80 font-semibold mt-0.5">T-1 s/d T-3</p>
        </div>

        <div class="card p-4 bg-white border border-slate-200">
            <span class="text-[11px] font-bold text-blue-700 uppercase tracking-wider">Izin & Sakit</span>
            <div class="mt-2 text-2xl font-extrabold text-blue-600">{{ $stats['permission'] + $stats['sick'] }}</div>
            <p class="text-[10px] text-blue-600/80 font-semibold mt-0.5">I: {{ $stats['permission'] }} | S: {{ $stats['sick'] }}</p>
        </div>

        <div class="card p-4 bg-white border border-slate-200">
            <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Alpa (Tanpa Ket.)</span>
            <div class="mt-2 text-2xl font-extrabold text-rose-600">{{ $stats['alpa'] }}</div>
            <p class="text-[10px] text-rose-600/80 font-semibold mt-0.5">Perlu Pembinaan</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card p-4 bg-white border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('guru.attendance.rekap') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    <i class="bi bi-calendar-month text-rose-600 mr-1"></i> Pilih Bulan Presensi
                </label>
                <input type="month" name="month" value="{{ $selectedMonth }}" class="input-text text-xs py-2 w-full">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    <i class="bi bi-funnel text-rose-600 mr-1"></i> Filter Status
                </label>
                <select name="status" class="input-text text-xs py-2 w-full">
                    <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="Hadir" {{ $selectedStatus === 'Hadir' ? 'selected' : '' }}>Hadir (Tepat Waktu)</option>
                    <option value="Terlambat" {{ $selectedStatus === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="Izin" {{ $selectedStatus === 'Izin' ? 'selected' : '' }}>Izin Resmi</option>
                    <option value="Sakit" {{ $selectedStatus === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="Alpa" {{ $selectedStatus === 'Alpa' ? 'selected' : '' }}>Alpa (Tanpa Keterangan)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    <i class="bi bi-search text-rose-600 mr-1"></i> Cari Siswa
                </label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Nama siswa / NISN..." class="input-text text-xs py-2 w-full">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="btn-primary py-2 px-4 text-xs flex-1 flex items-center justify-center gap-1.5 shadow-xs">
                    <i class="bi bi-filter"></i>
                    <span>Terapkan Filter</span>
                </button>
                @if($selectedStatus !== 'all' || $search || $selectedMonth !== \Carbon\Carbon::today('Asia/Jakarta')->format('Y-m'))
                    <a href="{{ route('guru.attendance.rekap') }}" class="btn-secondary py-2 px-3 text-xs text-slate-500 hover:text-slate-800" title="Reset Filter">
                        <i class="bi bi-x-circle"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Attendance Table -->
    <div class="card overflow-hidden bg-white border border-slate-200 shadow-xs">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
            <div>
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-table text-rose-600"></i>
                    <span>Log Detail Presensi Siswa Kelas {{ $classroom->name ?? 'Binaan' }}</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Menampilkan seluruh catatan kehadiran siswa rombel binaan pada periode {{ $monthLabel }}</p>
            </div>
            <div class="text-xs text-slate-500 font-medium">
                Total Baris: <strong class="text-slate-800">{{ $attendances->total() }}</strong> entri
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table-custom w-full text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-600 uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-4 text-center font-bold w-12">No</th>
                        <th class="py-3 px-4 font-bold">Tanggal</th>
                        <th class="py-3 px-4 font-bold">Peserta Didik</th>
                        <th class="py-3 px-4 text-center font-bold">Jam Masuk</th>
                        <th class="py-3 px-4 text-center font-bold">Jam Pulang</th>
                        <th class="py-3 px-4 text-center font-bold">Status Kehadiran</th>
                        <th class="py-3 px-4 text-center font-bold">Metode Scan</th>
                        <th class="py-3 px-4 font-bold">Keterangan / Verifikator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($attendances as $idx => $att)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 text-center font-bold text-slate-400">
                                {{ $attendances->firstItem() + $idx }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-800">
                                    {{ \Carbon\Carbon::parse($att->date)->translatedFormat('l, d M Y') }}
                                </div>
                                <div class="text-[10px] text-slate-400">
                                    {{ \Carbon\Carbon::parse($att->date)->diffForHumans() }}
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 font-bold text-xs flex-shrink-0">
                                        {{ strtoupper(substr($att->student?->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $att->student?->name ?? 'Siswa Terhapus' }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">NISN: {{ $att->nisn }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if($att->checkin_time)
                                    <span class="inline-flex items-center gap-1 font-mono font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded text-[11px]">
                                        <i class="bi bi-clock text-slate-400"></i> {{ $att->checkin_time }}
                                    </span>
                                @else
                                    <span class="text-slate-400 font-mono">--:--</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if($att->checkout_time)
                                    <span class="inline-flex items-center gap-1 font-mono font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded text-[11px]">
                                        <i class="bi bi-door-closed text-slate-400"></i> {{ $att->checkout_time }}
                                    </span>
                                @else
                                    <span class="text-slate-400 font-mono">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if($att->status === 'Hadir')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="bi bi-check-circle-fill text-emerald-600"></i> Hadir Tepat Waktu
                                    </span>
                                @elseif($att->status === 'Terlambat')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        <i class="bi bi-exclamation-triangle-fill text-amber-600"></i> Terlambat ({{ $att->late_minutes ?? 0 }} Mnt)
                                    </span>
                                @elseif($att->status === 'Izin')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <i class="bi bi-envelope-paper-fill text-blue-600"></i> Izin Resmi
                                    </span>
                                @elseif($att->status === 'Sakit')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                        <i class="bi bi-heart-pulse-fill text-purple-600"></i> Sakit
                                    </span>
                                @elseif($att->status === 'Alpa')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="bi bi-x-circle-fill text-rose-600"></i> Alpa
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $att->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if($att->method === 'barcode_nisn' || $att->method === 'barcode_card')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        <i class="bi bi-upc-scan"></i> Barcode
                                    </span>
                                @elseif($att->method === 'rfid')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        <i class="bi bi-broadcast"></i> RFID
                                    </span>
                                @elseif($att->method === 'qr_scan')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-medium bg-violet-50 text-violet-700 border border-violet-100">
                                        <i class="bi bi-qr-code"></i> QR Code
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-600">
                                        <i class="bi bi-pencil-square"></i> Manual
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600 max-w-xs truncate" title="{{ $att->notes }}">
                                {{ $att->notes ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12">
                                <div class="max-w-sm mx-auto text-center">
                                    <div class="w-14 h-14 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-3 text-2xl">
                                        <i class="bi bi-calendar-x"></i>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-800">Tidak Ada Data Presensi</h3>
                                    <p class="text-xs text-slate-500 mt-1">Belum ada catatan presensi siswa kelas {{ $classroom->name ?? 'Binaan' }} pada filter bulan {{ $monthLabel }} yang dipilih.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attendances->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
