<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SocialActivity;

class SocialController extends Controller
{
    public function index()
    {
        $socialActivities = SocialActivity::where('is_published', true)
            ->latest('date')
            ->get();

        return view('pages.social', compact('socialActivities'));
    }
}