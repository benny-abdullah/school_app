@extends('layouts.app')

@section('title', 'Lembar Izin Keluar Gerbang - ' . $gatePass->pass_number)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between no-print">
        <a href="{{ route('gate_passes.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Rekap Gate Pass
        </a>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="btn-secondary px-3.5 py-1.5 text-xs flex items-center gap-1.5 cursor-pointer shadow-xs border border-slate-200">
                <i class="bi bi-printer"></i> Cetak Lembar Izin
            </button>
            @if($gatePass->status === 'issued')
                <form method="POST" action="{{ route('gate_passes.depart', $gatePass->id) }}" onsubmit="return confirm('Konfirmasi ananda {{ $gatePass->student?->name }} resmi keluar gerbang?')">
                    @csrf
                    <button type="submit" class="btn-primary px-3.5 py-1.5 text-xs flex items-center gap-1.5 cursor-pointer shadow-xs">
                        <i class="bi bi-box-arrow-right"></i> Konfirmasi Buka Gerbang
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Official Gate Pass Printable Card -->
    <div class="card p-6 sm:p-8 bg-white border-2 border-slate-200 shadow-md relative overflow-hidden print:border-none print:shadow-none print:p-0">
        <!-- School Header Kop -->
        <div class="flex items-center gap-4 border-b-2 border-slate-900 pb-4 mb-5">
            <img src="{{ asset('images/logo_sdnkebonagung.jpeg') }}" alt="Logo" class="w-14 h-14 object-contain">
            <div class="flex-1 text-center pr-10">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">PEMERINTAH KOTA PASURUAN &bull; DINAS PENDIDIKAN DAN KEBUDAYAAN</div>
                <div class="text-base sm:text-lg font-black text-slate-900 tracking-tight">UPTD SATUAN PENDIDIKAN FORMAL SDN KEBONAGUNG</div>
                <div class="text-[10px] text-slate-500">Jl. Panglima Sudirman No. 343 Kota Pasuruan, Jawa Timur &bull; NSS: 101056303001 &bull; NPSN: 20535433</div>
            </div>
        </div>

        <!-- Title & Pass Number -->
        <div class="text-center mb-6">
            <div class="inline-block px-4 py-1 rounded-full bg-slate-100 text-slate-800 font-extrabold text-xs uppercase tracking-wider mb-1">
                SURAT IZIN KELUAR LINGKUNGAN SEKOLAH (GATE PASS)
            </div>
            <div class="font-mono text-sm font-extrabold text-rose-600 tracking-wider">
                NOMOR: {{ $gatePass->pass_number }}
            </div>
        </div>

        <!-- Student & Escort Details Box -->
        <div class="space-y-4 text-xs">
            <div class="grid grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Peserta Didik:</span>
                    <span class="text-sm font-extrabold text-slate-900 block mt-0.5">{{ $gatePass->student?->name }}</span>
                    <span class="font-mono text-slate-600">NISN: {{ $gatePass->student?->nisn }}</span> &bull; 
                    <span class="font-bold text-rose-700">Kelas {{ $gatePass->student?->classroom?->name }}</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Status Pengawalan Gerbang:</span>
                    <span class="mt-1 inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $gatePass->status_badge['class'] }}">
                        {{ $gatePass->status_badge['label'] }}
                    </span>
                    @if($gatePass->actual_departure_time)
                        <div class="text-[11px] font-bold text-emerald-700 mt-1">
                            Pukul: {{ substr($gatePass->actual_departure_time, 0, 5) }} WIB
                        </div>
                    @endif
                </div>
            </div>

            <table class="w-full text-xs">
                <tr class="border-b border-slate-100">
                    <td class="py-2 font-bold text-slate-500 w-44">Alasan Izin Keluar</td>
                    <td class="py-2 text-slate-900">
                        <span class="px-2 py-0.5 rounded-md font-bold {{ $gatePass->reason_badge['class'] }}">
                            {{ $gatePass->reason_badge['label'] }}
                        </span>
                    </td>
                </tr>
                <tr class="border-b border-slate-100">
                    <td class="py-2 font-bold text-slate-500">Estimasi Jam Pulang</td>
                    <td class="py-2 font-mono font-bold text-slate-900">{{ substr($gatePass->departure_time, 0, 5) }} WIB</td>
                </tr>
                <tr class="border-b border-slate-100">
                    <td class="py-2 font-bold text-slate-500">Nama Penjemput / Pendamping</td>
                    <td class="py-2 font-bold text-slate-900">{{ $gatePass->escort_name }} ({{ $gatePass->escort_relation }})</td>
                </tr>
                <tr class="border-b border-slate-100">
                    <td class="py-2 font-bold text-slate-500">Nomor Telepon Penjemput</td>
                    <td class="py-2 font-mono text-slate-700">{{ $gatePass->escort_phone ?? '-' }}</td>
                </tr>
                @if($gatePass->notes)
                    <tr class="border-b border-slate-100">
                        <td class="py-2 font-bold text-slate-500">Catatan Khusus</td>
                        <td class="py-2 text-slate-700 leading-relaxed">{{ $gatePass->notes }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <!-- Signature Section -->
        <div class="grid grid-cols-2 gap-6 mt-8 pt-6 border-t border-slate-200 text-center text-xs">
            <div>
                <span class="text-slate-400 block mb-1">Guru Piket / Wali Kelas Penerbit:</span>
                <div class="font-extrabold text-slate-900 mt-12 underline">{{ $gatePass->issuer?->name ?? 'Guru Piket' }}</div>
                <div class="text-[10px] text-slate-500">NIP: {{ $gatePass->issuer?->nip_nuptk ?? '-' }}</div>
            </div>

            <div>
                <span class="text-slate-400 block mb-1">Petugas Jaga Gerbang (Satpam):</span>
                <div class="font-extrabold text-slate-900 mt-12 underline">{{ $gatePass->gateOperator?->name ?? 'Petugas Gerbang' }}</div>
                <div class="text-[10px] text-slate-500">
                    {{ $gatePass->actual_departure_time ? 'Terverifikasi Pukul ' . substr($gatePass->actual_departure_time, 0, 5) . ' WIB' : 'Menunggu Siswa di Pos' }}
                </div>
            </div>
        </div>

        <div class="mt-6 pt-3 border-t border-slate-100 text-[10px] text-slate-400 text-center">
            STAR-KIDS Sistem Keamanan Presensi & Tata Tertib SDN Kebonagung &bull; Diterbitkan otomatis pada {{ $gatePass->created_at->format('d/m/Y H:i:s') }} WIB
        </div>
    </div>
</div>
@endsection
