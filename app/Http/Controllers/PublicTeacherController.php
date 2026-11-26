<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class PublicTeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::active()->sorted()->get();

        return view('teachers.index', compact('teachers'));
    }
}
