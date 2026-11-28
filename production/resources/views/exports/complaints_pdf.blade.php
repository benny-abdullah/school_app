@extends('exports.layout_pdf')

@section('title', 'Laporan Rekapitulasi Pengaduan Masyarakat - SDN Kebonagung')
@section('doc_title', 'LAPORAN REKAPITULASI PENGADUAN, BULYING & ASPIRASI MASYARAKAT')
@section('doc_subtitle', 'SDN Kebonagung Kota Pasuruan &bull; Dokumen Rahasia Tertutup &bull; Dicetak: ' . date('d/m/Y H:i') . ' WIB')

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Total Laporan:</strong> {{ count($complaints) }} Aduan</td>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Selesai Ditindaklanjuti:</strong> {{ $complaints->where('status', 'resolved')->count() }} Kasus</td>
            <td style="width: 34%; border: none; padding: 2px 0;"><strong>Proses Telaah / Investigasi:</strong> {{ $complaints->whereIn('status', ['pending', 'in_investigation'])->count() }} Kasus</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 80px;" class="text-center">No Tiket</th>
            <th style="width: 65px;" class="text-center">Tanggal</th>
            <th style="width: 110px;">Pelapor</th>
            <th style="width: 100px;">Siswa Terkait</th>
            <th style="width: 85px;" class="text-center">Kategori</th>
            <th style="width: 140px;">Pokok Masalah</th>
            <th style="width: 65px;" class="text-center">Status</th>
            <th>Tindakan Nyata Kepala Sekolah</th>
        </tr>
    </thead>
    <tbody>
        @forelse($complaints as $idx => $c)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt; font-weight: bold; color: #b91c1c;">{{ $c->ticket_number }}</td>
                <td class="text-center" style="font-size: 8pt;">{{ $c->created_at->format('d/m/Y') }}</td>
                <td style="font-size: 8pt;">
                    @if($c->is_anonymous)
                        <strong>[Anonim / Rahasia]</strong>
                    @else
                        <strong>{{ $c->parentUser?->name ?? 'Wali Murid' }}</strong>
                    @endif
                </td>
                <td style="font-size: 8pt;">
                    @if($c->student)
                        {{ $c->student->name }} ({{ $c->student->classroom?->code ?? '-' }})
                    @else
                        -
                    @endif
                </td>
                <td class="text-center" style="font-size: 7.5pt;">{{ $c->category_label }}</td>
                <td style="font-size: 8pt;"><strong>{{ $c->title }}</strong></td>
                <td class="text-center">
                    @if($c->status === 'resolved')
                        <span class="badge badge-active">SELESAI</span>
                    @elseif($c->status === 'in_investigation')
                        <span class="badge" style="background-color: #eff6ff; color: #1d4ed8;">INVESTIGASI</span>
                    @elseif($c->status === 'pending')
                        <span class="badge" style="background-color: #fffbeb; color: #b45309;">MENUNGGU</span>
                    @else
                        <span class="badge" style="background-color: #f1f5f9; color: #64748b;">DITOLAK</span>
                    @endif
                </td>
                <td style="font-size: 8pt;">
                    {{ $c->action_taken ?? 'Masih dalam proses telaah dan klarifikasi fakta.' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center" style="padding: 15px; color: #94a3b8;">
                    Tidak ada rekaman pengaduan atau laporan kekerasan yang tercatat di sistem.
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
