@extends('layouts.app')

@section('title', 'Buku Panduan Pengoperasian & SOP Lengkap - STAR-KIDS')

@section('content')
<div class="space-y-6" x-data="{
    activeTab: '{{ $activeTab }}',
    searchKeyword: '{{ $search }}',
    matchesSearch(text) {
        if (!this.searchKeyword) return true;
        return text.toLowerCase().includes(this.searchKeyword.toLowerCase());
    }
}">
    <!-- Header Banner & Quick Actions -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold mb-2">
                <i class="bi bi-book-half"></i> Standar Operasional Prosedur (SOP)
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Buku Panduan Pengoperasian Sistem</h1>
            <p class="text-xs text-slate-500 mt-1 max-w-2xl">
                Pedoman tata cara pengoperasian terpadu untuk seluruh modul aplikasi STAR-KIDS UPTD SDN Kebonagung berdasarkan 4 peran pengguna (*Role-Based Access Control*).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a :href="'{{ route('guide.export.pdf') }}?role=' + activeTab" target="_blank" 
               class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50 transition" title="Unduh format PDF resmi bertanda tangan">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh SOP Resmi (PDF)</span>
            </a>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
                <i class="bi bi-patch-check-fill text-emerald-600"></i> Panduan v1.0
            </span>
        </div>
    </div>

    <!-- Filter & Role Switcher Bar -->
    <div class="card p-4 flex flex-col sm:flex-row items-center justify-between gap-3 bg-white border border-slate-200">
        <!-- Role Tabs Selector -->
        <div class="flex items-center p-1 bg-slate-100 rounded-xl border border-slate-200 text-xs font-bold w-full sm:w-auto overflow-x-auto">
            <button type="button" @click="activeTab = 'kepsek'" 
                    :class="activeTab === 'kepsek' ? 'bg-white shadow-xs text-rose-600' : 'text-slate-600 hover:text-slate-900'" 
                    class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
                <i class="bi bi-shield-check"></i>
                <span>1. Kepala Sekolah</span>
            </button>
            <button type="button" @click="activeTab = 'operator'" 
                    :class="activeTab === 'operator' ? 'bg-white shadow-xs text-blue-600' : 'text-slate-600 hover:text-slate-900'" 
                    class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
                <i class="bi bi-gear-fill"></i>
                <span>2. Operator & TU</span>
            </button>
            <button type="button" @click="activeTab = 'guru'" 
                    :class="activeTab === 'guru' ? 'bg-white shadow-xs text-emerald-600' : 'text-slate-600 hover:text-slate-900'" 
                    class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
                <i class="bi bi-person-video3"></i>
                <span>3. Guru / Wali Kelas</span>
            </button>
            <button type="button" @click="activeTab = 'ortu'" 
                    :class="activeTab === 'ortu' ? 'bg-white shadow-xs text-amber-600' : 'text-slate-600 hover:text-slate-900'" 
                    class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5 whitespace-nowrap">
                <i class="bi bi-people-fill"></i>
                <span>4. Orang Tua Murid</span>
            </button>
        </div>

        <!-- Quick Live Search -->
        <div class="relative w-full sm:w-72">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <i class="bi bi-search text-xs"></i>
            </span>
            <input type="text" x-model="searchKeyword" placeholder="Cari modul / prosedur..." 
                   class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition">
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 1: KEPALA SEKOLAH (SUPER ADMIN)                                       -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'kepsek'" class="space-y-4" style="display: none;">
        <div class="p-3.5 bg-rose-50/70 border border-rose-200 rounded-xl flex items-center justify-between text-xs text-rose-900">
            <div class="flex items-center gap-2">
                <span class="p-1.5 bg-rose-600 text-white rounded-lg"><i class="bi bi-shield-check"></i></span>
                <div>
                    <strong>Peran Pengguna: Kepala Sekolah (Super Admin)</strong>
                    <div class="text-[11px] text-rose-700">Kewenangan eksekutif: Validasi kebijakan, pengesahan kinerja GTK, approval pelanggaran/prestasi, forensik audit, dan pemulihan bencana.</div>
                </div>
            </div>
            @if(Auth::user()->isAdmin())
                <span class="px-2.5 py-1 bg-rose-600 text-white font-extrabold text-[10px] rounded-full">Peran Aktif Anda</span>
            @endif
        </div>

        <!-- Modul 1.1: Dasbor Eksekutif & AI Analytics -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Dasbor Eksekutif Analisis AI Kesiswaan KPI Presensi SP1 SP2 WhatsApp')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 font-bold text-xs flex items-center justify-center">1.1</span>
                    <h3 class="font-bold text-sm text-slate-900">Dasbor Eksekutif & Analisis AI Kesiswaan</h3>
                </div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn-secondary px-3 py-1 text-xs text-rose-700 hover:bg-rose-50">
                        <span>Buka Dasbor</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Menyajikan ringkasan strategis tingkat kehadiran seluruh 791 siswa, rasio keterlambatan per rombel, serta analisis risiko pedagogis berbasis kecerdasan buatan (Gemini AI).</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Dasbor Eksekutif</strong> (`/admin/dashboard`). Periksa kartu metrik utama: *Hadir Tepat Waktu*, *Terlambat (T-0 s/d T-3)*, *Izin/Sakit*, dan *Tingkat Kehadiran Keseluruhan*.</li>
                        <li>Buka menu <strong>Analisis AI Kesiswaan</strong> (`/ai-analytics`). Sistem secara otomatis mendeteksi siswa yang berulang kali terlambat hari ini.</li>
                        <li>Klik tombol <strong>Buat WA</strong> di baris siswa untuk membuka generator draf pesan WhatsApp santun ke orang tua murid.</li>
                        <li>Pilih tab <strong>Draf Surat Peringatan (SP)</strong> jika akumulasi keterlambatan atau pelanggaran siswa telah melampaui ambang batas toleransi.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 1.2: Verifikasi Jurnal E-Kinerja Guru & Pegawai -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Verifikasi Approval E-Kinerja GTK Guru Pegawai Bukti Selfie')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center">1.2</span>
                    <h3 class="font-bold text-sm text-slate-900">Pengesahan Tunggal Jurnal E-Kinerja Guru & Pegawai</h3>
                </div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.performances.verification') }}" class="btn-secondary px-3 py-1 text-xs text-indigo-700 hover:bg-indigo-50">
                        <span>Buka Verifikasi Kinerja</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Memvalidasi dan menyetujui laporan aktivitas dinas harian yang diajukan oleh 40 GTK dengan inspeksi foto bukti selfie WebRTC / galeri dokumentasi.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Verifikasi Kinerja GTK</strong> (`/admin/performances/verification`).</li>
                        <li>Periksa rincian aktivitas: nama guru, kategori kegiatan (RPP, Mengajar, Ekskul, Diklat), durasi waktu riil, dan klik thumbnail foto bukti selfie untuk melihat ukuran penuh.</li>
                        <li>Klik tombol hijau <strong>Setujui</strong> jika kegiatan valid, atau tombol merah <strong>Tolak</strong> disertai catatan instruksi perbaikan.</li>
                        <li>Untuk pengesahan massal di akhir pekan, gunakan centang kotak dan tekan tombol <strong>Setujui Semua Terpilih</strong> (*Bulk Approval*).</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 1.3: Pengesahan Pelanggaran Tatib & Prestasi Karakter -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Approval Pelanggaran Tatib Prestasi Karakter Siswa Merit Point')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 font-bold text-xs flex items-center justify-center">1.3</span>
                    <h3 class="font-bold text-sm text-slate-900">Pengesahan Pelanggaran Disiplin & Apresiasi Prestasi Siswa</h3>
                </div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('violations.index') }}" class="btn-secondary px-3 py-1 text-xs text-amber-700 hover:bg-amber-50">
                        <span>Buka Pelanggaran</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Memastikan setiap pemotongan poin disiplin dan pemberian bintang apresiasi karakter disahkan secara adil dan terpusat oleh Kepala Sekolah.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Masuk ke menu <strong>Pelanggaran Tatib</strong> (`/violations`) atau <strong>Prestasi Siswa</strong> (`/merits`).</li>
                        <li>Gunakan filter status <strong>"Menunggu Approval Kepsek"</strong>.</li>
                        <li>Periksa deskripsi insiden, pelapor (guru/satpam), dan lampiran dokumen/foto kejadian.</li>
                        <li>Klik <strong>Setujui</strong> agar poin disiplin siswa berkurang/bertambah secara otomatis di buku saku digital anak.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 1.4: Manajemen Backup Snapshot & Disaster Recovery -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Backup Recovery ISO 27001 Restore Snapshot Database Dump')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 font-bold text-xs flex items-center justify-center">1.4</span>
                    <h3 class="font-bold text-sm text-slate-900">Manajemen Snapshot Backup 3-2-1 & Disaster Recovery (ISO 27001)</h3>
                </div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.backups.index') }}" class="btn-secondary px-3 py-1 text-xs text-purple-700 hover:bg-purple-50">
                        <span>Buka Backup</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Menjamin ketersediaan dan integritas data (*Information Backup & Business Continuity*) sesuai Klausul A.8.13 ISO/IEC 27001:2022.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Backup & Recovery</strong> (`/admin/backups`).</li>
                        <li>Klik tombol <strong>Buat Snapshot Cadangan</strong> untuk memicu ekspor terenkripsi instan seluruh 26 tabel database ke arsip `.sql.gz`.</li>
                        <li>Untuk mengunduh salinan berkas fisik ke media penyimpanan eksternal (prinsip 3-2-1), klik ikon <strong>Unduh (.sql.gz)</strong>.</li>
                        <li><strong>Prosedur Pemulihan Bencana (Restore):</strong> Jika data rusak, klik tombol <strong>Restore</strong> pada baris snapshot valid, lalu ketik kata kunci wajib <code class="px-1.5 py-0.5 bg-rose-100 text-rose-800 font-bold rounded">PULIHKAN-SEKARANG</code>. Sistem akan membuat snapshot pengaman otomatis sebelum mengembalikan database ke titik snapshot tersebut.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 2: OPERATOR SEKOLAH & TATA USAHA (TU)                                 -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'operator'" class="space-y-4" style="display: none;">
        <div class="p-3.5 bg-blue-50/70 border border-blue-200 rounded-xl flex items-center justify-between text-xs text-blue-900">
            <div class="flex items-center gap-2">
                <span class="p-1.5 bg-blue-600 text-white rounded-lg"><i class="bi bi-gear-fill"></i></span>
                <div>
                    <strong>Peran Pengguna: Operator Sekolah & Tenaga Administrasi (TU)</strong>
                    <div class="text-[11px] text-blue-700">Kewenangan teknis: Pengoperasian pemindai gerbang, sinkronisasi data Dapodik, cetak kartu CR-80, dan rekapitulasi kehadiran.</div>
                </div>
            </div>
            @if(Auth::user()->isOperator())
                <span class="px-2.5 py-1 bg-blue-600 text-white font-extrabold text-[10px] rounded-full">Peran Aktif Anda</span>
            @endif
        </div>

        <!-- Modul 2.1: Terminal Meja Scanner Gerbang 3-Mode -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Meja Scanner Gerbang Barcode USB Kamera HP WebRTC Input Manual Gate Pass')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center">2.1</span>
                    <h3 class="font-bold text-sm text-slate-900">Terminal Meja Scanner Gerbang 3-Mode (Pos Gerbang)</h3>
                </div>
                <a href="{{ route('scanner.index') }}" class="btn-secondary px-3 py-1 text-xs text-emerald-700 hover:bg-emerald-50">
                    <span>Buka Scanner Gerbang</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Melakukan pencatatan kehadiran presisi < 50ms per siswa menggunakan 3 metode fleksibel sesuai situasi di lapangan.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Tata Cara Pengoperasian:</div>
                    <ul class="list-disc list-inside space-y-1 text-slate-600">
                        <li><strong>Metode 1 (Barcode Gun USB - Kecepatan Tinggi):</strong> Pilih tab <strong>Barcode USB</strong>. Arahkan pemindai laser USB ke barcode kartu pelajar siswa. Data langsung terproses seketika tanpa perlu menekan tombol apapun di mouse.</li>
                        <li><strong>Metode 2 (Kamera HP / Webcam WebRTC):</strong> Pilih tab <strong>Kamera HP</strong>, klik tombol hijau <strong>Buka Kamera</strong>. Arahkan kartu siswa ke dalam bingkai target. Sistem akan membaca Barcode 1D / QR Code dan menampilkan lampu kilat hijau tanda sukses.</li>
                        <li><strong>Metode 3 (Input Manual - Siswa Lupa Bawa Kartu):</strong> Pilih tab <strong>Input Manual</strong>, ketik minimal 2 huruf nama atau nomor NISN siswa pada kotak pencarian, lalu klik nama siswa yang muncul. Waktu presensi realtime akan tercatat seketika.</li>
                        <li><strong>Penerbitan Gate Pass (Izin Keluar):</strong> Jika siswa meminta izin keluar di jam sekolah (dijemput sakit), klik tombol tab <strong>Gate Pass (Izin)</strong> di bagian atas sebelum memindai kartu siswa.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Modul 2.2: Master Direktori Siswa & Cetak Kartu CR-80 -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Direktori Siswa Cetak Kartu CR-80 Barcode Dapodik Mutasi')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 font-bold text-xs flex items-center justify-center">2.2</span>
                    <h3 class="font-bold text-sm text-slate-900">Manajemen Siswa & Cetak Kartu Pelajar Digital (CR-80)</h3>
                </div>
                <a href="{{ route('operator.students.index') }}" class="btn-secondary px-3 py-1 text-xs text-rose-700 hover:bg-rose-50">
                    <span>Buka Data Siswa</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Pengelolaan basis data 791 peserta didik, riwayat mutasi rombel, serta pencetakan kartu fisik siap laminating standar ISO.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Master Data Siswa</strong> (`/operator/students`). Gunakan filter pencarian atau rombel untuk menemukan data siswa.</li>
                        <li>Klik <strong>Tambah Siswa Baru</strong> untuk menginput siswa baru atau klik <strong>Edit</strong> untuk memperbarui kontak wali.</li>
                        <li><strong>Cetak Kartu Massal 1 Rombel:</strong> Pilih filter rombel (misal Kelas 1A), lalu klik tombol biru <strong>Cetak Kartu (CR-80)</strong>. Sistem menyusun kartu dalam grid 4 kartu per lembar A4 yang presisi dan siap potong.</li>
                        <li><strong>Cetak Kartu Perorangan:</strong> Klik ikon kartu identitas pada baris siswa tertentu untuk mencetak satu kartu saja.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 2.3: Rekapitulasi Presensi & Ekspor Laporan Resmi -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Rekapitulasi Presensi Laporan PDF Excel Kehadiran Bulanan')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center">2.3</span>
                    <h3 class="font-bold text-sm text-slate-900">Rekapitulasi Presensi Harian & Ekspor Laporan Kedinasan</h3>
                </div>
                <a href="{{ route('attendances.index') }}" class="btn-secondary px-3 py-1 text-xs text-blue-700 hover:bg-blue-50">
                    <span>Buka Rekap Presensi</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Rekapitulasi kehadiran peserta didik, pemantauan tren izin/sakit, dan pencetakan Berita Acara Presensi bertanda tangan resmi.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Rekap Presensi Siswa</strong> (`/operator/attendances`).</li>
                        <li>Tentukan tanggal dan rombel belajar yang ingin dianalisis.</li>
                        <li>Klik tombol <strong>Unduh PDF</strong> untuk mencetak dokumen format resmi kop surat UPTD SDN Kebonagung, atau <strong>Unduh Excel</strong> untuk pengolahan spreadsheet.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 3: GURU & WALI KELAS                                                  -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'guru'" class="space-y-4" style="display: none;">
        <div class="p-3.5 bg-emerald-50/70 border border-emerald-200 rounded-xl flex items-center justify-between text-xs text-emerald-900">
            <div class="flex items-center gap-2">
                <span class="p-1.5 bg-emerald-600 text-white rounded-lg"><i class="bi bi-person-video3"></i></span>
                <div>
                    <strong>Peran Pengguna: Guru & Wali Kelas</strong>
                    <div class="text-[11px] text-emerald-700">Kewenangan pendidik: Pengisian jurnal harian e-kinerja, monitoring rombel binaan, verifikasi izin siswa, dan pembinaan karakter.</div>
                </div>
            </div>
            @if(Auth::user()->isGuru())
                <span class="px-2.5 py-1 bg-emerald-600 text-white font-extrabold text-[10px] rounded-full">Peran Aktif Anda</span>
            @endif
        </div>

        <!-- Modul 3.1: Pelaporan E-Kinerja & Kamera Selfie -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Jurnal E-Kinerja Guru Selfie Kamera Harian Tupoksi')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 font-bold text-xs flex items-center justify-center">3.1</span>
                    <h3 class="font-bold text-sm text-slate-900">Pelaporan Jurnal E-Kinerja & Kamera Selfie Kegiatan</h3>
                </div>
                <a href="{{ route('performances.create') }}" class="btn-secondary px-3 py-1 text-xs text-rose-700 hover:bg-rose-50">
                    <span>+ Lapor Kinerja Baru</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Mencatat seluruh aktivitas harian kedinasan (mengajar, merancang modul, membina ekskul, rapat dinas) disertai bukti foto autentik.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Jurnal Kinerja Saya</strong> (`/performances`) lalu klik tombol <strong>+ Tambah Laporan Aktivitas</strong>.</li>
                        <li>Pilih <strong>Kategori Kegiatan</strong> dari daftar master, tanggal aktivitas, serta masukkan <strong>Jam Mulai</strong> dan <strong>Jam Selesai</strong> (durasi menit dihitung otomatis).</li>
                        <li>Tuliskan judul kegiatan dan uraian capaian hasil secara ringkas dan jelas.</li>
                        <li><strong>Bukti Foto:</strong> Klik tombol <strong>Buka Kamera Selfie</strong> untuk mengambil foto langsung dari webcam laptop/HP, atau unggah berkas foto dari galeri.</li>
                        <li>Klik <strong>Kirim Laporan Kinerja</strong>. Laporan akan masuk ke antrean persetujuan Kepala Sekolah.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 3.2: Verifikasi Izin / Sakit Murid Rombel Binaan -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Verifikasi Izin Sakit Siswa Rombel Wali Kelas Surat Dokter')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 font-bold text-xs flex items-center justify-center">3.2</span>
                    <h3 class="font-bold text-sm text-slate-900">Verifikasi Permohonan Izin / Sakit Murid Kelas</h3>
                </div>
                @if(Auth::user()->isGuru())
                    <a href="{{ route('guru.permissions.index') }}" class="btn-secondary px-3 py-1 text-xs text-purple-700 hover:bg-purple-50">
                        <span>Buka Verifikasi Izin</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Menyetujui atau menolak permohonan izin/sakit yang diajukan orang tua murid agar tidak tercatat alpa secara sepihak.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Verifikasi Izin Siswa</strong> (`/guru/permissions`).</li>
                        <li>Periksa surat pengajuan dari orang tua, alasan ketidakhadiran, dan klik foto lampiran surat dokter/surat izin.</li>
                        <li>Klik tombol <strong>Setujui</strong> agar status presensi siswa di kelas otomatis berubah menjadi `Sakit` atau `Izin`.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 4: ORANG TUA (WALI MURID)                                             -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'ortu'" class="space-y-4" style="display: none;">
        <div class="p-3.5 bg-amber-50/70 border border-amber-200 rounded-xl flex items-center justify-between text-xs text-amber-900">
            <div class="flex items-center gap-2">
                <span class="p-1.5 bg-amber-600 text-white rounded-lg"><i class="bi bi-people-fill"></i></span>
                <div>
                    <strong>Peran Pengguna: Orang Tua / Wali Murid</strong>
                    <div class="text-[11px] text-amber-700">Kewenangan wali: Monitoring gerbang realtime anak, update pas foto (UU PDP), izin online, dan kanal aduan sekolah.</div>
                </div>
            </div>
            @if(Auth::user()->isOrangTua())
                <span class="px-2.5 py-1 bg-amber-600 text-white font-extrabold text-[10px] rounded-full">Peran Aktif Anda</span>
            @endif
        </div>

        <!-- Modul 4.1: Dasbor Pemantauan Gerbang & Presensi Realtime -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Dasbor Ortu Presensi Realtime Jam Gerbang Saldo Poin')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center">4.1</span>
                    <h3 class="font-bold text-sm text-slate-900">Dasbor Kepastian Kedatangan Anak di Sekolah (Realtime)</h3>
                </div>
                @if(Auth::user()->isOrangTua())
                    <a href="{{ route('ortu.dashboard') }}" class="btn-secondary px-3 py-1 text-xs text-emerald-700 hover:bg-emerald-50">
                        <span>Buka Dasbor Anak</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Memberikan ketenangan pikiran kepada orang tua bahwa ananda telah sampai di sekolah dengan aman dan tepat waktu.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Informasi yang Ditampilkan:</div>
                    <ul class="list-disc list-inside space-y-1 text-slate-600">
                        <li><strong>Status Hari Ini:</strong> Menampilkan status *Hadir Tepat Waktu*, *Terlambat (+menit)*, *Izin/Sakit*, atau *Belum Hadir*.</li>
                        <li><strong>Waktu Gerbang Presisi:</strong> Jam riil saat barcode kartu anak dipindai di pos gerbang sekolah (contoh: `06:45:12 WIB`).</li>
                        <li><strong>Buku Saku Karakter:</strong> Saldo Poin Disiplin awal (100 Poin) dan akumulasi Bintang Apresiasi Karakter anak.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Modul 4.2: Pembaruan Pas Foto Anak Mandiri (UU PDP No. 27/2022) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Update Foto Profil Anak Pas Foto Kartu Pelajar UU PDP')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center">4.2</span>
                    <h3 class="font-bold text-sm text-slate-900">Pembaruan Pas Foto Resmi Anak Mandiri</h3>
                </div>
                @if(Auth::user()->isOrangTua())
                    <a href="{{ route('ortu.child.profile') }}" class="btn-secondary px-3 py-1 text-xs text-blue-700 hover:bg-blue-50">
                        <span>Buka Profil Anak</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Memberikan hak kendali privasi penuh kepada orang tua untuk memperbarui foto profil resmi anak di kartu pelajar digital sesuai standar UU PDP.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Biodata & Profil Anak</strong> (`/ortu/profil-anak`).</li>
                        <li>Arahkan kursor atau sentuh foto anak, lalu klik ikon <strong>Kamera</strong>.</li>
                        <li>Pilih foto anak berseragam rapi dari galeri HP/komputer (maksimal 2 MB).</li>
                        <li>Klik <strong>Simpan Foto</strong>. Kartu pelajar digital dan tampilan presensi anak akan terbarukan seketika.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 4.3: Pengajuan Izin / Sakit Online -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Pengajuan Izin Sakit Online Lampiran Surat Dokter Wali Murid')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 font-bold text-xs flex items-center justify-center">4.3</span>
                    <h3 class="font-bold text-sm text-slate-900">Pengajuan Izin & Sakit Online Praktis</h3>
                </div>
                @if(Auth::user()->isOrangTua())
                    <a href="{{ route('ortu.permissions.create') }}" class="btn-secondary px-3 py-1 text-xs text-purple-700 hover:bg-purple-50">
                        <span>+ Ajukan Izin Baru</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Mengirimkan pemberitahuan resmi ketidakhadiran anak secara praktis tanpa perlu menitipkan surat fisik ke teman sekelas.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Pengajuan Izin / Sakit</strong> (`/ortu/pengajuan-izin`) -> Klik <strong>+ Tambah Pengajuan Izin</strong>.</li>
                        <li>Pilih kategori: `Sakit` atau `Izin Urusan Keluarga`.</li>
                        <li>Tentukan rentang tanggal ketidakhadiran serta tuliskan alasan singkat.</li>
                        <li>Unggah foto surat keterangan dokter (jika sakit) atau foto surat tulisan tangan wali murid.</li>
                        <li>Klik <strong>Kirim Permohonan</strong>. Wali kelas akan menerima notifikasi dan memverifikasi pengajuan.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 4.4: Kanal Pengaduan Rahasia (Whistleblower & Anti-Bullying) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Kanal Pengaduan Rahasia Anti-Bullying Anonim Sekolah Tindak Lanjut')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 font-bold text-xs flex items-center justify-center">4.4</span>
                    <h3 class="font-bold text-sm text-slate-900">Kanal Pengaduan Aman & Rahasia (Anti-Perundungan)</h3>
                </div>
                @if(Auth::user()->isOrangTua())
                    <a href="{{ route('ortu.complaints.create') }}" class="btn-secondary px-3 py-1 text-xs text-rose-700 hover:bg-rose-50">
                        <span>+ Buat Pengaduan</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
            <div class="space-y-2 text-xs text-slate-600">
                <p><strong>Tujuan:</strong> Memberikan ruang aman bagi wali murid untuk melaporkan kendala, fasilitas, maupun indikasi perundungan (*bullying*) langsung ke Kepala Sekolah.</p>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="font-semibold text-slate-800">Langkah-Langkah Pengoperasian:</div>
                    <ol class="list-decimal list-inside space-y-1 text-slate-600">
                        <li>Buka menu <strong>Kanal Pengaduan Aman</strong> (`/ortu/pengaduan`) -> Klik <strong>+ Kirim Aduan</strong>.</li>
                        <li>Isi judul pengaduan, pilih kategori, dan tuliskan kronologi secara objektif.</li>
                        <li>Tersedia opsi centang <strong>"Kirim Secara Anonim"</strong> untuk menyembunyikan identitas pelapor.</li>
                        <li>Klik <strong>Kirim Pengaduan</strong>. Kepala Sekolah akan menindaklanjuti dan tanggapan dapat dibaca secara privat di menu ini.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
