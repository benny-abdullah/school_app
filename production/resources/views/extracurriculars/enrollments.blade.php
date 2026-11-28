@extends('layouts.app')

@section('title', 'Monitoring Usulan Pendaftaran Ekstrakurikuler - SDN Kebonagung')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-bold mb-2">
                <i class="bi bi-shield-check"></i> Supervisi Pendaftaran Siswa
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Monitoring Usulan Ekstrakurikuler (28 Rombel)</h1>
            <p class="text-xs text-slate-500 mt-1">
                Pantau proses verifikasi berjenjang usulan orang tua: <span class="font-bold text-slate-700">Tahap 1 (Wali Kelas)</span> &rarr; <span class="font-bold text-slate-700">Tahap 2 (Kepala Sekolah)</span>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('extracurriculars.export.excel', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-emerald-200 text-emerald-700 hover:bg-emerald-50">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600"></i>
                <span>Unduh Excel</span>
            </a>
            <a href="{{ route('extracurriculars.export.pdf', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('extracurriculars.index') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs">
                <i class="bi bi-arrow-left"></i> Katalog Ekskul
            </a>
        </div>
    </div>

    <!-- 4 Kartu KPI Status Pendaftaran -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Usulan Masuk</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Dari Seluruh Wali Murid</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Menunggu Wali Kelas</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-500">{{ $stats['pending_homeroom'] }}</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Verifikasi Tahap 1</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Menunggu Kepala Sekolah</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-blue-600">{{ $stats['pending_admin'] }}</div>
            <p class="text-[11px] text-blue-600 font-semibold mt-0.5">Pengesahan Tahap 2</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Disahkan Resmi</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Kuota Resmi Terkunci</p>
        </div>
    </div>

    <!-- Filter Multi-Kriteria -->
    <div class="card p-4">
        <form method="GET" action="{{ route('extracurriculars.enrollments') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Filter Rombel Kelas</label>
                <select name="classroom_id" class="form-select text-xs py-1.5 w-full" onchange="this.form.submit()">
                    <option value="all" {{ $selectedClassroom === 'all' ? 'selected' : '' }}>Semua Rombel (28 Kelas)</option>
                    @foreach($classrooms as $cls)
                        <option value="{{ $cls->id }}" {{ $selectedClassroom == $cls->id ? 'selected' : '' }}>
                            Kelas {{ $cls->code }} (Tingkat {{ $cls->grade_level }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Ekstrakurikuler</label>
                <select name="extracurricular_id" class="form-select text-xs py-1.5 w-full" onchange="this.form.submit()">
                    <option value="all" {{ $selectedEkskul === 'all' ? 'selected' : '' }}>Semua Ekstrakurikuler</option>
                    @foreach($extracurriculars as $eks)
                        <option value="{{ $eks->id }}" {{ $selectedEkskul == $eks->id ? 'selected' : '' }}>
                            {{ $eks->name }} (Sisa: {{ $eks->remaining_quota }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Tahap Status</label>
                <select name="status" class="form-select text-xs py-1.5 w-full" onchange="this.form.submit()">
                    <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending_homeroom" {{ $selectedStatus === 'pending_homeroom' ? 'selected' : '' }}>1. Menunggu Verifikasi Wali Kelas</option>
                    <option value="pending_admin" {{ $selectedStatus === 'pending_admin' ? 'selected' : '' }}>2. Menunggu Pengesahan Kepsek</option>
                    <option value="approved" {{ $selectedStatus === 'approved' ? 'selected' : '' }}>Disahkan Resmi</option>
                    <option value="rejected" {{ $selectedStatus === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Cari Nama / NISN Siswa</label>
                <div class="flex gap-1.5">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Nama / NISN..." class="form-input text-xs py-1.5 w-full">
                    <button type="submit" class="btn-secondary px-3 py-1.5 text-xs">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($search || $selectedClassroom !== 'all' || $selectedEkskul !== 'all' || $selectedStatus !== 'all')
                        <a href="{{ route('extracurriculars.enrollments') }}" class="btn-secondary px-2.5 py-1.5 text-xs text-rose-600" title="Reset Filter">
                            <i class="bi bi-x"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Monitoring Usulan -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4 w-10 text-center">No</th>
                        <th class="py-3 px-4">Identitas Siswa & Rombel</th>
                        <th class="py-3 px-4">Ekstrakurikuler Pilihan</th>
                        <th class="py-3 px-4">Verifikasi Wali Kelas (T-1)</th>
                        <th class="py-3 px-4">Pengesahan Kepala Sekolah (T-2)</th>
                        <th class="py-3 px-4">Status Akhir</th>
                        @if(Auth::user()->isAdmin())
                            <th class="py-3 px-4 text-center">Aksi Kepsek</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($enrollments as $idx => $enrollment)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-400">
                                {{ $enrollments->firstItem() + $idx }}
                            </td>

                            <!-- Siswa & Rombel -->
                            <td class="py-3.5 px-4">
                                <div class="font-extrabold text-slate-900">{{ $enrollment->student?->name ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500 flex items-center gap-2 mt-0.5">
                                    <span class="font-mono">{{ $enrollment->student?->nisn ?? '-' }}</span>
                                    <span>&bull;</span>
                                    <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700">
                                        Kelas {{ $enrollment->student?->classroom?->code ?? '-' }}
                                    </span>
                                </div>
                                @if($enrollment->parent_notes)
                                    <div class="text-[10px] text-slate-500 italic mt-1 bg-slate-50 p-1.5 rounded border border-slate-100">
                                        &ldquo;{{ $enrollment->parent_notes }}&rdquo;
                                    </div>
                                @endif
                            </td>

                            <!-- Ekskul Pilihan -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $enrollment->extracurricular?->name ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    <i class="bi bi-clock"></i> {{ $enrollment->extracurricular?->schedule_day }}, {{ $enrollment->extracurricular?->schedule_time_start }} WIB
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    Sisa kuota: {{ $enrollment->extracurricular?->remaining_quota }} kursi
                                </div>
                            </td>

                            <!-- Verifikasi Wali Kelas -->
                            <td class="py-3.5 px-4">
                                @if($enrollment->homeroom_status === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="bi bi-check-circle-fill"></i> Disetujui
                                    </span>
                                    <div class="text-[10px] text-slate-400 mt-1">
                                        Oleh: {{ $enrollment->homeroomTeacher?->name ?? 'Wali Kelas' }}
                                    </div>
                                    @if($enrollment->homeroom_notes)
                                        <div class="text-[10px] text-slate-500 italic">{{ $enrollment->homeroom_notes }}</div>
                                    @endif
                                @elseif($enrollment->homeroom_status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="bi bi-x-circle-fill"></i> Ditolak
                                    </span>
                                    <div class="text-[10px] text-rose-600 mt-1">{{ $enrollment->homeroom_notes }}</div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="bi bi-hourglass-split"></i> Menunggu
                                    </span>
                                @endif
                            </td>

                            <!-- Pengesahan Kepala Sekolah -->
                            <td class="py-3.5 px-4">
                                @if($enrollment->admin_status === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="bi bi-patch-check-fill"></i> Disahkan Kepsek
                                    </span>
                                    <div class="text-[10px] text-slate-400 mt-1">{{ $enrollment->admin_approved_at?->format('d/m/Y H:i') }}</div>
                                @elseif($enrollment->admin_status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="bi bi-x-circle-fill"></i> Ditolak Kepsek
                                    </span>
                                    <div class="text-[10px] text-rose-600 mt-1">{{ $enrollment->admin_notes }}</div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                        Belum Diproses
                                    </span>
                                @endif
                            </td>

                            <!-- Status Akhir -->
                            <td class="py-3.5 px-4">
                                @if($enrollment->final_status === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800">
                                        <i class="bi bi-check-all"></i> Terdaftar Sah
                                    </span>
                                @elseif($enrollment->final_status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-800">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        Proses Review
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Khusus Kepala Sekolah (Admin) -->
                            @if(Auth::user()->isAdmin())
                                <td class="py-3.5 px-4 text-center">
                                    @if($enrollment->final_status === 'submitted' && $enrollment->homeroom_status === 'approved')
                                        <div class="flex items-center justify-center gap-1.5">
                                            <form action="{{ route('extracurriculars.enrollments.approve', $enrollment) }}" method="POST" onsubmit="return confirm('Sahkan pendaftaran resmi ananda {{ $enrollment->student?->name }} ke ekskul {{ $enrollment->extracurricular?->name }}?')">
                                                @csrf
                                                <button type="submit" class="btn-primary px-2.5 py-1 text-[11px] flex items-center gap-1 cursor-pointer bg-emerald-600 hover:bg-emerald-700 text-white" title="Sahkan Resmi">
                                                    <i class="bi bi-check-lg"></i> Sahkan
                                                </button>
                                            </form>

                                            <button type="button" onclick="openRejectModal({{ $enrollment->id }}, '{{ addslashes($enrollment->student?->name) }}')" class="btn-secondary px-2.5 py-1 text-[11px] text-rose-700 hover:bg-rose-50 border border-rose-200 cursor-pointer" title="Tolak Usulan">
                                                <i class="bi bi-x-lg"></i> Tolak
                                            </button>
                                        </div>
                                    @elseif($enrollment->final_status === 'submitted' && $enrollment->homeroom_status === 'pending')
                                        <span class="text-[10px] text-amber-600 italic">Menunggu Wali Kelas</span>
                                    @else
                                        <span class="text-[10px] text-slate-400">Selesai</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->isAdmin() ? 7 : 6 }}" class="py-12 text-center text-slate-400">
                                <i class="bi bi-inbox text-3xl"></i>
                                <p class="text-xs font-semibold mt-1">Belum ada usulan pendaftaran yang sesuai dengan filter.</p>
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

<!-- Modal Penolakan Admin -->
<div id="rejectModal" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="bi bi-x-circle text-rose-600"></i> Tolak Pendaftaran Ekskul
            </h3>
            <button type="button" onclick="closeRejectModal()" class="text-slate-400 hover:text-slate-600">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="rejectForm" method="POST" action="">
            @csrf
            <div class="space-y-3">
                <p class="text-xs text-slate-600">
                    Anda akan menolak usulan pendaftaran siswa <strong id="rejectStudentName" class="text-slate-900"></strong>. Masukkan alasan penolakan:
                </p>
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">Alasan Penolakan</label>
                    <textarea name="notes" rows="3" class="form-input text-xs w-full" placeholder="Contoh: Kuota telah terpenuhi / Disarankan memilih ekstrakurikuler lain..." required></textarea>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closeRejectModal()" class="btn-secondary px-3 py-1.5 text-xs">Batal</button>
                <button type="submit" class="btn-primary px-4 py-1.5 text-xs bg-rose-600 hover:bg-rose-700 text-white cursor-pointer">
                    Konfirmasi Tolak
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(id, studentName) {
        document.getElementById('rejectStudentName').innerText = studentName;
        document.getElementById('rejectForm').action = "/admin/extracurricular-enrollments/" + id + "/reject";
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
</script>
@endsection
