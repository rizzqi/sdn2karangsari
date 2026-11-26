<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PublicPageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::bySlug($slug)->firstOrFail();

        return view('pages.show', compact('page'));
    }
}
