@extends('exports.layout_pdf')

@section('title', 'Dokumen Standar Operasional Prosedur (SOP) & Manual Book STAR-KIDS - ' . strtoupper($targetRole))
@section('doc_title')
    STANDAR OPERASIONAL PROSEDUR (SOP) &amp; MANUAL BOOK
    @if($targetRole === 'kepsek')
        - PERAN KEPALA SEKOLAH (SUPER ADMIN)
    @elseif($targetRole === 'operator')
        - PERAN OPERATOR SEKOLAH &amp; TATA USAHA (TU)
    @elseif($targetRole === 'guru')
        - PERAN DEWAN GURU &amp; WALI KELAS
    @elseif($targetRole === 'ortu')
        - PERAN ORANG TUA / WALI MURID
    @endif
@endsection
@section('doc_subtitle')
    Pedoman Resmi Tata Cara Pengoperasian Modul, Langkah Kerja Bertahap &amp; Panduan Isian Form &bull; UPTD SDN Kebonagung Kota Pasuruan &bull; Dokumen v1.0
@endsection

@section('content')
<style>
    .role-section {
        margin-bottom: 14px;
        page-break-inside: avoid;
    }
    .role-header {
        background-color: #0f172a;
        color: #ffffff;
        padding: 5px 10px;
        font-weight: bold;
        font-size: 9pt;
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
    .form-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 7pt;
        margin-top: 4px;
    }
    .form-table th {
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 3px 5px;
        font-weight: bold;
        text-align: left;
    }
    .form-table td {
        border: 1px solid #cbd5e1;
        padding: 3px 5px;
        vertical-align: top;
    }
</style>

<!-- Informasi Ringkasan Dokumen -->
<table style="width: 100%; margin-bottom: 10px; border-collapse: collapse; font-size: 7.5pt; background-color: #f8fafc; border: 1px solid #cbd5e1;">
    <tr>
        <td style="padding: 5px 8px; width: 22%; font-weight: bold; border-right: 1px solid #e2e8f0;">Nama Sistem:</td>
        <td style="padding: 5px 8px; width: 78%;">STAR-KIDS (Sistem Tata Tertib &amp; Apresiasi Karakter Digital SDN Kebonagung)</td>
    </tr>
    <tr>
        <td style="padding: 5px 8px; font-weight: bold; border-right: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0;">Peran Pengguna:</td>
        <td style="padding: 5px 8px; border-top: 1px solid #e2e8f0; font-weight: bold; color: #0f172a;">
            @if($targetRole === 'kepsek')
                KEPALA SEKOLAH (SUPER ADMIN) - ID Pengguna: {{ $user->username }} ({{ $user->name }})
            @elseif($targetRole === 'operator')
                OPERATOR SEKOLAH &amp; TATA USAHA (TU) - ID Pengguna: {{ $user->username }} ({{ $user->name }})
            @elseif($targetRole === 'guru')
                DEWAN GURU &amp; WALI KELAS - ID Pengguna: {{ $user->username }} ({{ $user->name }})
            @elseif($targetRole === 'ortu')
                ORANG TUA / WALI MURID - Akun Siswa: {{ $user->username }} ({{ $user->name }})
            @endif
        </td>
    </tr>
    <tr>
        <td style="padding: 5px 8px; font-weight: bold; border-right: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0;">Prinsip Kepatuhan:</td>
        <td style="padding: 5px 8px; border-top: 1px solid #e2e8f0;">ISO/IEC 27001:2022 (A.8.13 Backup 3-2-1 &amp; A.8.15 Audit Logging), UU PDP No. 27/2022 (Data Masking), ISO 25010 (Latensi &lt; 50ms)</td>
    </tr>
</table>

