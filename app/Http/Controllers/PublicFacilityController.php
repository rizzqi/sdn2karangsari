<?php

namespace App\Http\Controllers;

use App\Models\Facility;

class PublicFacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::sorted()->get();

        return view('facilities.index', compact('facilities'));
    }
}
