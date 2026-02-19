<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->institution_id) {
            $institution = Institution::find($user->institution_id);
            $totalStudents = Student::where('institution_id', $user->institution_id)->count();
            $totalUsers = User::where('institution_id', $user->institution_id)->count();
        } else {
            $totalStudents = Student::count();
            $totalUsers = User::count();
            $institution = null;
        }

        $totalInstitutions = Institution::count();

        return view('dashboard', compact('user', 'institution', 'totalStudents', 'totalUsers', 'totalInstitutions'));
    }
}
