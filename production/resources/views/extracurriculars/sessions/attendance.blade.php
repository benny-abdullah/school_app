@extends('layouts.app')

@section('title', 'Lembar Presensi - ' . $session->extracurricular->name)

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 border border-rose-200 text-rose-700">
                    <i class="bi bi-calendar-event"></i> {{ $session->extracurricular->name }}
                </span>
                <span class="text-xs font-mono font-bold text-slate-400">{{ $session->extracurricular->code }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Lembar Presensi Sesi Latihan</h1>
            <p class="text-xs text-slate-500 mt-1">
                Tanggal: <strong class="text-slate-800">{{ $session->session_date->translatedFormat('l, d F Y') }}</strong> ({{ $session->start_time }} - {{ $session->end_time }} WIB) &bull; Pembina: <strong class="text-slate-800">{{ $session->instructor_present }}</strong>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('extracurriculars.sessions.attendance.pdf', $session) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50" target="_blank">
                <i class="bi bi-printer-fill text-rose-600"></i>
                <span>Cetak Presensi (PDF)</span>
            </a>
            <a href="{{ route('extracurriculars.sessions.index', $session->extracurricular) }}" class="btn-secondary px-3 py-2 text-xs flex items-center gap-1">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Sesi
            </a>
        </div>
    </div>

    <!-- 4 KPI Statistik Kehadiran Sesi -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Total Peserta Ekskul</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900" id="kpi-total">{{ $stats['total'] }}</div>
            <p class="text-[11px] text-slate-400 mt-0.5">Siswa Terdaftar Sah</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Hadir</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600" id="kpi-present">{{ $stats['present'] }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Mengikuti Latihan</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Izin & Sakit</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-500" id="kpi-perm">{{ $stats['perm'] + $stats['sick'] }}</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-0.5">Dengan Keterangan</p>
        </div>

        <div class="card p-4">
            <span class="text-[11px] font-bold text-slate-500 uppercase">Alpa / Tanpa Keterangan</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-rose-600" id="kpi-alpa">{{ $stats['alpa'] }}</div>
            <p class="text-[11px] text-rose-600 font-semibold mt-0.5">Tidak Hadir</p>
        </div>
    </div>

    <!-- Toolbar: Barcode Scanner & 1-Click "Set Semua Hadir" -->
    <div class="card p-4 bg-gradient-to-r from-slate-50 via-white to-slate-50 border border-slate-200">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <!-- Fast Barcode / NISN Input -->
            <div class="flex-1 max-w-md">
                <label class="block text-[11px] font-extrabold text-indigo-700 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                    <i class="bi bi-upc-scan text-sm"></i> Pemindai Barcode Kartu Pelajar / Input Cepat NISN
                </label>
                <form id="scanForm" onsubmit="handleScanSubmit(event)" class="flex gap-2">
                    <div class="relative flex-1">
                        <input type="text" id="scanInput" placeholder="Arahkan barcode scanner / ketik NISN lalu Enter..." class="form-input text-xs py-2 pl-8 w-full border-indigo-200 focus:border-indigo-500 focus:ring-indigo-500" autocomplete="off" autofocus>
                        <i class="bi bi-barcode absolute left-2.5 top-2.5 text-slate-400 text-sm"></i>
                    </div>
                    <button type="submit" class="btn-primary px-3.5 py-2 text-xs flex items-center gap-1 bg-indigo-600 hover:bg-indigo-700 text-white cursor-pointer">
                        <i class="bi bi-check-lg"></i> Scan
                    </button>
                </form>
                <div id="scanResultMsg" class="text-[11px] mt-1 font-bold hidden"></div>
            </div>

            <!-- Fast Action: Set Semua Hadir -->
            <div class="flex items-center gap-2">
                <button type="button" onclick="setAllPresent()" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 text-emerald-700 border-emerald-300 hover:bg-emerald-50 shadow-xs cursor-pointer">
                    <i class="bi bi-check-all text-base text-emerald-600"></i>
                    <span>Tandai Semua Siswa: HADIR</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Lembar Presensi Form -->
    <form method="POST" action="{{ route('extracurriculars.sessions.attendance.save', $session) }}" id="attendanceForm">
        @csrf
        <div class="card overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-xs font-black uppercase text-slate-600 tracking-wider flex items-center gap-2">
                    <i class="bi bi-card-checklist text-indigo-600"></i> Lembar Daftar Hadir Peserta
                </h3>
                <span class="text-xs text-slate-500 font-bold">Total: {{ $attendances->count() }} Siswa</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-black uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-4 w-10 text-center">No</th>
                            <th class="py-3 px-4">Nama Siswa</th>
                            <th class="py-3 px-4">NISN</th>
                            <th class="py-3 px-4">Kelas</th>
                            <th class="py-3 px-4 text-center">Status Kehadiran</th>
                            <th class="py-3 px-4">Keterangan / Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs" id="attendanceTableBody">
                        @forelse($attendances as $idx => $att)
                            <tr class="hover:bg-slate-50/50 transition-colors att-row" id="row-student-{{ $att->student_id }}" data-student-id="{{ $att->student_id }}" data-nisn="{{ $att->student?->nisn }}" data-nis="{{ $att->student?->nis }}">
                                <td class="py-3 px-4 text-center font-bold text-slate-400">{{ $idx + 1 }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-extrabold text-slate-900 student-name">{{ $att->student?->name ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4 font-mono text-slate-600">{{ $att->student?->nisn ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-indigo-50 text-indigo-700">
                                        Kelas {{ $att->student?->classroom?->code ?? '-' }}
                                    </span>
                                </td>

                                <!-- Radio Buttons Status Kehadiran -->
                                <td class="py-3 px-4 text-center">
                                    <div class="inline-flex items-center p-1 bg-slate-100 rounded-xl gap-1">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $att->id }}][status]" value="Hadir" {{ $att->status === 'Hadir' ? 'checked' : '' }} class="sr-only peer status-radio" onchange="updateRowColor(this)">
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 text-xs font-bold rounded-lg text-slate-600 peer-checked:bg-emerald-600 peer-checked:text-white transition-all">
                                                Hadir
                                            </span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $att->id }}][status]" value="Izin" {{ $att->status === 'Izin' ? 'checked' : '' }} class="sr-only peer status-radio" onchange="updateRowColor(this)">
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 text-xs font-bold rounded-lg text-slate-600 peer-checked:bg-amber-500 peer-checked:text-white transition-all">
                                                Izin
                                            </span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $att->id }}][status]" value="Sakit" {{ $att->status === 'Sakit' ? 'checked' : '' }} class="sr-only peer status-radio" onchange="updateRowColor(this)">
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 text-xs font-bold rounded-lg text-slate-600 peer-checked:bg-blue-600 peer-checked:text-white transition-all">
                                                Sakit
                                            </span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $att->id }}][status]" value="Alpa" {{ $att->status === 'Alpa' ? 'checked' : '' }} class="sr-only peer status-radio" onchange="updateRowColor(this)">
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 text-xs font-bold rounded-lg text-slate-600 peer-checked:bg-rose-600 peer-checked:text-white transition-all">
                                                Alpa
                                            </span>
                                        </label>
                                    </div>
                                </td>

                                <!-- Notes Input -->
                                <td class="py-3 px-4">
                                    <input type="text" name="attendances[{{ $att->id }}][notes]" value="{{ $att->notes }}" placeholder="Keterangan opsional..." class="form-input text-xs py-1 px-2 w-full max-w-xs">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-400">
                                    <i class="bi bi-people text-3xl"></i>
                                    <p class="text-xs font-semibold mt-1">Belum ada siswa yang terdaftar resmi di ekskul ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Sticky Bottom Toolbar -->
            <div class="p-4 border-t border-slate-100 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <span class="text-xs text-slate-500">
                    Perubahan presensi disimpan ke pangkalan data sekolah secara permanen.
                </span>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn-primary px-6 py-2 text-xs flex items-center gap-2 shadow-xs cursor-pointer">
                        <i class="bi bi-check2-circle text-base"></i>
                        <span>Simpan Perubahan Presensi</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Audio Chime Feedback
    function playBeep(isSuccess = true) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            
            if (isSuccess) {
                osc.frequency.setValueAtTime(880, ctx.currentTime); // A5
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                osc.start();
                osc.stop(ctx.currentTime + 0.12);
            } else {
                osc.frequency.setValueAtTime(220, ctx.currentTime); // A3 error
                gain.gain.setValueAtTime(0.2, ctx.currentTime);
                osc.start();
                osc.stop(ctx.currentTime + 0.25);
            }
        } catch (e) {
            // Audio context not allowed or unsupported
        }
    }

    // 1-Click "Set Semua Hadir"
    function setAllPresent() {
        const rows = document.querySelectorAll('.att-row');
        rows.forEach(row => {
            const hadirRadio = row.querySelector('input[value="Hadir"]');
            if (hadirRadio) {
                hadirRadio.checked = true;
            }
        });
        recalculateKPI();
    }

    // Recalculate KPI summary counters
    function recalculateKPI() {
        let present = 0, perm = 0, sick = 0, alpa = 0;
        document.querySelectorAll('.status-radio:checked').forEach(r => {
            if (r.value === 'Hadir') present++;
            else if (r.value === 'Izin') perm++;
            else if (r.value === 'Sakit') sick++;
            else if (r.value === 'Alpa') alpa++;
        });

        document.getElementById('kpi-present').innerText = present;
        document.getElementById('kpi-perm').innerText = perm + sick;
        document.getElementById('kpi-alpa').innerText = alpa;
    }

    function updateRowColor(radio) {
        recalculateKPI();
    }

    // AJAX Barcode / RFID Tap Scanner
    async function handleScanSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('scanInput');
        const identifier = input.value.trim();
        const resultMsg = document.getElementById('scanResultMsg');

        if (!identifier) return;

        resultMsg.className = "text-[11px] mt-1 font-bold text-slate-500";
        resultMsg.innerText = "Memproses scan...";
        resultMsg.classList.remove('hidden');

        try {
            const response = await fetch("{{ route('extracurriculars.sessions.attendance.scan', $session) }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ identifier: identifier })
            });

            const data = await response.json();

            if (data.success) {
                playBeep(true);
                resultMsg.className = "text-[11px] mt-1 font-bold text-emerald-600";
                resultMsg.innerHTML = '<i class="bi bi-check-circle-fill"></i> ' + data.message;

                // Cari baris siswa di tabel berdasarkan NISN/NIS dan centang "Hadir"
                let targetRow = document.querySelector(`.att-row[data-nisn="${identifier}"]`) 
                             || document.querySelector(`.att-row[data-nis="${identifier}"]`);

                if (targetRow) {
                    const hadirRadio = targetRow.querySelector('input[value="Hadir"]');
                    if (hadirRadio) hadirRadio.checked = true;

                    // Efek visual highlight baris
                    targetRow.classList.add('bg-emerald-50', 'ring-2', 'ring-emerald-400');
                    setTimeout(() => {
                        targetRow.classList.remove('bg-emerald-50', 'ring-2', 'ring-emerald-400');
                    }, 2500);

                    targetRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }

                recalculateKPI();
            } else {
                playBeep(false);
                resultMsg.className = "text-[11px] mt-1 font-bold text-rose-600";
                resultMsg.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> ' + data.message;
            }
        } catch (err) {
            playBeep(false);
            resultMsg.className = "text-[11px] mt-1 font-bold text-rose-600";
            resultMsg.innerText = "Gagal menghubungi server presensi.";
        }

        input.value = '';
        input.focus();
    }
</script>
@endsection
