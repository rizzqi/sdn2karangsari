<?php

namespace App\Http\Controllers;

use App\Models\SchoolProgram;
use Illuminate\Http\Request;

class PublicProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolProgram::published();

        if ($category = $request->input('category')) {
            $query->byCategory($category);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $programs = $query->sorted()->paginate(9)->withQueryString();

        $categories = [
            'Program Unggulan',
            'Pembiasaan Karakter',
            'Program Akademik',
            'Lingkungan & Adiwiyata',
            'Kemitraan & Parenting',
        ];

        $categoryCounts = SchoolProgram::published()
            ->selectRaw('category, count(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category');

        $totalProgramsCount = SchoolProgram::published()->count();

        return view('programs.index', compact('programs', 'categories', 'categoryCounts', 'totalProgramsCount'));
    }

    public function show(SchoolProgram $schoolProgram)
    {
        abort_unless($schoolProgram->is_published, 404);

        $otherPrograms = SchoolProgram::published()
            ->where('id', '!=', $schoolProgram->id)
            ->sorted()
            ->take(4)
            ->get();

        return view('programs.show', compact('schoolProgram', 'otherPrograms'));
    }
}
