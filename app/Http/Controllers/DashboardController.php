<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        // Stats
        $totalStudents = Student::active()->count();
        $totalClassrooms = Classroom::active()->count();
        $todayPresent = Attendance::today()->whereIn('status', ['hadir', 'terlambat'])->count();
        $todayLate = Attendance::today()->where('status', 'terlambat')->count();
        $todayAbsent = $totalStudents - $todayPresent;
        $faceRegistered = Student::faceRegistered()->count();

        // Attendance rate
        $attendanceRate = $totalStudents > 0 ? round(($todayPresent / $totalStudents) * 100, 1) : 0;

        // Recent attendance
        $recentAttendance = Attendance::with('student.classroom')
            ->today()
            ->orderBy('check_in_time', 'desc')
            ->take(10)
            ->get();

        // Weekly chart data
        $weeklyData = $this->getWeeklyData();

        // Per-class stats
        $classStats = Classroom::active()
            ->withCount(['students as total_students'])
            ->get()
            ->map(function ($class) use ($today) {
                $presentCount = Attendance::whereDate('date', $today)
                    ->whereIn('status', ['hadir', 'terlambat'])
                    ->whereHas('student', fn($q) => $q->where('classroom_id', $class->id))
                    ->count();
                $class->present_count = $presentCount;
                $class->attendance_rate = $class->total_students > 0
                    ? round(($presentCount / $class->total_students) * 100, 1)
                    : 0;
                return $class;
            });

        return view('dashboard.index', compact(
            'totalStudents',
            'totalClassrooms',
            'todayPresent',
            'todayLate',
            'todayAbsent',
            'faceRegistered',
            'attendanceRate',
            'recentAttendance',
            'weeklyData',
            'classStats'
        ));
    }

    public function getWeeklyData(): array
    {
        $days = [];
        $present = [];
        $late = [];
        $absent = [];
        $totalStudents = Student::active()->count();

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $days[] = $date->translatedFormat('D');

            $dayPresent = Attendance::whereDate('date', $date->toDateString())
                ->where('status', 'hadir')
                ->count();
            $dayLate = Attendance::whereDate('date', $date->toDateString())
                ->where('status', 'terlambat')
                ->count();

            $present[] = $dayPresent;
            $late[] = $dayLate;
            $absent[] = max(0, $totalStudents - $dayPresent - $dayLate);
        }

        return [
            'labels' => $days,
            'present' => $present,
            'late' => $late,
            'absent' => $absent,
        ];
    }

    public function statsApi()
    {
        return response()->json($this->getWeeklyData());
    }
}
