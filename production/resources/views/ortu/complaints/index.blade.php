@extends('layouts.app')

@section('title', 'Kanal Pengaduan Aman & Aspirasi - Portal Wali Murid')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center text-2xl font-bold shrink-0">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-1">
                    <i class="bi bi-incognito"></i> Kanal Pengaduan Rahasia & Terlindungi
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Kanal Pengaduan & Aspirasi Wali Murid</h1>
                <p class="text-xs text-slate-500">
                    Layanan pelaporan keluhan, perundungan (bullying), fasilitas, atau aspirasi yang terhubung langsung secara eksklusif ke Kepala Sekolah.
                </p>
            </div>
        </div>

        <a href="{{ route('ortu.complaints.create') }}" class="btn-primary px-4 py-2.5 text-xs font-bold flex items-center gap-2 shadow-xs shrink-0 cursor-pointer">
            <i class="bi bi-plus-circle-fill text-sm"></i>
            <span>Tulis Pengaduan Baru</span>
        </a>
    </div>

    <!-- Banner Jaminan Kerahasiaan & Anti-Diskriminasi -->
    <div class="p-4.5 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-rose-950 text-white shadow-md flex items-start gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-xl shrink-0 text-rose-300">
            <i class="bi bi-shield-check"></i>
        </div>
        <div class="text-xs space-y-1">
            <div class="font-extrabold text-sm text-white flex items-center gap-2">
                <span>Jaminan Kerahasiaan Penuh & Bebas dari Intimidasi</span>
                <span class="text-[9px] px-2 py-0.5 bg-rose-500/30 text-rose-200 rounded border border-rose-400/30 uppercase font-mono">ISO/IEC 27701</span>
            </div>
            <p class="text-slate-300 leading-relaxed">
                Seluruh isi laporan Anda bersifat rahasia dan <strong>HANYA dapat dibaca oleh Kepala Sekolah (Wahyu Agung Setiyawan, S.Pd.)</strong>. Wali kelas dan staf sekolah lainnya tidak memiliki akses ke kanal ini, demi menjamin kenyamanan belajar dan perlindungan penuh bagi ananda di sekolah.
            </p>
        </div>
    </div>

    <!-- Tabel Riwayat Pengaduan Saya -->
    <div class="card overflow-hidden">
        <div class="card-header flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Riwayat Pengaduan & Aspirasi Saya</h2>
                <p class="text-xs text-slate-500">Pantau perkembangan tindak lanjut resmi dari Kepala Sekolah secara berkala</p>
            </div>
            <span class="text-xs font-mono font-bold text-slate-500">
                Total {{ count($complaints) }} Laporan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-center w-12">No</th>
                        <th>Nomor Tiket & Tanggal</th>
                        <th>Kategori & Topik Pengaduan</th>
                        <th class="text-center">Sifat Laporan</th>
                        <th class="text-center">Status Tindak Lanjut</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints as $idx => $c)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="text-center text-slate-400 font-mono text-xs">{{ $idx + 1 }}</td>
                            <td>
                                <div class="font-mono text-xs font-extrabold text-rose-600">{{ $c->ticket_number }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $c->created_at->translatedFormat('d M Y, H:i') }} WIB
                                </div>
                            </td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border inline-block mb-1 {{ $c->category_badge['class'] }}">
                                    <i class="bi {{ $c->category_badge['icon'] }}"></i> {{ $c->category_badge['label'] }}
                                </span>
                                <div class="font-extrabold text-slate-900 line-clamp-1">{{ $c->title }}</div>
                                <div class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $c->description }}</div>
                            </td>
                            <td class="text-center">
                                @if($c->is_anonymous)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200" title="Identitas Anda dirahasiakan">
                                        <i class="bi bi-incognito"></i> Anonim
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        Terbuka
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $c->status_badge['class'] }}">
                                    <i class="bi {{ $c->status_badge['icon'] }}"></i> {{ $c->status_badge['label'] }}
                                </span>
                                @if($c->status === 'resolved')
                                    <span class="text-[10px] text-emerald-600 block mt-0.5 font-bold">Hasil Selesai Tersedia</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('ortu.complaints.show', $c->id) }}" class="btn-primary text-xs px-3 py-1.5 inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="bi bi-eye-fill"></i>
                                    <span>Lihat Hasil</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400">
                                <i class="bi bi-inbox text-4xl block mb-2 text-slate-300"></i>
                                Anda belum pernah mengirimkan laporan pengaduan atau aspirasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
