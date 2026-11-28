@extends('layouts.app')

@section('title', $extracurricular->name . ' - Detail Ekstrakurikuler')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 border border-rose-200 text-rose-700">
                    <i class="bi bi-tag-fill"></i> {{ $extracurricular->category }}
                </span>
                <span class="text-xs font-mono font-bold text-slate-400">{{ $extracurricular->code }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $extracurricular->name }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                Jadwal: <strong class="text-slate-800">{{ $extracurricular->schedule_formatted }}</strong> &bull; Lokasi: <strong class="text-slate-800">{{ $extracurricular->location }}</strong>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('extracurriculars.sessions.create', $extracurricular) }}" class="btn-primary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs cursor-pointer">
                <i class="bi bi-calendar-plus-fill"></i>
                <span>Buat Sesi Latihan Baru</span>
            </a>
            <a href="{{ route('extracurriculars.sessions.index', $extracurricular) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-emerald-200 text-emerald-700 hover:bg-emerald-50">
                <i class="bi bi-card-checklist text-emerald-600"></i>
                <span>Riwayat Sesi & Presensi</span>
            </a>
            <a href="{{ route('extracurriculars.edit', $extracurricular) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs">
                <i class="bi bi-pencil-square"></i>
                <span>Edit Ekskul</span>
            </a>
            <a href="{{ route('extracurriculars.index') }}" class="btn-secondary px-3 py-2 text-xs flex items-center gap-1">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- 4 Kartu KPI Detail -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Peserta Resmi</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-indigo-600">{{ $extracurricular->approvedEnrollments->count() }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Dari Kuota {{ $extracurricular->quota }} Siswa</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Sisa Kuota Kursi</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold {{ $extracurricular->remaining_quota <= 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                {{ $extracurricular->remaining_quota }}
            </div>
            <p class="text-[11px] {{ $extracurricular->remaining_quota <= 0 ? 'text-rose-600 font-bold' : 'text-slate-400' }} mt-0.5">
                {{ $extracurricular->remaining_quota <= 0 ? 'Kapasitas Penuh' : 'Tersedia untuk pendaftar' }}
            </p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Jenjang Sasaran</span>
            <div class="mt-2 text-xl sm:text-2xl font-extrabold text-slate-900">{{ $extracurricular->target_grade_text }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Tingkat Kelas Diizinkan</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Sesi Pertemuan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-purple-600">{{ $extracurricular->sessions->count() }}</div>
            <p class="text-[11px] text-purple-600 font-semibold mt-0.5">Sesi Latihan Terselenggara</p>
        </div>
    </div>

    <!-- Ringkasan Instruktur & Deskripsi -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card p-5 space-y-4">
            <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5 pb-2 border-b border-slate-100">
                <i class="bi bi-person-badge-fill text-indigo-600"></i> Pembina & Narahubung
            </h3>
            <div>
                <p class="text-xs text-slate-400">Nama Instruktur / Pelatih</p>
                <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $extracurricular->instructor_name }}</p>
            </div>
            @if($extracurricular->instructor_phone)
                <div>
                    <p class="text-xs text-slate-400">Kontak WhatsApp</p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $extracurricular->instructor_phone) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700 mt-0.5">
                        <i class="bi bi-whatsapp"></i> {{ $extracurricular->instructor_phone }}
                    </a>
                </div>
            @endif
            <div>
                <p class="text-xs text-slate-400">Tempat Latihan</p>
                <p class="text-xs font-semibold text-slate-800 mt-0.5">{{ $extracurricular->location }}</p>
            </div>
        </div>

        <div class="card p-5 md:col-span-2 space-y-3">
            <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5 pb-2 border-b border-slate-100">
                <i class="bi bi-info-circle-fill text-rose-600"></i> Silabus & Deskripsi Kegiatan
            </h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                {{ $extracurricular->description ?? 'Tidak ada catatan deskripsi khusus untuk kegiatan ekstrakurikuler ini.' }}
            </p>
        </div>
    </div>

    <!-- Tabel Daftar Siswa Terdaftar Resmi -->
    <div class="card overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-people-fill text-indigo-600"></i>
                    Daftar Siswa Terdaftar Resmi ({{ $extracurricular->approvedEnrollments->count() }} Siswa)
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Siswa yang telah lolos verifikasi wali kelas dan disahkan oleh Kepala Sekolah.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 font-medium">Sisa Kuota:</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold {{ $extracurricular->remaining_quota <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                    {{ $extracurricular->remaining_quota }} Kursi
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">NISN / NIS</th>
                        <th class="py-3 px-4">Kelas / Rombel</th>
                        <th class="py-3 px-4">Tgl Registrasi</th>
                        <th class="py-3 px-4">Status Pengesahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($extracurricular->approvedEnrollments as $idx => $enrollment)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-4 text-center font-bold text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $enrollment->student?->name ?? '-' }}</td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $enrollment->student?->nisn ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    Kelas {{ $enrollment->student?->classroom?->code ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-500">{{ $enrollment->registration_date?->format('d/m/Y') ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="bi bi-patch-check-fill text-emerald-600"></i> Disahkan Resmi
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                <i class="bi bi-person-x text-3xl mb-1"></i>
                                <p class="text-xs">Belum ada siswa yang disahkan resmi pada ekstrakurikuler ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
