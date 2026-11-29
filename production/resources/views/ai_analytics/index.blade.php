@extends('layouts.app')

@section('title', 'Asisten Cerdas Guru & Kesiswaan (AI Sahabat Pendidik) - SDN Kebonagung')

@section('content')
<div class="space-y-6" x-data="aiAnalyticsApp()">
    <!-- Header Banner -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-violet-50 border border-violet-200 flex items-center justify-center text-violet-600 text-xl sm:text-2xl font-bold flex-shrink-0 shadow-xs">
                <i class="bi bi-robot"></i>
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-violet-50 border border-violet-200 text-violet-700 text-[10px] sm:text-xs font-bold mb-1">
                    <i class="bi bi-stars"></i> Asisten Digital Guru & Kesiswaan
                </div>
                <h1 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">AI Sahabat Pendidik SDN Kebonagung</h1>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">
                    Generator pesan WhatsApp ke wali murid, draf surat resmi, dan konsultan disiplin ramah anak.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs font-bold text-slate-700" x-text="currentAiModel"></span>
            </div>

            @if(Auth::user()->isAdmin())
                <button type="button" @click="showConfig = !showConfig" 
                    class="px-3.5 py-2 rounded-xl text-xs font-bold border transition flex items-center gap-1.5 cursor-pointer shadow-xs"
                    :class="showConfig ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 hover:bg-slate-50 border-slate-200'">
                    <i class="bi bi-gear-wide-connected text-rose-500"></i>
                    <span>Pengaturan API</span>
                </button>
            @endif
        </div>
    </div>

    @if(Auth::user()->isAdmin())
    <!-- Panel Konfigurasi API Key Google Gemini (Eksklusif Role Admin / Kepala Sekolah) -->
    <div x-show="showConfig" x-transition.duration.200ms class="card p-4 sm:p-6 border-2 border-violet-200 bg-gradient-to-r from-violet-50/40 via-white to-rose-50/30">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b border-slate-200/80 pb-4 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-violet-600 text-white flex items-center justify-center shadow-md shrink-0">
                    <i class="bi bi-key-fill text-xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Konfigurasi Google Gemini Generative AI</h3>
                    <p class="text-xs text-slate-500">
                        Atur API Key resmi untuk mengaktifkan penalaran mendalam dan generator rekomendasi pedagogik.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-[11px] font-bold text-slate-500">Status API:</span>
                <template x-if="testSuccess === true">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span> Terhubung Aktif (<span x-text="testLatency + 'ms'"></span>)
                    </span>
                </template>
                <template x-if="testSuccess === false">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-300">
                        Gagal Terhubung
                    </span>
                </template>
                <template x-if="testSuccess === null">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $aiConfig['has_key'] ? 'Tersimpan & Siap' : 'Belum Dikonfigurasi' }}
                    </span>
                </template>
            </div>
        </div>

        <form @submit.prevent="saveApiKey()">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 items-end">
                <div class="md:col-span-6 space-y-1">
                    <label class="block text-xs font-bold text-slate-700">Google Gemini API Key:</label>
                    <div class="relative">
                        <input :type="showKeyText ? 'text' : 'password'" x-model="apiKeyInput" placeholder="Masukkan API Key (AIzaSy...)"
                            class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-mono font-medium text-slate-900 focus:outline-none focus:border-violet-600 focus:ring-4 focus:ring-violet-500/10 transition">
                        <button type="button" @click="showKeyText = !showKeyText" class="absolute right-2.5 top-2.5 text-slate-400 hover:text-slate-600 text-sm">
                            <i :class="showKeyText ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill'"></i>
                        </button>
                    </div>
                </div>

                <div class="md:col-span-3 space-y-1">
                    <label class="block text-xs font-bold text-slate-700">Model AI Terpilih:</label>
                    <select x-model="modelInput" class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:border-violet-600">
                        <option value="gemini-3.5-flash-lite">Gemini 3.5 Flash Lite (Direkomendasikan - Aktif & Cepat)</option>
                        <option value="gemini-3.8-flash">Gemini 3.8 Flash (Generasi Terbaru)</option>
                        <option value="gemini-1.5-flash">Gemini 1.5 Flash (Legacy Auto-Mapped)</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex items-center gap-2">
                    <button type="button" @click="testConnection()" :disabled="testingApi"
                        class="w-1/2 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-800 font-bold text-xs rounded-xl transition flex items-center justify-center gap-1 cursor-pointer">
                        <span x-show="!testingApi"><i class="bi bi-activity"></i> Uji Coba</span>
                        <span x-show="testingApi"><i class="bi bi-arrow-repeat animate-spin"></i> Cek...</span>
                    </button>

                    <button type="submit" :disabled="savingKey"
                        class="w-1/2 py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-1 cursor-pointer">
                        <span x-show="!savingKey"><i class="bi bi-check-lg"></i> Simpan</span>
                        <span x-show="savingKey"><i class="bi bi-arrow-repeat animate-spin"></i>...</span>
                    </button>
                </div>
            </div>

            <div x-show="testMessage" class="mt-3 p-3 rounded-xl text-xs flex items-start gap-2"
                :class="testSuccess ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200'">
                <i :class="testSuccess ? 'bi bi-check-circle-fill text-emerald-600' : 'bi bi-exclamation-triangle-fill text-rose-600'" class="text-sm mt-0.5"></i>
                <div x-text="testMessage"></div>
            </div>
        </form>
    </div>
    @endif

    <!-- TAB NAVIGATION: PERALATAN CERDAS PRAKTIS (RESPONSIVE GRID) -->
    <div class="bg-white p-1.5 sm:p-2 border border-slate-200 rounded-2xl shadow-xs grid grid-cols-2 lg:flex lg:flex-wrap gap-1.5 sm:gap-2">
        <button type="button" @click="activeTab = 'wa'"
            class="py-2.5 sm:py-3 px-2 sm:px-4 rounded-xl text-xs font-extrabold transition flex items-center justify-center gap-1.5 sm:gap-2 cursor-pointer text-center"
            :class="activeTab === 'wa' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700'">
            <i class="bi bi-whatsapp text-sm sm:text-base"></i>
            <span class="truncate">1. Pesan WA Ortu</span>
        </button>

        <button type="button" @click="activeTab = 'sp'"
            class="py-2.5 sm:py-3 px-2 sm:px-4 rounded-xl text-xs font-extrabold transition flex items-center justify-center gap-1.5 sm:gap-2 cursor-pointer text-center"
            :class="activeTab === 'sp' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700'">
            <i class="bi bi-file-earmark-text-fill text-sm sm:text-base"></i>
            <span class="truncate">2. Draf Surat (SP)</span>
        </button>

        <button type="button" @click="activeTab = 'pedagogic'"
            class="py-2.5 sm:py-3 px-2 sm:px-4 rounded-xl text-xs font-extrabold transition flex items-center justify-center gap-1.5 sm:gap-2 cursor-pointer text-center"
            :class="activeTab === 'pedagogic' ? 'bg-amber-600 text-white shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700'">
            <i class="bi bi-lightbulb-fill text-sm sm:text-base"></i>
            <span class="truncate">3. Disiplin Ramah</span>
        </button>

        <button type="button" @click="activeTab = 'chat'"
            class="py-2.5 sm:py-3 px-2 sm:px-4 rounded-xl text-xs font-extrabold transition flex items-center justify-center gap-1.5 sm:gap-2 cursor-pointer text-center"
            :class="activeTab === 'chat' ? 'bg-violet-600 text-white shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700'">
            <i class="bi bi-chat-dots-fill text-sm sm:text-base"></i>
            <span class="truncate">4. Tanya Bebas</span>
        </button>
    </div>

    <!-- MAIN WORKSPACE LAYOUT (2 KOLOM: KIRI FORM & HASIL / KANAN DATA LIVE SEKOLAH) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- KOLOM UTAMA (7 KOLOM) -->
        <div class="lg:col-span-7 space-y-6">

            <!-- ========================================== -->
            <!-- TAB 1: GENERATOR PESAN WHATSAPP SANTUN     -->
            <!-- ========================================== -->
            <div x-show="activeTab === 'wa'" class="space-y-4">
                <div class="card p-6 bg-white border border-slate-200 shadow-xs space-y-5">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="bi bi-whatsapp"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Generator Pesan WhatsApp Santun ke Orang Tua</h2>
                            <p class="text-xs text-slate-500">Membantu guru mengabarkan kondisi kehadiran anak secara sopan, empatik, dan tidak menyinggung perasaan wali murid.</p>
                        </div>
                    </div>

                    <!-- Form Input Ringkas -->
                    <div class="space-y-4 text-xs">
                        <!-- 1. Pilih Siswa -->
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">1. Pilih Peserta Didik:</label>
                            <select x-model="waSelectedStudentId" @change="onWaStudentSelect()"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-600">
                                <option value="">-- Pilih Siswa (Total: {{ count($studentsList) }} Siswa Aktif) --</option>
                                @foreach($studentsList as $st)
                                    <option value="{{ $st->id }}">
                                        {{ $st->name }} (Kelas {{ $st->classroom?->code ?? '-' }}) &bull; NISN: {{ $st->nisn }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- 2. Pilih Topik Pemberitahuan -->
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">2. Topik Pesan yang Ingin Disampaikan:</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <label class="p-2.5 rounded-xl border border-slate-200 flex items-center gap-2 cursor-pointer hover:bg-slate-50 transition"
                                    :class="waTopic === 'terlambat' ? 'bg-emerald-50 border-emerald-300 text-emerald-900 font-bold' : 'text-slate-700'">
                                    <input type="radio" x-model="waTopic" value="terlambat" class="text-emerald-600">
                                    <span>⏰ Terlambat Hadir di Gerbang</span>
                                </label>
                                <label class="p-2.5 rounded-xl border border-slate-200 flex items-center gap-2 cursor-pointer hover:bg-slate-50 transition"
                                    :class="waTopic === 'tidak_masuk' ? 'bg-emerald-50 border-emerald-300 text-emerald-900 font-bold' : 'text-slate-700'">
                                    <input type="radio" x-model="waTopic" value="tidak_masuk" class="text-emerald-600">
                                    <span>📝 Belum Hadir / Tanpa Keterangan</span>
                                </label>
                                <label class="p-2.5 rounded-xl border border-slate-200 flex items-center gap-2 cursor-pointer hover:bg-slate-50 transition"
                                    :class="waTopic === 'sakit' ? 'bg-emerald-50 border-emerald-300 text-emerald-900 font-bold' : 'text-slate-700'">
                                    <input type="radio" x-model="waTopic" value="sakit" class="text-emerald-600">
                                    <span>🩺 Anak Kurang Sehat / di UKS</span>
                                </label>
                                <label class="p-2.5 rounded-xl border border-slate-200 flex items-center gap-2 cursor-pointer hover:bg-slate-50 transition"
                                    :class="waTopic === 'apresiasi' ? 'bg-emerald-50 border-emerald-300 text-emerald-900 font-bold' : 'text-slate-700'">
                                    <input type="radio" x-model="waTopic" value="apresiasi" class="text-emerald-600">
                                    <span>⭐ Apresiasi Rajin & Disiplin</span>
                                </label>
                            </div>
                        </div>

                        <!-- 3. Catatan Khusus Guru (Opsional) -->
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">3. Catatan Tambahan Guru (Opsional):</label>
                            <input type="text" x-model="waNotes" placeholder="Contoh: Datang jam 07.20 WIB, baju basah karena gerimis..."
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-600">
                        </div>

                        <!-- Tombol Eksekusi -->
                        <button type="button" @click="generateWaMessage()" :disabled="waGenerating"
                            class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                            <span x-show="!waGenerating"><i class="bi bi-magic"></i> Buat Pesan WhatsApp Santun Sekarang</span>
                            <span x-show="waGenerating"><i class="bi bi-arrow-repeat animate-spin"></i> AI Sedang Menyusun Kata-kata Santun...</span>
                        </button>
                    </div>

                    <!-- Kotak Hasil Pesan WhatsApp -->
                    <div x-show="waResult" x-transition.duration.300ms class="mt-4 p-4 rounded-2xl bg-emerald-50/70 border-2 border-emerald-200/80 space-y-3">
                        <div class="flex items-center justify-between border-b border-emerald-200/60 pb-2">
                            <div class="flex items-center gap-2">
                                <i class="bi bi-chat-text-fill text-emerald-700 text-sm"></i>
                                <span class="text-xs font-bold text-emerald-950">Pratinjau Pesan WhatsApp:</span>
                            </div>
                            <span x-show="waParentPhone" class="text-[11px] font-mono font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded">
                                No. HP: <span x-text="waParentPhone"></span>
                            </span>
                        </div>

                        <div class="p-3.5 bg-white rounded-xl border border-emerald-200 text-xs text-slate-800 leading-relaxed font-sans whitespace-pre-line shadow-2xs"
                            x-text="waResult"></div>

                        <!-- Tombol Salin & Kirim WA Langsung -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 pt-1">
                            <button type="button" @click="copyText(waResult, 'wa')"
                                class="flex-1 py-3 sm:py-2.5 px-4 bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 font-bold text-xs rounded-xl transition flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                                <i class="bi" :class="waCopied ? 'bi-check2 text-emerald-600' : 'bi-clipboard'"></i>
                                <span x-text="waCopied ? 'Berhasil Disalin! ✓' : 'Salin Pesan (Copy)'"></span>
                            </button>

                            <a :href="getWaDirectLink()" target="_blank"
                                class="flex-1 py-3 sm:py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2 text-center">
                                <i class="bi bi-whatsapp"></i>
                                <span>Kirim ke WhatsApp (HP/Web)</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- TAB 2: GENERATOR DRAF SURAT RESMI (SP)     -->
            <!-- ========================================== -->
            <div x-show="activeTab === 'sp'" class="space-y-4">
                <div class="card p-6 bg-white border border-slate-200 shadow-xs space-y-5">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Generator Draf Surat Kesiswaan & Kedisiplinan</h2>
                            <p class="text-xs text-slate-500">Membantu pembuatan draf resmi Surat Pemberitahuan Keterlambatan atau Surat Panggilan Wali Murid.</p>
                        </div>
                    </div>

                    <div class="space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">1. Pilih Peserta Didik:</label>
                            <select x-model="spSelectedStudentId" @change="onSpStudentSelect()"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-600">
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($studentsList as $st)
                                    <option value="{{ $st->id }}">
                                        {{ $st->name }} (Kelas {{ $st->classroom?->code ?? '-' }}) &bull; NISN: {{ $st->nisn }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">2. Jenis Surat Resmi:</label>
                            <select x-model="spType" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-600">
                                <option value="sp1">Surat Pemberitahuan Keterlambatan (SP-1)</option>
                                <option value="sp2">Surat Peringatan Keterlambatan Berulang (SP-2)</option>
                                <option value="panggilan">Surat Undangan Dialog / Pertemuan Wali Murid</option>
                                <option value="komitmen">Surat Kesepakatan Komitmen Disiplin Positif</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">3. Catatan Kejadian / Pertimbangan:</label>
                            <input type="text" x-model="spNotes" placeholder="Contoh: Terlambat 3 kali berturut-turut pada jam upacara..."
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-600">
                        </div>

                        <button type="button" @click="generateSpDraft()" :disabled="spGenerating"
                            class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                            <span x-show="!spGenerating"><i class="bi bi-file-earmark-plus"></i> Buat Draf Surat Resmi</span>
                            <span x-show="spGenerating"><i class="bi bi-arrow-repeat animate-spin"></i> AI Sedang Menyusun Redaksi Surat Resmi...</span>
                        </button>
                    </div>

                    <!-- Kotak Hasil Draf Surat -->
                    <div x-show="spResult" x-transition.duration.300ms class="mt-4 p-5 rounded-2xl bg-slate-50 border border-slate-300 space-y-3 shadow-xs">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <span class="text-xs font-extrabold text-slate-900 flex items-center gap-1.5">
                                <i class="bi bi-file-text-fill text-indigo-600"></i> Draf Resmi UPTD SDN Kebonagung
                            </span>
                            <button type="button" @click="copyText(spResult, 'sp')"
                                class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 rounded-lg text-xs font-bold text-slate-700 flex items-center gap-1.5 cursor-pointer">
                                <i class="bi" :class="spCopied ? 'bi-check2 text-emerald-600' : 'bi-clipboard'"></i>
                                <span x-text="spCopied ? 'Tersalin!' : 'Salin Draf Surat'"></span>
                            </button>
                        </div>

                        <div class="p-4 bg-white rounded-xl border border-slate-200 text-xs text-slate-800 leading-relaxed font-mono whitespace-pre-line shadow-2xs"
                            x-text="spResult"></div>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- TAB 3: KONSULTAN DISIPLIN POSITIF RAMAH ANAK -->
            <!-- ========================================== -->
            <div x-show="activeTab === 'pedagogic'" class="space-y-4">
                <div class="card p-6 bg-white border border-slate-200 shadow-xs space-y-5">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="bi bi-lightbulb-fill"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Konsultan Disiplin Positif & Pedagogik Ramah Anak</h2>
                            <p class="text-xs text-slate-500">Membantu guru memecahkan masalah perilaku siswa dengan pendekatan Restitusi Kemendikbudristek tanpa hukuman fisik.</p>
                        </div>
                    </div>

                    <!-- 4 Pilihan Kasus Umum Harian SD -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Pilih Situasi Masalah yang Dihadapi di Kelas:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            <button type="button" @click="pedProblem = 'Siswa sering mengantuk dan melamun saat jam pelajaran pertama di kelas'; generatePedagogicAdvice()"
                                class="p-3 text-left rounded-xl border border-slate-200 hover:bg-amber-50 hover:border-amber-300 transition cursor-pointer">
                                <div class="font-bold text-slate-800">🥱 Sering Mengantuk di Jam Pertama</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Saran penanganan tanpa mempermalukan anak.</div>
                            </button>

                            <button type="button" @click="pedProblem = 'Siswa bertengkar saat jam istirahat dan saling menyalahkan'; generatePedagogicAdvice()"
                                class="p-3 text-left rounded-xl border border-slate-200 hover:bg-amber-50 hover:border-amber-300 transition cursor-pointer">
                                <div class="font-bold text-slate-800">🤼 Bertengkar Saat Jam Istirahat</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Pendekatan mediasi restitusi tiga sisi.</div>
                            </button>

                            <button type="button" @click="pedProblem = 'Siswa kelas 1 sering menangis dan takut masuk kelas tanpa orang tua'; generatePedagogicAdvice()"
                                class="p-3 text-left rounded-xl border border-slate-200 hover:bg-amber-50 hover:border-amber-300 transition cursor-pointer">
                                <div class="font-bold text-slate-800">😢 Anak Menangis Enggan Ditinggal</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Strategi adaptasi transisi ramah anak.</div>
                            </button>

                            <button type="button" @click="pedProblem = 'Siswa sering lupa membawa buku tugas dan atribut seragam'; generatePedagogicAdvice()"
                                class="p-3 text-left rounded-xl border border-slate-200 hover:bg-amber-50 hover:border-amber-300 transition cursor-pointer">
                                <div class="font-bold text-slate-800">🎒 Kerap Lupa Perlengkapan & Tugas</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Membangun kemandirian anak sekolah dasar.</div>
                            </button>
                        </div>
                    </div>

                    <!-- Input Bebas Kasus Khusus -->
                    <div class="space-y-2 text-xs">
                        <label class="block font-bold text-slate-700">Atau Tuliskan Masalah / Kasus Siswa Anda Sendiri:</label>
                        <div class="flex gap-2">
                            <input type="text" x-model="pedProblem" placeholder="Contoh: Ada siswa kelas 4 suka mengganggu teman saat berdoa..."
                                class="flex-1 px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-amber-600">
                            <button type="button" @click="generatePedagogicAdvice()" :disabled="pedGenerating || !pedProblem.trim()"
                                class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                                <span x-show="!pedGenerating"><i class="bi bi-send-fill"></i> Solusi</span>
                                <span x-show="pedGenerating"><i class="bi bi-arrow-repeat animate-spin"></i>...</span>
                            </button>
                        </div>
                    </div>

                    <!-- Hasil Rekomendasi Pedagogik -->
                    <div x-show="pedResult" x-transition.duration.300ms class="mt-4 p-5 rounded-2xl bg-amber-50/70 border border-amber-200 space-y-3 shadow-xs">
                        <div class="flex items-center justify-between border-b border-amber-200/80 pb-2">
                            <span class="text-xs font-extrabold text-amber-950 flex items-center gap-1.5">
                                <i class="bi bi-heart-pulse-fill text-amber-700"></i> Rekomendasi Tindakan Disiplin Positif
                            </span>
                            <button type="button" @click="copyText(pedResult, 'ped')"
                                class="px-3 py-1.5 bg-white border border-amber-300 hover:bg-amber-100/50 rounded-lg text-xs font-bold text-amber-900 flex items-center gap-1.5 cursor-pointer">
                                <i class="bi" :class="pedCopied ? 'bi-check2 text-emerald-600' : 'bi-clipboard'"></i>
                                <span x-text="pedCopied ? 'Tersalin!' : 'Salin Rekomendasi'"></span>
                            </button>
                        </div>

                        <div class="p-4 bg-white rounded-xl border border-amber-200 text-xs text-slate-800 leading-relaxed whitespace-pre-line shadow-2xs"
                            x-text="pedResult"></div>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- TAB 4: PERCAKAPAN BEBAS / CHAT INTERAKTIF  -->
            <!-- ========================================== -->
            <div x-show="activeTab === 'chat'" class="space-y-4">
                <div class="card border border-slate-200 overflow-hidden shadow-xs bg-white">
                    <div class="bg-gradient-to-r from-violet-600 to-indigo-600 p-4 text-white flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-white/20 backdrop-blur-xs flex items-center justify-center font-bold text-base">
                                <i class="bi bi-chat-dots-fill"></i>
                            </div>
                            <div>
                                <h3 class="text-xs font-extrabold tracking-wide uppercase">Konsultasi Kesiswaan Terbuka</h3>
                                <p class="text-[10px] text-violet-100">Ajukan pertanyaan bebas seputar kedisiplinan dan program kesiswaan</p>
                            </div>
                        </div>

                        <button type="button" @click="resetChat()" class="px-2.5 py-1 bg-white/10 hover:bg-white/20 rounded-lg text-[10px] font-bold text-white transition cursor-pointer">
                            <i class="bi bi-arrow-clockwise"></i> Bersihkan Chat
                        </button>
                    </div>

                    <!-- Stream Chat -->
                    <div class="p-4 space-y-4 max-h-[460px] overflow-y-auto bg-white" x-ref="chatBox">
                        <template x-for="(msg, idx) in chatMessages" :key="idx">
                            <div>
                                <template x-if="msg.sender === 'user'">
                                    <div class="flex items-start justify-end gap-2.5">
                                        <div class="max-w-[85%] bg-violet-600 text-white rounded-2xl rounded-tr-xs px-4 py-2.5 shadow-xs text-xs">
                                            <p x-text="msg.text" class="leading-relaxed"></p>
                                            <span class="text-[9px] text-violet-200 font-mono mt-1 block text-right" x-text="msg.time"></span>
                                        </div>
                                        <div class="w-7 h-7 rounded-full bg-slate-200 text-slate-700 font-extrabold text-[10px] flex items-center justify-center shrink-0">
                                            {{ substr(Auth::user()->name, 0, 2) }}
                                        </div>
                                    </div>
                                </template>

                                <template x-if="msg.sender === 'ai'">
                                    <div class="flex items-start gap-2.5">
                                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-violet-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                            <i class="bi bi-stars"></i>
                                        </div>
                                        <div class="max-w-[88%] bg-slate-50 border border-slate-200/90 rounded-2xl rounded-tl-xs px-4 py-3 shadow-xs text-xs text-slate-800">
                                            <div class="flex items-center justify-between gap-2 mb-1.5 border-b border-slate-200/60 pb-1">
                                                <span class="font-extrabold text-[11px] text-violet-700 flex items-center gap-1">
                                                    <i class="bi bi-cpu-fill"></i> Analisis AI SDN Kebonagung
                                                </span>
                                                <button type="button" @click="copyText(msg.text, 'chat_' + idx)" class="text-[10px] text-slate-500 hover:text-slate-800 font-semibold flex items-center gap-1">
                                                    <i class="bi bi-clipboard"></i> Salin
                                                </button>
                                            </div>
                                            <div class="prose prose-xs text-slate-700 leading-relaxed space-y-1.5 whitespace-pre-line" x-text="msg.text"></div>
                                            <span class="text-[9px] text-slate-400 font-mono mt-2 block" x-text="msg.time"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <div x-show="chatLoading" class="flex items-start gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-violet-600 text-white font-bold text-xs flex items-center justify-center shrink-0 animate-pulse">
                                <i class="bi bi-stars"></i>
                            </div>
                            <div class="bg-slate-50 border border-slate-200 rounded-2xl rounded-tl-xs px-4 py-3 text-xs text-slate-500 flex items-center gap-2">
                                <i class="bi bi-arrow-repeat animate-spin text-violet-600"></i>
                                <span>AI sedang menganalisis data kesiswaan...</span>
                            </div>
                        </div>
                    </div>

                    <!-- Input Bar -->
                    <div class="p-3 bg-slate-50 border-t border-slate-200">
                        <form @submit.prevent="sendCustomPrompt()" class="flex items-center gap-2">
                            <input type="text" x-model="userInputPrompt" :disabled="chatLoading"
                                placeholder="Ketik pertanyaan atau konsultasi analisis data kesiswaan..."
                                class="flex-1 px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:border-violet-600 focus:ring-4 focus:ring-violet-500/10 transition">
                            
                            <button type="submit" :disabled="chatLoading || !userInputPrompt.trim()"
                                class="px-4 py-2.5 bg-violet-600 hover:bg-violet-700 disabled:opacity-50 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                                <span>Kirim</span>
                                <i class="bi bi-send-fill text-[11px]"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        <!-- KOLOM KANAN: DATA LIVE SEKOLAH HARI INI (5 KOLOM) -->
        <div class="lg:col-span-5 space-y-5">
            
            <!-- 4 KPI Cards Ringkas Sekolah -->
            <div class="grid grid-cols-2 gap-3">
                <div class="card p-3.5 bg-white border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total Siswa Binaan</span>
                    <div class="mt-1 text-xl font-extrabold text-slate-900">{{ number_format($context['total_students']) }}</div>
                    <p class="text-[10px] text-slate-500 mt-0.5">28 Rombel Aktif</p>
                </div>

                <div class="card p-3.5 bg-white border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Kehadiran Hari Ini</span>
                    <div class="mt-1 text-xl font-extrabold text-emerald-600">{{ $context['attendance_rate'] }}%</div>
                    <p class="text-[10px] font-bold text-emerald-700 mt-0.5">SDN Kebonagung</p>
                </div>

                <div class="card p-3.5 bg-white border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Terlambat Gerbang</span>
                    <div class="mt-1 text-xl font-extrabold text-amber-500">{{ $context['late_count'] }} <span class="text-xs font-bold text-slate-400">Siswa</span></div>
                    <p class="text-[10px] text-amber-700 font-semibold mt-0.5">Perlu Pendampingan</p>
                </div>

                <div class="card p-3.5 bg-white border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Siswa Terpantau</span>
                    <div class="mt-1 text-xl font-extrabold text-rose-600">{{ count($riskStudents) }} <span class="text-xs font-bold text-slate-400">Siswa</span></div>
                    <p class="text-[10px] text-rose-600 font-semibold mt-0.5">Deteksi Realtime</p>
                </div>
            </div>

            <!-- Matriks Siswa Terlambat Hari Ini (1-Klik Buat Pesan WA) -->
            <div class="card p-4.5 border border-slate-200 bg-white shadow-xs">
                <div class="flex items-center justify-between mb-3 border-b border-slate-100 pb-2.5">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                        <i class="bi bi-clock-history text-rose-600"></i> Siswa Terlambat Hari Ini
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">
                        {{ count($riskStudents) }} Siswa
                    </span>
                </div>

                <div class="space-y-2 max-h-56 overflow-y-auto">
                    @forelse($riskStudents as $rs)
                        <div class="p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-800 font-extrabold text-xs flex items-center justify-center">
                                    {{ substr($rs->student?->name ?? 'S', 0, 2) }}
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">{{ $rs->student?->name }}</div>
                                    <div class="text-[10px] text-slate-500 font-mono">
                                        Kelas {{ $rs->student?->classroom?->code ?? '-' }} &bull; +{{ $rs->late_minutes }} mnt ({{ $rs->late_level }})
                                    </div>
                                </div>
                            </div>

                            <button type="button" @click="quickGenerateWaForStudent('{{ $rs->student_id }}', '{{ addslashes($rs->student?->name) }}', '{{ $rs->student?->guardian_phone?->raw() ?? $rs->student?->guardian_phone }}', {{ $rs->late_minutes }})"
                                class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[10px] font-bold transition flex items-center gap-1 cursor-pointer">
                                <i class="bi bi-whatsapp"></i> Buat WA
                            </button>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 text-xs">
                            <i class="bi bi-check-circle-fill text-emerald-500 text-xl block mb-1"></i>
                            Tidak ada siswa yang terdeteksi terlambat hari ini. Seluruh rombel terpantau tertib.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Rekap Kedisiplinan 28 Rombel -->
            <div class="card p-4.5 border border-slate-200 bg-white shadow-xs">
                <div class="flex items-center justify-between mb-3 border-b border-slate-100 pb-2.5">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                        <i class="bi bi-bar-chart-fill text-indigo-600"></i> Rekap Kehadiran 28 Rombel
                    </span>
                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                        {{ $context['present_count'] + $context['late_count'] }} Siswa Hadir Hari Ini
                    </span>
                </div>

                <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                    @foreach($rombelStats as $rombel)
                        @php
                            $hasAttendance = ($rombel['present'] > 0 || $rombel['late'] > 0);
                        @endphp
                        <div class="p-2 rounded-xl {{ $hasAttendance ? 'bg-emerald-50/70 border border-emerald-300 shadow-2xs' : 'bg-slate-50 border border-slate-200/70' }} text-xs transition">
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-bold text-slate-900">Kelas {{ $rombel['code'] }}</span>
                                    @if($hasAttendance)
                                        <span class="text-[9px] bg-emerald-200 text-emerald-800 px-1.5 py-0.2 rounded font-bold uppercase tracking-wider">Aktif</span>
                                    @endif
                                </div>
                                <span class="font-mono font-bold text-[11px] {{ $hasAttendance ? 'text-emerald-700 font-extrabold' : 'text-slate-400' }}">
                                    {{ $rombel['percent'] }}% Hadir
                                </span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                <div class="h-1.5 rounded-full transition-all duration-300 {{ $hasAttendance ? 'bg-emerald-500' : 'bg-slate-300' }}"
                                    style="width: {{ max($rombel['percent'], $hasAttendance ? 4 : 0) }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-[10px] {{ $hasAttendance ? 'text-emerald-800 font-semibold' : 'text-slate-500' }} mt-1">
                                <span>{{ $rombel['present'] }} Tepat Waktu</span>
                                <span>{{ $rombel['late'] }} Terlambat</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Script Stasiun AI Analytics & Peralatan Cerdas -->
<script>
const studentsDatabase = @json($studentsList);

function aiAnalyticsApp() {
    return {
        activeTab: 'wa', // 'wa', 'sp', 'pedagogic', 'chat'
        showConfig: false,
        apiKeyInput: '{{ $aiConfig['raw_api_key'] }}',
        showKeyText: false,
        modelInput: '{{ $aiConfig['model'] }}',
        hasKey: {{ $aiConfig['has_key'] ? 'true' : 'false' }},
        currentAiModel: '{{ $aiConfig['has_key'] ? "Google " . $aiConfig['model'] : "STAR-KIDS Rule Engine" }}',

        // State Tab 1: WhatsApp
        waSelectedStudentId: '',
        waStudentName: '',
        waParentPhone: '',
        waTopic: 'terlambat',
        waNotes: '',
        waGenerating: false,
        waResult: '',
        waCopied: false,

        // State Tab 2: SP
        spSelectedStudentId: '',
        spStudentName: '',
        spType: 'sp1',
        spNotes: '',
        spGenerating: false,
        spResult: '',
        spCopied: false,

        // State Tab 3: Pedagogik
        pedProblem: '',
        pedGenerating: false,
        pedResult: '',
        pedCopied: false,

        // State Uji Coba API
        testingApi: false,
        testSuccess: null,
        testMessage: '',
        testLatency: 0,
        savingKey: false,

        // State Chat
        userInputPrompt: '',
        chatLoading: false,
        chatMessages: [
            {
                sender: 'ai',
                text: 'Selamat datang di Asisten Pendidik AI SDN Kebonagung. Saya siap membantu Anda membuat pesan WhatsApp santun ke wali murid, menyusun draf surat kesiswaan, atau memberikan rekomendasi solusi ramah anak.',
                model: '{{ $aiConfig['has_key'] ? "Google " . $aiConfig['model'] : "STAR-KIDS Rule Engine" }}',
                time: '{{ Carbon\Carbon::now("Asia/Jakarta")->format("H:i:s") }}'
            }
        ],

        // 1. Logika Pemilihan Siswa WA
        onWaStudentSelect() {
            const found = studentsDatabase.find(s => s.id == this.waSelectedStudentId);
            if (found) {
                this.waStudentName = found.name;
                this.waParentPhone = found.guardian_phone || '';
            } else {
                this.waStudentName = '';
                this.waParentPhone = '';
            }
        },

        // 2. Buat Pesan WA Otomatis
        generateWaMessage() {
            if (!this.waStudentName) {
                alert('Silakan pilih peserta didik terlebih dahulu.');
                return;
            }

            this.waGenerating = true;
            this.waResult = '';
            this.waCopied = false;

            let topicText = '';
            switch(this.waTopic) {
                case 'terlambat': topicText = 'terlambat hadir di sekolah'; break;
                case 'tidak_masuk': topicText = 'belum hadir tanpa keterangan / belum ada surat izin'; break;
                case 'sakit': topicText = 'mengeluh kurang sehat / beristirahat di ruang UKS sekolah'; break;
                case 'apresiasi': topicText = 'sangat rajin, aktif, dan menunjukkan sikap terpuji di sekolah'; break;
            }

            const prompt = `Tuliskan sebuah draf pesan WhatsApp yang sangat santun, ramah, bersahabat, dan tidak menyinggung perasaan dari wali kelas di UPTD SDN Kebonagung kepada orang tua/wali dari ananda "${this.waStudentName}". Topik pesan: ananda ${topicText}. ${this.waNotes ? 'Catatan tambahan guru: ' + this.waNotes : ''}. Tulis langsung isi pesannya dengan salam santun dan emotikon ramah tanpa kata pengantar pembuka/penutup dari Anda.`;

            fetch('{{ route("ai.analytics.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ prompt: prompt, type: 'draft_wa' })
            })
            .then(res => res.json())
            .then(data => {
                this.waGenerating = false;
                this.waResult = data.reply || 'Gagal memproses draf pesan. Silakan coba kembali.';
            })
            .catch(err => {
                this.waGenerating = false;
                this.waResult = 'Terjadi kendala koneksi: ' + err;
            });
        },

        // Pintasan langsung dari baris siswa terlambat ke Tab WA
        quickGenerateWaForStudent(studentId, name, phone, lateMinutes) {
            this.activeTab = 'wa';
            this.waSelectedStudentId = studentId;
            this.waStudentName = name;
            this.waParentPhone = phone || '';
            this.waTopic = 'terlambat';
            this.waNotes = `Tercatat terlambat ${lateMinutes} menit di gerbang sekolah pagi ini`;
            this.generateWaMessage();
        },

        // URL WhatsApp Direct
        getWaDirectLink() {
            let phone = this.waParentPhone ? this.waParentPhone.replace(/[^0-9]/g, '') : '';
            if (phone.startsWith('0')) {
                phone = '62' + phone.substring(1);
            }
            const encodedText = encodeURIComponent(this.waResult);
            return phone ? `https://wa.me/${phone}?text=${encodedText}` : `https://wa.me/?text=${encodedText}`;
        },

        // 3. Logika Draf SP
        onSpStudentSelect() {
            const found = studentsDatabase.find(s => s.id == this.spSelectedStudentId);
            this.spStudentName = found ? found.name : '';
        },

        generateSpDraft() {
            if (!this.spStudentName) {
                alert('Silakan pilih peserta didik terlebih dahulu.');
                return;
            }

            this.spGenerating = true;
            this.spResult = '';
            this.spCopied = false;

            const prompt = `Buatkan draf surat kesiswaan resmi dari UPTD SDN Kebonagung Kota Pasuruan untuk peserta didik bernama "${this.spStudentName}". Jenis surat: ${this.spType}. Catatan kejadian: ${this.spNotes || 'Kedisiplinan kehadiran di sekolah'}. Format lengkap dengan kop surat sekolah, tanggal hari ini, nomor surat resmi dinas, isi surat formal, dan kolom tanda tangan Kepala Sekolah Wahyu Agung Setiyawan, S.Pd.`;

            fetch('{{ route("ai.analytics.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ prompt: prompt, type: 'draft_sp' })
            })
            .then(res => res.json())
            .then(data => {
                this.spGenerating = false;
                this.spResult = data.reply || 'Gagal menyusun draf surat resmi.';
            })
            .catch(err => {
                this.spGenerating = false;
                this.spResult = 'Terjadi kendala koneksi: ' + err;
            });
        },

        // 4. Logika Pedagogik
        generatePedagogicAdvice() {
            if (!this.pedProblem.trim()) return;

            this.pedGenerating = true;
            this.pedResult = '';
            this.pedCopied = false;

            const prompt = `Berikan rekomendasi tindakan Disiplin Positif (Restitusi) Sekolah Ramah Anak untuk guru SD terkait kasus: "${this.pedProblem}". Berikan 3 poin langkah praktis yang dapat langsung diterapkan guru di kelas tanpa kekerasan atau hukuman fisik.`;

            fetch('{{ route("ai.analytics.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ prompt: prompt, type: 'pedagogic' })
            })
            .then(res => res.json())
            .then(data => {
                this.pedGenerating = false;
                this.pedResult = data.reply || 'Gagal memproses rekomendasi.';
            })
            .catch(err => {
                this.pedGenerating = false;
                this.pedResult = 'Terjadi kendala koneksi: ' + err;
            });
        },

        // 5. Chat Bebas
        sendCustomPrompt() {
            if (!this.userInputPrompt.trim()) return;
            const text = this.userInputPrompt.trim();
            this.userInputPrompt = '';

            this.chatMessages.push({
                sender: 'user',
                text: text,
                time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' })
            });

            this.chatLoading = true;
            this.scrollToBottom();

            fetch('{{ route("ai.analytics.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ prompt: text, type: 'custom' })
            })
            .then(res => res.json())
            .then(data => {
                this.chatLoading = false;
                if (data.reply) {
                    this.chatMessages.push({
                        sender: 'ai',
                        text: data.reply,
                        model: data.model,
                        time: data.timestamp
                    });
                }
                this.scrollToBottom();
            })
            .catch(err => {
                this.chatLoading = false;
                this.chatMessages.push({
                    sender: 'ai',
                    text: 'Terjadi gangguan koneksi: ' + err,
                    model: 'System Error',
                    time: new Date().toLocaleTimeString('id-ID')
                });
                this.scrollToBottom();
            });
        },

        // Helper Salin Teks
        copyText(text, type) {
            if (!text) return;
            navigator.clipboard.writeText(text).then(() => {
                if (type === 'wa') this.waCopied = true;
                if (type === 'sp') this.spCopied = true;
                if (type === 'ped') this.pedCopied = true;
                setTimeout(() => {
                    this.waCopied = false;
                    this.spCopied = false;
                    this.pedCopied = false;
                }, 3000);
            });
        },

        // Test API & Simpan Pengaturan
        testConnection() {
            this.testingApi = true;
            this.testMessage = '';

            fetch('{{ route("ai.analytics.test") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    api_key: this.apiKeyInput,
                    model: this.modelInput
                })
            })
            .then(res => res.json())
            .then(data => {
                this.testingApi = false;
                this.testSuccess = data.success;
                this.testMessage = data.message + (data.reply ? ' Respon AI: "' + data.reply + '"' : '');
                this.testLatency = data.latency || 0;
            })
            .catch(err => {
                this.testingApi = false;
                this.testSuccess = false;
                this.testMessage = 'Gagal menghubungi server pengujian: ' + err;
            });
        },

        saveApiKey() {
            this.savingKey = true;

            fetch('{{ route("ai.analytics.settings") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    gemini_api_key: this.apiKeyInput,
                    gemini_model: this.modelInput
                })
            })
            .then(res => res.json())
            .then(data => {
                this.savingKey = false;
                alert(data.message || 'Konfigurasi berhasil disimpan!');
                this.hasKey = !!this.apiKeyInput.trim();
                this.currentAiModel = this.hasKey ? 'Google ' + this.modelInput : 'STAR-KIDS Rule Engine';
            })
            .catch(err => {
                this.savingKey = false;
                alert('Gagal menyimpan konfigurasi: ' + err);
            });
        },

        resetChat() {
            this.chatMessages = [
                {
                    sender: 'ai',
                    text: 'Riwayat percakapan telah direset. Silakan pilih tombol peralatan atau ketik pertanyaan baru.',
                    model: this.currentAiModel,
                    time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' })
                }
            ];
        },

        scrollToBottom() {
            this.$nextTick(() => {
                if (this.$refs.chatBox) {
                    this.$refs.chatBox.scrollTop = this.$refs.chatBox.scrollHeight;
                }
            });
        }
    };
}
</script>
@endsection
