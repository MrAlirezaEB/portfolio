<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    /** Public-disk path (or full URL) to an absolute URL. */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Str::startsWith($path, ['http://', 'https://']) ? $path : Storage::disk('public')->url($path);
    }

    /** Recursively converts every `image` / `*_image` value (and logo/avatar) to a URL. */
    public static function resolve(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = self::resolve($value);
            } elseif (is_string($key) && ($key === 'image' || $key === 'logo' || $key === 'avatar' || str_ends_with($key, '_image'))) {
                $data[$key] = self::url($value);
            }
        }

        return $data;
    }
}
