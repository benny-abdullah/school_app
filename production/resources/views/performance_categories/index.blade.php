@extends('layouts.app')

@section('title', 'Master Kategori Kegiatan Kedinasan GTK - SDN Kebonagung')

@section('content')
<div class="space-y-6" x-data="{ 
    addModalOpen: false, 
    editModalOpen: false, 
    editItem: { id: '', code: '', name: '', description: '', sort_order: 1, is_active: true } 
}">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 border border-rose-200 text-rose-700">
                    <i class="bi bi-tag-fill"></i> Master Kepegawaian GTK
                </span>
                <span class="text-xs text-slate-400">&bull; Admin & Operator</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kategori Kegiatan Kedinasan GTK</h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola master jenis aktivitas, pembelajaran, dan tugas dinas guru & pegawai SDN Kebonagung.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="addModalOpen = true" class="btn-primary px-4 py-2 text-xs flex items-center gap-1.5 shadow-xs cursor-pointer">
                <i class="bi bi-plus-circle font-bold"></i>
                <span>Tambah Kategori Baru</span>
            </button>
            <a href="{{ route('admin.performances.verification') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 border-slate-200 hover:bg-slate-50">
                <i class="bi bi-clipboard-check text-rose-600"></i>
                <span>Verifikasi Kinerja</span>
            </a>
        </div>
    </div>

    <!-- 3 KPI Statistik Kategori -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Kategori</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Jenis Kegiatan Terdaftar</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Kategori Aktif</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['active'] }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Tampil di Form Input Guru</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Kategori Nonaktif</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-400">{{ $stats['inactive'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Diarsipkan / Ditutup</p>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="card p-4">
        <form method="GET" action="{{ route('performance-categories.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama kategori, kode, atau deskripsi..." class="form-input text-xs pl-9 py-2 w-full">
                </div>
            </div>

            <div class="w-full sm:w-48">
                <select name="status" class="form-select text-xs py-2 w-full" onchange="this.form.submit()">
                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Hanya Aktif</option>
                    <option value="inactive" {{ $statusFilter === 'inactive' ? 'selected' : '' }}>Hanya Nonaktif</option>
                </select>
            </div>

            <button type="submit" class="btn-secondary px-4 py-2 text-xs">
                Terapkan
            </button>
            @if($search || $statusFilter !== 'all')
                <a href="{{ route('performance-categories.index') }}" class="btn-secondary px-3 py-2 text-xs text-rose-600" title="Reset">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Master Kategori -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4 w-12 text-center">Urutan</th>
                        <th class="py-3 px-4 w-32">Kode</th>
                        <th class="py-3 px-4">Nama Kategori & Uraian</th>
                        <th class="py-3 px-4 text-center w-28">Penggunaan</th>
                        <th class="py-3 px-4 text-center w-28">Status</th>
                        <th class="py-3 px-4 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-4 text-center font-bold text-slate-400">
                                #{{ $cat->sort_order }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono font-bold text-xs bg-slate-100 text-slate-800 px-2 py-0.5 rounded border border-slate-200">
                                    {{ $cat->code }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-extrabold text-slate-900 text-sm">{{ $cat->name }}</div>
                                @if($cat->description)
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">{{ $cat->description }}</p>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $cat->performances_count > 0 ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-50 text-slate-400' }}">
                                    {{ $cat->performances_count }} Jurnal
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <form method="POST" action="{{ route('performance-categories.toggle', $cat) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold cursor-pointer transition {{ $cat->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}" title="Klik untuk mengubah status aktif">
                                        <i class="bi {{ $cat->is_active ? 'bi-check-circle-fill text-emerald-600' : 'bi-dash-circle text-slate-400' }}"></i>
                                        <span>{{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" @click="
                                        editItem = {
                                            id: {{ $cat->id }},
                                            code: '{{ addslashes($cat->code) }}',
                                            name: '{{ addslashes($cat->name) }}',
                                            description: '{{ addslashes($cat->description ?? '') }}',
                                            sort_order: {{ $cat->sort_order }},
                                            is_active: {{ $cat->is_active ? 'true' : 'false' }}
                                        };
                                        editModalOpen = true;
                                    " class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="Edit Kategori">
                                        <i class="bi bi-pencil-square text-sm"></i>
                                    </button>

                                    <form method="POST" action="{{ route('performance-categories.destroy', $cat) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori \'{{ $cat->name }}\'?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Kategori">
                                            <i class="bi bi-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i class="bi bi-tags text-4xl"></i>
                                <p class="text-xs font-semibold mt-2">Belum ada kategori kegiatan yang terdaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Kategori Baru -->
    <div x-show="addModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs" @keydown.escape.window="addModalOpen = false">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200" @click.away="addModalOpen = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-tag-fill text-rose-600"></i> Tambah Kategori Kegiatan GTK
                </h3>
                <button type="button" @click="addModalOpen = false" class="text-slate-400 hover:text-slate-600">
                    <i class="bi bi-x-lg text-lg"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('performance-categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Unik Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" required placeholder="Contoh: TM-KELAS, DIKLAT, PIKET" class="form-input text-xs w-full uppercase font-mono">
                    <p class="text-[11px] text-slate-400 mt-1">Gunakan huruf kapital dan tanda hubung (-) tanpa spasi.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kategori Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: Pembelajaran Tatap Muka di Kelas" class="form-input text-xs w-full">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Ruang Lingkup</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan jenis aktivitas yang masuk dalam kategori ini..." class="form-textarea text-xs w-full"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampilan</label>
                        <input type="number" name="sort_order" value="1" min="1" class="form-input text-xs w-full">
                    </div>
                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700 select-none">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500 border-slate-300">
                            <span>Status Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="addModalOpen = false" class="btn-secondary px-4 py-2 text-xs">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary px-4 py-2 text-xs flex items-center gap-1.5 cursor-pointer">
                        <i class="bi bi-save"></i> Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs" @keydown.escape.window="editModalOpen = false">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200" @click.away="editModalOpen = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-pencil-square text-indigo-600"></i> Edit Kategori Kegiatan GTK
                </h3>
                <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600">
                    <i class="bi bi-x-lg text-lg"></i>
                </button>
            </div>

            <form :action="'{{ url('operator/performance-categories') }}/' + editItem.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Unik Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" x-model="editItem.code" required class="form-input text-xs w-full uppercase font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kategori Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" x-model="editItem.name" required class="form-input text-xs w-full">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Ruang Lingkup</label>
                    <textarea name="description" x-model="editItem.description" rows="3" class="form-textarea text-xs w-full"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampilan</label>
                        <input type="number" name="sort_order" x-model="editItem.sort_order" min="1" class="form-input text-xs w-full">
                    </div>
                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700 select-none">
                            <input type="checkbox" name="is_active" value="1" :checked="editItem.is_active" class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500 border-slate-300">
                            <span>Status Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModalOpen = false" class="btn-secondary px-4 py-2 text-xs">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary px-4 py-2 text-xs flex items-center gap-1.5 cursor-pointer">
                        <i class="bi bi-save"></i> Perbarui Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
