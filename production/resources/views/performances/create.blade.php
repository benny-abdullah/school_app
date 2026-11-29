@extends('layouts.app')

@section('title', 'Input Jurnal Kinerja & Aktivitas GTK - SDN Kebonagung')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="performanceForm()">
    <!-- Header Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 border border-rose-200 text-rose-700">
                    <i class="bi bi-camera-fill"></i> E-Kinerja Harian GTK
                </span>
                <span class="text-xs text-slate-400">&bull; Bukti Foto / Selfie</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pelaporan Kinerja & Aktivitas</h1>
            <p class="text-xs text-slate-500 mt-1">
                Dokumentasikan kegiatan kedinasan, waktu pelaksanaan, serta bukti foto fisik/selfie di lapangan.
            </p>
        </div>

        <a href="{{ route('performances.index') }}" class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 self-start sm:self-auto">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Jurnal</span>
        </a>
    </div>

    <!-- Main Card Form -->
    <div class="card p-6 sm:p-8">
        <form method="POST" action="{{ route('performances.store') }}" enctype="multipart/form-data" class="space-y-6" @submit="handleSubmit($event)">
            @csrf

            <!-- Hidden input untuk data base64 selfie jika menggunakan kamera -->
            <input type="hidden" name="capture_method" :value="photoMode">
            <input type="hidden" name="selfie_data" :value="capturedSelfieData">

            <!-- Panel 1: Waktu & Kategori Kegiatan -->
            <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-200/90 space-y-4">
                <h3 class="text-xs font-black uppercase text-slate-700 tracking-wider flex items-center gap-2">
                    <i class="bi bi-calendar-event text-rose-600"></i> Jadwal & Klasifikasi Kegiatan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kegiatan <span class="text-rose-500">*</span></label>
                        <input type="date" name="activity_date" value="{{ old('activity_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required class="form-input text-xs w-full">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jam Mulai <span class="text-rose-500">*</span></label>
                        <input type="time" name="start_time" x-model="startTime" @change="calcDuration()" required class="form-input text-xs w-full">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jam Selesai <span class="text-rose-500">*</span></label>
                        <input type="time" name="end_time" x-model="endTime" @change="calcDuration()" required class="form-input text-xs w-full">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-200/70">
                    <span class="text-slate-500 font-medium">Estimasi Durasi Kerja:</span>
                    <span class="font-extrabold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-200" x-text="durationText">
                        0 Menit
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Kegiatan Kedinasan <span class="text-rose-500">*</span></label>
                        <select name="category_id" required class="form-select text-xs w-full">
                            <option value="">-- Pilih Kategori Kegiatan --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Pelaksanaan</label>
                        <input type="text" name="location_tag" value="{{ old('location_tag', 'Ruang Kelas / Lingkungan Sekolah') }}" placeholder="Contoh: Ruang Kelas 5D, Lab Komputer, Aula" class="form-input text-xs w-full">
                    </div>
                </div>
            </div>

            <!-- Panel 2: Uraian Capaian Kinerja -->
            <div class="space-y-4">
                <h3 class="text-xs font-black uppercase text-slate-700 tracking-wider flex items-center gap-2">
                    <i class="bi bi-file-text text-rose-600"></i> Uraian & Capaian Hasil Kegiatan
                </h3>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Pokok Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Pembelajaran IPAS Materi Rantai Makanan & Praktik Ekosistem" class="form-input text-xs w-full">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lengkap & Capaian Hasil (Output) <span class="text-rose-500">*</span></label>
                    <textarea name="description" rows="4" required placeholder="Jelaskan secara rinci apa yang dilaksanakan, interaksi bersama siswa/dewan guru, dan hasil capaian yang diperoleh..." class="form-textarea text-xs w-full">{{ old('description') }}</textarea>
                    <p class="text-[11px] text-slate-400 mt-1">Uraian ini akan ditelaah oleh Kepala Sekolah sebagai dasar pengesahan kinerja.</p>
                </div>
            </div>

            <!-- Panel 3: Bukti Foto / Selfie Interaktif -->
            <div class="p-5 bg-gradient-to-br from-slate-50 via-white to-rose-50/20 rounded-2xl border border-slate-200 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-xs font-black uppercase text-slate-900 tracking-wider flex items-center gap-2">
                            <i class="bi bi-camera-fill text-rose-600"></i> Bukti Dokumentasi Kegiatan / Selfie <span class="text-rose-500">*</span>
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Pilih metode pengambilan foto: jepret selfie langsung atau unggah foto galeri.</p>
                    </div>

                    <!-- Toggle Pilihan Tab Metode -->
                    <div class="inline-flex p-1 bg-slate-100 rounded-xl">
                        <button type="button" @click="setPhotoMode('camera_selfie')" :class="photoMode === 'camera_selfie' ? 'bg-white text-rose-700 shadow-xs font-bold' : 'text-slate-600 font-medium'" class="px-3 py-1.5 text-xs rounded-lg transition flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-camera-video-fill"></i>
                            <span>Kamera Selfie</span>
                        </button>
                        <button type="button" @click="setPhotoMode('file_upload')" :class="photoMode === 'file_upload' ? 'bg-white text-rose-700 shadow-xs font-bold' : 'text-slate-600 font-medium'" class="px-3 py-1.5 text-xs rounded-lg transition flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-upload"></i>
                            <span>Unggah Foto</span>
                        </button>
                    </div>
                </div>

                <!-- Bagian Opsi 1: Kamera Selfie WebRTC -->
                <div x-show="photoMode === 'camera_selfie'" class="space-y-4">
                    <div class="max-w-md mx-auto">
                        <!-- Kotak Video / Kamera -->
                        <div class="relative bg-slate-900 rounded-2xl overflow-hidden aspect-4/3 flex items-center justify-center border-2 border-slate-800 shadow-inner">
                            <video x-ref="video" autoplay playsinline class="w-full h-full object-cover transform scale-x-[-1]" x-show="isCameraStreaming && !capturedSelfieData"></video>
                            
                            <!-- Pratinjau Foto yang Dijepret -->
                            <img :src="capturedSelfieData" x-show="capturedSelfieData" class="w-full h-full object-cover rounded-xl" alt="Selfie Preview">

                            <!-- Placeholder Kamera Mati -->
                            <div x-show="!isCameraStreaming && !capturedSelfieData" class="text-center p-6 text-slate-400">
                                <i class="bi bi-camera text-4xl text-slate-500 mb-2 block"></i>
                                <p class="text-xs font-bold text-slate-300">Kamera Belum Aktif</p>
                                <p class="text-[11px] text-slate-500 mt-1">Klik tombol di bawah untuk mengaktifkan kamera selfie HP/Laptop Anda.</p>
                            </div>

                            <!-- Watermark Stempel Waktu Overlay -->
                            <div x-show="capturedSelfieData" class="absolute bottom-2 left-2 right-2 bg-slate-900/80 backdrop-blur-xs text-white p-2 rounded-lg text-[10px] flex items-center justify-between">
                                <div>
                                    <span class="font-bold block text-rose-400">SDN KEBONAGUNG - E-KINERJA</span>
                                    <span x-text="capturedTimestamp"></span>
                                </div>
                                <span class="bg-emerald-500/20 text-emerald-300 px-2 py-0.5 rounded text-[9px] font-bold">Terverifikasi</span>
                            </div>
                        </div>

                        <!-- Canvas Tersembunyi untuk Capture -->
                        <canvas x-ref="canvas" class="hidden"></canvas>

                        <!-- Tombol Kontrol Kamera -->
                        <div class="flex items-center justify-center gap-3 mt-4">
                            <button type="button" x-show="!isCameraStreaming && !capturedSelfieData" @click="startCamera()" class="btn-secondary px-4 py-2.5 text-xs flex items-center gap-2 text-rose-700 border-rose-300 hover:bg-rose-50 shadow-xs cursor-pointer font-bold">
                                <i class="bi bi-camera-fill text-base"></i>
                                <span>Buka Kamera Selfie</span>
                            </button>

                            <button type="button" x-show="isCameraStreaming && !capturedSelfieData" @click="takeSelfie()" class="btn-primary px-5 py-2.5 text-xs flex items-center gap-2 shadow-md cursor-pointer font-bold">
                                <i class="bi bi-circle-fill text-rose-200 animate-pulse"></i>
                                <span>Jepret Foto Selfie</span>
                            </button>

                            <button type="button" x-show="capturedSelfieData" @click="retakeSelfie()" class="btn-secondary px-4 py-2 text-xs flex items-center gap-1.5 text-slate-600 border-slate-300 hover:bg-slate-50 cursor-pointer">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                <span>Foto Ulang</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bagian Opsi 2: Unggah Berkas Foto Galeri -->
                <div x-show="photoMode === 'file_upload'" class="space-y-3">
                    <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 text-center hover:bg-slate-50/70 transition cursor-pointer" @click="$refs.fileInput.click()">
                        <input type="file" x-ref="fileInput" name="photo_file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="handleFileUpload($event)">
                        
                        <template x-if="!uploadedFilePreview">
                            <div>
                                <i class="bi bi-cloud-arrow-up text-4xl text-rose-500 mb-2 block"></i>
                                <p class="text-xs font-bold text-slate-800">Pilih Berkas Foto Dokumentasi</p>
                                <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, atau WEBP (Maksimal 5 MB)</p>
                                <button type="button" class="btn-secondary px-3 py-1.5 text-xs mt-3 inline-flex items-center gap-1">
                                    <i class="bi bi-folder2-open"></i> Jelajahi File
                                </button>
                            </div>
                        </template>

                        <template x-if="uploadedFilePreview">
                            <div class="space-y-3">
                                <img :src="uploadedFilePreview" class="max-h-56 mx-auto rounded-xl object-contain shadow-xs border border-slate-200">
                                <div class="flex items-center justify-center gap-2">
                                    <span class="text-xs font-bold text-slate-700" x-text="uploadedFileName"></span>
                                    <button type="button" @click.stop="clearUploadedFile()" class="text-rose-600 hover:text-rose-800 text-xs font-semibold">
                                        (Ganti Foto)
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi Simpan -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('performances.index') }}" class="btn-secondary px-5 py-2.5 text-xs">
                    Batal
                </a>
                <button type="submit" class="btn-primary px-6 py-2.5 text-xs flex items-center gap-2 shadow-md cursor-pointer font-bold">
                    <i class="bi bi-send-check-fill text-sm"></i>
                    <span>Ajukan Laporan Kinerja</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function performanceForm() {
    return {
        photoMode: 'camera_selfie',
        startTime: '{{ old('start_time', '07:30') }}',
        endTime: '{{ old('end_time', '09:30') }}',
        durationText: '120 Menit (2.0 Jam)',
        isCameraStreaming: false,
        cameraStream: null,
        capturedSelfieData: null,
        capturedTimestamp: '',
        uploadedFilePreview: null,
        uploadedFileName: '',

        init() {
            this.calcDuration();
        },

        calcDuration() {
            if (!this.startTime || !this.endTime) return;
            const [sH, sM] = this.startTime.split(':').map(Number);
            const [eH, eM] = this.endTime.split(':').map(Number);
            let diff = (eH * 60 + eM) - (sH * 60 + sM);
            if (diff > 0) {
                const hours = (diff / 60).toFixed(1);
                this.durationText = `${diff} Menit (${hours} Jam)`;
            } else {
                this.durationText = 'Waktu selesai tidak valid';
            }
        },

        setPhotoMode(mode) {
            this.photoMode = mode;
            if (mode !== 'camera_selfie') {
                this.stopCamera();
            }
        },

        startCamera() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Peramban Anda tidak mendukung akses kamera langsung. Silakan gunakan opsi Unggah Foto.');
                this.photoMode = 'file_upload';
                return;
            }

            navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                audio: false
            })
            .then(stream => {
                this.cameraStream = stream;
                this.$refs.video.srcObject = stream;
                this.isCameraStreaming = true;
            })
            .catch(err => {
                console.error('Kamera error:', err);
                alert('Tidak dapat mengakses kamera. Pastikan izin kamera telah disetujui di peramban Anda.');
            });
        },

        stopCamera() {
            if (this.cameraStream) {
                this.cameraStream.getTracks().forEach(track => track.stop());
                this.cameraStream = null;
            }
            this.isCameraStreaming = false;
        },

        takeSelfie() {
            const video = this.$refs.video;
            const canvas = this.$refs.canvas;
            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;

            const ctx = canvas.getContext('2d');
            // Cerminkan gambar selfie agar natural
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Watermark stempel tanggal & jam pada gambar
            ctx.setTransform(1, 0, 0, 1, 0, 0);
            ctx.fillStyle = 'rgba(15, 23, 42, 0.75)';
            ctx.fillRect(10, canvas.height - 40, canvas.width - 20, 30);
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 12px sans-serif';
            const now = new Date();
            const dateStr = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            const timeStr = now.toLocaleTimeString('id-ID') + ' WIB';
            ctx.fillText(`SDN KEBONAGUNG • ${dateStr} • ${timeStr}`, 20, canvas.height - 20);

            this.capturedSelfieData = canvas.toDataURL('image/jpeg', 0.85);
            this.capturedTimestamp = `${dateStr} • ${timeStr}`;

            this.stopCamera();
        },

        retakeSelfie() {
            this.capturedSelfieData = null;
            this.startCamera();
        },

        handleFileUpload(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran berkas maksimal 5 MB.');
                    this.clearUploadedFile();
                    return;
                }
                this.uploadedFileName = file.name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.uploadedFilePreview = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        },

        clearUploadedFile() {
            this.uploadedFilePreview = null;
            this.uploadedFileName = '';
            if (this.$refs.fileInput) {
                this.$refs.fileInput.value = '';
            }
        },

        handleSubmit(e) {
            if (this.photoMode === 'camera_selfie' && !this.capturedSelfieData) {
                e.preventDefault();
                alert('Silakan jepret foto selfie terlebih dahulu sebagai bukti pelaksanaan kegiatan.');
                return false;
            }
            if (this.photoMode === 'file_upload' && !this.uploadedFilePreview) {
                e.preventDefault();
                alert('Silakan pilih berkas foto dokumentasi kegiatan terlebih dahulu.');
                return false;
            }
        }
    };
}
</script>
@endsection
