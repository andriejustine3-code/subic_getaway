<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feature extends Model
{
    protected $fillable = [
        'hotel_id',
        'title',
        'description',
        'image',
    ];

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
}
