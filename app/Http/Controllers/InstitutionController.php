<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    public function index()
    {
        $institutions = Institution::all();
        return view('institutions.index', compact('institutions'));
    }

    public function create()
    {
        $types = Institution::getTypes();
        return view('institutions.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:TK,SD,SMP,SMA,SMK',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'principal_name' => 'nullable|string',
            'founded_at' => 'nullable|date',
        ]);

        Institution::create($validated);

        return redirect()->route('institutions.index')->with('success', 'Lembaga berhasil ditambahkan!');
    }

    public function show(Institution $institution)
    {
        return view('institutions.show', compact('institution'));
    }

    public function edit(Institution $institution)
    {
        $types = Institution::getTypes();
        return view('institutions.edit', compact('institution', 'types'));
    }

    public function update(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:TK,SD,SMP,SMA,SMK',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'principal_name' => 'nullable|string',
            'founded_at' => 'nullable|date',
        ]);

        $institution->update($validated);

        return redirect()->route('institutions.index')->with('success', 'Lembaga berhasil diperbarui!');
    }

    public function destroy(Institution $institution)
    {
        $institution->delete();
        return redirect()->route('institutions.index')->with('success', 'Lembaga berhasil dihapus!');
    }
}
