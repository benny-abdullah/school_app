@extends('layouts.app')

@section('title', 'Kirim Pengaduan & Aspirasi - Portal Orang Tua')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('ortu.complaints.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat Pengaduan
        </a>
        <span class="text-xs font-semibold text-slate-400">Layanan Aspirasi Langsung ke Kepala Sekolah</span>
    </div>

    <!-- Card Form -->
    <div class="card overflow-hidden">
        <div class="card-header bg-gradient-to-r from-rose-500/10 via-white to-white p-5 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-lg shadow-sm">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900">Formulir Pengaduan & Aspirasi Tertutup</h1>
                <p class="text-xs text-slate-500">Laporan Anda diteruskan langsung secara rahasia ke meja Kepala Sekolah</p>
            </div>
        </div>

        <form method="POST" action="{{ route('ortu.complaints.store') }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <!-- Identitas Pelapor (Readonly Info) -->
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pelapor Terverifikasi</span>
                    <span class="text-sm font-extrabold text-slate-900">{{ $user->name }}</span>
                    <span class="text-xs text-slate-500 block">Wali dari ananda: <strong>{{ $student?->name ?? 'Siswa Terdaftar' }}</strong> (Kelas {{ $student?->classroom?->code ?? '-' }})</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block"><i class="bi bi-shield-check"></i> Saluran Enkripsi</span>
                    <span class="text-xs font-bold text-slate-700">Langsung ke Kepsek</span>
                </div>
            </div>

            <!-- Kategori Pengaduan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Pengaduan <span class="text-rose-600">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer border-2 rounded-xl p-3 flex items-center gap-3 transition has-checked:border-rose-600 has-checked:bg-rose-50/40 border-slate-200">
                        <input type="radio" name="category" value="bullying_kekerasan" class="text-rose-600 focus:ring-rose-500" {{ old('category', 'bullying_kekerasan') === 'bullying_kekerasan' ? 'checked' : '' }}>
                        <div>
                            <span class="block text-xs font-extrabold text-slate-900">🛡️ Bullying / Kekerasan</span>
                            <span class="block text-[11px] text-slate-500">Perundungan fisik, verbal, atau sosial</span>
                        </div>
                    </label>

                    <label class="cursor-pointer border-2 rounded-xl p-3 flex items-center gap-3 transition has-checked:border-amber-600 has-checked:bg-amber-50/40 border-slate-200">
                        <input type="radio" name="category" value="sarana_prasarana" class="text-amber-600 focus:ring-amber-500" {{ old('category') === 'sarana_prasarana' ? 'checked' : '' }}>
                        <div>
                            <span class="block text-xs font-extrabold text-slate-900">🏫 Sarana & Fasilitas</span>
                            <span class="block text-[11px] text-slate-500">Kebersihan, toilet, kantin, ruang kelas</span>
                        </div>
                    </label>

                    <label class="cursor-pointer border-2 rounded-xl p-3 flex items-center gap-3 transition has-checked:border-blue-600 has-checked:bg-blue-50/40 border-slate-200">
                        <input type="radio" name="category" value="layanan_akademik" class="text-blue-600 focus:ring-blue-500" {{ old('category') === 'layanan_akademik' ? 'checked' : '' }}>
                        <div>
                            <span class="block text-xs font-extrabold text-slate-900">📚 Layanan Belajar & KBM</span>
                            <span class="block text-[11px] text-slate-500">Proses belajar, materi, atau tugas</span>
                        </div>
                    </label>

                    <label class="cursor-pointer border-2 rounded-xl p-3 flex items-center gap-3 transition has-checked:border-purple-600 has-checked:bg-purple-50/40 border-slate-200">
                        <input type="radio" name="category" value="lainnya" class="text-purple-600 focus:ring-purple-500" {{ old('category') === 'lainnya' ? 'checked' : '' }}>
                        <div>
                            <span class="block text-xs font-extrabold text-slate-900">💬 Aspirasi & Usulan</span>
                            <span class="block text-[11px] text-slate-500">Saran kemajuan atau aspirasi umum</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Judul Pengaduan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul / Pokok Masalah <span class="text-rose-600">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Dugaan perundungan saat jam istirahat di lapangan sekolah" class="form-input text-xs w-full">
                @error('title')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Uraian Kronologi Lengkap -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Uraian Kejadian / Kronologi Lengkap <span class="text-rose-600">*</span></label>
                <textarea name="description" rows="5" required placeholder="Jelaskan secara rinci waktu kejadian, pihak yang terlibat, dan kronologi masalah agar Kepala Sekolah dapat menindaklanjuti secara akurat..." class="form-input text-xs w-full leading-relaxed">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal & Lokasi Kejadian (Opsional) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Perkiraan Tanggal Kejadian</label>
                    <input type="date" name="incident_date" value="{{ old('incident_date') }}" class="form-input text-xs w-full">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Tempat Kejadian</label>
                    <input type="text" name="incident_location" value="{{ old('incident_location') }}" placeholder="Contoh: Lapangan basket / Kantin belakang" class="form-input text-xs w-full">
                </div>
            </div>

            <!-- Unggah Foto Bukti Pendukung -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Bukti Awal (Jika Ada)</label>
                <input type="file" name="attachment_photo" accept="image/jpeg,image/png,image/jpg,image/webp" class="form-input text-xs w-full file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, atau WebP (Foto luka/memar, fasilitas rusak, atau tangkapan layar pesan WA). Maksimal 3MB.</p>
            </div>

            <!-- Opsi Sifat Laporan Anonim -->
            <div class="p-4 rounded-xl bg-slate-100/70 border border-slate-200 flex items-start gap-3">
                <input type="checkbox" name="is_anonymous" id="isAnonymous" value="1" {{ old('is_anonymous') ? 'checked' : '' }} class="mt-0.5 rounded text-rose-600 focus:ring-rose-500">
                <label for="isAnonymous" class="text-xs cursor-pointer">
                    <strong class="font-bold text-slate-900 block"><i class="bi bi-incognito"></i> Kirim Laporan Sebagai "Anonim / Rahasia"</strong>
                    <span class="text-slate-600">Centang opsi ini jika Anda ingin identitas Anda dan ananda disamarkan di dokumen tindak lanjut formal. Hanya Kepala Sekolah yang memegang kunci enkripsi data Anda.</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('ortu.complaints.index') }}" class="btn-secondary px-4 py-2 text-xs">Batal</a>
                <button type="submit" class="btn-primary px-5 py-2 text-xs flex items-center gap-2 cursor-pointer shadow-xs">
                    <i class="bi bi-send-fill text-sm"></i>
                    <span>Kirim Pengaduan ke Kepala Sekolah</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
