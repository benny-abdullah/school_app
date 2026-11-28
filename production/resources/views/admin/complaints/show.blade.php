@extends('layouts.app')

@section('title', 'Penanganan Pengaduan ' . $complaint->ticket_number . ' - Kepala Sekolah')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.complaints.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 shadow-2xs transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Pusat Pengaduan
        </a>
        <div class="flex items-center gap-2">
            <span class="text-xs font-mono font-bold text-rose-600 bg-rose-50 px-3 py-1 rounded-full border border-rose-200">
                Tiket: {{ $complaint->ticket_number }}
            </span>
        </div>
    </div>

    <!-- Layout 2 Kolom: Detail Kasus vs Form Tindak Lanjut -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Rincian Aduan dari Orang Tua (1 Col) -->
        <div class="lg:col-span-1 space-y-6">
            <div class="card p-5 space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border inline-block mb-1.5 {{ $complaint->category_badge['class'] }}">
                        <i class="bi {{ $complaint->category_badge['icon'] }}"></i> {{ $complaint->category_badge['label'] }}
                    </span>
                    <h2 class="text-base font-extrabold text-slate-900 leading-snug">{{ $complaint->title }}</h2>
                    <span class="text-[11px] text-slate-400 block mt-1">Masuk: {{ $complaint->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>

                <!-- Status Saat Ini -->
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Status Penanganan</span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold border inline-block {{ $complaint->status_badge['class'] }}">
                        <i class="bi {{ $complaint->status_badge['icon'] }}"></i> {{ $complaint->status_badge['label'] }}
                    </span>
                </div>

                <!-- Info Pelapor -->
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5 text-xs">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Identitas Pelapor</span>
                    <div class="font-extrabold text-slate-900">{{ $complaint->parentUser?->name }}</div>
                    <div class="text-[11px] text-slate-500 font-mono"><i class="bi bi-telephone"></i> {{ $complaint->parentUser?->phone ?? '-' }}</div>
                    @if($complaint->is_anonymous)
                        <span class="inline-block mt-1 px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">
                            <i class="bi bi-incognito"></i> Permintaan Anonim di Dokumen Luar
                        </span>
                    @endif
                </div>

                <!-- Info Siswa Terkait -->
                @if($complaint->student)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1 text-xs">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Siswa Terkait</span>
                        <div class="font-extrabold text-slate-900">{{ $complaint->student->name }}</div>
                        <div class="text-[11px] text-slate-500 font-mono">NISN: {{ $complaint->student->nisn }} &bull; Rombel {{ $complaint->student->classroom?->name }}</div>
                    </div>
                @endif

                <!-- Foto Bukti Awal -->
                @if($complaint->attachment_photo)
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Foto Bukti dari Pelapor:</span>
                        <a href="{{ asset('storage/' . $complaint->attachment_photo) }}" target="_blank" class="block border border-slate-200 rounded-xl overflow-hidden hover:opacity-90 transition shadow-2xs">
                            <img src="{{ asset('storage/' . $complaint->attachment_photo) }}" alt="Bukti Awal" class="w-full h-40 object-cover">
                        </a>
                        <span class="text-[10px] text-slate-400 text-center block mt-1">Klik gambar untuk memperbesar</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Kronologi Kasus & Formulir Eksekusi Tindak Lanjut (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Kronologi Kasus -->
            <div class="card p-6 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <i class="bi bi-file-earmark-text text-rose-600"></i> Uraian Kronologi Aduan dari Orang Tua
                    </h3>
                    @if($complaint->incident_date)
                        <span class="text-xs text-slate-500 font-medium">Tgl Kejadian: {{ $complaint->incident_date->format('d/m/Y') }}</span>
                    @endif
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 leading-relaxed whitespace-pre-line font-medium">
                    {{ $complaint->description }}
                </div>

                @if($complaint->incident_location)
                    <div class="text-xs text-slate-500">
                        <strong>Lokasi Kejadian:</strong> {{ $complaint->incident_location }}
                    </div>
                @endif
            </div>

            <!-- FORM TINDAK LANJUT RESMI KEPALA SEKOLAH -->
            <div class="card overflow-hidden border-2 border-rose-200">
                <div class="card-header bg-gradient-to-r from-rose-600/15 via-white to-white p-5 border-b border-slate-200 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-lg shadow-sm">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Lembar Eksekusi Tindak Lanjut Kepala Sekolah</h2>
                        <p class="text-xs text-slate-500">Wewenang penuh Kepala Sekolah dalam penyelesaian aduan & pembinaan</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.complaints.update_status', $complaint->id) }}" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf
                    @method('PATCH')

                    <!-- 1. Pilihan Status Penanganan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tetapkan Status Kasus <span class="text-rose-600">*</span></label>
                        <select name="status" required class="form-select text-xs w-full font-bold">
                            <option value="in_investigation" {{ old('status', $complaint->status) === 'in_investigation' ? 'selected' : '' }}>
                                🔍 Sedang Ditelaah / Dalam Investigasi Tertutup
                            </option>
                            <option value="resolved" {{ old('status', $complaint->status) === 'resolved' ? 'selected' : '' }}>
                                ✅ Selesai Ditindaklanjuti (Kasus Tuntas / Mediasi Selesai)
                            </option>
                            <option value="rejected" {{ old('status', $complaint->status) === 'rejected' ? 'selected' : '' }}>
                                ❌ Ditolak / Tidak Ditemukan Pelanggaran
                            </option>
                        </select>
                    </div>

                    <!-- 2. Tindakan Nyata Penyelesaian (Dapat dibaca oleh Orang Tua) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Tindakan Nyata Penyelesaian <span class="text-rose-600">*</span>
                        </label>
                        <span class="text-[11px] text-slate-500 block mb-1.5">Penjelasan hasil penanganan ini <strong>akan dapat dibaca oleh orang tua pelapor</strong> di portal akunnya.</span>
                        <textarea name="action_taken" rows="4" required placeholder="Contoh: Telah dilaksanakan dialog mediasi kekeluargaan bersama wali murid kedua pihak di ruang kepala sekolah, kedua siswa saling meminta maaf dan telah didampingi guru BK. Kondisi kelas telah kembali kondusif..." class="form-input text-xs w-full leading-relaxed">{{ old('action_taken', $complaint->action_taken) }}</textarea>
                    </div>

                    <!-- 3. Unggah Foto Bukti Dukung Tindak Lanjut (Berita Acara / Nota Dinas) -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                        <label class="block text-xs font-bold text-slate-700">Foto Bukti Dukung Tindak Lanjut (Berita Acara / Mediasi / Perbaikan)</label>
                        @if($complaint->follow_up_evidence)
                            <div class="flex items-center gap-3 p-2 bg-white rounded-lg border border-slate-200">
                                <img src="{{ asset('storage/' . $complaint->follow_up_evidence) }}" alt="Bukti Tindak Lanjut" class="w-16 h-12 object-cover rounded border">
                                <div class="text-xs text-slate-600">Foto bukti tindak lanjut sudah tersimpan. Unggah berkas baru jika ingin mengganti.</div>
                            </div>
                        @endif
                        <input type="file" name="follow_up_evidence" accept="image/jpeg,image/png,image/jpg,image/webp" class="form-input text-xs w-full file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                        <p class="text-[11px] text-slate-400">Lampirkan foto lembar berita acara mediasi damai bermaterai/bertandatangan, foto perbaikan fasilitas, atau surat pernyataan.</p>
                    </div>

                    <!-- 4. Catatan Rahasia Investigasi Internal (Hanya Arsip Kepsek) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Khusus Investigasi Internal (Arsip Rahasia Kepsek)</label>
                        <textarea name="investigation_notes" rows="2" placeholder="Catatan internal yang tidak ditampilkan ke publik (opsional)..." class="form-input text-xs w-full">{{ old('investigation_notes', $complaint->investigation_notes) }}</textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.complaints.index') }}" class="btn-secondary px-4 py-2 text-xs">Kembali</a>
                        <button type="submit" class="btn-primary px-5 py-2 text-xs flex items-center gap-2 cursor-pointer shadow-xs">
                            <i class="bi bi-shield-check text-sm"></i>
                            <span>Simpan & Publikasikan Hasil Tindak Lanjut</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
