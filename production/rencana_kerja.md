# 📋 Rencana Kerja Implementasi Produksi (Production Roadmap)
**Aplikasi**: Star Kids SDN Kebonagung (Sistem Monitoring Terpadu Sekolah & Kesiswaan)  
**Institusi**: SDN Kebonagung Kota Pasuruan  
**Target Arsitektur**: Full-Stack Laravel 13 (PHP 8.4) + Livewire 3 + Alpine.js + Tailwind CSS + PostgreSQL 16 / MySQL + Redis 7  
**Lokasi Direktori Produksi**: `C:\my_project\scholl_app\production`  
**Prinsip Kerja**: Bertahap (*Incremental Step-by-Step*), Terukur, Aman (*Zero-Downtime*), dan Teruji (*Test-Driven*).

---

## 📌 Petunjuk Kontrol Pekerjaan untuk Pemilik Proyek (User Guide)
Dokumen ini berfungsi sebagai **Checklist Kendali Utama** bagi Anda untuk memantau, menyetujui, dan mengontrol setiap tahapan migrasi dari prototype HTML/JS ke sistem produksi Laravel 13.
- `[ ]` : Belum dikerjakan (*Pending / Backlog*)
- `[/]` : Sedang dikerjakan (*In Progress*)
- `[x]` : Selesai dan terverifikasi (*Done / Verified*)

> **Cara Melanjutkan**: Cukup berikan perintah sesuai nomor tahap, misalnya:  
> *"Lanjutkan ke Tahap 1: Setup Proyek & Fondasi"* atau *"Lanjutkan Tahap 2.1 Migrasi Database"*.

---

## 🏗️ Tahap 1: Inisialisasi Proyek & Fondasi Sistem Laravel 13
Fokus: Membangun kerangka dasar aplikasi Laravel 13 bersih di dalam folder `production/`.

- [x] **1.1 Inisialisasi Kerangka Laravel 13 (PHP 8.4)**
  - [x] Generate struktur proyek Laravel 13 di `production/`
  - [x] Konfigurasi file `.env` (Database MySQL `db_starkids`, App Name, Timezone `Asia/Jakarta` WIB, Locale `id`)
  - [x] Konfigurasi Composer dependencies (`livewire/livewire`, `predis/predis`, dsb.)
- [x] **1.2 Setup Aset Antarmuka & Desain Sistem (Tailwind CSS v4 & Alpine.js)**
  - [x] Setup Tailwind CSS dengan palet warna resmi: Primary Rose-600 (`#e11d48`), Emerald-600, Slate-900
  - [x] Integrasi Tipografi Google Font *Plus Jakarta Sans* (Weights 300 - 800)
  - [x] Integrasi Icon Library: *Bootstrap Icons* (v1.11.3) via NPM
  - [x] Konfigurasi Alpine.js & Livewire 3 micro-interactions
  - [x] Integrasi Logo Resmi SDN Kebonagung (`logo_sdnkebonagung.jpeg`) ke aset publik
  - [x] Penyelarasan tema & komponen UI identik dengan `index.html` (HRD Clean White, status badges, laser scanner)
- [x] **1.3 Integrasi Library Pemindai & Visualisasi Data**
  - [x] Integrasi `html5-qrcode` untuk pemindai kamera barcode HP
  - [x] Integrasi Chart.js untuk dasbor statistik tren kehadiran
  - [x] Integrasi Web Audio API Synthesizer (Chime C-E-G, Beep 880Hz, Buzz 180Hz)

---

## 🗄️ Tahap 2: Skema Basis Data, Eloquent Model & Seeder Master Data
Fokus: Membangun struktur database relasional berstandar enterprise dengan UUIDv7, indeks teroptimasi, dan data awal realistis.

- [x] **2.1 Migrasi Database Relasional Terpadu (26 Tabel Aktif di MySQL `db_starkids`)**
  - [x] Tabel Kepegawaian & GTK: `users` (`role: guru/walikelas`, `admin`, `operator`) menampung 40 GTK Dapodik lengkap dengan NIP, NUPTK, nama, jabatan, kontak, dan rombel binaan
  - [x] Tabel Akademik & Kelas: `classrooms` (28 Rombel 1A-6E, kapasitas maksimal, total siswa, SK wali kelas `homeroom_teacher_id`, tahun ajaran `academic_year`)
  - [x] Tabel Kesiswaan & Orang Tua: `students` (791 siswa aktif, NISN unik, agama, biodata orang tua, saldo poin) & `users` (`role: orangtua`, login via NISN)
  - [x] Tabel Presensi & Scanner: `attendances` (metode scan gerbang, check-in, check-out, status Hadir/Terlambat/Izin/Sakit/Alpa, toleransi T-0 s/d T-3)
  - [x] Tabel Izin & Sakit Digital: `student_permissions` (pengajuan izin ortu, lampiran surat dokter, verifikasi wali kelas)
  - [x] Tabel Izin Keluar Gerbang: `gate_passes` (nomor pass unik, jam keluar riil, identitas penjemput, verifikasi pos gerbang, sinkronisasi checkout)
  - [x] Tabel Kesiswaan & Tatib: `discipline_rules` (master aturan) & `discipline_violations` (insiden pelanggaran, poin pengurang, approval Kepsek)
  - [x] Tabel Prestasi & Apresiasi Karakter: `student_merits` (capaian kejuaraan, piagam, merit points reward, approval Kepsek)
  - [x] Tabel Log Audit & Pengaturan: `activity_logs` (audit trail forensik ISO 27001) & `app_settings` (konfigurasi dinamis sistem & Gemini AI Key)
  - [x] Tabel Whistleblower & Pengaduan Kesiswaan: `school_complaints` (tiket aduan unik, relasi pelapor & penelaah, status, foto tindak lanjut - Tahap 6.6)
  - [x] Tabel Ekstrakurikuler Terpadu (4 Tabel): `extracurriculars`, `extracurricular_enrollments`, `extracurricular_sessions`, `extracurricular_attendances` (Tahap 6.8)
  - [x] Tabel E-Kinerja & Kategori GTK (2 Tabel): `gtk_activity_categories`, `gtk_performances` (Tahap 8.8)
  - [x] Tabel Manajemen Snapshot Backup 3-2-1 (`backups` - Tahap 8.3)
- [x] **2.2 Definisi Model Eloquent & Relasi Data**
  - [x] Model `Student`, `User`, `Classroom`, `Attendance`, `StudentPermission`, `GatePass`, `DisciplineRule`, `DisciplineViolation`, `StudentMerit`, `ActivityLog`
  - [x] Local Query Scopes per Role (`scopeFilter`, `scopeActive`, `scopeFilter`)
  - [x] Relasi relasional dua arah tanpa orphan antara Siswa, Rombel, Presensi, Prestasi, dan Izin
