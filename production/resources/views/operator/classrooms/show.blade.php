@extends('layouts.app')

@section('title', 'Detail Rombel ' . $classroom->name . ' - Direktori Siswa')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="hover:text-rose-600 transition flex items-center gap-1">
                    <i class="bi bi-speedometer2"></i> Dasbor Eksekutif
                </a>
            @else
                <a href="{{ route('operator.dashboard') }}" class="hover:text-rose-600 transition flex items-center gap-1">
                    <i class="bi bi-speedometer2"></i> Dasbor Operator
                </a>
            @endif
            <span>/</span>
            <a href="{{ route('classrooms.index') }}" class="hover:text-rose-600 transition">
                Master Rombel
            </a>
            <span>/</span>
            <span class="text-rose-600 font-bold">{{ $classroom->name }}</span>
        </nav>

        @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
                <i class="bi bi-arrow-left"></i> Kembali ke Dasbor
            </a>
        @else
            <a href="{{ route('classrooms.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
                <i class="bi bi-arrow-left"></i> Kembali ke Rombel
            </a>
        @endif
    </div>

    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-linear-to-br from-rose-500 to-rose-600 text-white flex items-center justify-center text-2xl font-black shadow-sm shrink-0">
                {{ $classroom->code }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $classroom->name }}</h1>
                    <span class="status-badge status-active">
                        <i class="bi bi-check-circle-fill"></i> KBM Aktif
                    </span>
                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
                        {{ $classroom->academic_year }}
                    </span>
                </div>
                <div class="text-xs text-slate-500 flex flex-wrap items-center gap-x-4 gap-y-1">
                    <span class="flex items-center gap-1">
                        <i class="bi bi-person-badge text-rose-500"></i>
                        <strong>Wali Kelas:</strong> {{ $classroom->homeroom_teacher ?? ($classroom->homeroomTeacher?->name ?? 'Belum Ditugaskan') }}
                    </span>
                    @if($classroom->homeroom_nip || $classroom->homeroomTeacher?->nip_nuptk)
                        <span class="font-mono text-slate-400">
                            NIP: {{ $classroom->homeroom_nip ?? $classroom->homeroomTeacher?->nip_nuptk }}
                        </span>
                    @endif
                    <span class="flex items-center gap-1">
                        <i class="bi bi-door-open text-slate-400"></i>
                        {{ $classroom->room_name ?? ('Ruang ' . $classroom->name) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('operator.students.export.excel', ['classroom_id' => $classroom->id]) }}" 
               class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition" 
               title="Unduh Data Siswa Kelas Ini (.xlsx)">
                <i class="bi bi-file-earmark-excel-fill text-emerald-600 text-sm"></i>
                <span>Unduh Excel</span>
            </a>
            <a href="{{ route('operator.students.export.pdf', ['classroom_id' => $classroom->id]) }}" 
               class="px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition" 
               title="Unduh Laporan PDF Siswa Kelas Ini">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600 text-sm"></i>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('cards.index', ['classroom_id' => $classroom->id]) }}" 
               class="px-3 py-2 rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition" 
               title="Cetak Seluruh Kartu CR-80 Rombel Ini">
                <i class="bi bi-printer-fill text-indigo-600 text-sm"></i>
                <span>Cetak Kartu CR-80</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Siswa Terdaftar</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total_students'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Kapasitas Maksimal: {{ $classroom->capacity }} Kursi</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-blue-600 uppercase tracking-wider">Siswa Laki-Laki (L)</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-blue-600">{{ $stats['male_count'] }}</div>
            <p class="text-[11px] text-blue-500 mt-0.5">{{ $stats['total_students'] > 0 ? round(($stats['male_count'] / $stats['total_students']) * 100, 1) : 0 }}% dari total siswa</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-pink-600 uppercase tracking-wider">Siswa Perempuan (P)</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-pink-600">{{ $stats['female_count'] }}</div>
            <p class="text-[11px] text-pink-500 mt-0.5">{{ $stats['total_students'] > 0 ? round(($stats['female_count'] / $stats['total_students']) * 100, 1) : 0 }}% dari total siswa</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Rata-Rata Poin Karakter</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['avg_points'] }}</div>
            <p class="text-[11px] text-emerald-600 mt-0.5">Kedisiplinan & Tata Tertib</p>
        </div>
    </div>

    <!-- Student Table Card -->
    <div class="card overflow-hidden">
        <!-- Filter and Search Header -->
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" action="{{ route('classrooms.show', $classroom) }}" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <!-- Search Input -->
                <div class="relative flex-1">
                    <i class="bi bi-search absolute left-3 top-2.5 text-slate-400 text-sm"></i>
                    <input type="text" name="search" value="{{ $search }}" 
                        placeholder="Cari berdasarkan nama lengkap, NISN, atau NIS siswa..." 
                        class="w-full pl-9 pr-4 py-2 text-xs sm:text-sm rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition outline-none">
                </div>

                <!-- Gender Select -->
                <div class="flex items-center gap-2">
                    <select name="gender" class="text-xs sm:text-sm py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition outline-none">
                        <option value="all" {{ $gender === 'all' ? 'selected' : '' }}>Semua Gender (L/P)</option>
                        <option value="L" {{ $gender === 'L' ? 'selected' : '' }}>Laki-Laki Saja (L)</option>
                        <option value="P" {{ $gender === 'P' ? 'selected' : '' }}>Perempuan Saja (P)</option>
                    </select>

                    <button type="submit" class="btn-primary px-4 py-2 text-xs sm:text-sm font-bold flex items-center gap-1.5 shadow-2xs">
                        <i class="bi bi-funnel-fill"></i> Filter
                    </button>

                    @if($search || $gender !== 'all')
                        <a href="{{ route('classrooms.show', $classroom) }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Student Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px] tracking-wider bg-slate-50">
                        <th class="py-3 px-4 text-center w-12">No</th>
                        <th class="py-3 px-4">Nama Lengkap Siswa</th>
                        <th class="py-3 px-4">NISN / NIS</th>
                        <th class="py-3 px-4 text-center">L/P</th>
                        <th class="py-3 px-4">Agama</th>
                        <th class="py-3 px-4">Nama Orang Tua / Wali</th>
                        <th class="py-3 px-4 text-center">Poin Disiplin</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $idx => $s)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-4 text-center text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    @if($s->photo)
                                        <img src="{{ asset('storage/' . $s->photo) }}" class="w-8 h-8 rounded-full object-cover border border-slate-200" alt="{{ $s->name }}">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-rose-50 text-rose-600 font-bold text-xs flex items-center justify-center border border-rose-100">
                                            {{ substr($s->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $s->name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $s->birth_place ?? '-' }}, {{ $s->birth_date ? date('d/m/Y', strtotime($s->birth_date)) : '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono text-slate-700 font-semibold">{{ $s->nisn }}</span>
                                @if($s->nis && $s->nis !== $s->nisn)
                                    <span class="block text-[10px] text-slate-400 font-mono">NIS: {{ $s->nis }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($s->gender === 'L')
                                    <span class="px-2 py-0.5 rounded-md font-bold text-[10px] bg-blue-50 text-blue-700 border border-blue-200">L</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md font-bold text-[10px] bg-pink-50 text-pink-700 border border-pink-200">P</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $s->religion ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-800">{{ $s->guardian_name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $s->guardian_relation ?? 'Wali' }}</div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @php
                                    $ptColor = $s->point_balance >= 80 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($s->point_balance >= 50 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-rose-700 border-rose-200');
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full font-bold text-[10px] border {{ $ptColor }}">
                                    {{ $s->point_balance }} Poin
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full font-bold text-[10px] bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $s->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('cards.print.single', $s->id) }}" target="_blank" 
                                       class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 flex items-center justify-center transition"
                                       title="Cetak Kartu Pelajar CR-80">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <a href="{{ route('operator.students.edit', $s->id) }}" 
                                       class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 flex items-center justify-center transition"
                                       title="Edit Biodata Siswa">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-12 text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-xl">
                                    <i class="bi bi-people"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Tidak ada siswa ditemukan</p>
                                <p class="text-xs text-slate-400 mt-0.5">Silakan sesuaikan kata kunci pencarian atau filter yang dipilih</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-xs text-slate-500">
            <span>Menampilkan <strong>{{ count($students) }}</strong> siswa terdaftar di {{ $classroom->name }}</span>
            <span class="font-mono text-[10px] text-slate-400">SDN Kebonagung Kota Pasuruan</span>
        </div>
    </div>
</div>
@endsection
