<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Backup;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Exception;

class BackupService
{
    /**
     * Buat Snapshot Cadangan Basis Data MySQL (ISO/IEC 27001:2022 Klausul A.8.13)
     */
    public static function createBackup(?int $userId = null, string $type = 'manual_snapshot', ?string $notes = null): Backup
    {
        $databaseName = DB::connection()->getDatabaseName();
        $timestamp = Carbon::now('Asia/Jakarta')->format('Ymd_His');
        $randomSuffix = bin2hex(random_bytes(3));
        $filename = "backup_{$databaseName}_{$timestamp}_{$randomSuffix}.sql.gz";
        $storageDir = 'backups';
        $filePath = "{$storageDir}/{$filename}";

        // Pastikan direktori penyimpanan ada
        if (!Storage::disk('local')->exists($storageDir)) {
            Storage::disk('local')->makeDirectory($storageDir);
        }

        $pdo = DB::connection()->getPdo();
        $tables = DB::connection()->select('SHOW FULL TABLES WHERE Table_Type = "BASE TABLE"');
        $tableKey = "Tables_in_{$databaseName}";

        $dumpHeader = "-- ========================================================\n";
        $dumpHeader .= "-- UPTD SDN KEBONAGUNG KOTA PASURUAN - STAR-KIDS SYSTEM\n";
        $dumpHeader .= "-- ISO/IEC 27001:2022 KLAUSUL A.8.13 DATABASE SNAPSHOT\n";
        $dumpHeader .= "-- Basis Data   : {$databaseName}\n";
        $dumpHeader .= "-- Tanggal/Jam  : " . Carbon::now('Asia/Jakarta')->toDateTimeString() . " WIB\n";
        $dumpHeader .= "-- Tipe Cadangan: {$type}\n";
        $dumpHeader .= "-- ========================================================\n\n";
        $dumpHeader .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $dumpHeader .= "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n";
        $dumpHeader .= "SET NAMES utf8mb4;\n\n";

        $sqlContent = $dumpHeader;
        $totalTables = 0;
        $totalRecords = 0;

        foreach ($tables as $tableObj) {
            $tableName = $tableObj->$tableKey ?? reset($tableObj);
            
            // Jangan backup tabel sessions dan cache_locks untuk efisiensi
            if (in_array($tableName, ['sessions', 'cache_locks'])) {
                continue;
            }

            $totalTables++;

            // 1. Skema Tabel DDL
            $createTableQuery = DB::connection()->select("SHOW CREATE TABLE `{$tableName}`");
            $createTableSql = $createTableQuery[0]->{'Create Table'} ?? '';

            $sqlContent .= "-- --------------------------------------------------------\n";
            $sqlContent .= "-- Struktur tabel untuk `{$tableName}`\n";
            $sqlContent .= "-- --------------------------------------------------------\n";
            $sqlContent .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
            $sqlContent .= $createTableSql . ";\n\n";

            // 2. Data Record Tabel
            $rowCount = DB::table($tableName)->count();
            if ($rowCount > 0) {
                $sqlContent .= "-- Dumping data untuk tabel `{$tableName}` ({$rowCount} baris)\n";
                $sqlContent .= "LOCK TABLES `{$tableName}` WRITE;\n";

                // Ambil data dalam batch per 500 baris agar hemat memori
                DB::table($tableName)->orderBy(DB::raw('1'))->chunk(500, function ($rows) use (&$sqlContent, $tableName, &$totalRecords, $pdo) {
                    $insertValues = [];
                    foreach ($rows as $row) {
                        $totalRecords++;
                        $values = [];
                        foreach ((array) $row as $val) {
                            if (is_null($val)) {
                                $values[] = 'NULL';
                            } elseif (is_numeric($val) && !is_string($val)) {
                                $values[] = $val;
                            } else {
                                $values[] = $pdo->quote((string) $val);
                            }
                        }
                        $insertValues[] = '(' . implode(', ', $values) . ')';
                    }

                    if (!empty($insertValues)) {
                        $sqlContent .= "INSERT INTO `{$tableName}` VALUES\n" . implode(",\n", $insertValues) . ";\n";
                    }
                });

                $sqlContent .= "UNLOCK TABLES;\n\n";
            }
        }

        $sqlContent .= "SET FOREIGN_KEY_CHECKS=1;\n";
        $sqlContent .= "-- Selesai Snapshot Cadangan Basis Data (" . Carbon::now('Asia/Jakarta')->toDateTimeString() . " WIB)\n";

        // Kompresi dengan GZIP
        $compressedData = gzencode($sqlContent, 9);
        Storage::disk('local')->put($filePath, $compressedData);

        $fileSize = strlen($compressedData);
        $checksum = hash('sha256', $compressedData);

        $backup = Backup::create([
            'filename'      => $filename,
            'disk'          => 'local',
            'file_path'     => $filePath,
            'file_size'     => $fileSize,
            'type'          => $type,
            'status'        => 'completed',
            'checksum'      => $checksum,
            'tables_count'  => $totalTables,
            'records_count' => $totalRecords,
            'created_by'    => $userId,
            'notes'         => $notes,
        ]);

        ActivityLog::record(
            'CREATE_DATABASE_BACKUP',
            'Keamanan & Backup ISO 27001',
            "Membuat snapshot cadangan basis data ({$backup->readable_size}, {$totalTables} tabel, {$totalRecords} baris, SHA256: " . substr($checksum, 0, 12) . "...)"
        );

        return $backup;
    }

