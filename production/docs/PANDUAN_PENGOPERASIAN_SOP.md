# STANDAR OPERASIONAL PROSEDUR (SOP) & PANDUAN PENGOPERASIAN SISTEM INFORMASI STAR-KIDS
**UPTD SDN Kebonagung, Kota Pasuruan, Jawa Timur**
*Versi Dokumen: 1.0 | Standar Kepatuhan: ISO/IEC 27001:2022, ISO/IEC 27701:2019, UU PDP No. 27/2022, ISO 25010*

---

## 1. PENDAHULUAN
Dokumen ini merupakan pedoman resmi pengoperasian seluruh modul pada aplikasi **STAR-KIDS** (*Sistem Tata Tertib & Apresiasi Karakter Digital SDN Kebonagung*). Sistem ini melayani 791 peserta didik, 40 Guru & Tenaga Kependidikan (GTK), dan 28 Rombongan Belajar (Kelas 1A s/d 6E) dengan hak akses tersegregasi (*Role-Based Access Control*).

---

## 2. MODUL PENGOPERASIAN PERAN KEPALA SEKOLAH (SUPER ADMIN)
Kepala Sekolah memegang otoritas eksekutif tertinggi, validasi kebijakan, pengesahan kinerja GTK, audit forensik, dan pemulihan bencana.

### 2.1 Dasbor Eksekutif & AI Analytics Kesiswaan (`/admin/dashboard` & `/ai-analytics`)
* **Tujuan**: Memantau real-time KPI kehadiran sekolah, tren keterlambatan, dan rekomendasi AI.
* **Prosedur Pengoperasian**:
  1. Masuk ke `/admin/dashboard`. Pantau kartu metrik: *Hadir Tepat Waktu*, *Terlambat (T-0 s/d T-3)*, *Izin/Sakit*, dan *Total Siswa Terpindai*.
  2. Buka `/ai-analytics`. Periksa daftar siswa yang terdeteksi berulang kali terlambat hari ini.
  3. Klik tombol **Buat WA** untuk membuat draf pesan santun otomatis ke orang tua murid via AI.
  4. Pilih tab **Draf SP-1/SP-2** untuk mengonversi akumulasi pelanggaran siswa ke surat peringatan resmi.

### 2.2 Verifikasi & Pengesahan Jurnal E-Kinerja GTK (`/admin/performances/verification`)
* **Tujuan**: Approval laporan aktivitas kedinasan 40 GTK dengan inspeksi bukti foto selfie/dokumentasi.
* **Prosedur Pengoperasian**:
  1. Akses menu **Verifikasi Kinerja GTK**.
  2. Periksa nama GTK, kategori dinas, durasi menit riil, dan klik thumbnail foto selfie/kegiatan.
  3. Klik **Setujui** untuk memvalidasi kinerja atau **Tolak** dengan alasan revisi.
  4. Gunakan fitur **Setujui Semua Terpilih** (*Bulk Approval*) untuk pengesahan massal akhir pekan.

### 2.3 Pengesahan Pelanggaran Tatib & Prestasi Karakter Siswa (`/violations` & `/merits`)
* **Tujuan**: Pengesahan mutlak pemotongan poin disiplin dan penambahan bintang apresiasi karakter.
* **Prosedur Pengoperasian**:
  1. Buka menu **Pelanggaran Tatib** atau **Prestasi Siswa**, filter status **"Menunggu Approval Kepsek"**.
  2. Validasi bukti foto dan deskripsi laporan dari guru/petugas pos.
  3. Klik **Setujui** agar saldo poin disiplin (100 poin) berkurang atau bintang prestasi resmi bertambah.

### 2.4 Manajemen Snapshot Backup 3-2-1 & Disaster Recovery (`/admin/backups`)
* **Tujuan**: Menjamin kelangsungan data (*Business Continuity*) sesuai ISO/IEC 27001:2022 Klausul A.8.13.
* **Prosedur Pengoperasian**:
  1. Buka menu **Backup & Recovery**. Klik tombol **Buat Snapshot Cadangan** untuk membuat dump MySQL `.sql.gz` dengan checksum SHA-256.
  2. Unduh salinan fisik berkas secara berkala untuk disimpan di penyimpanan *off-site* (kaidah 3-2-1).
  3. **Prosedur Pemulihan Bencana (Disaster Recovery)**: Jika basis data mengalami anomali, klik **Restore** pada baris snapshot valid, lalu ketik konfirmasi wajib `PULIHKAN-SEKARANG`. Sistem otomatis membuat snapshot pengaman sebelum mengeksekusi restore.

---

## 3. MODUL PENGOPERASIAN PERAN OPERATOR SEKOLAH & TATA USAHA (TU)
Operator TU mengelola operasional gerbang presensi, data pokok Dapodik, kartu digital, dan rekapitulasi.

### 3.1 Terminal Meja Scanner Gerbang 3-Mode (`/scanner`)
* **Tujuan**: Presensi kedatangan siswa di pos gerbang sekolah dengan kecepatan respons < 50ms per siswa.
* **Prosedur Pengoperasian**:
  1. **Mode Barcode USB Gun (Standar Cepat)**: Pilih tab **Barcode USB**, arahkan pemindai ke barcode kartu siswa. Sistem langsung mencatat waktu realtime tanpa sentuhan mouse.
  2. **Mode Kamera HP / WebRTC**: Pilih tab **Kamera HP**, klik **Buka Kamera**. Posisikan kartu di bingkai pandang; lampu kilat hijau menandakan pembacaan sukses.
  3. **Mode Input Manual (Jika Siswa Tertinggal Kartu)**: Pilih tab **Input Manual**, ketik minimal 2 huruf nama atau NISN, lalu klik baris siswa. Presensi realtime tercatat seketika.
  4. **Penerbitan Digital Gate Pass**: Jika siswa dijemput pulang awal karena sakit, klik tombol tab **Gate Pass (Izin)** di bagian atas sebelum memindai kartu.

