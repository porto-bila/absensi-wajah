<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\FaceEncoding;
use Illuminate\Http\Request;

class FaceRegistrationController extends Controller
{
    public function index()
    {
        $students = Student::with('classroom')
            ->active()
            ->orderBy('name')
            ->get()
            ->map(function ($student) {
                $student->encoding_count = $student->faceEncodings()->count();
                return $student;
            });

        return view('face.index', compact('students'));
    }

    public function register(Student $student)
    {
        $existingEncodings = $student->faceEncodings;
        return view('face.register', compact('student', 'existingEncodings'));
    }

    public function store(Request $request, Student $student)
    {
        $validated = $request->validate([
            'descriptors' => 'required|array|min:1',
            'descriptors.*.descriptor' => 'required|array|size:128',
            'descriptors.*.label' => 'required|string',
        ]);

        foreach ($validated['descriptors'] as $data) {
            FaceEncoding::create([
                'student_id' => $student->id,
                'descriptor' => $data['descriptor'],
                'label' => $data['label'],
            ]);
        }

        $student->update(['face_registered' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Wajah berhasil didaftarkan!',
            'count' => $student->faceEncodings()->count(),
        ]);
    }

    public function deleteEncoding(FaceEncoding $faceEncoding)
    {
        $student = $faceEncoding->student;
        $faceEncoding->delete();

        if ($student->faceEncodings()->count() === 0) {
            $student->update(['face_registered' => false]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data wajah berhasil dihapus.',
        ]);
    }
}
