<?php

namespace App\Mail;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentAttendanceNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Attendance $attendance,
        public Student $student,
        public string $type = 'masuk'
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $studentName = $this->student->name;
        $status = $this->attendance->status;

        $subject = match ($status) {
            'Hadir'     => "[STAR-KIDS] Ananda {$studentName} Telah Hadir di Sekolah (Tepat Waktu)",
            'Terlambat' => "[STAR-KIDS] Pemberitahuan: Ananda {$studentName} Terlambat Hadir ({$this->attendance->late_level})",
            'Izin'      => "[STAR-KIDS] Pemberitahuan: Izin Keluar Gerbang (Gate Pass) Ananda {$studentName}",
            default     => "[STAR-KIDS] Laporan Presensi Siswa: {$studentName} ({$status})",
        };

        if ($this->attendance->checkout_time && $this->type === 'pulang') {
            $subject = "[STAR-KIDS] Ananda {$studentName} Telah Presensi Pulang Sekolah";
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.attendance_notification',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
