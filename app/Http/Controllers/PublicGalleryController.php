<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class PublicGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::withCount('photos', 'videos')->latest()->paginate(12);

        return view('galleries.index', compact('galleries'));
    }

    public function show(Gallery $gallery)
    {
        $gallery->load('photos', 'videos');

        return view('galleries.show', compact('gallery'));
    }
}
