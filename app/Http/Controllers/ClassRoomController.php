<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Grade;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->institution_id) {
            $classrooms = ClassRoom::where('institution_id', $user->institution_id)->paginate(15);
            $institution = Institution::find($user->institution_id);
        } else {
            $classrooms = ClassRoom::paginate(15);
            $institution = null;
        }

        return view('classrooms.index', compact('classrooms', 'institution'));
    }

    public function create()
    {
        $user = auth()->user();
        $institutions = $user->institution_id 
            ? Institution::where('id', $user->institution_id)->get()
            : Institution::all();

        $grades = Grade::whereIn('institution_id', $institutions->pluck('id'))->get();
        $teachers = User::whereIn('institution_id', $institutions->pluck('id'))->get();

        return view('classrooms.create', compact('institutions', 'grades', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'grade_id' => 'required|exists:grades,id',
            'name' => 'required|string|max:255',
            'homeroom_teacher_id' => 'nullable|exists:users,id',
            'capacity' => 'nullable|integer',
        ]);

        ClassRoom::create($validated);

        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function show(ClassRoom $classroom)
    {
        return view('classrooms.show', compact('classroom'));
    }

    public function edit(ClassRoom $classroom)
    {
        $institutions = Institution::all();
        $grades = Grade::all();
        $teachers = User::all();

        return view('classrooms.edit', compact('classroom', 'institutions', 'grades', 'teachers'));
    }

    public function update(Request $request, ClassRoom $classroom)
    {
        $validated = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'grade_id' => 'required|exists:grades,id',
            'name' => 'required|string|max:255',
            'homeroom_teacher_id' => 'nullable|exists:users,id',
            'capacity' => 'nullable|integer',
        ]);

        $classroom->update($validated);

        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil diperbarui!');
    }

    public function destroy(ClassRoom $classroom)
    {
        $classroom->delete();
        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil dihapus!');
    }
}
