<?php

namespace App\Http\Controllers;

use App\Models\Property;

class HomeController extends Controller
{
    public function index()
    {
        $properties = Property::with([
            'user',
            'category',
            'images'
        ])
        ->where('listing_status', 'published')
        ->where('verification_status', 'approved')
        ->latest()
        ->take(8)
        ->get();

        return view('home', compact('properties'));
    }
}
