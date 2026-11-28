@extends('exports.layout_pdf')

@section('title', 'Rekapitulasi Izin & Sakit Siswa - SDN Kebonagung')
@section('doc_title', 'LAPORAN REKAPITULASI IZIN & SAKIT PESERTA DIDIK')
@section('doc_subtitle', 'Rombel: ' . ($currentClassroom?->name ?? 'Seluruh Rombongan Belajar') . ' &bull; Status: ' . ($selectedStatus === 'all' ? 'Seluruh Status' : ucfirst($selectedStatus)) . ' &bull; Dicetak: ' . date('d/m/Y H:i') . ' WIB')

@section('content')
<div style="margin-bottom: 12px; font-size: 8.5pt; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px;">
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Filter Rombel:</strong> {{ $currentClassroom?->name ?? 'Semua Kelas (1A s/d 6E)' }}</td>
            <td style="width: 33%; border: none; padding: 2px 0;"><strong>Filter Jenis:</strong> {{ $selectedType === 'all' ? 'Izin & Sakit' : ucfirst($selectedType) }}</td>
            <td style="width: 34%; border: none; padding: 2px 0;"><strong>Filter Status:</strong> {{ $selectedStatus === 'all' ? 'Semua Status' : ucfirst($selectedStatus) }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px 0;"><strong>Total Permohonan:</strong> {{ count($permissions) }} Surat</td>
            <td style="border: none; padding: 2px 0;"><strong>Disetujui:</strong> {{ $permissions->where('status', 'approved')->count() }} Siswa</td>
            <td style="border: none; padding: 2px 0;"><strong>Menunggu / Ditolak:</strong> {{ $permissions->where('status', 'pending')->count() }} Menunggu, {{ $permissions->where('status', 'rejected')->count() }} Ditolak</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 25px;" class="text-center">No</th>
            <th style="width: 75px;" class="text-center">Tgl Pengajuan</th>
            <th style="width: 80px;" class="text-center">NISN</th>
            <th style="width: 150px;">Nama Lengkap Siswa</th>
            <th style="width: 50px;" class="text-center">Rombel</th>
            <th style="width: 55px;" class="text-center">Jenis</th>
            <th style="width: 130px;" class="text-center">Rentang Tanggal</th>
            <th>Alasan / Keterangan</th>
            <th style="width: 70px;" class="text-center">Status</th>
            <th style="width: 110px;">Disahkan Oleh</th>
        </tr>
    </thead>
    <tbody>
        @forelse($permissions as $idx => $p)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-size: 8pt;">{{ $p->created_at->format('d/m/Y') }}</td>
                <td class="text-center" style="font-family: monospace; font-size: 8pt;">{{ $p->student?->nisn ?? '-' }}</td>
                <td><strong>{{ $p->student?->name ?? '-' }}</strong></td>
                <td class="text-center">{{ $p->student?->classroom?->code ?? '-' }}</td>
                <td class="text-center">
                    <span class="badge" style="{{ $p->type === 'sakit' ? 'background-color: #eff6ff; color: #1d4ed8;' : 'background-color: #faf5ff; color: #7e22ce;' }}">
                        {{ strtoupper($p->type) }}
                    </span>
                </td>
                <td class="text-center" style="font-size: 8pt;">{{ $p->date_range_formatted }}</td>
                <td style="font-size: 8pt;">{{ $p->reason }}</td>
                <td class="text-center">
                    @if($p->status === 'approved')
                        <span class="badge badge-active">DISETUJUI</span>
                    @elseif($p->status === 'pending')
                        <span class="badge" style="background-color: #fffbeb; color: #b45309;">MENUNGGU</span>
                    @else
                        <span class="badge" style="background-color: #fef2f2; color: #b91c1c;">DITOLAK</span>
                    @endif
                </td>
                <td style="font-size: 8pt;">{{ $p->approver?->name ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center" style="padding: 20px;">Tidak ada rekaman pengajuan izin siswa untuk kriteria filter ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<table style="width: 100%; margin-top: 25px; border: none; font-size: 8.5pt;">
    <tr>
        <td style="width: 65%; border: none;"></td>
        <td style="width: 35%; text-align: center; border: none;">
            Pasuruan, {{ date('d F Y') }}<br>
            <strong>Kepala Sekolah UPTD SDN Kebonagung</strong>
            <br><br><br><br>
            <strong><u>WAHYU AGUNG SETIYAWAN, S.Pd.</u></strong><br>
            NIP. 198708222019031004
        </td>
    </tr>
</table>
@endsection
