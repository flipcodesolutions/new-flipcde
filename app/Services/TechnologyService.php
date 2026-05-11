<?php

namespace App\Services;

use App\Models\Technology;

class TechnologyService
{
    /**
     * Get all active technologies (or customize as needed)
     */
    public function getActiveTechnologies()
    {
        return Technology::orderBy('title', 'asc')
            ->get();
    }
}
