<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiStudentAnalysisService
{
    /**
     * Dapatkan API Key Gemini aktif dari Basis Data (AppSetting) atau Fallback ke .env
     */
    public static function getActiveApiKey(): ?string
    {
        $dbKey = AppSetting::get('gemini_api_key');
        if (!empty($dbKey) && $dbKey !== 'your_gemini_api_key_here') {
            return trim($dbKey);
        }

        $envKey = env('GEMINI_API_KEY');
        if (!empty($envKey) && $envKey !== 'your_gemini_api_key_here') {
            return trim($envKey);
        }

        return null;
    }

    /**
     * Normalisasi nama model agar selalu menggunakan generasi model Gemini yang aktif
     */
    public static function normalizeModel(?string $model): string
    {
        if (empty($model)) {
            return 'gemini-3.5-flash-lite';
        }

        return match ($model) {
            'gemini-1.5-flash', 'gemini-1.5-pro', 'gemini-2.0-flash', 'gemini-2.5-flash', 'gemini-2.0-flash-lite' => 'gemini-3.5-flash-lite',
            default => $model,
        };
    }

    /**
     * Dapatkan Model Gemini yang dipilih (default: gemini-3.5-flash-lite)
     */
    public static function getActiveModel(): string
    {
        return self::normalizeModel(AppSetting::get('gemini_model', 'gemini-3.5-flash-lite'));
    }

    /**
     * Uji Koneksi API Google Gemini secara langsung
     */
    public static function testApiConnection(?string $apiKey = null, ?string $model = null): array
    {
        $key = $apiKey ?: self::getActiveApiKey();
        $targetModel = self::normalizeModel($model ?: self::getActiveModel());

        if (empty($key)) {
            return [
                'success' => false,
                'message' => 'API Key belum diisi atau belum tersimpan.',
                'latency' => 0,
            ];
        }

        $startTime = microtime(true);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(10)->post("https://generativelanguage.googleapis.com/v1beta/models/{$targetModel}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'role'  => 'user',
                        'parts' => [
                            ['text' => 'Halo Google Gemini. Ini adalah uji verifikasi API Key dari sistem UPTD SDN Kebonagung Pasuruan. Balas dalam 1 kalimat pendek konfirmasi.'],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature'     => 0.2,
                    'maxOutputTokens' => 50,
                ],
            ]);

            $latency = round((microtime(true) - $startTime) * 1000);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Koneksi berhasil diverifikasi.';

                // Simpan status sukses ke database
                AppSetting::set('gemini_status', 'active', 'ai', 'Status koneksi API Gemini');
                AppSetting::set('gemini_last_tested_at', now()->toDateTimeString(), 'ai', 'Waktu uji koneksi terakhir');

                return [
                    'success' => true,
                    'message' => 'Koneksi API Google Gemini Terhubung Sukses!',
                    'reply'   => trim($reply),
                    'latency' => $latency,
                    'model'   => $targetModel,
                ];
            }

            $errorData = $response->json();
            $errorMessage = $errorData['error']['message'] ?? 'Kode HTTP ' . $response->status();

            return [
                'success' => false,
                'message' => 'Gagal terhubung ke Google Gemini: ' . $errorMessage,
                'latency' => $latency,
            ];

        } catch (\Throwable $e) {
            $latency = round((microtime(true) - $startTime) * 1000);
            return [
                'success' => false,
                'message' => 'Pengecualian jaringan/koneksi: ' . $e->getMessage(),
                'latency' => $latency,
            ];
        }
    }

    /**
     * Dapatkan ringkasan metrik kesiswaan dan presensi untuk prompt AI
     */
    public static function getSchoolContextData(): array
    {
        $today = Carbon::today('Asia/Jakarta');
        $totalStudents = Student::where('status', 'active')->count();
        $totalClasses = Classroom::count();

        $todayAttendances = Attendance::today()->with('student.classroom')->get();
        $presentCount = $todayAttendances->where('status', 'Hadir')->count();
        $lateCount = $todayAttendances->where('status', 'Terlambat')->count();
        $gatepassCount = $todayAttendances->where('gate_pass_active', true)->count();

        // Cari siswa yang terlambat hari ini
        $lateStudents = $todayAttendances->where('status', 'Terlambat')->map(function ($att) {
            return [
                'nama'   => $att->student?->name ?? 'Siswa',
                'nisn'   => $att->nisn,
                'kelas'  => $att->student?->classroom?->code ?? '-',
                'level'  => $att->late_level ?? 'T-1',
                'menit'  => $att->late_minutes,
                'alasan' => $att->notes,
            ];
        })->values()->toArray();

        // Rombel yang sudah melakukan presensi hari ini
        $presentClasses = [];
        foreach ($todayAttendances as $att) {
            $code = $att->student?->classroom?->code;
            if ($code) {
                $presentClasses[$code] = ($presentClasses[$code] ?? 0) + 1;
            }
        }

        return [
            'total_students'  => $totalStudents,
            'total_classes'   => $totalClasses,
            'present_count'   => $presentCount,
            'late_count'      => $lateCount,
            'gatepass_count'  => $gatepassCount,
            'attendance_rate' => $totalStudents > 0 ? round(($presentCount + $lateCount) / $totalStudents * 100, 1) : 0,
            'late_students'   => $lateStudents,
            'present_classes' => $presentClasses,
            'tanggal'         => $today->translatedFormat('l, d F Y'),
        ];
    }

    /**
     * Mesin Rekomendasi Pedagogis Rule-Based (Fallback Cerdas Tanpa Kuota / Offline)
     */
    public static function generateRuleBasedAnalysis(string $promptType = 'general', ?array $context = null): string
    {
        $ctx = $context ?? self::getSchoolContextData();
        $rate = $ctx['attendance_rate'];
        $late = $ctx['late_count'];
        $total = $ctx['total_students'];

        switch ($promptType) {
            case 'summary':
                return "Pada hari {$ctx['tanggal']}, tingkat kehadiran siswa SDN Kebonagung mencapai **{$rate}%** dari total {$total} peserta didik. Tercatat sebanyak **{$late} siswa terlambat** dan {$ctx['gatepass_count']} siswa mengajukan Digital Gate Pass. Secara umum iklim kedisiplinan pagi hari terkategori **" . ($rate >= 95 ? "Sangat Baik" : "Perlu Pendampingan") . "**.";

            case 'risk':
                if (empty($ctx['late_students'])) {
                    return "Berdasarkan evaluasi sistem realtime, tidak ditemukan anomali atau siswa dengan keterlambatan berulang hari ini. Seluruh rombel binaan 1A s/d 6E terpantau mematuhi tata tertib jam masuk sekolah.";
                }
                $list = collect($ctx['late_students'])->take(4)->map(fn($s) => "• **{$s['nama']}** (Kelas {$s['kelas']}): Terlambat {$s['level']} (+{$s['menit']} menit)")->implode("\n");
                return "Terdeteksi **{$late} siswa** memerlukan perhatian kedisiplinan hari ini:\n{$list}\n\n**Rekomendasi Pedagogik**: Wali kelas disarankan melakukan dialog empatik saat jam istirahat untuk mengidentifikasi kendala transportasi atau jam tidur siswa di rumah.";

            case 'draft_sp':
                if (empty($ctx['late_students'])) {
                    return "ℹ️ **INFORMASI**: Tidak ada siswa yang tercatat terlambat gerbang pada hari ini. Draf Surat Pemberitahuan Kedisiplinan (SP) hanya dapat diterbitkan apabila terdapat siswa dengan catatan keterlambatan jam masuk sekolah.";
                }
                $firstLate = $ctx['late_students'][0];
                return "📄 **DRAF SURAT PEMBERITAHUAN KEDISIPLINAN (SP-1)**\n\nNomor: 421.2/SP-01/SDN.KBG/" . date('Y') . "\nKepada Yth. Orang Tua / Wali dari: **{$firstLate['nama']}** (NISN: {$firstLate['nisn']})\nKelas: {$firstLate['kelas']} UPTD SDN Kebonagung\n\nDengan hormat, kami menginformasikan catatan keterlambatan tap gerbang ananda. Kami mengharapkan kerja sama Bapak/Ibu untuk mendampingi ananda hadir sebelum pukul 07:00 WIB demi kelancaran kegiatan belajar mengajar.";

            case 'draft_wa':
                if (empty($ctx['late_students'])) {
                    return "ℹ️ **INFORMASI**: Tidak ada siswa yang tercatat terlambat hari ini. Seluruh siswa terpantau hadir tepat waktu atau belum ada rekaman keterlambatan gerbang.";
                }
                $firstLate = $ctx['late_students'][0];
                return "💬 **DRAF PESAN WHATSAPP SANTUN WALI KELAS**\n\n*Assalamu'alaikum Wr. Wb. Selamat siang Bapak/Ibu wali dari Ananda {$firstLate['nama']} (Kelas {$firstLate['kelas']}).*\n\nSemoga Bapak/Ibu sekeluarga senantiasa sehat. Kami dari pihak sekolah izin mengabarkan bahwa ananda hari ini tiba di sekolah dengan catatan keterlambatan gerbang. Mohon bantuan Bapak/Ibu di rumah agar ananda dapat berangkat lebih awal esok pagi ya. Terima kasih banyak atas perhatian dan kerja samanya. 🙏";

            case 'pedagogic':
            default:
                if (stripos($promptType, 'kehadiran') !== false || stripos($promptType, 'presensi') !== false || stripos($promptType, 'absen') !== false || (isset($ctx['query']) && (stripos($ctx['query'], 'kehadiran') !== false || stripos($ctx['query'], 'presensi') !== false))) {
                    $activeClasses = !empty($ctx['present_classes']) ? implode(', ', array_keys($ctx['present_classes'])) : 'Belum ada rombel';
                    return "📊 **ANALISIS REAL-TIME TINGKAT KEHADIRAN SISWA HARI INI ({$ctx['tanggal']})**\n\n" .
                           "• **Total Peserta Didik Aktif**: {$ctx['total_students']} siswa (28 Rombel)\n" .
                           "• **Siswa Hadir Tepat Waktu**: {$ctx['present_count']} siswa\n" .
                           "• **Siswa Terlambat**: {$ctx['late_count']} siswa\n" .
                           "• **Izin Keluar Kampus (Gate Pass)**: {$ctx['gatepass_count']} siswa\n" .
                           "• **Rasio Kehadiran Efektif**: **{$ctx['attendance_rate']}%**\n" .
                           "• **Rombel yang Sudah Scan**: {$activeClasses}\n\n" .
                           "**Catatan Analisis**: " . ($ctx['present_count'] > 0 ? "Presensi gerbang hari ini telah mulai terekam di sistem." : "Belum ada rekaman presensi masuk gerbang untuk hari ini.") . " Tim piket gerbang disarankan terus memantau arus kedatangan siswa.";
                }

                return "💡 **REKOMENDASI PENDEKATAN DISIPLIN POSITIF RAMAH ANAK**\n\n1. **Apresiasi Murid Tepat Waktu**: Berikan apresiasi karakter bagi siswa yang konsisten hadir sebelum 06:45 WIB.\n2. **Identifikasi Akar Masalah Keterlambatan**: Pisahkan antara faktor kemalasan dengan faktor eksternal (jarak tempuh, hujan, antar jemput adik).\n3. **Pendekatan Restitusi**: Bimbing siswa memahami pentingnya waktu tanpa rasa malu atau hukuman fisik di depan teman-temannya.";
        }
    }

    /**
     * Panggil Google Gemini API untuk analisis cerdas
     */
    public static function askGemini(string $userPrompt, string $promptType = 'custom'): string
    {
        $apiKey = self::getActiveApiKey();
        $model = self::getActiveModel();
        $ctx = self::getSchoolContextData();
        $ctx['query'] = $userPrompt;

        // Jika API Key belum dikonfigurasi, gunakan mesin rule-based cerdas
        if (empty($apiKey)) {
            return self::generateRuleBasedAnalysis($promptType, $ctx);
        }

        try {
            $presentSummary = $ctx['present_count'] > 0
                ? "Tercatat {$ctx['present_count']} siswa telah hadir hari ini (termasuk kelas: " . implode(', ', array_slice(array_keys($ctx['present_classes'] ?? []), 0, 5)) . ")."
                : "Belum ada rekaman siswa yang hadir hari ini.";

            $systemInstruction = "Anda adalah Asisten Pedagogik & Analisis Kesiswaan AI Resmi untuk UPTD SDN Kebonagung Kota Pasuruan (Jawa Timur). Nada bicara Anda empatik, profesional, ramah pendidik, dan menjunjung tinggi prinsip Disiplin Positif Sekolah Ramah Anak. Konteks sekolah saat ini: Tanggal {$ctx['tanggal']}, Total siswa aktif {$ctx['total_students']}, Siswa hadir {$ctx['present_count']}, Tingkat kehadiran {$ctx['attendance_rate']}%, Siswa terlambat {$ctx['late_count']}. {$presentSummary} Jawablah pertanyaan pengguna dengan mengacu pada data real-time tersebut secara cerdas, ringkas maksimal 3-4 paragraf yang langsung dapat dipraktikkan oleh Kepala Sekolah dan Guru.";

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(25)->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'role'  => 'user',
                        'parts' => [
                            ['text' => "{$systemInstruction}\n\nPermintaan pengguna: {$userPrompt}"],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature'     => 0.7,
                    'maxOutputTokens' => 600,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $aiText = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if (!empty($aiText)) {
                    return $aiText;
                }
            }

            Log::warning('Gemini API call returned non-successful status: ' . $response->status());
            return self::generateRuleBasedAnalysis($promptType, $ctx);

        } catch (\Throwable $e) {
            Log::error('Gemini API Exception: ' . $e->getMessage());
            return self::generateRuleBasedAnalysis($promptType, $ctx);
        }
    }
}
