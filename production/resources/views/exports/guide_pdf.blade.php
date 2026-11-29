@extends('exports.layout_pdf')

@section('title', 'Dokumen Standar Operasional Prosedur (SOP) STAR-KIDS - UPTD SDN Kebonagung')
@section('doc_title', 'STANDAR OPERASIONAL PROSEDUR (SOP) SISTEM INFORMASI STAR-KIDS')
@section('doc_subtitle')
    Pedoman Tata Cara Pengoperasian Terpadu Seluruh Modul Berbasis Peran &bull; UPTD SDN Kebonagung Kota Pasuruan &bull; Dokumen v1.0
@endsection

@section('content')
<style>
    .role-section {
        margin-bottom: 16px;
        page-break-inside: avoid;
    }
    .role-header {
        background-color: #0f172a;
        color: #ffffff;
        padding: 5px 10px;
        font-weight: bold;
        font-size: 9.5pt;
        border-radius: 4px;
        margin-bottom: 8px;
    }
    .module-box {
        border: 1px solid #cbd5e1;
        background-color: #ffffff;
        border-radius: 4px;
        margin-bottom: 8px;
        padding: 8px;
        page-break-inside: avoid;
    }
    .module-title {
        font-size: 8.5pt;
        font-weight: bold;
        color: #b91c1c;
        margin-bottom: 4px;
        border-bottom: 1px dashed #e2e8f0;
        padding-bottom: 3px;
    }
    .module-desc {
        font-size: 7.5pt;
        color: #475569;
        margin-bottom: 4px;
    }
    .sop-steps {
        font-size: 7.5pt;
        color: #1e293b;
        margin: 0;
        padding-left: 15px;
    }
    .sop-steps li {
        margin-bottom: 2px;
    }
</style>

<!-- Informasi Ringkasan Dokumen -->
<table style="width: 100%; margin-bottom: 12px; border-collapse: collapse; font-size: 7.5pt; background-color: #f8fafc; border: 1px solid #cbd5e1;">
    <tr>
        <td style="padding: 6px 10px; width: 25%; font-weight: bold; border-right: 1px solid #e2e8f0;">Nama Sistem:</td>
        <td style="padding: 6px 10px; width: 75%;">STAR-KIDS (Sistem Tata Tertib & Apresiasi Karakter Digital SDN Kebonagung)</td>
    </tr>
    <tr>
        <td style="padding: 6px 10px; font-weight: bold; border-right: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0;">Prinsip Kepatuhan:</td>
        <td style="padding: 6px 10px; border-top: 1px solid #e2e8f0;">ISO/IEC 27001:2022 (Keamanan Informasi & Backup 3-2-1), UU PDP No. 27/2022 (Data Masking), ISO 25010 (Keandalan < 50ms)</td>
    </tr>
    <tr>
        <td style="padding: 6px 10px; font-weight: bold; border-right: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0;">Target Pengguna:</td>
        <td style="padding: 6px 10px; border-top: 1px solid #e2e8f0;">Kepala Sekolah, Operator Sekolah / TU, Guru & Wali Kelas, serta Orang Tua / Wali Murid</td>
    </tr>
</table>

