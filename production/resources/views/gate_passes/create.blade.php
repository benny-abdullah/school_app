@extends('layouts.app')

@section('title', 'Terbitkan Surat Izin Keluar Gerbang (Gate Pass) - STAR-KIDS')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('gate_passes.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Gate Pass
        </a>
        <span class="text-xs font-semibold text-slate-400">Protokol Keamanan Gerbang Sekolah</span>
    </div>

    <!-- Card Form -->
    <div class="card overflow-hidden">
        <div class="card-header bg-gradient-to-r from-rose-600/10 via-white to-white p-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-lg shadow-sm">
                <i class="bi bi-door-open-fill"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900">Formulir Penerbitan Izin Keluar Gerbang</h1>
                <p class="text-xs text-slate-500">Menerbitkan surat jalan bagi siswa yang meninggalkan sekolah sebelum bel kepulangan</p>
            </div>
        </div>

        <form method="POST" action="{{ route('gate_passes.store') }}" class="p-6 space-y-5">
            @csrf

            <!-- 1. Pemilihan Siswa -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Peserta Didik <span class="text-rose-600">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-2">
                    <div>
                        <select id="classroomFilter" onchange="filterStudentsClass()" class="form-select text-xs w-full">
                            <option value="">-- Pilih Rombel --</option>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}">Kelas {{ $cls->code }} ({{ $cls->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <input type="text" id="studentSearch" onkeyup="filterStudentsSearch()" placeholder="Cari nama atau NISN..." class="form-input text-xs w-full">
                    </div>
                </div>

                <select name="student_id" id="studentDropdown" required class="form-select text-xs w-full font-medium">
                    <option value="">-- Pilih Siswa (791 Siswa) --</option>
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
            </div>

            <!-- 2. Alasan Keluar & Estimasi Jam -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Meninggalkan Sekolah <span class="text-rose-600">*</span></label>
                    <select name="reason_category" required class="form-select text-xs w-full">
                        <option value="sakit_uks" {{ old('reason_category') === 'sakit_uks' ? 'selected' : '' }}>🏥 Sakit di UKS (Dijemput Keluarga)</option>
                        <option value="keperluan_keluarga" {{ old('reason_category') === 'keperluan_keluarga' ? 'selected' : '' }}>👨‍👩‍👧 Keperluan Mendesak Keluarga / Kedukaan</option>
                        <option value="tugas_sekolah_lomba" {{ old('reason_category') === 'tugas_sekolah_lomba' ? 'selected' : '' }}>🏆 Tugas / Mewakili Sekolah Lomba di Luar</option>
                        <option value="dispensasi_khusus" {{ old('reason_category') === 'dispensasi_khusus' ? 'selected' : '' }}>📝 Dispensasi Izin Khusus Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Keluar Gerbang <span class="text-rose-600">*</span></label>
                    <input type="time" name="departure_time" value="{{ old('departure_time', $defaultTime) }}" required class="form-input text-xs w-full font-mono font-bold">
                    <span class="text-[10px] text-slate-400 mt-1 block">Waktu Indonesia Barat (WIB)</span>
                </div>
            </div>

            <!-- 3. Identitas Penjemput / Pendamping -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Verifikasi Identitas Penjemput (Wajib)</span>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Lengkap Penjemput <span class="text-rose-600">*</span></label>
                        <input type="text" name="escort_name" value="{{ old('escort_name') }}" required placeholder="Contoh: Ibu Siti Aminah" class="form-input text-xs w-full">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Hubungan / Relasi <span class="text-rose-600">*</span></label>
                        <select name="escort_relation" required class="form-select text-xs w-full">
                            <option value="Ibu Kandung">Ibu Kandung</option>
                            <option value="Ayah Kandung">Ayah Kandung</option>
                            <option value="Wali / Paman / Bibi">Wali / Paman / Bibi</option>
                            <option value="Kakek / Nenek">Kakek / Nenek</option>
                            <option value="Guru Pendamping Lomba">Guru Pendamping Lomba</option>
                            <option value="Petugas Medis / Ambulans">Petugas Medis / Ambulans</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Nomor Kontak WhatsApp Penjemput</label>
                    <input type="text" name="escort_phone" value="{{ old('escort_phone') }}" placeholder="Contoh: 081234567890" class="form-input text-xs w-full">
                </div>
            </div>

            <!-- 4. Catatan Tambahan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Tambahan Guru Piket</label>
                <textarea name="notes" rows="2" placeholder="Contoh: Siswa demam tinggi 38.5 C di ruang UKS, telah diberikan pertolongan pertama dan dijemput orang tua..." class="form-input text-xs w-full">{{ old('notes') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('gate_passes.index') }}" class="btn-secondary px-4 py-2 text-xs">Batal</a>
                <button type="submit" class="btn-primary px-5 py-2 text-xs flex items-center gap-2 cursor-pointer shadow-xs">
                    <i class="bi bi-shield-check text-sm"></i>
                    <span>Terbitkan Surat Izin Keluar</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function filterStudentsClass() {
        const classId = document.getElementById('classroomFilter').value;
        const studentSelect = document.getElementById('studentDropdown');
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

    function filterStudentsSearch() {
        const query = document.getElementById('studentSearch').value.toLowerCase();
        const studentSelect = document.getElementById('studentDropdown');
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
