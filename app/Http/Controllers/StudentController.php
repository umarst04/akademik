<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Institution;
use App\Models\Grade;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->institution_id) {
            $students = Student::where('institution_id', $user->institution_id)->paginate(15);
            $institution = Institution::find($user->institution_id);
        } else {
            $students = Student::paginate(15);
            $institution = null;
        }

        return view('students.index', compact('students', 'institution'));
    }

    public function create()
    {
        $user = auth()->user();
        $institutions = $user->institution_id 
            ? Institution::where('id', $user->institution_id)->get()
            : Institution::all();

        $grades = Grade::whereIn('institution_id', $institutions->pluck('id'))->get();
        $classrooms = ClassRoom::whereIn('institution_id', $institutions->pluck('id'))->get();

        return view('students.create', compact('institutions', 'grades', 'classrooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'grade_id' => 'required|exists:grades,id',
            'class_id' => 'nullable|exists:classrooms,id',
            'name' => 'required|string|max:255',
            'nisn' => 'nullable|string|unique:students',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string',
            'parent_name' => 'nullable|string',
            'parent_phone' => 'nullable|string',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $institutions = Institution::all();
        $grades = Grade::all();
        $classrooms = ClassRoom::all();

        return view('students.edit', compact('student', 'institutions', 'grades', 'classrooms'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'grade_id' => 'required|exists:grades,id',
            'class_id' => 'nullable|exists:classrooms,id',
            'name' => 'required|string|max:255',
            'nisn' => 'nullable|string|unique:students,nisn,' . $student->id,
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string',
            'parent_name' => 'nullable|string',
            'parent_phone' => 'nullable|string',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil diperbarui!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Siswa berhasil dihapus!');
    }
}
