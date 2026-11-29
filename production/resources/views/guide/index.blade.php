@extends('layouts.app')

@section('title', 'Manual Book Pengoperasian Per Role - STAR-KIDS')

@section('content')
<div class="space-y-6" x-data="{
    searchKeyword: '{{ $search }}',
    matchesSearch(text) {
        if (!this.searchKeyword) return true;
        return text.toLowerCase().includes(this.searchKeyword.toLowerCase().trim());
    }
}">
    <!-- Header Banner & Quick Actions -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full 
                @if($activeTab === 'kepsek') bg-rose-50 border border-rose-200 text-rose-700
                @elseif($activeTab === 'operator') bg-blue-50 border border-blue-200 text-blue-700
                @elseif($activeTab === 'guru') bg-emerald-50 border border-emerald-200 text-emerald-700
                @elseif($activeTab === 'ortu') bg-amber-50 border border-amber-200 text-amber-700
                @endif text-xs font-bold mb-2">
                <i class="bi bi-book-half"></i> Manual Book Khusus Peran Anda
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Panduan Pengoperasian &amp; SOP Sistem</h1>
            <p class="text-xs text-slate-500 mt-1 max-w-2xl">
                Pedoman resmi tata cara pengoperasian modul, langkah kerja bertahap, dan panduan lengkap isian form khusus untuk peran 
                <strong class="text-slate-800">
                    @if($activeTab === 'kepsek') Kepala Sekolah (Super Admin)
                    @elseif($activeTab === 'operator') Operator Sekolah &amp; Tenaga Administrasi (TU)
                    @elseif($activeTab === 'guru') Dewan Guru &amp; Wali Kelas
                    @elseif($activeTab === 'ortu') Orang Tua / Wali Murid
                    @endif
                </strong>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('guide.export.pdf') }}" target="_blank" 
               class="btn-secondary px-3.5 py-2 text-xs flex items-center gap-1.5 shadow-xs border border-rose-200 text-rose-700 hover:bg-rose-50 transition" title="Unduh Buku Panduan Khusus Role Anda dalam Format PDF Kop Surat Resmi">
                <i class="bi bi-file-earmark-pdf-fill text-rose-600"></i>
                <span>Unduh SOP Resmi (PDF)</span>
            </a>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 text-xs font-extrabold">
                <i class="bi bi-shield-lock-fill text-slate-500"></i> Akses Terisolasi Per Role
            </span>
        </div>
    </div>

    <!-- Active Role Badge & Quick Search Bar -->
    <div class="card p-4 flex flex-col sm:flex-row items-center justify-between gap-3 bg-white border border-slate-200">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-extrabold
                @if($activeTab === 'kepsek') bg-rose-50 border border-rose-200 text-rose-800
                @elseif($activeTab === 'operator') bg-blue-50 border border-blue-200 text-blue-800
                @elseif($activeTab === 'guru') bg-emerald-50 border border-emerald-200 text-emerald-800
                @elseif($activeTab === 'ortu') bg-amber-50 border border-amber-200 text-amber-800
                @endif">
                <i class="bi bi-person-badge-fill"></i>
                <span>Peran Aktif: <strong>
                    @if($activeTab === 'kepsek') Kepala Sekolah (Super Admin)
                    @elseif($activeTab === 'operator') Operator Sekolah &amp; TU
                    @elseif($activeTab === 'guru') Guru &amp; Wali Kelas
                    @elseif($activeTab === 'ortu') Orang Tua / Wali Murid
                    @endif
                </strong></span>
            </span>
            <span class="text-[11px] text-slate-400 hidden md:inline">&bull; Menampilkan modul kewenangan Anda saja</span>
        </div>

        <!-- Quick Live Search -->
        <div class="relative w-full sm:w-80">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <i class="bi bi-search text-xs"></i>
            </span>
            <input type="text" x-model="searchKeyword" placeholder="Cari modul, form, atau prosedur..." 
                   class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition">
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- PERAN 1: KEPALA SEKOLAH (SUPER ADMIN)                                     --}}
    {{-- ========================================================================= --}}
    @if($activeTab === 'kepsek')
    <div class="space-y-6">
        <!-- Banner Kewenangan Role -->
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl flex items-center justify-between text-xs text-rose-900">
            <div class="flex items-center gap-3">
                <span class="p-2.5 bg-rose-600 text-white rounded-xl shadow-xs"><i class="bi bi-shield-check text-base"></i></span>
                <div>
                    <h2 class="font-extrabold text-sm text-rose-950">Manual Book: Kepala Sekolah (Super Admin)</h2>
                    <p class="text-[11px] text-rose-700 mt-0.5">Kewenangan Eksekutif: Monitoring agregat seluruh rombel, konsultasi pedagogis AI, verifikasi tunggal E-Kinerja GTK, pengesahan pelanggaran &amp; prestasi, investigasi pengaduan, log audit ISO 27001, serta Disaster Recovery Snapshot 3-2-1.</p>
                </div>
            </div>
            <span class="px-3 py-1 bg-rose-600 text-white font-black text-[10px] rounded-full uppercase tracking-wider hidden sm:inline-block">Peran Anda</span>
        </div>

        <!-- Modul 1.1: Dasbor Eksekutif & Monitoring Real-Time Kehadiran -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Dasbor Eksekutif Monitoring Kehadiran Siswa Realtime Rombel')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 font-extrabold text-xs flex items-center justify-center">1.1</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Dasbor Eksekutif &amp; Monitoring Real-Time Kehadiran</h3>
                        <p class="text-[11px] text-slate-500">Pemantauan strategis tingkat kehadiran 791 siswa di 28 rombel belajar secara langsung.</p>
                    </div>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-rose-700 hover:bg-rose-50 border border-rose-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Dasbor Eksekutif</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menyajikan ikhtisar makro kehadiran siswa harian, rasio ketepatan waktu sebelum jam 07:00 WIB, deteksi keterlambatan berjenjang (T-0 s/d T-3), serta tren kehadiran mingguan untuk pengambilan keputusan pimpinan.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Dasbor Eksekutif</strong> pada sidebar sebelah kiri.</li>
                        <li>Periksa 4 kartu metrik utama di bagian atas: <em>Hadir Tepat Waktu</em>, <em>Terlambat (T-1/T-2/T-3)</em>, <em>Izin &amp; Sakit</em>, dan <em>Persentase Kehadiran Total</em>.</li>
                        <li>Gunakan tabel <strong>Rekap Kehadiran 28 Rombel</strong> untuk mendeteksi kelas mana yang memiliki tingkat keterlambatan tertinggi hari ini.</li>
                        <li>Klik nama siswa pada daftar keterlambatan hari ini untuk melihat riwayat kehadiran individu dan nomor kontak wali murid.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 1.2: Analisis AI Kesiswaan & Copilot Pedagogis (Gemini AI) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Analisis AI Kesiswaan Gemini Copilot Pedagogis WhatsApp Surat Peringatan SP')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 font-extrabold text-xs flex items-center justify-center">1.2</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Analisis AI Kesiswaan &amp; Copilot Pedagogis (Gemini)</h3>
                        <p class="text-[11px] text-slate-500">Asisten cerdas berbasis AI untuk perumusan solusi pembinaan disiplin positif ramah anak.</p>
                    </div>
                </div>
                <a href="{{ route('ai.analytics.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-purple-700 hover:bg-purple-50 border border-purple-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Analisis AI</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menganalisis pola perilaku kehadiran siswa menggunakan Google Gemini AI guna menghasilkan rekomendasi pembinaan disiplin tanpa kekerasan, pembuatan draf pesan WhatsApp santun ke orang tua, serta penyusunan surat peringatan resmi.</p>
                </div>

                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Analisis AI Kesiswaan</strong> (`/ai-analytics`).</li>
                        <li>Sistem secara otomatis mengelompokkan siswa yang berulang kali terlambat pada kolom kiri <em>"Siswa Terlambat Hari Ini"</em>.</li>
                        <li>Ketik pertanyaan konsultasi pada kotak chat di bagian bawah (contoh: <em>"Bagaimana pendekatan restitusi untuk siswa kelas 6 yang sering terlambat karena membantu orang tua?"</em>) lalu klik <strong>Kirim</strong>.</li>
                        <li>Untuk mengirim pemberitahuan santun ke orang tua, klik tombol <strong>Buat WA</strong> di baris siswa; AI akan menyusun draf pesan ramah anak yang dapat langsung disalin ke WhatsApp.</li>
                        <li>Jika akumulasi pelanggaran telah memenuhi syarat, klik tombol <strong>Draf SP</strong> untuk menyusun surat peringatan terstruktur.</li>
                    </ol>
                </div>

                <!-- Panduan Isian Form Modul 1.2 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-purple-600"></i> Panduan Isian Form: Konsultasi &amp; Pengaturan AI
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Pertanyaan / Pesan Konsultasi</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Textarea</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Maks. 1000 karakter</td>
                                    <td class="p-2.5">Ketikkan konteks kendala siswa secara objektif. AI akan merespons dengan pendekatan disiplin positif Kemendikbudristek.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Gemini API Key (Opsional)</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Password / Text</code></td>
                                    <td class="p-2.5 text-slate-500 font-medium">Opsional (Gunakan bawaan .env)</td>
                                    <td class="p-2.5">Kunci API Gemini dari Google AI Studio. Jika dikosongkan, sistem memakai kunci global sekolah yang tersimpan aman di server.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Model AI</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-emerald-700 font-medium">Default: Gemini 2.5 Flash</td>
                                    <td class="p-2.5">Pilih model komputasi kecerdasan buatan. Model <em>Flash</em> disarankan untuk respons cepat &lt; 3 detik.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 1.3: Verifikasi Tunggal Jurnal E-Kinerja GTK (Foto Selfie WebRTC) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Verifikasi Approval E-Kinerja GTK Guru Pegawai Bukti Selfie WebRTC')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 font-extrabold text-xs flex items-center justify-center">1.3</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Verifikasi Tunggal Jurnal E-Kinerja Guru &amp; Pegawai</h3>
                        <p class="text-[11px] text-slate-500">Pusat pengesahan laporan kedinasan harian seluruh 40 GTK dengan inspeksi bukti foto selfie.</p>
                    </div>
                </div>
                <a href="{{ route('admin.performances.verification') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-indigo-700 hover:bg-indigo-50 border border-indigo-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Verifikasi Kinerja</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memastikan seluruh guru dan pegawai melaksanakan tugas pokok dan fungsi (tupoksi) dinas dengan bukti foto autentik dan durasi waktu kerja riil sebelum disahkan sebagai dokumen rekap kinerja bulanan.</p>
                </div>

                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Verifikasi Kinerja GTK</strong> (`/admin/performances/verification`).</li>
                        <li>Daftar usulan kinerja yang berstatus <em>"Menunggu Persetujuan"</em> akan ditampilkan secara urut waktu.</li>
                        <li>Klik thumbnail foto selfie untuk melihat foto beresolusi tinggi beserta metadata waktu pengambilan.</li>
                        <li>Periksa rincian: nama guru, kategori kegiatan (Mengajar, RPP, Piket, Diklat), durasi menit, dan uraian hasil.</li>
                        <li><strong>Pengesahan Individu:</strong> Klik tombol hijau <strong>Setujui</strong> jika kegiatan sesuai, atau tombol merah <strong>Tolak</strong> disertai catatan instruksi perbaikan.</li>
                        <li><strong>Pengesahan Massal (Bulk Approval):</strong> Centang kotak pilihan pada beberapa baris laporan, lalu tekan tombol <strong>Setujui Semua Terpilih</strong> di bagian atas tabel.</li>
                    </ol>
                </div>

                <!-- Panduan Isian Form Modul 1.3 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-indigo-600"></i> Panduan Isian Form: Penolakan / Catatan Revisi Kinerja
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Catatan Penolakan / Revisi</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Textarea</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib jika menolak, Min. 5 karakter</td>
                                    <td class="p-2.5">Tuliskan alasan penolakan secara jelas (contoh: <em>"Foto bukti tidak sesuai dengan uraian kegiatan RPP kelas 4"</em>). Guru akan menerima catatan ini pada dasbor mereka.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 1.4: Pengesahan Pelanggaran Disiplin Siswa & Ekspor Surat Peringatan (SP) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Pengesahan Pelanggaran Disiplin Siswa SP1 SP2 SP3 Poin Tatib')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 font-extrabold text-xs flex items-center justify-center">1.4</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Pengesahan Pelanggaran Disiplin Siswa &amp; Penerbitan SP</h3>
                        <p class="text-[11px] text-slate-500">Validasi pemotongan saldo poin disiplin (modal 100 poin) dan penerbitan Surat Peringatan resmi.</p>
                    </div>
                </div>
                <a href="{{ route('violations.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-amber-700 hover:bg-amber-50 border border-amber-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Pelanggaran Tatib</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menjamin asas keadilan hukum sekolah bahwa pemotongan poin disiplin hanya sah setelah divalidasi oleh Kepala Sekolah, sekaligus memfasilitasi pencetakan SP-1, SP-2, atau SP-3 berkop surat kedinasan resmi.</p>
                </div>

                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Pelanggaran Tatib</strong> (`/violations`). Gunakan filter status <em>"Menunggu Persetujuan"</em>.</li>
                        <li>Periksa berkas insiden yang dilaporkan guru/satpam: nama siswa, rombel, jenis pelanggaran, tanggal/waktu kejadian, dan foto barang bukti.</li>
                        <li>Klik tombol hijau <strong>Setujui</strong>. Sistem seketika memotong saldo poin anak (dari saldo awal 100 poin) dan mencatatkannya ke buku saku digital anak.</li>
                        <li>Jika siswa telah mencapai ambang batas pelanggaran tertentu, klik ikon <strong>Cetak SP (PDF)</strong> untuk mencetak surat panggilan/peringatan resmi bermeterai digital Kepala Sekolah.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 1.5: Apresiasi & Pengesahan Piagam Prestasi Siswa (Merits) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Apresiasi Prestasi Siswa Merits Bintang Karakter Piagam')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-extrabold text-xs flex items-center justify-center">1.5</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Apresiasi &amp; Pengesahan Piagam Prestasi Siswa (Merits)</h3>
                        <p class="text-[11px] text-slate-500">Pengesahan raihan prestasi akademik maupun non-akademik ke dalam portofolio digital anak.</p>
                    </div>
                </div>
                <a href="{{ route('merits.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-emerald-700 hover:bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Prestasi Siswa</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Mencatat rekam jejak keunggulan siswa SDN Kebonagung serta menambahkan bintang apresiasi karakter yang dapat dipantau langsung oleh orang tua di portal wali murid.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Prestasi Siswa</strong> (`/merits`).</li>
                        <li>Periksa usulan prestasi yang diinputkan guru: kategori (Juara Kelas, Seni, Olahraga, Keagamaan), tingkat kejuaraan (Kecamatan s/d Nasional), dan bukti foto sertifikat/piala.</li>
                        <li>Klik <strong>Setujui</strong> agar poin apresiasi resmi ditambahkan ke buku saku anak.</li>
                        <li>Gunakan tombol <strong>Ekspor Excel / PDF</strong> untuk menyusun laporan rekapitulasi prestasi siswa ke Dinas Pendidikan.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 1.6: Pusat Pengaduan Rahasia (Whistleblower & Anti-Bullying) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Pusat Pengaduan Rahasia Whistleblower Anti Bullying Aduan Sekolah')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 font-extrabold text-xs flex items-center justify-center">1.6</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Pusat Pengaduan Rahasia (Whistleblower &amp; Anti-Bullying)</h3>
                        <p class="text-[11px] text-slate-500">Kanal penanganan aspirasi dan laporan sensitif langsung dari orang tua murid secara privat.</p>
                    </div>
                </div>
                <a href="{{ route('admin.complaints.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-rose-700 hover:bg-rose-50 border border-rose-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Pusat Pengaduan</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menyediakan ruang investigasi tertutup bagi Kepala Sekolah untuk menangani laporan perundungan (*bullying*), fasilitas rusak, atau keluhan layanan tanpa diketahui oleh publik, menjaga kerahasiaan identitas pelapor.</p>
                </div>

                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Pengaduan Sekolah</strong> (`/admin/complaints`).</li>
                        <li>Laporan dengan tanda <span class="px-1.5 py-0.5 rounded bg-slate-200 text-slate-800 font-bold text-[10px]">Anonim</span> menandakan identitas orang tua disembunyikan untuk perlindungan psikologis anak.</li>
                        <li>Klik judul pengaduan untuk membaca kronologi lengkap dan membuka lampiran bukti foto.</li>
                        <li>Isi formulir <strong>Pembaruan Status &amp; Tanggapan Kepala Sekolah</strong>, pilih status terbaru, lalu klik <strong>Simpan Perubahan</strong>. Tanggapan ini akan diterima langsung oleh pengirim secara aman.</li>
                    </ol>
                </div>

                <!-- Panduan Isian Form Modul 1.6 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-rose-600"></i> Panduan Isian Form: Tindak Lanjut Pengaduan
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Status Penanganan</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib: Diproses / Selesai / Ditolak</td>
                                    <td class="p-2.5">Pilih tahapan tindak lanjut. Memilih <em>Selesai</em> akan menutup tiket pengaduan dengan resolusi tuntas.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Catatan Respon Kepala Sekolah</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Textarea</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Min. 10 karakter</td>
                                    <td class="p-2.5">Uraikan langkah nyata yang telah atau akan diambil sekolah (contoh: <em>"Pihak BK telah memanggil kedua siswa untuk mediasi tertutup"</em>).</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 1.7: Pengesahan Pendaftaran Ekstrakurikuler Tahap 2 (Final) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Ekstrakurikuler Pengesahan Pendaftaran Tahap 2 Final Admin Kepsek')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center">1.7</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Pengesahan Pendaftaran Ekstrakurikuler Tahap 2 (Final)</h3>
                        <p class="text-[11px] text-slate-500">Persetujuan akhir alokasi kuota dan keikutsertaan siswa dalam kegiatan ekstrakurikuler sekolah.</p>
                    </div>
                </div>
                <a href="{{ route('admin.extracurriculars.dashboard') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-blue-700 hover:bg-blue-50 border border-blue-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Dasbor Ekskul</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Setelah pengajuan siswa disetujui oleh Wali Kelas pada Tahap 1, Kepala Sekolah memberikan pengesahan final agar siswa resmi terdaftar dalam daftar presensi pembina ekstrakurikuler.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Dasbor Ekstrakurikuler</strong> (`/admin/extracurricular-dashboard`).</li>
                        <li>Periksa tabel usulan yang telah berstatus <em>"Disetujui Wali Kelas"</em>.</li>
                        <li>Klik tombol <strong>Setujui (Final)</strong> untuk menetapkan status siswa menjadi <em>Aktif</em> dalam rombel ekskul.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 1.8: Manajemen User & Hak Akses Sistem -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Manajemen User Akun Admin Operator Guru OrangTua Hak Akses Password')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 font-extrabold text-xs flex items-center justify-center">1.8</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Manajemen Pengguna &amp; Hak Akses Sistem</h3>
                        <p class="text-[11px] text-slate-500">Tata kelola kredensial akun pengguna, aktivasi/deaktivasi, dan reset kata sandi.</p>
                    </div>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-slate-700 hover:bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Manajemen User</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Mengatur kewenangan akun seluruh warga sekolah (Kepala Sekolah, Operator, Guru, Orang Tua) sesuai prinsip *Least Privilege* dan mengamankan sistem dari akses yang tidak sah.</p>
                </div>

                <!-- Panduan Isian Form Modul 1.8 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-slate-700"></i> Panduan Isian Form: Tambah / Edit Pengguna
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Nama Lengkap</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Maks. 255 karakter</td>
                                    <td class="p-2.5">Nama lengkap pengguna beserta gelar akademik kedinasan.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Username</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Unik, Huruf/Angka tanpa spasi</td>
                                    <td class="p-2.5">ID login pengguna (misal: NIP pegawai untuk guru, atau NISN untuk akun orang tua).</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Alamat Email</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Email</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Format email valid, Unik</td>
                                    <td class="p-2.5">Alamat email aktif untuk pengiriman notifikasi dan pemulihan akun.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Peran (Role)</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib: Admin / Operator / Guru / Ortu</td>
                                    <td class="p-2.5">Menentukan hak akses menu, izin baca/tulis data, serta isolasi informasi sistem.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Kata Sandi Baru</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Password</code></td>
                                    <td class="p-2.5 text-slate-600 font-medium">Min. 8 karakter (Wajib saat buat akun baru)</td>
                                    <td class="p-2.5">Kata sandi akun terenkripsi hash Bcrypt. Kosongkan jika tidak ingin mengubah password saat edit.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 1.9: Master Aturan Tata Tertib & Bobot Poin Pelanggaran -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Aturan Tata Tertib Disiplin Bobot Poin Pelanggaran Ringan Sedang Berat')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 font-extrabold text-xs flex items-center justify-center">1.9</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Master Aturan Tata Tertib &amp; Bobot Poin Pelanggaran</h3>
                        <p class="text-[11px] text-slate-500">Konfigurasi jenis pelanggaran tata tertib dan bobot pemotongan saldo poin.</p>
                    </div>
                </div>
                <a href="{{ route('admin.discipline-rules.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-slate-700 hover:bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Aturan Tatib</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menetapkan standar acuan kode etik kesiswaan UPTD SDN Kebonagung agar setiap insiden memiliki bobot konsekuensi pengurangan poin yang seragam dan transparan.</p>
                </div>

                <!-- Panduan Isian Form Modul 1.9 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-slate-700"></i> Panduan Isian Form: Tambah / Edit Aturan Tatib
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Kategori Pelanggaran</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib: Ringan / Sedang / Berat</td>
                                    <td class="p-2.5">Tingkat keparahan pelanggaran tata tertib sekolah.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Nama Pelanggaran / Deskripsi</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Maks. 255 karakter</td>
                                    <td class="p-2.5">Uraian ringkas perilaku melanggar (contoh: <em>"Meninggalkan kelas tanpa izin guru saat KBM"</em>).</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Bobot Pengurangan Poin</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Number</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Nilai integer 1 s/d 100</td>
                                    <td class="p-2.5">Jumlah poin yang akan otomatis terpotong dari saldo 100 poin buku saku siswa jika pelanggaran disahkan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 1.10: Jejak Audit ISO 27001 & Forensik Keamanan -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Jejak Audit ISO 27001 Log Forensik Keamanan IP Address')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 font-extrabold text-xs flex items-center justify-center">1.10</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Jejak Audit ISO 27001 &amp; Forensik Keamanan</h3>
                        <p class="text-[11px] text-slate-500">Pencatatan rekam jejak digital anti-penyangkalan (*non-repudiation*) seluruh aktivitas pengguna.</p>
                    </div>
                </div>
                <a href="{{ route('admin.logs.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-slate-700 hover:bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Log Aktivitas</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memenuhi klausul ISO/IEC 27001:2022 A.8.15 (*Logging*) untuk mencegah manipulasi data kehadiran atau nilai karakter dengan merekam alamat IP, User-Agent perangkat, stempel waktu presisi, dan payload aktivitas.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Log Aktivitas Sistem</strong> (`/admin/logs`).</li>
                        <li>Gunakan filter rentang tanggal atau ketikkan nama pengguna/alamat IP untuk investigasi forensik.</li>
                        <li>Klik baris log untuk memeriksa payload JSON perubahan data sebelum dan sesudah diedit.</li>
                        <li>Klik tombol <strong>Ekspor PDF / Excel</strong> untuk mencetak dokumen kepatuhan audit sistem informasi sekolah.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 1.11: Manajemen Snapshot Cadangan 3-2-1 & Disaster Recovery (ISO 27001) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Backup Recovery ISO 27001 Restore Snapshot Database Dump 3-2-1')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 font-extrabold text-xs flex items-center justify-center">1.11</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Manajemen Snapshot Cadangan 3-2-1 &amp; Disaster Recovery</h3>
                        <p class="text-[11px] text-slate-500">Perlindungan data terhadap ancaman kerusakan perangkat keras atau insiden siber sesuai ISO 27001 A.8.13.</p>
                    </div>
                </div>
                <a href="{{ route('admin.backups.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-purple-700 hover:bg-purple-50 border border-purple-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Backup &amp; Recovery</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menjamin kelangsungan operasional sekolah (*Business Continuity*) dengan menyediakan mekanisme pembuatan arsip dump MySQL terkompresi `.sql.gz` dengan hash SHA-256 serta pemulihan bencana (*Disaster Recovery Restore*) terkontrol.</p>
                </div>

                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Backup &amp; Recovery</strong> (`/admin/backups`).</li>
                        <li>Klik tombol <strong>Buat Snapshot Cadangan</strong>. Sistem akan mengekspor seluruh 26 tabel database secara instan dan mengompresinya.</li>
                        <li>Unduh berkas `.sql.gz` ke media eksternal terpisah (prinsip 3-2-1: 3 salinan data, 2 media berbeda, 1 lokasi terpisah di luar server).</li>
                        <li><strong>Prosedur Pemulihan Bencana (Restore):</strong> Jika data rusak, klik tombol <strong>Restore</strong> pada baris snapshot cadangan yang valid, masukkan kata kunci konfirmasi wajib, lalu konfirmasi. Sistem secara otomatis membuat snapshot pengaman sebelum mengeksekusi restore.</li>
                    </ol>
                </div>

                <!-- Panduan Isian Form Modul 1.11 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-purple-600"></i> Panduan Isian Form: Konfirmasi Pemulihan Bencana (Restore)
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Frasa Konfirmasi Pemulihan</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text</code></td>
                                    <td class="p-2.5 text-rose-700 font-bold">Harus persis: PULIHKAN-SEKARANG</td>
                                    <td class="p-2.5">Pengaman tingkat tinggi (*double-lock safety*) untuk memastikan database hanya dipulihkan secara sadar dan sengaja oleh Kepala Sekolah.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ========================================================================= --}}
    {{-- PERAN 2: OPERATOR SEKOLAH & TATA USAHA (TU)                               --}}
    {{-- ========================================================================= --}}
    @if($activeTab === 'operator')
    <div class="space-y-6">
        <!-- Banner Kewenangan Role -->
        <div class="p-4 bg-blue-50 border border-blue-200 rounded-2xl flex items-center justify-between text-xs text-blue-900">
            <div class="flex items-center gap-3">
                <span class="p-2.5 bg-blue-600 text-white rounded-xl shadow-xs"><i class="bi bi-gear-fill text-base"></i></span>
                <div>
                    <h2 class="font-extrabold text-sm text-blue-950">Manual Book: Operator Sekolah &amp; Tata Usaha (TU)</h2>
                    <p class="text-[11px] text-blue-700 mt-0.5">Kewenangan Teknis: Operasional Meja Scanner Gerbang 3-Mode, manajemen 791 Master Siswa Dapodik &amp; mutasi rombel, cetak Kartu Siswa Digital ISO CR-80, master GTK, relasi wali kelas 28 rombel, manajemen ekstrakurikuler &amp; sesi latihan, serta ekspor Berita Acara Presensi kedinasan.</p>
                </div>
            </div>
            <span class="px-3 py-1 bg-blue-600 text-white font-black text-[10px] rounded-full uppercase tracking-wider hidden sm:inline-block">Peran Anda</span>
        </div>

        <!-- Modul 2.1: Terminal Meja Scanner Gerbang 3-Mode -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Terminal Scanner Gerbang Barcode USB Kamera HP WebRTC Input Manual Gate Pass Pulang')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-extrabold text-xs flex items-center justify-center">2.1</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Terminal Meja Scanner Gerbang 3-Mode &amp; Pos Jaga</h3>
                        <p class="text-[11px] text-slate-500">Pencatatan presensi kilat latensi &lt; 50ms dilengkapi notifikasi status email otomatis ke orang tua.</p>
                    </div>
                </div>
                <a href="{{ route('scanner.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-emerald-700 hover:bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Scanner Gerbang</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memproses kedatangan dan kepulangan 791 siswa di pintu gerbang sekolah secara akurat menggunakan 3 metode fleksibel, serta memicu pengiriman notifikasi email realtime kepada wali murid tanpa jeda.</p>
                </div>

                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian 3 Metode:</span>
                    <ul class="list-disc list-inside space-y-2 pl-1 text-slate-700">
                        <li><strong>Metode 1 (Barcode Gun Laser USB - Kecepatan Turbo):</strong>
                            <p class="pl-4 text-slate-600">Pilih tab <strong>Barcode USB</strong>. Pastikan kursor aktif pada kotak input pemindai. Arahkan laser barcode scanner ke barcode kartu siswa. Sistem langsung mencatat waktu hadir seketika tanpa menekan tombol mouse, audio chime berbunyi, dan status email terkirim muncul di layar.</p>
                        </li>
                        <li><strong>Metode 2 (Kamera HP / Webcam WebRTC - Tanpa Alat Tambahan):</strong>
                            <p class="pl-4 text-slate-600">Pilih tab <strong>Kamera HP</strong>, lalu klik tombol merah <strong>Buka Kamera</strong>. Arahkan barcode kartu siswa ke dalam bingkai target berwarna merah. Sistem mendeteksi barcode secara optik pada 25 FPS turbo scan.</p>
                        </li>
                        <li><strong>Metode 3 (Input Manual - Siswa Lupa Bawa Kartu):</strong>
                            <p class="pl-4 text-slate-600">Pilih tab <strong>Input Manual</strong>. Ketik minimal 2 huruf nama siswa atau nomor NISN pada kotak pencarian. Klik nama siswa yang sesuai dari daftar pencarian instan.</p>
                        </li>
                        <li><strong>Mode Gate Pass (Izin Keluar Kampus):</strong>
                            <p class="pl-4 text-slate-600">Sebelum memindai kartu siswa yang hendak keluar (misal dijemput keluarga karena sakit), aktifkan tombol sakelar <strong>Mode Gate Pass</strong>.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Modul 2.2: Master Data Siswa & Mutasi Rombel (791 Siswa) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Master Data Siswa Mutasi Rombel Dapodik Wali Murid NISN Email')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center">2.2</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Master Data Siswa &amp; Mutasi Rombel (791 Siswa)</h3>
                        <p class="text-[11px] text-slate-500">Pengelolaan biodata kesiswaan, integrasi Dapodik, mutasi rombel, dan kontak email wali murid.</p>
                    </div>
                </div>
                <a href="{{ route('operator.students.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-blue-700 hover:bg-blue-50 border border-blue-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Master Siswa</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memelihara keakuratan data pokok 791 peserta didik, pemindahan rombel kelas (1A-1D s/d 6A-6D), dan pengelolaan email wali murid sebagai prasyarat notifikasi presensi otomatis.</p>
                </div>

                <!-- Panduan Isian Form Modul 2.2 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-blue-600"></i> Panduan Isian Form: Tambah / Edit Data Siswa
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">NISN</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text (Numerik)</code></td>
                                    <td class="p-2.5 text-rose-700 font-bold">Wajib, Tepat 10 Digit Angka, Unik</td>
                                    <td class="p-2.5">Nomor Induk Siswa Nasional Dapodik. Digunakan sebagai barcode kartu dan username portal orang tua.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">NIS</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Unik di sekolah</td>
                                    <td class="p-2.5">Nomor Induk Siswa lokal UPTD SDN Kebonagung.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Nama Lengkap Siswa</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Maks. 255 karakter</td>
                                    <td class="p-2.5">Nama lengkap sesuai akta kelahiran / ijazah TK (gunakan huruf kapital rapi).</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Jenis Kelamin</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Radio Button / Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib: Laki-laki / Perempuan</td>
                                    <td class="p-2.5">Pilih jenis kelamin siswa untuk agregasi statistik rombel.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Rombel / Kelas</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib: Pilihan 28 Rombel Aktif</td>
                                    <td class="p-2.5">Pilih kelas siswa (contoh: <em>Kelas 1A, Kelas 6D</em>). Menentukan guru wali kelas pembina.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Nama Orang Tua / Wali</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Maks. 255 karakter</td>
                                    <td class="p-2.5">Nama ayah, ibu, atau wali yang bertanggung jawab atas peserta didik.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Nomor WhatsApp Wali</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text (Telepon)</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Format: 08... atau 628...</td>
                                    <td class="p-2.5">Nomor telepon aktif untuk komunikasi darurat dan integrasi pesan AI.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Email Notifikasi Presensi</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Email</code></td>
                                    <td class="p-2.5 text-blue-700 font-bold">Wajib diisi, Format email valid</td>
                                    <td class="p-2.5">Alamat email tujuan pengiriman notifikasi kehadiran anak secara real-time saat scan gerbang.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Status Kesiswaan</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-emerald-700 font-medium">Default: Aktif Belajar</td>
                                    <td class="p-2.5">Pilihan: <em>Aktif Belajar</em>, <em>Mutasi Keluar</em>, atau <em>Lulus</em>.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Pas Foto Siswa Resmi</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">File Upload</code></td>
                                    <td class="p-2.5 text-slate-500 font-medium">Opsional, JPG/PNG, Maks. 2 MB</td>
                                    <td class="p-2.5">Foto resmi berseragam sekolah untuk dicetak pada Kartu Pelajar Digital ISO CR-80.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 2.3: Generator & Cetak Kartu Siswa Digital ISO CR-80 -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Cetak Kartu Siswa Digital ISO CR-80 Barcode QR Code')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 font-extrabold text-xs flex items-center justify-center">2.3</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Generator &amp; Cetak Kartu Siswa Digital Standar ISO CR-80</h3>
                        <p class="text-[11px] text-slate-500">Pencetakan kartu fisik ukuran 85.60 x 53.98 mm berteknologi Barcode 1D Code-128 &amp; QR Code.</p>
                    </div>
                </div>
                <a href="{{ route('cards.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-rose-700 hover:bg-rose-50 border border-rose-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Cetak Kartu</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Membuat kartu identitas resmi peserta didik yang kompatibel dengan pemindai laser USB dan kamera WebRTC, siap laminating dengan grid presisi 4 kartu per lembar A4.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Cetak Kartu Siswa</strong> (`/operator/cards`).</li>
                        <li><strong>Cetak Massal Satu Kelas:</strong> Pilih filter rombel (contoh: <em>Kelas 1A</em>), lalu klik tombol biru <strong>Cetak Massal (Bulk Print)</strong>. Sistem langsung menyusun format cetak 4 kartu per halaman A4.</li>
                        <li><strong>Cetak Perorangan:</strong> Cari nama siswa, lalu klik ikon <strong>Cetak Kartu</strong> di baris siswa tersebut.</li>
                        <li>Gunakan kertas foto tebal / PVC inkjet paper, setel skala cetak di browser ke <em>100% (Actual Size)</em>, lalu cetak.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 2.4: Rekapitulasi Presensi & Ekspor Laporan Kedinasan -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Rekap Presensi Laporan Kedinasan PDF Excel Berita Acara')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center">2.4</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Rekapitulasi Presensi Harian &amp; Ekspor Laporan Kedinasan</h3>
                        <p class="text-[11px] text-slate-500">Penyusunan Berita Acara Presensi resmi berkop surat UPTD SDN Kebonagung format PDF dan Excel.</p>
                    </div>
                </div>
                <a href="{{ route('attendances.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-blue-700 hover:bg-blue-50 border border-blue-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Rekap Presensi</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menghasilkan rekapitulasi absensi harian/bulanan untuk pelaporan rutin ke Pengawas Pembina dan Dinas Pendidikan Kota Pasuruan.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Rekap Presensi Siswa</strong> (`/operator/attendances`).</li>
                        <li>Tentukan filter tanggal, filter rombel, dan status kehadiran yang ingin dicetak.</li>
                        <li>Klik tombol merah <strong>Unduh PDF</strong> untuk laporan resmi bertanda tangan Kepala Sekolah, atau tombol hijau <strong>Unduh Excel</strong> untuk pengolahan spreadsheet data.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 2.5: Master Data GTK & Kategori Kegiatan Kinerja -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Master GTK Guru Pegawai Tenaga Kependidikan Kategori Kinerja')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center">2.5</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Master Data GTK &amp; Kategori Kegiatan Kedinasan</h3>
                        <p class="text-[11px] text-slate-500">Pendataan 40+ guru dan pegawai serta konfigurasi kategori laporan tupoksi E-Kinerja.</p>
                    </div>
                </div>
                <a href="{{ route('gtk.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-blue-700 hover:bg-blue-50 border border-blue-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Data GTK</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memelihara data kepegawaian (NIP/NUPTK, golongan, jabatan) dan merumuskan daftar kegiatan kinerja kedinasan yang dapat dilaporkan guru.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Fitur yang Tersedia:</span>
                    <ul class="list-disc list-inside space-y-1 pl-1 text-slate-700">
                        <li><strong>Tambah / Edit Pegawai:</strong> Pendaftaran GTK baru lengkap dengan penugasan jabatan dinas.</li>
                        <li><strong>Reset Password GTK:</strong> Bantuan jika guru lupa kata sandi akun portal.</li>
                        <li><strong>Kategori Kinerja (`/operator/performance-categories`):</strong> Tambah kategori kegiatan dinas (RPP, Mengajar, Ekskul, Piket).</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Modul 2.6: Master 28 Rombel & Penetapan Wali Kelas -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Master Rombel Kelas 28 Rombel Wali Kelas Relasi')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center">2.6</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Master 28 Rombel &amp; Penetapan Guru Wali Kelas</h3>
                        <p class="text-[11px] text-slate-500">Struktur organisasi kelas dan relasi penugasan wali kelas untuk pembinaan siswa.</p>
                    </div>
                </div>
                <a href="{{ route('classrooms.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-blue-700 hover:bg-blue-50 border border-blue-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Master Rombel</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menghubungkan akun Guru dengan rombel yang dibinanya sehingga guru tersebut secara otomatis dapat memverifikasi permohonan izin siswa dan usulan ekstrakurikuler kelasnya.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Master Kelas &amp; Wali Kelas</strong> (`/operator/classrooms`).</li>
                        <li>Klik <strong>Edit</strong> pada rombel yang ingin diperbarui.</li>
                        <li>Pilih nama guru dari dropdown <strong>Guru Wali Kelas</strong>, lalu klik <strong>Simpan Perubahan</strong>.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 2.7: Manajemen Ekstrakurikuler, Sesi & Presensi Latihan -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Ekstrakurikuler Sesi Latihan Presensi Sheet Barcode Blank Sheet')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center">2.7</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Manajemen Ekstrakurikuler, Sesi Latihan &amp; Presensi</h3>
                        <p class="text-[11px] text-slate-500">Pengelolaan jadwal kegiatan, pembuatan sesi latihan mingguan, dan pencatatan presensi peserta.</p>
                    </div>
                </div>
                <a href="{{ route('extracurriculars.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-blue-700 hover:bg-blue-50 border border-blue-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Ekstrakurikuler</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menyusun jadwal kegiatan bakat minat siswa (Pramuka, Drumband, Tari, Futsal, dll) serta memfasilitasi presensi berbasis barcode scan maupun lembar presensi manual.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Fitur Operasional Khusus:</span>
                    <ul class="list-disc list-inside space-y-1.5 pl-1 text-slate-700">
                        <li><strong>Buat Sesi Latihan Baru:</strong> Tentukan tanggal dan jam latihan berkala.</li>
                        <li><strong>Presensi Barcode Scan:</strong> Pembina dapat langsung memindai kartu siswa saat latihan.</li>
                        <li><strong>Cetak Lembar Presensi Kosong (*Blank Sheet* PDF):</strong> Cetak lembar presensi fisik jika latihan diadakan di luar kampus sekolah.</li>
                        <li><strong>Unggah Lembar Presensi (*Sheet Upload*):</strong> Unggah foto lembar tanda tangan presensi untuk arsip digital.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ========================================================================= --}}
    {{-- PERAN 3: DEWAN GURU & WALI KELAS                                          --}}
    {{-- ========================================================================= --}}
    @if($activeTab === 'guru')
    <div class="space-y-6">
        <!-- Banner Kewenangan Role -->
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-between text-xs text-emerald-900">
            <div class="flex items-center gap-3">
                <span class="p-2.5 bg-emerald-600 text-white rounded-xl shadow-xs"><i class="bi bi-person-video3 text-base"></i></span>
                <div>
                    <h2 class="font-extrabold text-sm text-emerald-950">Manual Book: Dewan Guru &amp; Wali Kelas</h2>
                    <p class="text-[11px] text-emerald-700 mt-0.5">Kewenangan Pendidik: Dasbor monitoring rombel asuhan, pelaporan jurnal E-Kinerja harian via Kamera Selfie WebRTC, verifikasi izin/sakit murid kelas, seleksi usulan ekstrakurikuler tahap 1, pencatatan pelanggaran disiplin &amp; prestasi siswa, penerbitan Gate Pass izin keluar, serta rekapitulasi kehadiran bulanan kelas binaan.</p>
                </div>
            </div>
            <span class="px-3 py-1 bg-emerald-600 text-white font-black text-[10px] rounded-full uppercase tracking-wider hidden sm:inline-block">Peran Anda</span>
        </div>

        <!-- Modul 3.1: Dasbor Guru & Monitoring Harian Rombel Binaan -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Dasbor Guru Rombel Binaan Monitoring Kehadiran Kelas WhatsApp')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-extrabold text-xs flex items-center justify-center">3.1</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Dasbor Guru &amp; Monitoring Harian Rombel Binaan</h3>
                        <p class="text-[11px] text-slate-500">Pusat kendali kehadiran siswa rombel yang diampu secara seketika (*real-time*).</p>
                    </div>
                </div>
                <a href="{{ route('guru.dashboard') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-emerald-700 hover:bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Dasbor Guru</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memudahkan Wali Kelas mengetahui murid mana yang sudah hadir di sekolah, siapa yang terlambat, dan siapa yang belum tiba saat jam masuk kelas dimulai (pukul 07:00 WIB).</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Dasbor Guru</strong> (`/guru/dashboard`).</li>
                        <li>Periksa daftar <strong>Siswa Belum Hadir</strong> pada panel sebelah kanan.</li>
                        <li>Klik ikon hijau <strong>WhatsApp Wali</strong> untuk menghubungi orang tua murid secara langsung guna menanyakan kabar ananda.</li>
                        <li>Unduh presensi harian rombel kelas menggunakan tombol <strong>Ekspor PDF / Excel</strong>.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 3.2: Pelaporan Jurnal E-Kinerja GTK (Foto Selfie WebRTC) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Jurnal E-Kinerja Guru Selfie Kamera WebRTC Harian Tupoksi')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 font-extrabold text-xs flex items-center justify-center">3.2</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Pelaporan Jurnal E-Kinerja GTK (Foto Selfie WebRTC)</h3>
                        <p class="text-[11px] text-slate-500">Pencatatan aktivitas kedinasan harian guru secara transparan dan terverifikasi.</p>
                    </div>
                </div>
                <a href="{{ route('performances.create') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-rose-700 hover:bg-rose-50 border border-rose-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>+ Lapor Kinerja Baru</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Mendokumentasikan aktivitas pelaksanaan tugas pembelajaran, pembinaan karakter, atau administrasi dinas yang dilengkapi foto bukti selfie langsung di tempat untuk diverifikasi Kepala Sekolah.</p>
                </div>

                <!-- Panduan Isian Form Modul 3.2 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-rose-600"></i> Panduan Isian Form: Lapor Aktivitas E-Kinerja
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Tanggal Pelaksanaan</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Date</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Format YYYY-MM-DD</td>
                                    <td class="p-2.5">Tanggal hari kerja aktivitas dinas dilakukan (default terisi hari ini).</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Kategori Kegiatan Dinas</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib dipilih dari master kategori</td>
                                    <td class="p-2.5">Pilih jenis tupoksi: <em>Mengajar di Kelas, Penyusunan Modul Ajar/RPP, Pembinaan Ekskul, Piket Sekolah, KKG/Diklat</em>.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Jam Mulai &amp; Jam Selesai</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Time (Jam)</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Format HH:MM</td>
                                    <td class="p-2.5">Waktu rentang kerja. Sistem menghitung durasi waktu secara otomatis dalam satuan menit.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Judul Kegiatan Ringkas</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Maks. 255 karakter</td>
                                    <td class="p-2.5">Inti kegiatan (contoh: <em>"Tatap Muka Pembelajaran IPAS Kelas 4 Rombel B"</em>).</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Deskripsi &amp; Capaian Hasil</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Textarea</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Min. 15 karakter</td>
                                    <td class="p-2.5">Rincian materi yang diajarkan, metode pembelajaran, dan capaian pemahaman siswa.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Bukti Foto Selfie WebRTC</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Webcam / Upload File</code></td>
                                    <td class="p-2.5 text-emerald-700 font-bold">Wajib Bukti Foto (Maks. 3 MB)</td>
                                    <td class="p-2.5">Klik tombol <strong>Buka Kamera Selfie</strong> untuk mengambil foto langsung di lokasi dinas, atau unggah foto dari memori perangkat.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 3.3: Verifikasi Permohonan Izin / Sakit Murid Rombel Binaan -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Verifikasi Izin Sakit Murid Rombel Wali Kelas Surat Dokter')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 font-extrabold text-xs flex items-center justify-center">3.3</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Verifikasi Permohonan Izin / Sakit Murid Kelas</h3>
                        <p class="text-[11px] text-slate-500">Persetujuan surat permohonan ketidakhadiran online yang diajukan orang tua murid.</p>
                    </div>
                </div>
                <a href="{{ route('guru.permissions.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-purple-700 hover:bg-purple-50 border border-purple-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Verifikasi Izin</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Mencegah siswa tercatat alpa tanpa keterangan dengan memberikan kewenangan kepada Wali Kelas untuk memvalidasi alasan sakit (surat dokter) atau izin keluarga yang sah.</p>
                </div>

                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Verifikasi Izin Siswa</strong> (`/guru/pengajuan-izin`).</li>
                        <li>Daftar pengajuan dari orang tua murid rombel Anda akan ditampilkan dengan status <em>"Menunggu Persetujuan"</em>.</li>
                        <li>Periksa rentang tanggal izin, alasan tertulis, dan klik foto lampiran surat dokter/surat orang tua.</li>
                        <li>Klik tombol <strong>Setujui</strong>. Status presensi siswa pada tanggal bersangkutan otomatis menjadi <em>Sakit (S)</em> atau <em>Izin (I)</em> di seluruh sistem sekolah.</li>
                        <li>Jika surat tidak valid, klik tombol <strong>Tolak</strong> disertai catatan alasan kepada wali murid.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 3.4: Verifikasi Pendaftaran Ekstrakurikuler Siswa (Tahap 1) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Verifikasi Usulan Pendaftaran Ekstrakurikuler Siswa Tahap 1 Wali Kelas')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center">3.4</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Verifikasi Usulan Pendaftaran Ekstrakurikuler Siswa (Tahap 1)</h3>
                        <p class="text-[11px] text-slate-500">Penyaringan awal minat bakat siswa asuh sebelum diteruskan ke Kepala Sekolah.</p>
                    </div>
                </div>
                <a href="{{ route('guru.extracurriculars.index') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-blue-700 hover:bg-blue-50 border border-blue-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Ekstrakurikuler Kelas</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Wali Kelas memastikan cabang ekstrakurikuler yang dipilih siswa sesuai dengan kondisi fisik anak dan tidak mengganggu jadwal pembelajaran wajib siswa.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Ekstrakurikuler Kelas</strong> (`/guru/ekstrakurikuler`).</li>
                        <li>Periksa daftar murid asuh yang mengajukan pendaftaran ekstrakurikuler.</li>
                        <li>Klik <strong>Setujui (Rekomendasi)</strong> untuk meneruskan berkas ke meja persetujuan Kepala Sekolah.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Modul 3.5: Pencatatan Pelanggaran Kedisiplinan & Prestasi Siswa -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Pencatatan Pelanggaran Disiplin Prestasi Siswa Merits Tatib Poin')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 font-extrabold text-xs flex items-center justify-center">3.5</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Pencatatan Pelanggaran Disiplin &amp; Prestasi Siswa</h3>
                        <p class="text-[11px] text-slate-500">Pencatatan rekam jejak perilaku dan piagam keunggulan siswa untuk buku saku digital.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('violations.create') }}" class="btn-secondary px-3 py-1.5 text-xs text-rose-700 hover:bg-rose-50 border border-rose-200 rounded-xl transition">
                        <span>+ Lapor Pelanggaran</span>
                    </a>
                    <a href="{{ route('merits.create') }}" class="btn-secondary px-3 py-1.5 text-xs text-emerald-700 hover:bg-emerald-50 border border-emerald-200 rounded-xl transition">
                        <span>+ Catat Prestasi</span>
                    </a>
                </div>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Mencatat secara seimbang aspek pembinaan karakter: mengedukasi siswa yang melanggar aturan tata tertib sekaligus mengapresiasi siswa yang meraih prestasi atau menunjukkan akhlak mulia.</p>
                </div>

                <!-- Panduan Isian Form Modul 3.5 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-amber-600"></i> Panduan Isian Form: Catat Pelanggaran / Prestasi Siswa
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Nama Siswa</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown / Autocomplete</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib dipilih</td>
                                    <td class="p-2.5">Pilih siswa yang melakukan pelanggaran atau yang meraih prestasi.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Aturan / Kategori</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib dipilih</td>
                                    <td class="p-2.5">Pilih jenis aturan pelanggaran (poin terisi otomatis) atau kategori prestasi (Akademik, Seni, Olahraga, Karakter).</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Kronologi / Uraian Capaian</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Textarea</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Min. 10 karakter</td>
                                    <td class="p-2.5">Tuliskan kronologi fakta kejadian atau rincian kejuaraan yang diraih siswa secara objektif.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Foto Bukti / Piagam</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">File Upload</code></td>
                                    <td class="p-2.5 text-slate-500 font-medium">Opsional, JPG/PNG/PDF, Maks. 2 MB</td>
                                    <td class="p-2.5">Foto barang bukti atau foto sertifikat piagam kejuaraan siswa.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 3.6: Rekapitulasi Kehadiran Bulanan Siswa Rombel Binaan -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Rekap Kehadiran Bulanan Wali Kelas Excel PDF')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-extrabold text-xs flex items-center justify-center">3.6</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Rekapitulasi Kehadiran Bulanan Siswa Rombel Binaan</h3>
                        <p class="text-[11px] text-slate-500">Ekspor rekapitulasi presensi bulanan kelas untuk pengisian raport dan arsip wali kelas.</p>
                    </div>
                </div>
                <a href="{{ route('guru.attendance.rekap') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-emerald-700 hover:bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Rekap Bulanan</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menghitung persentase kehadiran bulanan, total hari sakit (S), izin (I), alpa (A), dan keterlambatan (T) untuk pengisian buku laporan hasil belajar (Raport Kurikulum Merdeka).</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah Pengoperasian:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Rekap Kehadiran</strong> (`/guru/rekap-kehadiran`).</li>
                        <li>Pilih bulan dan tahun yang ingin diekspor.</li>
                        <li>Klik tombol <strong>Unduh PDF</strong> untuk format cetak resmi bertanda tangan Wali Kelas, atau tombol <strong>Unduh Excel</strong> untuk integrasi nilai raport.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ========================================================================= --}}
    {{-- PERAN 4: ORANG TUA / WALI MURID                                           --}}
    {{-- ========================================================================= --}}
    @if($activeTab === 'ortu')
    <div class="space-y-6">
        <!-- Banner Kewenangan Role -->
        <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl flex items-center justify-between text-xs text-amber-900">
            <div class="flex items-center gap-3">
                <span class="p-2.5 bg-amber-600 text-white rounded-xl shadow-xs"><i class="bi bi-people-fill text-base"></i></span>
                <div>
                    <h2 class="font-extrabold text-sm text-amber-950">Manual Book: Orang Tua / Wali Murid</h2>
                    <p class="text-[11px] text-amber-700 mt-0.5">Kewenangan Wali: Kepastian jam kedatangan anak di gerbang sekolah (real-time) &amp; notifikasi email otomatis, hak pembaruan pas foto resmi anak mandiri (UU PDP No. 27/2022), pengajuan izin/sakit online (unggah surat dokter), pemantauan saldo buku saku disiplin &amp; piagam prestasi, pendaftaran ekstrakurikuler mandiri, serta saluran aduan rahasia (anti-bullying) langsung ke Kepala Sekolah.</p>
                </div>
            </div>
            <span class="px-3 py-1 bg-amber-600 text-white font-black text-[10px] rounded-full uppercase tracking-wider hidden sm:inline-block">Peran Anda</span>
        </div>

        <!-- Modul 4.1: Dasbor Pemantauan Gerbang & Presensi Real-Time Ananda -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Dasbor Ortu Presensi Realtime Jam Gerbang Saldo Poin Email Notifikasi')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-extrabold text-xs flex items-center justify-center">4.1</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Dasbor Kepastian Kedatangan Anak di Sekolah (Real-Time)</h3>
                        <p class="text-[11px] text-slate-500">Kepastian ketibaan ananda di pos gerbang sekolah dengan stempel waktu presisi.</p>
                    </div>
                </div>
                <a href="{{ route('ortu.dashboard') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-emerald-700 hover:bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Dasbor Anak</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memberikan ketenangan pikiran bagi orang tua bahwa putra-putrinya telah sampai di lingkungan SDN Kebonagung dengan selamat, tepat waktu, dan tercatat resmi di pos gerbang sekolah.</p>
                </div>

                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Informasi yang Ditampilkan di Dasbor Anda:</span>
                    <ul class="list-disc list-inside space-y-1.5 pl-1 text-slate-700">
                        <li><strong>Status Hari Ini:</strong> Menampilkan badge status: <em>Hadir Tepat Waktu</em>, <em>Terlambat (+menit)</em>, <em>Sakit</em>, <em>Izin</em>, atau <em>Belum Hadir</em>.</li>
                        <li><strong>Waktu Scan Gerbang Presisi:</strong> Jam riil saat kartu ananda dipindai oleh petugas gerbang (contoh: <code class="px-1.5 py-0.5 bg-slate-100 rounded text-slate-800 font-bold">06:45:12 WIB</code>).</li>
                        <li><strong>Notifikasi Email Otomatis:</strong> Setiap ananda berhasil memindai kartu presensi di gerbang sekolah (baik jam masuk maupun pulang), sistem secara otomatis mengirimkan email bukti kehadiran resmi ke kotak masuk email orang tua.</li>
                        <li><strong>Buku Saku Karakter:</strong> Saldo Poin Disiplin (modal awal 100 poin) dan total Bintang Prestasi yang diraih anak.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Modul 4.2: Pembaruan Pas Foto Anak Mandiri (UU PDP No. 27/2022) -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Update Foto Profil Anak Pas Foto Kartu Pelajar UU PDP')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center">4.2</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Pembaruan Pas Foto Resmi Anak Mandiri (Kepatuhan UU PDP)</h3>
                        <p class="text-[11px] text-slate-500">Hak kendali orang tua untuk memperbarui pas foto anak di kartu pelajar digital.</p>
                    </div>
                </div>
                <a href="{{ route('ortu.child.profile') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-blue-700 hover:bg-blue-50 border border-blue-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Buka Profil Anak</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Sesuai amanat Undang-Undang Perlindungan Data Pribadi (UU PDP No. 27/2022), orang tua memiliki wewenang penuh memperbarui foto anak jika foto lama sudah usang tanpa perlu mengantre ke ruang tata usaha sekolah.</p>
                </div>

                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Langkah-Langkah Pembaruan Foto:</span>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 text-slate-700">
                        <li>Buka menu <strong>Biodata &amp; Profil Anak</strong> (`/ortu/profil-anak`).</li>
                        <li>Arahkan kursor atau sentuh foto profil ananda, lalu klik ikon <strong>Kamera</strong>.</li>
                        <li>Pilih berkas foto berseragam rapi dengan latar belakang polos dari galeri HP atau komputer.</li>
                        <li>Klik <strong>Simpan Pas Foto</strong>. Kartu pelajar digital dan tampilan di meja pemindai gerbang akan langsung terbarukan.</li>
                    </ol>
                </div>

                <!-- Panduan Isian Form Modul 4.2 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-blue-600"></i> Ketentuan Unggah Pas Foto Anak
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Parameter</th>
                                    <th class="p-2.5 font-bold">Ketentuan Sistem</th>
                                    <th class="p-2.5 font-bold">Petunjuk &amp; Anjuran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Format Berkas</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">JPG / JPEG / PNG / WEBP</code></td>
                                    <td class="p-2.5">Gunakan format gambar standar yang tidak rusak.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Ukuran Maksimal</td>
                                    <td class="p-2.5 text-rose-700 font-bold">Maksimal 2 Megabyte (2 MB)</td>
                                    <td class="p-2.5">Jika ukuran foto dari kamera HP terlalu besar, kecilkan resolusi terlebih dahulu.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Kerapian &amp; Pakaian</td>
                                    <td class="p-2.5 text-slate-700 font-medium">Seragam Sekolah Resmi SDN Kebonagung</td>
                                    <td class="p-2.5">Wajah menghadap lurus ke depan, berpakaian seragam sekolah bersih dan rapi.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 4.3: Formulir Pengajuan Izin / Sakit Mandiri Online -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Pengajuan Izin Sakit Online Lampiran Surat Dokter Wali Murid')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 font-extrabold text-xs flex items-center justify-center">4.3</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Formulir Pengajuan Izin &amp; Sakit Online Praktis</h3>
                        <p class="text-[11px] text-slate-500">Pemberitahuan ketidakhadiran resmi tanpa perlu menitipkan surat kertas fisik ke sekolah.</p>
                    </div>
                </div>
                <a href="{{ route('ortu.permissions.create') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-purple-700 hover:bg-purple-50 border border-purple-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>+ Ajukan Izin Baru</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memudahkan orang tua memberitahukan ketidakhadiran ananda saat sakit atau ada keperluan keluarga mendesak langsung ke HP Wali Kelas secara cepat dan sah.</p>
                </div>

                <!-- Panduan Isian Form Modul 4.3 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-purple-600"></i> Panduan Isian Form: Permohonan Izin / Sakit
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Kategori Izin</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-bold">Wajib: Sakit / Izin Urusan Keluarga</td>
                                    <td class="p-2.5">Pilih <em>Sakit</em> jika anak sakit, atau pilih <em>Izin Urusan Keluarga</em> jika ada hajatan/keperluan penting.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Tanggal Mulai Izin</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Date</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Format YYYY-MM-DD</td>
                                    <td class="p-2.5">Hari pertama anak tidak dapat masuk mengikuti pembelajaran.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Tanggal Selesai Izin</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Date</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib, Harus sama atau setelah tanggal mulai</td>
                                    <td class="p-2.5">Hari terakhir anak izin. Jika hanya izin 1 hari, samakan dengan tanggal mulai.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Alasan Ketidakhadiran</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Textarea</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Min. 10 karakter</td>
                                    <td class="p-2.5">Uraikan gejala penyakit ananda (contoh: <em>"Demam tinggi dan flu sejak semalam, istirahat dokter"</em>) atau alasan keluarga yang jelas.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Foto Surat Dokter / Surat Izin</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">File Upload</code></td>
                                    <td class="p-2.5 text-rose-700 font-bold">Wajib Lampiran, JPG/PNG/PDF, Maks. 3 MB</td>
                                    <td class="p-2.5">Unggah foto surat keterangan sakit dari dokter/puskesmas atau foto surat izin tulisan tangan bertanda tangan orang tua.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 4.4: Buku Saku Pelanggaran & Portofolio Prestasi Anak -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Buku Saku Pelanggaran Disiplin Prestasi Portofolio Poin Anak')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 font-extrabold text-xs flex items-center justify-center">4.4</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Buku Saku Pelanggaran &amp; Portofolio Prestasi Anak</h3>
                        <p class="text-[11px] text-slate-500">Transparansi penuh rekam jejak kedisiplinan dan piagam kebanggaan putra-putri Anda.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('ortu.child.violations') }}" class="btn-secondary px-3 py-1.5 text-xs text-amber-700 hover:bg-amber-50 border border-amber-200 rounded-xl transition">
                        <span>Buku Pelanggaran</span>
                    </a>
                    <a href="{{ route('ortu.child.merits') }}" class="btn-secondary px-3 py-1.5 text-xs text-emerald-700 hover:bg-emerald-50 border border-emerald-200 rounded-xl transition">
                        <span>Buku Prestasi</span>
                    </a>
                </div>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memberikan informasi yang transparan mengenai perilaku siswa di sekolah. Jika ananda melanggar tata tertib, orang tua dapat membimbing di rumah sebelum diterbitkan surat peringatan; begitu pun jika anak berprestasi, orang tua dapat memberikan apresiasi.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Jaminan Keamanan Privasi (Zero-IDOR):</span>
                    <p class="text-slate-600">Sistem STAR-KIDS menerapkan enkripsi dan pembatasan ketat di mana orang tua hanya dapat melihat catatan milik putra-putri kandungnya sendiri. Catatan siswa lain tidak dapat diakses demi menjaga privasi dan kehormatan keluarga.</p>
                </div>
            </div>
        </div>

        <!-- Modul 4.5: Pendaftaran Program Ekstrakurikuler Mandiri -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Pendaftaran Ekstrakurikuler Mandiri Pramuka Tari Futsal')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center">4.5</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Pendaftaran Program Ekstrakurikuler Mandiri</h3>
                        <p class="text-[11px] text-slate-500">Mendaftarkan ananda ke cabang ekstrakurikuler pilihan dan memantau status persetujuannya.</p>
                    </div>
                </div>
                <a href="{{ route('ortu.extracurriculars.create') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-blue-700 hover:bg-blue-50 border border-blue-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>+ Daftar Ekskul Baru</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memfasilitasi pengembangan minat dan bakat ananda melalui pendaftaran online transparan dengan alur verifikasi bertingkat: Wali Kelas (Tahap 1) dan Kepala Sekolah (Tahap 2).</p>
                </div>

                <!-- Panduan Isian Form Modul 4.5 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-blue-600"></i> Panduan Isian Form: Pendaftaran Ekstrakurikuler
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Pilihan Ekstrakurikuler</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-bold">Wajib dipilih</td>
                                    <td class="p-2.5">Pilih cabang kegiatan: <em>Pramuka, Drumband Gita Kebonagung, Seni Tari Tradisional, Futsal, Karate, Catur, atau Qiroah</em>.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Catatan Minat / Pengalaman Anak</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Textarea</code></td>
                                    <td class="p-2.5 text-slate-500 font-medium">Opsional, Maks. 500 karakter</td>
                                    <td class="p-2.5">Tuliskan riwayat keikutsertaan atau ketertarikan anak (contoh: <em>"Anak pernah mengikuti les drumband di TK"</em>).</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Pernyataan Persetujuan Wali</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Checkbox</code></td>
                                    <td class="p-2.5 text-rose-700 font-bold">Wajib dicentang</td>
                                    <td class="p-2.5">Pernyataan kesiapan orang tua mendampingi dan menjemput ananda sesuai jadwal latihan mingguan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 4.6: Kanal Pengaduan Aman, Aspirasi & Anti-Bullying -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Kanal Pengaduan Aman Anti Bullying Aspirasi Anonim Rahasia Kepala Sekolah')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 font-extrabold text-xs flex items-center justify-center">4.6</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Kanal Pengaduan Aman, Aspirasi &amp; Anti-Bullying</h3>
                        <p class="text-[11px] text-slate-500">Saluran tertutup untuk menyampaikan kendala sarana, keluhan, atau indikasi perundungan anak.</p>
                    </div>
                </div>
                <a href="{{ route('ortu.complaints.create') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-rose-700 hover:bg-rose-50 border border-rose-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>+ Buat Pengaduan Baru</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-4 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Menjamin hak orang tua menyampaikan masukan atau melaporkan tindakan kekerasan fisik/verbal (*bullying*) langsung ke meja Kepala Sekolah secara rahasia tanpa takut anak diintimidasi.</p>
                </div>

                <!-- Panduan Isian Form Modul 4.6 -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-slate-100 px-3.5 py-2 font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-ui-checks text-rose-600"></i> Panduan Isian Form: Kirim Aduan / Aspirasi
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[11px] text-slate-700 border-b border-slate-200">
                                    <th class="p-2.5 font-bold">Nama Field Form</th>
                                    <th class="p-2.5 font-bold">Tipe Input</th>
                                    <th class="p-2.5 font-bold">Validasi &amp; Format</th>
                                    <th class="p-2.5 font-bold">Petunjuk Pengisian &amp; Dampak Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Judul Pengaduan</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Text</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Maks. 255 karakter</td>
                                    <td class="p-2.5">Ringkasan permasalahan (contoh: <em>"Laporan Indikasi Ejekan Fisik di Lapangan Saat Istirahat"</em>).</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Kategori Masalah</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Dropdown Select</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib: Perundungan / Fasilitas / Layanan / Keamanan</td>
                                    <td class="p-2.5">Klasifikasi topik aduan agar Kepala Sekolah dapat mengarahkan tim penanganan yang tepat.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Uraian Masalah &amp; Kronologi</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Textarea</code></td>
                                    <td class="p-2.5 text-rose-700 font-medium">Wajib diisi, Min. 15 karakter</td>
                                    <td class="p-2.5">Uraikan fakta kejadian secara tenang, runtut waktu, lokasi, dan siapa pihak yang terlibat.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Opsi Kirim Secara Anonim</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">Checkbox</code></td>
                                    <td class="p-2.5 text-slate-700 font-bold">Opsional (Bisa Dicentang)</td>
                                    <td class="p-2.5">Jika dicentang, identitas nama orang tua dan siswa dirahasiakan sepenuhnya. Kepala Sekolah tetap dapat merespon melalui portal ini.</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-semibold text-slate-800">Lampiran Foto Bukti Pendukung</td>
                                    <td class="p-2.5"><code class="bg-slate-100 px-1 py-0.5 rounded">File Upload</code></td>
                                    <td class="p-2.5 text-slate-500 font-medium">Opsional, JPG/PNG/PDF, Maks. 3 MB</td>
                                    <td class="p-2.5">Foto fasilitas yang rusak atau berkas pendukung laporan jika ada.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul 4.7: Kartu Siswa Digital ISO CR-80 di Layar Ponsel -->
        <div class="card p-5 border border-slate-200 bg-white" x-show="matchesSearch('Kartu Siswa Digital ISO CR-80 Layar Ponsel QR Code Verifikasi')">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 font-extrabold text-xs flex items-center justify-center">4.7</span>
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900">Kartu Pelajar Digital ISO CR-80 di Layar Ponsel</h3>
                        <p class="text-[11px] text-slate-500">Kartu identitas resmi digital yang dapat dibuka langsung di smartphone orang tua.</p>
                    </div>
                </div>
                <a href="{{ route('ortu.child.profile') }}" class="btn-secondary px-3.5 py-1.5 text-xs text-slate-700 hover:bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-1.5 transition">
                    <span>Lihat Kartu Anak</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="font-bold text-slate-800 block mb-1">Tujuan &amp; Kegunaan:</span>
                    <p>Memastikan ananda tetap dapat melakukan presensi gerbang meskipun kartu fisiknya tertinggal di rumah, dengan menunjukkan tampilan barcode kartu di layar smartphone orang tua.</p>
                </div>
                <div class="space-y-2">
                    <span class="font-bold text-slate-800 block">Fitur Keamanan:</span>
                    <p class="text-slate-600">Setiap kartu dilengkapi dengan QR Code otentikasi publik resmi. Siapa pun yang memindai QR Code tersebut akan diarahkan ke laman verifikasi keabsahan data siswa yang sah dari server UPTD SDN Kebonagung.</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection