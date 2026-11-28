@extends('layouts.app')

@section('title', 'Verifikasi Izin Siswa Kelas ' . ($classroom->code ?? 'Binaan') . ' - Panel Guru')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-purple-50 border border-purple-200 text-purple-700 text-xs font-bold mb-2">
                <i class="bi bi-shield-check"></i> Supervisi Wali Kelas
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Verifikasi Izin Siswa Kelas {{ $classroom->code ?? '5A' }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                Persetujuan surat izin & sakit yang diajukan oleh wali murid. Pengesahan izin otomatis memperbarui status presensi siswa.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('permissions.export.excel') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600 text-sm"></i>
                <span>Unduh Excel</span>
            </a>
            <a href="{{ route('permissions.export.pdf') }}" target="_blank" class="px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600 text-sm"></i>
                <span>Unduh PDF</span>
            </a>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
        <div class="card p-4">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Total Pengajuan</span>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Seluruh Izin & Sakit</p>
        </div>

        <div class="card p-4">
            <span class="text-[10px] font-bold text-amber-500 uppercase tracking-wider block">Menunggu Persetujuan</span>
            <div class="mt-1 text-2xl font-extrabold text-amber-500">{{ $stats['pending'] }}</div>
            <p class="text-[10px] text-amber-600 font-semibold mt-0.5">Perlu Tindakan Guru</p>
        </div>

        <div class="card p-4">
            <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block">Telah Disetujui</span>
            <div class="mt-1 text-2xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</div>
            <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">Tersinkron Presensi</p>
        </div>

        <div class="card p-4">
            <span class="text-[10px] font-bold text-rose-500 uppercase tracking-wider block">Ditolak</span>
            <div class="mt-1 text-2xl font-extrabold text-rose-600">{{ $stats['rejected'] }}</div>
            <p class="text-[10px] text-rose-500 mt-0.5">Tidak Memenuhi Syarat</p>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card overflow-hidden">
        <div class="card-header flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar Pengajuan Izin Kelas {{ $classroom->code ?? '5A' }}</h2>
                <p class="text-xs text-slate-500">Klik "Setujui" untuk memvalidasi izin ananda ke sistem presensi</p>
            </div>

            <!-- Filter Status -->
            <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl text-xs font-bold">
                <a href="{{ route('guru.permissions.index', ['status' => 'all']) }}" class="px-2.5 py-1 rounded-lg transition {{ $selectedStatus === 'all' ? 'bg-white text-rose-600 shadow-2xs' : 'text-slate-600' }}">Semua</a>
                <a href="{{ route('guru.permissions.index', ['status' => 'pending']) }}" class="px-2.5 py-1 rounded-lg transition {{ $selectedStatus === 'pending' ? 'bg-white text-rose-600 shadow-2xs' : 'text-slate-600' }}">Menunggu ({{ $stats['pending'] }})</a>
                <a href="{{ route('guru.permissions.index', ['status' => 'approved']) }}" class="px-2.5 py-1 rounded-lg transition {{ $selectedStatus === 'approved' ? 'bg-white text-rose-600 shadow-2xs' : 'text-slate-600' }}">Disetujui</a>
                <a href="{{ route('guru.permissions.index', ['status' => 'rejected']) }}" class="px-2.5 py-1 rounded-lg transition {{ $selectedStatus === 'rejected' ? 'bg-white text-rose-600 shadow-2xs' : 'text-slate-600' }}">Ditolak</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider bg-slate-50">
                        <th class="py-3 px-4 text-center w-12">No</th>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">Jenis & Rentang Tanggal</th>
                        <th class="py-3 px-4">Alasan Izin</th>
                        <th class="py-3 px-4 text-center">Foto Surat</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Tindakan Approval</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($permissions as $idx => $p)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-4 text-center text-slate-400 font-mono">{{ $permissions->firstItem() + $idx }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $p->student?->name ?? '-' }}</div>
                                <span class="font-mono text-[10px] text-slate-400">NISN: {{ $p->student?->nisn ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $p->type_badge['class'] }}">
                                    <i class="bi {{ $p->type_badge['icon'] }}"></i> {{ $p->type_badge['label'] }}
                                </span>
                                <div class="font-bold text-slate-800 mt-1">{{ $p->date_range_formatted }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                <p class="line-clamp-2">{{ $p->reason }}</p>
                                <span class="text-[10px] text-slate-400 block mt-0.5">Pemohon: {{ $p->parent?->name ?? 'Orang Tua' }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($p->attachment)
                                    <a href="{{ asset('storage/' . $p->attachment) }}" target="_blank" 
                                       class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-2.5 py-1 rounded-lg transition"
                                       title="Lihat Foto Surat">
                                        <i class="bi bi-image"></i> Lihat
                                    </a>
                                @else
                                    <span class="text-slate-400 text-[10px]">Tanpa Foto</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $p->status_badge['class'] }}">
                                    <i class="bi {{ $p->status_badge['icon'] }}"></i> {{ $p->status_badge['label'] }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($p->status === 'pending')
                                    <div class="flex items-center justify-center gap-1.5">
                                        <form method="POST" action="{{ route('permissions.approve', $p->id) }}" onsubmit="return confirm('Setujui surat izin ananda {{ $p->student?->name }}?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg shadow-2xs transition flex items-center gap-1">
                                                <i class="bi bi-check-lg"></i> Setujui
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('permissions.reject', $p->id) }}" onsubmit="return confirm('Tolak permohonan izin ini?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 font-bold text-xs rounded-lg transition flex items-center gap-1">
                                                <i class="bi bi-x-lg"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-[10px] text-slate-400 italic">Telah Diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <i class="bi bi-inbox text-3xl text-slate-300 mb-2 block"></i>
                                <p class="text-sm font-bold text-slate-700">Tidak ada pengajuan izin ditemukan</p>
                                <p class="text-xs text-slate-400 mt-0.5">Belum ada wali murid yang mengajukan surat izin pada kriteria ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($permissions->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $permissions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