- [x] **2.3 Database Seeder & Impor Data Riil Dapodik (SDN Kebonagung Kota Pasuruan)**
  - [x] Impor Data Resmi 40 GTK (Guru & Tenaga Kependidikan) dari berkas `data Guru dan pegawai SDN Kebonagung.xlsx`:
    - [x] Kepala Sekolah: Wahyu Agung Setiyawan, S.Pd. (NIP `198708222019031004`, Role: `admin`)
    - [x] 28 Wali Kelas resmi untuk kelas 1A s/d 6E (Role: `guru/walikelas`)
    - [x] Guru Mapel PAI & PJOK (Role: `guru/walikelas`)
    - [x] Tenaga Kependidikan TU & PPSD/Satpam (Role: `operator`)
    - [x] Pembuatan akun login otomatis dengan Username = NIP 18 digit dan Password default = NIP
  - [x] Sinkronisasi 28 Rombongan Belajar Resmi SDN Kebonagung (1A s/d 6E):
    - [x] Tingkat 1 (4 Kelas): `1A`, `1B`, `1C`, `1D`
    - [x] Tingkat 2 (4 Kelas): `2A`, `2B`, `2C`, `2D`
    - [x] Tingkat 3 (5 Kelas): `3A`, `3B`, `3C`, `3D`, `3E`
    - [x] Tingkat 4 (5 Kelas): `4A`, `4B`, `4C`, `4D`, `4E`
    - [x] Tingkat 5 (5 Kelas): `5A`, `5B`, `5C`, `5D`, `5E`
    - [x] Tingkat 6 (5 Kelas): `6A`, `6B`, `6C`, `6D`, `6E`
    - [x] Keterhubungan relasi `homeroom_teacher_id` ke tabel `users` 100% lengkap tanpa orphan
  - [x] Impor Data Resmi 791 Siswa Aktif dari berkas `data siswa sdn kebonagung 791.xlsx`:
    - [x] Validasi 10 digit NISN unik resmi Kemdikbud (0 duplikasi)
    - [x] Penyesuaian kolom: Penambahan kolom `religion` (Agama: Islam, Kristen, Hindu) pada tabel `students`
    - [x] Parser cerdas tanggal lahir (mendukung format ISO YYYY-MM-DD, serial angka Excel, dan DD/MM/YYYY)
    - [x] Relasi langsung ke rombel `classroom_id` yang sesuai
    - [x] Pembersihan nomor kontak orang tua / WhatsApp
  - [x] Pembuatan 791 Akun Pengguna Orang Tua (`role: orangtua`) di tabel `users` dengan kredensial Login Username = NISN dan Password = NISN
  - [x] Rekalkulasi kapasitas dan jumlah siswa riil di setiap kelas (`total_students` terisi 26-32 siswa)
- [x] **2.4 Master CRUD 28 Rombel Kelas & Relasi Data Guru/Wali Kelas (Operator & Admin)**
  - [x] Relasi Skema Basis Data: Penambahan foreign key `homeroom_teacher_id` pada tabel `classrooms` yang merujuk langsung ke tabel data Guru/GTK
  - [x] Relasi Eloquent Dua Arah: `Classroom::belongsTo(User::class, 'homeroom_teacher_id')` dan `User::hasOne(Classroom::class, 'homeroom_teacher_id')`
  - [x] Wewenang Role Operator (Tata Usaha): Form edit teknis rombel (pengaturan kuota daya tampung maks 32, penamaan ruang kelas, tahun ajaran aktif)
  - [x] Wewenang Role Admin (Kepala Sekolah): Modul SK Penugasan Wali Kelas resmi (menetapkan dan merotasi guru pengampu 28 rombel 1A s/d 6E)
  - [x] Antarmuka CRUD Rombel Interaktif: Tabel direktori rombel, filter tingkat 1 s/d 6, metrik kuota dan kapasitas kelas
  - [x] Fitur Tambah Rombel Baru (`create` & `store`): Pendaftaran kelas baru jika terjadi pemekaran/penambahan rombel PPDB lengkap dengan *live preview* kode dan nama rombel otomatis
  - [x] Fitur Hapus Rombel Aman (`destroy`): Proteksi *Anti-Orphan Siswa* (sistem melarang keras penghapusan kelas jika masih berisi siswa aktif; siswa wajib dimutasikan terlebih dahulu) dan pelepasan SK wali kelas otomatis
  - [x] Integrasi Dropdown Dinamis Terpusat: Seluruh *dropdown list* pada formulir pendaftaran siswa, mutasi kelas, filter direktori, dan profil GTK otomatis tersinkron saat rombel ditambah/diedit
  - [x] Validasi Anti-Bentrok Penugasan: 1 guru hanya boleh mengampu 1 rombel (sistem otomatis memutasi penugasan jika guru dipindahkan antar-kelas)
  - [x] Sinkronisasi Otomatis ke Dasbor Guru: Guru yang login langsung terhubung ke rombel asuhannya secara dinamis dari basis data relasional
  - [x] Fitur Ekspor Master Rombel (Download PDF & Download Excel .xlsx untuk Operator & Admin)
  - [x] **Fitur Interaktif Modal Detail Siswa & Live Search Rombel di Dasbor Eksekutif Admin**: Penambahan tombol & icon detail pada tiap kotak rombel distribusi kelas yang memicu modal interaktif untuk melihat seluruh daftar siswa (foto, NISN, JK, agama, poin tatib, status) beserta fitur pencarian instan (*live search*), filter gender, dan link ke halaman rombel lengkap (`operator/classrooms/{id}`)
- [x] **2.5 Master CRUD Operator (Siswa, Mutasi Rombel, Orang Tua & Impor Dapodik)**
  - [x] Model & Migrasi Tabel `students` (NISN, Nama, Gender, Classroom, Religion, TTL, Ortu, No WA, Alamat, Poin Tatib, Status)
  - [x] Form CRUD Master Siswa yang Disesuaikan: Form tambah siswa & edit biodata lengkap dengan input Agama (Islam, Kristen, Katolik, Hindu, Buddha, Konghucu), NISN 10 digit, nomor kontak ortu/WA
  - [x] Halaman Detail Siswa Lengkap (`show.blade.php`): Informasi agama, kontak wali, riwayat kelas, dan status keaktifan
  - [x] Fitur Unggah Berkas Pas Foto Siswa (JPEG/PNG/WebP maks 2MB, live preview & penyimpanan storage public)
  - [x] Fitur Mutasi Rombel Siswa: Pindah kelas antar rombel (misal 1A ke 1B) & sinkronisasi otomatis kapasitas
  - [x] CRUD Relasi Orang Tua / Wali Murid: Pengaturan kontak WhatsApp untuk notifikasi gerbang real-time
  - [x] Filter Cerdas Direktori Siswa (Pencarian nama/NISN, Filter 28 Rombel, Status Kesiswaan, Gender)
  - [x] Fitur Ekspor Data Siswa (Download PDF Rekap Buku Induk & Download Excel .xlsx untuk Operator & Admin)
  - [x] Panel Statistik Interaktif & Card Info di Dasbor Eksekutif (Chart Distribusi Rombel, Rasio Gender Siswa 411 L / 380 P, Status GTK PNS/PPPK, dan Daya Tampung Kuota)

---

## 🔐 Tahap 3: Autentikasi, Multi-Role RBAC & Shell Antarmuka
Fokus: Keamanan autentikasi tanpa cela (*Zero IDOR*) dan antarmuka *Enterprise Clean White*.

- [x] **3.1 Sistem Autentikasi Modern (Direct Login Page)**
  - [x] Tampilan halaman login langsung (tanpa halaman landing page) dengan gaya HRD Modern Clean White & logo resmi SDN Kebonagung
  - [x] Logika Login Fleksibel Multi-Identifier:
    - [x] Login Guru, Operator & Admin: Input NIP (18 digit) atau NUPTK (16 digit) & Password = NIP/NUPTK
    - [x] Login Orang Tua: Input NISN Siswa/Anaknya (10 digit) & Password = NISN Siswa
  - [x] Fitur 1-Klik Pemilih Role Demo (Admin, Operator, Guru/Wali Kelas, Orang Tua) untuk pengujian instan
  - [x] Captcha Penjumlahan Matematika Sederhana untuk proteksi bot & brute-force
  - [x] Redirection otomatis sesuai role ke dashboard masing-masing setelah autentikasi sukses
- [x] **3.2 RBAC Multi-Role & Middleware Proteksi Data (Zero IDOR)**
  - [x] Definisi Middleware `RoleMiddleware` untuk 4 Role (`admin`, `operator`, `guru/walikelas`, `orangtua`)
  - [x] Proteksi Rute Terisolasi (User role lain tidak dapat mengakses dashboard role lain)
  - [x] Audit Trail Logger otomatis saat user login, logout, atau mengubah data sensitif (`ActivityLog::record()`)
