@extends('layouts.app')

@section('title', 'Direktori Izin & Sakit Siswa - SDN Kebonagung')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-purple-50 border border-purple-200 text-purple-700 text-xs font-bold mb-2">
                <i class="bi bi-file-earmark-medical-fill"></i> Manajemen Perizinan Kesiswaan
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Direktori Izin & Sakit Siswa</h1>
            <p class="text-xs text-slate-500 mt-1">
                Seluruh pengajuan izin dan sakit peserta didik SDN Kebonagung dari wali murid beserta status pengesahan wali kelas.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('permissions.export.excel', request()->query()) }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600 text-sm"></i>
                <span>Unduh Excel</span>
            </a>
            <a href="{{ route('permissions.export.pdf', request()->query()) }}" target="_blank" class="px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600 text-sm"></i>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('attendances.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition">
                <i class="bi bi-calendar-check text-slate-600"></i>
                <span>Jurnal Presensi</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
        <div class="card p-4">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Total Seluruh Izin</span>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Surat Diajukan</p>
        </div>

        <div class="card p-4">
            <span class="text-[10px] font-bold text-amber-500 uppercase tracking-wider block">Menunggu Approval</span>
            <div class="mt-1 text-2xl font-extrabold text-amber-500">{{ $stats['pending'] }}</div>
            <p class="text-[10px] text-amber-600 font-semibold mt-0.5">Perlu Pengesahan</p>
        </div>

        <div class="card p-4">
            <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block">Disetujui Resmi</span>
            <div class="mt-1 text-2xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</div>
            <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">Sinkron ke Presensi</p>
        </div>

        <div class="card p-4">
            <span class="text-[10px] font-bold text-rose-500 uppercase tracking-wider block">Ditolak</span>
            <div class="mt-1 text-2xl font-extrabold text-rose-600">{{ $stats['rejected'] }}</div>
            <p class="text-[10px] text-rose-500 mt-0.5">Dibatalkan / Tidak Sah</p>
        </div>
    </div>

    <!-- Filter & Table Card -->
    <div class="card overflow-hidden">
        <!-- Filter Toolbar -->
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" action="{{ route('permissions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Rombel -->
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Rombongan Belajar</label>
                    <select name="classroom_id" class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                        <option value="all" {{ $selectedClassroom === 'all' ? 'selected' : '' }}>Semua Rombel (1A - 6E)</option>
                        @foreach($classrooms as $cls)
                            <option value="{{ $cls->id }}" {{ $selectedClassroom == $cls->id ? 'selected' : '' }}>
                                {{ $cls->name }} ({{ $cls->total_students }} Siswa)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Status Verifikasi</label>
                    <select name="status" class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                        <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="approved" {{ $selectedStatus === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ $selectedStatus === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <!-- Tipe -->
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Jenis Permohonan</label>
                    <select name="type" class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                        <option value="all" {{ $selectedType === 'all' ? 'selected' : '' }}>Semua Tipe</option>
                        <option value="izin" {{ $selectedType === 'izin' ? 'selected' : '' }}>Izin Keperluan Keluarga</option>
                        <option value="sakit" {{ $selectedType === 'sakit' ? 'selected' : '' }}>Sakit</option>
                    </select>
                </div>

                <!-- Search -->
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Cari Siswa</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Nama siswa atau NISN..." 
                        class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                </div>

                <!-- Submit Button -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary w-full py-2 text-xs font-bold flex items-center justify-center gap-1.5 shadow-2xs">
                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                    </button>
                    @if($selectedClassroom !== 'all' || $selectedStatus !== 'all' || $selectedType !== 'all' || $search)
                        <a href="{{ route('permissions.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Area -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider bg-slate-50">
                        <th class="py-3 px-4 text-center w-12">No</th>
                        <th class="py-3 px-4">Nama Siswa & Rombel</th>
                        <th class="py-3 px-4">Jenis & Rentang Tanggal</th>
                        <th class="py-3 px-4">Alasan / Catatan</th>
                        <th class="py-3 px-4 text-center">Lampiran</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi / Verifikator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($permissions as $idx => $p)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-4 text-center text-slate-400 font-mono">{{ $permissions->firstItem() + $idx }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $p->student?->name ?? '-' }}</div>
                                <span class="font-mono text-[10px] text-slate-400">NISN: {{ $p->student?->nisn ?? '-' }} &bull; Rombel {{ $p->student?->classroom?->code ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $p->type_badge['class'] }}">
                                    <i class="bi {{ $p->type_badge['icon'] }}"></i> {{ $p->type_badge['label'] }}
                                </span>
                                <div class="font-bold text-slate-800 mt-1">{{ $p->date_range_formatted }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                <p class="line-clamp-2">{{ $p->reason }}</p>
                                <span class="text-[10px] text-slate-400 block mt-0.5">Pemohon: {{ $p->parent?->name ?? 'Wali Murid' }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($p->attachment)
                                    <a href="{{ asset('storage/' . $p->attachment) }}" target="_blank" 
                                       class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-2 py-1 rounded-lg transition"
                                       title="Lihat Foto Bukti">
                                        <i class="bi bi-image"></i> Foto
                                    </a>
                                @else
                                    <span class="text-slate-400 text-[10px]">-</span>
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
                                        <form method="POST" action="{{ route('permissions.approve', $p->id) }}" onsubmit="return confirm('Sahkan surat izin ananda {{ $p->student?->name }}?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg shadow-2xs transition">
                                                Setujui
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('permissions.reject', $p->id) }}" onsubmit="return confirm('Tolak permohonan izin ini?')">
                                            @csrf
                                            <button type="submit" class="px-2 py-1 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 font-bold text-xs rounded-lg transition">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="text-[11px] font-semibold text-slate-700">{{ $p->approver?->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $p->approved_at ? $p->approved_at->translatedFormat('d M H:i') : '' }}</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <i class="bi bi-inbox text-3xl text-slate-300 mb-2 block"></i>
                                <p class="text-sm font-bold text-slate-700">Tidak ada pengajuan izin ditemukan</p>
                                <p class="text-xs text-slate-400 mt-0.5">Gunakan filter di atas untuk menelusuri data perizinan kesiswaan</p>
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
