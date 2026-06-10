<?php

namespace App\Services;

use App\Models\Technology;
use Illuminate\Support\Facades\Cache;

class TechnologyService
{
    public const CACHE_KEY = 'active_technologies_header';

    /**
     * Get all active technologies for header/home sections.
     */
    public function getActiveTechnologies()
    {
        return Cache::remember(self::CACHE_KEY, now()->addHours(12), function () {
            return Technology::orderBy('title', 'asc')
                ->get(['id', 'title', 'slug', 'image']);
        });
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
