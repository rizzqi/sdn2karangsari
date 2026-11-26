<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Announcement;
use App\Models\SchoolProfile;
use App\Models\HomepageSetting;
use App\Models\Teacher;
use App\Models\Facility;
use App\Models\Extracurricular;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function __invoke()
    {
        $articles = Article::published()
            ->latest('published_at')
            ->with('category')
            ->limit(4)
            ->get();

        $announcements = Announcement::active()
            ->latest('published_at')
            ->limit(4)
            ->get();

        $profile = SchoolProfile::instance();
        $homepageSetting = HomepageSetting::instance();

        $teachers = Teacher::active()
            ->sorted()
            ->limit(4)
            ->get();

        $facilities = Facility::sorted()
            ->limit(4)
            ->get();

        $extracurriculars = Extracurricular::published()
            ->sorted()
            ->limit(6)
            ->get();

        $galleries = Gallery::latest()
            ->withCount(['photos', 'videos'])
            ->limit(6)
            ->get();

        return view('home.index', compact(
            'articles', 
            'announcements', 
            'profile', 
            'homepageSetting',
            'teachers', 
            'facilities', 
            'extracurriculars', 
            'galleries'
        ));
    }
}
