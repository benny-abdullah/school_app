@extends('exports.layout_pdf')

@section('title', 'Laporan Rekapitulasi Gate Pass Siswa - SDN Kebonagung')
@section('doc_title', 'LAPORAN REKAPITULASI SURAT IZIN KELUAR GERBANG (GATE PASS)')
@section('doc_subtitle', 'SDN Kebonagung Kota Pasuruan &bull; Tanggal: ' . \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') . ' &bull; Dicetak: ' . date('d/m/Y H:i') . ' WIB')

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Total Izin Diterbitkan:</strong> {{ count($passes) }} Siswa</td>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Telah Keluar Gerbang:</strong> {{ $passes->where('status', 'departed')->count() }} Siswa</td>
            <td style="width: 34%; border: none; padding: 2px 0;"><strong>Menunggu di Gerbang:</strong> {{ $passes->where('status', 'issued')->count() }} Siswa</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 80px;" class="text-center">No Gate Pass</th>
            <th style="width: 75px;" class="text-center">NISN</th>
            <th style="width: 130px;">Nama Siswa</th>
            <th style="width: 45px;" class="text-center">Rombel</th>
            <th style="width: 90px;" class="text-center">Alasan</th>
            <th style="width: 60px;" class="text-center">Jam Riil</th>
            <th style="width: 120px;">Penjemput</th>
            <th style="width: 90px;">Guru Penerbit</th>
            <th style="width: 70px;" class="text-center">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($passes as $idx => $p)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt; font-weight: bold;">{{ $p->pass_number }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $p->student?->nisn ?? '-' }}</td>
                <td><strong>{{ $p->student?->name ?? '-' }}</strong></td>
                <td class="text-center">{{ $p->student?->classroom?->code ?? '-' }}</td>
                <td class="text-center" style="font-size: 8pt;">{{ $p->reason_badge['label'] }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt; font-weight: bold; color: #b91c1c;">
                    {{ $p->actual_departure_time ? substr($p->actual_departure_time, 0, 5) . ' WIB' : '-' }}
                </td>
                <td style="font-size: 8pt;">
                    <strong>{{ $p->escort_name }}</strong> ({{ $p->escort_relation }})
                    @if($p->escort_phone)
                        <div style="color: #64748b; font-size: 7.5pt;">Telp: {{ $p->escort_phone }}</div>
                    @endif
                </td>
                <td style="font-size: 8pt;">{{ $p->issuer?->name ?? '-' }}</td>
                <td class="text-center">
                    @if($p->status === 'departed')
                        <span class="badge badge-active">KELUAR</span>
                    @elseif($p->status === 'issued')
                        <span class="badge" style="background-color: #fffbeb; color: #b45309;">MENUNGGU</span>
                    @else
                        <span class="badge" style="background-color: #f1f5f9; color: #64748b;">BATAL</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center" style="padding: 15px; color: #94a3b8;">
                    Tidak ada siswa yang tercatat izin keluar gerbang pada tanggal ini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<table style="width: 100%; margin-top: 25px; border: none;">
    <tr>
        <td style="width: 60%; border: none;"></td>
        <td style="width: 40%; border: none; text-align: center; font-size: 9pt;">
            Kota Pasuruan, {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }}<br>
            Kepala UPTD SDN Kebonagung,<br><br><br><br>
            <strong><u>{{ $kepsek['nama'] ?? 'WAHYU AGUNG SETIYAWAN, S.Pd.' }}</u></strong><br>
            NIP. {{ $kepsek['nip'] ?? '198708222019031004' }}
        </td>
    </tr>
</table>
@endsection
