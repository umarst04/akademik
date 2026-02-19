<?php

namespace App\Http\Controllers;

use App\Models\InstitutionRole;
use App\Models\Permission;
use App\Models\Institution;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->institution_id) {
            $roles = InstitutionRole::where('institution_id', $user->institution_id)->paginate(15);
            $institution = Institution::find($user->institution_id);
        } else {
            $roles = InstitutionRole::paginate(15);
            $institution = null;
        }

        return view('roles.index', compact('roles', 'institution'));
    }

    public function create()
    {
        $user = auth()->user();
        $institutions = $user->institution_id 
            ? Institution::where('id', $user->institution_id)->get()
            : Institution::all();

        $permissions = Permission::all();

        return view('roles.create', compact('institutions', 'permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $permissions = $validated['permissions'] ?? [];
        unset($validated['permissions']);

        $role = InstitutionRole::create($validated);

        if (!empty($permissions)) {
            $role->permissions()->sync($permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role berhasil ditambahkan!');
    }

    public function show(InstitutionRole $role)
    {
        return view('roles.show', compact('role'));
    }

    public function edit(InstitutionRole $role)
    {
        $institutions = Institution::all();
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('roles.edit', compact('role', 'institutions', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, InstitutionRole $role)
    {
        $validated = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $permissions = $validated['permissions'] ?? [];
        unset($validated['permissions']);

        $role->update($validated);

        if (!empty($permissions)) {
            $role->permissions()->sync($permissions);
        } else {
            $role->permissions()->detach();
        }

        return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui!');
    }

    public function destroy(InstitutionRole $role)
    {
        $role->permissions()->detach();
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus!');
    }
}
