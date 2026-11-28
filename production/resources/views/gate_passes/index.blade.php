@extends('layouts.app')

@section('title', 'Izin Keluar Gerbang (Gate Pass) - SDN Kebonagung')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-2">
                <i class="bi bi-door-open-fill"></i> Manajemen Keluar-Masuk Gerbang
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Surat Izin Keluar Gerbang (Gate Pass)</h1>
            <p class="text-xs text-slate-500 mt-1">
                Pengawasan resmi bagi peserta didik yang meninggalkan lingkungan sekolah sebelum jam kepulangan (KBM aktif).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('gate_passes.export.excel', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-emerald-200 text-emerald-700 hover:bg-emerald-50">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600"></i>
                <span>Unduh Excel</span>
            </a>
            <a href="{{ route('gate_passes.export.pdf', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('gate_passes.create') }}" class="btn-primary px-4 py-2 text-xs flex items-center gap-2 shadow-xs cursor-pointer">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Terbitkan Izin Keluar</span>
            </a>
        </div>
    </div>

    <!-- 4 KPI Card Gate Pass Hari Ini -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Izin Diterbitkan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Siswa Izin Pulang Awal</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Menunggu di Gerbang</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-500">{{ $stats['issued'] }}</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Belum Diverifikasi Pos</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Resmi Keluar Gerbang</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['departed'] }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Checkout Presensi Sinkron</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Izin Dibatalkan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-400">{{ $stats['cancelled'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Batal Pulang Awal</p>
        </div>
    </div>

    <!-- Toolbar Filter Cerdas -->
    <div class="card p-4">
        <form method="GET" action="{{ route('gate_passes.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Filter Tanggal -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ $selectedDate }}" class="form-input text-xs py-1.5 w-full">
            </div>

            <!-- Filter Status -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Status Gerbang</label>
                <select name="status" class="form-select text-xs py-1.5 w-full">
                    <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="issued" {{ $selectedStatus === 'issued' ? 'selected' : '' }}>Menunggu di Gerbang</option>
                    <option value="departed" {{ $selectedStatus === 'departed' ? 'selected' : '' }}>Telah Keluar Gerbang</option>
                    <option value="cancelled" {{ $selectedStatus === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <!-- Filter Alasan -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Alasan Izin</label>
                <select name="reason" class="form-select text-xs py-1.5 w-full">
                    <option value="all" {{ $selectedReason === 'all' ? 'selected' : '' }}>Semua Alasan</option>
                    <option value="sakit_uks" {{ $selectedReason === 'sakit_uks' ? 'selected' : '' }}>Sakit di UKS</option>
                    <option value="keperluan_keluarga" {{ $selectedReason === 'keperluan_keluarga' ? 'selected' : '' }}>Keperluan Keluarga</option>
                    <option value="tugas_sekolah_lomba" {{ $selectedReason === 'tugas_sekolah_lomba' ? 'selected' : '' }}>Tugas / Lomba Luar</option>
                    <option value="dispensasi_khusus" {{ $selectedReason === 'dispensasi_khusus' ? 'selected' : '' }}>Dispensasi Khusus</option>
                </select>
            </div>

            <!-- Filter Rombel -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Rombel Kelas</label>
                <select name="classroom_id" class="form-select text-xs py-1.5 w-full">
                    <option value="all" {{ $selectedClassroom === 'all' ? 'selected' : '' }}>Semua Rombel</option>
                    @foreach($classrooms as $cls)
                        <option value="{{ $cls->id }}" {{ $selectedClassroom == $cls->id ? 'selected' : '' }}>
                            Kelas {{ $cls->code }} ({{ $cls->name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Search & Submit -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Cari Siswa / Penjemput</label>
                <div class="flex items-center gap-1.5">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Nama siswa / nomor GP..." class="form-input text-xs py-1.5 flex-1">
                    <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('gate_passes.index') }}" class="px-2 py-1.5 bg-slate-100 text-slate-600 rounded-xl text-xs hover:bg-slate-200 transition" title="Reset">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Gate Pass -->
    <div class="card overflow-hidden">
        <div class="card-header flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Rekapitulasi Izin Keluar Gerbang</h2>
                <p class="text-xs text-slate-500">Daftar surat jalan siswa yang diterbitkan guru piket/wali kelas</p>
            </div>
            <span class="text-xs font-mono font-bold text-slate-500">
                Total {{ $passes->total() }} Surat Jalan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-center w-12">No</th>
                        <th>Nomor Gate Pass & Siswa</th>
                        <th class="text-center">Alasan Keluar</th>
                        <th class="text-center">Jam Rencana vs Riil</th>
                        <th>Identitas Penjemput</th>
                        <th>Penerbit (Guru)</th>
                        <th class="text-center">Status Gerbang</th>
                        <th class="text-center">Aksi / Verifikasi Pos</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($passes as $idx => $p)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="text-center text-slate-400 font-mono text-xs">{{ $passes->firstItem() + $idx }}</td>
                            <td>
                                <div class="font-mono text-xs font-bold text-rose-600">{{ $p->pass_number }}</div>
                                <div class="font-extrabold text-slate-900">{{ $p->student?->name ?? '-' }}</div>
                                <div class="text-[11px] font-mono text-slate-400">
                                    NISN: {{ $p->student?->nisn ?? '-' }} &bull; Kelas {{ $p->student?->classroom?->code ?? '-' }}
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $p->reason_badge['class'] }}">
                                    <i class="bi {{ $p->reason_badge['icon'] }}"></i> {{ $p->reason_badge['label'] }}
                                </span>
                                @if($p->notes)
                                    <div class="text-[10px] text-slate-400 mt-0.5 line-clamp-1 max-w-xs mx-auto">{{ $p->notes }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="font-mono text-xs font-bold text-slate-700">
                                    {{ substr($p->departure_time, 0, 5) }} WIB
                                </div>
                                @if($p->actual_departure_time)
                                    <span class="text-[10px] text-emerald-600 font-bold block">
                                        Riil: {{ substr($p->actual_departure_time, 0, 5) }} WIB
                                    </span>
                                @else
                                    <span class="text-[10px] text-amber-500 font-medium block">Menunggu</span>
                                @endif
                            </td>
                            <td>
                                <div class="font-bold text-slate-800">{{ $p->escort_name }}</div>
                                <div class="text-xs text-slate-500">{{ $p->escort_relation }}</div>
                                @if($p->escort_phone)
                                    <div class="text-[10px] text-slate-400 font-mono"><i class="bi bi-telephone"></i> {{ $p->escort_phone }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="text-xs font-bold text-slate-800">{{ $p->issuer?->name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $p->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $p->status_badge['class'] }}">
                                    <i class="bi {{ $p->status_badge['icon'] }}"></i> {{ $p->status_badge['label'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Aksi Konfirmasi Satpam / Pos Gerbang -->
                                    @if($p->status === 'issued')
                                        <form method="POST" action="{{ route('gate_passes.depart', $p->id) }}" onsubmit="return confirm('Konfirmasi ananda {{ $p->student?->name }} resmi keluar gerbang bersama {{ $p->escort_name }}?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1" title="Konfirmasi Keluar Gerbang">
                                                <i class="bi bi-box-arrow-right"></i>
                                                <span>Buka Gerbang</span>
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('gate_passes.cancel', $p->id) }}" onsubmit="return confirm('Batalkan izin keluar ini?')">
                                            @csrf
                                            <button type="submit" class="px-2 py-1 bg-slate-100 hover:bg-rose-50 text-slate-500 hover:text-rose-600 rounded-xl text-xs font-bold transition" title="Batalkan">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Tombol Lembar Surat Jalan -->
                                    <a href="{{ route('gate_passes.show', $p->id) }}" class="p-1.5 text-slate-500 hover:text-slate-900 transition" title="Lihat Lembar Izin Keluar">
                                        <i class="bi bi-receipt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-slate-400">
                                <i class="bi bi-door-closed text-4xl block mb-2 text-slate-300"></i>
                                Tidak ada rekaman izin keluar gerbang (Gate Pass) yang aktif pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($passes->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $passes->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