    /**
     * Pulihkan Basis Data dari Snapshot Cadangan (Disaster Recovery)
     */
    public static function restoreBackup(Backup $backup, ?int $userId = null): bool
    {
        if (!Storage::disk($backup->disk)->exists($backup->file_path)) {
            throw new Exception("Berkas cadangan {$backup->filename} tidak ditemukan di disk penyimpanan.");
        }

        // Verifikasi integritas checksum SHA-256 (Anti-Tampering)
        if (!$backup->verifyIntegrity()) {
            throw new Exception("Verifikasi integritas gagal! Berkas cadangan {$backup->filename} terindikasi rusak atau dimodifikasi.");
        }

        // LANGKAH AMAN: Buat cadangan penyelamatan otomatis sebelum proses restore (Pre-Restore Safety Snapshot)
        if ($backup->type !== 'pre_restore_backup') {
            self::createBackup(
                $userId,
                'pre_restore_backup',
                "Cadangan otomatis pra-pemulihan sebelum restore snapshot {$backup->filename}"
            );
        }

        $compressedContent = Storage::disk($backup->disk)->get($backup->file_path);
        $sqlContent = @gzdecode($compressedContent);

        if ($sqlContent === false) {
            // Jika bukan gzip, coba baca plain text
            $sqlContent = $compressedContent;
        }

        if (empty($sqlContent)) {
            throw new Exception("Isi berkas cadangan kosong atau gagal didekompresi.");
        }

        // Eksekusi pemulihan basis data
        DB::connection()->getPdo()->setAttribute(\PDO::ATTR_EMULATE_PREPARES, true);
        DB::unprepared($sqlContent);

        ActivityLog::record(
            'RESTORE_DATABASE_BACKUP',
            'Keamanan & Backup ISO 27001',
            "Memulihkan sistem dari snapshot: {$backup->filename} (Ukuran: {$backup->readable_size})"
        );

        return true;
    }

    /**
     * Hapus Berkas Snapshot Cadangan
     */
    public static function deleteBackup(Backup $backup): bool
    {
        if (Storage::disk($backup->disk)->exists($backup->file_path)) {
            Storage::disk($backup->disk)->delete($backup->file_path);
        }

        $filename = $backup->filename;
        $backup->delete();

        ActivityLog::record(
            'DELETE_DATABASE_BACKUP',
            'Keamanan & Backup ISO 27001',
            "Menghapus berkas snapshot cadangan: {$filename}"
        );

        return true;
    }
}
