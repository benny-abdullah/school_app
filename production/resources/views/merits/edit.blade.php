@extends('layouts.app')

@section('title', 'Edit Prestasi Siswa - STAR-KIDS')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('merits.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Direktori Prestasi
        </a>
        <span class="text-xs font-semibold text-slate-400">Pembaruan Data Prestasi Siswa</span>
    </div>

    <!-- Card Form -->
    <div class="card overflow-hidden">
        <div class="card-header bg-gradient-to-r from-blue-500/10 via-white to-white p-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-lg shadow-sm">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900">Perbarui Prestasi Siswa</h1>
                <p class="text-xs text-slate-500">Mengubah catatan capaian ananda <strong class="text-slate-800">{{ $merit->student?->name }}</strong></p>
            </div>
        </div>

        <form method="POST" action="{{ route('merits.update', $merit->id) }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <!-- Identitas Siswa (Readonly) -->
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Peserta Didik</span>
                    <span class="text-sm font-extrabold text-slate-900">{{ $merit->student?->name }}</span>
                    <span class="text-xs text-slate-500 block font-mono">NISN: {{ $merit->student?->nisn }} &bull; Rombel {{ $merit->student?->classroom?->name }}</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Status Pengesahan</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $merit->status_badge['class'] }}">
                        {{ $merit->status_badge['label'] }}
                    </span>
                </div>
            </div>

            <!-- Kategori & Tingkat -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Capaian <span class="text-rose-600">*</span></label>
                    <select name="category" required class="form-select text-xs w-full">
                        <option value="akademik" {{ old('category', $merit->category) === 'akademik' ? 'selected' : '' }}>🏆 Akademik & Sains</option>
                        <option value="non_akademik" {{ old('category', $merit->category) === 'non_akademik' ? 'selected' : '' }}>🎨 Olahraga & Seni</option>
                        <option value="karakter_teladan" {{ old('category', $merit->category) === 'karakter_teladan' ? 'selected' : '' }}>⭐ Karakter & Budi Pekerti</option>
                        <option value="kepramukaan_keagamaan" {{ old('category', $merit->category) === 'kepramukaan_keagamaan' ? 'selected' : '' }}>🏕️ Pramuka & Religi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tingkat Wilayah <span class="text-rose-600">*</span></label>
                    <select name="level" required class="form-select text-xs w-full">
                        <option value="sekolah" {{ old('level', $merit->level) === 'sekolah' ? 'selected' : '' }}>Tingkat Sekolah</option>
                        <option value="kecamatan" {{ old('level', $merit->level) === 'kecamatan' ? 'selected' : '' }}>Tingkat Kecamatan</option>
                        <option value="kota" {{ old('level', $merit->level) === 'kota' ? 'selected' : '' }}>Kota Pasuruan</option>
                        <option value="provinsi" {{ old('level', $merit->level) === 'provinsi' ? 'selected' : '' }}>Jawa Timur (Provinsi)</option>
                        <option value="nasional" {{ old('level', $merit->level) === 'nasional' ? 'selected' : '' }}>Nasional</option>
                    </select>
                </div>
            </div>

            <!-- Judul & Penyelenggara -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Prestasi / Kejuaraan <span class="text-rose-600">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $merit->title) }}" required class="form-input text-xs w-full">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Lembaga Penyelenggara</label>
                    <input type="text" name="organizer" value="{{ old('organizer', $merit->organizer) }}" class="form-input text-xs w-full">
                </div>
            </div>

            <!-- Tanggal & Poin -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Perolehan Piagam <span class="text-rose-600">*</span></label>
                    <input type="date" name="award_date" value="{{ old('award_date', $merit->award_date->format('Y-m-d')) }}" required class="form-input text-xs w-full">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Bobot Poin Reward <span class="text-rose-600">*</span></label>
                    <div class="flex items-center gap-2">
                        <input type="number" name="points_reward" value="{{ old('points_reward', $merit->points_reward) }}" min="1" max="100" required class="form-input text-xs w-28 font-bold text-purple-700">
                        <span class="text-xs text-slate-500 font-medium">Poin apresiasi</span>
                    </div>
                </div>
            </div>

            <!-- Foto Piagam Saat Ini & Ganti Foto -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Piagam / Sertifikat</label>
                @if($merit->certificate_photo)
                    <div class="mb-2 flex items-center gap-3 p-2 bg-slate-50 border border-slate-200 rounded-xl">
                        <img src="{{ asset('storage/' . $merit->certificate_photo) }}" alt="Foto Piagam" class="w-16 h-12 object-cover rounded-lg border border-slate-200 shadow-2xs">
                        <div class="text-xs text-slate-600">Foto sertifikat terpasang. Unggah berkas baru di bawah jika ingin mengganti.</div>
                    </div>
                @endif
                <input type="file" name="certificate_photo" accept="image/jpeg,image/png,image/jpg,image/webp" class="form-input text-xs w-full file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi / Catatan Tambahan</label>
                <textarea name="description" rows="3" class="form-input text-xs w-full">{{ old('description', $merit->description) }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('merits.index') }}" class="btn-secondary px-4 py-2 text-xs">Batal</a>
                <button type="submit" class="btn-primary px-5 py-2 text-xs flex items-center gap-2 cursor-pointer shadow-xs">
                    <i class="bi bi-check2 text-sm"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
