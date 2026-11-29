@extends('layouts.app')

@section('title', 'Profil GTK - ' . $gtk->name)

@section('content')
<div class="space-y-6">
    <!-- Header & Quick Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('gtk.index') }}" class="hover:text-rose-600 font-bold transition flex items-center gap-1">
                    <i class="bi bi-people-fill"></i> Direktori GTK
                </a>
                <span>&bull;</span>
                <span class="text-slate-800 font-bold">{{ $gtk->position ?? 'Tenaga Pendidik' }}</span>
                <span>&bull;</span>
                <span class="font-mono text-slate-600">NIP: {{ $gtk->nip_nuptk ?? '-' }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                {{ $gtk->name }}
            </h1>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('gtk.index') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <a href="{{ route('gtk.edit', $gtk->id) }}" class="btn-primary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-sm">
                <i class="bi bi-pencil-square"></i>
                <span>Edit Data GTK</span>
            </a>
        </div>
    </div>

    <!-- GTK Hero Card -->
    <div class="card p-6 border-slate-200 bg-white shadow-xs">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 text-center sm:text-left">
            <!-- Pas Foto -->
            <div class="relative shrink-0">
                @if($gtk->avatar)
                    <img src="{{ asset('storage/' . $gtk->avatar) }}" alt="{{ $gtk->name }}" 
                        class="w-28 h-36 object-cover rounded-2xl border-2 border-slate-200 shadow-sm bg-slate-50">
                @else
                    <div class="w-28 h-36 rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 flex flex-col items-center justify-center text-slate-400">
                        <i class="bi bi-person-fill text-4xl"></i>
                        <span class="text-[10px] font-bold mt-1 uppercase">Pas Foto</span>
                    </div>
                @endif
                <span class="absolute -bottom-2 -right-2 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $gtk->gender == 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                    {{ $gtk->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}
                </span>
            </div>

            <!-- Identitas Pokok -->
            <div class="flex-1 space-y-3">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                    <span class="px-2.5 py-1 bg-rose-50 border border-rose-200 text-rose-700 rounded-lg text-xs font-mono font-bold">
                        NIP: {{ $gtk->nip_nuptk ?? '-' }}
                    </span>
                    @if($gtk->nuptk)
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg text-xs font-mono font-semibold">
                            NUPTK: {{ $gtk->nuptk }}
                        </span>
                    @endif
                    <span class="px-2.5 py-1 bg-indigo-50 border border-indigo-200 text-indigo-700 rounded-lg text-xs font-bold">
                        {{ $gtk->position ?? 'Tenaga Pendidik' }}
                    </span>
                    <span class="px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-xs font-bold">
                        Status: {{ $gtk->employment_status ?? 'PNS' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center sm:text-left">
                        <div class="text-[10px] uppercase font-bold text-slate-400">Rombel Binaan</div>
                        <div class="text-sm font-bold text-indigo-700 mt-0.5">
                            {{ $gtk->homeroomClassroom ? 'Wali Kelas ' . $gtk->homeroomClassroom->code : 'Bukan Wali' }}
                        </div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center sm:text-left">
                        <div class="text-[10px] uppercase font-bold text-slate-400">Hak Akses Sistem</div>
                        <div class="text-xs font-bold text-slate-800 mt-0.5">
                            {{ $gtk->role_label }}
                        </div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center sm:text-left">
                        <div class="text-[10px] uppercase font-bold text-slate-400">Status Akun</div>
                        <div class="text-xs font-bold {{ $gtk->status === 'active' ? 'text-emerald-600' : 'text-rose-600' }} mt-0.5">
                            {{ $gtk->status === 'active' ? 'Aktif' : 'Dinonaktifkan' }}
                        </div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center sm:text-left">
                        <div class="text-[10px] uppercase font-bold text-slate-400">Jurnal Kinerja</div>
                        <div class="text-sm font-bold text-rose-600 mt-0.5">
                            {{ $performances->count() }} Tercatat
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Rinci & Kontak -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Biodata Kepegawaian -->
        <div class="card p-5 border-slate-200">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-2">
                <i class="bi bi-person-badge-fill text-rose-600"></i>
                <span>Data Kepegawaian & Instansi</span>
            </h3>

            <dl class="divide-y divide-slate-100 text-xs">
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Nama Lengkap & Gelar</dt>
                    <dd class="font-bold text-slate-800 text-right">{{ $gtk->name }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">NIP (Nomor Induk Pegawai)</dt>
                    <dd class="font-mono font-bold text-slate-800 text-right">{{ $gtk->nip_nuptk ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">NUPTK</dt>
                    <dd class="font-mono text-slate-800 text-right">{{ $gtk->nuptk ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Jabatan Utama</dt>
                    <dd class="font-bold text-indigo-700 text-right">{{ $gtk->position ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Status Kepegawaian</dt>
                    <dd class="font-bold text-slate-800 text-right">{{ $gtk->employment_status ?? 'PNS' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Unit Kerja</dt>
                    <dd class="font-bold text-slate-800 text-right">UPTD SDN Kebonagung Kota Pasuruan</dd>
                </div>
            </dl>
        </div>

        <!-- Akun & Kontak -->
        <div class="card p-5 border-slate-200">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-2">
                <i class="bi bi-shield-lock-fill text-indigo-600"></i>
                <span>Akun Sistem & Kontak Kedinasan</span>
            </h3>

            <dl class="divide-y divide-slate-100 text-xs">
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Username Login</dt>
                    <dd class="font-mono font-bold text-slate-800 text-right">{{ $gtk->username ?? $gtk->nip_nuptk }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Email Resmi</dt>
                    <dd class="text-slate-800 text-right font-mono">{{ $gtk->email ?? '-' }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500 font-medium">Nomor WhatsApp</dt>
                    <dd class="text-right">
                        @if($gtk->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $gtk->phone?->raw() ?? $gtk->phone) }}" target="_blank" 
                                class="inline-flex items-center gap-1 font-mono font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                                <i class="bi bi-whatsapp"></i> {{ $gtk->phone }}
                            </a>
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </dd>
                </div>
                <div class="py-2.5 flex justify-between items-center">
                    <dt class="text-slate-500 font-medium">Reset Kata Sandi</dt>
                    <dd class="text-right">
                        <form action="{{ route('gtk.reset-password', $gtk->id) }}" method="POST" class="inline" 
                            onsubmit="return confirm('Reset kata sandi akun {{ $gtk->name }} ke default NIP/NUPTK?');">
                            @csrf
                            <button type="submit" class="btn-secondary px-2.5 py-1 text-[11px] text-amber-700 hover:bg-amber-50 flex items-center gap-1">
                                <i class="bi bi-key-fill"></i> Reset ke NIP
                            </button>
                        </form>
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Riwayat E-Kinerja Terbaru -->
    <div class="card p-5 border-slate-200">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 flex items-center gap-2">
                <i class="bi bi-journal-bookmark-fill text-indigo-600"></i>
                <span>Riwayat Jurnal Kinerja Harian Terakhir</span>
            </h3>
            <span class="text-[11px] text-slate-400">10 Entri Terbaru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 uppercase text-[10px] font-bold">
                        <th class="py-2">Tanggal</th>
                        <th class="py-2">Waktu</th>
                        <th class="py-2">Kategori</th>
                        <th class="py-2">Judul Aktivitas</th>
                        <th class="py-2 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($performances as $p)
                        <tr>
                            <td class="py-2 font-mono text-slate-700">{{ $p->activity_date->translatedFormat('d/m/Y') }}</td>
                            <td class="py-2 font-mono text-indigo-700">{{ substr($p->start_time, 0, 5) }} - {{ substr($p->end_time, 0, 5) }}</td>
                            <td class="py-2 font-bold text-slate-800">{{ $p->category->name ?? '-' }}</td>
                            <td class="py-2 text-slate-700">{{ $p->title }}</td>
                            <td class="py-2 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold 
                                    {{ $p->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : 
                                       ($p->status === 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                    {{ strtoupper($p->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">
                                Belum ada catatan aktivitas jurnal kinerja yang diisi oleh GTK ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
