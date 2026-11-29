<?php

namespace App\Jobs;

use App\Mail\StudentAttendanceNotificationMail;
use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendAttendanceNotificationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Jumlah percobaan maksimal jika terjadi kegagalan jaringan
     */
    public int $tries = 3;

    /**
     * Waktu tunda sebelum retry (detik)
     */
    public int $backoff = 10;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Attendance $attendance,
        public Student $student,
        public string $recipientEmail,
        public string $type = 'masuk'
    ) {}

    /**
     * Eksekusi pengiriman email asinkronus (di background worker)
     */
    public function handle(): void
    {
        if (empty($this->recipientEmail) || !filter_var($this->recipientEmail, FILTER_VALIDATE_EMAIL)) {
            Log::info("Skip sending attendance email: invalid recipient [{$this->recipientEmail}] for student ID {$this->student->id}");
            return;
        }

        try {
            Mail::to($this->recipientEmail)
                ->send(new StudentAttendanceNotificationMail($this->attendance, $this->student, $this->type));

            Log::info("Attendance email successfully sent to {$this->recipientEmail} for student {$this->student->name} ({$this->attendance->status})");

            ActivityLog::record(
                'EMAIL_NOTIF_SENT',
                'Notifikasi Presensi',
                "Email notifikasi kehadiran ananda {$this->student->name} ({$this->attendance->status}) berhasil dikirim ke {$this->recipientEmail}",
                [
                    'student_id'      => $this->student->id,
                    'nisn'            => $this->student->nisn,
                    'status'          => $this->attendance->status,
                    'recipient_email' => $this->recipientEmail,
                ]
            );
        } catch (Throwable $e) {
            Log::error("Failed to send attendance email to {$this->recipientEmail}: " . $e->getMessage());
            report($e);
            
            // Lempar kembali error jika masih dalam batas retry
            if ($this->attempts() < $this->tries) {
                throw $e;
            }
        }
    }

    /**
     * Handle job failure
     */
    public function failed(?Throwable $exception): void
    {
        Log::warning("Job SendAttendanceNotificationEmail permanently failed for {$this->recipientEmail}: " . ($exception?->getMessage() ?? 'Unknown error'));
    }
}
