<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Throwable;

class Cropper
{
    public static function thumb(string $uri, int $width, ?int $height = null): string
    {
        $disk = Storage::disk();
        $filename = md5($uri.$width.$height).'.webp';
        $cachedFile = 'cache/'.$filename;

        if ($disk->exists($cachedFile)) {
            return $cachedFile;
        }

        if (! $disk->exists($uri)) {
            return '';
        }

        try {
            $manager = new ImageManager(new Driver);
            $image = $manager->read($disk->get($uri));

            if ($height) {
                $image->cover($width, $height);
            } else {
                $image->scale(width: $width);
            }

            $disk->put($cachedFile, (string) $image->toWebp(80));

            return $cachedFile;
        } catch (Throwable) {
            return '';
        }
    }

    public static function flush(?string $path = null): void
    {
        $disk = Storage::disk();

        if (empty($path)) {
            $disk->deleteDirectory('cache');

            return;
        }

        $hash = md5($path);

        foreach ($disk->files('cache') as $file) {
            if (str_starts_with(basename($file), $hash)) {
                $disk->delete($file);
            }
        }
    }
}
