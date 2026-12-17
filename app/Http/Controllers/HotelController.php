<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $hotels = Hotel::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.strtolower($search).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$term]);
            })
            ->with('rooms')
            ->withCount(['rooms', 'features', 'amenities'])
            ->withMin('rooms', 'price')
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        $allHotels = Hotel::with('rooms')->orderBy('name')->get();

        return view('hotels.index', compact('hotels', 'allHotels', 'search'));
    }

    public function show(Hotel $hotel)
    {
        $hotel->load(['features', 'amenities', 'rooms']);
        $allHotels = Hotel::with('rooms')->orderBy('name')->get();

        return view('hotels.show', compact('hotel', 'allHotels'));
    }
}
