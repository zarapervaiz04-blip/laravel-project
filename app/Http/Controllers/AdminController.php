<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::all();

        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalStudents = User::where('role', 'student')->count();

        return view('admin.dashboard', compact('users', 'totalUsers', 'totalAdmins', 'totalStudents'));
    }
}
