<?php

namespace App\Services;

use Closure;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Cache\TaggableStore;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PropertyListingCacheService
{
    public const TAG = 'properties';

    public const KEYS_CACHE_KEY = 'property-search:keys';

    /**
     * @param  array<string, mixed>  $filters
     * @param  Closure(): Collection  $callback
     * @return Collection<int, mixed>
     */
    public function rememberIndex(array $filters, Closure $callback): Collection
    {
        $key = $this->key($filters);

        $this->trackKey($key);

        return $this->repository()->remember(
            $key,
            now()->addMinutes(10),
            $callback
        );
    }

    public function flushIndex(): void
    {
        $store = Cache::getStore();

        if ($store instanceof TaggableStore) {
            Cache::tags([self::TAG])->flush();

            return;
        }

        foreach (Cache::get(self::KEYS_CACHE_KEY, []) as $key) {
            Cache::forget($key);
        }

        Cache::forget(self::KEYS_CACHE_KEY);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    protected function key(array $filters): string
    {
        return 'property-search:'.sha1(json_encode($filters));
    }

    protected function repository(): CacheRepository
    {
        $store = Cache::getStore();

        if ($store instanceof TaggableStore) {
            return Cache::tags([self::TAG]);
        }

        return Cache::store();
    }

    protected function trackKey(string $key): void
    {
        if (Cache::getStore() instanceof TaggableStore) {
            return;
        }

        $keys = Cache::get(self::KEYS_CACHE_KEY, []);

        if (in_array($key, $keys, true)) {
            return;
        }

        $keys[] = $key;

        Cache::forever(self::KEYS_CACHE_KEY, $keys);
    }
}
