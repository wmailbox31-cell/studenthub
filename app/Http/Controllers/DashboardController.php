<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'studentCount' => Student::count(),
            'courseCount' => Course::count(),
            'userCount' => User::count(),
            'recentStudents' => Student::with('course')->latest()->take(6)->get(),
        ]);
    }
}