### 3.2 Master Direktori Siswa & Cetak Kartu Standar CR-80 (`/operator/students`)
* **Tujuan**: Manajemen biodata 791 siswa dan percetakan kartu laminating standar ATM (85.60 x 53.98 mm).
* **Prosedur Pengoperasian**:
  1. Buka menu **Master Data Siswa**.
  2. **Cetak Massal 1 Rombel**: Filter rombel (misal: Kelas 1A), klik tombol biru **Cetak Kartu (CR-80)**. Sistem menata 4 kartu per lembar A4 tanpa terpotong margin printer.
  3. **Cetak Satuan**: Klik tombol kartu pada siswa yang bersangkutan.

### 3.3 Rekapitulasi Presensi & Ekspor Laporan Kedinasan (`/operator/attendances`)
* **Tujuan**: Pemantauan kehadiran real-time harian dan ekspor laporan bertanda tangan resmi.
* **Prosedur Pengoperasian**:
  1. Buka menu **Rekapitulasi Presensi**.
  2. Tentukan filter tanggal dan rombel, lalu klik **Unduh PDF** untuk berkas resmi atau **Unduh Excel** untuk analisis data.

---

## 4. MODUL PENGOPERASIAN PERAN GURU & WALI KELAS
Guru mengampu kelas binaan, menyusun jurnal e-kinerja harian, membina karakter, dan memverifikasi izin siswa.

### 4.1 Pelaporan Jurnal E-Kinerja Harian & Kamera Selfie (`/performances/create`)
* **Tujuan**: Pelaporan aktivitas dinas harian (mengajar, RPP, ekskul, piket) disertai bukti foto autentik.
* **Prosedur Pengoperasian**:
  1. Masuk ke menu **Jurnal Kinerja Saya** -> Klik **+ Tambah Laporan Aktivitas**.
  2. Pilih kategori tugas dinas, jam mulai, dan jam selesai (durasi menit dihitung otomatis).
  3. Tuliskan uraian capaian hasil pembelajaran/kegiatan.
  4. Klik **Buka Kamera Selfie** untuk mengambil foto langsung di kelas/sekolah atau unggah foto dokumentasi.
  5. Klik **Kirim Laporan Kinerja**.

### 4.2 Verifikasi Pengajuan Izin / Sakit Murid Rombel Binaan (`/guru/permissions`)
* **Tujuan**: Memvalidasi permohonan izin dari orang tua murid agar anak tidak alpa sepihak.
* **Prosedur Pengoperasian**:
  1. Buka menu **Verifikasi Izin Siswa**.
  2. Periksa surat keterangan izin dan foto surat dokter dari wali murid.
  3. Klik **Setujui** agar status presensi siswa di kelas otomatis tercatat sebagai `Izin` atau `Sakit`.

---

## 5. MODUL PENGOPERASIAN PERAN ORANG TUA / WALI MURID
Orang tua memantau kepastian ananda di sekolah, memperbarui foto profil, dan mengajukan izin/aduan.

### 5.1 Dasbor Pemantauan Gerbang Realtime (`/ortu/dashboard`)
* **Tujuan**: Memberikan ketenangan pikiran bagi orang tua bahwa ananda telah tiba di sekolah dengan selamat.
* **Prosedur Pengoperasian**:
  1. Login ke aplikasi menggunakan **Username = NISN** dan **Password = NISN**.
  2. Dasbor menampilkan status hari ini (*Hadir Tepat Waktu* / *Terlambat* / *Izin*) dan jam persis saat melewati pos gerbang (contoh: `06:45:12 WIB`).
  3. Pantau saldo poin disiplin dan bintang penghargaan karakter anak.

### 5.2 Pembaruan Pas Foto Anak Mandiri & Izin Online (`/ortu/child/profile` & `/ortu/permissions`)
* **Tujuan**: Hak privasi pembaruan foto kartu pelajar (UU PDP) dan pengajuan izin tanpa surat fisik.
* **Prosedur Pengoperasian**:
  1. **Ganti Foto**: Buka **Biodata & Profil Anak**, klik ikon kamera pada foto, pilih pas foto berseragam rapi (maks. 2 MB), lalu simpan.
  2. **Ajukan Izin/Sakit**: Buka **Pengajuan Izin** -> **+ Tambah Pengajuan**. Isi tanggal, alasan, lampirkan foto surat dokter/tulisan tangan, lalu kirim ke wali kelas.

### 5.3 Kanal Pengaduan Aman & Anti-Bullying (`/ortu/complaints`)
* **Tujuan**: Melaporkan kendala layanan sekolah atau insiden perundungan secara privat ke Kepala Sekolah.
* **Prosedur Pengoperasian**:
  1. Buka menu **Kanal Pengaduan Aman**, klik **+ Kirim Aduan**.
  2. Isi judul dan uraian kronologi. Centang opsi **"Kirim Secara Anonim"** jika menghendaki kerahasiaan identitas.
  3. Tanggapan resmi Kepala Sekolah dapat dipantau langsung pada menu ini.