- [x] **3.3 Shell Antarmuka & Dashboard Khusus Masing-Masing Role**
  - [x] Shell Antarmuka Master `layouts/app.blade.php` dengan Sidebar responsif, Glassmorphism Header, dan Logo Resmi
  - [x] Tampilan 4 Dashboard Khusus Sesuai Hak Akses Role:
    - [x] **Dashboard Admin (Kepsek)**: Monitoring metrik global sekolah, rasio kehadiran, dan ringkasan 29 rombel
    - [x] **Dashboard Operator**: Status 29 kelas lengkap, siswa aktif, shortcut cetak kartu CR-80, scanner gerbang
    - [x] **Dashboard Guru / Wali Kelas**: Rekap kelas binaan (5A), presensi siswa 5A realtime, tombol scanner kamera
    - [x] Fitur Ekspor Presensi Kelas Binaan Guru (Download PDF Jurnal Presensi Harian & Download Excel .xlsx untuk Guru/Wali Kelas)
    - [x] **Dashboard Orang Tua**: Terkoneksi 100% dinamis ke basis data riil tabel `attendances` (menghapus data dummy statis; menampilkan status `--:--:-- WIB` & "Belum Melakukan Presensi" jika anak belum tap gerbang, serta jam tap aktual & riwayat presensi riil).
  - [x] Notifikasi Alert Flash (Success, Error, Warning, Info)
  - [x] Halaman & Menu Lihat Profil Pengguna Terintegrasi untuk 4 Role (Admin, Operator, Guru, Orang Tua) beserta fitur pembaruan kontak & sandi
  - [x] **Modul Biodata & Profil Anak (Khusus Role Orang Tua / Wali Murid)**:
    - [x] Halaman Detail Biodata Lengkap Anak: Informasi identitas resmi Dapodik (Nama, NISN 10 digit, NIS, Rombel, Wali Kelas & Kontak WA, TTL, Agama, Alamat Domisili, Saldo Poin Tatib, dan Pratinjau Kartu Pelajar Digital ISO CR-80).
    - [x] Fitur Edit & Unggah Pas Foto Anak: Orang tua berhak mengunggah foto resmi ananda terbaru (JPG/JPEG/PNG/WebP maks 2MB, live preview, tersimpan ke storage publik).
    - [x] Proteksi Integritas Data Pokok (*Read-Only*): Field identitas akademik vital (NISN, Nama, Rombel, TTL, Poin Tatib) dikunci dan hanya dapat diubah oleh Operator Sekolah/Admin Dapodik.
    - [x] Proteksi Anti-Hapus & Keamanan Akses (*Strict Zero-IDOR & Forbidden Delete*): Orang tua dilarang keras menghapus data anaknya (tombol hapus ditiadakan di antarmuka orang tua dan endpoint delete diproteksi 403 Forbidden). Orang tua hanya dapat melihat dan memperbarui foto anak kandungnya sendiri.
- [x] **3.4 Master CRUD Admin & Operator: GTK, Manajemen Akun Pengguna & Log Aktifitas Sistem**
  - [x] **Master Data GTK (Guru & Tenaga Kependidikan)**:
    - [x] Akses untuk Operator & Admin (Supervisi Kepala Sekolah)
    - [x] Tabel data direktori GTK lengkap: Nama & Gelar, NIP (18 digit), NUPTK (16 digit), Jenis Kelamin, Status Kepegawaian (PNS, PPPK, GTT/Honorer, PTT), Jabatan Utama, Rombel Asuhan (relasi `classrooms`), No WA, Status Akun
    - [x] Form Tambah GTK baru dengan integrasi pembuatan akun login `users` otomatis (password default NIP/NUPTK)
    - [x] Form Edit GTK, upload pas foto resmi GTK, pembaruan data kepegawaian & jabatan
    - [x] Fitur Reset Password GTK ke default NIP/NUPTK
    - [x] Fitur Nonaktifkan / Hapus GTK dengan proteksi pelepasan rombel wali kelas otomatis
    - [x] Fitur Ekspor Data GTK (Download PDF Daftar Nominatif & Download Excel .xlsx untuk Operator & Admin)
  - [x] **Master Manajemen User (*User Management* - Eksklusif Role Admin)**:
    - [x] Akses eksklusif Kepala Sekolah (Admin) untuk tata kelola seluruh akun pengguna (`admin`, `operator`, `guru/walikelas`, `orangtua`)
    - [x] Filter direktori akun berdasarkan Role, Status (`active` / `inactive`), dan pencarian (Nama, Username, NIP, NISN, Email)
    - [x] Form Tambah Akun Pengguna baru untuk segala role
    - [x] Form Edit Akun Pengguna (Nama, Email, Role, Telepon, Status, Ubah Sandi)
    - [x] Tombol 1-Klik Suspend / Aktivasi Akun Pengguna
    - [x] Tombol 1-Klik Reset Password akun ke default (NIP atau NISN)
    - [x] Proteksi keamanan akun: Mencegah admin menghapus atau menonaktifkan akunnya sendiri yang sedang aktif
    - [x] Fitur Ekspor Pengguna Sistem (Download Excel .xlsx & Download PDF untuk Admin)
  - [x] **Modul Log Aktifitas Sistem (*Audit Trail ISO 27001* - Eksklusif Role Admin)**:
    - [x] Skema tabel `activity_logs`: Timestamp, User (ID, Nama, Role), Action Event, Modul, Deskripsi Aktivitas, IP Address, User Agent
    - [x] Service Logger Otomatis (`ActivityLog::record()`) yang mencatat peristiwa penting: Autentikasi (login, logout, gagal), CRUD Siswa, CRUD GTK, Manajemen User, Mutasi Rombel, Ubah Profil/Sandi
    - [x] Antarmuka Audit Trail Viewer khusus Admin dengan filter Modul, Role, Rentang Tanggal, Pencarian Teks, dan Metrik Ringkas
    - [x] Desain *Append-Only* (tidak ada tombol edit atau hapus log untuk menjamin integritas forensik audit)
    - [x] Fitur Ekspor Audit Trail ISO 27001 (Download PDF Berita Acara & Download Excel .xlsx untuk Admin)
  - [x] Modul Penetapan & Rotasi Wali Kelas: Pengaturan guru pemegang rombel 1A s/d 6E secara terpusat oleh Kepsek
  - [x] CRUD Master Aturan Poin Tatib & Prestasi: Konfigurasi ambang batas SP1, SP2, SP3, bobot minus pelanggaran, dan reward merit points (Diimplementasikan lengkap pada Tahap 6.1, 6.2 & 6.4)
  - [x] Halaman Khusus Analisis AI Kesiswaan & Manajemen API Key Gemini (Menggantikan Floating Drawer)

---

## ⚡ Tahap 4: Modul Presensi Gerbang 3-Mode & Pemindai Barcode HP
Fokus: Pembangunan mesin scanner presensi gerbang, WebRTC kamera HP, dan otomatisasi aturan jam masuk. (Hanya Role Admin, Operator, dan Guru/Wali Kelas yang berhak scan semua siswa; Dilengkapi metode input manual NISN jika siswa lupa bawa kartu).

- [x] **4.1 Layanan Bisnis Presensi (`AttendanceRuleEngineService.php`)**
  - [x] Mode 1 Masuk Pagi (06:00 - 08:00 WIB): Evaluasi Tepat Waktu vs Terlambat T-1 (-2 pt), T-2 (-5 pt), T-3 (-10 pt)
  - [x] Mode 2 Siaga Digital Gate Pass (08:01 - 13:00 WIB): Verifikasi QR izin keluar siswa & validasi satpam
  - [x] Mode 3 Pulang Sore (13:01 - 17:00 WIB): Perekaman check-out kepulangan otomatis
  - [x] Layanan Keadilan Checkout (`CheckoutJusticeService.php` / Rule Engine): Siswa lupa tap pulang tidak dihukum Alpa jika hadir di KBM jam terakhir
  - [x] Scheduled Task Cron Cutoff 08:00 WIB: Auto-Alpa bagi yang belum tap masuk + alert darurat
