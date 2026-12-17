<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Message;
use App\Models\Room;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'hotels' => Hotel::count(),
            'rooms' => Room::count(),
            'bookings' => Booking::count(),
            'unread_messages' => Message::where('is_read', false)->count(),
        ];

        $recentBookings = Booking::with(['hotel', 'room'])->latest()->take(5)->get();
        $recentMessages = Message::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'recentMessages'));
    }
}
