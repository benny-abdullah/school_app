@extends('exports.layout_pdf')

@section('title', 'Rekap Presensi Siswa Kelas ' . ($classroom->name ?? 'Binaan') . ' - SDN Kebonagung')
@section('doc_title', 'LAPORAN REKAPITULASI PRESENSI SISWA KELAS ' . strtoupper($classroom->name ?? 'BINAAN'))
@section('doc_subtitle', 'Periode Bulan: ' . $monthLabel . ' &bull; Wali Kelas: ' . ($user->name ?? '-') . ' &bull; Dicetak: ' . date('d/m/Y H:i') . ' WIB')

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Rombongan Belajar:</strong> Kelas {{ $classroom->name ?? '-' }} ({{ $classroom->code ?? '-' }})</td>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Wali Kelas:</strong> {{ $user->name ?? '-' }}</td>
            <td style="width: 34%; border: none; padding: 2px 0;"><strong>NIP Guru:</strong> {{ $user->nip_nuptk ?? '-' }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px 0;"><strong>Periode Rekap:</strong> Bulan {{ $monthLabel }}</td>
            <td style="border: none; padding: 2px 0;"><strong>Total Baris Presensi:</strong> {{ count($attendances) }} Entri</td>
            <td style="border: none; padding: 2px 0;"><strong>Filter Status:</strong> {{ $selectedStatus === 'all' ? 'Semua Status' : $selectedStatus }}</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 75px;" class="text-center">Tanggal</th>
            <th style="width: 80px;" class="text-center">NISN</th>
            <th style="width: 160px;">Nama Lengkap Siswa</th>
            <th style="width: 70px;" class="text-center">Jam Masuk</th>
            <th style="width: 70px;" class="text-center">Jam Pulang</th>
            <th style="width: 75px;" class="text-center">Status</th>
            <th style="width: 65px;" class="text-center">Metode</th>
            <th>Keterangan / Catatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($attendances as $idx => $att)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-size: 8pt;">{{ \Carbon\Carbon::parse($att->date)->format('d/m/Y') }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $att->nisn }}</td>
                <td><strong>{{ $att->student?->name ?? '-' }}</strong></td>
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
                <td class="text-center" style="font-size: 8pt;">{{ ucfirst(str_replace('_', ' ', $att->method ?? 'Scanner')) }}</td>
                <td style="font-size: 8pt;">{{ $att->notes ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center" style="padding: 20px;">Tidak ada catatan presensi siswa pada periode bulan yang dipilih.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