- [x] **4.2 Komponen Meja Scanner Gerbang (`/scanner`)**
  - [x] Tab Switcher 3 Mode waktu otomatis
  - [x] Simulasi Jam Gerbang & Tombol Uji Coba Tap 1-Klik
  - [x] Terminal Input Box (dukungan Barcode Gun USB keyboard-wedge & input manual NISN / nama autocomplete jika siswa tidak membawa kartu)
  - [x] Kartu Monitor Real-Time: Foto siswa, NISN, Rombel, Hasil Evaluasi, Status Poin Tatib
  - [x] Tabel Riwayat Scan Gerbang Hari Ini (live updates via AJAX/fetch polling)
- [x] **4.3 Pemindai Barcode Kamera HP (Mobile WebRTC Scanner)**
  - [x] Pemilih Lensa: Kamera Belakang (*Environment*) vs Kamera Depan (*User / Stand*)
  - [x] Kontrol Kamera: Tombol Buka/Tutup Kamera, Senter (*Torch*), status aktif
  - [x] Viewfinder Frame dengan sudut target dan animasi garis laser merah (`.scanner-laser`)
  - [x] Algoritma deteksi instan Barcode 1D Code 128 & QR Code 2D (`html5-qrcode`)
  - [x] Getar Haptic HP ganda `[70ms, 40ms, 70ms]` & audio chime feedback Web Audio API sintetis (C-E-G chime, beep 880Hz, buzz 180Hz)
  - [x] Fitur *Auto-Continuous Scan* dengan jeda anti-duplikasi 2.5 detik
  - [x] Otomasi hemat baterai (kamera mati saat pindah menu atau switch tab)
- [x] **4.4 Modul Rekapitulasi & Monitoring Presensi Siswa Multi-Role (`/operator/attendances`, `/guru/rekap-kehadiran`, `/ortu/rekap-kehadiran`)**
  - [x] Halaman monitoring presensi harian untuk Role Admin (Kepala Sekolah) & Operator Sekolah
  - [x] **Modul Rekapitulasi Presensi Bulanan Guru & Wali Kelas (`/guru/rekap-kehadiran`)**: Terisolasi ketat hanya untuk siswa di rombel binaannya (Zero-IDOR), dilengkapi pemilih bulan/tahun, filter status presensi, pencarian nama/NISN siswa, 6 kartu KPI statistik bulanan, tombol cetak rekap langsung, serta ekspor berkas Excel dan PDF Kop Surat resmi SDN Kebonagung
  - [x] **Modul Rekapitulasi Presensi Ananda untuk Orang Tua / Wali Murid (`/ortu/rekap-kehadiran`)**: Terisolasi 100% hanya untuk anak kandung sendiri (Zero-IDOR), dilengkapi pemilih bulan presensi, filter status, 6 kartu KPI kehadiran (hari masuk, tepat waktu, terlambat, izin, sakit, persentase), cetak slip presensi bulanan ramah cetak (print CSS), dan unduh slip resmi PDF
  - [x] Toolbar filter cerdas: Filter Tanggal, Filter Rombel (1A s/d 6E), Filter Status Kehadiran (Hadir, Terlambat, Izin, Sakit, Alpa), Pencarian Nama/NISN
  - [x] 6 Kartu KPI Presensi Dinamis Riil Sekolah: Target Siswa (791), Hadir Tepat Waktu, Terlambat Gerbang, Izin & Sakit, Belum Presensi, dan Rasio Tingkat Kehadiran Efektif
  - [x] Modal Catat Presensi Manual: Input izin/sakit/alpa secara langsung oleh Operator/Admin
  - [x] Ekspor Laporan Presensi Resmi: Unduh Excel (.xlsx) dan Cetak PDF Kop Surat SDN Kebonagung
  - [x] Sinkronisasi Presensi Dasbor Guru: Data kehadiran kelas binaan 100% dinamis terhubung ke database `attendances` (menghapus mapping mock statis)
  - [x] Audit Higienitas Data & Zero Dummy: Pembersihan data uji coba dari basis data MySQL (`attendances`, `student_permissions`, `activity_logs`) dan penghapusan total fallback dummy statis pada controller (`DashboardController`, `ProfileController`, `StudentPermissionController`) serta `AiStudentAnalysisService`

---

## 🪪 Tahap 5: Direktori Siswa & Generator Cetak Kartu Pelajar ISO CR-80
Fokus: Pengelolaan data siswa skala besar dan pencetakan kartu fisik standar perbankan.

- [x] **5.1 Direktori Siswa Berkapasitas Tinggi (*High-Capacity Directory*)**
  - [x] 4 Kartu KPI Ringkasan: Total Siswa, Rombongan Belajar, Siswa Laki-Laki, Siswa Perempuan
  - [x] Live Search Bar (pencarian nama, NISN, atau kelas secara real-time)
  - [x] Toolbar Filter Cerdas: Filter Rombel Kelas, Filter Gender, Pencarian Teks
  - [x] Pemilih Baris per Halaman (Paginasi interaktif) & Tombol Reset Filter
  - [x] Tabel Siswa Interaktif dengan highlight baris aktif (`bg-rose-50/60 font-semibold`)
  - [x] Fitur Multi-Select Checkbox untuk Cetak Siswa Terpilih secara massal
- [x] **5.2 Generator Kanvas Fisik Kartu ISO CR-80 (85.60 x 53.98 mm)**
  - [x] Pratinjau bolak-balik fisik CR-80 skala akurat di samping tabel (Tab Sisi Depan vs Sisi Belakang)
  - [x] Sisi Depan: Kop sekolah, Pas foto 3x4, biodata lengkap, Barcode 1D Code 128 (NISN), QR Code otentikasi publik
  - [x] Sisi Belakang: 4 Butir ketentuan tata tertib kartu, masa berlaku, Tanda Tangan Digital Resmi Kepala Sekolah Wahyu Agung Setiyawan S.Pd & QR TTE
- [x] **5.3 Layanan Keamanan & Pencetakan Kartu**
  - [x] Tombol Cetak Tunggal (CSS Print presisi tinggi khusus printer ID Card PVC ukuran 85.60 x 53.98 mm)
  - [x] Tombol Cetak Massal 1 Rombel & Siswa Terpilih (Template Grid A4 isi 8 kartu per lembar lengkap dengan garis potong pembatas)
  - [x] Halaman Publik Verifikasi QR Code Kartu Pelajar (`/card/verify/{student}`) saat di-scan oleh orang tua / pihak luar
  - [x] Integrasi Navigasi Sidebar Operator & Admin aktif (menggantikan status `Soon` menjadi rute `cards.index`)

---

## ⚖️ Tahap 6: Modul Kedisiplinan Kesiswaan, Tata Tertib & Buku Saku Digital Multi-Role
Fokus: Penegakan tata tertib humanis, pengelolaan master aturan tatib, pencatatan insiden pelanggaran siswa dengan sistem persetujuan (approval) berjenjang, dan transparansi buku saku untuk orang tua.

- [x] **6.1 Master Data Aturan Tata Tertib & Kedisiplinan (Master Tatib - Eksklusif Role Admin)**
  - [x] Skema tabel `discipline_rules`: Kode unik aturan (`TAT-R01`, `TAT-S01`, `TAT-B01`), Kategori (`ringan`, `sedang`, `berat`), Nama/Deskripsi Pelanggaran, Bobot Poin Pengurang (-2 s/d -50 poin), Rekomendasi Tindakan Pembinaan, Status Keaktifan
  - [x] Model Eloquent `DisciplineRule` & Database Seeder 15+ Aturan Tatib Resmi Sekolah Dasar (Tata Tertib SDN Kebonagung)
  - [x] CRUD Master Aturan Tatib khusus Kepala Sekolah (Admin): Direktori aturan, Form Tambah Aturan, Form Edit Aturan, Toggle Aktif/Nonaktif, Hapus Aman
  - [x] Filter direktori aturan berdasarkan Kategori (Ringan, Sedang, Berat) & Pencarian teks
