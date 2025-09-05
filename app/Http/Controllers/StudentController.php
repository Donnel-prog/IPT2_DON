<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    // show all student info
    public function index()
    {
        $student_info = \App\Models\Student::all();
        return view('students.index', compact('students'));
    }
}
