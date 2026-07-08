<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class GroupContentCache
{
    private const VERSION_KEY = 'group_content_cache_version';

    public static function key(?int $parentGroupId, int $page): string
    {
        $parent = $parentGroupId ?? 'root';

        return 'group_content_v'.self::version()."_{$parent}_p{$page}";
    }

    public static function remember(?int $parentGroupId, int $page, int $ttlSeconds, callable $callback): mixed
    {
        return Cache::remember(self::key($parentGroupId, $page), $ttlSeconds, $callback);
    }

    public static function bump(): void
    {
        if (! Cache::has(self::VERSION_KEY)) {
            Cache::forever(self::VERSION_KEY, 1);

            return;
        }

        Cache::increment(self::VERSION_KEY);
    }

    private static function version(): int
    {
        return (int) Cache::get(self::VERSION_KEY, 0);
    }
}
