<?php

namespace App\Jobs;

use App\Models\Attendance;
use App\Models\WhatsappLog;
use App\Services\FonnteService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWhatsappNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [30, 60, 120];

    public function __construct(
        public Attendance $attendance
    ) {}

    public function handle(FonnteService $fonnte): void
    {
        $attendance = $this->attendance->load('student.classroom');
        $student = $attendance->student;

        if (!$student || !$student->parent_phone) {
            Log::info("No parent phone for student {$student->name}");
            return;
        }

        $message = $this->buildMessage($attendance, $student);

        // Create log entry
        $log = WhatsappLog::create([
            'attendance_id' => $attendance->id,
            'phone' => $student->parent_phone,
            'message' => $message,
            'status' => 'pending',
        ]);

        // Send message
        $result = $fonnte->sendMessage($student->parent_phone, $message);

        // Update log
        $log->update([
            'status' => $result['success'] ? 'sent' : 'failed',
            'response' => json_encode($result['response'] ?? $result['message']),
        ]);

        // Update attendance
        if ($result['success']) {
            $attendance->update(['whatsapp_sent' => true]);
        }
    }

    protected function buildMessage(Attendance $attendance, $student): string
    {
        $statusEmoji = match ($attendance->status) {
            'hadir' => '✅',
            'terlambat' => '⚠️',
            default => '📋',
        };

        $className = $student->classroom->name ?? '-';

        return <<<MSG
        {$statusEmoji} *SmartFace Attendance*

        Yth. Orang Tua/Wali dari *{$student->name}*,

        Kami informasikan bahwa putra/putri Anda telah terdeteksi di sekolah:

        📝 *Nama*: {$student->name}
        🏫 *Kelas*: {$className}
        📅 *Tanggal*: {$attendance->date->format('d/m/Y')}
        🕐 *Jam Masuk*: {$attendance->check_in_time}
        📊 *Status*: {$attendance->status}

        Terima kasih.
        _Pesan ini dikirim otomatis oleh sistem SmartFace Attendance._
        MSG;
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("Failed to send WhatsApp for attendance #{$this->attendance->id}: {$exception->getMessage()}");
    }
}
