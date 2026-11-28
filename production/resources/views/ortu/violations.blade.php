@extends('layouts.app')

@section('title', 'Buku Saku & Kedisiplinan Anak - ' . $student->name)

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 border border-rose-200 flex items-center justify-center text-rose-600 text-2xl font-bold shrink-0">
                <i class="bi bi-book-half"></i>
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-1">
                    <i class="bi bi-shield-check"></i> Buku Saku Karakter Siswa
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Kedisiplinan & Tata Tertib Ananda</h1>
                <p class="text-xs text-slate-500">
                    Memantau riwayat kedisiplinan, saldo poin tatib, dan catatan bimbingan karakter ananda: <strong class="text-slate-800">{{ $student->name }}</strong>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('ortu.child.profile') }}" class="btn-outline text-xs px-3.5 py-2 flex items-center gap-1.5">
                <i class="bi bi-person-vcard"></i> Biodata Lengkap Anak
            </a>
            <a href="{{ route('ortu.dashboard') }}" class="btn-primary text-xs px-4 py-2 flex items-center gap-1.5 shadow-xs">
                <i class="bi bi-arrow-left"></i> Dasbor Presensi
            </a>
        </div>
    </div>

    <!-- Poin Tatib Metric & Status Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Card 1: Saldo Poin Tatib Gauge (2 Cols) -->
        <div class="card p-6 lg:col-span-2 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="bi bi-award-fill text-rose-600"></i> Saldo Poin Karakter & Tata Tertib
                    </span>
                    <span class="text-xs font-bold text-slate-500">Standar Sekolah: 100 Poin</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="text-4xl font-black {{ $student->point_balance <= 50 ? 'text-rose-600' : ($student->point_balance <= 75 ? 'text-amber-600' : 'text-emerald-600') }} font-mono">
                            {{ $student->point_balance }} <span class="text-lg font-bold text-slate-400">/ 100 Poin</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            @if($student->point_balance >= 85)
                                <span class="text-emerald-700 font-bold"><i class="bi bi-emoji-smile-fill"></i> Predikat: Sangat Tertib & Teladan</span>
                            @elseif($student->point_balance >= 60)
                                <span class="text-amber-700 font-bold"><i class="bi bi-emoji-neutral-fill"></i> Predikat: Cukup Tertib (Perlu Perhatian)</span>
                            @else
                                <span class="text-rose-700 font-bold"><i class="bi bi-exclamation-triangle-fill"></i> Predikat: Dalam Pembinaan Khusus BK</span>
                            @endif
                        </p>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs space-y-1">
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-500">Total Pengurangan:</span>
                            <span class="font-mono font-bold text-rose-600">-{{ $stats['total_pt'] }} Poin</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-500">Insiden Tercatat:</span>
                            <span class="font-bold text-slate-800">{{ $stats['total_cas'] }} Kali</span>
                        </div>
                    </div>
                </div>

                <!-- Visual Bar Progress -->
                <div class="mt-5 space-y-1.5">
                    <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500">
                        <span>Tingkat Kepatuhan</span>
                        <span>{{ max(0, min(100, $student->point_balance)) }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="h-2.5 rounded-full transition-all duration-500 {{ $student->point_balance <= 50 ? 'bg-rose-500' : ($student->point_balance <= 75 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                            style="width: {{ max(0, min(100, $student->point_balance)) }}%"></div>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <span>Evaluasi Semester Ganjil 2025/2026</span>
                <span>SDN Kebonagung Kota Pasuruan</span>
            </div>
        </div>

        <!-- Card 2: Panduan Sistem Poin (1 Col) -->
        <div class="card p-5 bg-gradient-to-br from-slate-900 to-slate-800 text-white flex flex-col justify-between">
            <div>
                <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block mb-2">
                    <i class="bi bi-info-circle text-amber-400"></i> Ketentuan Poin Tatib
                </span>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Setiap peserta didik dibekali modal 100 Poin. Poin akan berkurang jika terjadi pelanggaran yang telah disetujui Kepala Sekolah.
                </p>
                <div class="space-y-1.5 text-[11px] mt-3 border-t border-slate-700 pt-3">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Batas Normal:</span>
                        <span class="font-bold text-emerald-400">76 - 100 Poin</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Peringatan 1 (SP-1):</span>
                        <span class="font-bold text-amber-400">&le; 75 Poin</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Peringatan 2 (SP-2):</span>
                        <span class="font-bold text-orange-400">&le; 50 Poin</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Panggilan Ortu (SP-3):</span>
                        <span class="font-bold text-rose-400">&le; 25 Poin</span>
                    </div>
                </div>
            </div>

            <div class="text-[10px] text-slate-400 mt-4 pt-2 border-t border-slate-700">
                Poin dapat dipulihkan melalui penambahan <em>Merit Points</em> prestasi akademik & budi pekerti terpuji.
            </div>
        </div>
    </div>

    <!-- Riwayat Catatan Pelanggaran Ananda (Approved Only) -->
    <div class="card overflow-hidden">
        <div class="card-header flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Riwayat Insiden Pelanggaran yang Terverifikasi</h2>
                <p class="text-xs text-slate-500">Daftar pelanggaran resmi ananda {{ $student->name }} yang telah disahkan oleh Kepala Sekolah</p>
            </div>
            <span class="text-xs font-bold text-slate-500">
                Total {{ $violations->count() }} Insiden
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">No</th>
                        <th>Tanggal Insiden</th>
                        <th>Pasal Tata Tertib</th>
                        <th>Kategori</th>
                        <th class="text-center w-28">Poin Minus</th>
                        <th>Kronologi & Catatan Guru</th>
                        <th>Tindakan Pembinaan Sekolah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($violations as $idx => $v)
                        <tr>
                            <td class="text-center font-bold text-slate-400 text-xs">{{ $idx + 1 }}</td>
                            <td>
                                <div class="font-bold text-slate-800 text-xs">
                                    {{ $v->incident_date ? $v->incident_date->translatedFormat('l, d F Y') : '-' }}
                                </div>
                                <div class="text-[11px] text-slate-400">{{ $v->location ?? 'Lingkungan Sekolah' }}</div>
                            </td>
                            <td>
                                <div class="font-bold text-slate-900 text-xs">{{ $v->rule->name ?? 'Pelanggaran Khusus' }}</div>
                                <span class="font-mono text-[10px] text-slate-500 font-bold">{{ $v->rule->code ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full border {{ $v->rule?->category_badge }}">
                                    {{ $v->rule->category ?? 'ringan' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="font-mono text-xs font-black text-rose-600 bg-rose-50 border border-rose-200 px-2 py-0.5 rounded-full">
                                    -{{ $v->points_deducted }} Pt
                                </span>
                            </td>
                            <td>
                                <div class="text-xs text-slate-700 leading-relaxed max-w-xs">
                                    {{ $v->description }}
                                </div>
                            </td>
                            <td>
                                <div class="text-xs text-emerald-800 font-medium">
                                    <i class="bi bi-check-circle text-emerald-600"></i> {{ $v->action_taken ?? 'Pembinaan oleh guru' }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-3">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-800">Catatan Perilaku Sangat Bersih</h3>
                                <p class="text-xs text-slate-500 max-w-md mx-auto mt-1">
                                    Alhamdulillah, ananda <strong>{{ $student->name }}</strong> tidak memiliki catatan pelanggaran tata tertib sekolah. Terus pertahankan kedisiplinan dan karakter terpuji ananda!
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
