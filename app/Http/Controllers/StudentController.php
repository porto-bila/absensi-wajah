<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('classroom')->active();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->classroom_id);
        }

        $students = $query->orderBy('name')->paginate(15)->withQueryString();
        $classrooms = Classroom::active()->orderBy('name')->get();

        return view('students.index', compact('students', 'classrooms'));
    }

    public function create()
    {
        $classrooms = Classroom::active()->orderBy('name')->get();
        return view('students.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|unique:students,nis|max:20',
            'name' => 'required|string|max:255',
            'classroom_id' => 'required|exists:classrooms,id',
            'parent_phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:10240',
        ]);

        DB::transaction(function () use ($validated, $request) {
            // Create user account for student
            $user = User::create([
                'name' => $validated['name'],
                'email' => strtolower(str_replace(' ', '.', $validated['name'])) . '.' . $validated['nis'] . '@smartface.local',
                'password' => Hash::make($validated['nis']), // default password = NIS
                'role' => 'siswa',
            ]);

            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('students/photos', 'public');
            }

            Student::create([
                'user_id' => $user->id,
                'classroom_id' => $validated['classroom_id'],
                'nis' => $validated['nis'],
                'name' => $validated['name'],
                'parent_phone' => $validated['parent_phone'],
                'photo_path' => $photoPath,
            ]);
        });

        return redirect()->route('students.index')
            ->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function edit(Student $student)
    {
        $classrooms = Classroom::active()->orderBy('name')->get();
        return view('students.edit', compact('student', 'classrooms'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:20|unique:students,nis,' . $student->id,
            'name' => 'required|string|max:255',
            'classroom_id' => 'required|exists:classrooms,id',
            'parent_phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:10240',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('students/photos', 'public');
        }

        $student->update($validated);

        // Update linked user name
        if ($student->user) {
            $student->user->update(['name' => $validated['name']]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Student $student)
    {
        if ($student->photo_path) {
            Storage::disk('public')->delete($student->photo_path);
        }

        // Soft delete: just deactivate
        $student->update(['is_active' => false]);

        if ($student->user) {
            $student->user->delete();
        }

        return redirect()->route('students.index')
            ->with('success', 'Siswa berhasil dihapus!');
    }
}
