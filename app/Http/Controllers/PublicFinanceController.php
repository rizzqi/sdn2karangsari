<?php

namespace App\Http\Controllers;

use App\Models\SchoolFinance;
use Illuminate\Http\Request;

class PublicFinanceController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolFinance::published();

        $selectedYear = $request->input('year');
        $selectedCategory = $request->input('category');

        if ($selectedYear && $selectedYear !== 'Semua') {
            $query->where('fiscal_year', $selectedYear);
        }

        if ($selectedCategory && $selectedCategory !== 'Semua') {
            $query->where('category', $selectedCategory);
        }

        $finances = $query->sorted()->paginate(10)->withQueryString();

        // Get list of unique available fiscal years
        $years = SchoolFinance::published()
            ->select('fiscal_year')
            ->distinct()
            ->orderByDesc('fiscal_year')
            ->pluck('fiscal_year');

        // Summary statistics (e.g. for the latest active fiscal year or overall)
        $statYear = $selectedYear && $selectedYear !== 'Semua' ? $selectedYear : ($years->first() ?? date('Y'));
        
        $yearFinances = SchoolFinance::published()->where('fiscal_year', $statYear)->get();
        $totalBudgetYear = $yearFinances->sum('total_budget');
        $totalSpentYear = $yearFinances->sum('total_spent');
        $absorptionRate = $totalBudgetYear > 0 ? round(($totalSpentYear / $totalBudgetYear) * 100, 1) : 0;

        $categories = [
            'BOS Reguler',
            'BOS Kinerja',
            'RKAS / RAPBS',
            'Bantuan Komite & CSR',
            'BOSDA / Pemda',
        ];

        return view('finances.index', compact(
            'finances',
            'years',
            'categories',
            'selectedYear',
            'selectedCategory',
            'statYear',
            'totalBudgetYear',
            'totalSpentYear',
            'absorptionRate'
        ));
    }

    public function show(SchoolFinance $schoolFinance)
    {
        abort_unless($schoolFinance->is_published, 404);

        $otherFinances = SchoolFinance::published()
            ->where('id', '!=', $schoolFinance->id)
            ->sorted()
            ->take(4)
            ->get();

        return view('finances.show', compact('schoolFinance', 'otherFinances'));
    }
}
