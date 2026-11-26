<?php

namespace App\Http\Controllers;

use App\Models\SchoolFinance;
use App\Models\SchoolProfile;
use App\Models\SchoolProgram;
use App\Models\HomepageSetting;

class PublicProfileController extends Controller
{
    public function show()
    {
        $profile = SchoolProfile::instance();
        $homepageSetting = HomepageSetting::instance();

        // Get key featured school programs
        $featuredPrograms = SchoolProgram::published()
            ->sorted()
            ->take(4)
            ->get();

        // Get latest financial transparency reports & summary stats
        $latestFinances = SchoolFinance::published()
            ->sorted()
            ->take(3)
            ->get();

        $currentYear = date('Y');
        $yearFinances = SchoolFinance::published()->where('fiscal_year', $currentYear)->get();
        if ($yearFinances->isEmpty()) {
            $latestYear = SchoolFinance::published()->max('fiscal_year');
            $yearFinances = $latestYear ? SchoolFinance::published()->where('fiscal_year', $latestYear)->get() : collect();
            $currentYear = $latestYear ?? $currentYear;
        }

        $totalBudget = $yearFinances->sum('total_budget');
        $totalSpent = $yearFinances->sum('total_spent');
        $absorptionRate = $totalBudget > 0 ? round(($totalSpent / $totalBudget) * 100, 1) : 0;

        return view('profile.show', compact(
            'profile',
            'homepageSetting',
            'featuredPrograms',
            'latestFinances',
            'currentYear',
            'totalBudget',
            'totalSpent',
            'absorptionRate'
        ));
    }
}
