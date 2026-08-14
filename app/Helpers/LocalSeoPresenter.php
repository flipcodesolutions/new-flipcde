<?php

namespace App\Helpers;

use App\Models\Projects;
use App\Models\Services;
use Illuminate\Support\Facades\Cache;

class LocalSeoPresenter
{
    public static function isMobileAppPage(array $page): bool
    {
        return ($page['slug'] ?? '') === 'mobile-app-development-company-in-surendranagar'
            || str_contains($page['slug'] ?? '', 'mobile-app')
            || ($page['service_slug'] ?? '') === 'mobile-app-development';
    }

    public static function heroEyebrow(array $page): string
    {
        if (! empty($page['service'])) {
            return $page['service'] . ' in ' . ($page['city'] ?? 'Gujarat');
        }

        return 'Local services in ' . ($page['city'] ?? 'Gujarat');
    }

    public static function featuredImage(array $page): string
    {
        if (! empty($page['service_slug'])) {
            $service = Cache::remember(
                'visitor_service_slug_' . $page['service_slug'],
                now()->addHours(6),
                fn () => Services::query()->where('slug', $page['service_slug'])->first(['image'])
            );

            if ($service?->image) {
                return asset($service->image);
            }
        }

        return asset('visitor/images/herosection.webp');
    }

    /** @return list<array{name: string, icon: string, brand: bool}> */
    public static function techStack(array $page): array
    {
        if (self::isMobileAppPage($page)) {
            return [
                ['name' => 'Flutter', 'icon' => 'fa-mobile-screen', 'brand' => false],
                ['name' => 'React Native', 'icon' => 'fa-react', 'brand' => true],
                ['name' => 'Android', 'icon' => 'fa-android', 'brand' => true],
                ['name' => 'iOS', 'icon' => 'fa-apple', 'brand' => true],
                ['name' => 'Kotlin', 'icon' => 'fa-code', 'brand' => false],
                ['name' => 'Swift', 'icon' => 'fa-code', 'brand' => false],
                ['name' => 'Firebase', 'icon' => 'fa-fire', 'brand' => false],
                ['name' => 'Node.js', 'icon' => 'fa-node-js', 'brand' => true],
                ['name' => 'Laravel', 'icon' => 'fa-laravel', 'brand' => true],
            ];
        }

        return [
            ['name' => 'Laravel', 'icon' => 'fa-laravel', 'brand' => true],
            ['name' => 'PHP', 'icon' => 'fa-php', 'brand' => true],
            ['name' => 'Node.js', 'icon' => 'fa-node-js', 'brand' => true],
            ['name' => 'React.js', 'icon' => 'fa-react', 'brand' => true],
            ['name' => 'Next.js', 'icon' => 'fa-code', 'brand' => false],
            ['name' => 'MySQL', 'icon' => 'fa-database', 'brand' => false],
            ['name' => 'MongoDB', 'icon' => 'fa-leaf', 'brand' => false],
            ['name' => 'AWS', 'icon' => 'fa-aws', 'brand' => true],
            ['name' => 'Docker', 'icon' => 'fa-docker', 'brand' => true],
        ];
    }

    /** @return list<array{icon: string, title: string, text: string}> */
    public static function serviceCards(array $page): array
    {
        $icons = ['fa-mobile-alt', 'fa-paint-brush', 'fa-server', 'fa-cloud-upload-alt', 'fa-store', 'fa-cogs'];
        $cards = [];

        foreach ($page['sections'] ?? [] as $index => $section) {
            $cards[] = [
                'icon' => $icons[$index % count($icons)],
                'title' => $section['h2'],
                'text' => $section['content'],
            ];
        }

        if ($cards !== []) {
            return $cards;
        }

        if (self::isMobileAppPage($page)) {
            return [
                ['icon' => 'fa-mobile-alt', 'title' => 'Native & cross-platform apps', 'text' => 'Android and iOS applications built with Flutter and React Native for faster delivery.'],
                ['icon' => 'fa-palette', 'title' => 'UI/UX design', 'text' => 'User-centered interfaces, prototyping, and design systems tailored to your brand.'],
                ['icon' => 'fa-server', 'title' => 'Backend & APIs', 'text' => 'Secure APIs, admin panels, and cloud integrations to power your mobile product.'],
            ];
        }

        return [
            ['icon' => 'fa-laptop-code', 'title' => 'Custom development', 'text' => 'Tailored software solutions designed around your business goals and workflows.'],
            ['icon' => 'fa-chart-line', 'title' => 'Scalable architecture', 'text' => 'Modern, maintainable systems built to grow with your organization.'],
            ['icon' => 'fa-headset', 'title' => 'Dedicated support', 'text' => 'Reliable post-launch maintenance and ongoing optimization.'],
        ];
    }

