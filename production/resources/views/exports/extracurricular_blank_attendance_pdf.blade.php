@extends('exports.layout_pdf')

@section('title', 'Blanko Presensi Lapangan - ' . $extracurricular->name)
@section('doc_title', 'LEMBAR PRESENSI MANUAL LAPANGAN EKSTRAKURIKULER')
@section('doc_subtitle', 'Program: ' . $extracurricular->name . ' (' . $extracurricular->code . ') &bull; Tahun Ajaran 2025/2026')

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 35%; border: none; padding: 2px 0;">
                <strong>Ekstrakurikuler:</strong> {{ $extracurricular->name }}
            </td>
            <td style="width: 35%; border: none; padding: 2px 0;">
                <strong>Hari / Jadwal:</strong> {{ $extracurricular->schedule_formatted }}
            </td>
            <td style="width: 30%; border: none; padding: 2px 0;">
                <strong>Lokasi:</strong> {{ $extracurricular->location }}
            </td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px 0;">
                <strong>Pembina / Pelatih:</strong> {{ $extracurricular->instructor_name }}
            </td>
            <td style="border: none; padding: 2px 0;">
                <strong>Tanggal Riil:</strong> ....................................................
            </td>
            <td style="border: none; padding: 2px 0;">
                <strong>Waktu Riil:</strong> ........ : ........ s/d ........ : ........ WIB
            </td>
        </tr>
        <tr>
            <td colspan="3" style="border: none; padding: 4px 0 2px 0;">
                <strong>Jurnal / Materi Pelatihan Hari Ini:</strong> ...........................................................................................................................................................
            </td>
        </tr>
    </table>
</div>

<p style="font-size: 8pt; color: #475569; margin-bottom: 6px; font-style: italic;">
    * Petunjuk Pembina: Berikan tanda centang (✓) pada kolom <strong>Hadir [✓]</strong> untuk siswa yang mengikuti latihan fisik di lapangan, atau lingkari (<strong>I / S / A</strong>) jika siswa berhalangan. Lembar ini wajib diserahkan ke Operator Sekolah setelah sesi selesai.
</p>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 80px;" class="text-center">NISN</th>
            <th style="width: 180px;">Nama Lengkap Siswa</th>
            <th style="width: 45px;" class="text-center">Kelas</th>
            <th style="width: 55px;" class="text-center">Hadir [✓]</th>
            <th style="width: 65px;" class="text-center">I / S / A</th>
            <th style="width: 100px;">Catatan Pembina</th>
            <th style="width: 60px;" class="text-center">Paraf</th>
        </tr>
    </thead>
    <tbody>
        @forelse($students as $idx => $student)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $student->nisn ?? '-' }}</td>
                <td><strong>{{ $student->name }}</strong></td>
                <td class="text-center">{{ $student->classroom?->code ?? '-' }}</td>
                <td class="text-center" style="font-size: 11pt; font-weight: bold;">[ &nbsp; ]</td>
                <td class="text-center" style="font-size: 8pt; color: #64748b;">I &nbsp; S &nbsp; A</td>
                <td style="font-size: 8pt; color: #64748b;"></td>
                <td class="text-center" style="font-size: 8pt;"></td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center" style="padding: 16px; color: #94a3b8;">
                    Belum ada siswa yang terdaftar resmi pada ekstrakurikuler ini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('signature')
<table style="width: 100%; margin-top: 25px; border: none; font-size: 8.5pt;">
    <tr>
        <td style="width: 50%; border: none; text-align: center;">
            <p style="margin-bottom: 2px;">Mengetahui,</p>
            <p style="font-weight: bold; margin-bottom: 45px;">Pembina / Pelatih Ekstrakurikuler</p>
            <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">{{ $extracurricular->instructor_name }}</p>
            <p style="font-size: 8pt; color: #64748b;">Instruktur Resmi SDN Kebonagung</p>
        </td>
        <td style="width: 50%; border: none; text-align: center;">
            <p style="margin-bottom: 2px;">Pasuruan, ......................................... 2026</p>
            <p style="font-weight: bold; margin-bottom: 45px;">Kepala Sekolah UPTD SDN Kebonagung,</p>
            <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">{{ $kepsek?->name ?? 'WAHYU AGUNG SETIYAWAN, S.Pd.' }}</p>
            <p style="font-size: 8pt; color: #64748b;">NIP. {{ $kepsek?->nip_nuptk ?? '198708222019031004' }}</p>
        </td>
    </tr>
</table>
@endsection
