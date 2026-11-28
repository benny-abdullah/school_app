@extends('layouts.app')

@section('title', 'Pendaftaran Ekstrakurikuler Ananda - UPTD SDN Kebonagung')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex items-center justify-between">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-2">
                <i class="bi bi-pencil-fill"></i> Formulir Pendaftaran Minat Bakat
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pendaftaran Ekstrakurikuler</h1>
            <p class="text-xs text-slate-500 mt-1">
                Pilih kegiatan yang diminati untuk ananda <strong class="text-slate-800">{{ $student->name }}</strong> (Kelas {{ $student->classroom?->code }}).
            </p>
        </div>
        <a href="{{ route('ortu.extracurriculars.index') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Informasi Alur Pendaftaran Berjenjang -->
    <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-4 text-xs text-indigo-900 flex items-start gap-3">
        <i class="bi bi-shield-lock-fill text-xl text-indigo-600 mt-0.5"></i>
        <div>
            <strong class="font-extrabold">Alur Verifikasi Pendaftaran:</strong>
            <ol class="list-decimal list-inside space-y-1 mt-1 text-indigo-800">
                <li>Orang tua mengajukan permohonan melalui formulir ini.</li>
                <li><strong>Wali Kelas</strong> (Bpk/Ibu Guru) memverifikasi kelayakan dan jadwal siswa (Tahap 1).</li>
                <li><strong>Kepala Sekolah</strong> mengesahkan secara resmi dan mengunci kuota resmi (Tahap 2).</li>
            </ol>
        </div>
    </div>

    <!-- Form Container -->
    <div class="card p-6">
        <form method="POST" action="{{ route('ortu.extracurriculars.store') }}" class="space-y-6">
            @csrf

            <!-- Pilihan Kartu Ekstrakurikuler -->
            <div>
                <label class="block text-xs font-black uppercase text-slate-700 tracking-wider mb-3">
                    Pilih Kegiatan Ekstrakurikuler <span class="text-rose-500">*</span>
                </label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @forelse($extracurriculars as $ekskul)
                        @php
                            $isRegistered = in_array($ekskul->id, $registeredEkskulIds);
                            $isFull = $ekskul->remaining_quota <= 0;
                            $isDisabled = $isRegistered || $isFull;
                        @endphp
                        <label class="relative flex flex-col p-4 rounded-xl border {{ $isDisabled ? 'bg-slate-50 border-slate-200 opacity-60 cursor-not-allowed' : 'bg-white border-slate-200 hover:border-rose-400 cursor-pointer shadow-xs transition-all' }}">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="extracurricular_id" value="{{ $ekskul->id }}" {{ old('extracurricular_id') == $ekskul->id ? 'checked' : '' }} {{ $isDisabled ? 'disabled' : '' }} class="text-rose-600 focus:ring-rose-500">
                                    <div>
                                        <div class="text-[10px] font-bold text-rose-600 uppercase">{{ $ekskul->code }}</div>
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $ekskul->name }}</h4>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">
                                    {{ $ekskul->category }}
                                </span>
                            </div>

                            <div class="mt-3 pt-2.5 border-t border-slate-100 text-xs text-slate-500 space-y-1">
                                <div class="flex items-center gap-1.5">
                                    <i class="bi bi-clock text-slate-400"></i>
                                    <span>{{ $ekskul->schedule_formatted }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <i class="bi bi-geo-alt text-slate-400"></i>
                                    <span>{{ $ekskul->location }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <i class="bi bi-person text-slate-400"></i>
                                    <span>{{ $ekskul->instructor_name }}</span>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center justify-between text-[11px] pt-2 border-t border-slate-100">
                                <span class="font-bold text-slate-600">Sisa Kuota:</span>
                                @if($isRegistered)
                                    <span class="font-extrabold text-indigo-600">Sudah Terdaftar</span>
                                @elseif($isFull)
                                    <span class="font-extrabold text-rose-600">Kuota Penuh</span>
                                @else
                                    <span class="font-extrabold text-emerald-600">{{ $ekskul->remaining_quota }} Kursi Tersedia</span>
                                @endif
                            </div>
                        </label>
                    @empty
                        <div class="col-span-full py-8 text-center bg-slate-50 rounded-xl text-slate-400">
                            <i class="bi bi-inbox text-3xl"></i>
                            <p class="text-xs font-semibold mt-1">Tidak ada kegiatan ekstrakurikuler yang sesuai dengan tingkat kelas ananda saat ini.</p>
                        </div>
                    @endforelse
                </div>
                @error('extracurricular_id')
                    <p class="text-rose-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan Tambahan Orang Tua -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                    Catatan Orang Tua / Motivasi Ananda (Opsional)
                </label>
                <textarea name="parent_notes" rows="3" placeholder="Tuliskan alasan minat ananda, riwayat latihan sebelumnya, atau catatan kesehatan yang perlu diketahui pelatih/wali kelas..." class="form-input text-xs w-full">{{ old('parent_notes') }}</textarea>
                <span class="text-[10px] text-slate-400">Catatan ini akan dapat dibaca oleh Wali Kelas dan Pembina Kegiatan.</span>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('ortu.extracurriculars.index') }}" class="btn-secondary px-4 py-2 text-xs">Batal</a>
                <button type="submit" class="btn-primary px-5 py-2 text-xs flex items-center gap-1.5 cursor-pointer">
                    <i class="bi bi-send-fill"></i> Kirim Permohonan Pendaftaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
