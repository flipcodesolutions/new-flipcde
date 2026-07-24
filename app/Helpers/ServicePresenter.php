<?php

namespace App\Helpers;

use App\Models\Services;

class ServicePresenter
{
    public static function parsedDetail(Services $service): array
    {
        $detail = $service->detail ?? '';
        $parts = explode('Our Expertise Includes:', $detail);

        return [
            'intro' => trim($parts[0] ?? ''),
            'expertise' => trim($parts[1] ?? ''),
        ];
    }

    public static function introExcerpt(Services $service, int $limit = 160): string
    {
        $parsed = self::parsedDetail($service);

        return \Illuminate\Support\Str::limit(strip_tags($parsed['intro'] ?: $service->detail), $limit, '…');
    }

    /** @return list<string> */
    public static function expertiseItems(string $expertiseHtml): array
    {
        if ($expertiseHtml === '') {
            return [];
        }

        if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $expertiseHtml, $matches)) {
            $items = array_values(array_filter(array_map(
                fn (string $item) => trim(strip_tags($item)),
                $matches[1]
            )));

            if ($items !== []) {
                return $items;
            }
        }

        return array_values(array_filter(preg_split('/\r\n|\r|\n|•/', strip_tags($expertiseHtml)) ?: []));
    }

    /** @return list<array{icon: string, title: string, text: string}> */
    public static function features(Services $service): array
    {
        $parsed = self::parsedDetail($service);
        $items = self::expertiseItems($parsed['expertise']);
        $icons = ['fa-code', 'fa-mobile-alt', 'fa-shield-alt', 'fa-rocket', 'fa-cogs', 'fa-chart-line', 'fa-cloud', 'fa-paint-brush'];

        if ($items !== []) {
            return array_map(function (string $text, int $index) use ($icons) {
                return [
                    'icon' => $icons[$index % count($icons)],
                    'title' => \Illuminate\Support\Str::limit($text, 48),
                    'text' => $text,
                ];
            }, $items, array_keys($items));
        }

        return [
            ['icon' => 'fa-layer-group', 'title' => 'End-to-end delivery', 'text' => 'Strategy, design, development, and launch handled by one expert team.'],
            ['icon' => 'fa-users', 'title' => 'Dedicated experts', 'text' => 'Specialists aligned to your goals with clear communication at every stage.'],
            ['icon' => 'fa-shield-alt', 'title' => 'Secure & scalable', 'text' => 'Built with performance, security, and future growth in mind.'],
            ['icon' => 'fa-headset', 'title' => 'Ongoing support', 'text' => 'Reliable post-launch support to keep your solution running smoothly.'],
        ];
    }

    /** @return list<array{icon: string, title: string, text: string}> */
    public static function benefits(): array
    {
        return [
            ['icon' => 'fa-bolt', 'title' => 'Faster time to market', 'text' => 'Agile delivery helps you launch sooner without compromising quality.'],
            ['icon' => 'fa-hand-holding-usd', 'title' => 'Cost-effective', 'text' => 'High-value solutions tailored to real business budgets and ROI.'],
            ['icon' => 'fa-sliders-h', 'title' => 'Fully customizable', 'text' => 'Every feature shaped around your workflows, users, and growth plans.'],
            ['icon' => 'fa-globe', 'title' => 'Global standards', 'text' => 'Modern practices trusted by businesses across industries worldwide.'],
        ];
    }

    /** @return list<array{icon: string, title: string, text: string}> */
    public static function processSteps(): array
    {
        return [
            ['icon' => 'fa-search', 'title' => 'Discovery', 'text' => 'We understand your business needs, goals, and challenges through in-depth consultation.'],
            ['icon' => 'fa-project-diagram', 'title' => 'Planning', 'text' => 'Detailed project plans with timelines, milestones, and clear resource allocation.'],
            ['icon' => 'fa-code', 'title' => 'Execution', 'text' => 'Agile implementation with regular updates and transparent progress tracking.'],
            ['icon' => 'fa-life-ring', 'title' => 'Support', 'text' => 'Ongoing maintenance and optimization to keep your solution effective and up to date.'],
        ];
    }

    /** @return list<array{icon: string, title: string, text: string}> */
    public static function whyChoose(): array
    {
        return [
            ['icon' => 'fa-laptop-code', 'title' => 'Technical expertise', 'text' => 'Deep experience across modern web, mobile, and cloud technologies.'],
            ['icon' => 'fa-headset', 'title' => 'Dedicated support', 'text' => 'Responsive, reliable support when you need it most.'],
            ['icon' => 'fa-hand-holding-dollar', 'title' => 'Cost effective', 'text' => 'Premium quality without unnecessary overhead.'],
            ['icon' => 'fa-shield-halved', 'title' => 'Security first', 'text' => 'Strong protection practices for your data and applications.'],
            ['icon' => 'fa-gauge-high', 'title' => 'Agile methodology', 'text' => 'Flexible sprints with clear communication and fast iteration.'],
            ['icon' => 'fa-arrows-to-circle', 'title' => 'Custom solutions', 'text' => 'Tailored products built around your unique business goals.'],
        ];
    }
}