- [x] **6.2 Transaksi Pencatatan Pelanggaran Siswa & Sistem Approval Berjenjang**
  - [x] Skema tabel `discipline_violations`: Relasi `student_id` (791 Siswa), `discipline_rule_id`, `reporter_id` (Guru/Operator/Admin), `approved_by` (Kepsek), Tanggal/Jam Insiden, Lokasi Kejadian, Kronologi Catatan, Unggah Foto Bukti, Poin Pengurang, Status Approval (`pending`, `approved`, `rejected`), Catatan Pengesahan Kepsek, Tindakan Pembinaan Nyata
  - [x] Model Eloquent `DisciplineViolation` dengan relasi ke `Student`, `DisciplineRule`, `User` (Reporter & Approver)
  - [x] Hak Akses Role Admin (Kepala Sekolah):
    - [x] Full CRUD data pelanggaran seluruh siswa di sekolah
    - [x] **Modul Verifikasi & Approval 1-Klik**: Menyetujui (*Approve*) atau Menolak (*Reject*) laporan pelanggaran dari guru/operator
    - [x] Sinkronisasi Saldo Poin Otomatis: Poin siswa HANYA berkurang dari `students.point_balance` saat status diverifikasi *Approved* oleh Kepsek
    - [x] Generator Dokumen Resmi Cetak Surat Panggilan Orang Tua (SP-1, SP-2, SP-3) format PDF Kop Surat
  - [x] Hak Akses Role Guru / Wali Kelas:
    - [x] Formulir Pencatatan Pelanggaran Siswa: Pencarian cepat siswa (791 siswa / filter rombel binaan), pemilihan jenis pelanggaran dari master, unggah foto bukti, input kronologi kejadian
    - [x] Direktori Pelanggaran Rombel: Memantau daftar pelanggaran siswa di kelas asuhannya dan status persetujuan dari Kepala Sekolah
  - [x] Hak Akses Role Operator Sekolah (Tata Usaha):
    - [x] Formulir Pencatatan Pelanggaran Siswa & Monitoring Status Approval
    - [x] Ekspor Laporan Rekapitulasi Pelanggaran Kesiswaan (Download PDF & Download Excel .xlsx)
  - [x] Hak Akses Role Orang Tua / Wali Murid:
    - [x] Menu Khusus **"Buku Saku & Kedisiplinan Anak"** (`/ortu/pelanggaran-anak`)
    - [x] Proteksi *Strict Zero-IDOR*: Wali murid HANYA dapat melihat rekaman riwayat pelanggaran anak kandungnya sendiri
    - [x] Transparansi Poin Tatib: Menampilkan saldo poin tatib aktif ananda, daftar pelanggaran yang telah disetujui, tanggal kejadian, serta tindakan pembinaan yang diberikan guru/sekolah
- [ ] **6.3 Presensi KBM Jam Mapel & Deteksi Membolos**
  - [ ] Pemilih mata pelajaran aktif & sinkronisasi data presensi gerbang pagi
  - [ ] Fitur Lapor Membolos ke BK (+10 poin tatib, log audit, notifikasi darurat)
- [x] **6.4 Modul Portofolio & Bank Prestasi (*Merit Points & Apresiasi Karakter*)**
  - [x] Skema tabel `student_merits`: relasi siswa, kategori (akademik, olahraga/seni, karakter teladan, pramuka/religi), tingkat wilayah (sekolah s/d nasional), tanggal, bobot poin reward, foto piagam/sertifikat, status approval
  - [x] Model Eloquent `StudentMerit` dengan relasi ke `Student`, `User` (Reporter & Approver), badge accessor, dan scopeFilter
  - [x] Hak Akses Role Operator & Admin: Full CRUD data prestasi untuk seluruh siswa sekolah (791 siswa)
  - [x] Hak Akses Khusus Admin (Kepala Sekolah): Approval / Pengesahan prestasi 1-klik, otomatis menambah saldo poin tatib siswa (`point_balance`)
  - [x] Hak Akses Role Guru / Wali Kelas: Melihat data prestasi siswa di kelas binaannya secara terisolasi (Read-Only)
  - [x] Hak Akses Role Orang Tua: Menu khusus "Buku Portofolio Prestasi Anak" (`/ortu/prestasi-anak`) menampilkan seluruh piagam dan piala ananda yang telah diverifikasi resmi
  - [x] Ekspor Laporan Prestasi Kesiswaan: Unduh rekap format Excel (.xlsx) dan Cetak PDF Kop Surat SDN Kebonagung
- [x] **6.5 Pengajuan Izin / Sakit Fleksibel Orang Tua & Verifikasi Multi-Role**
  - [x] Formulir pengajuan izin digital wali murid (`/ortu/pengajuan-izin/tambah`): Pemilihan jenis permohonan (Izin Keperluan Keluarga vs Sakit), rentang tanggal, penjelasan alasan, dan unggah foto surat dokter/keterangan izin
  - [x] Riwayat Pengajuan Izin Orang Tua (`/ortu/pengajuan-izin`) dengan pemantauan status approval (`pending`, `approved`, `rejected`)
  - [x] Modul Verifikasi & Approval Wali Kelas (`/guru/pengajuan-izin`): Fitur 1-klik Setujui / Tolak izin siswa kelas asuhan
  - [x] Sinkronisasi Otomatis ke Presensi Basis Data: Saat izin disetujui wali kelas, sistem otomatis mencatat rekaman kehadiran siswa pada tabel `attendances` sebagai status `Izin` atau `Sakit`
  - [x] Direktori Pengawasan Izin Sekolah untuk Admin & Operator (`/operator/permissions`): Filter rombel 1A-6E, status, jenis izin, dan pencarian siswa
  - [x] Ekspor Laporan Izin Kesiswaan Resmi: Unduh rekapitulasi izin format Excel (.xlsx) dan Cetak PDF Kop Surat SDN Kebonagung
- [x] **6.6 Pusat Aduan & Whistleblower Terenkripsi (Anti-Bullying & Layanan Aspirasi)**
  - [x] Skema tabel `school_complaints`: tiket unik (`ADU-YYYYMM-XXXX`), relasi akun pelapor, kategori (perundungan/bullying, sarana prasarana, layanan KBM, tata tertib, aspirasi), judul, kronologi, tanggal/lokasi kejadian, opsi sifat anonim (`is_anonymous`), unggah foto bukti awal, status penanganan (`pending`, `in_investigation`, `resolved`, `rejected`), catatan investigasi internal, tindakan nyata penyelesaian, unggah foto bukti dukung tindak lanjut, waktu penanganan
  - [x] Model Eloquent `SchoolComplaint` dengan relasi ke `User` (Pelapor & Handler), `Student`, badge accessor kategori/status, generator nomor tiket otomatis, dan scopeFilter
  - [x] Kerahasiaan Penuh & Hak Akses Eksklusif: Role Guru dan Operator 100% diblokir dari modul ini demi keamanan privasi dan pencegahan intimidasi siswa di kelas
  - [x] Hak Akses Role Admin (Kepala Sekolah): Ruang kerja khusus penelaahan aduan (`/admin/complaints`), investigasi tertutup, input hasil tindakan nyata, dan unggah foto bukti dukung tindak lanjut (berita acara mediasi, perbaikan sarana)
  - [x] Hak Akses Role Orang Tua: Menu khusus "Kanal Pengaduan Aman" (`/ortu/pengaduan`) untuk mengirimkan laporan secara terlindungi dan memantau hasil keputusan resmi Kepala Sekolah (Strict Zero-IDOR)
  - [x] Ekspor Dokumen Resmi: Unduh rekapitulasi pengaduan format Excel (.xlsx) dan Cetak PDF Kop Surat SDN Kebonagung
