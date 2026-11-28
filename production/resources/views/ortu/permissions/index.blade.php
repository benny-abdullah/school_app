@extends('layouts.app')

@section('title', 'Pengajuan Izin & Sakit Ananda - Portal Wali Murid')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-purple-50 border border-purple-200 text-purple-700 text-xs font-bold mb-2">
                <i class="bi bi-file-earmark-medical-fill"></i> Layanan Izin & Sakit Ananda
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pengajuan Izin & Sakit Siswa</h1>
            <p class="text-xs text-slate-500 mt-1">
                Kirimkan surat izin ketidakhadiran ananda <strong class="text-slate-800">{{ $student?->name ?? 'Ananda' }}</strong> secara digital langsung ke Wali Kelas.
            </p>
        </div>

        <a href="{{ route('ortu.permissions.create') }}" class="btn-primary px-4 py-2.5 text-xs font-bold flex items-center gap-2 shadow-xs shrink-0">
            <i class="bi bi-plus-circle-fill text-sm"></i>
            <span>Ajukan Surat Izin Baru</span>
        </a>
    </div>

    <!-- Alert Notifikasi Info -->
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-start gap-3">
        <i class="bi bi-info-circle-fill text-amber-600 text-lg shrink-0 mt-0.5"></i>
        <div class="text-xs text-amber-800 space-y-1">
            <p class="font-bold">Ketentuan Pengajuan Izin / Sakit SDN Kebonagung:</p>
            <ul class="list-disc list-inside space-y-0.5 text-amber-700">
                <li>Izin karena keperluan keluarga diajukan paling lambat pada pagi hari sebelum jam masuk (07:00 WIB).</li>
                <li>Izin sakit lebih dari 1 hari wajib melampirkan foto Surat Keterangan Dokter pada kolom lampiran.</li>
                <li>Setelah diverifikasi oleh Wali Kelas, status presensi gerbang ananda otomatis tercatat sebagai <strong>Izin / Sakit Resmi</strong>.</li>
            </ul>
        </div>
    </div>

    <!-- Table Riwayat Pengajuan -->
    <div class="card overflow-hidden">
        <div class="card-header flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Riwayat Pengajuan Izin Ananda</h2>
                <p class="text-xs text-slate-500">Daftar permohonan izin yang pernah diajukan untuk ananda</p>
            </div>
            <span class="text-xs font-mono font-bold text-slate-500">
                Total: {{ count($permissions) }} Pengajuan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider bg-slate-50">
                        <th class="py-3 px-4 text-center w-12">No</th>
                        <th class="py-3 px-4">Tipe & Tanggal</th>
                        <th class="py-3 px-4">Rentang Waktu</th>
                        <th class="py-3 px-4">Alasan / Keterangan</th>
                        <th class="py-3 px-4 text-center">Bukti / Surat</th>
                        <th class="py-3 px-4 text-center">Status Verifikasi</th>
                        <th class="py-3 px-4">Catatan Wali Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($permissions as $idx => $p)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-4 text-center text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $p->type_badge['class'] }}">
                                    <i class="bi {{ $p->type_badge['icon'] }}"></i> {{ $p->type_badge['label'] }}
                                </span>
                                <span class="block text-[10px] text-slate-400 mt-1">Diajukan: {{ $p->created_at->translatedFormat('d M Y H:i') }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-800">{{ $p->date_range_formatted }}</div>
                                <span class="text-[10px] text-slate-400">{{ $p->duration_days }} Hari Belajar</span>
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                <p class="line-clamp-2">{{ $p->reason }}</p>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($p->attachment)
                                    <a href="{{ asset('storage/' . $p->attachment) }}" target="_blank" 
                                       class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600 hover:text-rose-700 bg-rose-50 px-2 py-1 rounded-lg transition"
                                       title="Lihat Foto Bukti Surat">
                                        <i class="bi bi-image"></i> Lihat Foto
                                    </a>
                                @else
                                    <span class="text-slate-400 text-[10px]">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $p->status_badge['class'] }}">
                                    <i class="bi {{ $p->status_badge['icon'] }}"></i> {{ $p->status_badge['label'] }}
                                </span>
                                @if($p->approved_at)
                                    <span class="block text-[9px] text-slate-400 mt-0.5">{{ $p->approved_at->translatedFormat('d M H:i') }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                @if($p->approver)
                                    <div class="font-semibold text-slate-700">{{ $p->approver->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $p->approval_notes ?? '-' }}</div>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Menunggu verifikasi guru</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-xl">
                                    <i class="bi bi-file-earmark-check"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Belum ada riwayat pengajuan izin</p>
                                <p class="text-xs text-slate-400 mt-0.5">Jika ananda berhalangan hadir, silakan klik tombol "Ajukan Surat Izin Baru"</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
