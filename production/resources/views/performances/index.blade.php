@extends('layouts.app')

@section('title', 'Jurnal Kinerja Saya - SDN Kebonagung')

@section('content')
<div class="space-y-6" x-data="{ lightboxOpen: false, lightboxImg: '', lightboxTitle: '' }">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 border border-rose-200 text-rose-700">
                    <i class="bi bi-journal-bookmark-fill"></i> Jurnal Kinerja Pribadi
                </span>
                <span class="text-xs text-slate-400">&bull; {{ Auth::user()->name }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Riwayat Aktivitas & E-Kinerja</h1>
            <p class="text-xs text-slate-500 mt-1">
                Catatan harian aktivitas kedinasan, jam kerja, bukti foto selfie, dan status pengesahan Kepala Sekolah.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('performances.create') }}" class="btn-primary px-4 py-2 text-xs flex items-center gap-1.5 shadow-xs cursor-pointer">
                <i class="bi bi-plus-circle font-bold"></i>
                <span>Input Kinerja Baru</span>
            </a>
            <a href="{{ route('performances.export.pdf', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 border-slate-200 hover:bg-slate-50 text-slate-700" target="_blank" title="Unduh format PDF kop resmi">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('performances.export.excel', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 border-slate-200 hover:bg-slate-50 text-slate-700" title="Unduh format spreadsheet .xlsx">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600"></i>
                <span>Unduh Excel</span>
            </a>
        </div>
    </div>

    <!-- 4 KPI Statistik Kinerja Pribadi -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Aktivitas</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Bulan Ini</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Jam Kerja Disahkan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-indigo-600">{{ $stats['approved_hours'] }} Jam</div>
            <p class="text-[11px] text-indigo-600 font-semibold mt-0.5">Disetujui Kepala Sekolah</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Menunggu Pengesahan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-500">{{ $stats['pending'] }}</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Dalam Antrean Verifikasi</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Perlu Perbaikan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-rose-600">{{ $stats['rejected'] }}</div>
            <p class="text-[11px] text-rose-600 font-semibold mt-0.5">Ditolak / Perlu Revisi</p>
        </div>
    </div>

    <!-- Filter Multi-Kriteria -->
    <div class="card p-4">
        <form method="GET" action="{{ route('performances.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Periode Bulan</label>
                <input type="month" name="month" value="{{ $filters['month'] }}" class="form-input text-xs py-1.5 w-full" onchange="this.form.submit()">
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
                    <option value="pending" {{ $filters['status'] === 'pending' ? 'selected' : '' }}>Menunggu Pengesahan</option>
                    <option value="approved" {{ $filters['status'] === 'approved' ? 'selected' : '' }}>Disahkan Resmi</option>
                    <option value="rejected" {{ $filters['status'] === 'rejected' ? 'selected' : '' }}>Perlu Perbaikan</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Cari Kata Kunci</label>
                <div class="flex gap-1.5">
                    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Judul / uraian kegiatan..." class="form-input text-xs py-1.5 w-full">
                    <button type="submit" class="btn-secondary px-3 py-1.5 text-xs">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($filters['search'] || $filters['category_id'] !== 'all' || $filters['status'] !== 'all')
                        <a href="{{ route('performances.index') }}" class="btn-secondary px-2.5 py-1.5 text-xs text-rose-600" title="Reset">
                            <i class="bi bi-x"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Daftar Kartu Jurnal Kinerja -->
    <div class="space-y-4">
        @forelse($performances as $perf)
            <div class="card p-5 hover:shadow-md transition-shadow duration-200 border border-slate-200">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <!-- Sisi Kiri: Foto Bukti Thumbnail & Info Kegiatan -->
                    <div class="flex items-start gap-4 flex-1">
                        <!-- Thumbnail Foto Bukti -->
                        <div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-slate-100 shrink-0 border border-slate-200 shadow-2xs group cursor-pointer"
                             @click="lightboxImg = '{{ $perf->photo_url }}'; lightboxTitle = '{{ addslashes($perf->title) }}'; lightboxOpen = true">
                            <img src="{{ $perf->photo_url }}" alt="Bukti Foto" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                            <div class="absolute inset-0 bg-slate-900/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                                <i class="bi bi-zoom-in text-base"></i>
                            </div>
                            <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-slate-900/70 text-white">
                                {{ $perf->capture_method === 'camera_selfie' ? 'Selfie' : 'Upload' }}
                            </span>
                        </div>

                        <!-- Uraian Aktivitas -->
                        <div class="space-y-1.5 flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 border border-indigo-200 text-indigo-700">
                                    <i class="bi bi-tag-fill"></i> {{ $perf->category?->name ?? 'Kegiatan Dinas' }}
                                </span>
                                <span class="text-xs font-bold text-slate-700 flex items-center gap-1">
                                    <i class="bi bi-calendar3 text-slate-400"></i> {{ $perf->activity_date->translatedFormat('l, d F Y') }}
                                </span>
                                <span class="text-xs font-mono font-bold text-indigo-600 bg-slate-100 px-2 py-0.5 rounded">
                                    {{ substr($perf->start_time, 0, 5) }} - {{ substr($perf->end_time, 0, 5) }} WIB ({{ $perf->duration_minutes }} mnt)
                                </span>
                            </div>

                            <h3 class="text-base font-extrabold text-slate-900 tracking-tight leading-snug">
                                <a href="{{ route('performances.show', $perf) }}" class="hover:text-rose-600 transition">
                                    {{ $perf->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $perf->description }}
                            </p>

                            @if($perf->location_tag)
                                <div class="text-[11px] text-slate-400 flex items-center gap-1">
                                    <i class="bi bi-geo-alt-fill text-rose-500"></i> {{ $perf->location_tag }}
                                </div>
                            @endif

                            @if($perf->approval_notes)
                                <div class="p-2.5 rounded-xl text-xs {{ $perf->status === 'rejected' ? 'bg-rose-50 border border-rose-200 text-rose-700' : 'bg-slate-50 border border-slate-200 text-slate-600' }}">
                                    <strong class="block text-[11px] uppercase tracking-wider mb-0.5">Catatan Kepala Sekolah:</strong>
                                    {{ $perf->approval_notes }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Sisi Kanan: Status Approval & Tombol Aksi -->
                    <div class="flex flex-row md:flex-col items-center md:items-end justify-between w-full md:w-auto gap-3 pt-3 md:pt-0 border-t md:border-t-0 border-slate-100">
                        <!-- Status Badge -->
                        <div>
                            @if($perf->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-50 border border-amber-200 text-amber-700 animate-pulse">
                                    <i class="bi bi-hourglass-split"></i> Menunggu Pengesahan
                                </span>
                            @elseif($perf->status === 'approved')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 border border-emerald-200 text-emerald-700">
                                    <i class="bi bi-check-circle-fill"></i> Disahkan Kepsek
                                </span>
                            @elseif($perf->status === 'rejected')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-rose-50 border border-rose-200 text-rose-700">
                                    <i class="bi bi-exclamation-triangle-fill"></i> Perlu Perbaikan
                                </span>
                            @endif
                        </div>

                        <!-- Aksi: Detail, Edit, Hapus -->
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('performances.show', $perf) }}" class="btn-secondary px-3 py-1.5 text-xs flex items-center gap-1" title="Lihat rincian lengkap">
                                <i class="bi bi-eye"></i> Detail
                            </a>

                            @if($perf->status !== 'approved')
                                <a href="{{ route('performances.edit', $perf) }}" class="btn-secondary px-2.5 py-1.5 text-xs text-indigo-600 hover:bg-indigo-50" title="Edit laporan">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form method="POST" action="{{ route('performances.destroy', $perf) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan kinerja ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary px-2.5 py-1.5 text-xs text-rose-600 hover:bg-rose-50" title="Hapus laporan">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded cursor-not-allowed" title="Laporan sah terkunci demi integritas arsip">
                                    <i class="bi bi-lock-fill"></i> Terkunci
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-12 text-center text-slate-400">
                <i class="bi bi-journal-x text-5xl mb-2 block"></i>
                <h3 class="text-sm font-bold text-slate-700">Belum Ada Catatan Kinerja</h3>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                    Anda belum membuat laporan aktivitas pada periode ini. Klik tombol di bawah untuk mencatat kinerja kedinasan harian Anda.
                </p>
                <a href="{{ route('performances.create') }}" class="btn-primary px-4 py-2 text-xs inline-flex items-center gap-1.5 mt-4">
                    <i class="bi bi-plus-circle font-bold"></i> Input Kinerja Sekarang
                </a>
            </div>
        @endforelse

        @if($performances->hasPages())
            <div class="p-4">
                {{ $performances->links() }}
            </div>
        @endif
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
