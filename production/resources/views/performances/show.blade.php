@extends('layouts.app')

@section('title', 'Detail Laporan Kinerja - ' . $performance->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 border border-rose-200 text-rose-700">
                    <i class="bi bi-file-earmark-check-fill"></i> Rincian Jurnal Kinerja
                </span>
                <span class="text-xs text-slate-400">&bull; ID #{{ $performance->id }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $performance->title }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                Oleh: <strong class="text-slate-800">{{ $performance->user->name }}</strong> ({{ $performance->user->nip_nuptk ?? 'GTK' }})
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.performances.verification') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5">
                    <i class="bi bi-arrow-left"></i> Kembali ke Verifikasi
                </a>
            @else
                <a href="{{ route('performances.index') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5">
                    <i class="bi bi-arrow-left"></i> Kembali ke Jurnal
                </a>
            @endif
        </div>
    </div>

    <!-- Main Detail Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Kolom Kiri (2 Kolom): Detail & Uraian -->
        <div class="md:col-span-2 space-y-6">
            <!-- Informasi Pokok Kegiatan -->
            <div class="card p-6 space-y-4">
                <h3 class="text-xs font-black uppercase text-slate-700 tracking-wider flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i class="bi bi-info-circle text-rose-600"></i> Informasi Pelaksanaan Kegiatan
                </h3>

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[11px] font-bold uppercase">Tanggal Kegiatan</span>
                        <strong class="text-slate-800 text-sm">{{ $performance->activity_date->translatedFormat('l, d F Y') }}</strong>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[11px] font-bold uppercase">Waktu & Durasi</span>
                        <strong class="text-indigo-700 text-sm font-mono">{{ $performance->time_range_formatted }}</strong>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[11px] font-bold uppercase">Kategori Kedinasan</span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 mt-0.5">
                            {{ $performance->category?->name ?? 'Kegiatan Dinas' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[11px] font-bold uppercase">Lokasi Kegiatan</span>
                        <span class="text-slate-800 font-bold flex items-center gap-1 mt-0.5">
                            <i class="bi bi-geo-alt-fill text-rose-500"></i> {{ $performance->location_tag ?? 'Lingkungan Sekolah' }}
                        </span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <span class="text-slate-400 block text-[11px] font-bold uppercase mb-1">Uraian Rincian & Capaian Hasil (Output)</span>
                    <div class="p-4 bg-slate-50 rounded-xl text-xs text-slate-700 leading-relaxed whitespace-pre-line border border-slate-200/80">
                        {{ $performance->description }}
                    </div>
                </div>
            </div>

            <!-- Panel Status & Jejak Audit Pengesahan -->
            <div class="card p-6 space-y-3">
                <h3 class="text-xs font-black uppercase text-slate-700 tracking-wider flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i class="bi bi-shield-check text-rose-600"></i> Status Pengesahan Kepala Sekolah
                </h3>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-500">Status Saat Ini:</span>
                    <div>
                        @if($performance->status === 'pending')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-50 border border-amber-200 text-amber-700 animate-pulse">
                                <i class="bi bi-hourglass-split"></i> Menunggu Verifikasi Kepala Sekolah
                            </span>
                        @elseif($performance->status === 'approved')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 border border-emerald-200 text-emerald-700">
                                <i class="bi bi-check-circle-fill"></i> Disahkan Resmi oleh Kepala Sekolah
                            </span>
                        @elseif($performance->status === 'rejected')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-rose-50 border border-rose-200 text-rose-700">
                                <i class="bi bi-x-circle-fill"></i> Perlu Perbaikan (Ditolak)
                            </span>
                        @endif
                    </div>
                </div>

                @if($performance->approved_at)
                    <div class="text-[11px] text-slate-400 flex items-center justify-between pt-1">
                        <span>Waktu Tindakan:</span>
                        <span class="font-mono">{{ $performance->approved_at->translatedFormat('d F Y, H:i') }} WIB</span>
                    </div>
                    <div class="text-[11px] text-slate-400 flex items-center justify-between">
                        <span>Pejabat Penilai:</span>
                        <strong>{{ $performance->approver?->name ?? 'Wahyu Agung Setiyawan, S.Pd.' }}</strong>
                    </div>
                @endif

                @if($performance->approval_notes)
                    <div class="p-3 rounded-xl text-xs mt-2 {{ $performance->status === 'rejected' ? 'bg-rose-50 border border-rose-200 text-rose-700' : 'bg-slate-50 border border-slate-200 text-slate-700' }}">
                        <strong class="block text-[11px] uppercase tracking-wider mb-0.5">Catatan Evaluasi Pimpinan:</strong>
                        {{ $performance->approval_notes }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan (1 Kolom): Bukti Foto & Profil Guru -->
        <div class="space-y-6">
            <!-- Kartu Bukti Foto / Selfie -->
            <div class="card p-5 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h4 class="text-xs font-black uppercase text-slate-700 tracking-wider flex items-center gap-1.5">
                        <i class="bi bi-camera-fill text-rose-600"></i> Bukti Fisik Kegiatan
                    </h4>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">
                        {{ $performance->capture_method === 'camera_selfie' ? 'Kamera Selfie' : 'Upload Berkas' }}
                    </span>
                </div>

                <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-900 group">
                    <a href="{{ $performance->photo_url }}" target="_blank" title="Klik untuk membuka ukuran penuh">
                        <img src="{{ $performance->photo_url }}" alt="Bukti Foto Kegiatan" class="w-full h-auto object-cover group-hover:scale-102 transition-transform duration-200">
                    </a>
                </div>
                <p class="text-[10px] text-slate-400 text-center">Klik foto untuk melihat dalam resolusi penuh.</p>
            </div>

            <!-- Profil Guru Pelapor -->
            <div class="card p-5 space-y-3">
                <h4 class="text-xs font-black uppercase text-slate-700 tracking-wider flex items-center gap-1.5 border-b border-slate-100 pb-2">
                    <i class="bi bi-person-badge-fill text-indigo-600"></i> Profil Pelapor
                </h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Nama Lengkap:</span>
                        <strong class="text-slate-800">{{ $performance->user->name }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">NIP / NUPTK:</span>
                        <span class="font-mono text-slate-700">{{ $performance->user->nip_nuptk ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Penugasan / Rombel:</span>
                        <span class="text-slate-700 font-bold">
                            @if($performance->user->homeroomClassroom)
                                Wali Kelas {{ $performance->user->homeroomClassroom->code }}
                            @else
                                {{ $performance->user->position ?? 'Tenaga Pendidik / Staf' }}
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
