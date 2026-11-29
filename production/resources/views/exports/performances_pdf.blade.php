@extends('exports.layout_pdf')

@section('title', 'Rekapitulasi Jurnal Kinerja Harian GTK - SDN Kebonagung')
@section('doc_title', 'LAPORAN REKAPITULASI JURNAL KINERJA HARIAN GTK')
@section('doc_subtitle')
    Periode: {{ $monthLabel }} &bull; {{ $selectedTeacher ? 'Pegawai: ' . $selectedTeacher->name : 'Seluruh Dewan Guru & Pegawai' }} &bull; Total: {{ $performances->count() }} Aktivitas
@endsection

@section('content')
<!-- Ringkasan Statistik Eksekutif Kinerja -->
<table style="width: 100%; margin-bottom: 12px; border-collapse: collapse; font-size: 8pt; background-color: #f8fafc; border: 1px solid #cbd5e1; table-layout: fixed;">
    <tr>
        <td style="padding: 6px 10px; border-right: 1px solid #e2e8f0; width: 25%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Total Aktivitas</div>
            <div style="font-size: 11pt; font-weight: 900; color: #0f172a;">{{ $performances->count() }} Kegiatan</div>
            <div style="font-size: 6.5pt; color: #64748b;">Periode {{ $monthLabel }}</div>
        </td>
        <td style="padding: 6px 10px; border-right: 1px solid #e2e8f0; width: 25%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Total Jam Kerja Sah</div>
            <div style="font-size: 11pt; font-weight: 900; color: #4338ca;">{{ $totalHours }} Jam</div>
            <div style="font-size: 6.5pt; color: #4338ca;">{{ $totalMinutes }} Menit Terverifikasi</div>
        </td>
        <td style="padding: 6px 10px; border-right: 1px solid #e2e8f0; width: 25%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Disahkan Resmi</div>
            <div style="font-size: 11pt; font-weight: 900; color: #15803d;">
                {{ $performances->where('status', 'approved')->count() }} Aktivitas
            </div>
            <div style="font-size: 6.5pt; color: #15803d;">Oleh Kepala Sekolah</div>
        </td>
        <td style="padding: 6px 10px; width: 25%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Status Belum Sah</div>
            <div style="font-size: 9.5pt; font-weight: bold; color: #b45309;">
                {{ $performances->where('status', 'pending')->count() }} Menunggu
                @if($performances->where('status', 'rejected')->count() > 0)
                    <span style="color: #b91c1c; font-size: 7.5pt;">({{ $performances->where('status', 'rejected')->count() }} Revisi)</span>
                @endif
            </div>
            <div style="font-size: 6.5pt; color: #64748b;">Verifikasi Kedinasan</div>
        </td>
    </tr>
</table>

<!-- Tabel Rekapitulasi Kinerja GTK -->
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 4%;" class="text-center">No</th>
            <th style="width: 12%;" class="text-center">Tanggal & Waktu</th>
            <th style="width: 18%;">Nama Guru & Identitas</th>
            <th style="width: 14%;">Kategori Kegiatan</th>
            <th style="width: 30%;">Judul & Uraian Capaian Hasil</th>
            <th style="width: 11%;">Lokasi Kegiatan</th>
            <th style="width: 11%;" class="text-center">Status & Pengesah</th>
        </tr>
    </thead>
    <tbody>
        @forelse($performances as $idx => $perf)
            <tr>
                <td class="text-center" style="font-weight: bold; color: #64748b;">{{ $idx + 1 }}</td>
                <td class="text-center" style="font-size: 7pt;">
                    <div style="font-weight: bold; color: #0f172a;">{{ $perf->activity_date->translatedFormat('d/m/Y') }}</div>
                    <div style="font-family: monospace; color: #4338ca;">
                        {{ substr($perf->start_time, 0, 5) }} - {{ substr($perf->end_time, 0, 5) }}
                    </div>
                    <div style="color: #64748b; font-size: 6.5pt;">({{ $perf->duration_minutes }} menit)</div>
                </td>
                <td>
                    <div style="font-weight: bold; color: #0f172a; font-size: 8pt;">{{ $perf->user?->name ?? '-' }}</div>
                    <div style="font-size: 7pt; font-family: monospace; color: #64748b;">
                        NIP: {{ $perf->user?->nip_nuptk ?? '-' }}
                    </div>
                    @if($perf->user?->homeroomClassroom)
                        <div style="font-size: 6.5pt; color: #6b21a8; font-weight: bold;">
                            Wali Kelas {{ $perf->user->homeroomClassroom->code }}
                        </div>
                    @endif
                </td>
                <td style="font-size: 7.5pt;">
                    <strong>{{ $perf->category?->name ?? 'Kegiatan Dinas' }}</strong>
                    <div style="font-size: 6.5pt; color: #64748b; font-family: monospace;">{{ $perf->category?->code }}</div>
                </td>
                <td style="font-size: 7.5pt;">
                    <div style="font-weight: bold; color: #0f172a; margin-bottom: 2px;">{{ $perf->title }}</div>
                    <div style="color: #334155; font-size: 7pt; line-height: 1.3;">{{ $perf->description }}</div>
                    @if($perf->approval_notes)
                        <div style="margin-top: 3px; font-size: 6.5pt; color: #047857; font-style: italic;">
                            Catatan: {{ $perf->approval_notes }}
                        </div>
                    @endif
                </td>
                <td style="font-size: 7pt; color: #475569;">
                    {{ $perf->location_tag ?? 'Lingkungan Sekolah' }}
                </td>
                <td class="text-center">
                    @if($perf->status === 'approved')
                        <span class="badge badge-active">DISAHKAN</span>
                        <div style="font-size: 6pt; color: #64748b; margin-top: 2px;">Kepala Sekolah</div>
                    @elseif($perf->status === 'pending')
                        <span class="badge badge-admin">MENUNGGU</span>
                    @else
                        <span class="badge badge-inactive">DITOLAK</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 20px; color: #94a3b8;">
                    Tidak ada catatan aktivitas kinerja yang memenuhi kriteria filter.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
