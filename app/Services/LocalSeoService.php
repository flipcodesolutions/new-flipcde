<?php

namespace App\Services;

class LocalSeoService
{
    public function company(): array
    {
        return config('seo_local.company', []);
    }

    public function getPage(string $slug): ?array
    {
        $page = config("seo_local.pages.{$slug}");

        if (!$page) {
            return null;
        }

        return array_merge($page, [
            'slug' => $slug,
            'company' => $this->company(),
        ]);
    }

    public function allSlugs(): array
    {
        return array_keys(config('seo_local.pages', []));
    }

    public function allPages(): array
    {
        return collect($this->allSlugs())
            ->mapWithKeys(fn (string $slug) => [$slug => $this->getPage($slug)])
            ->all();
    }

    public function relatedPages(array $page, int $limit = 5): array
    {
        return collect($this->allPages())
            ->filter(fn (array $p, string $slug) => $slug !== $page['slug'])
            ->filter(fn (array $p) => ($p['city'] ?? '') === ($page['city'] ?? ''))
            ->take($limit)
            ->all();
    }

    public function structuredDataSchemas(array $page): array
    {
        $company = $page['company'];

        $schemas = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'ProfessionalService',
                'name' => $company['name'],
                'description' => $page['meta_description'],
                'url' => url()->current(),
                'image' => $company['logo'],
                'telephone' => $company['phone'],
                'email' => $company['email'],
                'priceRange' => '$$',
                'foundingDate' => (string) $company['founded'],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $company['street'],
                    'addressLocality' => $company['city'],
                    'addressRegion' => $company['state'],
                    'postalCode' => $company['postal_code'],
                    'addressCountry' => $company['country'],
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $company['latitude'],
                    'longitude' => $company['longitude'],
                ],
                'openingHours' => $company['hours'],
                'areaServed' => [
                    '@type' => 'City',
                    'name' => $page['city'],
                ],
                'hasOfferCatalog' => [
                    '@type' => 'OfferCatalog',
                    'name' => $page['service'] ?? 'IT Services',
                    'itemListElement' => [
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Custom Software Development']],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Web Development']],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Mobile App Development']],
                    ],
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('visitor.home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => route('visitor.locations')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $page['h1'], 'item' => url()->current()],
                ],
            ],
        ];

        if (!empty($page['faqs'])) {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => collect($page['faqs'])->map(fn (array $faq) => [
                    '@type' => 'Question',
                    'name' => $faq['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['a'],
                    ],
                ])->values()->all(),
            ];
        }

        return $schemas;
    }
}
