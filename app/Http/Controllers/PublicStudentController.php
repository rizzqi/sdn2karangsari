<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;

class PublicStudentController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::active()->sorted()->with('students')->get();

        return view('students.index', compact('classes'));
    }
}
