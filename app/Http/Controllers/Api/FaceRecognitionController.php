<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsappNotification;
use App\Models\Attendance;
use App\Models\FaceEncoding;
use App\Models\Student;
use Illuminate\Http\Request;

class FaceRecognitionController extends Controller
{
    /**
     * Get all face descriptors for client-side matching.
     */
    public function getDescriptors()
    {
        $encodings = FaceEncoding::with('student:id,name,nis,classroom_id')
            ->get()
            ->groupBy('student_id')
            ->map(function ($group) {
                $student = $group->first()->student;
                return [
                    'student_id' => $student->id,
                    'name' => $student->name,
                    'nis' => $student->nis,
                    'descriptors' => $group->pluck('descriptor')->toArray(),
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $encodings,
        ]);
    }

    /**
     * Register face descriptor for a student.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'descriptor' => 'required|array|size:128',
            'label' => 'nullable|string|max:50',
        ]);

        $encoding = FaceEncoding::create([
            'student_id' => $validated['student_id'],
            'descriptor' => $validated['descriptor'],
            'label' => $validated['label'] ?? 'capture',
        ]);

        Student::where('id', $validated['student_id'])
            ->update(['face_registered' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Face descriptor berhasil disimpan.',
            'data' => $encoding,
        ]);
    }

    /**
     * Mark attendance from face recognition match.
     */
    public function markAttendance(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'confidence' => 'required|numeric|min:0|max:1',
        ]);

        $student = Student::with('classroom')->find($validated['student_id']);

        if (!$student || !$student->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak ditemukan atau tidak aktif.',
            ], 404);
        }

        // Check if already attended today
        $existing = Attendance::where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'message' => 'Siswa sudah absen hari ini.',
                'already_recorded' => true,
                'data' => [
                    'student_name' => $student->name,
                    'status' => $existing->status,
                    'check_in_time' => $existing->check_in_time,
                ],
            ]);
        }

        // Determine status based on time
        $now = now();
        $lateTime = env('ATTENDANCE_LATE_TIME', '07:30');
        $status = $now->format('H:i') > $lateTime ? 'terlambat' : 'hadir';

        $attendance = Attendance::create([
            'student_id' => $student->id,
            'date' => today(),
            'check_in_time' => $now->format('H:i:s'),
            'status' => $status,
            'confidence' => $validated['confidence'],
        ]);

        // Dispatch WhatsApp notification job
        if ($student->parent_phone) {
            SendWhatsappNotification::dispatch($attendance);
        }

        return response()->json([
            'success' => true,
            'message' => "Absensi berhasil! {$student->name} - " . ucfirst($status),
            'already_recorded' => false,
            'data' => [
                'student_name' => $student->name,
                'student_nis' => $student->nis,
                'classroom' => $student->classroom->name ?? '-',
                'status' => $status,
                'check_in_time' => $now->format('H:i:s'),
                'confidence' => round($validated['confidence'] * 100, 1) . '%',
            ],
        ]);
    }
}
