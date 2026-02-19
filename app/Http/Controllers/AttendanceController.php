<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Institution;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->institution_id) {
            $attendance = Attendance::where('institution_id', $user->institution_id)->paginate(15);
            $institution = Institution::find($user->institution_id);
        } else {
            $attendance = Attendance::paginate(15);
            $institution = null;
        }

        return view('attendance.index', compact('attendance', 'institution'));
    }

    public function create()
    {
        $user = auth()->user();
        $institutions = $user->institution_id 
            ? Institution::where('id', $user->institution_id)->get()
            : Institution::all();

        $students = Student::whereIn('institution_id', $institutions->pluck('id'))->get();
        $classrooms = ClassRoom::whereIn('institution_id', $institutions->pluck('id'))->get();
        $statuses = Attendance::getStatuses();

        return view('attendance.create', compact('institutions', 'students', 'classrooms', 'statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'institution_id' => 'required|exists:institutions,id',
            'class_id' => 'nullable|exists:classrooms,id',
            'date' => 'required|date',
            'status' => 'required|in:Hadir,Sakit,Izin,Alpha',
            'notes' => 'nullable|string',
        ]);

        Attendance::create($validated);

        return redirect()->route('attendance.index')->with('success', 'Absensi berhasil ditambahkan!');
    }

    public function show(Attendance $attendance)
    {
        return view('attendance.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $institutions = Institution::all();
        $students = Student::all();
        $classrooms = ClassRoom::all();
        $statuses = Attendance::getStatuses();

        return view('attendance.edit', compact('attendance', 'institutions', 'students', 'classrooms', 'statuses'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'institution_id' => 'required|exists:institutions,id',
            'class_id' => 'nullable|exists:classrooms,id',
            'date' => 'required|date',
            'status' => 'required|in:Hadir,Sakit,Izin,Alpha',
            'notes' => 'nullable|string',
        ]);

        $attendance->update($validated);

        return redirect()->route('attendance.index')->with('success', 'Absensi berhasil diperbarui!');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendance.index')->with('success', 'Absensi berhasil dihapus!');
    }

    public function byClass($classId)
    {
        $classroom = ClassRoom::find($classId);
        $attendance = Attendance::where('class_id', $classId)->paginate(15);

        return view('attendance.by-class', compact('classroom', 'attendance'));
    }

    public function byStudent($studentId)
    {
        $student = Student::find($studentId);
        $attendance = Attendance::where('student_id', $studentId)->paginate(15);

        return view('attendance.by-student', compact('student', 'attendance'));
    }
}
