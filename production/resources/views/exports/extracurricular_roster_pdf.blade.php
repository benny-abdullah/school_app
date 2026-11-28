@extends('exports.layout_pdf')

@section('title', 'Laporan Rekap Peserta Ekstrakurikuler SDN Kebonagung')
@section('doc_title', 'LAPORAN REKAPITULASI PESERTA RESMI EKSTRAKURIKULER')
@section('doc_subtitle', 'Tahun Ajaran 2025/2026 &bull; UPTD SDN Kebonagung &bull; Dicetak: ' . date('d/m/Y H:i') . ' WIB')

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 50%; border: none; padding: 2px 0;"><strong>Total Peserta Resmi Terdaftar:</strong> {{ count($enrollments) }} Siswa</td>
            <td style="width: 50%; border: none; padding: 2px 0;"><strong>Status Pengesahan:</strong> Disahkan Kepala Sekolah (Super Admin)</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 80px;" class="text-center">NISN</th>
            <th style="width: 160px;">Nama Siswa</th>
            <th style="width: 45px;" class="text-center">Kelas</th>
            <th style="width: 140px;">Ekstrakurikuler</th>
            <th style="width: 120px;">Pembina / Instruktur</th>
            <th style="width: 100px;">Jadwal Latihan</th>
            <th style="width: 80px;" class="text-center">Tgl Sah</th>
        </tr>
    </thead>
    <tbody>
        @forelse($enrollments as $idx => $enr)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $enr->student?->nisn ?? '-' }}</td>
                <td><strong>{{ $enr->student?->name ?? '-' }}</strong></td>
                <td class="text-center">{{ $enr->student?->classroom?->code ?? '-' }}</td>
                <td><strong>{{ $enr->extracurricular?->name ?? '-' }}</strong></td>
                <td>{{ $enr->extracurricular?->instructor_name ?? '-' }}</td>
                <td style="font-size: 8pt;">{{ $enr->extracurricular?->schedule_formatted ?? '-' }}</td>
                <td class="text-center" style="font-size: 8pt;">{{ $enr->admin_approved_at ? \Carbon\Carbon::parse($enr->admin_approved_at)->format('d/m/Y') : '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center" style="padding: 16px; color: #94a3b8;">
                    Tidak ada data peserta ekstrakurikuler resmi.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<table style="width: 100%; margin-top: 30px; border: none; font-size: 9pt;">
    <tr>
        <td style="width: 60%; border: none;"></td>
        <td style="width: 40%; border: none; text-align: center;">
            <p style="margin-bottom: 2px;">Pasuruan, {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }}</p>
            <p style="font-weight: bold; margin-bottom: 50px;">Kepala Sekolah UPTD SDN Kebonagung,</p>
            <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">WAHYU AGUNG SETIYAWAN, S.Pd.</p>
            <p style="font-size: 8pt; color: #64748b;">NIP. 198708222019031004</p>
        </td>
    </tr>
</table>
@endsection