{{-- ========================================================================= --}}
{{-- BAGIAN 1: PERAN KEPALA SEKOLAH                                            --}}
{{-- ========================================================================= --}}
@if($targetRole === 'kepsek')
<div class="role-section">
    <div class="role-header">PANDUAN OPERASIONAL: KEPALA SEKOLAH (SUPER ADMIN)</div>
    
    <div class="module-box">
        <div class="module-title">1.1 Dasbor Eksekutif &amp; Monitoring Presensi Realtime (/admin/dashboard)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Monitoring agregat kehadiran 791 siswa di 28 rombel belajar secara langsung untuk pengambilan keputusan strategis.</div>
        <ol class="sop-steps">
            <li>Buka Dasbor Eksekutif untuk memantau metrik utama: Hadir Tepat Waktu, Terlambat (T-0 s/d T-3), Izin/Sakit, dan % Kehadiran Total.</li>
            <li>Periksa tabel Rekap 28 Rombel guna mendeteksi kelas binaan dengan tren keterlambatan tertinggi hari ini.</li>
            <li>Klik nama siswa pada daftar keterlambatan hari ini untuk meninjau histori kehadiran dan kontak wali.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">1.2 Analisis AI Kesiswaan &amp; Copilot Pedagogis Gemini (/ai-analytics)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Menganalisis risiko pedagogis keterlambatan berulang dan menghasilkan draf komunikasi ramah anak.</div>
        <ol class="sop-steps">
            <li>Akses menu Analisis AI Kesiswaan untuk meninjau siswa yang terdeteksi berulang kali terlambat hari ini.</li>
            <li>Gunakan fitur "Buat WA" untuk menerbitkan draf pesan santun otomatis ke orang tua murid berbasis pendekatan disiplin positif Kemendikbudristek.</li>
            <li>Pilih "Draf SP" jika siswa telah memenuhi batas akumulasi pelanggaran tata tertib sekolah.</li>
        </ol>
        <table class="form-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Field Form</th>
                    <th style="width: 15%;">Tipe Input</th>
                    <th style="width: 20%;">Validasi</th>
                    <th style="width: 40%;">Petunjuk &amp; Dampak Sistem</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Pesan Konsultasi</td>
                    <td>Textarea</td>
                    <td>Wajib, Maks. 1000 kar.</td>
                    <td>Ketikkan pertanyaan pedagogis seputar penanganan disiplin siswa.</td>
                </tr>
                <tr>
                    <td>Model AI</td>
                    <td>Dropdown</td>
                    <td>Default Flash</td>
                    <td>Pilih Gemini 2.5 Flash untuk respons latensi rendah.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="module-box">
        <div class="module-title">1.3 Verifikasi Tunggal Jurnal E-Kinerja GTK (/admin/performances/verification)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Validasi laporan kedinasan 40 GTK dengan bukti foto selfie WebRTC autentik dan durasi kerja riil.</div>
        <ol class="sop-steps">
            <li>Buka Verifikasi Kinerja GTK. Klik thumbnail foto bukti kegiatan untuk memeriksa foto ukuran penuh.</li>
            <li>Klik tombol hijau "Setujui" jika kegiatan valid, atau tombol merah "Tolak" disertai catatan instruksi perbaikan.</li>
            <li>Gunakan fitur Bulk Approval (centang massal) untuk pengesahan efisien di akhir pekan dinas.</li>
        </ol>
        <table class="form-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Field Form</th>
                    <th style="width: 15%;">Tipe Input</th>
                    <th style="width: 20%;">Validasi</th>
                    <th style="width: 40%;">Petunjuk &amp; Dampak Sistem</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Catatan Penolakan</td>
                    <td>Textarea</td>
                    <td>Wajib jika tolak (Min. 5 kar.)</td>
                    <td>Tuliskan poin koreksi yang harus diperbaiki oleh guru pelapor.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="module-box">
        <div class="module-title">1.4 Pengesahan Pelanggaran Disiplin Siswa &amp; Penerbitan SP (/violations)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Validasi pemotongan poin tatib (modal 100 poin) dan penerbitan Surat Peringatan berkop resmi.</div>
        <ol class="sop-steps">
            <li>Filter status "Menunggu Approval Kepsek", periksa barang bukti kejadian yang dilaporkan guru.</li>
            <li>Klik "Setujui" agar saldo poin disiplin siswa berkurang otomatis di buku saku digital anak.</li>
            <li>Klik "Cetak SP (PDF)" untuk mencetak dokumen panggilan resmi bertanda tangan Kepala Sekolah.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">1.5 Pusat Pengaduan Rahasia (Whistleblower &amp; Anti-Bullying) (/admin/complaints)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Investigasi tertutup terhadap aduan sensitif orang tua murid dengan jaminan perlindungan anonimitas.</div>
        <ol class="sop-steps">
            <li>Buka Pengaduan Sekolah, baca kronologi fakta dan periksa lampiran bukti.</li>
            <li>Pilih Status (Diproses / Selesai / Ditolak) dan isi catatan respon tertulis resmi Kepala Sekolah.</li>
            <li>Simpan perubahan agar pelapor menerima tanggapan secara privat tanpa diketahui pihak luar.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">1.6 Manajemen Snapshot Backup 3-2-1 &amp; Disaster Recovery (/admin/backups)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Menjamin ketahanan dan integritas basis data sesuai standar ISO/IEC 27001:2022 Klausul A.8.13.</div>
        <ol class="sop-steps">
            <li>Klik "Buat Snapshot Cadangan" untuk dump terenkripsi .sql.gz seluruh 26 tabel database dengan hash SHA-256.</li>
            <li>Unduh salinan berkas fisik ke media eksternal (prinsip 3-2-1).</li>
            <li>Pemulihan Bencana: Pada baris snapshot valid, klik Restore dan ketikkan konfirmasi: <strong>PULIHKAN-SEKARANG</strong>.</li>
        </ol>
    </div>
