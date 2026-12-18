<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ImageThumbnail
{
    public static function thumbnailPath(string $relativePath, int $maxDim = 420): string
    {
        $normalized = ltrim($relativePath, '/');
        $dotPos = strrpos($normalized, '.');
        $base = $dotPos !== false ? substr($normalized, 0, $dotPos) : $normalized;

        return "thumbs/{$base}_{$maxDim}.webp";
    }

    public static function ensure(string $disk, string $relativePath, int $maxDim = 420, int $quality = 80): ?string
    {
        $normalized = ltrim($relativePath, '/');
        if ($normalized === '') {
            return null;
        }

        $thumbPath = self::thumbnailPath($normalized, $maxDim);
        $storage = Storage::disk($disk);

        if ($storage->exists($thumbPath)) {
            return $thumbPath;
        }

        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return null;
        }

        if (! $storage->exists($normalized)) {
            return null;
        }

        $raw = $storage->get($normalized);
        if (! is_string($raw) || $raw === '') {
            return null;
        }

        $src = @imagecreatefromstring($raw);
        if ($src === false) {
            return null;
        }

        try {
            $origW = imagesx($src);
            $origH = imagesy($src);

            if ($origW <= 0 || $origH <= 0) {
                return null;
            }

            $scale = min(1.0, $maxDim / max($origW, $origH));
            $targetW = max(1, (int) round($origW * $scale));
            $targetH = max(1, (int) round($origH * $scale));

            $dst = imagecreatetruecolor($targetW, $targetH);
            if ($dst === false) {
                return null;
            }

            try {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
                if ($transparent !== false) {
                    imagefilledrectangle($dst, 0, 0, $targetW, $targetH, $transparent);
                }

                imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);

                ob_start();
                $encoded = imagewebp($dst, null, $quality);
                $binary = ob_get_clean();

                if (! $encoded || ! is_string($binary) || $binary === '') {
                    return null;
                }

                $storage->put($thumbPath, $binary);

                return $thumbPath;
            } finally {
                imagedestroy($dst);
            }
        } finally {
            imagedestroy($src);
        }
    }

    public static function delete(string $disk, ?string $relativePath, int $maxDim = 420): void
    {
        if (! is_string($relativePath) || trim($relativePath) === '') {
            return;
        }

        $thumbPath = self::thumbnailPath(ltrim($relativePath, '/'), $maxDim);
        $storage = Storage::disk($disk);

        if ($storage->exists($thumbPath)) {
            $storage->delete($thumbPath);
        }
    }
}
