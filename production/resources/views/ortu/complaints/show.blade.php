@extends('layouts.app')

@section('title', 'Status Pengaduan ' . $complaint->ticket_number . ' - STAR-KIDS')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('ortu.complaints.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat Pengaduan
        </a>
        <span class="text-xs font-mono font-bold text-slate-400">Tiket: {{ $complaint->ticket_number }}</span>
    </div>

    <!-- Main Card Detail -->
    <div class="card overflow-hidden">
        <div class="card-header bg-gradient-to-r from-rose-500/10 via-white to-white p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $complaint->category_badge['class'] }}">
                    <i class="bi {{ $complaint->category_badge['icon'] }}"></i> {{ $complaint->category_badge['label'] }}
                </span>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight mt-1.5">{{ $complaint->title }}</h1>
                <div class="text-xs text-slate-500 mt-1">
                    Dikirim pada: <strong class="text-slate-700">{{ $complaint->created_at->translatedFormat('l, d F Y - H:i') }} WIB</strong>
                </div>
            </div>

            <div class="sm:text-right">
                <span class="px-3 py-1 rounded-full text-xs font-bold border inline-block {{ $complaint->status_badge['class'] }}">
                    <i class="bi {{ $complaint->status_badge['icon'] }}"></i> {{ $complaint->status_badge['label'] }}
                </span>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <!-- Isi Pengaduan / Kronologi -->
            <div>
                <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Uraian Kronologi Kejadian:</h2>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 text-xs leading-relaxed whitespace-pre-line">
                    {{ $complaint->description }}
                </div>
            </div>

            <!-- Detail Tambahan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                @if($complaint->incident_date)
                    <div class="p-3 bg-white border border-slate-200 rounded-xl">
                        <span class="text-slate-400 font-bold uppercase block text-[10px]">Waktu Kejadian</span>
                        <span class="font-extrabold text-slate-800">{{ $complaint->incident_date->translatedFormat('d F Y') }}</span>
                    </div>
                @endif
                @if($complaint->incident_location)
                    <div class="p-3 bg-white border border-slate-200 rounded-xl">
                        <span class="text-slate-400 font-bold uppercase block text-[10px]">Lokasi Kejadian</span>
                        <span class="font-extrabold text-slate-800">{{ $complaint->incident_location }}</span>
                    </div>
                @endif
            </div>

            <!-- Foto Bukti Awal dari Orang Tua -->
            @if($complaint->attachment_photo)
                <div>
                    <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto Bukti yang Anda Lampirkan:</h2>
                    <div class="border border-slate-200 rounded-2xl p-2 bg-slate-50 max-h-72 overflow-hidden flex justify-center">
                        <img src="{{ asset('storage/' . $complaint->attachment_photo) }}" alt="Bukti Pengaduan" class="max-h-64 object-contain rounded-xl shadow-2xs">
                    </div>
                </div>
            @endif

            <!-- HASIL TINDAK LANJUT RESMI DARI KEPALA SEKOLAH -->
            @if($complaint->status === 'resolved')
                <div class="p-5 rounded-2xl bg-gradient-to-br from-emerald-50 via-white to-emerald-50/30 border-2 border-emerald-300 shadow-xs space-y-4">
                    <div class="flex items-center gap-3 border-b border-emerald-200/80 pb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-xl shrink-0 shadow-xs">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Hasil Tindak Lanjut Resmi</span>
                            <h3 class="text-base font-extrabold text-slate-900">Penyelesaian oleh Kepala Sekolah</h3>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div>
                            <span class="font-bold text-slate-700 block mb-1">Tindakan Nyata yang Dilakukan Sekolah:</span>
                            <div class="p-3.5 rounded-xl bg-white border border-emerald-200 text-slate-800 leading-relaxed whitespace-pre-line font-medium shadow-2xs">
                                {{ $complaint->action_taken }}
                            </div>
                        </div>

                        <!-- Foto Bukti Dukung Tindak Lanjut -->
                        @if($complaint->follow_up_evidence)
                            <div>
                                <span class="font-bold text-slate-700 block mb-1.5">Foto Bukti Dukung Penyelesaian (Berita Acara / Dokumentasi):</span>
                                <div class="border border-emerald-200 rounded-xl p-2 bg-white max-h-80 overflow-hidden flex justify-center shadow-2xs">
                                    <img src="{{ asset('storage/' . $complaint->follow_up_evidence) }}" alt="Bukti Tindak Lanjut" class="max-h-72 object-contain rounded-lg">
                                </div>
                            </div>
                        @endif

                        <div class="pt-2 text-[11px] text-emerald-800 flex items-center justify-between">
                            <span>Ditangani oleh: <strong>{{ $complaint->handler?->name ?? 'Wahyu Agung Setiyawan, S.Pd.' }}</strong></span>
                            <span>Diselesaikan: <strong>{{ $complaint->resolved_at?->translatedFormat('d F Y, H:i') }} WIB</strong></span>
                        </div>
                    </div>
                </div>
            @elseif($complaint->status === 'in_investigation')
                <div class="p-4.5 rounded-2xl bg-blue-50 border border-blue-200 flex items-start gap-3 text-xs text-blue-900">
                    <i class="bi bi-hourglass-split text-2xl text-blue-600 shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="font-bold block text-sm mb-0.5">Laporan Sedang Dalam Proses Penelaahan & Investigasi</strong>
                        <span>Kepala Sekolah telah menerima laporan Anda dan saat ini sedang melakukan koordinasi serta investigasi tertutup untuk mengambil tindakan terbaik bagi ananda. Hasil tindak lanjut akan segera ditampilkan di halaman ini.</span>
                    </div>
                </div>
            @elseif($complaint->status === 'pending')
                <div class="p-4.5 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-3 text-xs text-amber-900">
                    <i class="bi bi-clock-history text-2xl text-amber-600 shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="font-bold block text-sm mb-0.5">Menunggu Pembacaan oleh Kepala Sekolah</strong>
                        <span>Laporan Anda telah berhasil masuk ke antrean khusus Kepala Sekolah dan dijamin kerahasiaannya dari pihak lain.</span>
                    </div>
                </div>
            @else
                <div class="p-4.5 rounded-2xl bg-slate-100 border border-slate-200 flex items-start gap-3 text-xs text-slate-700">
                    <i class="bi bi-x-circle text-2xl text-slate-500 shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="font-bold block text-sm mb-0.5">Laporan Ditolak / Tidak Ditemukan Pelanggaran</strong>
                        <span>Setelah dilakukan penelusuran fakta oleh pihak sekolah, laporan ini dinyatakan tidak memenuhi kriteria pelanggaran atau telah diklarifikasi secara terpisah.</span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
