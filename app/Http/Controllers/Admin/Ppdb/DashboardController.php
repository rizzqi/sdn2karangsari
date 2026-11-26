<?php

namespace App\Http\Controllers\Admin\Ppdb;

use App\Http\Controllers\Controller;
use App\Models\PpdbRegistration;
use App\Models\PpdbWave;

class DashboardController extends Controller
{
    public function index()
    {
        $waves = PpdbWave::withCount('registrations')
            ->withCount(['registrations as accepted_count' => function ($query) {
                $query->where('status', 'accepted');
            }])
            ->withCount(['registrations as rejected_count' => function ($query) {
                $query->where('status', 'rejected');
            }])
            ->latest()
            ->get();

        $statusCounts = PpdbRegistration::select('status', \DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentRegistrations = PpdbRegistration::with('wave')
            ->latest('submitted_at')
            ->limit(10)
            ->get();

        $totalRegistrations = PpdbRegistration::count();

        return view('admin.ppdb.dashboard', compact(
            'waves', 'statusCounts', 'recentRegistrations', 'totalRegistrations'
        ));
    }
}