- [x] **6.7 Surat Izin Keluar Lingkungan Sekolah di Jam Pelajaran (*Gate Passes*)**
  - [x] Skema tabel `gate_passes`: nomor pass unik (`GP-YYYYMMDD-XXXX`), relasi siswa & rombel, kategori alasan (sakit UKS, keperluan darurat keluarga, tugas sekolah/lomba), estimasi jam keluar, jam riil keluar, identitas & kontak penjemput, penerbit (guru piket), petugas gerbang (satpam), dan status (`issued`, `departed`, `cancelled`)
  - [x] Model Eloquent `GatePass` dengan generator nomor pass otomatis dan sinkronisasi otomatis ke kolom `checkout_time` tabel `attendances`
  - [x] Formulir Penerbitan Gate Pass Cepat untuk Guru Piket / Wali Kelas / Operator
  - [x] Lembar Surat Jalan Gate Pass Cetak / Pratinjau Digital Kop Surat SDN Kebonagung
  - [x] Modul Konfirmasi 1-Klik Pos Satpam Gerbang: Buka gerbang & catat jam riil kepulangan siswa
  - [x] Ekspor Laporan Rekapitulasi Gate Pass harian format Excel (.xlsx) dan Dokumen Resmi PDF Kop Sekolah
- [x] **6.8 Modul Manajemen Ekstrakurikuler, Pendaftaran Orang Tua & Presensi Sesi Latihan Multi-Role**
  - [x] Skema 4 Tabel Relasional: `extracurriculars` (master program), `extracurricular_enrollments` (usulan & pengesahan berjenjang), `extracurricular_sessions` (agenda & jurnal sesi latihan), dan `extracurricular_attendances` (lembar absensi per sesi)
  - [x] Model Eloquent: `Extracurricular`, `ExtracurricularEnrollment`, `ExtracurricularSession`, `ExtracurricularAttendance` dengan relasi lengkap ke `Student` dan `User`
  - [x] Master CRUD Ekstrakurikuler (Role Admin & Operator): Kode unik, nama ekskul, kategori (Olahraga, Seni Budaya, Pramuka, Keagamaan, Sains), pembina/pelatih & narahubung WA, hari, jam, lokasi, kuota kapasitas, dan kriteria jenjang kelas sasaran (min/max grade)
  - [x] Portal Pendaftaran Mandiri Orang Tua (Role Orang Tua - Strict Zero-IDOR): Katalog program yang dibuka sesuai tingkat kelas ananda, pantauan kuota kursi tersisa, formulir pengajuan dengan catatan minat anak, dan pembatalan usulan sebelum disahkan
  - [x] Hierarki Persetujuan 2 Tingkat (Two-Tier Approval System):
    - [x] **Tahap 1 (Wali Kelas / Guru)**: Verifikasi kelayakan minat dan jadwal ananda khusus rombel binaannya sendiri (Strict Zero-IDOR isolation)
    - [x] **Tahap 2 (Kepala Sekolah / Admin)**: Pengesahan resmi pendaftaran peserta didik dan penguncian kuota kursi resmi
    - [x] **Monitoring Operator**: Pengawasan seluruh usulan dari 28 rombel (1A - 6E), rekapitulasi kuota, dan ekspor data
  - [x] Manajemen Sesi Latihan & Presensi Digital (Role Operator & Admin):
    - [x] Pembuatan sesi latihan rutin / tambahan: tanggal, jam mulai/selesai, instruktur yang hadir, dan jurnal materi latihan
    - [x] Otomatisasi lembar presensi: seluruh siswa terdaftar resmi ('approved') otomatis dibuatkan entri presensi default 'Hadir'
    - [x] Tombol 1-Klik "Set Semua Hadir" dan toggle cepat status kehadiran (Hadir, Sakit, Izin, Alpa) dengan kartu KPI dinamis
    - [x] Fitur Pemindai Cepat Barcode / RFID Tap: scan barcode kartu siswa atau ketik NISN dengan submit instan AJAX dan audio synthesizer chime
  - [x] Ekspor Laporan & Berita Acara Resmi: Unduh daftar peserta resmi format Excel (.xlsx), Cetak PDF Rekapitulasi Roster Kop Surat SDN Kebonagung, dan Cetak Berita Acara Presensi Sesi Latihan PDF Kop Surat

---

## 🤖 Tahap 7: Modul Analisis Data AI & Konfigurasi API Google Gemini (Dedicated Page)
Fokus: Analisis data kesiswaan terpadu pada halaman khusus mandiri (*Dedicated AI Analytics Page*) khusus untuk **Role Admin, Operator, dan Guru/Wali Kelas** (Role Orang Tua tidak memiliki akses), penghapusan floating drawer mengambang agar antarmuka bersih, dan form manajemen API Key AI di dasbor admin.

- [x] **7.1 Layanan Deteksi Dini Rule-Based (`AiStudentAnalysisService.php`)**
  - [x] Logika analisis kedisiplinan harian & pemantauan keterlambatan berulang (T-1, T-2, T-3)
  - [x] Logika filter absensi kritis & deteksi risiko kesiswaan
  - [x] Pengelompokan siswa berisiko secara dinamis dari basis data real-time
- [x] **7.2 Integrasi Google Gemini 1.5 Flash API & Engine AI**
  - [x] Service caller ke Google Generative Language API v1beta (`models/gemini-1.5-flash:generateContent`)
  - [x] Format prompt pedagogis: asisten guru empatik, analisis maksimal 3 kalimat + 1 saran konkret ramah anak
  - [x] Fallback cerdas ke STAR-KIDS Rule-Based Expert Engine jika API key belum disetel / offline
  - [x] Pembacaan dinamis API Key dari basis data (`app_settings`) atau fallback `.env` (`GEMINI_API_KEY`)
- [x] **7.3 Form Pengaturan API Key AI di Dasbor Admin (`/ai-analytics` Pengaturan Gemini)**
  - [x] Form input API Key Google Gemini (input bertipe password dengan tombol intip show/hide)
  - [x] Pilihan model AI: Google Gemini 1.5 Flash (Rekomendasi Cepat & Ringan) vs Gemini 1.5 Pro
  - [x] Tombol 1-Klik "Uji Koneksi API" (*Test Connection*) dengan indikator status aktif/gagal secara visual dan latensi ms
  - [x] Penyimpanan konfigurasi API Key ke basis data (tabel `app_settings`)
  - [x] Panduan praktis mendapatkan Google Gemini API Key gratis dari Google AI Studio
- [x] **7.4 Halaman Khusus Mandiri Analisis Data AI (*Dedicated Page: `/ai-analytics`*)**
  - [x] Penghapusan floating icon/drawer mengambang di kanan bawah agar layar bersih dan tidak menutupi tombol lain
  - [x] Penambahan menu baru di Sidebar: **"Analisis AI Kesiswaan"** (dengan ikon `bi-stars` & badge AI untuk Admin, Operator, Guru)
  - [x] 4 Kartu KPI Analisis AI: Total Siswa Binaan, Indeks Kehadiran Sekolah, Keterlambatan Gerbang, Early Warning System
  - [x] Matriks Deteksi Dini Kesiswaan (*Early Warning System Table*): Daftar siswa berisiko tinggi beserta riwayat dan faktor pemicu
  - [x] Stasiun Konsultasi AI Interaktif Layar Penuh (*Full-Page AI Copilot Workstation*):
    - [x] 5 Tombol Analisis Cepat: Ringkas Presensi Hari Ini, Deteksi Siswa Berisiko, Draf SP Kedisiplinan, Draf Pesan WA Santun Wali Murid, Tips Disiplin Positif
    - [x] Kolom tanya-jawab bebas konsultasi data sekolah secara real-time
    - [x] Konsultasi 1-klik terarah langsung dari tabel siswa berisiko (Early Warning)

---

## 🛡️ Tahap 8: Master Data GTK, Log Audit & Tata Kelola Keamanan Siber ISO (ISO/IEC 27001, ISO 27701 & ISO 25010)
Fokus: Tata kelola kepegawaian Dapodik dan kepatuhan standar keamanan data internasional (Information Security Management System, Privacy Information Management, dan Software Quality).

- [x] **8.1 Master Data Guru & Tenaga Kependidikan (Eksklusif Admin/Kepsek & Operator)**
  - [x] Manajemen CRUD data GTK (NIP, NUPTK, Nama & Gelar, Gender, Status Kepegawaian, Jabatan, Rombel Binaan, No WA)
  - [x] Validasi penomoran NIP 18 digit & NUPTK 16 digit
