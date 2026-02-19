<?php

namespace App\Http\Controllers;

use App\Models\StudentGrade;
use App\Models\Student;
use App\Models\Lesson;
use App\Models\Institution;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->institution_id) {
            $grades = StudentGrade::where('institution_id', $user->institution_id)->paginate(15);
            $institution = Institution::find($user->institution_id);
        } else {
            $grades = StudentGrade::paginate(15);
            $institution = null;
        }

        return view('grades.index', compact('grades', 'institution'));
    }

    public function create()
    {
        $user = auth()->user();
        $institutions = $user->institution_id 
            ? Institution::where('id', $user->institution_id)->get()
            : Institution::all();

        $students = Student::whereIn('institution_id', $institutions->pluck('id'))->get();
        $lessons = Lesson::whereIn('institution_id', $institutions->pluck('id'))->get();

        return view('grades.create', compact('institutions', 'students', 'lessons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'lesson_id' => 'required|exists:lessons,id',
            'institution_id' => 'required|exists:institutions,id',
            'class_id' => 'nullable|exists:classrooms,id',
            'daily_grade' => 'nullable|numeric|min:0|max:100',
            'midterm_grade' => 'nullable|numeric|min:0|max:100',
            'final_grade' => 'nullable|numeric|min:0|max:100',
            'semester' => 'required|in:1,2',
            'year' => 'required|integer',
        ]);

        // Calculate final score
        $daily = $validated['daily_grade'] ?? 0;
        $midterm = $validated['midterm_grade'] ?? 0;
        $final = $validated['final_grade'] ?? 0;
        $validated['final_score'] = ($daily * 0.3) + ($midterm * 0.3) + ($final * 0.4);

        StudentGrade::create($validated);

        return redirect()->route('grades.index')->with('success', 'Nilai siswa berhasil ditambahkan!');
    }

    public function show(StudentGrade $grade)
    {
        return view('grades.show', compact('grade'));
    }

    public function edit(StudentGrade $grade)
    {
        $institutions = Institution::all();
        $students = Student::all();
        $lessons = Lesson::all();

        return view('grades.edit', compact('grade', 'institutions', 'students', 'lessons'));
    }

    public function update(Request $request, StudentGrade $grade)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'lesson_id' => 'required|exists:lessons,id',
            'institution_id' => 'required|exists:institutions,id',
            'class_id' => 'nullable|exists:classrooms,id',
            'daily_grade' => 'nullable|numeric|min:0|max:100',
            'midterm_grade' => 'nullable|numeric|min:0|max:100',
            'final_grade' => 'nullable|numeric|min:0|max:100',
            'semester' => 'required|in:1,2',
            'year' => 'required|integer',
        ]);

        // Calculate final score
        $daily = $validated['daily_grade'] ?? 0;
        $midterm = $validated['midterm_grade'] ?? 0;
        $final = $validated['final_grade'] ?? 0;
        $validated['final_score'] = ($daily * 0.3) + ($midterm * 0.3) + ($final * 0.4);

        $grade->update($validated);

        return redirect()->route('grades.index')->with('success', 'Nilai siswa berhasil diperbarui!');
    }

    public function destroy(StudentGrade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Nilai siswa berhasil dihapus!');
    }

    public function studentIndex()
    {
        $user = auth()->user();
        $student = Student::where('institution_id', $user->institution_id ?? auth()->id())->first();
        
        if (!$student) {
            return redirect()->route('dashboard')->with('error', 'Tidak ada data siswa');
        }

        $grades = StudentGrade::where('student_id', $student->id)->paginate(15);

        return view('grades.student-index', compact('student', 'grades'));
    }

    public function studentShow($studentId)
    {
        $student = Student::find($studentId);
        $grades = StudentGrade::where('student_id', $studentId)->get();

        return view('grades.student-show', compact('student', 'grades'));
    }
}
