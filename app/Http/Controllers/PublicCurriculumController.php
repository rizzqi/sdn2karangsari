<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;

class PublicCurriculumController extends Controller
{
    public function index()
    {
        $curriculums = Curriculum::published()->sorted()->get();

        return view('curriculums.index', compact('curriculums'));
    }

    public function show(Curriculum $curriculum)
    {
        abort_unless($curriculum->is_published, 404);

        $otherCurriculums = Curriculum::published()
            ->where('id', '!=', $curriculum->id)
            ->sorted()
            ->get();

        return view('curriculums.show', compact('curriculum', 'otherCurriculums'));
    }
}