<!-- BAGIAN 1: PERAN KEPALA SEKOLAH -->
<div class="role-section">
    <div class="role-header">1. PERAN KEPALA SEKOLAH (SUPER ADMIN)</div>
    
    <div class="module-box">
        <div class="module-title">1.1 Dasbor Eksekutif & Analisis AI Kesiswaan (/admin/dashboard & /ai-analytics)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Monitoring strategis kehadiran 791 siswa, identifikasi dini keterlambatan, dan perumusan draf tindakan korektif AI.</div>
        <ol class="sop-steps">
            <li>Buka menu Dasbor Eksekutif untuk memantau metrik agregat: Tepat Waktu, Terlambat (T-0 s/d T-3), Izin/Sakit, dan Tingkat Kehadiran %.</li>
            <li>Akses menu Analisis AI Kesiswaan untuk melihat rekomendasi pembinaan siswa yang sering terlambat atau memiliki poin pelanggaran tinggi.</li>
            <li>Gunakan fitur "Buat WA" untuk menerbitkan pesan santun otomatis ke orang tua murid atau fitur "Draf SP" jika telah memenuhi kriteria surat peringatan.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">1.2 Verifikasi & Pengesahan Jurnal E-Kinerja Guru/Pegawai (/admin/performances/verification)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Pengesahan tunggal laporan aktivitas kedinasan 40 GTK berbasis bukti foto selfie WebRTC / galeri.</div>
        <ol class="sop-steps">
            <li>Buka menu Verifikasi Kinerja GTK pada antarmuka admin.</li>
            <li>Periksa rincian: nama guru, kategori kegiatan dinas, durasi menit, serta klik foto bukti kegiatan untuk verifikasi keaslian.</li>
            <li>Klik tombol "Setujui" untuk pengesahan resmi, atau "Tolak" dengan menyertakan catatan alasan revisi kepada guru.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">1.3 Pengesahan Pelanggaran Tatib & Prestasi Siswa (/violations & /merits)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Pengesahan pemotongan saldo poin disiplin atau pemberian bintang karakter pada raport siswa.</div>
        <ol class="sop-steps">
            <li>Buka menu Pelanggaran Tatib atau Prestasi Siswa, filter status "Menunggu Approval Kepsek".</li>
            <li>Validasi laporan kejadian dari guru/petugas, periksa foto barang bukti atau piagam prestasi.</li>
            <li>Klik "Setujui" agar saldo poin disiplin (100 poin) berkurang atau bintang prestasi resmi bertambah.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">1.4 Manajemen Backup Snapshot 3-2-1 & Disaster Recovery (/admin/backups)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Menjamin ketahanan dan ketersediaan data sesuai ISO 27001 Klausul A.8.13.</div>
        <ol class="sop-steps">
            <li>Buka menu Backup & Recovery. Klik "Buat Snapshot Cadangan" untuk memicu dump MySQL terkompresi .sql.gz dengan checksum SHA-256.</li>
            <li>Unduh berkas fisik secara berkala untuk disimpan pada media penyimpanan terpisah (kaidah 3-2-1).</li>
            <li>Jika terjadi kerusakan basis data, lakukan pemulihan 1-klik dengan mengetikkan konfirmasi persis: PULIHKAN-SEKARANG.</li>
        </ol>
    </div>
</div>

<!-- BAGIAN 2: PERAN OPERATOR SEKOLAH & TU -->
<div class="role-section">
    <div class="role-header">2. PERAN OPERATOR SEKOLAH & TATA USAHA (TU)</div>
    
    <div class="module-box">
        <div class="module-title">2.1 Terminal Meja Scanner Gerbang 3-Mode (/scanner)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Pemindaian cepat kedatangan siswa di pos gerbang sekolah dengan latensi respons < 50ms per anak.</div>
        <ol class="sop-steps">
            <li><strong>Mode Barcode USB:</strong> Pilih tab "Barcode USB". Arahkan barcode gun ke barcode kartu siswa. Sistem langsung mencatat waktu realtime tanpa klik mouse.</li>
            <li><strong>Mode Kamera HP / WebRTC:</strong> Pilih tab "Kamera HP", klik "Buka Kamera". Arahkan kartu ke bingkai pemindai kamera depan/belakang.</li>
            <li><strong>Mode Input Manual:</strong> Pilih tab "Input Manual", ketik minimal 2 huruf nama/NISN siswa yang tertinggal kartunya, lalu klik nama siswa. Waktu realtime langsung tercatat.</li>
            <li><strong>Penerbitan Digital Gate Pass:</strong> Klik tab "Gate Pass (Izin)" di bagian atas sebelum memindai jika siswa diberi izin keluar kampus di jam KBM.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">2.2 Manajemen Siswa & Cetak Kartu Pelajar Standar CR-80 (/operator/students)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Pengelolaan 791 biodata siswa dan pencetakan kartu fisik siap potong ukuran 85.60 x 53.98 mm.</div>
        <ol class="sop-steps">
            <li>Buka Master Direktori Siswa. Gunakan filter rombel untuk mencari siswa.</li>
            <li>Klik "Tambah Siswa Baru" untuk input siswa pindahan atau "Edit" untuk memperbarui kontak wali murid.</li>
            <li>Untuk cetak kartu 1 kelas sekaligus, pilih rombel lalu klik tombol biru "Cetak Kartu (CR-80)". Format cetak disusun rapi 4 kartu per lembar kertas A4.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">2.3 Rekapitulasi Presensi & Ekspor Laporan Kedinasan (/operator/attendances)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Rekap kehadiran harian dan bulanan dengan ekspor dokumen resmi bertanda tangan Kepala Sekolah.</div>
        <ol class="sop-steps">
            <li>Buka menu Rekapitulasi Presensi. Pilih filter tanggal, rombel, atau status kehadiran.</li>
            <li>Klik "Unduh PDF" untuk laporan resmi kop surat atau "Unduh Excel" untuk sinkronisasi rekapan bulanan.</li>
        </ol>
    </div>
