@extends('layouts.app')

@section('title', 'Catat Prestasi Baru Siswa - STAR-KIDS')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('merits.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Direktori Prestasi
        </a>
        <span class="text-xs font-semibold text-slate-400">Pencatatan Portofolio Prestasi Siswa</span>
    </div>

    <!-- Card Form -->
    <div class="card overflow-hidden">
        <div class="card-header bg-gradient-to-r from-amber-500/10 via-white to-white p-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center text-lg shadow-sm">
                <i class="bi bi-trophy-fill"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900">Formulir Catat Prestasi & Apresiasi Karakter</h1>
                <p class="text-xs text-slate-500">Mendaftarkan capaian kejuaraan atau keteladanan siswa ke sistem sekolah</p>
            </div>
        </div>

        <form method="POST" action="{{ route('merits.store') }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <!-- 1. Pemilihan Siswa -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Peserta Didik <span class="text-rose-600">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-2">
                    <div>
                        <select id="classroomSelect" onchange="filterStudentsByClass()" class="form-select text-xs w-full">
                            <option value="">-- Pilih Rombel Dahulu --</option>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}">Kelas {{ $cls->code }} ({{ $cls->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <input type="text" id="studentSearchInput" onkeyup="filterStudentsByName()" placeholder="Ketik nama atau NISN siswa..." class="form-input text-xs w-full">
                    </div>
                </div>

                <select name="student_id" id="studentSelect" required class="form-select text-xs w-full font-medium">
                    <option value="">-- Pilih Siswa Penerima Penghargaan (791 Siswa) --</option>
                    @foreach(\App\Models\Student::with('classroom')->orderBy('name')->get() as $std)
                        <option value="{{ $std->id }}" 
                                data-classroom="{{ $std->classroom_id }}" 
                                data-name="{{ strtolower($std->name) }}" 
                                data-nisn="{{ $std->nisn }}"
                                {{ (old('student_id', $selectedStudent?->id) == $std->id) ? 'selected' : '' }}>
                            {{ $std->name }} (NISN: {{ $std->nisn }} &bull; Rombel {{ $std->classroom?->code ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Kategori & Tingkat Kejuaraan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Capaian <span class="text-rose-600">*</span></label>
                    <select name="category" required class="form-select text-xs w-full">
                        <option value="akademik" {{ old('category') === 'akademik' ? 'selected' : '' }}>🏆 Akademik & Sains (Olimpiade, Cerdas Cermat)</option>
                        <option value="non_akademik" {{ old('category') === 'non_akademik' ? 'selected' : '' }}>🎨 Olahraga & Seni (O2SN, FLS2N, Tari, Menggambar)</option>
                        <option value="karakter_teladan" {{ old('category') === 'karakter_teladan' ? 'selected' : '' }}>⭐ Karakter & Budi Pekerti (Kejujuran, Duta Sekolah)</option>
                        <option value="kepramukaan_keagamaan" {{ old('category') === 'kepramukaan_keagamaan' ? 'selected' : '' }}>🏕️ Pramuka & Religi (Pramuka Garuda, Tahfidz/MTQ)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tingkat Wilayah <span class="text-rose-600">*</span></label>
                    <select name="level" required class="form-select text-xs w-full">
                        <option value="sekolah" {{ old('level') === 'sekolah' ? 'selected' : '' }}>Tingkat Sekolah (Internal SDN Kebonagung)</option>
                        <option value="kecamatan" {{ old('level') === 'kecamatan' ? 'selected' : '' }}>Tingkat Kecamatan</option>
                        <option value="kota" {{ old('level', 'kota') === 'kota' ? 'selected' : '' }}>Kota Pasuruan</option>
                        <option value="provinsi" {{ old('level') === 'provinsi' ? 'selected' : '' }}>Jawa Timur (Provinsi)</option>
                        <option value="nasional" {{ old('level') === 'nasional' ? 'selected' : '' }}>Nasional</option>
                    </select>
                </div>
            </div>

            <!-- 3. Judul Prestasi & Penyelenggara -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Prestasi / Kejuaraan <span class="text-rose-600">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Juara 1 Lomba Catur O2SN Putra" class="form-input text-xs w-full">
                    @error('title')
                        <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Lembaga Penyelenggara</label>
                    <input type="text" name="organizer" value="{{ old('organizer') }}" placeholder="Contoh: Dinas Pendidikan dan Kebudayaan Kota Pasuruan" class="form-input text-xs w-full">
                </div>
            </div>

            <!-- 4. Tanggal & Bobot Poin Reward -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Perolehan Piagam <span class="text-rose-600">*</span></label>
                    <input type="date" name="award_date" value="{{ old('award_date', date('Y-m-d')) }}" required class="form-input text-xs w-full">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Bobot Poin Reward (Merit Points) <span class="text-rose-600">*</span></label>
                    <div class="flex items-center gap-2">
                        <input type="number" name="points_reward" value="{{ old('points_reward', 10) }}" min="1" max="100" required class="form-input text-xs w-28 font-bold text-purple-700">
                        <span class="text-xs text-slate-500 font-medium">Poin apresiasi (menambah saldo tatib siswa)</span>
                    </div>
                </div>
            </div>

            <!-- 5. Foto Piagam / Sertifikat -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Unggah Foto Piagam / Sertifikat / Medali</label>
                <input type="file" name="certificate_photo" accept="image/jpeg,image/png,image/jpg,image/webp" class="form-input text-xs w-full file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, atau WebP. Ukuran maksimal 3MB.</p>
            </div>

            <!-- 6. Deskripsi / Catatan Tambahan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi / Uraian Prestasi</label>
                <textarea name="description" rows="3" placeholder="Uraikan catatan apresiasi atau detail lomba..." class="form-input text-xs w-full">{{ old('description') }}</textarea>
            </div>

            <!-- Checkbox Langsung Sahkan (Khusus Kepala Sekolah) -->
            @if(Auth::user()->isAdmin())
                <div class="p-3.5 rounded-xl bg-purple-50/60 border border-purple-200 flex items-start gap-3">
                    <input type="checkbox" name="auto_approve" id="autoApprove" value="1" checked class="mt-0.5 rounded text-purple-600 focus:ring-purple-500">
                    <label for="autoApprove" class="text-xs cursor-pointer">
                        <strong class="font-bold text-purple-900 block">Sahkan Resmi Langsung (Otoritas Kepala Sekolah)</strong>
                        <span class="text-purple-700">Centang opsi ini agar prestasi langsung berstatus "Disahkan Resmi" dan poin otomatis ditambahkan ke saldo siswa.</span>
                    </label>
                </div>
            @endif

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('merits.index') }}" class="btn-secondary px-4 py-2 text-xs">Batal</a>
                <button type="submit" class="btn-primary px-5 py-2 text-xs flex items-center gap-2 cursor-pointer shadow-xs">
                    <i class="bi bi-check2-circle text-sm"></i>
                    <span>Simpan Prestasi Siswa</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function filterStudentsByClass() {
        const classId = document.getElementById('classroomSelect').value;
        const studentSelect = document.getElementById('studentSelect');
        const options = studentSelect.getElementsByTagName('option');

        for (let i = 1; i < options.length; i++) {
            const opt = options[i];
            const optClass = opt.getAttribute('data-classroom');
            if (!classId || optClass === classId) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        }
    }

    function filterStudentsByName() {
        const query = document.getElementById('studentSearchInput').value.toLowerCase();
        const studentSelect = document.getElementById('studentSelect');
        const options = studentSelect.getElementsByTagName('option');

        for (let i = 1; i < options.length; i++) {
            const opt = options[i];
            const name = opt.getAttribute('data-name') || '';
            const nisn = opt.getAttribute('data-nisn') || '';
            if (!query || name.includes(query) || nisn.includes(query)) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        }
    }
</script>
@endsection
