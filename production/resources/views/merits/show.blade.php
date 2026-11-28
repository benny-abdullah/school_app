@extends('layouts.app')

@section('title', 'Detail Capaian Prestasi Siswa - STAR-KIDS')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('merits.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Direktori Prestasi
        </a>
        <span class="text-xs font-semibold text-slate-400">Arsip Resmi Portofolio Kesiswaan</span>
    </div>

    <!-- Main Card -->
    <div class="card overflow-hidden">
        <div class="card-header bg-gradient-to-r from-amber-500/10 via-white to-white p-6 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-2xl shadow-sm">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $merit->category_badge['class'] }}">
                        <i class="bi {{ $merit->category_badge['icon'] }}"></i> {{ $merit->category_badge['label'] }}
                    </span>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight mt-1">{{ $merit->title }}</h1>
                </div>
            </div>

            <div class="text-right">
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $merit->status_badge['class'] }}">
                    <i class="bi {{ $merit->status_badge['icon'] }}"></i> {{ $merit->status_badge['label'] }}
                </span>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <!-- Student Profile Badge -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-xl font-bold text-slate-600 shadow-2xs">
                        🎓
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase">Peserta Didik Berprestasi</div>
                        <div class="text-base font-extrabold text-slate-900">{{ $merit->student?->name }}</div>
                        <div class="text-xs text-slate-500 font-mono">
                            NISN: {{ $merit->student?->nisn }} &bull; Rombel {{ $merit->student?->classroom?->name }}
                        </div>
                    </div>
                </div>

                <div class="sm:text-right">
                    <div class="text-xs font-bold text-slate-400 uppercase">Apresiasi Nilai Karakter</div>
                    <div class="text-xl font-black text-purple-700 mt-0.5">+{{ $merit->points_reward }} Merit Points</div>
                    <div class="text-[11px] text-slate-500">Saldo tatib siswa: <strong class="text-slate-800">{{ $merit->student?->point_balance }} Poin</strong></div>
                </div>
            </div>

            <!-- Detail Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-3.5 bg-white border border-slate-200 rounded-xl space-y-1">
                    <span class="text-slate-400 font-bold uppercase block text-[10px]">Tingkat Wilayah</span>
                    <span class="font-extrabold text-slate-800 text-sm">{{ ucfirst($merit->level) }}</span>
                </div>

                <div class="p-3.5 bg-white border border-slate-200 rounded-xl space-y-1">
                    <span class="text-slate-400 font-bold uppercase block text-[10px]">Tanggal Penghargaan</span>
                    <span class="font-extrabold text-slate-800 text-sm">{{ \Carbon\Carbon::parse($merit->award_date)->translatedFormat('l, d F Y') }}</span>
                </div>

                <div class="p-3.5 bg-white border border-slate-200 rounded-xl space-y-1">
                    <span class="text-slate-400 font-bold uppercase block text-[10px]">Lembaga Penyelenggara</span>
                    <span class="font-extrabold text-slate-800 text-sm">{{ $merit->organizer ?? 'SDN Kebonagung' }}</span>
                </div>

                <div class="p-3.5 bg-white border border-slate-200 rounded-xl space-y-1">
                    <span class="text-slate-400 font-bold uppercase block text-[10px]">Dicatat Oleh</span>
                    <span class="font-extrabold text-slate-800 text-sm">{{ $merit->reporter?->name ?? 'Petugas Sekolah' }}</span>
                </div>
            </div>

            @if($merit->description)
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-xs font-bold text-slate-600 block mb-1">Catatan & Uraian Capaian:</span>
                    <p class="text-xs text-slate-700 leading-relaxed">{{ $merit->description }}</p>
                </div>
            @endif

            <!-- Certificate Photo Preview -->
            @if($merit->certificate_photo)
                <div>
                    <span class="text-xs font-bold text-slate-700 block mb-2">Dokumentasi Piagam / Sertifikat Resmi:</span>
                    <div class="border border-slate-200 rounded-2xl p-2 bg-slate-100 flex justify-center overflow-hidden max-h-96">
                        <img src="{{ asset('storage/' . $merit->certificate_photo) }}" alt="Piagam {{ $merit->title }}" class="max-h-92 object-contain rounded-xl shadow-xs">
                    </div>
                </div>
            @endif

            <!-- Approval Status Details -->
            @if($merit->approval_status === 'approved')
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2.5 text-emerald-800">
                        <i class="bi bi-shield-fill-check text-xl text-emerald-600"></i>
                        <div>
                            <div class="font-bold">Telah Disahkan Resmi oleh Kepala Sekolah</div>
                            <div class="text-[11px] text-emerald-700">Oleh: {{ $merit->approver?->name ?? 'Kepala Sekolah' }} pada {{ $merit->approved_at?->translatedFormat('d F Y H:i') }} WIB</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 bg-white font-mono font-bold rounded-lg text-emerald-700 shadow-2xs border border-emerald-200">
                        STATUS VALID
                    </span>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
