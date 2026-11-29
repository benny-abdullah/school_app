@extends('layouts.app')

@section('title', 'Verifikasi & Pengesahan Kinerja GTK - SDN Kebonagung')

@section('content')
<div class="space-y-6" x-data="{ 
    selectedIds: [], 
    selectAll: false,
    lightboxOpen: false, 
    lightboxImg: '', 
    lightboxTitle: '',
    rejectModalOpen: false,
    rejectActionUrl: '',
    rejectTeacherName: '',
    approveModalOpen: false,
    approveActionUrl: '',
    approveTeacherName: '',
    approveTitle: '',

    toggleSelectAll(event) {
        if (event.target.checked) {
            this.selectedIds = Array.from(document.querySelectorAll('.pending-checkbox')).map(cb => cb.value);
        } else {
            this.selectedIds = [];
        }
    }
}">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 border border-rose-200 text-rose-700">
                    <i class="bi bi-shield-check"></i> Wewenang Kepala Sekolah
                </span>
                <span class="text-xs text-slate-400">&bull; Approval Tunggal E-Kinerja</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Verifikasi & Pengesahan Kinerja GTK</h1>
            <p class="text-xs text-slate-500 mt-1">
                Telaah laporan harian, periksa bukti foto selfie kegiatan, dan sahkan kinerja resmi dewan guru & pegawai.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('performance-categories.index') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 border-slate-200 hover:bg-slate-50 text-slate-700">
                <i class="bi bi-tags-fill text-indigo-600"></i>
                <span>Master Kategori</span>
            </a>
            <a href="{{ route('performances.export.pdf', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 border-slate-200 hover:bg-slate-50 text-slate-700" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Cetak Rekap PDF</span>
            </a>
            <a href="{{ route('performances.export.excel', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 border-slate-200 hover:bg-slate-50 text-slate-700">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600"></i>
                <span>Ekspor Excel</span>
            </a>
        </div>
    </div>

    <!-- 4 KPI Statistik Verifikasi -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Usulan Masuk</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Seluruh GTK Bulan Ini</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Menunggu Pengesahan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-500">{{ $stats['pending'] }}</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Memerlukan Aksi Kepsek</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Disahkan Resmi</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">{{ $stats['approved_hours'] }} Jam Kerja Sah</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Perlu Perbaikan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-rose-600">{{ $stats['rejected'] }}</div>
            <p class="text-[11px] text-rose-600 font-semibold mt-0.5">Ditolak / Dikembalikan</p>
        </div>
    </div>

    <!-- Filter Multi-Kriteria -->
    <div class="card p-4">
        <form method="GET" action="{{ route('admin.performances.verification') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Periode Bulan</label>
                <input type="month" name="month" value="{{ $filters['month'] }}" class="form-input text-xs py-1.5 w-full" onchange="this.form.submit()">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Pilih Guru / Pegawai</label>
                <select name="user_id" class="form-select text-xs py-1.5 w-full" onchange="this.form.submit()">
                    <option value="all">Semua Guru & Pegawai</option>
                    @foreach($teachers as $tch)
                        <option value="{{ $tch->id }}" {{ $filters['user_id'] == $tch->id ? 'selected' : '' }}>
                            {{ $tch->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kategori Kegiatan</label>
                <select name="category_id" class="form-select text-xs py-1.5 w-full" onchange="this.form.submit()">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $filters['category_id'] == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Status Pengesahan</label>
                <select name="status" class="form-select text-xs py-1.5 w-full" onchange="this.form.submit()">
                    <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ $filters['status'] === 'pending' ? 'selected' : '' }}>1. Menunggu Pengesahan</option>
                    <option value="approved" {{ $filters['status'] === 'approved' ? 'selected' : '' }}>2. Disahkan Resmi</option>
                    <option value="rejected" {{ $filters['status'] === 'rejected' ? 'selected' : '' }}>3. Ditolak / Revisi</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Cari Nama / Uraian</label>
                <div class="flex gap-1.5">
                    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Kata kunci..." class="form-input text-xs py-1.5 w-full">
                    <button type="submit" class="btn-secondary px-3 py-1.5 text-xs">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($filters['search'] || $filters['user_id'] !== 'all' || $filters['category_id'] !== 'all' || $filters['status'] !== 'all')
                        <a href="{{ route('admin.performances.verification') }}" class="btn-secondary px-2.5 py-1.5 text-xs text-rose-600" title="Reset">
                            <i class="bi bi-x"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tombol Setujui Massal (Bulk Approve) -->
    <div x-show="selectedIds.length > 0" x-cloak class="p-3 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-between">
        <div class="flex items-center gap-2 text-xs text-emerald-800 font-bold">
            <i class="bi bi-check-all text-lg text-emerald-600"></i>
            <span><strong x-text="selectedIds.length"></strong> laporan kinerja terpilih untuk disahkan massal</span>
        </div>

        <form method="POST" action="{{ route('admin.performances.bulk-approve') }}" onsubmit="return confirm('Sahkan seluruh laporan kinerja terpilih sekaligus?');">
            @csrf
            <template x-for="id in selectedIds" :key="id">
                <input type="hidden" name="ids[]" :value="id">
            </template>
            <button type="submit" class="btn-primary bg-emerald-600 hover:bg-emerald-700 px-4 py-1.5 text-xs flex items-center gap-1.5 shadow-xs cursor-pointer">
                <i class="bi bi-check-circle-fill"></i>
                <span>Sahkan Semua Terpilih</span>
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Laporan Kinerja GTK -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-3 w-10 text-center">
                            <input type="checkbox" @change="toggleSelectAll($event)" class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500 border-slate-300 cursor-pointer">
                        </th>
                        <th class="py-3 px-3 w-12 text-center">No</th>
                        <th class="py-3 px-4 w-48">Guru / Pegawai</th>
                        <th class="py-3 px-3 w-32">Waktu & Durasi</th>
                        <th class="py-3 px-4">Judul & Uraian Kegiatan</th>
                        <th class="py-3 px-3 text-center w-24">Bukti Foto</th>
                        <th class="py-3 px-3 text-center w-32">Status</th>
                        <th class="py-3 px-4 text-center w-36">Aksi Pengesahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($performances as $idx => $perf)
                        <tr class="hover:bg-slate-50/50 transition-colors {{ $perf->status === 'pending' ? 'bg-amber-50/20' : '' }}">
                            <!-- Checkbox -->
                            <td class="py-3 px-3 text-center">
                                @if($perf->status === 'pending')
                                    <input type="checkbox" value="{{ $perf->id }}" x-model="selectedIds" class="pending-checkbox w-4 h-4 rounded text-rose-600 focus:ring-rose-500 border-slate-300 cursor-pointer">
                                @else
                                    <i class="bi bi-dash text-slate-300"></i>
                                @endif
                            </td>

                            <!-- No -->
                            <td class="py-3 px-3 text-center font-bold text-slate-400">
                                {{ $performances->firstItem() + $idx }}
                            </td>

                            <!-- Guru / Pegawai -->
                            <td class="py-3 px-4">
                                <div class="font-extrabold text-slate-900">{{ $perf->user->name }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $perf->user->nip_nuptk ?? '-' }}</div>
                                @if($perf->user->homeroomClassroom)
                                    <span class="inline-block mt-0.5 text-[10px] font-bold text-indigo-700 bg-indigo-50 px-1.5 py-0.2 rounded border border-indigo-100">
                                        Wali {{ $perf->user->homeroomClassroom->code }}
                                    </span>
                                @endif
                            </td>

                            <!-- Waktu & Durasi -->
                            <td class="py-3 px-3">
                                <div class="font-bold text-slate-800">{{ $perf->activity_date->translatedFormat('d M Y') }}</div>
                                <div class="text-[11px] font-mono text-indigo-600">
                                    {{ substr($perf->start_time, 0, 5) }} - {{ substr($perf->end_time, 0, 5) }}
                                </div>
                                <span class="text-[10px] text-slate-400 font-semibold block">
                                    {{ $perf->duration_minutes }} Menit
                                </span>
                            </td>

                            <!-- Judul & Uraian -->
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        {{ $perf->category?->name ?? 'Kegiatan Dinas' }}
                                    </span>
                                    @if($perf->location_tag)
                                        <span class="text-[10px] text-slate-400 flex items-center gap-0.5">
                                            <i class="bi bi-geo-alt-fill text-rose-500"></i> {{ $perf->location_tag }}
                                        </span>
                                    @endif
                                </div>
                                <div class="font-extrabold text-slate-900 text-sm leading-snug">{{ $perf->title }}</div>
                                <p class="text-[11px] text-slate-600 line-clamp-2 mt-0.5 leading-relaxed">{{ $perf->description }}</p>

                                @if($perf->approval_notes)
                                    <div class="mt-1.5 p-2 rounded-lg text-[11px] {{ $perf->status === 'rejected' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-50 text-slate-600 border border-slate-200' }}">
                                        <strong>Catatan Kepsek:</strong> {{ $perf->approval_notes }}
                                    </div>
                                @endif
                            </td>

                            <!-- Bukti Foto / Selfie Thumbnail -->
                            <td class="py-3 px-3 text-center">
                                <div class="relative w-14 h-14 mx-auto rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shadow-2xs group cursor-pointer"
                                     @click="lightboxImg = '{{ $perf->photo_url }}'; lightboxTitle = '{{ addslashes($perf->user->name . ' - ' . $perf->title) }}'; lightboxOpen = true" title="Klik untuk memperbesar bukti foto">
                                    <img src="{{ $perf->photo_url }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-200">
                                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs">
                                        <i class="bi bi-zoom-in"></i>
                                    </div>
                                </div>
                                <span class="text-[9px] font-bold text-slate-400 block mt-1">
                                    {{ $perf->capture_method === 'camera_selfie' ? 'Selfie' : 'Upload' }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="py-3 px-3 text-center">
                                @if($perf->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 border border-amber-200 text-amber-700 animate-pulse">
                                        <i class="bi bi-hourglass-split"></i> Menunggu
                                    </span>
                                @elseif($perf->status === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 border border-emerald-200 text-emerald-700">
                                        <i class="bi bi-check-circle-fill"></i> Disahkan
                                    </span>
                                @elseif($perf->status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-rose-50 border border-rose-200 text-rose-700">
                                        <i class="bi bi-x-circle-fill"></i> Ditolak
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Pengesahan Kepala Sekolah -->
                            <td class="py-3 px-4 text-center">
                                <div class="inline-flex items-center gap-1">
                                    @if($perf->status === 'pending')
                                        <!-- Tombol Setujui Cepat -->
                                        <button type="button" @click="
                                            approveActionUrl = '{{ route('admin.performances.approve', $perf) }}';
                                            approveTeacherName = '{{ addslashes($perf->user->name) }}';
                                            approveTitle = '{{ addslashes($perf->title) }}';
                                            approveModalOpen = true;
                                        " class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Sahkan laporan kinerja ini">
                                            <i class="bi bi-check-circle-fill text-base"></i>
                                        </button>

                                        <!-- Tombol Tolak / Minta Revisi -->
                                        <button type="button" @click="
                                            rejectActionUrl = '{{ route('admin.performances.reject', $perf) }}';
                                            rejectTeacherName = '{{ addslashes($perf->user->name) }}';
                                            rejectModalOpen = true;
                                        " class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Tolak & Minta Perbaikan">
                                            <i class="bi bi-x-circle-fill text-base"></i>
                                        </button>
                                    @endif

                                    <a href="{{ route('performances.show', $perf) }}" class="p-1.5 text-slate-500 hover:bg-slate-100 rounded-lg transition" title="Lihat rincian lengkap">
                                        <i class="bi bi-eye text-base"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <i class="bi bi-clipboard-x text-4xl"></i>
                                <p class="text-xs font-semibold mt-2">Tidak ada laporan kinerja yang sesuai kriteria filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($performances->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $performances->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Setujui Laporan (Approve) -->
    <div x-show="approveModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200" @click.away="approveModalOpen = false">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2 mb-2">
                <i class="bi bi-check-circle-fill text-emerald-600"></i> Pengesahan Laporan Kinerja
            </h3>
            <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                Anda akan mengesahkan laporan kinerja dari <strong x-text="approveTeacherName"></strong>: <span class="italic text-slate-700" x-text="approveTitle"></span>
            </p>

            <form :action="approveActionUrl" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Apresiasi / Pengesahan (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Contoh: Kinerja terverifikasi sangat baik dan relevan." class="form-textarea text-xs w-full"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="approveModalOpen = false" class="btn-secondary px-4 py-2 text-xs">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary bg-emerald-600 hover:bg-emerald-700 px-4 py-2 text-xs flex items-center gap-1.5 cursor-pointer">
                        <i class="bi bi-check-circle-fill"></i> Sahkan Resmi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tolak Laporan (Reject) -->
    <div x-show="rejectModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200" @click.away="rejectModalOpen = false">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2 mb-2">
                <i class="bi bi-exclamation-triangle-fill text-rose-600"></i> Penolakan / Permintaan Revisi
            </h3>
            <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                Sampaikan catatan perbaikan kepada <strong x-text="rejectTeacherName"></strong> agar dapat diperbaiki:
            </p>

            <form :action="rejectActionUrl" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Penolakan / Instruksi Revisi <span class="text-rose-500">*</span></label>
                    <textarea name="notes" rows="3" required placeholder="Contoh: Foto selfie tidak tampak jelas di lokasi, mohon unggah foto bukti kegiatan yang memadai..." class="form-textarea text-xs w-full"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="rejectModalOpen = false" class="btn-secondary px-4 py-2 text-xs">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary bg-rose-600 hover:bg-rose-700 px-4 py-2 text-xs flex items-center gap-1.5 cursor-pointer">
                        <i class="bi bi-send-x-fill"></i> Kirim Catatan Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Lightbox Pembesar Foto Bukti -->
    <div x-show="lightboxOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-xs" @keydown.escape.window="lightboxOpen = false">
        <div class="relative max-w-2xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl p-4 space-y-3" @click.away="lightboxOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h4 class="text-xs font-bold text-slate-800" x-text="lightboxTitle"></h4>
                <button type="button" @click="lightboxOpen = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <i class="bi bi-x-lg text-lg"></i>
                </button>
            </div>
            <div class="max-h-[75vh] overflow-hidden rounded-xl bg-slate-900 flex items-center justify-center">
                <img :src="lightboxImg" class="max-h-[75vh] w-auto object-contain mx-auto">
            </div>
        </div>
    </div>
</div>
@endsection
