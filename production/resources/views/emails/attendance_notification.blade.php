<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Presensi Siswa - STAR-KIDS SDN Kebonagung</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; color: #1e293b;">

    <!-- Wrapper Table -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f1f5f9; padding: 24px 12px;">
        <tr>
            <td align="center">
                <!-- Main Container (Max 600px) -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 580px; background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    
                    <!-- Header Sekolah -->
                    <tr>
                        <td style="background-color: #0f172a; padding: 24px 28px; text-align: center;">
                            <div style="display: inline-block; vertical-align: middle;">
                                <div style="color: #ffffff; font-size: 15pt; font-weight: 900; letter-spacing: 0.5px; text-transform: uppercase;">
                                    STAR-KIDS SDN KEBONAGUNG
                                </div>
                                <div style="color: #94a3b8; font-size: 9pt; margin-top: 4px; font-weight: 500;">
                                    Sistem Tata Tertib & Apresiasi Karakter Digital Siswa
                                </div>
                                <div style="color: #f43f5e; font-size: 8pt; font-weight: bold; margin-top: 2px;">
                                    UPTD SDN KEBONAGUNG KOTA PASURUAN
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 28px 28px 20px 28px;">
                            
                            <!-- Salam Pembuka -->
                            <div style="font-size: 11pt; color: #334155; margin-bottom: 16px;">
                                Yth. Bapak/Ibu Wali Murid dari <strong>{{ $student->name }}</strong>,
                            </div>
                            <div style="font-size: 10pt; color: #475569; line-height: 1.5; margin-bottom: 20px;">
                                Melalui surel resmi ini, kami menginformasikan pencatatan kehadiran ananda di pos gerbang sekolah terpadu dengan rincian sebagai berikut:
                            </div>

                            @php
                                $status = $attendance->status;
                                $isPulang = ($type === 'pulang') || !empty($attendance->checkout_time);
                                
                                $statusLower = strtolower($status ?? '');
                                
                                if ($isPulang && $attendance->checkout_time) {
                                    $boxBg = '#faf5ff';
                                    $boxBorder = '#d8b4fe';
                                    $textColor = '#6b21a8';
                                    $badgeText = 'PRESENSI PULANG SEKOLAH';
                                    $iconEmoji = '🎒';
                                    $timeLabel = $attendance->checkout_time;
                                } elseif ($statusLower === 'hadir') {
                                    $boxBg = '#ecfdf5';
                                    $boxBorder = '#6ee7b7';
                                    $textColor = '#065f46';
                                    $badgeText = 'HADIR TEPAT WAKTU (ON-TIME)';
                                    $iconEmoji = '✅';
                                    $timeLabel = $attendance->checkin_time;
                                } elseif ($statusLower === 'terlambat') {
                                    $boxBg = '#fffbeb';
                                    $boxBorder = '#fcd34d';
                                    $textColor = '#92400e';
                                    $badgeText = 'TERLAMBAT MASUK (' . ($attendance->late_level ?? 'T-1') . ')';
                                    $iconEmoji = '⚠️';
                                    $timeLabel = $attendance->checkin_time . ' (+' . $attendance->late_minutes . ' mnt)';
                                } elseif ($statusLower === 'izin') {
                                    $boxBg = '#eff6ff';
                                    $boxBorder = '#93c5fd';
                                    $textColor = '#1e40af';
                                    $badgeText = 'DIGITAL GATE PASS (IZIN KELUAR)';
                                    $iconEmoji = '🚪';
                                    $timeLabel = $attendance->gate_pass_time ?? $attendance->checkin_time;
                                } else {
                                    $boxBg = '#f8fafc';
                                    $boxBorder = '#cbd5e1';
                                    $textColor = '#334155';
                                    $badgeText = strtoupper($status);
                                    $iconEmoji = '📋';
                                    $timeLabel = $attendance->checkin_time ?? '-';
                                }
                            @endphp

                            <!-- Hero Status Box -->
                            <div style="background-color: {{ $boxBg }}; border: 1.5px solid {{ $boxBorder }}; border-radius: 12px; padding: 18px 20px; text-align: center; margin-bottom: 24px;">
                                <div style="font-size: 24pt; line-height: 1; margin-bottom: 6px;">{{ $iconEmoji }}</div>
                                <div style="font-size: 12pt; font-weight: 900; color: {{ $textColor }}; letter-spacing: 0.5px; text-transform: uppercase;">
                                    {{ $badgeText }}
                                </div>
                                <div style="font-size: 13pt; font-weight: 800; font-family: monospace; color: {{ $textColor }}; margin-top: 6px;">
                                    Waktu: {{ $timeLabel }}
                                </div>
                                @if($status === 'Terlambat')
                                    <div style="font-size: 8.5pt; color: #b45309; margin-top: 4px; font-weight: 600;">
                                        Batas jam masuk tepat waktu sekolah adalah pukul 07:00:00 WIB.
                                    </div>
                                @elseif($status === 'Izin' && !empty($attendance->gate_pass_reason))
                                    <div style="font-size: 8.5pt; color: #1d4ed8; margin-top: 4px; font-weight: 600;">
                                        Alasan: {{ $attendance->gate_pass_reason }}
                                    </div>
                                @endif
                            </div>

                            <!-- Detail Rombel & Kesiswaan Table -->
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 9.5pt; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #64748b; width: 40%; font-weight: 600;">Nama Lengkap Siswa</td>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; font-weight: 800;">{{ $student->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #64748b; font-weight: 600;">NISN Siswa</td>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; font-family: monospace; font-weight: 700;">{{ $student->nisn }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #64748b; font-weight: 600;">Kelas / Rombel</td>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; font-weight: 700;">
                                        Kelas {{ $student->classroom?->code ?? '-' }} ({{ $student->classroom?->name ?? 'UPTD SDN Kebonagung' }})
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #64748b; font-weight: 600;">Wali Kelas Binaan</td>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; font-weight: 700;">
                                        {{ $student->classroom?->homeroom_teacher ?? 'Dewan Guru SDN Kebonagung' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #64748b; font-weight: 600;">Tanggal Presensi</td>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; font-weight: 700;">
                                        {{ \Carbon\Carbon::parse($attendance->date)->locale('id')->translatedFormat('l, d F Y') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #64748b; font-weight: 600;">Metode Pemindaian</td>
                                    <td style="padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; font-weight: 600;">
                                        @if($attendance->method === 'barcode_usb')
                                            Mesin Pemindai Laser USB Gerbang
                                        @elseif($attendance->method === 'camera_qr')
                                            Kamera WebRTC Berkecepatan Tinggi
                                        @else
                                            Verifikasi Input Manual Pos Satpam
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 10px; color: #64748b; font-weight: 600;">Saldo Poin Karakter</td>
                                    <td style="padding: 8px 10px; color: #15803d; font-weight: 800;">
                                        {{ $student->point_balance ?? 100 }} Poin Karakter Siswa
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <div style="text-align: center; margin: 28px 0 16px 0;">
                                <a href="{{ url('/ortu/dashboard') }}" target="_blank" 
                                   style="background-color: #e11d48; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 10px; font-size: 10pt; font-weight: bold; display: inline-block; box-shadow: 0 4px 6px -1px rgba(225, 29, 72, 0.3);">
                                    Buka Portal Monitoring Orang Tua &rarr;
                                </a>
                            </div>

                            <div style="font-size: 8.5pt; color: #94a3b8; text-align: center; line-height: 1.4;">
                                Anda dapat memantau akumulasi kehadiran bulanan, riwayat prestasi, dan buku saku karakter anak melalui portal di atas dengan login menggunakan nomor NISN ananda.
                            </div>

                        </td>
                    </tr>

                    <!-- Footer Resmi -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 28px; border-top: 1px solid #e2e8f0; text-align: center;">
                            <div style="font-size: 9pt; font-weight: bold; color: #334155;">
                                UPTD SDN KEBONAGUNG KOTA PASURUAN
                            </div>
                            <div style="font-size: 8pt; color: #64748b; margin-top: 2px;">
                                Jl. Panglima Sudirman No. 120, Purworejo, Kec. Purworejo, Kota Pasuruan, Jawa Timur 67116
                            </div>
                            <div style="font-size: 7.5pt; color: #94a3b8; margin-top: 10px; line-height: 1.4;">
                                Surel ini diterbitkan secara otomatis oleh sistem presensi digital sekolah. Mohon untuk tidak membalas langsung ke alamat surel ini.<br>
                                Privasi data kontak Anda terlindungi sesuai ketentuan Undang-Undang Perlindungan Data Pribadi (UU PDP No. 27/2022).
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
