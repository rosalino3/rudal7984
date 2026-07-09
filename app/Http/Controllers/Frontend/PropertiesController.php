<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Property;

class PropertiesController extends Controller
{
    public function index()
    {
        $featuredProperties = Property::with([
            'images' => fn($query) => $query->orderBy('sort_order')
        ])
        ->where('is_featured', true)
        ->latest()
        ->get();

        return view('pages.properties', compact('featuredProperties'));
    }
}