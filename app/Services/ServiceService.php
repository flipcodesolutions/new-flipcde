<?php

namespace App\Services;

use App\Models\Service;
use App\Models\Services;
use Illuminate\Support\Facades\Cache;

class ServiceService
{
    public const CACHE_KEY_HEADER = 'active_services_header';

    public const CACHE_KEY_HOME = 'visitor_home_services';

    /**
     * Fetch all active services for the header menu.
     */
    public function getActiveServices()
    {
        return Cache::remember(self::CACHE_KEY_HEADER, now()->addHours(12), function () {
            return Services::orderBy('title', 'asc')
                ->get(['id', 'title', 'slug']);
        });
    }

    public function getHomeServices()
    {
        return Cache::remember(self::CACHE_KEY_HOME, now()->addHours(12), function () {
            return Services::orderBy('title', 'asc')
                ->get(['id', 'title', 'slug', 'image', 'detail']);
        });
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_HEADER);
        Cache::forget(self::CACHE_KEY_HOME);
    }
}
