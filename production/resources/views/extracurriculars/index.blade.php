@extends('layouts.app')

@section('title', 'Master Ekstrakurikuler - UPTD SDN Kebonagung')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-2">
                <i class="bi bi-stars"></i> Manajemen Ekstrakurikuler Sekolah
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Katalog Master Ekstrakurikuler</h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola direktori minat bakat, jadwal latihan, pembina, serta pantauan kuota peserta didik SDN Kebonagung.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('extracurriculars.enrollments') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-indigo-200 text-indigo-700 hover:bg-indigo-50">
                <i class="bi bi-people-fill text-indigo-600"></i>
                <span>Monitoring Usulan Siswa</span>
                @if($stats['pending_approval'] > 0)
                    <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-black rounded-full bg-amber-500 text-white leading-none">
                        {{ $stats['pending_approval'] }}
                    </span>
                @endif
            </a>
            <a href="{{ route('extracurriculars.export.excel') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-emerald-200 text-emerald-700 hover:bg-emerald-50">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600"></i>
                <span>Unduh Peserta (Excel)</span>
            </a>
            <a href="{{ route('extracurriculars.export.pdf') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('extracurriculars.create') }}" class="btn-primary px-4 py-2 text-xs flex items-center gap-2 shadow-xs cursor-pointer">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Tambah Ekskul Baru</span>
            </a>
        </div>
    </div>

    <!-- 4 Kartu KPI Statistik Ekskul -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Ekstrakurikuler</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total_ekskul'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Program Terdaftar</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Ekskul Aktif</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['active_ekskul'] }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Berjalan Semester Ini</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Peserta Terdaftar Resmi</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-indigo-600">{{ $stats['total_registered'] }}</div>
            <p class="text-[11px] text-indigo-600 font-semibold mt-0.5">Disahkan Kepala Sekolah</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Menunggu Pengesahan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-500">{{ $stats['pending_approval'] }}</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Perlu Tindak Lanjut</p>
        </div>
    </div>

    <!-- Filter & Toolbar Pencarian -->
    <div class="card p-4">
        <form method="GET" action="{{ route('extracurriculars.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kategori Kegiatan</label>
                <select name="category" class="form-select text-xs py-1.5 w-full" onchange="this.form.submit()">
                    <option value="all" {{ $selectedCategory === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="Olahraga" {{ $selectedCategory === 'Olahraga' ? 'selected' : '' }}>Olahraga & Beladiri</option>
                    <option value="Seni & Budaya" {{ $selectedCategory === 'Seni & Budaya' ? 'selected' : '' }}>Seni Tari, Musik & Karawitan</option>
                    <option value="Kepramukaan & Kepemimpinan" {{ $selectedCategory === 'Kepramukaan & Kepemimpinan' ? 'selected' : '' }}>Pramuka & Kepemimpinan</option>
                    <option value="Keagamaan" {{ $selectedCategory === 'Keagamaan' ? 'selected' : '' }}>Keagamaan & Tahfidz</option>
                    <option value="Sains & Keterampilan" {{ $selectedCategory === 'Sains & Keterampilan' ? 'selected' : '' }}>Sains, Robotik & PMR</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Cari Ekstrakurikuler / Pembina</label>
                <div class="flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nama ekskul, pembina, atau kode..." class="form-input text-xs py-1.5 w-full">
                    <button type="submit" class="btn-secondary px-4 py-1.5 text-xs flex items-center gap-1.5">
                        <i class="bi bi-search"></i>
                        <span>Cari</span>
                    </button>
                    @if($search || $selectedCategory !== 'all')
                        <a href="{{ route('extracurriculars.index') }}" class="btn-secondary px-3 py-1.5 text-xs text-rose-600 hover:bg-rose-50 flex items-center gap-1">
                            <i class="bi bi-x-circle"></i>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Grid Kartu Ekstrakurikuler -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($extracurriculars as $ekskul)
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <!-- Top Bar: Badge & Status -->
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                            <i class="bi bi-tag-fill text-slate-500"></i>
                            {{ $ekskul->category }}
                        </span>
                        @if($ekskul->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                Nonaktif
                            </span>
                        @endif
                    </div>

                    <!-- Judul & Kode -->
                    <div class="mb-3">
                        <div class="text-[11px] font-black tracking-wider text-rose-600 uppercase">{{ $ekskul->code }}</div>
                        <h3 class="text-base font-extrabold text-slate-900 leading-snug hover:text-rose-600 transition-colors">
                            <a href="{{ route('extracurriculars.show', $ekskul) }}">{{ $ekskul->name }}</a>
                        </h3>
                    </div>

                    <!-- Pelatih & Jadwal -->
                    <div class="space-y-1.5 text-xs text-slate-600 mb-4 bg-slate-50/70 p-3 rounded-xl border border-slate-100">
                        <div class="flex items-center gap-2">
                            <i class="bi bi-person-badge-fill text-slate-400 w-4 text-center"></i>
                            <span class="font-medium text-slate-800">{{ $ekskul->instructor_name }}</span>
                            @if($ekskul->instructor_phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $ekskul->instructor_phone) }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 text-[11px] ml-auto font-bold flex items-center gap-0.5">
                                    <i class="bi bi-whatsapp"></i> Hubungi
                                </a>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-calendar3 text-slate-400 w-4 text-center"></i>
                            <span>{{ $ekskul->schedule_formatted }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-geo-alt-fill text-slate-400 w-4 text-center"></i>
                            <span class="truncate">{{ $ekskul->location }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-mortarboard-fill text-slate-400 w-4 text-center"></i>
                            <span class="text-indigo-700 font-semibold">{{ $ekskul->target_grade_text }}</span>
                        </div>
                    </div>

                    <!-- Kuota Peserta & Progress Bar -->
                    <div class="mb-4">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-bold text-slate-600">Peserta Terdaftar</span>
                            <span class="font-extrabold {{ $ekskul->remaining_quota <= 0 ? 'text-rose-600' : 'text-slate-800' }}">
                                {{ $ekskul->approved_enrollments_count }} / {{ $ekskul->quota }} Siswa
                                @if($ekskul->remaining_quota <= 0)
                                    <span class="text-[10px] bg-rose-100 text-rose-700 px-1.5 py-0.2 rounded font-black ml-1">PENUH</span>
                                @endif
                            </span>
                        </div>
                        @php
                            $fillPct = min(100, round(($ekskul->approved_enrollments_count / max(1, $ekskul->quota)) * 100));
                            $barColor = $fillPct >= 90 ? 'bg-rose-500' : ($fillPct >= 60 ? 'bg-amber-500' : 'bg-emerald-500');
                        @endphp
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="{{ $barColor }} h-2 rounded-full transition-all" style="width: {{ $fillPct }}%"></div>
                        </div>
                        <div class="flex justify-between items-center text-[10px] text-slate-400 mt-1">
                            <span>Sisa Kuota: <strong class="text-slate-700">{{ $ekskul->remaining_quota }} kursi</strong></span>
                            <span>{{ $ekskul->sessions_count }} sesi latihan tercatat</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-1.5">
                    <a href="{{ route('extracurriculars.show', $ekskul) }}" class="btn-secondary px-2.5 py-1.5 text-xs text-indigo-700 hover:bg-indigo-50 border border-indigo-200 flex items-center gap-1" title="Lihat Anggota & Sesi">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                    <a href="{{ route('extracurriculars.sessions.index', $ekskul) }}" class="btn-secondary px-2.5 py-1.5 text-xs text-emerald-700 hover:bg-emerald-50 border border-emerald-200 flex items-center gap-1" title="Presensi & Sesi Latihan">
                        <i class="bi bi-calendar-check-fill text-emerald-600"></i> Presensi
                    </a>
                    <a href="{{ route('extracurriculars.edit', $ekskul) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-slate-100 transition-colors" title="Ubah Pengaturan">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <form action="{{ route('extracurriculars.destroy', $ekskul) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus master ekstrakurikuler ini?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus Ekskul">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-white border border-slate-200 rounded-2xl">
                <i class="bi bi-stars text-4xl text-slate-300"></i>
                <p class="mt-2 text-sm font-semibold text-slate-700">Belum ada data ekstrakurikuler</p>
                <p class="text-xs text-slate-400">Silakan tambahkan kegiatan ekstrakurikuler baru melalui tombol di atas.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
