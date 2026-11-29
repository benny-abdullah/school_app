<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class DatabaseBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:backup-snapshot 
                            {--type=automated_daily : Tipe cadangan (automated_daily, manual_snapshot)} 
                            {--notes= : Catatan tambahan snapshot}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Buat snapshot cadangan basis data terkompresi & terverifikasi SHA-256 (ISO 27001 A.8.13)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $type = $this->option('type') ?: 'automated_daily';
        $notes = $this->option('notes') ?: 'Dibuat otomatis oleh cron scheduler sistem STAR-KIDS';

        $this->info("Memulai pembuatan snapshot cadangan basis data ({$type})...");

        try {
            $backup = BackupService::createBackup(null, $type, $notes);

            $this->info("✅ Snapshot cadangan berhasil dibuat!");
            $this->table(
                ['Parameter', 'Nilai'],
                [
                    ['Nama Berkas', $backup->filename],
                    ['Ukuran Berkas', $backup->readable_size . " ({$backup->file_size} bytes)"],
                    ['Jumlah Tabel', $backup->tables_count . ' tabel'],
                    ['Jumlah Baris', $backup->records_count . ' baris'],
                    ['Tipe Cadangan', $backup->type_label],
                    ['Checksum SHA-256', $backup->checksum],
                    ['Waktu Selesai', $backup->created_at->format('Y-m-d H:i:s') . ' WIB'],
                ]
            );

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("❌ Gagal membuat snapshot cadangan: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
