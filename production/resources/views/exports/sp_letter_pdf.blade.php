@extends('exports.layout_pdf')

@section('title', $spLevel . ' - ' . $student->name)
@section('doc_title', strtoupper($spLevel))
@section('doc_subtitle', 'Nomor Surat: 421.2 / SP-TATIB / ' . date('m/Y') . ' &bull; Tanggal Diterbitkan: ' . Carbon\Carbon::now()->translatedFormat('d F Y'))

@section('content')
<div style="margin-top: 10px; font-size: 10pt; line-height: 1.6;">
    <p>Kepada Yth.<br>
    <strong>Bapak / Ibu Orang Tua / Wali Murid</strong><br>
    Dari Peserta Didik: <strong>{{ $student->name }}</strong><br>
    Di Tempat</p>

    <p style="margin-top: 12px; text-align: justify;">
        Dengan hormat,<br>
        Sehubungan dengan penegakan tata tertib dan pembinaan karakter budi pekerti peserta didik di lingkungan UPTD SDN Kebonagung Kota Pasuruan, bersama ini kami sampaikan pemberitahuan resmi mengenai catatan kedisiplinan ananda:
    </p>

    <!-- Tabel Identitas Siswa -->
    <table style="width: 100%; margin: 12px 0; border-collapse: collapse; font-size: 9.5pt;">
        <tr>
            <td style="width: 200px; padding: 4px 0; color: #475569;">Nama Lengkap Siswa</td>
            <td style="width: 15px; padding: 4px 0;">:</td>
            <td style="padding: 4px 0;"><strong>{{ $student->name }}</strong></td>
        </tr>
        <tr>
            <td style="padding: 4px 0; color: #475569;">NISN / NIS</td>
            <td style="padding: 4px 0;">:</td>
            <td style="padding: 4px 0; font-family: monospace;">{{ $student->nisn }} / {{ $student->nis ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 4px 0; color: #475569;">Rombongan Belajar (Rombel)</td>
            <td style="padding: 4px 0;">:</td>
            <td style="padding: 4px 0;"><strong>Kelas {{ $classroom->code ?? '-' }}</strong> ({{ $classroom->name ?? '-' }})</td>
        </tr>
        <tr>
            <td style="padding: 4px 0; color: #475569;">Wali Kelas Pengampu</td>
            <td style="padding: 4px 0;">:</td>
            <td style="padding: 4px 0;">{{ $classroom->homeroom_teacher ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 4px 0; color: #475569;">Sisa Saldo Poin Tatib Saat Ini</td>
            <td style="padding: 4px 0;">:</td>
            <td style="padding: 4px 0;">
                <strong style="color: #e11d48; font-size: 11pt;">{{ $student->point_balance }} Poin</strong>
                <span style="color: #64748b; font-size: 8.5pt;">(Dari saldo normal 100 Poin)</span>
            </td>
        </tr>
    </table>

    <!-- Rincian Pelanggaran -->
    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; margin: 12px 0;">
        <div style="font-weight: bold; font-size: 10pt; color: #0f172a; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-bottom: 6px;">
            Rincian Insiden Pelanggaran Tata Tertib:
        </div>
        <table style="width: 100%; font-size: 9pt; border-collapse: collapse;">
            <tr>
                <td style="width: 150px; padding: 3px 0; color: #64748b;">Waktu Kejadian</td>
                <td style="width: 10px;">:</td>
                <td style="padding: 3px 0;">{{ $violation->incident_date ? $violation->incident_date->translatedFormat('l, d F Y') : '-' }} (Pukul {{ $violation->incident_time ?? '-' }})</td>
            </tr>
            <tr>
                <td style="padding: 3px 0; color: #64748b;">Lokasi Insiden</td>
                <td>:</td>
                <td style="padding: 3px 0;">{{ $violation->location ?? 'Lingkungan Sekolah' }}</td>
            </tr>
            <tr>
                <td style="padding: 3px 0; color: #64748b;">Pasal Tata Tertib</td>
                <td>:</td>
                <td style="padding: 3px 0;"><strong>[{{ $rule->code }}] {{ $rule->name }}</strong> (Kategori {{ ucfirst($rule->category) }})</td>
            </tr>
            <tr>
                <td style="padding: 3px 0; color: #64748b;">Sanksi Poin Minus</td>
                <td>:</td>
                <td style="padding: 3px 0; color: #e11d48; font-weight: bold;">-{{ $violation->points_deducted }} Poin</td>
            </tr>
            <tr>
                <td style="padding: 3px 0; color: #64748b; vertical-align: top;">Kronologi Kejadian</td>
                <td style="vertical-align: top;">:</td>
                <td style="padding: 3px 0; text-align: justify;">{{ $violation->description }}</td>
            </tr>
            <tr>
                <td style="padding: 3px 0; color: #64748b;">Tindakan Pembinaan</td>
                <td>:</td>
                <td style="padding: 3px 0;">{{ $violation->action_taken ?? 'Teguran lisan & nasihat budi pekerti' }}</td>
            </tr>
        </table>
    </div>

    <p style="text-align: justify; margin-top: 14px;">
        Mengingat pentingnya pendampingan komprehensif agar perilaku serupa tidak terulang kembali, kami mengharapkan kehadiran Bapak/Ibu Orang Tua / Wali Murid ke sekolah untuk berkoordinasi langsung dengan Wali Kelas dan Guru Bimbingan Konseling (BK) SDN Kebonagung.
    </p>

    <p style="margin-top: 8px;">
        Demikian surat pemberitahuan dan panggilan ini kami sampaikan. Atas perhatian, kerja sama, dan komitmen Bapak/Ibu demi masa depan ananda tercinta, kami ucapkan terima kasih.
    </p>
</div>
@endsection
