<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        $allHotels = Hotel::orderBy('name')->get();

        return view('contact', compact('allHotels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        Message::create($validated);

        return redirect()->route('contact')->with(
            'success',
            'Your message has been sent. Thank you for reaching out!'
        );
    }
}
