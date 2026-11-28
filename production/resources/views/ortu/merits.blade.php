@extends('layouts.app')

@section('title', 'Buku Portofolio Prestasi Anak - ' . $student->name)

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600 text-2xl font-bold shrink-0">
                <i class="bi bi-trophy-fill"></i>
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold mb-1">
                    <i class="bi bi-star-fill"></i> Portofolio Prestasi & Budi Pekerti
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Prestasi & Apresiasi Karakter Ananda</h1>
                <p class="text-xs text-slate-500">
                    Rekam jejak kejuaraan, piagam penghargaan, dan poin apresiasi ananda: <strong class="text-slate-800">{{ $student->name }}</strong> (Kelas {{ $student->classroom?->code ?? '-' }})
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('ortu.child.profile') }}" class="btn-outline-primary text-xs px-3.5 py-2 flex items-center gap-1.5 border border-slate-200">
                <i class="bi bi-person-vcard"></i> Biodata Lengkap
            </a>
            <a href="{{ route('ortu.dashboard') }}" class="btn-primary text-xs px-4 py-2 flex items-center gap-1.5 shadow-xs">
                <i class="bi bi-arrow-left"></i> Dasbor Presensi
            </a>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Prestasi Ananda -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="card p-5 bg-gradient-to-br from-amber-500/10 via-white to-white border-amber-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase text-amber-700">Total Penghargaan</span>
                <i class="bi bi-award-fill text-amber-500 text-xl"></i>
            </div>
            <div class="text-3xl font-black text-slate-900 mt-2">{{ $stats['total_awards'] }}</div>
            <p class="text-xs text-slate-500 mt-1">Sertifikat / Piagam Disahkan</p>
        </div>

        <div class="card p-5 bg-gradient-to-br from-purple-500/10 via-white to-white border-purple-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase text-purple-700">Total Poin Apresiasi</span>
                <i class="bi bi-stars text-purple-500 text-xl"></i>
            </div>
            <div class="text-3xl font-black text-purple-700 mt-2">+{{ $stats['total_points'] }} Poin</div>
            <p class="text-xs text-slate-500 mt-1">Akumulasi Bintang Kehormatan</p>
        </div>

        <div class="card p-5 bg-gradient-to-br from-emerald-500/10 via-white to-white border-emerald-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase text-emerald-700">Saldo Karakter Siswa</span>
                <i class="bi bi-shield-check text-emerald-500 text-xl"></i>
            </div>
            <div class="text-3xl font-black text-emerald-600 mt-2 font-mono">{{ $stats['balance'] }} <span class="text-sm font-bold text-slate-400">/ 100</span></div>
            <p class="text-xs text-slate-500 mt-1">Nilai Kedisiplinan & Sikap Aktif</p>
        </div>
    </div>

    <!-- Daftar Penghargaan / Sertifikat Prestasi -->
    <div class="card overflow-hidden">
        <div class="card-header flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Arsip Sertifikat & Piagam Kejuaraan</h2>
                <p class="text-xs text-slate-500">Seluruh dokumen penghargaan ananda yang telah divalidasi resmi oleh pihak sekolah</p>
            </div>
            <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                <i class="bi bi-patch-check-fill"></i> Terverifikasi Resmi
            </span>
        </div>

        <div class="p-6">
            @if($merits->isEmpty())
                <div class="text-center py-12 text-slate-400">
                    <i class="bi bi-trophy text-5xl block mb-3 text-slate-300"></i>
                    <p class="text-sm font-bold text-slate-600">Belum Ada Rekaman Prestasi Resmi</p>
                    <p class="text-xs text-slate-400 max-w-md mx-auto mt-1">
                        Capaian kejuaraan atau keteladanan karakter ananda akan otomatis tampil di halaman ini setelah divalidasi oleh Kepala Sekolah.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($merits as $m)
                        <div class="p-5 rounded-2xl border border-slate-200 hover:border-amber-300 bg-gradient-to-br from-white to-slate-50/50 shadow-2xs hover:shadow-xs transition space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center text-lg font-bold shrink-0">
                                        <i class="bi {{ $m->category_badge['icon'] }}"></i>
                                    </div>
                                    <div>
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold border {{ $m->category_badge['class'] }}">
                                            {{ $m->category_badge['label'] }}
                                        </span>
                                        <h3 class="font-extrabold text-sm text-slate-900 mt-1 leading-snug">{{ $m->title }}</h3>
                                    </div>
                                </div>
                                <span class="px-2 py-1 rounded-xl bg-purple-50 text-purple-700 font-black text-xs border border-purple-200 shrink-0">
                                    +{{ $m->points_reward }} Poin
                                </span>
                            </div>

                            <div class="text-xs text-slate-600 space-y-1 bg-white p-3 rounded-xl border border-slate-100">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Tingkat:</span>
                                    <span class="font-bold text-slate-800">{{ ucfirst($m->level) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Penyelenggara:</span>
                                    <span class="font-bold text-slate-800">{{ $m->organizer ?? 'SDN Kebonagung' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Tanggal:</span>
                                    <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($m->award_date)->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>

                            @if($m->certificate_photo)
                                <div class="pt-2">
                                    <a href="{{ asset('storage/' . $m->certificate_photo) }}" target="_blank" 
                                       class="btn-secondary text-xs w-full py-2 flex items-center justify-center gap-2 border border-slate-200 hover:border-amber-300">
                                        <i class="bi bi-image"></i>
                                        <span>Lihat Lampiran Foto Piagam / Medali</span>
                                    </a>
                                </div>
                            @endif

                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                                <span>Disahkan: <strong class="text-emerald-700">{{ $m->approver?->name ?? 'Kepala Sekolah' }}</strong></span>
                                <span class="text-emerald-600 font-semibold"><i class="bi bi-shield-check"></i> Sah Resmi</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
