<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BusinessDivision;

class DivisionsController extends Controller
{
    public function index()
    {
        $businessDivisions = BusinessDivision::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('pages.divisions', compact('businessDivisions'));
    }
}