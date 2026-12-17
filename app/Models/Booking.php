<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'cancelled'];

    protected $fillable = [
        'hotel_id',
        'room_id',
        'name',
        'email',
        'phone',
        'arrival_date',
        'departure_date',
        'adults',
        'children',
        'preferred_contact',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'arrival_date' => 'date',
            'departure_date' => 'date',
            'adults' => 'integer',
            'children' => 'integer',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            'confirmed' => 'badge badge-success',
            'cancelled' => 'badge badge-danger',
            default => 'badge badge-warning',
        };
    }
}