- [x] **8.2 Log Audit Forensik Kekal ISO/IEC 27001:2022 Klausul A.12.4 (Logging & Monitoring)**
  - [x] Pencatatan transaksi sistem otomatis (`ActivityLog::record()`): Aktor, Peran, Timestamp, IP Address, User Agent, Modul, Payload sebelum/sesudah
  - [x] Fitur pelindung integritas log (*append-only*, tidak dapat di-edit atau dihapus oleh siapapun)
  - [x] Fitur Ekspor Audit Trail ISO 27001 (Download PDF Berita Acara & Download Excel .xlsx untuk Admin)
- [x] **8.3 Manajemen Snapshot Backup 3-2-1 ISO/IEC 27001:2022 Klausul A.8.13 (Information Backup)**
  - [x] Skema tabel `backups` (`filename`, `disk`, `file_path`, `file_size`, `type`, `status`, `checksum`, `tables_count`, `records_count`, `created_by`, `notes`, `timestamps`)
  - [x] Engine Backup Portabel Pure-PHP (`App\Services\BackupService`): Dump terstruktur 26 tabel basis data MySQL dengan chunking transaksi, kompresi GZIP Level 9, dan hashing integritas SHA-256
  - [x] Command Console Otomatis (`php artisan app:backup-snapshot`): Siap dijadwalkan otomatis melalui Cron / Task Scheduler Windows & Linux
  - [x] Antarmuka Dasbor Manajemen Backup Admin (`/admin/backups`): 4 KPI (Total Snapshots, Kapasitas Storage, Snapshot Terakhir, Kepatuhan 3-2-1), tabel riwayat terenkripsi, tombol Buat Snapshot Instan, Unduh Berkas .sql.gz, Hapus Snapshot
  - [x] Fitur Disaster Recovery Restore Mandiri: Pemulihan satu klik dengan verifikasi integritas SHA-256, pembuatan otomatis snapshot pengaman pra-restore (*pre-restore safety backup*), dan konfirmasi pengetikan kata kunci wajib `PULIHKAN-SEKARANG` untuk mencegah ketidaksengajaan
- [x] **8.4 Standar Keamanan Aplikasi & Jaringan ISO/IEC 27001:2022 Klausul A.8.20 & A.8.26 (Application Security Requirements)**
  - [x] Middleware HTTP Security Headers: `X-Frame-Options: SAMEORIGIN` (proteksi Clickjacking), `X-Content-Type-Options: nosniff` (proteksi MIME sniffing), `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: camera=(self)` (izin WebRTC kamera presensi resmi)
  - [x] Proteksi OWASP Top 10: Sanitasi XSS Blade auto-escaping, proteksi CSRF Token pada setiap request POST/PUT/DELETE, dan pencegahan SQL Injection mutlak via Eloquent Parameterized PDO
  - [x] Proteksi Serangan Brute-Force: Rate limiting pada rute autentikasi login (pembatasan request per IP)
  - [x] Proteksi Kredensial Akun: Enkripsi kata sandi menggunakan salted hash Bcrypt/Argon2id dan regenerasi Session ID saat login untuk mencegah *Session Fixation & Hijacking*
- [ ] **8.5 Kriptografi & Perlindungan Data Sensitif ISO/IEC 27001:2022 Klausul A.8.24 (Cryptography)**
  - [ ] Enkripsi Kolom Sensitif *At-Rest* menggunakan cipher AES-256-GCM (data aduan whistleblower & token rahasia kartu)
  - [ ] Digital Signature HMAC-SHA256 Token untuk validasi integritas QR Code kartu fisik agar tidak dapat dipalsukan
- [x] **8.6 Manajemen Informasi Privasi Siswa ISO/IEC 27701:2019 & Kepatuhan UU PDP No. 27/2022**
  - [x] Hak Kendali Orang Tua & Proteksi Anti-Hapus (*Strict Zero-IDOR & Forbidden Delete*): Orang tua berhak memperbarui pas foto anak kandung, namun dilarang keras menghapus/merusak data pokok Dapodik (403 Forbidden)
  - [x] Pembatasan Akses Berprinsip *Least Privilege & Need-to-Know*: Guru hanya mengakses rombel binaannya, orang tua hanya mengakses data anak kandungnya sendiri
  - [x] Penyamaran Data Pribadi (*Data Masking* - ISO/IEC 27701 & UU PDP No. 27/2022):
    - [x] Custom Eloquent Attribute Casts: `App\Casts\MaskedPhone`, `App\Casts\MaskedNik`, dan `App\Casts\MaskedAuditText`
    - [x] Value Object `App\Casts\MaskedValue` (`Stringable` & `JsonSerializable`) yang otomatis menyamarkan tampilan publik (contoh: `0812****7890`, `198708********1004`) namun mempertahankan akses nilai mentah aman (`raw()`) untuk form sunting dan pengiriman WhatsApp resmi
    - [x] Helper `App\Helpers\DataMasker`: Penyamaran nomor telepon, NIK/NIP, NISN, email, dan teks naratif audit log
    - [x] Integrasi otomatis pada Model `User`, `Student`, dan `ActivityLog` serta antarmuka direktori pengguna, data kesiswaan, dan log audit sistem
- [ ] **8.7 Standar Kualitas Kinerja & Keandalan Perangkat Lunak ISO/IEC 25010**
  - [ ] Performance Efficiency: Optimasi waktu respon pemindaian gerbang (*gate scan latency*) < 50 milidetik per siswa untuk kelancaran antrean 791 peserta didik
  - [ ] Reliability & Fault Tolerance: Mekanisme ketahanan sistem pemindai saat fluktuasi jaringan (*offline resilience*)
