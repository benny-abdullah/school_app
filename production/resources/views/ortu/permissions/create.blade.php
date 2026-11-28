@extends('layouts.app')

@section('title', 'Form Pengajuan Izin / Sakit Ananda - Portal Orang Tua')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('ortu.permissions.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat Izin
        </a>
        <span class="text-xs font-semibold text-slate-400">Portal Wali Murid SDN Kebonagung</span>
    </div>

    <!-- Card Form -->
    <div class="card overflow-hidden">
        <div class="card-header bg-linear-to-r from-rose-50/60 via-white to-white p-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-lg shadow-sm">
                <i class="bi bi-file-earmark-medical"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900">Formulir Surat Izin Ketidakhadiran</h1>
                <p class="text-xs text-slate-500">Kirimkan permohonan izin untuk ananda <strong class="text-slate-800">{{ $student?->name ?? 'Ananda' }}</strong></p>
            </div>
        </div>

        <form method="POST" action="{{ route('ortu.permissions.store') }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <!-- Identitas Ananda (Readonly Info) -->
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Identitas Siswa</span>
                    <span class="text-sm font-extrabold text-slate-900">{{ $student?->name ?? '-' }}</span>
                    <span class="text-xs text-slate-500 block font-mono">NISN: {{ $student?->nisn ?? '-' }} &bull; Rombel {{ $student?->classroom?->name ?? '-' }}</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Wali Kelas</span>
                    <span class="text-xs font-bold text-slate-800">{{ $student?->classroom?->homeroom_teacher ?? 'Wali Kelas' }}</span>
                </div>
            </div>

            <!-- Jenis Permohonan (Radio Cards) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Jenis Permohonan <span class="text-rose-600">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer border-2 rounded-xl p-3.5 flex items-center gap-3 transition has-checked:border-purple-600 has-checked:bg-purple-50/40 border-slate-200">
                        <input type="radio" name="type" value="izin" class="text-purple-600 focus:ring-purple-500" {{ old('type', 'izin') === 'izin' ? 'checked' : '' }}>
                        <div>
                            <span class="block text-xs font-extrabold text-slate-900">Izin Keperluan Keluarga</span>
                            <span class="block text-[11px] text-slate-500">Acara keluarga, keperluan penting, dll</span>
                        </div>
                    </label>

                    <label class="cursor-pointer border-2 rounded-xl p-3.5 flex items-center gap-3 transition has-checked:border-blue-600 has-checked:bg-blue-50/40 border-slate-200">
                        <input type="radio" name="type" value="sakit" class="text-blue-600 focus:ring-blue-500" {{ old('type') === 'sakit' ? 'checked' : '' }}>
                        <div>
                            <span class="block text-xs font-extrabold text-slate-900">Sakit</span>
                            <span class="block text-[11px] text-slate-500">Demam, rawat jalan / opname dokter</span>
                        </div>
                    </label>
                </div>
                @error('type')
                    <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Rentang Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Mulai Tanggal <span class="text-rose-600">*</span></label>
                    <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required
                        class="w-full text-xs sm:text-sm py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition outline-none">
                    @error('start_date')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sampai Tanggal <span class="text-rose-600">*</span></label>
                    <input type="date" name="end_date" value="{{ old('end_date', date('Y-m-d')) }}" required
                        class="w-full text-xs sm:text-sm py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition outline-none">
                    @error('end_date')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Alasan / Penjelasan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Alasan / Penjelasan Ketidakhadiran <span class="text-rose-600">*</span></label>
                <textarea name="reason" rows="3" required placeholder="Jelaskan secara singkat alasan ananda berhalangan hadir..."
                    class="w-full text-xs sm:text-sm py-2 px-3 rounded-xl border border-slate-200 bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition outline-none">{{ old('reason') }}</textarea>
                @error('reason')
                    <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Berkas / Surat Dokter -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Lampiran Foto Surat Dokter / Bukti Surat Izin 
                    <span class="text-slate-400 font-normal">(Opsional / Wajib jika sakit > 1 hari)</span>
                </label>
                <input type="file" name="attachment" accept="image/png,image/jpeg,image/webp"
                    class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 bg-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-600 hover:file:bg-rose-100 transition">
                <p class="text-[10px] text-slate-400 mt-1">Format: JPG, JPEG, PNG, atau WebP. Maksimal 3 MB.</p>
                @error('attachment')
                    <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('ortu.permissions.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="btn-primary px-5 py-2.5 text-xs font-bold shadow-xs">
                    <i class="bi bi-send-fill mr-1"></i> Kirim Surat Izin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
