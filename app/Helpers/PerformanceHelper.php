<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PerformanceHelper
{
    /**
     * Cache duration in seconds
     */
    const CACHE_SHORT = 300;      // 5 minutes
    const CACHE_MEDIUM = 1800;    // 30 minutes
    const CACHE_LONG = 3600;      // 1 hour
    const CACHE_DAY = 86400;      // 24 hours

    /**
     * Remember a query result with caching
     *
     * @param string $key
     * @param int $ttl
     * @param callable $callback
     * @return mixed
     */
    public static function remember(string $key, int $ttl, callable $callback)
    {
        return Cache::remember($key, $ttl, $callback);
    }

    /**
     * Clear cache by key or pattern
     *
     * @param string $key
     * @return bool
     */
    public static function forget(string $key): bool
    {
        return Cache::forget($key);
    }

    /**
     * Clear cache by tag
     *
     * @param string|array $tags
     * @return bool
     */
    public static function flushTags($tags): bool
    {
        return Cache::tags($tags)->flush();
    }

    /**
     * Get database query count for debugging
     *
     * @return int
     */
    public static function getQueryCount(): int
    {
        return count(DB::getQueryLog());
    }

    /**
     * Enable query logging
     */
    public static function enableQueryLog(): void
    {
        DB::enableQueryLog();
    }

    /**
     * Get all executed queries
     *
     * @return array
     */
    public static function getQueries(): array
    {
        return DB::getQueryLog();
    }

    /**
     * Format bytes to human readable format
     *
     * @param int $bytes
     * @param int $precision
     * @return string
     */
    public static function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Get current memory usage
     *
     * @return string
     */
    public static function getMemoryUsage(): string
    {
        return self::formatBytes(memory_get_usage(true));
    }

    /**
     * Get peak memory usage
     *
     * @return string
     */
    public static function getPeakMemoryUsage(): string
    {
        return self::formatBytes(memory_get_peak_usage(true));
    }

    /**
     * Measure execution time of a callback
     *
     * @param callable $callback
     * @return array ['result' => mixed, 'time' => float]
     */
    public static function measureTime(callable $callback): array
    {
        $start = microtime(true);
        $result = $callback();
        $time = microtime(true) - $start;
        
        return [
            'result' => $result,
            'time' => round($time * 1000, 2) // Convert to milliseconds
        ];
    }

    /**
     * Cache organization settings
     *
     * @param int $organizationId
     * @return mixed
     */
    public static function cacheOrganizationSettings(int $organizationId)
    {
        return Cache::remember(
            "org_settings_{$organizationId}",
            self::CACHE_LONG,
            function () use ($organizationId) {
                return \App\Models\Organization::find($organizationId);
            }
        );
    }

    /**
     * Cache subscription plans
     *
     * @return mixed
     */
    public static function cacheSubscriptionPlans()
    {
        return Cache::remember(
            'subscription_plans_active',
            self::CACHE_DAY,
            function () {
                return \App\Models\SubscriptionPlan::where('is_active', true)
                    ->orderBy('price')
                    ->get();
            }
        );
    }

    /**
     * Cache organization services
     *
     * @param int $organizationId
     * @return mixed
     */
    public static function cacheOrganizationServices(int $organizationId)
    {
        return Cache::remember(
            "org_services_{$organizationId}",
            self::CACHE_MEDIUM,
            function () use ($organizationId) {
                return \App\Models\Service::where('organization_id', $organizationId)
                    ->where('is_active', true)
                    ->get();
            }
        );
    }

    /**
     * Clear organization cache
     *
     * @param int $organizationId
     */
    public static function clearOrganizationCache(int $organizationId): void
    {
        Cache::forget("org_settings_{$organizationId}");
        Cache::forget("org_services_{$organizationId}");
        Cache::forget("org_team_members_{$organizationId}");
    }

    /**
     * Chunk large datasets for processing
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $chunkSize
     * @param callable $callback
     */
    public static function processInChunks($query, int $chunkSize, callable $callback): void
    {
        $query->chunk($chunkSize, $callback);
    }

    /**
     * Optimize images (placeholder for future implementation)
     *
     * @param string $path
     * @param int $quality
     * @return bool
     */
    public static function optimizeImage(string $path, int $quality = 85): bool
    {
        // TODO: Implement image optimization
        // Can use libraries like Intervention Image or Spatie Image Optimizer
        return true;
    }

    /**
     * Generate cache key for a model
     *
     * @param string $model
     * @param int $id
     * @param string $suffix
     * @return string
     */
    public static function modelCacheKey(string $model, int $id, string $suffix = ''): string
    {
        $key = strtolower(class_basename($model)) . "_{$id}";
        return $suffix ? "{$key}_{$suffix}" : $key;
    }

    /**
     * Check if cache is enabled
     *
     * @return bool
     */
    public static function isCacheEnabled(): bool
    {
        return config('cache.default') !== 'array';
    }

    /**
     * Get cache statistics (if supported by driver)
     *
     * @return array
     */
    public static function getCacheStats(): array
    {
        return [
            'driver' => config('cache.default'),
            'enabled' => self::isCacheEnabled(),
        ];
    }
}
