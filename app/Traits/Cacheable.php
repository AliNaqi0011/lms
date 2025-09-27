<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait Cacheable
{
    /**
     * Cache a query result
     */
    public function scopeCached($query, $key, $ttl = 3600)
    {
        return Cache::remember($key, $ttl, function () use ($query) {
            return $query->get();
        });
    }

    /**
     * Get cached count
     */
    public function scopeCachedCount($query, $key, $ttl = 3600)
    {
        return Cache::remember($key, $ttl, function () use ($query) {
            return $query->count();
        });
    }

    /**
     * Clear model cache by pattern
     */
    public static function clearModelCache($pattern = null)
    {
        $pattern = $pattern ?: strtolower(class_basename(static::class));
        
        // This would require a cache store that supports pattern deletion
        // For now, we'll use the CacheService for specific cache clearing
    }
}