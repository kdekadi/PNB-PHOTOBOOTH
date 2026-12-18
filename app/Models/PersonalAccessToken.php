<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

class PersonalAccessToken extends SanctumPersonalAccessToken
{
    protected $table = 'personal_access_tokens';

    private const TOKEN_CACHE_TTL_SECONDS = 120;
    private const LAST_USED_TOUCH_INTERVAL_SECONDS = 300;

    protected static function booted(): void
    {
        static::deleted(function (self $accessToken): void {
            if ($accessToken->token) {
                Cache::forget(self::tokenCacheKey($accessToken->token));
            }
            if ($accessToken->id) {
                Cache::forget(self::touchCacheKey($accessToken->id));
            }
        });
    }

    public static function findToken($token)
    {
        $expectedId = null;
        $plainToken = $token;

        if (str_contains((string) $token, '|')) {
            [$expectedId, $plainToken] = explode('|', (string) $token, 2);
        }

        if (! is_string($plainToken) || $plainToken === '') {
            return null;
        }

        $hashed = hash('sha256', $plainToken);
        $cacheKey = self::tokenCacheKey($hashed);
        $cached = Cache::get($cacheKey);

        if (is_array($cached) && isset($cached['pat'], $cached['tokenable_type'], $cached['tokenable'])) {
            if ($expectedId !== null && (string) ($cached['pat']['id'] ?? '') !== (string) $expectedId) {
                return null;
            }

            return self::hydrateFromCache($cached);
        }

        $instance = $expectedId !== null
            ? static::with('tokenable')->find($expectedId)
            : static::with('tokenable')->where('token', $hashed)->first();

        if (! $instance || ! hash_equals((string) $instance->token, $hashed)) {
            return null;
        }

        $tokenable = $instance->getRelation('tokenable');
        if ($tokenable instanceof Model && (! $instance->expires_at || ! $instance->expires_at->isPast())) {
            $ttl = self::TOKEN_CACHE_TTL_SECONDS;
            if ($instance->expires_at) {
                $secondsLeft = max(1, (int) now()->diffInSeconds($instance->expires_at, false));
                $ttl = min($ttl, $secondsLeft);
            }

            Cache::put($cacheKey, [
                'pat'            => $instance->getAttributes(),
                'tokenable_type' => $tokenable::class,
                'tokenable'      => Arr::except($tokenable->getAttributes(), ['password', 'remember_token']),
            ], $ttl);
        }

        return $instance;
    }

    public function save(array $options = []): bool
    {
        if ($this->exists) {
            $dirtyKeys = array_keys($this->getDirty());
            if ($dirtyKeys === ['last_used_at']) {
                $touchKey = self::touchCacheKey($this->id);
                if (Cache::has($touchKey)) {
                    $this->syncChanges();

                    return true;
                }

                $saved = parent::save($options);
                if ($saved) {
                    Cache::put($touchKey, 1, self::LAST_USED_TOUCH_INTERVAL_SECONDS);
                }

                return $saved;
            }
        }

        return parent::save($options);
    }

    private static function hydrateFromCache(array $cached): ?self
    {
        $tokenableClass = $cached['tokenable_type'];
        if (! is_string($tokenableClass) || ! class_exists($tokenableClass) || ! is_subclass_of($tokenableClass, Model::class)) {
            return null;
        }

        $instance = new static;
        $instance->setRawAttributes($cached['pat'], true);
        $instance->exists = true;

        /** @var Model $tokenable */
        $tokenable = new $tokenableClass;
        $tokenable->setRawAttributes($cached['tokenable'], true);
        $tokenable->exists = true;

        $instance->setRelation('tokenable', $tokenable);

        return $instance;
    }

    private static function tokenCacheKey(string $hashedToken): string
    {
        return "sanctum:pat:{$hashedToken}";
    }

    private static function touchCacheKey(int|string $id): string
    {
        return "sanctum:touch:{$id}";
    }
}
