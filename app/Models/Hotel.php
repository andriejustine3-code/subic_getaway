<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
    ];

    public function features(): HasMany
    {
        return $this->hasMany(Feature::class)->orderBy('id');
    }

    public function amenities(): HasMany
    {
        return $this->hasMany(Amenity::class)->orderBy('id');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class)->orderBy('price');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function imageUrl(): string
    {
        return Media::url($this->image);
    }

    public function hasImage(): bool
    {
        return Media::exists($this->image);
    }

    public function excerpt(int $length = 180): string
    {
        return str($this->description)->limit($length)->toString();
    }
}