    /** @return list<array{icon: string, title: string, text: string}> */
    public static function whyChoose(): array
    {
        return [
            ['icon' => 'fa-user-tie', 'title' => 'Experienced developers', 'text' => 'Skilled engineers with deep expertise across mobile, web, and cloud technologies.'],
            ['icon' => 'fa-arrows-spin', 'title' => 'Agile development', 'text' => 'Iterative sprints with transparent communication and rapid feedback loops.'],
            ['icon' => 'fa-clock', 'title' => 'On-time delivery', 'text' => 'Structured timelines and milestone tracking to launch when you need it.'],
            ['icon' => 'fa-layer-group', 'title' => 'Scalable architecture', 'text' => 'Future-ready systems designed to handle growth without costly rewrites.'],
            ['icon' => 'fa-shield-halved', 'title' => 'Secure applications', 'text' => 'Security-first development with best practices for data protection and compliance.'],
            ['icon' => 'fa-life-ring', 'title' => 'Post-launch support', 'text' => 'Continuous maintenance, updates, and optimization after your app goes live.'],
        ];
    }

    /** @return list<array{icon: string, title: string, text: string}> */
    public static function processSteps(array $page): array
    {
        if (self::isMobileAppPage($page)) {
            return [
                ['icon' => 'fa-search', 'title' => 'Discovery', 'text' => 'We align on goals, users, features, and success metrics for your mobile product.'],
                ['icon' => 'fa-pencil-ruler', 'title' => 'UI/UX design', 'text' => 'Wireframes, prototypes, and polished interfaces optimized for mobile experiences.'],
                ['icon' => 'fa-code', 'title' => 'Development', 'text' => 'Agile engineering with regular demos using Flutter, React Native, and robust backends.'],
                ['icon' => 'fa-vial', 'title' => 'Testing', 'text' => 'Rigorous QA across devices, performance checks, and security validation.'],
                ['icon' => 'fa-rocket', 'title' => 'Deployment', 'text' => 'App store submission, release management, and production rollout.'],
                ['icon' => 'fa-headset', 'title' => 'Support', 'text' => 'Monitoring, updates, and feature enhancements after launch.'],
            ];
        }

        return [
            ['icon' => 'fa-search', 'title' => 'Discovery', 'text' => 'Understanding your business needs, goals, and technical requirements.'],
            ['icon' => 'fa-project-diagram', 'title' => 'Planning', 'text' => 'Detailed roadmaps with timelines, milestones, and resource allocation.'],
            ['icon' => 'fa-code', 'title' => 'Development', 'text' => 'Agile implementation with transparent progress and regular updates.'],
            ['icon' => 'fa-life-ring', 'title' => 'Support', 'text' => 'Ongoing maintenance and optimization after delivery.'],
        ];
    }

