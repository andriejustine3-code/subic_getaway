<?php

namespace App\Http\Controllers;

use App\Models\Hotel;

class HomeController extends Controller
{
    public function index()
    {
        $hotels = Hotel::with('rooms')
            ->withCount(['rooms', 'features', 'amenities'])
            ->withMin('rooms', 'price')
            ->orderBy('id')
            ->take(3)
            ->get();

        $allHotels = Hotel::with('rooms')->orderBy('name')->get();

        return view('home', compact('hotels', 'allHotels'));
    }
}
