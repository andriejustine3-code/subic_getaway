<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hotel_id' => ['required', 'integer', 'exists:hotels,id'],
            'room_id' => [
                'nullable',
                'integer',
                Rule::exists('rooms', 'id')->where(
                    fn ($query) => $query->where('hotel_id', $request->input('hotel_id'))
                ),
            ],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'arrival_date' => ['required', 'date', 'after_or_equal:today'],
            'departure_date' => ['required', 'date', 'after:arrival_date'],
            'adults' => ['required', 'integer', 'min:1', 'max:30'],
            'children' => ['nullable', 'integer', 'min:0', 'max:30'],
            'preferred_contact' => ['required', Rule::in(['email', 'phone'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'room_id.exists' => 'The selected room does not belong to the selected hotel.',
            'departure_date.after' => 'The departure date must be after the arrival date.',
        ]);

        $validated['children'] = $validated['children'] ?? 0;
        $validated['status'] = 'pending';

        Booking::create($validated);

        return back()->with(
            'success',
            'Thank you! Your booking request was received. This is a demo site, so no real reservation has been made.'
        );
    }
}
