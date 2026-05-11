<?php

namespace App\Services;

use App\Models\Service;
use App\Models\Services;
use Illuminate\Support\Facades\Cache;

class ServiceService
{
    /**
     * Fetch all active services for the header menu.
     */
    public function getActiveServices()
    {
        return Cache::remember('active_services_header', now()->addHours(12), function () {
            return Services::orderBy('title', 'asc')
                ->get(['id', 'title', 'slug']);
        });
    }
}
