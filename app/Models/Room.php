<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    protected $fillable = [
        'hotel_id',
        'name',
        'price',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function imageUrl(): string
    {
        return Media::url($this->image);
    }

    public function hasImage(): bool
    {
        return Media::exists($this->image);
    }

    public function formattedPrice(): string
    {
        return '₱'.number_format((float) $this->price, 2);
    }
}
