<?php

namespace App\Http\Controllers;

use App\Models\Branch;

class MapController extends Controller
{
    public function index()
    {
        $branches = Branch::all();
        return view('map', compact('branches'));
    }
}