</div>
@endif

{{-- ========================================================================= --}}
{{-- BAGIAN 2: PERAN OPERATOR SEKOLAH & TU                                     --}}
{{-- ========================================================================= --}}
@if($targetRole === 'operator')
<div class="role-section">
    <div class="role-header">PANDUAN OPERASIONAL: OPERATOR SEKOLAH &amp; TATA USAHA (TU)</div>
    
    <div class="module-box">
        <div class="module-title">2.1 Terminal Meja Scanner Gerbang 3-Mode (/scanner)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Pencatatan presensi kilat kedatangan &amp; kepulangan siswa di gerbang (latensi &lt; 50ms) dan notifikasi email realtime.</div>
        <ol class="sop-steps">
            <li><strong>Barcode USB:</strong> Arahkan barcode gun ke barcode kartu siswa. Sistem mencatat realtime tanpa klik mouse.</li>
            <li><strong>Kamera HP / WebRTC:</strong> Buka Kamera, arahkan kartu ke bingkai merah (25 FPS optik scanner).</li>
            <li><strong>Input Manual:</strong> Ketik 2 huruf nama atau nomor NISN siswa yang tertinggal kartu, lalu pilih nama siswa.</li>
            <li><strong>Gate Pass:</strong> Aktifkan tab Mode Gate Pass sebelum memindai jika siswa izin keluar lingkungan kampus saat KBM.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">2.2 Master Data Siswa &amp; Mutasi Rombel (/operator/students)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Pengelolaan 791 biodata siswa Dapodik, mutasi rombel, dan email wali untuk notifikasi presensi.</div>
        <ol class="sop-steps">
            <li>Gunakan fitur pencarian atau filter rombel untuk mencari dan mengedit data peserta didik.</li>
            <li>Pastikan field <em>Email Notifikasi Presensi</em> terisi benar agar orang tua menerima bukti scan gerbang.</li>
            <li>Ekspor data ke format Excel / PDF untuk sinkronisasi pelaporan Dapodik berkala.</li>
        </ol>
        <table class="form-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Field Form</th>
                    <th style="width: 15%;">Tipe Input</th>
                    <th style="width: 20%;">Validasi</th>
                    <th style="width: 40%;">Petunjuk &amp; Dampak Sistem</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>NISN</td>
                    <td>Text</td>
                    <td>Wajib, 10 Digit Angka</td>
                    <td>ID unik siswa Dapodik, barcode kartu, dan username login ortu.</td>
                </tr>
                <tr>
                    <td>Email Wali Murid</td>
                    <td>Email</td>
                    <td>Wajib, Format Valid</td>
                    <td>Alamat email penerima laporan notifikasi kehadiran realtime.</td>
                </tr>
                <tr>
                    <td>Rombel Kelas</td>
                    <td>Dropdown</td>
                    <td>Wajib 28 Rombel</td>
                    <td>Menentukan penugasan guru wali kelas pembina.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="module-box">
        <div class="module-title">2.3 Generator &amp; Cetak Kartu Pelajar ISO CR-80 (/cards)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Mencetak kartu fisik standar ISO (85.60 x 53.98 mm) berteknologi Barcode 1D &amp; QR Code keaslian.</div>
        <ol class="sop-steps">
            <li>Pilih filter rombel (misal Kelas 1A), lalu klik "Cetak Massal (Bulk Print)". Format tersusun presisi 4 kartu per A4.</li>
            <li>Gunakan kertas foto tebal / PVC inkjet, pilih skala 100% pada dialog cetak browser, lalu potong dan laminating.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">2.4 Rekapitulasi Presensi &amp; Ekspor Berita Acara (/attendances)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Rekap presensi harian/bulanan dengan ekspor dokumen resmi bertanda tangan Kepala Sekolah.</div>
        <ol class="sop-steps">
            <li>Tentukan filter tanggal, rombel, atau status kehadiran.</li>
            <li>Klik "Unduh PDF" untuk cetak format kop surat resmi atau "Unduh Excel" untuk sinkronisasi rekapan bulanan.</li>
        </ol>
    </div>
