@extends('layouts.app')

@section('title', 'Ekstrakurikuler Ananda - UPTD SDN Kebonagung')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-2">
                <i class="bi bi-stars"></i> Pengembangan Minat & Bakat Anak
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Ekstrakurikuler Ananda</h1>
            <p class="text-xs text-slate-500 mt-1">
                Pantau keikutsertaan kegiatan non-akademik, status pendaftaran, serta catatan presensi ananda <strong class="text-slate-800">{{ $student?->name ?? 'Ananda' }}</strong> (Kelas {{ $student?->classroom?->code ?? '-' }}).
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('ortu.extracurriculars.create') }}" class="btn-primary px-4 py-2 text-xs flex items-center gap-2 shadow-xs cursor-pointer">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Daftarkan Ekskul Baru</span>
            </a>
        </div>
    </div>

    <!-- Identitas Siswa Singkat -->
    @if($student)
        <div class="card p-4 bg-gradient-to-r from-rose-50/40 via-white to-indigo-50/40 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-black text-lg border-2 border-white shadow-xs">
                    {{ substr($student->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">{{ $student->name }}</h2>
                    <div class="text-xs text-slate-500 flex items-center gap-2 mt-0.5">
                        <span class="font-mono">NISN: {{ $student->nisn }}</span>
                        <span>&bull;</span>
                        <span class="font-bold text-indigo-700">Kelas {{ $student->classroom?->code ?? '-' }}</span>
                        <span>&bull;</span>
                        <span>Wali Kelas: {{ $student->classroom?->homeroomTeacher?->name ?? 'Bpk/Ibu Guru' }}</span>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <span class="text-[11px] font-bold text-slate-500 uppercase block">Total Pendaftaran</span>
                <span class="text-xl font-extrabold text-indigo-700">{{ $enrollments->count() }} Kegiatan</span>
            </div>
        </div>
    @endif

    <!-- Daftar Ekstrakurikuler yang Diikuti Ananda -->
    <div class="space-y-4">
        <h2 class="text-sm font-black uppercase text-slate-600 tracking-wider flex items-center gap-2">
            <i class="bi bi-trophy-fill text-amber-500"></i> Status Pendaftaran & Riwayat Presensi
        </h2>

        @forelse($enrollments as $enrollment)
            @php
                $ekskul = $enrollment->extracurricular;
                $attendances = $enrollment->attendances;
                $hadirCount = $attendances->where('status', 'Hadir')->count();
                $totalSessions = $attendances->count();
            @endphp
            <div class="card p-5 border border-slate-200 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700">
                                {{ $ekskul?->category }}
                            </span>
                            <span class="text-xs font-mono font-bold text-slate-400">{{ $ekskul?->code }}</span>
                        </div>
                        <h4 class="text-lg font-extrabold text-slate-900 mt-1">{{ $ekskul?->name }}</h4>
                        <div class="text-xs text-slate-500 mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span><i class="bi bi-clock"></i> {{ $ekskul?->schedule_formatted }}</span>
                            <span>&bull;</span>
                            <span><i class="bi bi-geo-alt"></i> {{ $ekskul?->location }}</span>
                            <span>&bull;</span>
                            <span><i class="bi bi-person-badge"></i> {{ $ekskul?->instructor_name }}</span>
                        </div>
                    </div>

                    <!-- Status Pengesahan -->
                    <div class="flex flex-col sm:items-end gap-1.5">
                        @if($enrollment->final_status === 'approved')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800">
                                <i class="bi bi-patch-check-fill text-emerald-600"></i> Disahkan Resmi Kepala Sekolah
                            </span>
                            <span class="text-[10px] text-slate-400">Ananda aktif mengikuti kegiatan</span>
                        @elseif($enrollment->final_status === 'rejected')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-800">
                                <i class="bi bi-x-circle-fill"></i> Pendaftaran Tidak Disetujui
                            </span>
                            <span class="text-[11px] text-rose-600 font-medium">
                                Alasan: {{ $enrollment->admin_notes ?: ($enrollment->homeroom_notes ?: 'Kuota penuh.') }}
                            </span>
                        @elseif($enrollment->homeroom_status === 'approved')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                <i class="bi bi-hourglass-split"></i> Disetujui Wali Kelas &bull; Menunggu Kepsek
                            </span>
                            <span class="text-[10px] text-slate-400">Tahap 1 lolos, menunggu pengesahan akhir</span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                <i class="bi bi-clock-history"></i> Menunggu Verifikasi Wali Kelas
                            </span>
                            <form action="{{ route('ortu.extracurriculars.cancel', $enrollment) }}" method="POST" onsubmit="return confirm('Batalkan usulan pendaftaran ekskul ini?')" class="mt-1">
                                @csrf
                                <button type="submit" class="text-[11px] text-rose-600 hover:text-rose-700 underline font-semibold">
                                    Batalkan Usulan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Riwayat Presensi Ananda pada Ekskul Ini -->
                @if($enrollment->final_status === 'approved')
                    <div class="bg-slate-50/70 p-4 rounded-xl border border-slate-100">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                <i class="bi bi-calendar-check text-emerald-600"></i> Catatan Presensi Pertemuan
                            </span>
                            <span class="text-xs font-extrabold text-slate-700">
                                Tingkat Kehadiran: <strong class="text-emerald-600">{{ $hadirCount }} / {{ $totalSessions }} Sesi</strong>
                            </span>
                        </div>

                        @if($totalSessions > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-2">
                                @foreach($attendances as $att)
                                    <div class="p-2.5 rounded-lg border text-center {{ $att->status === 'Hadir' ? 'bg-emerald-50 border-emerald-200' : ($att->status === 'Izin' ? 'bg-amber-50 border-amber-200' : ($att->status === 'Sakit' ? 'bg-blue-50 border-blue-200' : 'bg-rose-50 border-rose-200')) }}">
                                        <div class="text-[10px] font-bold text-slate-500">{{ $att->session?->session_date?->format('d/m/Y') }}</div>
                                        <div class="text-xs font-extrabold mt-0.5 {{ $att->status === 'Hadir' ? 'text-emerald-700' : ($att->status === 'Izin' ? 'text-amber-700' : ($att->status === 'Sakit' ? 'text-blue-700' : 'text-rose-700')) }}">
                                            {{ $att->status }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-slate-400 italic">Belum ada sesi latihan yang diselenggarakan pada semester ini.</p>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div class="card p-12 text-center">
                <i class="bi bi-stars text-4xl text-slate-300"></i>
                <h3 class="text-sm font-extrabold text-slate-800 mt-2">Ananda Belum Mendaftar Ekstrakurikuler</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                    Kembangkan bakat, kepemimpinan, dan kreativitas putra-putri tercinta dengan mendaftarkan ananda ke program ekstrakurikuler SDN Kebonagung.
                </p>
                <div class="mt-4">
                    <a href="{{ route('ortu.extracurriculars.create') }}" class="btn-primary px-4 py-2 text-xs inline-flex items-center gap-1.5 shadow-xs">
                        <i class="bi bi-plus-circle-fill"></i> Pilih Ekstrakurikuler
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
