@extends('exports.layout_pdf')

@section('title', 'Laporan Rekapitulasi Prestasi Siswa - SDN Kebonagung')
@section('doc_title', 'LAPORAN PORTOFOLIO PRESTASI & APRESIASI KARAKTER SISWA')
@section('doc_subtitle', 'SDN Kebonagung Kota Pasuruan &bull; Dicetak: ' . date('d/m/Y H:i') . ' WIB')

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Total Prestasi:</strong> {{ count($merits) }} Penghargaan</td>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Disahkan Resmi:</strong> {{ $merits->where('approval_status', 'approved')->count() }} Piagam</td>
            <td style="width: 34%; border: none; padding: 2px 0;"><strong>Total Poin Reward:</strong> +{{ $merits->where('approval_status', 'approved')->sum('points_reward') }} Poin</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 75px;" class="text-center">Tanggal</th>
            <th style="width: 80px;" class="text-center">NISN</th>
            <th style="width: 140px;">Nama Siswa</th>
            <th style="width: 45px;" class="text-center">Rombel</th>
            <th style="width: 160px;">Nama Prestasi / Kejuaraan</th>
            <th style="width: 80px;" class="text-center">Kategori</th>
            <th style="width: 65px;" class="text-center">Tingkat</th>
            <th style="width: 45px;" class="text-center">Poin</th>
            <th style="width: 70px;" class="text-center">Status</th>
            <th style="width: 110px;">Pengesah</th>
        </tr>
    </thead>
    <tbody>
        @forelse($merits as $idx => $m)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-size: 8pt;">{{ \Carbon\Carbon::parse($m->award_date)->format('d/m/Y') }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $m->student?->nisn ?? '-' }}</td>
                <td><strong>{{ $m->student?->name ?? '-' }}</strong></td>
                <td class="text-center">{{ $m->student?->classroom?->code ?? '-' }}</td>
                <td>
                    <strong>{{ $m->title }}</strong>
                    @if($m->organizer)
                        <div style="font-size: 7.5pt; color: #64748b;">Penyelenggara: {{ $m->organizer }}</div>
                    @endif
                </td>
                <td class="text-center" style="font-size: 8pt;">{{ $m->category_label }}</td>
                <td class="text-center" style="font-size: 8pt;">{{ ucfirst($m->level) }}</td>
                <td class="text-center" style="font-weight: bold; color: #15803d;">+{{ $m->points_reward }}</td>
                <td class="text-center">
                    @if($m->approval_status === 'approved')
                        <span class="badge badge-active">DISAHKAN</span>
                    @elseif($m->approval_status === 'pending')
                        <span class="badge" style="background-color: #fffbeb; color: #b45309;">MENUNGGU</span>
                    @else
                        <span class="badge" style="background-color: #fef2f2; color: #b91c1c;">DITOLAK</span>
                    @endif
                </td>
                <td style="font-size: 8pt;">{{ $m->approver?->name ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="11" class="text-center" style="padding: 15px; color: #94a3b8;">
                    Tidak ada rekaman data prestasi kesiswaan yang sesuai dengan filter.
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
