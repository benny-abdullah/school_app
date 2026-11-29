@extends('exports.layout_pdf')

@section('title', 'Direktori Akun Pengguna Sistem - SDN Kebonagung')
@section('doc_title', 'LAPORAN DIREKTORI MANAJEMEN AKUN PENGGUNA SISTEM')
@section('doc_subtitle')
    Sistem STAR-KIDS UPTD SDN Kebonagung Kota Pasuruan &bull; Dicetak: {{ date('d/m/Y H:i') }} WIB &bull; Total: {{ $users->count() }} Akun
@endsection

@section('content')
<!-- Ringkasan Statistik Eksekutif Akun Pengguna -->
<table style="width: 100%; margin-bottom: 12px; border-collapse: collapse; font-size: 8pt; background-color: #f8fafc; border: 1px solid #cbd5e1; table-layout: fixed;">
    <tr>
        <td style="padding: 6px 8px; border-right: 1px solid #e2e8f0; width: 16%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Total Akun</div>
            <div style="font-size: 11pt; font-weight: 900; color: #0f172a;">{{ $stats['total'] ?? $users->count() }}</div>
            <div style="font-size: 6.5pt; color: #64748b;">Pengguna Terdaftar</div>
        </td>
        <td style="padding: 6px 8px; border-right: 1px solid #e2e8f0; width: 16%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Kepala Sekolah</div>
            <div style="font-size: 11pt; font-weight: 900; color: #92400e;">{{ $stats['admin'] ?? $users->where('role', 'admin')->count() }}</div>
            <div style="font-size: 6.5pt; color: #92400e;">Super Admin</div>
        </td>
        <td style="padding: 6px 8px; border-right: 1px solid #e2e8f0; width: 16%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Operator TU</div>
            <div style="font-size: 11pt; font-weight: 900; color: #3730a3;">{{ $stats['operator'] ?? $users->where('role', 'operator')->count() }}</div>
            <div style="font-size: 6.5pt; color: #3730a3;">Staf Pelaksana</div>
        </td>
        <td style="padding: 6px 8px; border-right: 1px solid #e2e8f0; width: 18%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Guru / Wali Kelas</div>
            <div style="font-size: 11pt; font-weight: 900; color: #6b21a8;">{{ $stats['guru'] ?? $users->where('role', 'guru/walikelas')->count() }}</div>
            <div style="font-size: 6.5pt; color: #6b21a8;">Pendidik & Pembina</div>
        </td>
        <td style="padding: 6px 8px; border-right: 1px solid #e2e8f0; width: 18%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Orang Tua Murid</div>
            <div style="font-size: 11pt; font-weight: 900; color: #0369a1;">{{ $stats['ortu'] ?? $users->where('role', 'orangtua')->count() }}</div>
            <div style="font-size: 6.5pt; color: #0369a1;">Wali Peserta Didik</div>
        </td>
        <td style="padding: 6px 8px; width: 16%; text-align: center;">
            <div style="font-size: 7pt; color: #64748b; font-weight: bold; text-transform: uppercase;">Status Keaktifan</div>
            <div style="font-size: 9.5pt; font-weight: bold; color: #15803d;">
                {{ $stats['active'] ?? $users->where('status', 'active')->count() }} Aktif
            </div>
            @php $inact = $stats['inactive'] ?? $users->where('status', '!=', 'active')->count(); @endphp
            <div style="font-size: 6.5pt; color: {{ $inact > 0 ? '#b91c1c' : '#64748b' }};">
                {{ $inact }} Suspend / Nonaktif
            </div>
        </td>
    </tr>
</table>

<!-- Tabel Data Direktori Akun -->
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 4%;" class="text-center">No</th>
            <th style="width: 23%;">Nama Pengguna & Identitas</th>
            <th style="width: 14%;" class="text-center">Username / ID Login</th>
            <th style="width: 13%;" class="text-center">Role Akses</th>
            <th style="width: 20%;">Penugasan / Siswa Asuhan</th>
            <th style="width: 15%;">Kontak (Email / No. HP)</th>
            <th style="width: 11%;" class="text-center">Status Akun</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $idx => $user)
            <tr>
                <td class="text-center" style="font-weight: bold; color: #64748b;">{{ $idx + 1 }}</td>
                <td>
                    <div style="font-weight: bold; color: #0f172a; font-size: 8pt;">{{ $user->name }}</div>
                    @if($user->nip_nuptk || $user->nisn)
                        <div style="font-size: 7pt; color: #64748b; font-family: monospace; margin-top: 1px;">
                            ID: {{ $user->nip_nuptk ?? $user->nisn }}
                        </div>
                    @endif
                </td>
                <td class="text-center" style="font-family: monospace; font-size: 7.5pt; font-weight: bold; color: #334155;">
                    {{ $user->username ?? '-' }}
                </td>
                <td class="text-center">
                    @if($user->role === 'admin')
                        <span class="badge badge-admin">Kepala Sekolah</span>
                    @elseif($user->role === 'operator')
                        <span class="badge badge-operator">Operator TU</span>
                    @elseif($user->role === 'guru/walikelas')
                        <span class="badge badge-guru">Guru / Wali</span>
                    @elseif($user->role === 'orangtua')
                        <span class="badge badge-ortu">Orang Tua</span>
                    @else
                        <span class="badge">{{ strtoupper($user->role) }}</span>
                    @endif
                </td>
                <td style="font-size: 7.5pt;">
                    @if($user->role === 'admin')
                        <strong>Kepala UPTD SDN Kebonagung</strong>
                    @elseif($user->role === 'operator')
                        <span>Operator Data Pokok & Tatib</span>
                    @elseif($user->role === 'guru/walikelas')
                        @if($user->homeroomClassroom)
                            <strong style="color: #6b21a8;">Wali Kelas {{ $user->homeroomClassroom->code }}</strong>
                        @else
                            <span>{{ $user->position ?? ($user->additional_info['jabatan'] ?? 'Guru Pengajar') }}</span>
                        @endif
                    @elseif($user->role === 'orangtua')
                        @php
                            $childName = $user->additional_info['student_name'] ?? ($user->student?->name ?? null);
                            $childClass = $user->additional_info['classroom'] ?? ($user->student?->classroom?->code ?? null);
                        @endphp
                        @if($childName)
                            <span>Wali: <strong>{{ $childName }}</strong> @if($childClass)<span style="color: #64748b;">(Kls {{ $childClass }})</span>@endif</span>
                        @else
                            <span style="color: #94a3b8;">Wali Murid Terdaftar</span>
                        @endif
                    @else
                        <span>{{ $user->position ?? '-' }}</span>
                    @endif
                </td>
                <td style="font-size: 7.5pt; word-break: break-all;">
                    @if($user->phone)
                        <div><strong style="color: #334155;">WA:</strong> {{ $user->phone }}</div>
                    @endif
                    @if($user->email && !str_contains($user->email, 'dummy') && !str_contains($user->email, 'example'))
                        <div style="color: #64748b; font-size: 6.5pt;">{{ $user->email }}</div>
                    @endif
                    @if(!$user->phone && (!$user->email || str_contains($user->email, 'dummy')))
                        <span style="color: #94a3b8;">-</span>
                    @endif
                </td>
                <td class="text-center">
                    @if($user->status === 'active')
                        <span class="badge badge-active">AKTIF</span>
                    @else
                        <span class="badge badge-inactive">SUSPEND</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 20px; color: #94a3b8;">Tidak ada data pengguna ditemukan.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
