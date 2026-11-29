@extends('exports.layout_pdf')

@section('title', 'Berita Acara & Presensi Sesi Latihan Ekskul - SDN Kebonagung')
@section('doc_title', 'BERITA ACARA & PRESENSI LATIHAN EKSTRAKURIKULER')
@section('doc_subtitle', 'Ekstrakurikuler: ' . $session->extracurricular->name . ' &bull; Tanggal: ' . $session->session_date->translatedFormat('l, d F Y'))

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 35%; border: none; padding: 2px 0;"><strong>Ekstrakurikuler:</strong> {{ $session->extracurricular->name }}</td>
            <td style="width: 35%; border: none; padding: 2px 0;"><strong>Hari/Tgl:</strong> {{ $session->session_date->translatedFormat('d F Y') }} ({{ $session->start_time }}-{{ $session->end_time }} WIB)</td>
            <td style="width: 30%; border: none; padding: 2px 0;"><strong>Pembina/Pelatih:</strong> {{ $session->instructor_present }}</td>
        </tr>
        <tr>
            <td colspan="3" style="border: none; padding: 2px 0;">
                <strong>Jurnal Materi:</strong> {{ $session->activity_summary ?: 'Latihan rutin terprogram.' }}
            </td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px 0;"><strong>Total Peserta:</strong> {{ count($attendances) }} Siswa</td>
            <td style="border: none; padding: 2px 0;"><strong>Hadir:</strong> {{ $attendances->where('status', 'Hadir')->count() }} &bull; <strong>Izin:</strong> {{ $attendances->where('status', 'Izin')->count() }} &bull; <strong>Sakit:</strong> {{ $attendances->where('status', 'Sakit')->count() }}</td>
            <td style="border: none; padding: 2px 0;"><strong>Alpa:</strong> {{ $attendances->where('status', 'Alpa')->count() }} Siswa</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 80px;" class="text-center">NISN</th>
            <th style="width: 180px;">Nama Lengkap Siswa</th>
            <th style="width: 50px;" class="text-center">Kelas</th>
            <th style="width: 65px;" class="text-center">Status</th>
            <th style="width: 110px;">Catatan</th>
            <th style="width: 70px;" class="text-center">Paraf</th>
        </tr>
    </thead>
    <tbody>
        @forelse($attendances as $idx => $att)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $att->student?->nisn ?? '-' }}</td>
                <td><strong>{{ $att->student?->name ?? '-' }}</strong></td>
                <td class="text-center">{{ $att->student?->classroom?->code ?? '-' }}</td>
                <td class="text-center">
                    @if($att->status === 'Hadir')
                        <span class="badge badge-active" style="color: #059669; font-weight: bold;">HADIR</span>
                    @elseif($att->status === 'Izin')
                        <span class="badge" style="color: #d97706; font-weight: bold;">IZIN</span>
                    @elseif($att->status === 'Sakit')
                        <span class="badge" style="color: #2563eb; font-weight: bold;">SAKIT</span>
                    @else
                        <span class="badge" style="color: #dc2626; font-weight: bold;">ALPA</span>
                    @endif
                </td>
                <td style="font-size: 8pt; color: #475569;">{{ $att->notes ?: '-' }}</td>
                <td class="text-center" style="font-size: 8pt; color: #94a3b8;">✓</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 16px; color: #94a3b8;">
                    Tidak ada siswa terdaftar pada sesi latihan ini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('signature')
<table style="width: 100%; margin-top: 30px; border: none; font-size: 9pt;">
    <tr>
        <td style="width: 50%; border: none; text-align: center;">
            <p style="margin-bottom: 2px;">Mengetahui,</p>
            <p style="font-weight: bold; margin-bottom: 50px;">Pembina / Pelatih Ekstrakurikuler</p>
            <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">{{ $session->instructor_present }}</p>
            <p style="font-size: 8pt; color: #64748b;">Instruktur Resmi SDN Kebonagung</p>
        </td>
        <td style="width: 50%; border: none; text-align: center;">
            <p style="margin-bottom: 2px;">Pasuruan, {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }}</p>
            <p style="font-weight: bold; margin-bottom: 50px;">Kepala Sekolah UPTD SDN Kebonagung,</p>
            <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">{{ $kepsek?->name ?? 'WAHYU AGUNG SETIYAWAN, S.Pd.' }}</p>
            <p style="font-size: 8pt; color: #64748b;">NIP. {{ $kepsek?->nip_nuptk ?? '198708222019031004' }}</p>
        </td>
    </tr>
</table>
@endsection
