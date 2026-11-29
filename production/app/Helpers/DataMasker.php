<?php

namespace App\Helpers;

class DataMasker
{
    /**
     * Samarkan Nomor Telepon (ISO 27701 & UU PDP No. 27/2022)
     * Contoh: 081234567890 -> 0812****7890
     */
    public static function phone(?string $phone): string
    {
        if (empty($phone)) {
            return '-';
        }

        $clean = trim($phone);
        $len = strlen($clean);

        if ($len <= 4) {
            return $clean;
        }

        if ($len <= 7) {
            return substr($clean, 0, 2) . '***' . substr($clean, -2);
        }

        if ($len <= 10) {
            return substr($clean, 0, 3) . '****' . substr($clean, -3);
        }

        // Nomor telepon standar Indonesia (11 - 14 digit)
        return substr($clean, 0, 4) . '****' . substr($clean, -4);
    }

    /**
     * Samarkan NIK / NIP / NUPTK (16-18 Digit)
     * Contoh: 3575012345670001 -> 357501******0001
     * Contoh NIP: 198708222019031004 -> 198708********1004
     */
    public static function nik(?string $identifier): string
    {
        if (empty($identifier)) {
            return '-';
        }

        $clean = trim($identifier);
        $len = strlen($clean);

        if ($len <= 8) {
            return substr($clean, 0, 2) . '****' . substr($clean, -2);
        }

        if ($len === 16) {
            // NIK KTP: 6 digit kode wilayah depan, 6 digit tengah bintang, 4 digit belakang
            return substr($clean, 0, 6) . '******' . substr($clean, -4);
        }

        if ($len >= 18) {
            // NIP ASN 18 digit: 6 digit awal, bintang tengah, 4 digit akhir
            return substr($clean, 0, 6) . '********' . substr($clean, -4);
        }

        return substr($clean, 0, 4) . str_repeat('*', $len - 8) . substr($clean, -4);
    }

    /**
     * Samarkan NISN Siswa (10 Digit)
     * Contoh: 0071234567 -> 007****567
     */
    public static function nisn(?string $nisn): string
    {
        if (empty($nisn)) {
            return '-';
        }

        $clean = trim($nisn);
        $len = strlen($clean);

        if ($len === 10) {
            return substr($clean, 0, 3) . '****' . substr($clean, -3);
        }

        if ($len > 6) {
            return substr($clean, 0, 3) . str_repeat('*', $len - 6) . substr($clean, -3);
        }

        return $clean;
    }

    /**
     * Samarkan Alamat Email
     * Contoh: wahyu.agung@gmail.com -> w***g@gmail.com
     */
    public static function email(?string $email): string
    {
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email ?? '-';
        }

        [$username, $domain] = explode('@', $email, 2);
        $userLen = strlen($username);

        if ($userLen <= 2) {
            $maskedUser = $username[0] . '*';
        } elseif ($userLen <= 4) {
            $maskedUser = $username[0] . '**' . $username[$userLen - 1];
        } else {
            $maskedUser = $username[0] . '***' . $username[$userLen - 1];
        }

        return $maskedUser . '@' . $domain;
    }

    /**
     * Sensor Otomatis Teks Log Audit yang Mengandung Nomor Telepon / NIP
     */
    public static function maskSensitiveText(?string $text): string
    {
        if (empty($text)) {
            return '';
        }

        // Deteksi pola nomor telepon (08xx atau 628xx panjang 10-14 digit)
        $masked = preg_replace_callback('/(\b(?:08|\+?628)[0-9]{8,12}\b)/', function ($matches) {
            return self::phone($matches[0]);
        }, $text);

        // Deteksi pola NIK KTP (16 digit) atau NIP ASN (18 digit)
        $masked = preg_replace_callback('/(\b[0-9]{16,18}\b)/', function ($matches) {
            return self::nik($matches[0]);
        }, $masked);

        return $masked;
    }
}