- [x] **8.8 Modul E-Kinerja & Jurnal Aktivitas Harian Guru & Tenaga Kependidikan (GTK)**
  - [x] **8.8.1 Master Data Kategori Kegiatan Kedinasan (Role Admin & Operator)**:
    - [x] Skema tabel `gtk_activity_categories` (`id`, `code`, `name`, `description`, `is_active`, `sort_order`, `created_by`, `timestamps`)
    - [x] Model `GtkActivityCategory` dengan relasi ke aktivitas dan scope `scopeActive()`
    - [x] Seeder awal 9 kategori kegiatan kedinasan standar (Pembelajaran Tatap Muka, Perangkat Ajar/RPP, Pembimbingan Siswa, Pembinaan Ekstrakurikuler, Administrasi & Dapodik, KKG & Workshop/Diklat, Rapat Dinas Dewan Guru, Tugas Tambahan Piket Sekolah, Tugas Khusus Kepsek)
    - [x] Antarmuka Master CRUD Kategori (Admin & Operator): Tambah kategori baru, edit nama/kode, aktifkan/nonaktifkan status, serta proteksi anti-orphan jika kategori telah digunakan
  - [x] **8.8.2 Skema Basis Data Jurnal Kinerja GTK & Bukti Foto/Selfie Kegiatan**:
    - [x] Skema tabel `gtk_performances` (`id`, `user_id`, `category_id`, `activity_date`, `start_time`, `end_time`, `duration_minutes`, `title`, `description`, `photo_evidence`, `capture_method`, `location_tag`, `status`, `approved_by`, `approved_at`, `approval_notes`, `timestamps`)
    - [x] Relasi Eloquent `GtkPerformance`: `belongsTo(User::class, 'user_id')`, `belongsTo(GtkActivityCategory::class, 'category_id')`, `belongsTo(User::class, 'approved_by')`
    - [x] Konfigurasi penyimpanan berkas foto kegiatan di storage disk publik (`storage/app/public/performance_evidences/`)
  - [x] **8.8.3 Antarmuka Pelaporan Guru & Integrasi Kamera Selfie Langsung (Role Guru & Pegawai)**:
    - [x] Form input modern Clean White: Tanggal, jam mulai - selesai (durasi menit otomatis dihitung), dropdown dinamis kategori dari tabel master, judul, uraian hasil capaian
    - [x] Modul Kamera Selfie Langsung (Webcam / Kamera Depan HP via HTML5 WebRTC `getUserMedia`) dengan tombol jepret instan dan konversi canvas ke file input
    - [x] Opsi unggah berkas foto dokumentasi galeri (JPG, JPEG, PNG, maks 5 MB) dengan live preview
    - [x] Direktori Jurnal Kinerja Pribadi (*Strict Zero-IDOR*): Guru hanya dapat mengakses dan melihat riwayat aktivitas miliknya sendiri
    - [x] Kartu Statistik Pribadi Guru: Total jam kerja bulan ini, persentase disetujui, menunggu approval, dan ditolak
    - [x] Kunci Integritas Data: Pengeditan & penghapusan hanya diizinkan saat status `pending` atau `rejected`; jika sudah `approved` oleh Kepala Sekolah, data terkunci permanen
    - [x] Fitur Cetak Rekapitulasi Jurnal Kinerja Pribadi Guru per Bulan (PDF & Excel)
  - [x] **8.8.4 Dasbor Verifikasi & Approval Tunggal Kepala Sekolah (Role Admin)**:
    - [x] Dasbor antrean verifikasi seluruh laporan kinerja 40+ GTK secara terpusat
    - [x] Filter multi-kriteria: Periode Tanggal/Bulan, Guru/Pegawai, Kategori Kegiatan, dan Status Verifikasi
    - [x] Modal Pratinjau Foto Bukti / Selfie Kegiatan ukuran penuh (*Lightbox preview modal*) untuk verifikasi visual keabsahan aktivitas lapangan
    - [x] Aksi Verifikasi Cepat:
      - [x] Tombol *Approve* (Setujui dan beri apresiasi catatan opsional)
      - [x] Tombol *Reject* (Tolak dengan catatan alasan penolakan wajib untuk revisi guru)
      - [x] Tombol *Bulk Approve* (Centang semua dan setujui massal untuk efisiensi waktu Kepala Sekolah)
    - [x] Notifikasi Dinamis Sidebar Menu: Indikator badge kuning menyala (`X Usul`) saat ada laporan kinerja yang menunggu pengesahan Kepala Sekolah
  - [x] **8.8.5 Laporan Rekapitulasi Kinerja Bulanan Resmi (PDF & Excel)**:
    - [x] Format Cetak PDF Rekapitulasi Jurnal Kinerja Bulanan GTK berstandar Kop Surat Resmi SDN Kebonagung (Landscape, `table-layout: fixed`, repeating thead, tanda tangan tunggal Kepala Sekolah) untuk berkas SKP, eviden e-Kinerja BKN, TPP, dan administrasi kedinasan
    - [x] Ekspor Excel (.xlsx) dengan PhpSpreadsheet terformat rapi untuk rekapitulasi data dinas

---

## 🧪 Tahap 9: Pengujian Kualitas Sistem (Testing & Quality Assurance)
Fokus: Memastikan keandalan, keamanan, dan kinerja sistem sebelum rilis.

- [ ] **9.1 Automated Unit & Feature Testing (Pest / PHPUnit)**
  - [ ] Unit test `AttendanceRuleEngineService` (menguji semua skenario waktu masuk, terlambat, dan pulang)
  - [ ] Unit test `CheckoutJusticeService` (menguji keadilan siswa lupa tap pulang)
  - [ ] Feature test RBAC & Data Isolation (memastikan orang tua A tidak dapat melihat data siswa B)
  - [x] Feature test notifikasi email otomatis presensi siswa ke wali murid (`SendAttendanceNotificationEmail` & `StudentAttendanceNotificationMail`)
- [ ] **9.2 Stress Testing Simulasi Gerbang Pagi**
  - [ ] Pengujian konkurensi 500 pemindaian beruntun (target response time < 50ms per scan)
  - [ ] Verifikasi antrean asinkronus notifikasi email presensi wali murid (Database / Redis Queue Worker) bebas bottle-neck pada jam sibuk gerbang (< 50ms respon)
- [ ] **9.3 Pengujian Kompatibilitas Pemindai Kamera HP**
  - [ ] Uji coba akses kamera di Android Chrome & iOS Safari
  - [ ] Uji coba peralihan kamera depan/belakang dan senter

---

## 🚀 Tahap 10: Persiapan Produksi & Deployment (Go-Live)
Fokus: Penerapan sistem di server produksi dan serah terima operasional.

- [ ] **10.1 Konfigurasi Lingkungan Server Produksi**
  - [ ] Konfigurasi Nginx Web Server dengan proteksi HTTP Security Headers
  - [ ] Konfigurasi PHP 8.4-FPM, OPcache, dan JIT Compiler
  - [ ] Konfigurasi Supervisor Daemon untuk Worker Antrean Redis & Laravel Reverb
  - [ ] Konfigurasi Cron Job Laravel Scheduler (`* * * * * php artisan schedule:run`)
  - [ ] Penerbitan Sertifikat SSL Let's Encrypt (HTTPS wajib untuk WebRTC kamera HP)
- [ ] **10.2 Build & Optimasi Performa Produksi**
  - [x] Kompilasi aset Vite/Tailwind (`npm run build`)
  - [x] Optimasi caching Laravel (`php artisan optimize:clear`, `config:cache`, `route:cache`, `view:cache`)
- [x] **10.3 Standar Operasional Prosedur (SOP) & Modul Panduan Pengoperasian Terpadu**
  - [x] Modul Antarmuka Buku Panduan & SOP In-App (`/panduan` & `/sop`): Navigasi tab 4 peran (Kepala Sekolah, Operator & TU, Guru & Wali Kelas, Orang Tua Siswa), pencarian interaktif real-time, dan tombol pintasan rute langsung
  - [x] Ekspor Dokumen Resmi SOP Format PDF (`/panduan-export/pdf`): Dilengkapi kop surat resmi UPTD SDN Kebonagung, ringkasan kepatuhan ISO 27001, UU PDP No. 27/2022, dan lembar pengesahan
  - [x] Berkas Dokumentasi Repositori: `docs/PANDUAN_PENGOPERASIAN_SOP.md`
  - [x] Integrasi Navigasi: Menu Buku Panduan (SOP) disematkan di Sidebar seluruh role dan Header Sticky Navigasi
  - [ ] Uji coba langsung barcode scanner gun di laptop pos satpam
  - [ ] Uji coba pemindaian kamera HP oleh perwakilan wali kelas

---

## 📊 Matriks Progres Pekerjaan Ringkas
| Tahap | Deskripsi Modul / Paket Kerja | Status |
| :---: | :--- | :---: |
| **Tahap 1** | Inisialisasi Proyek & Fondasi Laravel 13 | ✅ Selesai (100%) |
| **Tahap 2** | Skema Basis Data, Eloquent & Master 28 Kelas (1A-6E) | ✅ Selesai (100%) |
| **Tahap 3** | Autentikasi Modern, RBAC & Clean White Shell | ✅ Selesai (100%) |
| **Tahap 4** | Presensi Gerbang 3-Mode & Pemindai Kamera HP | ✅ Selesai (100%) |
| **Tahap 5** | Direktori Siswa & Cetak Kartu Pelajar ISO CR-80 | ✅ Selesai (100%) |
| **Tahap 6** | Kesiswaan, Tatib, Prestasi, Izin, Gate Passes, Pengaduan & Ekstrakurikuler | ✅ Selesai (95%) |
| **Tahap 7** | Dasbor Analisis AI (Rule-Based & Google Gemini 1.5) | ✅ Selesai (100%) |
| **Tahap 8** | Master GTK, Log Audit, Keamanan Siber ISO 27001 & E-Kinerja GTK | ✅ Selesai (90%) |
| **Tahap 9** | Pengujian Kualitas Sistem (Testing & QA) | ⏳ Pending (0%) |
| **Tahap 10**| Deployment Server Produksi & Go-Live | ⏳ Pending (25%) |

*Dokumen ini akan terus diperbarui status checklist-nya seiring berjalannya setiap tahapan pekerjaan.*
