@extends('exports.layout_pdf')

@section('title', 'Buku Induk Data Siswa - SDN Kebonagung')
@section('doc_title', 'DAFTAR NOMINATIF PESERTA DIDIK')
@section('doc_subtitle')
    Tahun Ajaran 2025/2026 &bull; {{ $currentClassroom ? 'Rombel ' . $currentClassroom->name : 'Seluruh Rombongan Belajar (28 Rombel)' }} &bull; Total: {{ $students->count() }} Siswa
@endsection

@section('content')
@php
    $groupedStudents = $currentClassroom 
        ? [$currentClassroom->id => $students] 
        : $students->groupBy('classroom_id');
@endphp

@foreach($groupedStudents as $classId => $classStudents)
    @php
        $cls = $classStudents->first()->classroom;
    @endphp

    <div style="{{ !$loop->first ? 'page-break-before: always; margin-top: 15px;' : '' }}">
        <!-- Header Banner Rombel -->
        <table style="width: 100%; margin-bottom: 8px; border-collapse: collapse; background-color: #f1f5f9; border-left: 4px solid #e11d48; table-layout: fixed;">
            <tr>
                <td style="padding: 5px 8px; font-weight: bold; color: #0f172a; font-size: 8.5pt; width: 60%;">
                    ROMBONGAN BELAJAR: KELAS {{ $cls?->code ?? '-' }} &bull; {{ $cls?->name ?? 'Kelas ' . ($cls?->code ?? '-') }}
                </td>
                <td style="padding: 5px 8px; text-align: right; color: #475569; font-size: 8pt; width: 40%;">
                    Wali Kelas: <strong>{{ $cls?->homeroomTeacher?->name ?? 'Belum Ditugaskan' }}</strong> &bull; Total: <strong>{{ $classStudents->count() }} Siswa</strong>
                </td>
            </tr>
        </table>

        <!-- Tabel Siswa Rombel Ini -->
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;" class="text-center">No</th>
                    <th style="width: 12%;" class="text-center">NISN</th>
                    <th style="width: 9%;" class="text-center">NIS</th>
                    <th style="width: 23%;">Nama Lengkap Peserta Didik</th>
                    <th style="width: 5%;" class="text-center">L/P</th>
                    <th style="width: 6%;" class="text-center">Kelas</th>
                    <th style="width: 17%;">Tempat, Tanggal Lahir</th>
                    <th style="width: 16%;">Nama Orang Tua / Wali</th>
                    <th style="width: 8%;" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($classStudents as $idx => $s)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center" style="font-family: monospace; font-size: 7.5pt;">{{ $s->nisn }}</td>
                        <td class="text-center" style="font-family: monospace; font-size: 7.5pt;">{{ $s->nis ?? '-' }}</td>
                        <td><strong>{{ $s->name }}</strong></td>
                        <td class="text-center">{{ $s->gender }}</td>
                        <td class="text-center">{{ $s->classroom->code ?? '-' }}</td>
                        <td style="font-size: 7pt;">
                            {{ $s->birth_place ?? '-' }}@if($s->birth_date), {{ \Carbon\Carbon::parse($s->birth_date)->format('d/m/Y') }}@endif
                        </td>
                        <td style="font-size: 7pt;">
                            <div>{{ $s->guardian_name ?? '-' }}</div>
                            @if($s->guardian_phone)
                                <div style="color: #64748b; font-size: 6.5pt;">WA: {{ $s->guardian_phone }}</div>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $s->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                {{ ucfirst($s->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endforeach
@endsection
