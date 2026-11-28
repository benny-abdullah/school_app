@extends('exports.layout_pdf')

@section('title', 'Rekap Presensi Siswa SDN Kebonagung')
@section('doc_title', 'LAPORAN REKAPITULASI PRESENSI & KEHADIRAN SISWA')
@section('doc_subtitle', 'Tanggal: ' . \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') . ' &bull; Rombel: ' . ($currentClassroom?->name ?? 'Seluruh Rombongan Belajar') . ' &bull; Dicetak: ' . date('d/m/Y H:i') . ' WIB')

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Tanggal Efektif:</strong> {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</td>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Filter Rombel:</strong> {{ $currentClassroom?->name ?? 'Semua Kelas (1A s/d 6E)' }}</td>
            <td style="width: 34%; border: none; padding: 2px 0;"><strong>Filter Status:</strong> {{ $selectedStatus === 'all' ? 'Semua Status' : $selectedStatus }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px 0;"><strong>Total Rekaman:</strong> {{ count($attendances) }} Peserta Didik</td>
            <td style="border: none; padding: 2px 0;"><strong>Hadir Tepat Waktu:</strong> {{ $attendances->where('status', 'Hadir')->count() }} Siswa</td>
            <td style="border: none; padding: 2px 0;"><strong>Terlambat / Izin / Sakit:</strong> {{ $attendances->whereIn('status', ['Terlambat', 'Izin', 'Sakit'])->count() }} Siswa</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 80px;" class="text-center">NISN</th>
            <th style="width: 160px;">Nama Lengkap Siswa</th>
            <th style="width: 50px;" class="text-center">Rombel</th>
            <th style="width: 35px;" class="text-center">L/P</th>
            <th style="width: 75px;" class="text-center">Jam Masuk</th>
            <th style="width: 75px;" class="text-center">Jam Pulang</th>
            <th style="width: 75px;" class="text-center">Status</th>
            <th style="width: 75px;">Metode</th>
            <th>Keterangan / Catatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($attendances as $idx => $att)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $att->nisn }}</td>
                <td><strong>{{ $att->student?->name ?? '-' }}</strong></td>
                <td class="text-center">{{ $att->student?->classroom?->code ?? '-' }}</td>
                <td class="text-center" style="font-weight: bold; font-size: 8pt;">{{ $att->student?->gender ?? '-' }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $att->checkin_time ?? '-' }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $att->checkout_time ?? '-' }}</td>
                <td class="text-center">
                    @if($att->status === 'Hadir')
                        <span class="badge badge-active">HADIR</span>
                    @elseif($att->status === 'Terlambat')
                        <span class="badge" style="background-color: #fffbeb; color: #b45309;">TERLAMBAT</span>
                    @elseif($att->status === 'Izin')
                        <span class="badge" style="background-color: #eff6ff; color: #1d4ed8;">IZIN</span>
                    @elseif($att->status === 'Sakit')
                        <span class="badge" style="background-color: #fdf2f8; color: #be185d;">SAKIT</span>
                    @else
                        <span class="badge" style="background-color: #fef2f2; color: #b91c1c;">ALPA</span>
                    @endif
                </td>
                <td style="font-size: 7.5pt; text-transform: capitalize;">{{ str_replace('_', ' ', $att->method ?? 'Scanner') }}</td>
                <td style="font-size: 7.5pt;">{{ $att->notes ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center" style="padding: 20px;">Tidak ada rekaman data presensi untuk kriteria tanggal & filter ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<table style="width: 100%; margin-top: 25px; border: none; font-size: 8.5pt;">
    <tr>
        <td style="width: 65%; border: none;"></td>
        <td style="width: 35%; text-align: center; border: none;">
            Pasuruan, {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}<br>
            <strong>Kepala Sekolah UPTD SDN Kebonagung</strong>
            <br><br><br><br>
            <strong><u>WAHYU AGUNG SETIYAWAN, S.Pd.</u></strong><br>
            NIP. 198708222019031004
        </td>
    </tr>
</table>
@endsection
