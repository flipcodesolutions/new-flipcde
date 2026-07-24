<?php

namespace App\Helpers;

use App\Models\Blog;
use Illuminate\Support\Str;

class BlogPresenter
{
    public const CATEGORIES = [
        'Mobile' => ['mobile', 'android', 'ios', 'flutter', 'react native', 'app'],
        'Web' => ['web', 'website', 'frontend', 'backend', 'laravel', 'react', 'vue'],
        'CRM' => ['crm', 'portal', 'customer relationship'],
        'Ecommerce' => ['ecommerce', 'e-commerce', 'shop', 'store', 'woocommerce'],
        'Software' => ['software', 'custom software', 'saas', 'enterprise'],
        'Technology' => ['technology', 'tech', 'digital', 'ai', 'cloud', 'cyber'],
    ];

    public const TAGS = [
        'Development', 'Design', 'Business', 'Tutorial', 'Insights', 'Best Practices',
    ];

    public static function category(Blog $blog): string
    {
        $haystack = Str::lower($blog->title . ' ' . strip_tags($blog->detail));

        foreach (self::CATEGORIES as $label => $keywords) {
            foreach ($keywords as $keyword) {
                if (Str::contains($haystack, $keyword)) {
                    return $label;
                }
            }
        }

        return 'Technology';
    }

    public static function tags(Blog $blog): array
    {
        $haystack = Str::lower($blog->title . ' ' . strip_tags($blog->detail));
        $matched = [];

        foreach (self::TAGS as $tag) {
            if (Str::contains($haystack, Str::lower($tag))) {
                $matched[] = $tag;
            }
        }

        if (empty($matched)) {
            $matched[] = 'Insights';
        }

        return array_slice($matched, 0, 3);
    }

    public static function excerpt(Blog $blog, int $limit = 120): string
    {
        return Str::limit(strip_tags($blog->detail), $limit, '…');
    }

    public static function readingTime(Blog $blog): int
    {
        $words = str_word_count(strip_tags($blog->detail));

        return max(1, (int) ceil($words / 200));
    }

    public static function viewCount(Blog $blog): int
    {
        return ($blog->id * 47) + 120 + (strlen(strip_tags($blog->detail)) % 80);
    }

    public static function trendingScore(Blog $blog): int
    {
        $daysOld = max(1, $blog->created_at->diffInDays(now()));

        return (int) (self::viewCount($blog) / sqrt($daysOld));
    }

    public static function author(): array
    {
        return [
            'name' => 'FlipCode Team',
            'initials' => 'FC',
            'role' => 'FlipCode Solutions',
        ];
    }

    public static function categoryKeywords(string $category): array
    {
        return self::CATEGORIES[$category] ?? [];
    }

    public static function applyCategoryScope($query, string $category): void
    {
        $keywords = self::categoryKeywords($category);
        if (empty($keywords)) {
            return;
        }

        $query->where(function ($builder) use ($keywords) {
            foreach ($keywords as $keyword) {
                $builder->orWhere('title', 'like', '%' . $keyword . '%')
                    ->orWhere('detail', 'like', '%' . $keyword . '%');
            }
        });
    }

    public static function applyTagScope($query, string $tag): void
    {
        $query->where(function ($builder) use ($tag) {
            $builder->where('title', 'like', '%' . $tag . '%')
                ->orWhere('detail', 'like', '%' . $tag . '%');
        });
    }

    public static function categoryCounts(): array
    {
        $counts = [];
        foreach (array_keys(self::CATEGORIES) as $label) {
            $counts[$label] = 0;
        }

        Blog::query()->select(['id', 'title', 'detail'])->orderByDesc('id')->get()->each(function (Blog $blog) use (&$counts) {
            $counts[self::category($blog)]++;
        });

        return $counts;
    }

    public static function tableOfContents(string $html): array
    {
        $toc = [];

        if (! preg_match_all('/<h([2-4])([^>]*)>(.*?)<\/h\1>/is', $html, $matches, PREG_SET_ORDER)) {
            return $toc;
        }

        foreach ($matches as $index => $match) {
            $text = trim(strip_tags($match[3]));
            if ($text === '') {
                continue;
            }

            $toc[] = [
                'level' => (int) $match[1],
                'text' => $text,
                'id' => 'section-' . ($index + 1) . '-' . Str::slug($text),
            ];
        }

        return $toc;
    }

    public static function contentWithHeadingIds(string $html): string
    {
        $index = 0;

        return preg_replace_callback('/<h([2-4])([^>]*)>(.*?)<\/h\1>/is', function (array $match) use (&$index) {
            $index++;
            $text = trim(strip_tags($match[3]));
            $id = 'section-' . $index . '-' . Str::slug($text);

            if ($text === '' || str_contains($match[2], 'id=')) {
                return $match[0];
            }

            return '<h' . $match[1] . $match[2] . ' id="' . $id . '">' . $match[3] . '</h' . $match[1] . '>';
        }, $html) ?? $html;
    }

    public static function authorBio(): string
    {
        return 'The FlipCode Team shares practical insights on web, mobile, and custom software development — helping businesses build smarter digital products.';
    }
}
