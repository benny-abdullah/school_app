@extends('layouts.app')

@section('title', 'Rekapitulasi Pelanggaran Kedisiplinan Siswa')

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-2">
                <i class="bi bi-journal-check"></i> Modul Kedisiplinan & Bimbingan Karakter
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pelanggaran Kedisiplinan Siswa</h1>
            <p class="text-xs text-slate-500 mt-1">
                Pencatatan insiden kedisiplinan, sistem verifikasi persetujuan Kepala Sekolah, dan pemantauan saldo poin tatib peserta didik.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.discipline-rules.index') }}" class="btn-outline text-xs px-4 py-2 flex items-center gap-2">
                    <i class="bi bi-sliders"></i>
                    <span>Master Aturan Tatib</span>
                </a>
            @endif
            <a href="{{ route('violations.create') }}" class="btn-primary text-xs px-4 py-2 flex items-center gap-2 shadow-xs cursor-pointer">
                <i class="bi bi-pencil-square"></i>
                <span>Catat Pelanggaran Siswa</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="card p-4.5">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Insiden Terdata</span>
            <div class="mt-2 text-2xl font-black text-slate-900">{{ $stats['total'] }} Laporan</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Seluruh Jenjang Rombel</p>
        </div>
        <div class="card p-4.5">
            <span class="text-[11px] font-bold text-amber-700 uppercase flex items-center justify-between">
                <span>Menunggu Verifikasi</span>
                <i class="bi bi-hourglass-split text-amber-500"></i>
            </span>
            <div class="mt-2 text-2xl font-black text-amber-900">{{ $stats['pending'] }} Laporan</div>
            <p class="text-[10px] text-amber-600 mt-0.5">Menunggu Approval Kepsek</p>
        </div>
        <div class="card p-4.5">
            <span class="text-[11px] font-bold text-emerald-700 uppercase flex items-center justify-between">
                <span>Telah Disetujui</span>
                <i class="bi bi-check-circle-fill text-emerald-500"></i>
            </span>
            <div class="mt-2 text-2xl font-black text-emerald-900">{{ $stats['approved'] }} Insiden</div>
            <p class="text-[10px] text-emerald-600 mt-0.5">Poin Siswa Terpotong</p>
        </div>
        <div class="card p-4.5">
            <span class="text-[11px] font-bold text-rose-700 uppercase flex items-center justify-between">
                <span>Ditolak / Batal</span>
                <i class="bi bi-x-circle-fill text-rose-500"></i>
            </span>
            <div class="mt-2 text-2xl font-black text-rose-900">{{ $stats['rejected'] }} Laporan</div>
            <p class="text-[10px] text-rose-600 mt-0.5">Poin Tidak Dikurangkan</p>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="card p-4 border-slate-200">
        <form action="{{ route('violations.index') }}" method="GET" class="flex flex-col lg:flex-row items-center gap-3">
            <div class="relative flex-1 w-full">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama siswa, NISN, atau keterangan pelanggaran..."
                    class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-hidden focus:border-rose-500 focus:bg-white transition">
            </div>

            <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto">
                <!-- Filter Rombel -->
                <select name="classroom_id" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 focus:outline-hidden focus:border-rose-500 transition">
                    <option value="all">Semua Rombel (28 Kelas)</option>
                    @foreach($classrooms as $cls)
                        <option value="{{ $cls->id }}" {{ $filters['classroom_id'] == $cls->id ? 'selected' : '' }}>
                            Kelas {{ $cls->code }}
                        </option>
                    @endforeach
                </select>

                <!-- Filter Status Approval -->
                <select name="status" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 focus:outline-hidden focus:border-rose-500 transition">
                    <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ $filters['status'] === 'pending' ? 'selected' : '' }}>Menunggu Approval</option>
                    <option value="approved" {{ $filters['status'] === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ $filters['status'] === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>

                <!-- Filter Kategori -->
                <select name="category" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 focus:outline-hidden focus:border-rose-500 transition">
                    <option value="all" {{ $filters['category'] === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="ringan" {{ $filters['category'] === 'ringan' ? 'selected' : '' }}>Ringan</option>
                    <option value="sedang" {{ $filters['category'] === 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="berat" {{ $filters['category'] === 'berat' ? 'selected' : '' }}>Berat</option>
                </select>

                <button type="submit" class="btn-primary text-xs px-4 py-2 cursor-pointer shadow-xs">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>

                @if($filters['search'] || $filters['classroom_id'] !== 'all' || $filters['status'] !== 'all' || $filters['category'] !== 'all')
                    <a href="{{ route('violations.index') }}" class="p-2 border border-slate-200 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-slate-50 transition" title="Reset Filter">
                        <i class="bi bi-x-circle text-base"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Violations -->
    <div class="card overflow-hidden">
        <div class="card-header flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar Rekapitulasi Pelanggaran Siswa</h2>
                <p class="text-xs text-slate-500">Menampilkan {{ $violations->firstItem() ?? 0 }} - {{ $violations->lastItem() ?? 0 }} dari total {{ $violations->total() }} laporan</p>
            </div>
            <span class="text-xs font-semibold text-slate-500">
                Paginasi Halaman {{ $violations->currentPage() }} dari {{ $violations->lastPage() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-12 text-center">No</th>
                        <th>Waktu & Lokasi</th>
                        <th>Peserta Didik</th>
                        <th>Jenis Pelanggaran</th>
                        <th class="text-center w-24">Poin Minus</th>
                        <th class="text-center w-28">Saldo Siswa</th>
                        <th>Pelapor</th>
                        <th class="text-center w-36">Status Approval</th>
                        <th class="text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($violations as $idx => $v)
                        <tr>
                            <td class="text-center font-bold text-slate-400 text-xs">
                                {{ $violations->firstItem() + $idx }}
                            </td>
                            <td>
                                <div class="font-bold text-slate-800 text-xs">
                                    {{ $v->incident_date ? $v->incident_date->translatedFormat('d M Y') : '-' }}
                                </div>
                                <div class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                                    <i class="bi bi-geo-alt"></i> {{ $v->location ?? 'Lingkungan Sekolah' }}
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    @if($v->student->photo)
                                        <img src="{{ asset('storage/' . $v->student->photo) }}" alt="" class="w-8 h-8 rounded-full object-cover border border-slate-200">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 text-slate-600 font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($v->student->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-900 text-xs">{{ $v->student->name }}</div>
                                        <div class="text-[11px] text-slate-500">
                                            <span class="font-mono">{{ $v->student->nisn }}</span> &bull; 
                                            <span class="font-semibold text-indigo-600">Kelas {{ $v->student->classroom->code ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="font-bold text-slate-800 text-xs">{{ $v->rule->name ?? 'Pelanggaran Khusus' }}</div>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="font-mono text-[10px] text-slate-500 font-bold">{{ $v->rule->code ?? '-' }}</span>
                                    <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.2 rounded border {{ $v->rule?->category_badge }}">
                                        {{ $v->rule->category ?? 'ringan' }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="font-mono text-xs font-black text-rose-600 bg-rose-50 border border-rose-200 px-2 py-0.5 rounded-full">
                                    -{{ $v->points_deducted }} Pt
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="font-mono text-xs font-bold px-2 py-0.5 rounded-full {{ $v->student->point_balance <= 50 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $v->student->point_balance }} Pt
                                </span>
                            </td>
                            <td>
                                <div class="font-semibold text-slate-800 text-xs">{{ $v->reporter->name ?? 'Petugas' }}</div>
                                <span class="text-[10px] text-slate-400 font-medium">{{ $v->reporter->role_label ?? 'Guru' }}</span>
                            </td>
                            <td class="text-center">
                                @php $badge = $v->status_badge; @endphp
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border inline-flex items-center gap-1 {{ $badge['class'] }}">
                                    <i class="bi {{ $badge['icon'] }}"></i> {{ $badge['label'] }}
                                </span>
                                @if($v->approved_by)
                                    <div class="text-[9px] text-slate-400 mt-0.5 truncate" title="Oleh: {{ $v->approver->name }}">
                                        Oleh: {{ $v->approver->name }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <!-- Detail Modal Button -->
                                    <button type="button" 
                                        onclick="showViolationDetail({{ json_encode([
                                            'student_name' => $v->student->name,
                                            'student_nisn' => $v->student->nisn,
                                            'classroom'    => $v->student->classroom->code ?? '-',
                                            'rule_code'    => $v->rule->code ?? '-',
                                            'rule_name'    => $v->rule->name ?? '-',
                                            'category'     => ucfirst($v->rule->category ?? 'ringan'),
                                            'points'       => $v->points_deducted,
                                            'incident_date'=> $v->incident_date ? $v->incident_date->translatedFormat('l, d F Y') : '-',
                                            'location'     => $v->location ?? '-',
                                            'description'  => $v->description,
                                            'action_taken' => $v->action_taken ?? 'Pembinaan oleh guru piket/wali kelas',
                                            'reporter'     => $v->reporter->name ?? '-',
                                            'status'       => $v->approval_status,
                                            'approver'     => $v->approver->name ?? '-',
                                            'approved_at'  => $v->approved_at ? $v->approved_at->translatedFormat('d M Y H:i') : '-',
                                            'approval_notes'=> $v->approval_notes ?? '-',
                                            'photo_url'    => $v->evidence_photo ? asset('storage/' . $v->evidence_photo) : null,
                                            'sp_url'       => route('violations.sp_pdf', $v->id),
                                        ]) }})"
                                        title="Lihat Detail Insiden"
                                        class="p-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg transition text-slate-600">
                                        <i class="bi bi-eye text-sm"></i>
                                    </button>

                                    <!-- Action Approval 1-Klik Khusus Admin / Kepala Sekolah -->
                                    @if(Auth::user()->isAdmin() && $v->approval_status === 'pending')
                                        <!-- Approve Form -->
                                        <form action="{{ route('violations.approve', $v->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Setujui laporan pelanggaran ananda {{ $v->student->name }}? Poin siswa akan otomatis terpotong -{{ $v->points_deducted }} Pt.');">
                                            @csrf
                                            <button type="submit" title="Setujui Pelanggaran (Potong Poin)" class="p-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg transition">
                                                <i class="bi bi-check-lg text-sm font-bold"></i>
                                            </button>
                                        </form>

                                        <!-- Reject Form -->
                                        <form action="{{ route('violations.reject', $v->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Tolak laporan pelanggaran ini? Saldo poin siswa tidak akan dipotong.');">
                                            @csrf
                                            <button type="submit" title="Tolak Pelanggaran" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg transition">
                                                <i class="bi bi-x-lg text-sm font-bold"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Cetak SP Button jika Approved -->
                                    @if($v->approval_status === 'approved')
                                        <a href="{{ route('violations.sp_pdf', $v->id) }}" target="_blank" title="Cetak Surat Panggilan / SP"
                                            class="p-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 rounded-lg transition">
                                            <i class="bi bi-file-earmark-pdf text-sm"></i>
                                        </a>
                                    @endif

                                    <!-- Delete Button (Admin atau Pelapor saat masih pending) -->
                                    @if(Auth::user()->isAdmin() || ($v->reporter_id === Auth::id() && $v->approval_status === 'pending'))
                                        <form action="{{ route('violations.destroy', $v->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pelanggaran ini? Poin akan dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus Catatan" class="p-1.5 bg-slate-100 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition text-slate-600">
                                                <i class="bi bi-trash text-sm"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-10 text-slate-400">
                                <i class="bi bi-check-circle text-3xl block mb-2 text-emerald-300"></i>
                                Tidak ada rekaman insiden pelanggaran kedisiplinan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($violations->hasPages())
            <div class="card-footer p-4 border-t border-slate-100 flex items-center justify-between">
                {{ $violations->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Detail Pelanggaran Siswa -->
<div id="violationDetailModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full overflow-hidden border border-slate-200 animate-in fade-in zoom-in-95 duration-150">
        <!-- Header Modal -->
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i class="bi bi-shield-exclamation text-lg"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Rincian Insiden Kedisiplinan</h3>
                    <p class="text-[11px] text-slate-500">Berita acara penegakan tata tertib SDN Kebonagung</p>
                </div>
            </div>
            <button type="button" onclick="closeViolationModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition">
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <!-- Body Modal -->
        <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-xs">
            <!-- Siswa Card -->
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">Peserta Didik Terlapor</span>
                    <h4 id="vStudentName" class="text-sm font-extrabold text-slate-900 mt-0.5">Nama Siswa</h4>
                    <p class="text-[11px] text-slate-500">NISN: <span id="vStudentNisn" class="font-mono font-bold">-</span> &bull; Kelas: <span id="vClassroom" class="font-bold text-indigo-700">-</span></p>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-rose-600 uppercase">Sanksi Poin</span>
                    <div id="vPoints" class="font-mono font-black text-rose-600 text-base">-0 Pt</div>
                </div>
            </div>

            <!-- Detail Insiden -->
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3 rounded-xl bg-white border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Tanggal Kejadian</span>
                    <span id="vDate" class="font-semibold text-slate-800 mt-0.5 block">-</span>
                </div>
                <div class="p-3 rounded-xl bg-white border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Lokasi Insiden</span>
                    <span id="vLocation" class="font-semibold text-slate-800 mt-0.5 block">-</span>
                </div>
                <div class="col-span-2 p-3 rounded-xl bg-white border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Jenis Pelanggaran Master</span>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span id="vRuleCode" class="font-mono font-extrabold text-slate-800 bg-slate-100 px-1.5 py-0.5 rounded text-[11px]">-</span>
                        <span id="vRuleName" class="font-bold text-slate-900">-</span>
                    </div>
                </div>
                <div class="col-span-2 p-3 rounded-xl bg-white border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Kronologi Catatan Insiden</span>
                    <p id="vDescription" class="text-slate-700 mt-1 leading-relaxed">-</p>
                </div>
                <div class="col-span-2 p-3 rounded-xl bg-emerald-50/50 border border-emerald-100">
                    <span class="text-[10px] font-bold text-emerald-800 uppercase block">Tindakan Pembinaan Terlaksana</span>
                    <p id="vActionTaken" class="text-emerald-900 font-medium mt-0.5">-</p>
                </div>
            </div>

            <!-- Foto Bukti jika ada -->
            <div id="vPhotoSection" class="hidden">
                <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Bukti Foto Dokumentasi</span>
                <img id="vPhotoImg" src="" alt="Bukti Foto" class="w-full max-h-48 object-cover rounded-xl border border-slate-200">
            </div>

            <!-- Status Pengesahan Approval -->
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-500 uppercase">Status Pengesahan Kepala Sekolah:</span>
                    <span id="vStatusText" class="font-bold text-xs uppercase text-slate-800">-</span>
                </div>
                <div class="text-[11px] text-slate-600">
                    Pejabat Peninjau: <span id="vApprover" class="font-bold text-slate-800">-</span> (<span id="vApprovedAt">-</span>)
                </div>
                <div class="text-[11px] text-slate-500 italic">
                    Catatan Kepsek: "<span id="vApprovalNotes">-</span>"
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <button type="button" onclick="closeViolationModal()" class="btn-outline text-xs px-4 py-2">
                Tutup
            </button>
            <a id="vSpBtn" href="#" target="_blank" class="btn-primary text-xs px-4 py-2 flex items-center gap-1.5 shadow-xs">
                <i class="bi bi-file-earmark-pdf"></i>
                <span>Cetak Surat Panggilan (SP)</span>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showViolationDetail(data) {
    document.getElementById('vStudentName').textContent = data.student_name;
    document.getElementById('vStudentNisn').textContent = data.student_nisn;
    document.getElementById('vClassroom').textContent = 'Kelas ' + data.classroom;
    document.getElementById('vPoints').textContent = '-' + data.points + ' Pt';
    document.getElementById('vDate').textContent = data.incident_date;
    document.getElementById('vLocation').textContent = data.location;
    document.getElementById('vRuleCode').textContent = data.rule_code;
    document.getElementById('vRuleName').textContent = data.rule_name;
    document.getElementById('vDescription').textContent = data.description;
    document.getElementById('vActionTaken').textContent = data.action_taken;
    document.getElementById('vStatusText').textContent = data.status.toUpperCase();
    document.getElementById('vApprover').textContent = data.approver;
    document.getElementById('vApprovedAt').textContent = data.approved_at;
    document.getElementById('vApprovalNotes').textContent = data.approval_notes;
    document.getElementById('vSpBtn').href = data.sp_url;

    // Foto bukti
    const photoSection = document.getElementById('vPhotoSection');
    const photoImg = document.getElementById('vPhotoImg');
    if (data.photo_url) {
        photoImg.src = data.photo_url;
        photoSection.classList.remove('hidden');
    } else {
        photoSection.classList.add('hidden');
    }

    document.getElementById('violationDetailModal').classList.remove('hidden');
}

function closeViolationModal() {
    document.getElementById('violationDetailModal').classList.add('hidden');
}

document.getElementById('violationDetailModal').addEventListener('click', function(e) {
    if (e.target === this) closeViolationModal();
});
</script>
@endpush
@endsection