</div>
@endif

{{-- ========================================================================= --}}
{{-- BAGIAN 3: PERAN DEWAN GURU & WALI KELAS                                   --}}
{{-- ========================================================================= --}}
@if($targetRole === 'guru')
<div class="role-section">
    <div class="role-header">PANDUAN OPERASIONAL: DEWAN GURU &amp; WALI KELAS</div>
    
    <div class="module-box">
        <div class="module-title">3.1 Dasbor Guru &amp; Monitoring Rombel Asuhan (/guru/dashboard)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Memantau kehadiran anak asuh di rombel binaan secara seketika saat jam masuk sekolah.</div>
        <ol class="sop-steps">
            <li>Buka Dasbor Guru untuk memeriksa daftar siswa yang hadir, terlambat, dan belum tiba di pos gerbang sekolah.</li>
            <li>Gunakan tombol kontak cepat WhatsApp wali murid pada siswa yang belum hadir untuk konfirmasi keberadaan ananda.</li>
            <li>Ekspor daftar presensi harian kelas binaan ke format PDF / Excel.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">3.2 Pelaporan Jurnal E-Kinerja Harian GTK (/performances/create)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Mencatat aktivitas tupoksi mengajar dan dinas dilengkapi bukti foto selfie WebRTC autentik.</div>
        <ol class="sop-steps">
            <li>Pilih Kategori Kegiatan (Mengajar, Modul Ajar/RPP, Ekskul, Piket), masukkan Jam Mulai dan Jam Selesai.</li>
            <li>Tulis judul kegiatan dan uraian capaian hasil secara jelas dan ringkas.</li>
            <li>Klik "Buka Kamera Selfie" untuk mengambil foto langsung di lokasi dinas, lalu klik "Kirim Laporan Kinerja".</li>
        </ol>
        <table class="form-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Field Form</th>
                    <th style="width: 15%;">Tipe Input</th>
                    <th style="width: 20%;">Validasi</th>
                    <th style="width: 40%;">Petunjuk &amp; Dampak Sistem</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Kategori Kegiatan</td>
                    <td>Dropdown</td>
                    <td>Wajib Dipilih</td>
                    <td>Pilih jenis tupoksi kedinasan yang dilaporkan.</td>
                </tr>
                <tr>
                    <td>Jam Mulai / Selesai</td>
                    <td>Time (HH:MM)</td>
                    <td>Wajib Diisi</td>
                    <td>Durasi menit kerja dihitung secara otomatis oleh sistem.</td>
                </tr>
                <tr>
                    <td>Foto Bukti Selfie</td>
                    <td>WebRTC / File</td>
                    <td>Wajib (Maks. 3 MB)</td>
                    <td>Ambil selfie dari kamera perangkat laptop/HP untuk mencegah manipulasi.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="module-box">
        <div class="module-title">3.3 Verifikasi Permohonan Izin / Sakit Murid Rombel (/guru/pengajuan-izin)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Menyetujui atau menolak permohonan izin/sakit murid asuh agar tidak tercatat alpa sepihak.</div>
        <ol class="sop-steps">
            <li>Buka Verifikasi Izin Siswa, periksa rentang tanggal, alasan, dan klik lampiran foto surat dokter/wali.</li>
            <li>Klik "Setujui" agar status presensi siswa di kelas otomatis berubah menjadi Sakit (S) atau Izin (I).</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">3.4 Pencatatan Pelanggaran Disiplin &amp; Prestasi Siswa (/violations &amp; /merits)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Pembinaan karakter seimbang melalui pencatatan pelanggaran tatib dan apresiasi keunggulan siswa.</div>
        <ol class="sop-steps">
            <li>Pilih nama siswa rombel, pilih jenis aturan tata tertib (poin terisi otomatis) atau kategori prestasi.</li>
            <li>Uraikan kronologi insiden atau capaian kejuaraan, unggah bukti foto jika ada, lalu simpan usulan.</li>
        </ol>
    </div>
