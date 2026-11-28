@extends('layouts.app')

@section('title', 'Verifikasi Ekstrakurikuler Siswa Rombel - SDN Kebonagung')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold mb-2">
                <i class="bi bi-person-check-fill"></i> Verifikasi Tahap 1 - Wali Kelas
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Usulan Ekskul Kelas {{ $classroom?->code ?? 'Binaan' }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                Verifikasi minat dan kelayakan peserta didik <strong class="text-slate-800">Kelas {{ $classroom?->code ?? 'Binaan' }}</strong> sebelum diteruskan untuk pengesahan resmi Kepala Sekolah.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-extrabold border border-slate-200">
                <i class="bi bi-mortarboard-fill text-indigo-600"></i> Rombel {{ $classroom?->code }} (Tingkat {{ $classroom?->grade_level }})
            </span>
        </div>
    </div>

    <!-- 4 KPI Statistik Usulan Kelas -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Usulan Siswa</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Dari Wali Murid Kelas</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Perlu Diverifikasi</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-500">{{ $stats['pending'] }}</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Menunggu Respon Anda</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Diverifikasi Layak</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Diteruskan ke Kepsek</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Tidak Direkomendasikan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-rose-600">{{ $stats['rejected'] }}</div>
            <p class="text-[11px] text-rose-600 font-semibold mt-0.5">Ditolak Wali Kelas</p>
        </div>
    </div>

    <!-- Toolbar Filter -->
    <div class="card p-4">
        <form method="GET" action="{{ route('guru.extracurriculars.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Status Verifikasi</label>
                <select name="status" class="form-select text-xs py-1.5 w-full" onchange="this.form.submit()">
                    <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi (Pending)</option>
                    <option value="approved" {{ $selectedStatus === 'approved' ? 'selected' : '' }}>Sudah Diverifikasi (Layak)</option>
                    <option value="rejected" {{ $selectedStatus === 'rejected' ? 'selected' : '' }}>Ditolak Wali Kelas</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Cari Nama / NISN Siswa</label>
                <div class="flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Nama siswa atau NISN..." class="form-input text-xs py-1.5 w-full">
                    <button type="submit" class="btn-secondary px-4 py-1.5 text-xs flex items-center gap-1.5">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if($search || $selectedStatus !== 'all')
                        <a href="{{ route('guru.extracurriculars.index') }}" class="btn-secondary px-3 py-1.5 text-xs text-rose-600 hover:bg-rose-50 flex items-center gap-1">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Usulan Siswa Kelas Binaan -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4 w-10 text-center">No</th>
                        <th class="py-3 px-4">Nama Siswa & NISN</th>
                        <th class="py-3 px-4">Ekstrakurikuler Pilihan</th>
                        <th class="py-3 px-4">Jadwal & Tempat</th>
                        <th class="py-3 px-4">Catatan Orang Tua</th>
                        <th class="py-3 px-4">Status Verifikasi</th>
                        <th class="py-3 px-4 text-center">Tindakan Wali Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($enrollments as $idx => $enrollment)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-400">
                                {{ $enrollments->firstItem() + $idx }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-extrabold text-slate-900">{{ $enrollment->student?->name ?? '-' }}</div>
                                <div class="text-[11px] font-mono text-slate-500 mt-0.5">{{ $enrollment->student?->nisn ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $enrollment->extracurricular?->name ?? '-' }}</div>
                                <span class="inline-flex items-center px-2 py-0.2 rounded text-[10px] font-bold bg-slate-100 text-slate-600 mt-1">
                                    {{ $enrollment->extracurricular?->category }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="text-slate-800 font-medium">{{ $enrollment->extracurricular?->schedule_day }}, {{ $enrollment->extracurricular?->schedule_time_start }} WIB</div>
                                <div class="text-[11px] text-slate-400">{{ $enrollment->extracurricular?->location }}</div>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                <p class="text-slate-600 italic">
                                    {{ $enrollment->parent_notes ? '“' . $enrollment->parent_notes . '”' : 'Tidak ada catatan orang tua.' }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($enrollment->homeroom_status === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="bi bi-check-circle-fill"></i> Disetujui Layak
                                    </span>
                                    <div class="text-[10px] text-slate-400 mt-1">
                                        {{ $enrollment->homeroom_approved_at?->format('d/m/Y H:i') }}
                                    </div>
                                    @if($enrollment->final_status === 'approved')
                                        <div class="text-[10px] text-emerald-600 font-bold mt-0.5">
                                            ✓ Disahkan Resmi Kepsek
                                        </div>
                                    @elseif($enrollment->final_status === 'submitted')
                                        <div class="text-[10px] text-blue-600 font-semibold mt-0.5">
                                            ⏳ Menunggu Kepsek
                                        </div>
                                    @endif
                                @elseif($enrollment->homeroom_status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="bi bi-x-circle-fill"></i> Ditolak
                                    </span>
                                    <div class="text-[10px] text-rose-600 mt-1">{{ $enrollment->homeroom_notes }}</div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="bi bi-hourglass-split"></i> Perlu Verifikasi
                                    </span>
                                @endif
                            </td>

                            <!-- Tombol Tindakan Wali Kelas -->
                            <td class="py-3.5 px-4 text-center">
                                @if($enrollment->homeroom_status === 'pending')
                                    <div class="flex items-center justify-center gap-1.5">
                                        <form action="{{ route('guru.extracurriculars.approve', $enrollment) }}" method="POST" onsubmit="return confirm('Setujui dan rekomendasikan usulan ananda {{ $enrollment->student?->name }}?')">
                                            @csrf
                                            <button type="submit" class="btn-primary px-3 py-1 text-xs flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer" title="Setujui Layak">
                                                <i class="bi bi-check-lg"></i> Setujui
                                            </button>
                                        </form>

                                        <button type="button" onclick="openGuruRejectModal({{ $enrollment->id }}, '{{ addslashes($enrollment->student?->name) }}')" class="btn-secondary px-2.5 py-1 text-xs text-rose-700 hover:bg-rose-50 border border-rose-200 cursor-pointer" title="Tolak Usulan">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    </div>
                                @else
                                    <span class="text-[10px] text-slate-400 font-medium">Sudah Diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="bi bi-inbox text-3xl"></i>
                                <p class="text-xs font-semibold mt-1">Belum ada usulan pendaftaran ekskul dari siswa kelas binaan Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($enrollments->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $enrollments->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Penolakan Wali Kelas -->
<div id="guruRejectModal" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-x-circle text-rose-600"></i> Tolak Usulan Ekskul Siswa
            </h3>
            <button type="button" onclick="closeGuruRejectModal()" class="text-slate-400 hover:text-slate-600">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="guruRejectForm" method="POST" action="">
            @csrf
            <div class="space-y-3">
                <p class="text-xs text-slate-600">
                    Anda akan menolak usulan ananda <strong id="guruRejectStudentName" class="text-slate-900"></strong>. Masukkan alasan pertimbangan:
                </p>
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">Alasan / Catatan Wali Kelas</label>
                    <textarea name="notes" rows="3" class="form-input text-xs w-full" placeholder="Contoh: Jadwal bentrok dengan jam les / Disarankan fokus pemulihan akademik..." required></textarea>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closeGuruRejectModal()" class="btn-secondary px-3 py-1.5 text-xs">Batal</button>
                <button type="submit" class="btn-primary px-4 py-1.5 text-xs bg-rose-600 hover:bg-rose-700 text-white cursor-pointer">
                    Konfirmasi Tolak
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openGuruRejectModal(id, studentName) {
        document.getElementById('guruRejectStudentName').innerText = studentName;
        document.getElementById('guruRejectForm').action = "/guru/ekstrakurikuler/" + id + "/reject";
        document.getElementById('guruRejectModal').classList.remove('hidden');
    }

    function closeGuruRejectModal() {
        document.getElementById('guruRejectModal').classList.add('hidden');
    }
</script>
@endsection
