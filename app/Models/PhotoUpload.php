<?php

namespace App\Models;

use Illuminate\Support\Str;

class PhotoUpload
{
    public const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public const VIDEO_EXTENSIONS = ['mp4', 'mov', 'webm'];

    public static function disk(): string
    {
        return 'wedding-photos';
    }

    public static function storageKey(string $originalName): string
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = [...self::IMAGE_EXTENSIONS, ...self::VIDEO_EXTENSIONS];
        $extension = in_array($extension, $allowed, true) ? $extension : 'bin';

        return now()->format('Y/m/d').'/'.Str::uuid().'.'.$extension;
    }

    public static function mediaType(string $originalName): ?string
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (in_array($extension, self::IMAGE_EXTENSIONS, true)) {
            return 'image';
        }

        if (in_array($extension, self::VIDEO_EXTENSIONS, true)) {
            return 'video';
        }

        return null;
    }
}
