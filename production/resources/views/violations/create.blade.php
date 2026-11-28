@extends('layouts.app')

@section('title', 'Pencatatan Insiden Pelanggaran Kedisiplinan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    selectedRuleId: '{{ old('discipline_rule_id', '') }}',
    selectedStudentId: '{{ old('student_id', $selectedStudent?->id ?? '') }}',
    rulesMap: {{ json_encode($rules->keyBy('id')) }},
    selectedCategory: 'all',
    selectedClassroomId: 'all',
    previewPhotoUrl: null,

    get currentRule() {
        return this.rulesMap[this.selectedRuleId] || null;
    }
}">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Pencatatan Insiden Pelanggaran Siswa</h1>
            <p class="text-xs text-slate-500 mt-0.5">Formulir berita acara kejadian tata tertib untuk bimbingan karakter kesiswaan.</p>
        </div>
        <a href="{{ route('violations.index') }}" class="btn-outline text-xs px-3.5 py-2 flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="card p-6 border-slate-200">
        <form action="{{ route('violations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Section 1: Pemilihan Peserta Didik -->
            <div class="space-y-4">
                <div class="border-b border-slate-100 pb-2 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="bi bi-person-badge text-rose-600"></i> Identitas Peserta Didik Terlapor
                    </span>
                    <span class="text-[11px] text-slate-400">Total 791 Siswa Terdaftar</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Filter Rombel Pembantu -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Filter Berdasarkan Rombel Kelas</label>
                        <select x-model="selectedClassroomId" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold focus:outline-hidden focus:border-rose-500 transition">
                            <option value="all">Semua Rombel (1A s/d 6E)</option>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}">Kelas {{ $cls->code }} ({{ $cls->total_students }} Siswa)</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pilih Siswa -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Pilih Peserta Didik <span class="text-rose-500">*</span>
                        </label>
                        <select name="student_id" x-model="selectedStudentId" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold focus:outline-hidden focus:border-rose-500 transition @error('student_id') border-rose-500 @enderror">
                            <option value="">-- Pilih Siswa yang Melanggar --</option>
                            @foreach($students as $st)
                                <option value="{{ $st->id }}" 
                                    x-show="selectedClassroomId === 'all' || selectedClassroomId == '{{ $st->classroom_id }}'"
                                    {{ (old('student_id') == $st->id || ($selectedStudent && $selectedStudent->id == $st->id)) ? 'selected' : '' }}>
                                    {{ $st->name }} (NISN: {{ $st->nisn }} &bull; Kelas {{ $st->classroom->code ?? '-' }}) &bull; Saldo: {{ $st->point_balance }} Pt
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Pemilihan Jenis Pelanggaran Master -->
            <div class="space-y-4 pt-2">
                <div class="border-b border-slate-100 pb-2 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="bi bi-shield-slash text-rose-600"></i> Klasifikasi Pelanggaran & Poin Tatib
                    </span>
                    <template x-if="currentRule">
                        <span class="text-xs font-mono font-bold text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-full"
                            x-text="'-' + currentRule.points_deduction + ' Poin Minus'"></span>
                    </template>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Filter Kategori Pembantu -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Filter Kategori Aturan</label>
                        <select x-model="selectedCategory" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold focus:outline-hidden focus:border-rose-500 transition">
                            <option value="all">Semua Kategori (Ringan, Sedang, Berat)</option>
                            <option value="ringan">Ringan (5 - 10 Poin)</option>
                            <option value="sedang">Sedang (15 - 25 Poin)</option>
                            <option value="berat">Berat (35 - 50 Poin)</option>
                        </select>
                    </div>

                    <!-- Pilih Aturan Tatib -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Aturan Tata Tertib yang Dilanggar <span class="text-rose-500">*</span>
                        </label>
                        <select name="discipline_rule_id" x-model="selectedRuleId" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold focus:outline-hidden focus:border-rose-500 transition @error('discipline_rule_id') border-rose-500 @enderror">
                            <option value="">-- Pilih Aturan Tata Tertib --</option>
                            @foreach($rules as $rl)
                                <option value="{{ $rl->id }}" x-show="selectedCategory === 'all' || selectedCategory === '{{ $rl->category }}'">
                                    [{{ $rl->code }}] {{ $rl->name }} (-{{ $rl->points_deduction }} Pt)
                                </option>
                            @endforeach
                        </select>
                        @error('discipline_rule_id')
                            <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Rekomendasi Sanksi Otomatis -->
                    <template x-if="currentRule && currentRule.recommended_action">
                        <div class="sm:col-span-2 p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 text-xs">
                            <span class="text-[10px] font-bold text-amber-800 uppercase block">Rekomendasi Tindakan Pembinaan Resmi:</span>
                            <div class="text-amber-900 font-medium mt-0.5" x-text="currentRule.recommended_action"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Section 3: Waktu, Lokasi & Kronologi Insiden -->
            <div class="space-y-4 pt-2">
                <div class="border-b border-slate-100 pb-2">
                    <span class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="bi bi-clock-history text-rose-600"></i> Kronologi & Detail Kejadian
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Tanggal Kejadian -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Tanggal Insiden <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="incident_date" value="{{ old('incident_date', date('Y-m-d')) }}" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden focus:border-rose-500 transition">
                    </div>

                    <!-- Jam Kejadian -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Waktu / Jam Insiden</label>
                        <input type="time" name="incident_time" value="{{ old('incident_time', date('H:i')) }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden focus:border-rose-500 transition">
                    </div>

                    <!-- Lokasi Kejadian -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Tempat Kejadian</label>
                        <input type="text" name="location" value="{{ old('location', 'Ruang Kelas') }}" placeholder="Contoh: Gerbang Depan / Kantin"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden focus:border-rose-500 transition">
                    </div>

                    <!-- Kronologi Kejadian -->
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Uraian Kronologi Insiden <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="description" rows="3" required placeholder="Jelaskan kronologi kejadian secara objektif dan faktual..."
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden focus:border-rose-500 transition @error('description') border-rose-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tindakan Pembinaan yang Sudah Dilakukan -->
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Tindakan Pembinaan yang Telah Dilakukan Oleh Guru / Petugas
                        </label>
                        <input type="text" name="action_taken" value="{{ old('action_taken', 'Diberikan teguran lisan & nasihat budi pekerti secara empatik') }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden focus:border-rose-500 transition">
                    </div>

                    <!-- Unggah Bukti Foto -->
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Unggah Bukti Foto Dokumentasi (Opsional)</label>
                        <div class="flex items-center gap-4">
                            <input type="file" name="evidence_photo" accept="image/jpeg,image/png,image/webp"
                                @change="const f = $event.target.files[0]; if(f) previewPhotoUrl = URL.createObjectURL(f);"
                                class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer border border-slate-200 rounded-xl bg-slate-50">
                        </div>
                        <template x-if="previewPhotoUrl">
                            <div class="mt-2">
                                <img :src="previewPhotoUrl" alt="Pratinjau Bukti" class="h-32 rounded-xl object-cover border border-slate-200">
                            </div>
                        </template>
                    </div>

                    <!-- Pilihan Khusus Admin: Auto Approve Langsung -->
                    @if(Auth::user()->isAdmin())
                        <div class="sm:col-span-3 p-3.5 rounded-xl bg-indigo-50/70 border border-indigo-200">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="auto_approve" value="1" checked class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                                <span class="text-xs font-bold text-indigo-950">
                                    Disetujui Langsung oleh Kepala Sekolah (Poin siswa langsung dikurangkan)
                                </span>
                            </label>
                            <p class="text-[10px] text-indigo-700 mt-0.5 ml-6">Jika tidak dicentang, laporan akan berstatus Pending dan saldo poin siswa tidak langsung terpotong.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                <a href="{{ route('violations.index') }}" class="btn-outline text-xs px-4 py-2.5">
                    Batal
                </a>
                <button type="submit" class="btn-primary text-xs px-5 py-2.5 flex items-center gap-2 shadow-xs cursor-pointer">
                    <i class="bi bi-send-check-fill"></i>
                    <span>Kirim Catatan Pelanggaran</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
