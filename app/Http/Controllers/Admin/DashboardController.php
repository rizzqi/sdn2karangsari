<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\ClassRoom;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\HomepageSetting;
use App\Models\PpdbRegistration;
use App\Models\PpdbWave;
use App\Models\SchoolFinance;
use App\Models\SchoolProgram;
use App\Models\Student;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        $articleCount = Article::count();
        $totalArticleViews = Article::sum('views') ?? 0;
        $ppdbCount = PpdbRegistration::count();
        $unreadMessages = ContactMessage::unread()->count();
        $activeAnnouncements = Announcement::active()->count();

        $studentCount = Student::count();
        $activeStudentCount = Student::where('is_active', true)->count();
        $teacherCount = Teacher::where('is_active', true)->count();
        $classCount = ClassRoom::count();
        $galleryCount = Gallery::count();
        $programCount = SchoolProgram::count();
        $financeCount = SchoolFinance::count();

        // PPDB Wave & status breakdown
        $activeWave = PpdbWave::where('is_active', true)->first();
        $ppdbStatusCounts = PpdbRegistration::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // PPDB stages and action-needed notifications
        $ppdbSubmittedCount = $ppdbStatusCounts['submitted'] ?? 0;
        $ppdbReviewCount = ($ppdbStatusCounts['document_review'] ?? 0) + ($ppdbStatusCounts['document_revision'] ?? 0);
        $ppdbSelectionCount = ($ppdbStatusCounts['scheduled_test'] ?? 0) + ($ppdbStatusCounts['passed_test'] ?? 0) + ($ppdbStatusCounts['failed_test'] ?? 0);
        $ppdbAcceptedCount = $ppdbStatusCounts['accepted'] ?? 0;
        $ppdbRejectedCount = $ppdbStatusCounts['rejected'] ?? 0;
        $ppdbNeedActionCount = $ppdbSubmittedCount + ($ppdbStatusCounts['document_review'] ?? 0);

        // Active wave registration progress
        $waveRegisteredCount = 0;
        $waveQuotaPercent = 0;
        if ($activeWave) {
            $waveRegisteredCount = $activeWave->registrations()->count();
            $quotaTotal = max(1, $activeWave->quota_total);
            $waveQuotaPercent = min(100, round(($waveRegisteredCount / $quotaTotal) * 100));
        }

        // Recent registrations
        $recentRegistrations = PpdbRegistration::with('wave')
            ->latest('submitted_at')
            ->limit(8)
            ->get();

        // Recent articles
        $recentArticles = Article::with('category')
            ->latest()
            ->limit(5)
            ->get();

        // Recent finances
        $recentFinances = SchoolFinance::sorted()
            ->limit(4)
            ->get();

        // Recent contact messages
        $recentMessages = ContactMessage::latest()
            ->limit(4)
            ->get();

        // Homepage setting for hero photo preview & quick update
        $homepageSetting = HomepageSetting::instance();

        return view('admin.dashboard.index', compact(
            'articleCount',
            'totalArticleViews',
            'ppdbCount',
            'unreadMessages',
            'activeAnnouncements',
            'studentCount',
            'activeStudentCount',
            'teacherCount',
            'classCount',
            'galleryCount',
            'programCount',
            'financeCount',
            'activeWave',
            'ppdbStatusCounts',
            'ppdbSubmittedCount',
            'ppdbReviewCount',
            'ppdbSelectionCount',
            'ppdbAcceptedCount',
            'ppdbRejectedCount',
            'ppdbNeedActionCount',
            'waveRegisteredCount',
            'waveQuotaPercent',
            'recentRegistrations',
            'recentArticles',
            'recentFinances',
            'recentMessages',
            'homepageSetting'
        ));
    }
}
