<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CatalogCache
{
    public const TTL_SECONDS = 3600;

    public const CATEGORIES_ALL = 'catalog:categories:all';

    public const FRAMES_ADMIN = 'catalog:frames:admin';

    public const FRAMES_PUBLIC = 'catalog:frames:public';

    public const BACKGROUNDS_ADMIN = 'catalog:backgrounds:admin';

    public const BACKGROUNDS_PUBLIC = 'catalog:backgrounds:public';

    public const BACKGROUNDS_POPULAR = 'catalog:backgrounds:popular';

    public const GALLERY_PUBLIC_COUNT = 'catalog:gallery:public_count';

    public const GALLERY_VERSION = 'catalog:gallery:version';

    public static function rememberRows(string $key, Closure $loader): Collection
    {
        $rows = Cache::remember($key, self::TTL_SECONDS, function () use ($loader) {
            return collect($loader())
                ->map(fn ($row) => (array) $row)
                ->values()
                ->all();
        });

        return collect($rows)->map(fn ($row) => (object) $row);
    }

    public static function rememberInt(string $key, Closure $loader): int
    {
        return (int) Cache::remember($key, self::TTL_SECONDS, fn () => (int) $loader());
    }

    public static function rememberValue(string $key, Closure $loader, int $ttlSeconds = self::TTL_SECONDS): mixed
    {
        return Cache::remember($key, $ttlSeconds, $loader);
    }

    public static function galleryVersion(): int
    {
        return (int) Cache::get(self::GALLERY_VERSION, 1);
    }

    public static function galleryIndexKey(int $version, int $page, int $perPage, ?int $frameId, ?int $backgroundId): string
    {
        $f = $frameId ?? 'all';
        $b = $backgroundId ?? 'all';

        return "catalog:gallery:v{$version}:p{$page}:n{$perPage}:f{$f}:b{$b}";
    }

    public static function galleryImageKey(int $version, int $id): string
    {
        return "catalog:gallery:v{$version}:img:{$id}";
    }

    public static function forgetCategories(): void
    {
        Cache::forget(self::CATEGORIES_ALL);
        self::forgetFrames();
        self::forgetBackgrounds();
    }

    public static function forgetFrames(): void
    {
        Cache::forget(self::FRAMES_ADMIN);
        Cache::forget(self::FRAMES_PUBLIC);
    }

    public static function forgetBackgrounds(): void
    {
        Cache::forget(self::BACKGROUNDS_ADMIN);
        Cache::forget(self::BACKGROUNDS_PUBLIC);
        Cache::forget(self::BACKGROUNDS_POPULAR);
    }

    public static function forgetGallery(): void
    {
        Cache::forget(self::GALLERY_PUBLIC_COUNT);
        Cache::forever(self::GALLERY_VERSION, self::galleryVersion() + 1);
    }
}
