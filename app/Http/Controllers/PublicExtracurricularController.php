<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;

class PublicExtracurricularController extends Controller
{
    public function index()
    {
        $extracurriculars = Extracurricular::published()->sorted()->get();

        return view('extracurriculars.index', compact('extracurriculars'));
    }
}