</div>
@endif

{{-- ========================================================================= --}}
{{-- BAGIAN 4: PERAN ORANG TUA / WALI MURID                                     --}}
{{-- ========================================================================= --}}
@if($targetRole === 'ortu')
<div class="role-section">
    <div class="role-header">PANDUAN OPERASIONAL: ORANG TUA / WALI MURID</div>
    
    <div class="module-box">
        <div class="module-title">4.1 Dasbor Pemantauan Real-Time Ananda (/ortu/dashboard)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Kepastian jam kedatangan anak di pos gerbang sekolah dan notifikasi email bukti kehadiran resmi.</div>
        <ol class="sop-steps">
            <li>Dasbor langsung menampilkan kepastian ananda telah tiba di sekolah beserta jam scan gerbang (contoh: 06:45:12 WIB).</li>
            <li>Setiap ananda memindai kartu presensi di gerbang pos sekolah (masuk atau pulang), bukti kehadiran otomatis terkirim ke email orang tua.</li>
            <li>Orang tua dapat memantau saldo buku saku disiplin (modal 100 poin) dan akumulasi bintang apresiasi anak.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">4.2 Pembaruan Pas Foto Resmi Anak Mandiri - UU PDP (/ortu/profil-anak)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Hak privasi orang tua memperbarui foto resmi anak di kartu pelajar digital secara mandiri.</div>
        <ol class="sop-steps">
            <li>Buka Profil Anak, arahkan kursor / sentuh foto ananda, lalu klik ikon kamera.</li>
            <li>Pilih pas foto rapi berseragam sekolah dengan latar polos dari memori HP (maksimal 2 MB), lalu klik "Simpan Pas Foto".</li>
            <li>Tampilan kartu pelajar digital ananda akan langsung terbarukan seketika di seluruh sistem.</li>
        </ol>
    </div>

    <div class="module-box">
        <div class="module-title">4.3 Formulir Pengajuan Izin &amp; Sakit Online Mandiri (/ortu/pengajuan-izin/tambah)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Memberitahukan ketidakhadiran ananda saat sakit atau keperluan keluarga tanpa titip surat fisik.</div>
        <ol class="sop-steps">
            <li>Pilih kategori: Sakit atau Izin Urusan Keluarga, tentukan rentang tanggal izin, dan tuliskan alasan singkat.</li>
            <li>Unggah foto surat dokter klinik/puskesmas atau foto surat izin tulisan tangan bertanda tangan wali.</li>
            <li>Klik "Kirim Permohonan". Wali Kelas akan langsung menerima notifikasi dan memverifikasi surat izin ananda.</li>
        </ol>
        <table class="form-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Field Form</th>
                    <th style="width: 15%;">Tipe Input</th>
                    <th style="width: 20%;">Validasi</th>
                    <th style="width: 40%;">Petunjuk &amp; Dampak Sistem</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Kategori Izin</td>
                    <td>Dropdown</td>
                    <td>Wajib Dipilih</td>
                    <td>Pilih: Sakit atau Izin Urusan Keluarga.</td>
                </tr>
                <tr>
                    <td>Rentang Tanggal</td>
                    <td>Date</td>
                    <td>Wajib Diisi</td>
                    <td>Tanggal mulai dan tanggal selesai ketidakhadiran.</td>
                </tr>
                <tr>
                    <td>Foto Surat Bukti</td>
                    <td>File Upload</td>
                    <td>Wajib (Maks. 3 MB)</td>
                    <td>Unggah foto surat dokter atau surat izin bertanda tangan orang tua.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="module-box">
        <div class="module-title">4.4 Kanal Pengaduan Aman &amp; Anti-Bullying (/ortu/pengaduan/tambah)</div>
        <div class="module-desc"><strong>Tujuan:</strong> Saluran rahasia menyampaikan laporan kendala sarana atau indikasi perundungan langsung ke Kepala Sekolah.</div>
        <ol class="sop-steps">
            <li>Isi judul masalah, pilih kategori topik, dan uraikan kronologi kejadian secara objektif dan santun.</li>
            <li>Centang opsi <em>"Kirim Sebagai Pengaduan Anonim"</em> jika menghendaki identitas nama keluarga disembunyikan.</li>
            <li>Klik "Kirim Pengaduan". Tanggapan resmi Kepala Sekolah dapat dipantau langsung secara privat di menu ini.</li>
        </ol>
    </div>
</div>
@endif

@endsection