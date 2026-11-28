@extends('layouts.app')

@section('title', 'Ubah Master Ekstrakurikuler - UPTD SDN Kebonagung')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex items-center justify-between">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-bold mb-2">
                <i class="bi bi-pencil-square"></i> Perubahan Data Ekskul
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Perbarui: {{ $extracurricular->name }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                Ubah jadwal, instruktur, kuota, atau status keaktifan ekstrakurikuler.
            </p>
        </div>
        <a href="{{ route('extracurriculars.index') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Kembali ke Katalog
        </a>
    </div>

    <!-- Form Container -->
    <div class="card p-6">
        <form method="POST" action="{{ route('extracurriculars.update', $extracurricular) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Identitas Ekskul -->
            <div>
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <i class="bi bi-info-circle-fill text-rose-600"></i> Identitas & Kategori Kegiatan
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kode Unik <span class="text-rose-500">*</span></label>
                        <input type="text" name="code" value="{{ old('code', $extracurricular->code) }}" class="form-input text-xs w-full @error('code') border-rose-500 @enderror" required>
                        @error('code') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Kegiatan Ekstrakurikuler <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $extracurricular->name) }}" class="form-input text-xs w-full @error('name') border-rose-500 @enderror" required>
                        @error('name') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori <span class="text-rose-500">*</span></label>
                        <select name="category" class="form-select text-xs w-full @error('category') border-rose-500 @enderror" required>
                            <option value="Olahraga" {{ old('category', $extracurricular->category) === 'Olahraga' ? 'selected' : '' }}>Olahraga & Beladiri</option>
                            <option value="Seni & Budaya" {{ old('category', $extracurricular->category) === 'Seni & Budaya' ? 'selected' : '' }}>Seni Tari, Musik & Karawitan</option>
                            <option value="Kepramukaan & Kepemimpinan" {{ old('category', $extracurricular->category) === 'Kepramukaan & Kepemimpinan' ? 'selected' : '' }}>Kepramukaan & Kepemimpinan</option>
                            <option value="Keagamaan" {{ old('category', $extracurricular->category) === 'Keagamaan' ? 'selected' : '' }}>Keagamaan & Tahfidz</option>
                            <option value="Sains & Keterampilan" {{ old('category', $extracurricular->category) === 'Sains & Keterampilan' ? 'selected' : '' }}>Sains, Robotik & PMR</option>
                        </select>
                        @error('category') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kapasitas Kuota Siswa <span class="text-rose-500">*</span></label>
                        <input type="number" name="quota" value="{{ old('quota', $extracurricular->quota) }}" min="1" max="500" class="form-input text-xs w-full @error('quota') border-rose-500 @enderror" required>
                        <span class="text-[10px] text-slate-400">Terdaftar saat ini: {{ $extracurricular->approved_enrollments_count }} siswa</span>
                        @error('quota') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jenjang Kelas Sasaran <span class="text-rose-500">*</span></label>
                        <div class="flex items-center gap-2">
                            <select name="target_grade_min" class="form-select text-xs w-full" required>
                                @for($i = 1; $i <= 6; $i++)
                                    <option value="{{ $i }}" {{ old('target_grade_min', $extracurricular->target_grade_min) == $i ? 'selected' : '' }}>Kelas {{ $i }}</option>
                                @endfor
                            </select>
                            <span class="text-xs text-slate-400">s/d</span>
                            <select name="target_grade_max" class="form-select text-xs w-full" required>
                                @for($i = 1; $i <= 6; $i++)
                                    <option value="{{ $i }}" {{ old('target_grade_max', $extracurricular->target_grade_max) == $i ? 'selected' : '' }}>Kelas {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Pelatih & Instruktur -->
            <div>
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <i class="bi bi-person-badge-fill text-indigo-600"></i> Instruktur & Pembina Kegiatan
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Pelatih / Pembina <span class="text-rose-500">*</span></label>
                        <input type="text" name="instructor_name" value="{{ old('instructor_name', $extracurricular->instructor_name) }}" class="form-input text-xs w-full @error('instructor_name') border-rose-500 @enderror" required>
                        @error('instructor_name') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">No. WhatsApp / Kontak Pelatih</label>
                        <input type="text" name="instructor_phone" value="{{ old('instructor_phone', $extracurricular->instructor_phone) }}" class="form-input text-xs w-full">
                    </div>
                </div>
            </div>

            <!-- Section 3: Waktu & Lokasi -->
            <div>
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <i class="bi bi-clock-fill text-emerald-600"></i> Jadwal & Lokasi Latihan Rutin
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Hari Latihan <span class="text-rose-500">*</span></label>
                        <select name="schedule_day" class="form-select text-xs w-full @error('schedule_day') border-rose-500 @enderror" required>
                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                <option value="{{ $day }}" {{ old('schedule_day', $extracurricular->schedule_day) === $day ? 'selected' : '' }}>{{ $day }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Waktu Pelaksanaan <span class="text-rose-500">*</span></label>
                        <div class="flex items-center gap-2">
                            <input type="text" name="schedule_time_start" value="{{ old('schedule_time_start', $extracurricular->schedule_time_start) }}" class="form-input text-xs w-full text-center" required>
                            <span class="text-xs text-slate-400">-</span>
                            <input type="text" name="schedule_time_end" value="{{ old('schedule_time_end', $extracurricular->schedule_time_end) }}" class="form-input text-xs w-full text-center" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tempat / Lokasi <span class="text-rose-500">*</span></label>
                        <input type="text" name="location" value="{{ old('location', $extracurricular->location) }}" class="form-input text-xs w-full @error('location') border-rose-500 @enderror" required>
                    </div>
                </div>
            </div>

            <!-- Section 4: Deskripsi & Status Aktif -->
            <div>
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <i class="bi bi-file-text-fill text-amber-500"></i> Silabus & Status Keaktifan
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi & Tujuan Kegiatan</label>
                        <textarea name="description" rows="3" class="form-input text-xs w-full">{{ old('description', $extracurricular->description) }}</textarea>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $extracurricular->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        <label for="is_active" class="text-xs font-bold text-slate-700 cursor-pointer">
                            Ekstrakurikuler berstatus aktif dan menerima pendaftaran siswa
                        </label>
                    </div>
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('extracurriculars.index') }}" class="btn-secondary px-4 py-2 text-xs">Batal</a>
                <button type="submit" class="btn-primary px-5 py-2 text-xs flex items-center gap-1.5 cursor-pointer">
                    <i class="bi bi-check2-circle"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
