<?php

namespace App\Support;

class Media
{
    /**
     * Return a public URL for a stored image path, or the placeholder image.
     */
    public static function url(?string $path): string
    {
        if (self::exists($path)) {
            return asset($path);
        }

        return asset('images/placeholder.png');
    }

    /**
     * Determine whether an actual image file exists for the given path.
     */
    public static function exists(?string $path): bool
    {
        return filled($path) && file_exists(public_path($path));
    }
}
