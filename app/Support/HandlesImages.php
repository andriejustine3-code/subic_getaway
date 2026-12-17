<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait HandlesImages
{

    protected function storeImage(?UploadedFile $file, string $folder): ?string
    {
        if (! $file) {
            return null;
        }

        $directory = public_path('uploads/'.$folder);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $name = now()->format('YmdHis').'_'.Str::random(10).'.'.strtolower($file->extension());
        $file->move($directory, $name);

        return 'uploads/'.$folder.'/'.$name;
    }

    protected function removeImage(?string $path): void
    {
        if ($path && Str::startsWith($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    /**
     * Apply an upload, removal request, or keep the existing image.
     */
    protected function updateImage(
        ?UploadedFile $file,
        ?string $current,
        string $folder,
        bool $remove = false,
    ): ?string {
        if ($file) {
            $this->removeImage($current);

            return $this->storeImage($file, $folder);
        }

        if ($remove) {
            $this->removeImage($current);

            return null;
        }

        return $current;
    }
}
