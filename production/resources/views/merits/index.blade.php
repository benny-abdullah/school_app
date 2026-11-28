@extends('layouts.app')

@section('title', 'Direktori Prestasi Siswa & Apresiasi Karakter - SDN Kebonagung')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold mb-2">
                <i class="bi bi-trophy-fill"></i> Bank Prestasi & Apresiasi Karakter
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Direktori Prestasi Peserta Didik</h1>
            <p class="text-xs text-slate-500 mt-1">
                @if(Auth::user()->isGuru())
                    Menampilkan rekam jejak prestasi kejuaraan & budi pekerti ananda kelas binaan <strong class="text-slate-800">Kelas {{ Auth::user()->homeroomClassroom?->code ?? 'Binaan' }}</strong>.
                @else
                    Pencatatan portofolio prestasi akademik, non-akademik, kepramukaan, dan keteladanan siswa se-SDN Kebonagung.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('merits.export.excel', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-emerald-200 text-emerald-700 hover:bg-emerald-50">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600"></i>
                <span>Unduh Excel</span>
            </a>
            <a href="{{ route('merits.export.pdf', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh PDF</span>
            </a>
            @if(Auth::user()->isAdmin() || Auth::user()->isOperator())
                <a href="{{ route('merits.create') }}" class="btn-primary px-4 py-2 text-xs flex items-center gap-2 shadow-xs cursor-pointer">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Catat Prestasi Baru</span>
                </a>
            @endif
        </div>
    </div>

    <!-- 4 Kartu KPI Statistik Prestasi -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Capaian</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Penghargaan Tercatat</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Menunggu Pengesahan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-500">{{ $stats['pending'] }}</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Perlu Review Kepsek</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Disahkan Resmi</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Masuk ke Buku Saku</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Poin Disalurkan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-purple-600">+{{ $stats['points'] }}</div>
            <p class="text-[11px] text-purple-600 font-semibold mt-0.5">Merit Points Aktif</p>
        </div>
    </div>

    <!-- Toolbar Filter Cerdas -->
    <div class="card p-4">
        <form method="GET" action="{{ route('merits.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Filter Kategori -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kategori Prestasi</label>
                <select name="category" class="form-select text-xs py-1.5 w-full">
                    <option value="all" {{ $selectedCategory === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="akademik" {{ $selectedCategory === 'akademik' ? 'selected' : '' }}>Akademik & Sains</option>
                    <option value="non_akademik" {{ $selectedCategory === 'non_akademik' ? 'selected' : '' }}>Olahraga & Seni</option>
                    <option value="karakter_teladan" {{ $selectedCategory === 'karakter_teladan' ? 'selected' : '' }}>Karakter & Budi Pekerti</option>
                    <option value="kepramukaan_keagamaan" {{ $selectedCategory === 'kepramukaan_keagamaan' ? 'selected' : '' }}>Pramuka & Keagamaan</option>
                </select>
            </div>

            <!-- Filter Tingkat -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Tingkat Kejuaraan</label>
                <select name="level" class="form-select text-xs py-1.5 w-full">
                    <option value="all" {{ $selectedLevel === 'all' ? 'selected' : '' }}>Semua Tingkat</option>
                    <option value="sekolah" {{ $selectedLevel === 'sekolah' ? 'selected' : '' }}>Tingkat Sekolah</option>
                    <option value="kecamatan" {{ $selectedLevel === 'kecamatan' ? 'selected' : '' }}>Tingkat Kecamatan</option>
                    <option value="kota" {{ $selectedLevel === 'kota' ? 'selected' : '' }}>Kota Pasuruan</option>
                    <option value="provinsi" {{ $selectedLevel === 'provinsi' ? 'selected' : '' }}>Jawa Timur</option>
                    <option value="nasional" {{ $selectedLevel === 'nasional' ? 'selected' : '' }}>Nasional</option>
                </select>
            </div>

            <!-- Filter Status Approval -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Status Pengesahan</label>
                <select name="status" class="form-select text-xs py-1.5 w-full">
                    <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Menunggu Review</option>
                    <option value="approved" {{ $selectedStatus === 'approved' ? 'selected' : '' }}>Disahkan Resmi</option>
                    <option value="rejected" {{ $selectedStatus === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- Filter Rombel (Hanya untuk Admin & Operator) -->
            @if(!Auth::user()->isGuru())
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Rombel Kelas</label>
                    <select name="classroom_id" class="form-select text-xs py-1.5 w-full">
                        <option value="all" {{ $selectedClassroom === 'all' ? 'selected' : '' }}>Semua Rombel (1A - 6E)</option>
                        @foreach($classrooms as $cls)
                            <option value="{{ $cls->id }}" {{ $selectedClassroom == $cls->id ? 'selected' : '' }}>
                                Kelas {{ $cls->code }} ({{ $cls->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @else
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Rombel Binaan</label>
                    <input type="text" readonly value="Kelas {{ Auth::user()->homeroomClassroom?->code ?? '-' }}" class="form-input text-xs py-1.5 bg-slate-50 text-slate-600 font-bold">
                </div>
            @endif

            <!-- Pencarian Teks & Submit -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Cari Siswa / Prestasi</label>
                <div class="flex items-center gap-1.5">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Nama siswa / kejuaraan..." class="form-input text-xs py-1.5 flex-1">
                    <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($selectedCategory !== 'all' || $selectedLevel !== 'all' || $selectedStatus !== 'all' || $selectedClassroom !== 'all' || $search)
                        <a href="{{ route('merits.index') }}" class="px-2 py-1.5 bg-slate-100 text-slate-600 rounded-xl text-xs hover:bg-slate-200 transition" title="Reset Filter">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Prestasi Siswa -->
    <div class="card overflow-hidden">
        <div class="card-header flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar Prestasi & Apresiasi Karakter</h2>
                <p class="text-xs text-slate-500">Rekam jejak penghargaan resmi yang disahkan sekolah</p>
            </div>
            <span class="text-xs font-mono font-bold text-slate-500">
                Menampilkan {{ $merits->count() }} dari {{ $merits->total() }} data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-center w-12">No</th>
                        <th>Identitas Siswa</th>
                        <th>Capaian Prestasi & Penyelenggara</th>
                        <th class="text-center">Kategori & Tingkat</th>
                        <th class="text-center">Poin Reward</th>
                        <th class="text-center">Foto Piagam</th>
                        <th class="text-center">Status Pengesahan</th>
                        <th class="text-center">Aksi / Verifikator</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($merits as $idx => $m)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="text-center text-slate-400 font-mono text-xs">{{ $merits->firstItem() + $idx }}</td>
                            <td>
                                <div class="font-bold text-slate-900">{{ $m->student?->name ?? '-' }}</div>
                                <div class="text-[11px] font-mono text-slate-500">
                                    NISN: {{ $m->student?->nisn ?? '-' }} &bull; <span class="font-bold text-rose-600">Kelas {{ $m->student?->classroom?->code ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="font-extrabold text-slate-900">{{ $m->title }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    {{ $m->organizer ? 'Oleh: ' . $m->organizer : 'Tingkat ' . ucfirst($m->level) }} &bull; 
                                    <span class="text-slate-400">{{ \Carbon\Carbon::parse($m->award_date)->translatedFormat('d M Y') }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border inline-block mb-1 {{ $m->category_badge['class'] }}">
                                    <i class="bi {{ $m->category_badge['icon'] }}"></i> {{ $m->category_badge['label'] }}
                                </span>
                                <div>
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-semibold border {{ $m->level_badge['class'] }}">
                                        {{ $m->level_badge['label'] }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="px-2.5 py-1 rounded-xl bg-purple-50 text-purple-700 font-extrabold text-xs border border-purple-200">
                                    +{{ $m->points_reward }} Poin
                                </span>
                            </td>
                            <td class="text-center">
                                @if($m->certificate_photo)
                                    <a href="{{ asset('storage/' . $m->certificate_photo) }}" target="_blank" 
                                       class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 transition shadow-2xs"
                                       title="Buka Foto Piagam Asli">
                                        <i class="bi bi-image"></i>
                                        <span>Lihat</span>
                                    </a>
                                @else
                                    <span class="text-slate-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $m->status_badge['class'] }}">
                                    <i class="bi {{ $m->status_badge['icon'] }}"></i> {{ $m->status_badge['label'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Aksi Approval Kepala Sekolah (Admin) -->
                                    @if(Auth::user()->isAdmin() && $m->approval_status === 'pending')
                                        <form method="POST" action="{{ route('merits.approve', $m->id) }}" onsubmit="return confirm('Sahkan resmi prestasi ananda {{ $m->student?->name }} (+{{ $m->points_reward }} Poin)?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg shadow-2xs transition" title="Sahkan Prestasi">
                                                <i class="bi bi-check-lg"></i> Sahkan
                                            </button>
                                        </form>

                                        <button type="button" onclick="openRejectModal({{ $m->id }}, '{{ $m->title }}')" class="px-2 py-1 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 font-bold text-xs rounded-lg transition" title="Tolak">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    @elseif($m->approval_status === 'approved')
                                        <div class="text-[11px] font-bold text-emerald-700">
                                            {{ $m->approver?->name ?? 'Kepala Sekolah' }}
                                        </div>
                                    @endif

                                    <!-- Tombol Detail / Show -->
                                    <a href="{{ route('merits.show', $m->id) }}" class="p-1 text-slate-400 hover:text-slate-700 transition" title="Detail Prestasi">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- Tombol Edit & Hapus (Hanya Admin & Operator) -->
                                    @if(Auth::user()->isAdmin() || Auth::user()->isOperator())
                                        <a href="{{ route('merits.edit', $m->id) }}" class="p-1 text-blue-500 hover:text-blue-700 transition" title="Edit Data">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form method="POST" action="{{ route('merits.destroy', $m->id) }}" onsubmit="return confirm('Hapus rekaman prestasi {{ $m->title }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-rose-500 hover:text-rose-700 transition cursor-pointer" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-slate-400">
                                <i class="bi bi-trophy text-4xl block mb-2 text-slate-300"></i>
                                Belum ada rekaman prestasi siswa yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($merits->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $merits->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tolak Usulan Prestasi (Khusus Admin) -->
@if(Auth::user()->isAdmin())
    <div id="rejectModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-900">Tolak Usulan Prestasi Siswa</h3>
                <button type="button" onclick="closeRejectModal()" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
            </div>
            <form id="rejectForm" method="POST" action="" class="space-y-4">
                @csrf
                <p class="text-xs text-slate-600">Berikan catatan alasan mengapa usulan prestasi <strong id="rejectTitle" class="text-slate-900"></strong> belum dapat disahkan:</p>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Penolakan <span class="text-rose-600">*</span></label>
                    <textarea name="notes" rows="3" required placeholder="Contoh: Dokumen sertifikat tidak terbaca jelas atau kejuaraan belum terakreditasi resmi..." class="form-input text-xs w-full"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeRejectModal()" class="btn-secondary px-3 py-1.5 text-xs">Batal</button>
                    <button type="submit" class="px-4 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-xs">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openRejectModal(id, title) {
            document.getElementById('rejectForm').action = '/merits/' + id + '/reject';
            document.getElementById('rejectTitle').textContent = title;
            document.getElementById('rejectModal').classList.remove('hidden');
        }
        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
        }
    </script>
@endif
@endsection
