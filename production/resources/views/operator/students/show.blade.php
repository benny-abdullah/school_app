@extends('layouts.app')

@section('title', 'Profil Peserta Didik - ' . $student->name)

@section('content')
<div class="space-y-6">
    <!-- Header Breadcrumb & Quick Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('operator.students.index') }}" class="hover:text-rose-600 font-bold transition flex items-center gap-1">
                    <i class="bi bi-mortarboard-fill"></i> Direktori Siswa
                </a>
                <span>&bull;</span>
                <span>Rombel Kelas {{ $student->classroom->code ?? '-' }}</span>
                <span>&bull;</span>
                <span class="text-slate-800 font-bold">NISN: {{ $student->nisn }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                {{ $student->name }}
            </h1>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('operator.students.index') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <a href="{{ route('cards.print.single', $student->id) }}" target="_blank" class="btn-secondary px-3.5 py-2 text-xs text-indigo-700 bg-indigo-50 border-indigo-200 hover:bg-indigo-100 flex items-center gap-1.5">
                <i class="bi bi-person-badge"></i>
                <span>Cetak Kartu CR-80</span>
            </a>
            <a href="{{ route('operator.students.edit', $student->id) }}" class="btn-primary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-sm">
                <i class="bi bi-pencil-square"></i>
                <span>Edit & Mutasi</span>
            </a>
        </div>
    </div>

    <!-- Student Summary Hero Card -->
    <div class="card p-6 border-slate-200 bg-white shadow-xs">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 text-center sm:text-left">
            <!-- Pas Foto -->
            <div class="relative shrink-0">
                @if($student->photo)
                    <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" 
                        class="w-28 h-36 object-cover rounded-2xl border-2 border-slate-200 shadow-sm bg-slate-50">
                @else
                    <div class="w-28 h-36 rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 flex flex-col items-center justify-center text-slate-400">
                        <i class="bi bi-person-fill text-4xl"></i>
                        <span class="text-[10px] font-bold mt-1 uppercase">Foto 3x4</span>
                    </div>
                @endif
                <span class="absolute -bottom-2 -right-2 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $student->gender == 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                    {{ $student->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}
                </span>
            </div>

            <!-- Identity Core Info -->
            <div class="flex-1 space-y-3">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                    <span class="px-2.5 py-1 bg-rose-50 border border-rose-200 text-rose-700 rounded-lg text-xs font-mono font-bold">
                        NISN: {{ $student->nisn }}
                    </span>
                    @if($student->nis)
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg text-xs font-mono font-semibold">
                            NIS: {{ $student->nis }}
                        </span>
                    @endif
                    <span class="px-2.5 py-1 bg-indigo-50 border border-indigo-200 text-indigo-700 rounded-lg text-xs font-bold">
                        Kelas {{ $student->classroom->code ?? '-' }} &bull; Tingkat {{ $student->classroom->grade_level ?? '-' }}
                    </span>
                    @if($student->status === 'active')
                        <span class="px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-xs font-bold flex items-center gap-1">
                            <i class="bi bi-check-circle-fill"></i> Aktif Belajar
                        </span>
                    @else
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold uppercase">
                            {{ $student->status }}
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center sm:text-left">
                        <div class="text-[10px] uppercase font-bold text-slate-400">Saldo Poin Tatib</div>
                        <div class="text-lg font-black {{ $student->point_balance >= 80 ? 'text-emerald-600' : 'text-rose-600' }} mt-0.5">
                            {{ $student->point_balance }} Pt
                        </div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center sm:text-left">
                        <div class="text-[10px] uppercase font-bold text-slate-400">Agama</div>
                        <div class="text-sm font-bold text-slate-800 mt-0.5">
                            {{ $student->religion ?? 'Islam' }}
                        </div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center sm:text-left">
                        <div class="text-[10px] uppercase font-bold text-slate-400">Wali Kelas</div>
                        <div class="text-xs font-bold text-slate-800 mt-0.5 truncate">
                            {{ $student->classroom?->homeroomTeacher?->name ?? 'Belum Ditentukan' }}
                        </div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center sm:text-left">
                        <div class="text-[10px] uppercase font-bold text-slate-400">Total Kehadiran</div>
                        <div class="text-sm font-bold text-indigo-700 mt-0.5">
                            {{ $student->attendances->count() }} Hari Masuk
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Grid: Biodata & Kontak Orang Tua -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Kartu 1: Biodata Akademik Dapodik -->
        <div class="card p-5 border-slate-200">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-2">
                <i class="bi bi-info-circle-fill text-rose-600"></i>
                <span>Biodata Pokok Peserta Didik</span>
            </h3>

            <dl class="divide-y divide-slate-100 text-xs">
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Nama Lengkap</dt>
                    <dd class="font-bold text-slate-800 text-right">{{ $student->name }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Nomor Induk Siswa Nasional (NISN)</dt>
                    <dd class="font-mono font-bold text-slate-800 text-right">{{ $student->nisn }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Nomor Induk Siswa (NIS)</dt>
                    <dd class="font-mono text-slate-800 text-right">{{ $student->nis ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Tempat, Tanggal Lahir</dt>
                    <dd class="font-bold text-slate-800 text-right">
                        {{ $student->birth_place ?? '-' }}, 
                        {{ $student->birth_date ? $student->birth_date->translatedFormat('d F Y') : '-' }}
                    </dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Rombongan Belajar (Kelas)</dt>
                    <dd class="font-bold text-indigo-700 text-right">
                        Kelas {{ $student->classroom->code ?? '-' }} ({{ $student->classroom->name ?? '-' }})
                    </dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Alamat Domisili Siswa</dt>
                    <dd class="text-slate-700 text-right max-w-xs">{{ $student->address ?? 'Belum ada data alamat' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Kartu 2: Kontak & Identitas Orang Tua / Wali -->
        <div class="card p-5 border-slate-200">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-2">
                <i class="bi bi-people-fill text-indigo-600"></i>
                <span>Identitas Orang Tua / Wali Murid</span>
            </h3>

            <dl class="divide-y divide-slate-100 text-xs">
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Nama Orang Tua / Wali</dt>
                    <dd class="font-bold text-slate-800 text-right">{{ $student->guardian_name ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Hubungan Keluarga</dt>
                    <dd class="font-bold text-slate-800 text-right">{{ $student->guardian_relation ?? 'Orang Tua / Wali' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Nomor WhatsApp / HP</dt>
                    <dd class="text-right">
                        @if($student->guardian_phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $student->guardian_phone?->raw() ?? $student->guardian_phone) }}" target="_blank" 
                                class="inline-flex items-center gap-1 font-mono font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                                <i class="bi bi-whatsapp"></i> {{ $student->guardian_phone }}
                            </a>
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Email Notifikasi Presensi</dt>
                    <dd class="text-right">
                        @if($student->guardian_email)
                            <a href="mailto:{{ $student->guardian_email }}" 
                                class="inline-flex items-center gap-1 font-mono font-bold text-rose-600 hover:text-rose-700 bg-rose-50 px-2 py-0.5 rounded-md">
                                <i class="bi bi-envelope-at-fill"></i> {{ $student->guardian_email }}
                            </a>
                        @else
                            <span class="text-slate-400 italic">Belum didaftarkan</span>
                        @endif
                    </dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Akun Login Portal Wali Murid</dt>
                    <dd class="text-right">
                        <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded font-mono text-[11px]">
                            Username: {{ $student->nisn }}
                        </span>
                    </dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Riwayat Izin & Sakit</dt>
                    <dd class="font-bold text-purple-700 text-right">
                        {{ $student->permissions->count() }} Pengajuan Izin
                    </dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Piagam & Apresiasi Karakter</dt>
                    <dd class="font-bold text-amber-700 text-right">
                        {{ $student->merits->count() }} Prestasi Terverifikasi
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Riwayat Presensi & Kedisiplinan -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Presensi Terbaru -->
        <div class="card p-5 border-slate-200">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 flex items-center gap-2">
                    <i class="bi bi-calendar-check-fill text-emerald-600"></i>
                    <span>Riwayat Presensi Terbaru</span>
                </h3>
                <span class="text-[11px] text-slate-400">10 Hari Terakhir</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 uppercase text-[10px] font-bold">
                            <th class="py-2">Tanggal</th>
                            <th class="py-2">Jam Masuk</th>
                            <th class="py-2">Status</th>
                            <th class="py-2">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($student->attendances as $att)
                            <tr>
                                <td class="py-2 font-mono text-slate-700">{{ $att->date->translatedFormat('d/m/Y') }}</td>
                                <td class="py-2 font-mono text-indigo-700">{{ $att->checkin_time ?? '-' }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold 
                                        {{ $att->status === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : 
                                           ($att->status === 'Terlambat' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                                        {{ $att->status }}
                                    </span>
                                </td>
                                <td class="py-2 text-slate-500 text-[11px]">{{ $att->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">
                                    Belum ada rekaman presensi gerbang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pelanggaran & Prestasi -->
        <div class="card p-5 border-slate-200">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-3 flex items-center gap-2">
                <i class="bi bi-journal-text text-amber-600"></i>
                <span>Catatan Kedisiplinan & Prestasi</span>
            </h3>

            <div class="space-y-4">
                <!-- Prestasi -->
                <div>
                    <h4 class="text-[11px] font-bold uppercase text-amber-700 mb-2 flex items-center gap-1.5">
                        <i class="bi bi-trophy-fill"></i> Prestasi ({{ $student->merits->count() }})
                    </h4>
                    @if($student->merits->count() > 0)
                        <div class="space-y-2">
                            @foreach($student->merits->take(3) as $m)
                                <div class="p-2.5 bg-amber-50/50 border border-amber-100 rounded-xl text-xs flex justify-between items-center">
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $m->title }}</div>
                                        <div class="text-[10px] text-slate-500">{{ $m->level }} &bull; {{ $m->achievement_date->translatedFormat('d M Y') }}</div>
                                    </div>
                                    <span class="font-bold font-mono text-amber-700 bg-amber-100 px-2 py-0.5 rounded-md text-[11px]">
                                        +{{ $m->points }} Pt
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic">Belum ada catatan prestasi yang terdaftar.</p>
                    @endif
                </div>

                <!-- Pelanggaran -->
                <div class="pt-2 border-t border-slate-100">
                    <h4 class="text-[11px] font-bold uppercase text-rose-700 mb-2 flex items-center gap-1.5">
                        <i class="bi bi-journal-x"></i> Pelanggaran Tatib ({{ $student->violations->count() }})
                    </h4>
                    @if($student->violations->count() > 0)
                        <div class="space-y-2">
                            @foreach($student->violations->take(3) as $v)
                                <div class="p-2.5 bg-rose-50/50 border border-rose-100 rounded-xl text-xs flex justify-between items-center">
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $v->rule->name ?? 'Pelanggaran Tatib' }}</div>
                                        <div class="text-[10px] text-slate-500">{{ $v->incident_date->translatedFormat('d M Y') }} &bull; {{ $v->location }}</div>
                                    </div>
                                    <span class="font-bold font-mono text-rose-700 bg-rose-100 px-2 py-0.5 rounded-md text-[11px]">
                                        -{{ $v->points_deducted }} Pt
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-emerald-600 font-medium">Bebas pelanggaran tata tertib (Disiplin Terjaga).</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
