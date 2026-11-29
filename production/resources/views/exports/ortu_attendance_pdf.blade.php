@extends('exports.layout_pdf')

@section('title', 'Slip Presensi Ananda ' . ($student->name ?? 'Siswa') . ' - SDN Kebonagung')
@section('doc_title', 'SLIP REKAPITULASI KEHADIRAN PESERTA DIDIK')
@section('doc_subtitle', 'Periode Bulan: ' . $monthLabel . ' &bull; Dicetak: ' . date('d/m/Y H:i') . ' WIB')

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 50%; border: none; padding: 2px 0;"><strong>Nama Lengkap Ananda:</strong> {{ $student->name ?? '-' }}</td>
            <td style="width: 50%; border: none; padding: 2px 0;"><strong>Kelas / Rombel:</strong> {{ $student->classroom?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px 0;"><strong>Nomor Induk Siswa Nasional (NISN):</strong> {{ $student->nisn ?? '-' }}</td>
            <td style="border: none; padding: 2px 0;"><strong>Nama Wali Murid:</strong> {{ $user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px 0;"><strong>Total Hari Tercatat:</strong> {{ count($attendances) }} Hari Efektif</td>
            <td style="border: none; padding: 2px 0;"><strong>Tepat Waktu:</strong> {{ $attendances->where('status', 'Hadir')->count() }} &bull; <strong>Terlambat:</strong> {{ $attendances->where('status', 'Terlambat')->count() }} &bull; <strong>Izin/Sakit:</strong> {{ $attendances->whereIn('status', ['Izin', 'Sakit'])->count() }}</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 85px;" class="text-center">Hari & Tanggal</th>
            <th style="width: 80px;" class="text-center">Jam Masuk</th>
            <th style="width: 80px;" class="text-center">Jam Pulang</th>
            <th style="width: 90px;" class="text-center">Status</th>
            <th style="width: 75px;" class="text-center">Metode</th>
            <th>Catatan / Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($attendances as $idx => $att)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-size: 8pt;">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('D, d/m/Y') }}</td>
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
                <td colspan="7" class="text-center" style="padding: 20px;">Tidak ada catatan kehadiran pada periode bulan yang dipilih.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('signature')
<div style="margin-top: 25px; width: 100%;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 50%; text-align: center; border: none; font-size: 8.5pt;">
                Mengetahui,<br>
                Orang Tua / Wali Murid<br><br><br><br>
                <strong><u>{{ $user->name ?? '........................................' }}</u></strong>
            </td>
            <td style="width: 50%; text-align: center; border: none; font-size: 8.5pt;">
                Pasuruan, {{ \Carbon\Carbon::today('Asia/Jakarta')->translatedFormat('d F Y') }}<br>
                Wali Kelas {{ $student->classroom?->name ?? '' }}<br><br><br><br>
                <strong><u>{{ $student->classroom?->homeroomTeacher?->name ?? '........................................' }}</u></strong><br>
                NIP. {{ $student->classroom?->homeroomTeacher?->nip_nuptk ?? '-' }}
            </td>
        </tr>
    </table>
</div>
@endsection
