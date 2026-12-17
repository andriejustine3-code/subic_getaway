<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Message;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.admin', function ($view) {
            $view->with([
                'unreadMessages' => Message::where('is_read', false)->count(),
                'pendingBookings' => Booking::where('status', 'pending')->count(),
            ]);
        });
    }
}
