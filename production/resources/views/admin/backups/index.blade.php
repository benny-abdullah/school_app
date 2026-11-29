@extends('layouts.app')

@section('title', 'Manajemen Snapshot Backup & Disaster Recovery (ISO 27001) - SDN Kebonagung')

@section('content')
<div x-data="{ 
    createModalOpen: false,
    restoreModalOpen: false,
    selectedBackup: null,
    confirmKeyword: '',
    openRestoreModal(backup) {
        this.selectedBackup = backup;
        this.confirmKeyword = '';
        this.restoreModalOpen = true;
    }
}" class="space-y-6">

    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-bold mb-2">
                <i class="bi bi-shield-check"></i> ISO/IEC 27001:2022 Klausul A.8.13 (Information Backup)
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen Snapshot Cadangan & Disaster Recovery</h1>
            <p class="text-xs text-slate-500 mt-1">
                Pencadangan berkala basis data MySQL terkompresi GZIP, verifikasi integritas SHA-256 anti-tampering, dan pemulihan darurat satu klik.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" @click="createModalOpen = true" class="btn-primary px-4 py-2 text-xs flex items-center gap-1.5 shadow-sm cursor-pointer">
                <i class="bi bi-cloud-arrow-up-fill text-sm"></i>
                <span>Buat Snapshot Baru</span>
            </button>
        </div>
    </div>

    <!-- 4 Kartu KPI & Strategi 3-2-1 -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Snapshot -->
        <div class="card p-5 border-slate-200 bg-white">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Snapshot</div>
                    <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total_count'] }} Berkas</div>
                    <div class="text-[10px] text-slate-500 mt-0.5">{{ $stats['manual'] }} Manual &bull; {{ $stats['automated'] }} Otomatis</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0">
                    <i class="bi bi-database-fill-check"></i>
                </div>
            </div>
        </div>

        <!-- Ruang Penyimpanan Digunakan -->
        <div class="card p-5 border-slate-200 bg-white">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Ruang Server</div>
                    <div class="text-2xl font-black text-indigo-700 mt-1">{{ $stats['total_storage'] }}</div>
                    <div class="text-[10px] text-emerald-600 font-bold mt-0.5"><i class="bi bi-file-zip-fill"></i> Kompresi GZIP Maksimal</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0">
                    <i class="bi bi-hdd-network-fill"></i>
                </div>
            </div>
        </div>

        <!-- Snapshot Terakhir -->
        <div class="card p-5 border-slate-200 bg-white">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Snapshot Terakhir</div>
                    <div class="text-sm font-black text-slate-800 mt-1 truncate max-w-[150px]">
                        {{ $stats['last_backup'] ? $stats['last_backup']->created_at->diffForHumans() : 'Belum Ada' }}
                    </div>
                    <div class="text-[10px] text-slate-500 font-mono mt-0.5">
                        {{ $stats['last_backup'] ? $stats['last_backup']->readable_size : '-' }}
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>

        <!-- Kepatuhan 3-2-1 -->
        <div class="card p-5 border-emerald-200 bg-emerald-50/40">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-extrabold text-emerald-700 uppercase tracking-wider">Strategi 3-2-1</div>
                    <div class="text-sm font-black text-emerald-900 mt-1 flex items-center gap-1">
                        <i class="bi bi-check-circle-fill text-emerald-600"></i> Patuh Standar
                    </div>
                    <div class="text-[10px] text-emerald-700 mt-0.5">SHA-256 Integritas Data</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl shrink-0">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Toolbar -->
    <div class="card p-4 border-slate-200 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-slate-500">Filter Tipe:</span>
            <div class="flex items-center gap-1.5">
                <a href="{{ route('admin.backups.index') }}" class="px-3 py-1 rounded-xl text-xs font-bold transition {{ $typeFilter === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua
                </a>
                <a href="{{ route('admin.backups.index', ['type' => 'manual_snapshot']) }}" class="px-3 py-1 rounded-xl text-xs font-bold transition {{ $typeFilter === 'manual_snapshot' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Manual Admin
                </a>
                <a href="{{ route('admin.backups.index', ['type' => 'automated_daily']) }}" class="px-3 py-1 rounded-xl text-xs font-bold transition {{ $typeFilter === 'automated_daily' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Harian Otomatis
                </a>
                <a href="{{ route('admin.backups.index', ['type' => 'pre_restore_backup']) }}" class="px-3 py-1 rounded-xl text-xs font-bold transition {{ $typeFilter === 'pre_restore_backup' ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Pra-Pemulihan
                </a>
            </div>
        </div>

        <div class="text-xs text-slate-400 font-mono">
            Total: {{ $backups->total() }} Berkas Snapshot
        </div>
    </div>

    <!-- Tabel Daftar Snapshot Cadangan -->
    <div class="card overflow-hidden border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4">Nama Berkas & Catatan</th>
                        <th class="py-3 px-4 w-44">Tipe Cadangan</th>
                        <th class="py-3 px-4 w-32">Ukuran & Data</th>
                        <th class="py-3 px-4 w-52">Integritas SHA-256</th>
                        <th class="py-3 px-4 w-36">Waktu Pembuatan</th>
                        <th class="py-3 px-4 text-center w-36">Aksi & Recovery</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($backups as $idx => $b)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-400">
                                {{ $backups->firstItem() + $idx }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-mono font-bold text-slate-900 flex items-center gap-1.5">
                                    <i class="bi bi-file-earmark-zip text-rose-600"></i>
                                    <span>{{ $b->filename }}</span>
                                </div>
                                @if($b->notes)
                                    <div class="text-[11px] text-slate-500 mt-0.5 italic">
                                        {{ $b->notes }}
                                    </div>
                                @endif
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    Oleh: <strong class="text-slate-600">{{ $b->creator?->name ?? 'Cron Scheduler Otomatis' }}</strong>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $b->type_badge }}">
                                    {{ $b->type_label }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $b->readable_size }}</div>
                                <div class="text-[10px] text-slate-500 mt-0.5">
                                    {{ $b->tables_count }} Tabel &bull; {{ number_format($b->records_count) }} Baris
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-2 py-1 rounded-md max-w-fit font-mono text-[10px] text-slate-600" title="{{ $b->checksum }}">
                                    <i class="bi bi-key-fill text-slate-400"></i>
                                    <span>{{ substr($b->checksum, 0, 16) }}...</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <div>{{ $b->created_at->translatedFormat('d M Y') }}</div>
                                <div class="font-mono text-[10px] text-slate-400">{{ $b->created_at->format('H:i:s') }} WIB</div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Unduh -->
                                    <a href="{{ route('admin.backups.download', $b->id) }}" class="p-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg text-slate-700 transition" title="Unduh Berkas .sql.gz">
                                        <i class="bi bi-download"></i>
                                    </a>

                                    <!-- Pulihkan (Restore) -->
                                    <button type="button" @click="openRestoreModal({{ json_encode($b) }})" class="p-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg transition" title="Pulihkan Sistem (Restore)">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>

                                    <!-- Hapus -->
                                    <form action="{{ route('admin.backups.destroy', $b->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas snapshot ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-lg transition" title="Hapus Berkas">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="bi bi-database-slash text-4xl block mb-2 opacity-50"></i>
                                <span>Belum ada berkas snapshot cadangan yang tersedia.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($backups->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $backups->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL 1: Buat Snapshot Baru -->
    <div x-show="createModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="createModalOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Buat Snapshot Cadangan Baru</h3>
                </div>
                <button type="button" @click="createModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form action="{{ route('admin.backups.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Catatan Tambahan Snapshot</label>
                    <textarea name="notes" rows="3" placeholder="Contoh: Snapshot berkala sebelum pembaruan semester baru..." class="form-input text-xs w-full"></textarea>
                </div>

                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600 space-y-1">
                    <div class="font-bold text-slate-800 flex items-center gap-1.5">
                        <i class="bi bi-info-circle-fill text-indigo-600"></i> Parameter Otomatis ISO 27001:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-[11px] text-slate-500">
                        <li>Dump seluruh 26 tabel aktif basis data MySQL.</li>
                        <li>Kompresi GZIP maksimal level 9 untuk efisiensi penyimpanan.</li>
                        <li>Perhitungan nilai Hash SHA-256 untuk proteksi integritas forensik.</li>
                    </ul>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="createModalOpen = false" class="btn-secondary px-4 py-2 text-xs">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary px-4 py-2 text-xs flex items-center gap-1.5 shadow-sm">
                        <i class="bi bi-check2-circle"></i> Mulai Pencadangan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: Konfirmasi Pemulihan Bencana (One-Click Restore) -->
    <div x-show="restoreModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="restoreModalOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-rose-200 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <h3 class="text-base font-bold text-rose-900">Konfirmasi Pemulihan Bencana (Restore)</h3>
                </div>
                <button type="button" @click="restoreModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 space-y-1">
                <div class="font-bold flex items-center gap-1.5">
                    <i class="bi bi-shield-exclamation text-amber-600"></i> PERINGATAN KESELAMATAN SISTEM:
                </div>
                <p class="text-[11px] text-amber-700 leading-relaxed">
                    Proses pemulihan akan menimpa basis data aktif dengan kondisi pada snapshot yang dipilih. Sebelum proses berjalan, sistem akan <strong>otomatis membuat satu cadangan keselamatan darurat (*pre-restore safety backup*)</strong>.
                </p>
            </div>

            <div class="text-xs text-slate-700 space-y-1" x-show="selectedBackup">
                <div>Berkas Target: <strong class="font-mono text-slate-900" x-text="selectedBackup?.filename"></strong></div>
                <div>Ukuran Snapshot: <strong class="text-indigo-700" x-text="selectedBackup?.readable_size"></strong></div>
            </div>

            <form :action="'/admin/backups/' + selectedBackup?.id + '/restore'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Ketik kata kunci <span class="font-mono text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded font-extrabold">PULIHKAN-SEKARANG</span> untuk konfirmasi:
                    </label>
                    <input type="text" name="confirm_text" x-model="confirmKeyword" placeholder="PULIHKAN-SEKARANG" required class="form-input text-xs w-full font-mono uppercase font-bold text-rose-700">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="restoreModalOpen = false" class="btn-secondary px-4 py-2 text-xs">
                        Batal
                    </button>
                    <button type="submit" :disabled="confirmKeyword !== 'PULIHKAN-SEKARANG'" class="btn-primary bg-rose-600 hover:bg-rose-700 disabled:opacity-50 disabled:cursor-not-allowed px-4 py-2 text-xs flex items-center gap-1.5 shadow-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Pulihkan Basis Data Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
