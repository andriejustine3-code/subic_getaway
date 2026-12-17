<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Support\HandlesImages;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    use HandlesImages;

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $hotels = Hotel::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.strtolower($search).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$term]);
            })
            ->withCount(['features', 'amenities', 'rooms', 'bookings'])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hotels.index', compact('hotels', 'search'));
    }

    public function create()
    {
        return view('admin.hotels.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateHotel($request);
        $validated['image'] = $this->storeImage($request->file('image'), 'hotels');
        unset($validated['remove_image']);

        $hotel = Hotel::create($validated);

        return redirect()
            ->route('admin.hotels.show', $hotel)
            ->with('success', 'Hotel "'.$hotel->name.'" was created successfully.');
    }

    public function show(Hotel $hotel)
    {
        $hotel->load(['features', 'amenities', 'rooms', 'bookings.room']);

        return view('admin.hotels.show', compact('hotel'));
    }

    public function edit(Hotel $hotel)
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $validated = $this->validateHotel($request);
        $validated['image'] = $this->updateImage(
            $request->file('image'),
            $hotel->image,
            'hotels',
            $request->boolean('remove_image'),
        );
        unset($validated['remove_image']);

        $hotel->update($validated);

        return redirect()
            ->route('admin.hotels.show', $hotel)
            ->with('success', 'Hotel "'.$hotel->name.'" was updated.');
    }

    public function destroy(Hotel $hotel)
    {
        foreach ($hotel->features as $feature) {
            $this->removeImage($feature->image);
        }

        foreach ($hotel->amenities as $amenity) {
            $this->removeImage($amenity->image);
        }

        foreach ($hotel->rooms as $room) {
            $this->removeImage($room->image);
        }

        $this->removeImage($hotel->image);
        $name = $hotel->name;
        $hotel->delete();

        return redirect()
            ->route('admin.hotels.index')
            ->with('success', 'Hotel "'.$name.'" was deleted.');
    }

    private function validateHotel(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }
}