    /** @return list<array{icon: string, name: string}> */
    public static function industries(array $page): array
    {
        if (self::isMobileAppPage($page)) {
            return [
                ['icon' => 'fa-heart-pulse', 'name' => 'Healthcare'],
                ['icon' => 'fa-graduation-cap', 'name' => 'Education'],
                ['icon' => 'fa-store', 'name' => 'Retail'],
                ['icon' => 'fa-truck', 'name' => 'Logistics'],
                ['icon' => 'fa-landmark', 'name' => 'Finance'],
                ['icon' => 'fa-industry', 'name' => 'Manufacturing'],
                ['icon' => 'fa-building', 'name' => 'Real Estate'],
                ['icon' => 'fa-utensils', 'name' => 'Food Delivery'],
                ['icon' => 'fa-plane', 'name' => 'Travel'],
            ];
        }

        return [
            ['icon' => 'fa-industry', 'name' => 'Manufacturing'],
            ['icon' => 'fa-store', 'name' => 'Retail & E-commerce'],
            ['icon' => 'fa-graduation-cap', 'name' => 'Education'],
            ['icon' => 'fa-heart-pulse', 'name' => 'Healthcare'],
            ['icon' => 'fa-landmark', 'name' => 'Finance'],
            ['icon' => 'fa-truck', 'name' => 'Logistics'],
        ];
    }

    /** @return \Illuminate\Support\Collection<int, Projects> */
    public static function projects(array $page, int $limit = 6)
    {
        $projects = Cache::remember('visitor_projects', now()->addHours(6), function () {
            return Projects::query()
                ->select(['id', 'title', 'image', 'image_mobile', 'platform', 'status', 'detail', 'detail_mobile'])
                ->where(function ($q) {
                    $q->where('status', 'active')->orWhereNull('status');
                })
                ->orderByDesc('id')
                ->get();
        });

        if (self::isMobileAppPage($page)) {
            $mobile = $projects->filter(fn (Projects $p) => in_array($p->visitorPlatformFilter(), ['mobile', 'both'], true));

            if ($mobile->isNotEmpty()) {
                return $mobile->take($limit)->values();
            }
        }

        return $projects->take($limit)->values();
    }

    /** @return list<array{value: int, suffix: string, label: string}> */
    public static function stats(): array
    {
        $stats = SeoPresenter::companyStats();

        return [
            ['value' => $stats['projects'], 'suffix' => '+', 'label' => 'Projects delivered'],
            ['value' => $stats['clients'], 'suffix' => '+', 'label' => 'Happy clients'],
            ['value' => $stats['years'], 'suffix' => '+', 'label' => 'Years experience'],
            ['value' => $stats['apps_published'], 'suffix' => '+', 'label' => 'Apps published'],
        ];
    }

    /** @return list<array{initials: string, name: string, role: string, quote: string}> */
    public static function testimonials(): array
    {
        return [
            [
                'initials' => 'KV',
                'name' => 'Kushal Varneshiya',
                'role' => 'Director at Argil Tile',
                'quote' => 'Professional team with excellent service quality. They delivered our project on time with modern design and outstanding performance.',
            ],
            [
                'initials' => 'JP',
                'name' => 'Jaydeep Parekh',
                'role' => 'UBN Director',
                'quote' => 'Their development expertise and communication were exceptional. The final product exceeded our expectations in every aspect.',
            ],
            [
                'initials' => 'HT',
                'name' => 'Himanshu Thakkar',
                'role' => 'Career & Culture MD',
                'quote' => 'Very reliable and highly skilled team. They helped us build a scalable and user-friendly platform with great support.',
            ],
        ];
    }

    public static function projectImage(Projects $project, array $page = []): ?string
    {
        if (self::isMobileAppPage($page)) {
            $img = $project->image_mobile ?: $project->image;

            return $img ? asset($img) : null;
        }

        return $project->image ? asset($project->image) : null;
    }

    public static function projectExcerpt(Projects $project): string
    {
        $raw = $project->detail_mobile ?: $project->detail;

        return \Illuminate\Support\Str::limit(strip_tags($raw ?? ''), 110, '…');
    }

    public static function projectBadges(Projects $project): array
    {
        return match ($project->visitorPlatformFilter()) {
            'mobile' => ['Mobile'],
            'both' => ['Web', 'Mobile'],
            default => ['Web'],
        };
    }
}
