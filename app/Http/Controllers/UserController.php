<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Institution;
use App\Models\InstitutionRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->institution_id) {
            $users = User::where('institution_id', $user->institution_id)->paginate(15);
            $institution = Institution::find($user->institution_id);
        } else {
            $users = User::paginate(15);
            $institution = null;
        }

        return view('users.index', compact('users', 'institution'));
    }

    public function create()
    {
        $user = auth()->user();
        $institutions = $user->institution_id 
            ? Institution::where('id', $user->institution_id)->get()
            : Institution::all();
        
        $roles = InstitutionRole::whereIn('institution_id', $institutions->pluck('id'))->get();
        $userRoles = User::getRoles();

        return view('users.create', compact('institutions', 'roles', 'userRoles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'institution_id' => 'required|exists:institutions,id',
            'nip' => 'nullable|string|unique:users',
            'phone' => 'nullable|string',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $institutions = Institution::all();
        $roles = InstitutionRole::where('institution_id', $user->institution_id)->get();
        $userRoles = User::getRoles();

        return view('users.edit', compact('user', 'institutions', 'roles', 'userRoles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'institution_id' => 'required|exists:institutions,id',
            'nip' => 'nullable|string|unique:users,nip,' . $user->id,
            'phone' => 'nullable|string',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus!');
    }
}
