@extends('layouts.app')

@section('title', 'Buat Sesi Latihan Baru - ' . $extracurricular->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex items-center justify-between">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold mb-2">
                <i class="bi bi-calendar-plus-fill"></i> Pembukaan Sesi Latihan
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Buat Sesi Latihan Baru</h1>
            <p class="text-xs text-slate-500 mt-1">
                Ekstrakurikuler: <strong class="text-slate-800">{{ $extracurricular->name }}</strong> &bull; Peserta Terdaftar: <strong class="text-indigo-600">{{ $extracurricular->approvedEnrollments->count() }} Siswa</strong>
            </p>
        </div>
        <a href="{{ route('extracurriculars.sessions.index', $extracurricular) }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Alert Otomatisasi Lembar Presensi -->
    <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-4 text-xs text-indigo-800 flex items-start gap-3">
        <i class="bi bi-magic text-xl text-indigo-600 mt-0.5"></i>
        <div>
            <strong class="font-extrabold">Otomatisasi Presensi:</strong>
            <p class="mt-0.5 text-indigo-700 leading-relaxed">
                Saat sesi ini disimpan, sistem akan secara otomatis membuatkan lembar absensi untuk seluruh <strong class="text-indigo-900">{{ $extracurricular->approvedEnrollments->count() }} siswa</strong> yang telah disahkan resmi dengan status awal <span class="bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded font-bold">Hadir</span>. Anda dapat langsung mengubah yang Sakit, Izin, atau Alpa pada layar selanjutnya.
            </p>
        </div>
    </div>

    <!-- Form Container -->
    <div class="card p-6">
        <form method="POST" action="{{ route('extracurriculars.sessions.store', $extracurricular) }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Sesi Latihan <span class="text-rose-500">*</span></label>
                    <input type="date" name="session_date" value="{{ old('session_date', date('Y-m-d')) }}" class="form-input text-xs w-full @error('session_date') border-rose-500 @enderror" required>
                    @error('session_date') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jam Mulai <span class="text-rose-500">*</span></label>
                    <input type="text" name="start_time" value="{{ old('start_time', $extracurricular->schedule_time_start) }}" placeholder="15:00" class="form-input text-xs w-full text-center" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jam Selesai <span class="text-rose-500">*</span></label>
                    <input type="text" name="end_time" value="{{ old('end_time', $extracurricular->schedule_time_end) }}" placeholder="17:00" class="form-input text-xs w-full text-center" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Instruktur / Pembina Hadir <span class="text-rose-500">*</span></label>
                <input type="text" name="instructor_present" value="{{ old('instructor_present', $extracurricular->instructor_name) }}" class="form-input text-xs w-full @error('instructor_present') border-rose-500 @enderror" required>
                <span class="text-[10px] text-slate-400">Dapat disesuaikan jika terdapat instruktur pengganti</span>
                @error('instructor_present') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jurnal / Materi Pelatihan Sesi Ini</label>
                <textarea name="activity_summary" rows="3" placeholder="Contoh: Latihan teknik dasar pasang kuda-kuda dan jurus 1-3 untuk persiapan O2SN..." class="form-input text-xs w-full">{{ old('activity_summary') }}</textarea>
            </div>

            <!-- Tombol Simpan -->
            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('extracurriculars.sessions.index', $extracurricular) }}" class="btn-secondary px-4 py-2 text-xs">Batal</a>
                <button type="submit" class="btn-primary px-5 py-2 text-xs flex items-center gap-1.5 cursor-pointer">
                    <i class="bi bi-check2-circle"></i> Buka Sesi & Isi Lembar Presensi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
