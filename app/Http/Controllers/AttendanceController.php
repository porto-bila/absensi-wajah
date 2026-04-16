<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Live camera attendance page
     */
    public function camera()
    {
        return view('attendance.camera');
    }

    /**
     * Attendance history with filters
     */
    public function history(Request $request)
    {
        $query = Attendance::with('student.classroom');

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        if ($request->filled('classroom_id')) {
            $query->whereHas('student', fn($q) => $q->where('classroom_id', $request->classroom_id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('check_in_time', 'desc')
            ->paginate(20)
            ->withQueryString();

        $classrooms = Classroom::active()->orderBy('name')->get();

        return view('attendance.history', compact('attendances', 'classrooms'));
    }

    /**
     * Export attendance to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = Attendance::with('student.classroom');

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }
        if ($request->filled('classroom_id')) {
            $query->whereHas('student', fn($q) => $q->where('classroom_id', $request->classroom_id));
        }

        $attendances = $query->orderBy('date', 'desc')->get();
        $dateFrom = $request->date_from ?? 'Semua';
        $dateTo = $request->date_to ?? 'Semua';

        $pdf = Pdf::loadView('attendance.pdf', compact('attendances', 'dateFrom', 'dateTo'));

        return $pdf->download('laporan-absensi-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export attendance to CSV/Excel
     */
    public function exportExcel(Request $request)
    {
        $query = Attendance::with('student.classroom');

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }
        if ($request->filled('classroom_id')) {
            $query->whereHas('student', fn($q) => $q->where('classroom_id', $request->classroom_id));
        }

        $attendances = $query->orderBy('date', 'desc')->get();

        $filename = 'laporan-absensi-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($attendances) {
            $handle = fopen('php://output', 'w');
            // BOM for Excel UTF-8
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['No', 'NIS', 'Nama', 'Kelas', 'Tanggal', 'Jam Masuk', 'Status', 'Confidence']);

            foreach ($attendances as $i => $att) {
                fputcsv($handle, [
                    $i + 1,
                    $att->student->nis ?? '-',
                    $att->student->name ?? '-',
                    $att->student->classroom->name ?? '-',
                    $att->date->format('d/m/Y'),
                    $att->check_in_time ?? '-',
                    ucfirst($att->status),
                    $att->confidence ? round($att->confidence * 100, 1) . '%' : '-',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
