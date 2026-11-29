<?php

namespace App\Models;

use Illuminate\Support\Str;

class PhotoUpload
{
    public static function disk(): string
    {
        return 'wedding-photos';
    }

    public static function storageKey(string $originalName): string
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $extension = in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) ? $extension : 'bin';

        return now()->format('Y/m/d').'/'.Str::uuid().'.'.$extension;
    }
}