</div>

<!-- BAGIAN 3: PERAN GURU & WALI KELAS -->
<div class="role-section">
    <div class="role-header">3. PERAN GURU & WALI KELAS</div>
    
    <div class="module-box">
        <div class="module-title">3.1 Pelaporan Jurnal E-Kinerja Harian & Kamera Selfie (/performances/create)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Melaporkan kegiatan kedinasan harian guru sesuai tupoksi untuk diverifikasi Kepala Sekolah.</div>
        <ol class="sop-steps">
            <li>Buka menu Jurnal Kinerja Saya, lalu klik "+ Tambah Laporan Aktivitas".</li>
            <li>Pilih kategori kegiatan kedinasan (Mengajar, RPP, Ekskul, Piket, KKG), jam mulai dan selesai (durasi menit dihitung otomatis).</li>
            <li>Tulis uraian capaian hasil, lalu klik "Buka Kamera Selfie" untuk mengambil foto langsung di tempat atau unggah foto galeri.</li>
            <li>Klik "Kirim Laporan Kinerja" untuk diteruskan ke Kepala Sekolah.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">3.2 Verifikasi Pengajuan Izin / Sakit Murid Rombel Binaan (/guru/permissions)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Memvalidasi surat izin masuk dari orang tua murid agar presensi anak tidak alpa sepihak.</div>
        <ol class="sop-steps">
            <li>Buka menu Verifikasi Izin Siswa. Periksa surat izin yang diajukan orang tua dan bukti surat dokter.</li>
            <li>Klik "Setujui" agar status kehadiran murid di rombel binaan otomatis menjadi Izin atau Sakit.</li>
        </ol>
    </div>
</div>

<!-- BAGIAN 4: PERAN ORANG TUA / WALI MURID -->
<div class="role-section">
    <div class="role-header">4. PERAN ORANG TUA / WALI MURID</div>
    
    <div class="module-box">
        <div class="module-title">4.1 Dasbor Pemantauan Gerbang Realtime (/ortu/dashboard)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Memantau jam ketibaan dan kepulangan anak di sekolah secara real-time.</div>
        <ol class="sop-steps">
            <li>Login ke portal STAR-KIDS menggunakan Username = NISN dan Password = NISN.</li>
            <li>Dasbor langsung menampilkan kepastian anak telah tiba di sekolah beserta jam scan gerbang (contoh: 06:45:12 WIB).</li>
            <li>Orang tua dapat memantau saldo poin kedisiplinan dan bintang prestasi yang diraih ananda.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">4.2 Pembaruan Pas Foto Anak & Pengajuan Izin Online (/ortu/child/profile & /ortu/permissions)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Hak privasi pembaruan foto mandiri (UU PDP) dan pengajuan izin tanpa surat fisik.</div>
        <ol class="sop-steps">
            <li>Untuk ganti foto kartu pelajar, buka Biodata & Profil Anak, klik ikon kamera pada foto, lalu unggah pas foto berseragam rapi (maks. 2 MB).</li>
            <li>Untuk izin tidak masuk, buka menu Pengajuan Izin -> Tambah Pengajuan. Isi tanggal, alasan, dan lampirkan foto surat dokter/tulisan tangan.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">4.3 Kanal Pengaduan Aman & Anti-Bullying (/ortu/complaints)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Menyampaikan aspirasi, kendala sarana, atau laporan perundungan langsung ke Kepala Sekolah secara rahasia/anonim.</div>
        <ol class="sop-steps">
            <li>Buka menu Kanal Pengaduan Aman, klik "+ Kirim Aduan".</li>
            <li>Tulis judul dan kronologi kejadian, centang opsi "Kirim Secara Anonim" jika menginginkan kerahasiaan identitas, lalu kirim.</li>
            <li>Tanggapan resmi dari Kepala Sekolah dapat dipantau langsung pada menu ini.</li>
        </ol>
    </div>
</div>
@endsection
