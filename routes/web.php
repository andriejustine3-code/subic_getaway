<?php

use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\PreventAdminCaching;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{hotel}', [HotelController::class, 'show'])->name('hotels.show');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/attractions', [PageController::class, 'attractions'])->name('attractions');
Route::get('/news-events', [PageController::class, 'newsEvents'])->name('news');

Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/messages', [ContactController::class, 'store'])->name('messages.store');

/*
|--------------------------------------------------------------------------
| Admin area
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(PreventAdminCaching::class)->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('hotels', AdminHotelController::class);

        Route::resource('hotels.features', FeatureController::class)->except('show');
        Route::resource('hotels.amenities', AmenityController::class)->except('show');
        Route::resource('hotels.rooms', RoomController::class)->except('show');

        Route::resource('bookings', AdminBookingController::class)->only(['index', 'show', 'destroy']);
        Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'update'])->name('bookings.update');

        Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
        Route::patch('messages/{message}/read', [MessageController::class, 'toggleRead'])->name('messages.toggle-read');
    });
});
