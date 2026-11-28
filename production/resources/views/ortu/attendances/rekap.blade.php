@extends('layouts.app')

@section('title', 'Rekap Presensi & Kehadiran Ananda ' . ($student->name ?? 'Siswa'))

@section('content')
<div class="space-y-6">
    <!-- Header Welcome Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 text-2xl font-bold flex-shrink-0">
                <i class="bi bi-calendar-check-fill"></i>
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold mb-1">
                    <i class="bi bi-person-heart"></i> Portal Presensi Orang Tua Murid
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Rekap Presensi Ananda: {{ $student->name ?? 'Peserta Didik' }}</h1>
                <p class="text-xs text-slate-500">
                    NISN: <span class="font-mono font-bold text-slate-800">{{ $student->nisn ?? '-' }}</span> &bull; Kelas: <strong class="text-slate-800">{{ $student->classroom?->name ?? '-' }}</strong> &bull; Periode: <strong class="text-emerald-700">{{ $monthLabel }}</strong>
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($student)
                <a href="{{ route('ortu.attendance.rekap.pdf', ['month' => $selectedMonth, 'status' => $selectedStatus]) }}" class="btn-secondary px-3 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50" target="_blank">
                    <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                    <span>Unduh PDF Resmi</span>
                </a>
                <button type="button" onclick="window.print()" class="btn-secondary px-3 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer">
                    <i class="bi bi-printer-fill text-slate-600"></i>
                    <span>Cetak Slip Presensi</span>
                </button>
            @endif
            <a href="{{ route('ortu.dashboard') }}" class="btn-outline-primary px-3 py-2 text-xs flex items-center gap-1.5">
                <i class="bi bi-house-door"></i>
                <span>Dasbor Utama</span>
            </a>
        </div>
    </div>

    @if(!$student)
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-amber-900 flex items-start sm:items-center gap-3.5 shadow-xs">
            <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700 flex-shrink-0 text-lg">
                <i class="bi bi-info-circle-fill"></i>
            </div>
            <div class="flex-1 text-xs">
                <div class="font-bold text-amber-950 text-sm">Akun Wali Murid Belum Ditautkan ke Data Siswa</div>
                <div class="text-amber-800 mt-0.5">Akun Anda saat ini belum terhubung dengan nomor induk siswa (NISN) di database sekolah SDN Kebonagung. Silakan hubungi petugas Tata Usaha / Operator Sekolah untuk menghubungkan profil ananda Anda.</div>
            </div>
        </div>
    @else
        <!-- Quick Stats Cards (Dinamis Periode Terpilih) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
            <div class="card p-4 bg-white border border-slate-200">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Hari Tercatat</span>
                <div class="mt-2 text-2xl font-extrabold text-slate-900">{{ $stats['total_recorded'] }}</div>
                <p class="text-[10px] text-slate-400 mt-0.5">Hari Efektif Masuk</p>
            </div>

            <div class="card p-4 bg-white border border-slate-200">
                <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Tepat Waktu</span>
                <div class="mt-2 text-2xl font-extrabold text-emerald-600">{{ $stats['present'] }}</div>
                <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">Sebelum 07:00 WIB</p>
            </div>

            <div class="card p-4 bg-white border border-slate-200">
                <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider">Terlambat</span>
                <div class="mt-2 text-2xl font-extrabold text-amber-600">{{ $stats['late'] }}</div>
                <p class="text-[10px] text-amber-600/80 font-semibold mt-0.5">Setelah 07:00 WIB</p>
            </div>

            <div class="card p-4 bg-white border border-slate-200">
                <span class="text-[11px] font-bold text-blue-700 uppercase tracking-wider">Izin Resmi</span>
                <div class="mt-2 text-2xl font-extrabold text-blue-600">{{ $stats['permission'] }}</div>
                <p class="text-[10px] text-blue-600/80 font-semibold mt-0.5">Disetujui Wali Kelas</p>
            </div>

            <div class="card p-4 bg-white border border-slate-200">
                <span class="text-[11px] font-bold text-purple-700 uppercase tracking-wider">Sakit</span>
                <div class="mt-2 text-2xl font-extrabold text-purple-600">{{ $stats['sick'] }}</div>
                <p class="text-[10px] text-purple-600/80 font-semibold mt-0.5">Surat Dokter / Ket.</p>
            </div>

            <div class="card p-4 bg-white border border-slate-200">
                <span class="text-[11px] font-bold text-indigo-700 uppercase tracking-wider">Persentase Hadir</span>
                <div class="mt-2 text-2xl font-extrabold text-indigo-600">{{ $stats['rate'] }}%</div>
                <p class="text-[10px] text-indigo-600/80 font-semibold mt-0.5">Kehadiran Positif</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card p-4 bg-white border border-slate-200 shadow-xs">
            <form method="GET" action="{{ route('ortu.attendance.rekap') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="bi bi-calendar-month text-rose-600 mr-1"></i> Pilih Bulan Presensi
                    </label>
                    <input type="month" name="month" value="{{ $selectedMonth }}" class="input-text text-xs py-2 w-full">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="bi bi-funnel text-rose-600 mr-1"></i> Status Kehadiran
                    </label>
                    <select name="status" class="input-text text-xs py-2 w-full">
                        <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status Kehadiran</option>
                        <option value="Hadir" {{ $selectedStatus === 'Hadir' ? 'selected' : '' }}>Hadir (Tepat Waktu)</option>
                        <option value="Terlambat" {{ $selectedStatus === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="Izin" {{ $selectedStatus === 'Izin' ? 'selected' : '' }}>Izin Resmi</option>
                        <option value="Sakit" {{ $selectedStatus === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="Alpa" {{ $selectedStatus === 'Alpa' ? 'selected' : '' }}>Alpa (Tanpa Keterangan)</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="btn-primary py-2 px-4 text-xs flex-1 flex items-center justify-center gap-1.5 shadow-xs">
                        <i class="bi bi-filter"></i>
                        <span>Terapkan Filter</span>
                    </button>
                    @if($selectedStatus !== 'all' || $selectedMonth !== \Carbon\Carbon::today('Asia/Jakarta')->format('Y-m'))
                        <a href="{{ route('ortu.attendance.rekap') }}" class="btn-secondary py-2 px-3 text-xs text-slate-500 hover:text-slate-800" title="Reset Filter">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Attendance Detail Table -->
        <div class="card overflow-hidden bg-white border border-slate-200 shadow-xs" id="printable-attendance-area">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i class="bi bi-journal-check text-rose-600"></i>
                        <span>Buku Catatan Kehadiran Ananda Periode {{ $monthLabel }}</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Data terverifikasi resmi oleh sistem gerbang otomatis & pemindai barcode sekolah</p>
                </div>
                <div class="text-xs text-slate-500 font-medium">
                    Total: <strong class="text-slate-800">{{ $attendances->total() }}</strong> hari tercatat
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="table-custom w-full text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-600 uppercase tracking-wider text-[11px]">
                            <th class="py-3 px-4 text-center font-bold w-12">No</th>
                            <th class="py-3 px-4 font-bold">Hari & Tanggal</th>
                            <th class="py-3 px-4 text-center font-bold">Jam Masuk</th>
                            <th class="py-3 px-4 text-center font-bold">Jam Pulang</th>
                            <th class="py-3 px-4 text-center font-bold">Status Kehadiran</th>
                            <th class="py-3 px-4 text-center font-bold">Metode Scan</th>
                            <th class="py-3 px-4 font-bold">Catatan / Keterangan</th>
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
                                        {{ \Carbon\Carbon::parse($att->date)->translatedFormat('l, d F Y') }}
                                    </div>
                                    <div class="text-[10px] text-slate-400">
                                        {{ \Carbon\Carbon::parse($att->date)->diffForHumans() }}
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    @if($att->checkin_time)
                                        <span class="inline-flex items-center gap-1 font-mono font-bold text-slate-700 bg-slate-100 px-2.5 py-0.5 rounded text-[11px]">
                                            <i class="bi bi-clock-history text-slate-400"></i> {{ $att->checkin_time }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 font-mono">--:--</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    @if($att->checkout_time)
                                        <span class="inline-flex items-center gap-1 font-mono font-bold text-slate-700 bg-slate-100 px-2.5 py-0.5 rounded text-[11px]">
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
                                <td colspan="7" class="text-center py-12">
                                    <div class="max-w-sm mx-auto text-center">
                                        <div class="w-14 h-14 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-3 text-2xl">
                                            <i class="bi bi-calendar-x"></i>
                                        </div>
                                        <h3 class="text-sm font-bold text-slate-800">Tidak Ada Data Presensi</h3>
                                        <p class="text-xs text-slate-500 mt-1">Belum ada riwayat kehadiran ananda pada bulan {{ $monthLabel }} yang dipilih.</p>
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
    @endif
</div>

<style>
@media print {
    /* Sembunyikan elemen navigasi dan tombol saat print */
    aside, header, footer, .btn-primary, .btn-secondary, .btn-outline-primary, form, nav {
        display: none !important;
    }
    body {
        background: #fff !important;
        color: #000 !important;
        font-size: 10pt;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection
