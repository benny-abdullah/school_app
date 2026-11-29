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
        @if ($errors->any())
            <div class="mb-6 bg-rose-50 border border-rose-200 rounded-2xl p-4 text-xs text-rose-800 flex items-start gap-3 shadow-xs">
                <i class="bi bi-exclamation-octagon-fill text-rose-600 text-lg mt-0.5 shrink-0"></i>
                <div class="space-y-1">
                    <strong class="font-extrabold text-rose-900 text-sm">Penyimpanan Tidak Berhasil! Mohon Periksa Kolom Isian:</strong>
                    <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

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
            @php
                $teachersArray = $teachers->map(function($t) {
                    $pos = $t->position ?: ($t->role === 'admin' ? 'Kepala Sekolah' : ($t->role === 'guru/walikelas' ? 'Guru' : 'Tenaga Kependidikan'));
                    $kat = $t->additional_info['kategori_pegawai'] ?? ($t->role === 'admin' ? 'Pimpinan' : ($t->role === 'guru/walikelas' ? 'Tenaga Pendidik' : 'Kependidikan'));
                    return [
                        'id'       => (string)$t->id,
                        'name'     => $t->name,
                        'phone'    => $t->phone ?? '',
                        'position' => $pos,
                        'kategori' => $kat,
                    ];
                })->values()->toArray();
            @endphp
            <script>
                window.STAR_KIDS_TEACHERS = @json($teachersArray);
            </script>
            <div x-data="{
                coachSource: '{{ old('coach_source', 'internal') }}',
                selectedTeacherId: '{{ old('selected_teacher_id', '') }}',
                instructorName: '{{ addslashes(old('instructor_name', $extracurricular->instructor_name)) }}',
                instructorPhone: '{{ addslashes(old('instructor_phone', $extracurricular->instructor_phone)) }}',
                isInternal: false,
                internalRole: '',
                teachers: window.STAR_KIDS_TEACHERS || [],
                init() {
                    if (this.selectedTeacherId && this.selectedTeacherId !== 'external') {
                        this.onSelectTeacher(this.selectedTeacherId);
                    } else if (this.instructorName) {
                        let match = this.teachers.find(t => t.name.toLowerCase() === this.instructorName.trim().toLowerCase());
                        if (match) {
                            this.selectedTeacherId = match.id;
                            this.coachSource = 'internal';
                            this.isInternal = true;
                            this.internalRole = match.position + ' (' + match.kategori + ')';
                        } else {
                            this.selectedTeacherId = 'external';
                            this.coachSource = 'external';
                            this.isInternal = false;
                        }
                    }
                },
                onSelectTeacher(id) {
                    if (id === 'external') {
                        this.coachSource = 'external';
                        this.isInternal = false;
                        this.internalRole = '';
                        this.selectedTeacherId = 'external';
                        return;
                    }
                    if (!id) {
                        this.isInternal = false;
                        this.internalRole = '';
                        return;
                    }
                    let t = this.teachers.find(item => item.id === String(id));
                    if (t) {
                        this.coachSource = 'internal';
                        this.instructorName = t.name;
                        this.instructorPhone = t.phone || '';
                        this.isInternal = true;
                        this.internalRole = t.position + ' (' + t.kategori + ')';
                    }
                },
                setSource(src) {
                    this.coachSource = src;
                    if (src === 'external') {
                        this.selectedTeacherId = 'external';
                        this.isInternal = false;
                        this.internalRole = '';
                    } else {
                        if (this.selectedTeacherId === 'external') {
                            this.selectedTeacherId = '';
                        }
                    }
                }
            }" class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase text-slate-500 tracking-wider flex items-center gap-2">
                        <i class="bi bi-person-badge-fill text-indigo-600"></i> Instruktur & Pembina Kegiatan
                    </h3>
                    <!-- Toggle Pilihan Asal Pembina -->
                    <div class="inline-flex p-1 bg-slate-100 rounded-xl border border-slate-200 text-xs">
                        <input type="hidden" name="coach_source" :value="coachSource">
                        <input type="hidden" name="selected_teacher_id" :value="selectedTeacherId">
                        <button type="button" @click="setSource('internal')"
                            :class="coachSource === 'internal' ? 'bg-white text-indigo-700 shadow-xs font-bold' : 'text-slate-600 font-medium hover:text-slate-900'"
                            class="px-3 py-1 rounded-lg transition text-[11px] flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-building"></i> Guru / Pegawai Sekolah (GTK)
                        </button>
                        <button type="button" @click="setSource('external')"
                            :class="coachSource === 'external' ? 'bg-white text-amber-700 shadow-xs font-bold' : 'text-slate-600 font-medium hover:text-slate-900'"
                            class="px-3 py-1 rounded-lg transition text-[11px] flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-person-lines-fill"></i> Pembina Luar Sekolah
                        </button>
                    </div>
                </div>

                <!-- Dropdown Guru / Pegawai Sekolah -->
                <div x-show="coachSource === 'internal'" class="bg-indigo-50/60 border border-indigo-100 rounded-xl p-3.5 space-y-2">
                    <label class="block text-xs font-bold text-indigo-950 uppercase flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-person-check-fill text-indigo-600"></i> Pilih Guru / Pegawai Sekolah (Database GTK)
                        </span>
                        <span class="text-[10px] text-indigo-600 normal-case font-semibold">Nama & Kontak otomatis terisi</span>
                    </label>
                    <select x-model="selectedTeacherId" @change="onSelectTeacher($event.target.value)"
                        class="form-select text-xs w-full bg-white border border-indigo-200 rounded-lg text-slate-800 font-medium focus:border-indigo-600 focus:ring-indigo-500">
                        <option value="">-- Pilih Guru / Pegawai UPTD SDN Kebonagung ({{ $teachers->count() }} GTK Terdaftar) --</option>
                        @foreach($teachers as $teacher)
                            @php
                                $roleLabel = $teacher->position ?: ($teacher->role === 'admin' ? 'Kepala Sekolah' : ($teacher->role === 'guru/walikelas' ? 'Guru' : 'Tenaga Kependidikan'));
                                $phoneLabel = $teacher->phone ? ' &bull; ' . $teacher->phone : '';
                            @endphp
                            <option value="{{ $teacher->id }}">{{ $teacher->name }} — [{{ $roleLabel }}]{{ $phoneLabel }}</option>
                        @endforeach
                        <option value="external">&rarr; Pembina dari Luar Sekolah (Eksternal / Pelatih Luar)...</option>
                    </select>

                    <div x-show="isInternal" class="flex items-center gap-2 pt-1 text-[11px] text-emerald-700 font-semibold">
                        <i class="bi bi-check-circle-fill text-emerald-600"></i>
                        <span>Terverifikasi GTK Internal: <span x-text="internalRole" class="font-bold"></span></span>
                    </div>
                </div>

                <!-- Banner Pembina Luar Sekolah -->
                <div x-show="coachSource === 'external'" class="bg-amber-50/70 border border-amber-200 rounded-xl p-3.5 flex items-start gap-3">
                    <i class="bi bi-info-circle-fill text-amber-600 text-base mt-0.5"></i>
                    <div>
                        <strong class="text-xs font-extrabold text-amber-900">Pembina / Pelatih dari Luar Sekolah:</strong>
                        <p class="text-[11px] text-amber-800 mt-0.5 leading-relaxed">
                            Masukkan nama lengkap pembina / pelatih eksternal (contoh: Pelatih Beladiri/Karate, Instruktur Sanggar Tari, Pembina Drumband) serta nomor kontak WhatsApp untuk koordinasi presensi lapangan.
                        </p>
                    </div>
                </div>

                <!-- Input Nama & Kontak Pembina (Bisa diedit atau otomatis) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                            Nama Pelatih / Pembina <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="instructor_name" x-model="instructorName"
                                placeholder="Contoh: Kak Wahyu S., S.Pd. atau Sensei Bambang (Pelatih Luar)"
                                class="form-input text-xs w-full pl-9 @error('instructor_name') border-rose-500 @enderror" required>
                            <i class="bi bi-person-fill absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                        </div>
                        <span class="text-[10px] text-slate-400" x-show="coachSource === 'internal'">Boleh disesuaikan jika ingin menambahkan gelar kehormatan kepramukaan atau sapaan pembina</span>
                        @error('instructor_name') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                            No. WhatsApp / Kontak Pelatih
                        </label>
                        <div class="relative">
                            <input type="text" name="instructor_phone" x-model="instructorPhone"
                                placeholder="Contoh: 081234567890" class="form-input text-xs w-full pl-9">
                            <i class="bi bi-whatsapp absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                        </div>
                        <span class="text-[10px] text-slate-400">Untuk koordinasi lembar absensi lapangan dan informasi orang tua</span>
                        @error('instructor_phone') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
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
