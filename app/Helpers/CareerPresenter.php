<?php

namespace App\Helpers;

use App\Models\Career;
use Illuminate\Support\Str;

class CareerPresenter
{
    public static function sections(string $html): array
    {
        $sections = [];
        if (! preg_match_all('/<h([2-3])[^>]*>(.*?)<\/h\1>(.*?)(?=<h[2-3]|$)/is', $html, $matches, PREG_SET_ORDER)) {
            return ['overview' => $html];
        }

        foreach ($matches as $match) {
            $title = trim(strip_tags($match[2]));
            $body = trim($match[3]);
            if ($title !== '') {
                $sections[Str::slug($title)] = [
                    'title' => $title,
                    'body' => $body,
                ];
            }
        }

        return $sections ?: ['overview' => $html];
    }

    public static function meta(Career $career): array
    {
        return [
            ['icon' => 'fa-map-marker-alt', 'label' => 'Location', 'value' => 'Surendranagar, Gujarat'],
            ['icon' => 'fa-briefcase', 'label' => 'Experience', 'value' => '1–5 years'],
            ['icon' => 'fa-clock', 'label' => 'Employment', 'value' => 'Full-time'],
            ['icon' => 'fa-building', 'label' => 'Department', 'value' => 'Engineering'],
            ['icon' => 'fa-indian-rupee-sign', 'label' => 'Salary', 'value' => 'Competitive'],
            ['icon' => 'fa-calendar-alt', 'label' => 'Posted', 'value' => $career->created_at?->format('M j, Y') ?? 'Recently'],
        ];
    }

    public static function perks(): array
    {
        return [
            ['icon' => 'fa-laptop-code', 'title' => 'Modern stack', 'text' => 'Work with current web and mobile technologies.'],
            ['icon' => 'fa-users', 'title' => 'Collaborative team', 'text' => 'Supportive culture with mentorship and growth.'],
            ['icon' => 'fa-chart-line', 'title' => 'Career growth', 'text' => 'Clear paths to advance your skills and role.'],
            ['icon' => 'fa-heart', 'title' => 'Work-life balance', 'text' => 'Flexible environment that respects your time.'],
        ];
    }
}
