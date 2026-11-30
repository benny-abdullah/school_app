@extends('layouts.app')

@section('title', 'Rekapitulasi Presensi & Kehadiran Siswa - SDN Kebonagung')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-2">
                <i class="bi bi-calendar-check-fill"></i> Manajemen Kehadiran Kesiswaan
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Rekapitulasi Presensi Siswa</h1>
            <p class="text-xs text-slate-500 mt-1">
                Monitoring kehadiran seluruh 791 peserta didik SDN Kebonagung terintegrasi mesin pemindai gerbang & presensi manual.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="openManualAttendanceModal()" 
                class="btn-primary px-3.5 py-2 text-xs font-bold flex items-center gap-1.5 shadow-2xs">
                <i class="bi bi-pencil-square"></i>
                <span>Catat Izin / Sakit Manual</span>
            </button>
            <a href="{{ route('attendances.export.excel', request()->query()) }}" 
               class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600 text-sm"></i>
                <span>Unduh Excel</span>
            </a>
            <a href="{{ route('attendances.export.pdf', request()->query()) }}" target="_blank"
               class="px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600 text-sm"></i>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('scanner.index') }}" 
               class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition">
                <i class="bi bi-upc-scan text-slate-600"></i>
                <span>Scanner Gerbang</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards (Dinamis Database Riil) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
        <div class="card p-3 sm:p-4">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Target Siswa</span>
            <div class="mt-1.5 text-xl sm:text-2xl font-extrabold text-slate-900">{{ $stats['total_students'] }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Siswa Terdaftar</p>
        </div>

        <div class="card p-3 sm:p-4">
            <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block">Hadir Tepat Waktu</span>
            <div class="mt-1.5 text-xl sm:text-2xl font-extrabold text-emerald-600">{{ $stats['present'] }}</div>
            <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">T-0 (< 07:00 WIB)</p>
        </div>

        <div class="card p-3 sm:p-4">
            <span class="text-[10px] font-bold text-amber-500 uppercase tracking-wider block">Terlambat</span>
            <div class="mt-1.5 text-xl sm:text-2xl font-extrabold text-amber-500">{{ $stats['late'] }}</div>
            <p class="text-[10px] text-amber-600 font-semibold mt-0.5">T-1, T-2, T-3</p>
        </div>

        <div class="card p-3 sm:p-4">
            <span class="text-[10px] font-bold text-purple-600 uppercase tracking-wider block">Izin & Sakit</span>
            <div class="mt-1.5 text-xl sm:text-2xl font-extrabold text-purple-600">{{ $stats['permission'] + $stats['sick'] }}</div>
            <p class="text-[10px] text-purple-600 mt-0.5">{{ $stats['permission'] }} Izin, {{ $stats['sick'] }} Sakit</p>
        </div>

        <div class="card p-3 sm:p-4">
            <span class="text-[10px] font-bold text-rose-500 uppercase tracking-wider block">Belum Presensi</span>
            <div class="mt-1.5 text-xl sm:text-2xl font-extrabold text-rose-600">{{ $stats['unattended'] + $stats['alpa'] }}</div>
            <p class="text-[10px] text-rose-500 mt-0.5">{{ $stats['alpa'] }} Alpa Terkonfirmasi</p>
        </div>

        <div class="card p-3 sm:p-4 bg-linear-to-br from-white to-rose-50/50 border-rose-200">
            <span class="text-[10px] font-bold text-rose-700 uppercase tracking-wider block">Tingkat Kehadiran</span>
            <div class="mt-1.5 text-xl sm:text-2xl font-extrabold text-rose-700">{{ $stats['rate'] }}%</div>
            <p class="text-[10px] text-rose-600 mt-0.5">Rasio Efektif</p>
        </div>
    </div>

    <!-- Filter & Table Card -->
    <div class="card overflow-hidden">
        <!-- Filter Toolbar Form -->
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" action="{{ route('attendances.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Tanggal -->
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Tanggal Presensi</label>
                    <input type="date" name="date" value="{{ $selectedDate }}" 
                        class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                </div>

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

                <!-- Status Kehadiran -->
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Status Kehadiran</label>
                    <select name="status" class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                        <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="Hadir" {{ $selectedStatus === 'Hadir' ? 'selected' : '' }}>Hadir Tepat Waktu</option>
                        <option value="Terlambat" {{ $selectedStatus === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="Izin" {{ $selectedStatus === 'Izin' ? 'selected' : '' }}>Izin</option>
                        <option value="Sakit" {{ $selectedStatus === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="Alpa" {{ $selectedStatus === 'Alpa' ? 'selected' : '' }}>Alpa</option>
                        <option value="Belum" {{ $selectedStatus === 'Belum' ? 'selected' : '' }}>Belum Scan / Belum Presensi</option>
                    </select>
                </div>

                <!-- Pencarian Nama / NISN -->
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Cari Siswa</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Nama siswa atau NISN..." 
                        class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                </div>

                <!-- Tombol Filter -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary w-full py-2 text-xs font-bold flex items-center justify-center gap-1.5 shadow-2xs">
                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                    </button>
                    @if($selectedClassroom !== 'all' || $selectedStatus !== 'all' || $search || $selectedDate !== \Carbon\Carbon::today('Asia/Jakarta')->format('Y-m-d'))
                        <a href="{{ route('attendances.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition" title="Reset Filter">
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
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">NISN / Rombel</th>
                        <th class="py-3 px-4 text-center">Waktu Scan Masuk</th>
                        <th class="py-3 px-4 text-center">Waktu Scan Pulang</th>
                        <th class="py-3 px-4 text-center">Status Kehadiran</th>
                        <th class="py-3 px-4">Metode & Petugas</th>
                        <th class="py-3 px-4">Catatan / Keterangan</th>
                        <th class="py-3 px-4 text-center w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $idx => $student)
                        @php
                            $att = $student->attendances->first();
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition {{ !$att ? 'bg-slate-50/20' : '' }}">
                            <td class="py-3 px-4 text-center text-slate-400 font-mono">
                                {{ $students->firstItem() + $idx }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2.5">
                                    @if($student->photo)
                                        <img src="{{ asset('storage/' . $student->photo) }}" class="w-7 h-7 rounded-full object-cover border border-slate-200" alt="">
                                    @else
                                        <div class="w-7 h-7 rounded-full bg-rose-50 text-rose-600 font-bold text-xs flex items-center justify-center border border-rose-100">
                                            {{ substr($student->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $student->name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono text-slate-700 font-semibold">{{ $student->nisn }}</span>
                                <span class="block text-[10px] text-slate-400 font-bold">Kelas {{ $student->classroom?->code ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-slate-700">
                                {{ $att?->checkin_time ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-slate-500">
                                {{ $att?->checkout_time ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($att)
                                    @if($att->status === 'Hadir')
                                        <span class="status-badge status-hadir">
                                            <i class="bi bi-check-circle-fill"></i> Hadir Tepat
                                        </span>
                                    @elseif($att->status === 'Terlambat')
                                        <span class="status-badge status-terlambat">
                                            <i class="bi bi-exclamation-triangle-fill"></i> Terlambat {{ $att->late_minutes ? "({$att->late_minutes}m)" : '' }}
                                        </span>
                                    @elseif($att->status === 'Izin')
                                        <span class="status-badge status-izin">
                                            <i class="bi bi-envelope-paper-fill"></i> Izin
                                        </span>
                                    @elseif($att->status === 'Sakit')
                                        <span class="status-badge status-sakit">
                                            <i class="bi bi-bandaid-fill"></i> Sakit
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">
                                            <i class="bi bi-x-circle-fill"></i> Alpa
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200 shadow-2xs">
                                        <i class="bi bi-clock-history text-slate-400"></i> Belum Scan
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                @if($att)
                                    <div class="font-medium text-[11px] capitalize">
                                        <i class="bi bi-upc-scan text-slate-400"></i> {{ str_replace('_', ' ', $att->method ?? 'Scanner') }}
                                    </div>
                                    @if($att->operator)
                                        <div class="text-[10px] text-slate-400">Oleh: {{ $att->operator->name }}</div>
                                    @endif
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Belum Ada Presensi</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                {{ $att?->notes ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button type="button" 
                                    onclick="openQuickAttendanceModal('{{ $student->id }}', '{{ addslashes($student->name) }}', '{{ $student->nisn }}', '{{ $att?->status ?? 'Izin' }}')" 
                                    class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer text-xs" 
                                    title="Catat / Koreksi Presensi Siswa">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-12 text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-xl">
                                    <i class="bi bi-person-x"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Tidak ada data siswa ditemukan</p>
                                <p class="text-xs text-slate-400 mt-0.5">Silakan sesuaikan kriteria pencarian atau filter rombel</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($students->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ========================================================================= -->
<!-- Modal Catat Presensi Manual (Sakit / Izin / Alpa / Hadir)                 -->
<!-- ========================================================================= -->
<div id="manualAttendanceModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeManualAttendanceModal()"></div>

    <div class="flex min-h-full items-center justify-center p-3 sm:p-4 text-center">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-lg border border-slate-100">
            <form method="POST" action="{{ route('attendances.manual') }}">
                @csrf
                <div class="p-5 border-b border-slate-100 bg-linear-to-r from-rose-50/50 via-white to-white flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-lg shadow-sm">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Catat Presensi Manual</h3>
                            <p class="text-xs text-slate-500">Input izin sakit fisik atau koreksi presensi siswa</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeManualAttendanceModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <!-- Siswa -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Siswa <span class="text-rose-600">*</span></label>
                        <select name="student_id" required class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                            <option value="">-- Cari / Pilih Siswa --</option>
                            @php
                                $allStudents = \App\Models\Student::with('classroom')->where('status', 'active')->orderBy('name')->get();
                            @endphp
                            @foreach($allStudents as $st)
                                <option value="{{ $st->id }}">
                                    {{ $st->name }} (NISN: {{ $st->nisn }} - Kelas {{ $st->classroom?->code ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Presensi <span class="text-rose-600">*</span></label>
                        <input type="date" name="date" value="{{ $selectedDate }}" required
                            class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status Kehadiran <span class="text-rose-600">*</span></label>
                        <select name="status" required class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none">
                            <option value="Sakit">Sakit (Ada surat dokter / keterangan sakit)</option>
                            <option value="Izin">Izin (Keperluan keluarga / izin resmi)</option>
                            <option value="Hadir">Hadir (Verifikasi hadir manual gerbang)</option>
                            <option value="Terlambat">Terlambat</option>
                            <option value="Alpa">Alpa (Tanpa keterangan)</option>
                        </select>
                    </div>

                    <!-- Catatan Keterangan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Alasan</label>
                        <textarea name="notes" rows="2" placeholder="Contoh: Sakit demam berdarah surat dokter terlampir..."
                            class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition outline-none"></textarea>
                    </div>
                </div>

                <div class="p-4 border-t border-slate-100 bg-slate-50/70 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeManualAttendanceModal()" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary px-4 py-2 text-xs font-bold">
                        Simpan Presensi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openManualAttendanceModal() {
    document.getElementById('manualAttendanceModal').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}
function closeManualAttendanceModal() {
    document.getElementById('manualAttendanceModal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}
function openQuickAttendanceModal(studentId, studentName, nisn, status) {
    const modal = document.getElementById('manualAttendanceModal');
    const select = modal.querySelector('select[name="student_id"]');
    if (select && studentId) {
        select.value = studentId;
    }
    const statusSelect = modal.querySelector('select[name="status"]');
    if (statusSelect && status && status !== 'Belum') {
        statusSelect.value = status;
    }
    openManualAttendanceModal();
}
</script>
@endpush
@endsection
