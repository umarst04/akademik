<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->institution_id) {
            $lessons = Lesson::where('institution_id', $user->institution_id)->paginate(15);
            $institution = Institution::find($user->institution_id);
        } else {
            $lessons = Lesson::paginate(15);
            $institution = null;
        }

        return view('lessons.index', compact('lessons', 'institution'));
    }

    public function create()
    {
        $user = auth()->user();
        $institutions = $user->institution_id 
            ? Institution::where('id', $user->institution_id)->get()
            : Institution::all();

        $teachers = User::whereIn('institution_id', $institutions->pluck('id'))->get();

        return view('lessons.create', compact('institutions', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string',
            'teacher_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
        ]);

        Lesson::create($validated);

        return redirect()->route('lessons.index')->with('success', 'Pelajaran berhasil ditambahkan!');
    }

    public function show(Lesson $lesson)
    {
        return view('lessons.show', compact('lesson'));
    }

    public function edit(Lesson $lesson)
    {
        $institutions = Institution::all();
        $teachers = User::all();

        return view('lessons.edit', compact('lesson', 'institutions', 'teachers'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string',
            'teacher_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
        ]);

        $lesson->update($validated);

        return redirect()->route('lessons.index')->with('success', 'Pelajaran berhasil diperbarui!');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('lessons.index')->with('success', 'Pelajaran berhasil dihapus!');
    }
}
