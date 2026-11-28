@extends('layouts.app')

@section('title', 'Master Aturan Tata Tertib & Poin Kedisiplinan')

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-2">
                <i class="bi bi-shield-check"></i> Modul Supervisi Kesiswaan & Tatib
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Master Aturan Tata Tertib Sekolah</h1>
            <p class="text-xs text-slate-500 mt-1">
                Kamus klasifikasi pelanggaran kedisiplinan, bobot pengurangan poin, dan rekomendasi tindakan pembinaan peserta didik.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('violations.index') }}" class="btn-outline text-xs px-4 py-2 flex items-center gap-2">
                <i class="bi bi-journal-text text-slate-600"></i>
                <span>Pelanggaran Siswa</span>
            </a>
            <a href="{{ route('admin.discipline-rules.create') }}" class="btn-primary text-xs px-4 py-2 flex items-center gap-2 shadow-xs cursor-pointer">
                <i class="bi bi-plus-circle"></i>
                <span>Tambah Aturan Baru</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="card p-4.5">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Aturan Tatib</span>
            <div class="mt-2 text-2xl font-black text-slate-900">{{ $stats['total'] }} Aturan</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Berlaku untuk 791 Siswa</p>
        </div>
        <div class="card p-4.5">
            <span class="text-[11px] font-bold text-amber-700 uppercase">Kategori Ringan</span>
            <div class="mt-2 text-2xl font-black text-amber-900">{{ $stats['ringan'] }} Aturan</div>
            <p class="text-[10px] text-amber-600 mt-0.5">Pengurangan 5 - 10 Poin</p>
        </div>
        <div class="card p-4.5">
            <span class="text-[11px] font-bold text-orange-700 uppercase">Kategori Sedang</span>
            <div class="mt-2 text-2xl font-black text-orange-900">{{ $stats['sedang'] }} Aturan</div>
            <p class="text-[10px] text-orange-600 mt-0.5">Pengurangan 15 - 25 Poin</p>
        </div>
        <div class="card p-4.5">
            <span class="text-[11px] font-bold text-rose-700 uppercase">Kategori Berat</span>
            <div class="mt-2 text-2xl font-black text-rose-900">{{ $stats['berat'] }} Aturan</div>
            <p class="text-[10px] text-rose-600 mt-0.5">Pengurangan 35 - 50 Poin (SP)</p>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card p-4 border-slate-200">
        <form action="{{ route('admin.discipline-rules.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="relative flex-1 w-full">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode aturan atau nama pelanggaran..."
                    class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-hidden focus:border-rose-500 focus:bg-white transition">
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <select name="category" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 focus:outline-hidden focus:border-rose-500 transition">
                    <option value="all" {{ $category === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="ringan" {{ $category === 'ringan' ? 'selected' : '' }}>Pelanggaran Ringan</option>
                    <option value="sedang" {{ $category === 'sedang' ? 'selected' : '' }}>Pelanggaran Sedang</option>
                    <option value="berat" {{ $category === 'berat' ? 'selected' : '' }}>Pelanggaran Berat</option>
                </select>

                <button type="submit" class="btn-primary text-xs px-4 py-2 cursor-pointer shadow-xs">
                    <i class="bi bi-funnel-fill"></i> Terapkan
                </button>

                @if($search || $category !== 'all')
                    <a href="{{ route('admin.discipline-rules.index') }}" class="p-2 border border-slate-200 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-slate-50 transition" title="Reset Filter">
                        <i class="bi bi-x-circle text-base"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Master Aturan Tatib -->
    <div class="card overflow-hidden">
        <div class="card-header flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar Aturan Resmi Tata Tertib</h2>
                <p class="text-xs text-slate-500">Menampilkan {{ $rules->firstItem() ?? 0 }} - {{ $rules->lastItem() ?? 0 }} dari total {{ $rules->total() }} aturan</p>
            </div>
            <span class="text-xs font-semibold text-slate-500">
                Paginasi Halaman {{ $rules->currentPage() }} dari {{ $rules->lastPage() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-24">Kode</th>
                        <th class="w-28 text-center">Kategori</th>
                        <th>Pelanggaran / Tata Tertib</th>
                        <th class="text-center w-28">Poin Pengurang</th>
                        <th>Rekomendasi Tindakan Pembinaan</th>
                        <th class="text-center w-24">Status</th>
                        <th class="text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rules as $r)
                        <tr>
                            <td>
                                <span class="font-mono text-xs font-black text-slate-800 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                                    {{ $r->code }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full border {{ $r->category_badge }}">
                                    {{ $r->category }}
                                </span>
                            </td>
                            <td>
                                <div class="font-bold text-slate-900 text-xs">{{ $r->name }}</div>
                            </td>
                            <td class="text-center">
                                <span class="font-mono text-xs font-black text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-full">
                                    -{{ $r->points_deduction }} Pt
                                </span>
                            </td>
                            <td>
                                <div class="text-xs text-slate-600">
                                    {{ $r->recommended_action ?? '-' }}
                                </div>
                            </td>
                            <td class="text-center">
                                @if($r->is_active)
                                    <span class="status-badge status-active text-[10px]">
                                        <i class="bi bi-check-circle-fill"></i> Aktif
                                    </span>
                                @else
                                    <span class="status-badge status-cancelled text-[10px]">
                                        <i class="bi bi-slash-circle"></i> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Toggle Active Button -->
                                    <form action="{{ route('admin.discipline-rules.toggle', $r->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" title="{{ $r->is_active ? 'Nonaktifkan Aturan' : 'Aktifkan Aturan' }}"
                                            class="p-1.5 rounded-lg transition {{ $r->is_active ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            <i class="bi {{ $r->is_active ? 'bi-pause-fill' : 'bi-play-fill' }} text-sm"></i>
                                        </button>
                                    </form>

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.discipline-rules.edit', $r->id) }}" title="Edit Aturan"
                                        class="p-1.5 bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition text-slate-600">
                                        <i class="bi bi-pencil-square text-sm"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.discipline-rules.destroy', $r->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus aturan {{ $r->code }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Aturan" class="p-1.5 bg-slate-100 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition text-slate-600">
                                            <i class="bi bi-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-slate-400">
                                <i class="bi bi-shield-x text-3xl block mb-2 text-slate-300"></i>
                                Tidak ada aturan tata tertib yang sesuai kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rules->hasPages())
            <div class="card-footer p-4 border-t border-slate-100 flex items-center justify-between">
                {{ $rules->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
