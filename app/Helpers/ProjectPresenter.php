<?php

namespace App\Helpers;

use App\Models\Projects;
use Illuminate\Support\Str;

class ProjectPresenter
{
    public static function sections(string $html): array
    {
        $sections = [];
        if ($html === '') {
            return $sections;
        }

        if (! preg_match_all('/<h([2-3])[^>]*>(.*?)<\/h\1>(.*?)(?=<h[2-3]|$)/is', $html, $matches, PREG_SET_ORDER)) {
            return ['overview' => ['title' => 'Overview', 'body' => $html]];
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

        return $sections ?: ['overview' => ['title' => 'Overview', 'body' => $html]];
    }

    public static function technologies(Projects $project): array
    {
        $tech = [];
        $platform = $project->platformLabel();
        if ($platform) {
            $tech[] = $platform;
        }

        $haystack = Str::lower(strip_tags(
            ($project->detail ?? '') . ' ' . ($project->detail_mobile ?? '')
        ));

        foreach (['Laravel', 'React', 'Vue', 'Flutter', 'React Native', 'PHP', 'MySQL', 'AWS', 'Android', 'iOS'] as $item) {
            if (Str::contains($haystack, Str::lower($item))) {
                $tech[] = $item;
            }
        }

        return array_values(array_unique($tech));
    }

    public static function gallery(Projects $project): array
    {
        $images = [];
        foreach (['image', 'image_mobile', 'image_seo', 'image_social_media'] as $field) {
            if (! empty($project->{$field})) {
                $images[] = [
                    'src' => $project->{$field},
                    'label' => Str::title(str_replace('_', ' ', $field)),
                ];
            }
        }

        return $images;
    }

    public static function timeline(): array
    {
        return [
            ['step' => 'Discovery', 'text' => 'Requirements, goals, and scope alignment.'],
            ['step' => 'Design', 'text' => 'UX flows, UI design, and architecture planning.'],
            ['step' => 'Development', 'text' => 'Agile sprints with regular demos and feedback.'],
            ['step' => 'Launch', 'text' => 'Deployment, QA, and post-launch support.'],
        ];
    }
}
