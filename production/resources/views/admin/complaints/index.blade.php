@extends('layouts.app')

@section('title', 'Pusat Pengaduan Rahasia & Aspirasi - Kepala Sekolah')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-rose-600 text-white flex items-center justify-center text-2xl font-bold shrink-0 shadow-sm">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-1">
                    <i class="bi bi-incognito"></i> Ruang Kerja Rahasia Kepala Sekolah
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Pusat Pengaduan, Bullying & Aspirasi Masyarakat</h1>
                <p class="text-xs text-slate-500">
                    Kanal penerimaan laporan tertutup dari wali murid yang dilindungi enkripsi privasi ISO 27701 (Eksklusif Kepala Sekolah).
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.complaints.export.excel', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-emerald-200 text-emerald-700 hover:bg-emerald-50">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600"></i>
                <span>Unduh Excel</span>
            </a>
            <a href="{{ route('admin.complaints.export.pdf', request()->all()) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh PDF Laporan</span>
            </a>
        </div>
    </div>

    <!-- 4 KPI Card Pengaduan -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Laporan Masuk</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Seluruh Tiket Aduan</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Menunggu Telaah</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-500">{{ $stats['pending'] }}</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Aduan Baru Masuk</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Sedang Investigasi</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-blue-600">{{ $stats['in_investigation'] }}</div>
            <p class="text-[11px] text-blue-600 font-semibold mt-0.5">Proses Penanganan</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Selesai Ditindaklanjuti</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['resolved'] }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Solusi Tuntas & Bukti</p>
        </div>
    </div>

    <!-- Toolbar Filter Cerdas -->
    <div class="card p-4">
        <form method="GET" action="{{ route('admin.complaints.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Filter Kategori -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kategori Masalah</label>
                <select name="category" class="form-select text-xs py-1.5 w-full">
                    <option value="all" {{ $selectedCategory === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="bullying_kekerasan" {{ $selectedCategory === 'bullying_kekerasan' ? 'selected' : '' }}>🛡️ Bullying / Kekerasan</option>
                    <option value="sarana_prasarana" {{ $selectedCategory === 'sarana_prasarana' ? 'selected' : '' }}>🏫 Sarana & Prasarana</option>
                    <option value="layanan_akademik" {{ $selectedCategory === 'layanan_akademik' ? 'selected' : '' }}>📚 Layanan Belajar & KBM</option>
                    <option value="tata_tertib" {{ $selectedCategory === 'tata_tertib' ? 'selected' : '' }}>⚖️ Tata Tertib Sekolah</option>
                    <option value="lainnya" {{ $selectedCategory === 'lainnya' ? 'selected' : '' }}>💬 Aspirasi Umum</option>
                </select>
            </div>

            <!-- Filter Status -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Status Penanganan</label>
                <select name="status" class="form-select text-xs py-1.5 w-full">
                    <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Menunggu Telaah</option>
                    <option value="in_investigation" {{ $selectedStatus === 'in_investigation' ? 'selected' : '' }}>Sedang Investigasi</option>
                    <option value="resolved" {{ $selectedStatus === 'resolved' ? 'selected' : '' }}>Selesai Ditindaklanjuti</option>
                    <option value="rejected" {{ $selectedStatus === 'rejected' ? 'selected' : '' }}>Ditolak / Tidak Terbukti</option>
                </select>
            </div>

            <!-- Pencarian Teks & Submit -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Cari Tiket / Pelapor</label>
                <div class="flex items-center gap-1.5">
                    <input type="text" name="search" value="{{ $search }}" placeholder="No tiket, nama, isi aduan..." class="form-input text-xs py-1.5 flex-1">
                    <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($selectedCategory !== 'all' || $selectedStatus !== 'all' || $search)
                        <a href="{{ route('admin.complaints.index') }}" class="px-2 py-1.5 bg-slate-100 text-slate-600 rounded-xl text-xs hover:bg-slate-200 transition" title="Reset">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Pengaduan Masuk -->
    <div class="card overflow-hidden">
        <div class="card-header flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Arsip Pengaduan & Aspirasi Masyarakat</h2>
                <p class="text-xs text-slate-500">Kanal tertutup resmi Kepala Sekolah SDN Kebonagung</p>
            </div>
            <span class="text-xs font-mono font-bold text-slate-500">
                Menampilkan {{ $complaints->count() }} dari {{ $complaints->total() }} Tiket
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-center w-12">No</th>
                        <th>Nomor Tiket & Waktu</th>
                        <th>Pelapor (Wali Murid)</th>
                        <th>Siswa Terkait</th>
                        <th>Kategori & Pokok Masalah</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi Penanganan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints as $idx => $c)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="text-center text-slate-400 font-mono text-xs">{{ $complaints->firstItem() + $idx }}</td>
                            <td>
                                <div class="font-mono text-xs font-black text-rose-600">{{ $c->ticket_number }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $c->created_at->translatedFormat('d M Y, H:i') }} WIB
                                </div>
                            </td>
                            <td>
                                @if($c->is_anonymous)
                                    <div class="font-bold text-slate-700 flex items-center gap-1.5">
                                        <i class="bi bi-incognito text-slate-500"></i>
                                        <span>Anonim / Rahasia</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-mono">(Akun Asli: {{ $c->parentUser?->name }})</div>
                                @else
                                    <div class="font-bold text-slate-900">{{ $c->parentUser?->name ?? 'Wali Murid' }}</div>
                                    <div class="text-[11px] text-slate-500 font-mono">{{ $c->parentUser?->phone ?? '-' }}</div>
                                @endif
                            </td>
                            <td>
                                @if($c->student)
                                    <div class="font-bold text-slate-800">{{ $c->student->name }}</div>
                                    <div class="text-[11px] text-slate-500 font-mono">
                                        NISN: {{ $c->student->nisn }} &bull; Kelas {{ $c->student->classroom?->code ?? '-' }}
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs">Aduan Fasilitas Umum</span>
                                @endif
                            </td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border inline-block mb-1 {{ $c->category_badge['class'] }}">
                                    <i class="bi {{ $c->category_badge['icon'] }}"></i> {{ $c->category_badge['label'] }}
                                </span>
                                <div class="font-extrabold text-slate-900 line-clamp-1">{{ $c->title }}</div>
                                <div class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $c->description }}</div>
                            </td>
                            <td class="text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $c->status_badge['class'] }}">
                                    <i class="bi {{ $c->status_badge['icon'] }}"></i> {{ $c->status_badge['label'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.complaints.show', $c->id) }}" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition inline-flex items-center gap-1.5">
                                    <i class="bi bi-pencil-square"></i>
                                    <span>Tindak Lanjut</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <i class="bi bi-shield-check text-5xl block mb-2 text-emerald-400"></i>
                                <span class="font-bold text-slate-600">Kotak Pengaduan Bersih</span>
                                <p class="text-xs text-slate-400 mt-1">Belum ada aduan masyarakat atau laporan perundungan yang memerlukan tindak lanjut.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($complaints->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $complaints->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
