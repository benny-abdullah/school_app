@extends('layouts.app')

@section('title', 'Sesi Latihan - ' . $extracurricular->name)

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold mb-2">
                <i class="bi bi-calendar-check-fill"></i> Jurnal & Presensi Sesi Latihan
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $extracurricular->name }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                Jadwal Reguler: <strong class="text-slate-800">{{ $extracurricular->schedule_formatted }}</strong> &bull; Pelatih: <strong class="text-slate-800">{{ $extracurricular->instructor_name }}</strong> &bull; Peserta Terdaftar: <strong class="text-indigo-600">{{ $extracurricular->approvedEnrollments->count() }} Siswa</strong>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('extracurriculars.sessions.create', $extracurricular) }}" class="btn-primary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs cursor-pointer">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Buat Sesi Latihan Baru</span>
            </a>
            <a href="{{ route('extracurriculars.show', $extracurricular) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs">
                <i class="bi bi-eye"></i> Detail Ekskul
            </a>
            <a href="{{ route('extracurriculars.index') }}" class="btn-secondary px-3 py-2 text-xs flex items-center gap-1">
                <i class="bi bi-arrow-left"></i> Katalog Ekskul
            </a>
        </div>
    </div>

    <!-- Riwayat Sesi Table -->
    <div class="card overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-journal-text text-emerald-600"></i>
                Daftar Pertemuan Latihan & Kehadiran Peserta
            </h3>
            <span class="text-xs text-slate-500 font-bold">{{ $sessions->total() }} Sesi Terjadwal</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4 w-10 text-center">No</th>
                        <th class="py-3 px-4">Tanggal & Waktu</th>
                        <th class="py-3 px-4">Instruktur Hadir</th>
                        <th class="py-3 px-4">Jurnal / Materi Latihan</th>
                        <th class="py-3 px-4 text-center">Rekap Kehadiran</th>
                        <th class="py-3 px-4 text-center">Aksi Presensi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($sessions as $idx => $session)
                        @php
                            $attCount = $session->attendances->count();
                            $hadir = $session->attendances->where('status', 'Hadir')->count();
                            $sakit = $session->attendances->where('status', 'Sakit')->count();
                            $izin = $session->attendances->where('status', 'Izin')->count();
                            $alpa = $session->attendances->where('status', 'Alpa')->count();
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-400">
                                {{ $sessions->firstItem() + $idx }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-extrabold text-slate-900">{{ $session->session_date->translatedFormat('l, d F Y') }}</div>
                                <div class="text-[11px] text-slate-500 flex items-center gap-1.5 mt-0.5">
                                    <i class="bi bi-clock"></i> {{ $session->start_time }} - {{ $session->end_time }} WIB
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $session->instructor_present }}</div>
                                <div class="text-[10px] text-slate-400">Dicatat oleh: {{ $session->creator?->name ?? 'Admin' }}</div>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                <p class="text-xs text-slate-600 line-clamp-2">
                                    {{ $session->activity_summary ?: 'Latihan rutin terprogram.' }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-[11px] font-bold">
                                    <span class="text-emerald-700 font-extrabold">{{ $hadir }} H</span> &bull;
                                    <span class="text-amber-600 font-extrabold">{{ $izin }} I</span> &bull;
                                    <span class="text-blue-600 font-extrabold">{{ $sakit }} S</span> &bull;
                                    <span class="text-rose-600 font-extrabold">{{ $alpa }} A</span>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1">Total: {{ $attCount }} Siswa</div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('extracurriculars.sessions.attendance', $session) }}" class="btn-primary px-3 py-1.5 text-xs flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer" title="Lembar Absensi Digital">
                                        <i class="bi bi-check2-square"></i>
                                        <span>Buka Presensi</span>
                                    </a>
                                    <a href="{{ route('extracurriculars.sessions.attendance.pdf', $session) }}" class="btn-secondary px-2.5 py-1.5 text-xs text-rose-700 hover:bg-rose-50 border border-rose-200" title="Cetak Berita Acara & Presensi PDF" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i class="bi bi-calendar-x text-3xl mb-1"></i>
                                <p class="text-xs font-semibold">Belum ada sesi latihan yang dibuat untuk ekstrakurikuler ini.</p>
                                <p class="text-[11px] text-slate-400 mt-1">Klik tombol "Buat Sesi Latihan Baru" untuk membuka lembar presensi latihan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sessions->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
