<?php

return [

    'site_url' => rtrim(env('APP_URL', 'https://flipcodesolutions.com'), '/'),

    'site_name' => 'FlipCode Solutions',

    'legal_name' => 'FlipCode Solutions Private Limited',

    'alternate_names' => [
        'FlipCode Solutions Pvt. Ltd.',
        'FlipCode',
        'FlipCode Solutions Surendranagar',
    ],

    'tagline' => 'Web, mobile, and custom software development company in Surendranagar, Gujarat, India.',

    'description' => 'FlipCode Solutions is an IT company in Surendranagar, Gujarat, India offering web development, mobile app development (Android & iOS), CRM portals, ERP, custom software, and ecommerce solutions for businesses in India and worldwide. Founded in September 2023.',

    'logo_path' => '/images/logo.webp',

    'favicon_path' => '/images/favicon.ico',

    'phone' => '+91-9979404044',

    'email' => 'contact@flipcodesolutions.com',

    'founding_date' => '2023-09',

    /*
    | Shared visitor-facing counters (home, about, local SEO, etc.).
    | Years of experience are derived from founding_date at runtime.
    */
    'stats' => [
        'projects' => 70,
        'clients' => 70,
        'team_members' => 20,
        'countries' => 6,
        'apps_published' => 80,
    ],

    'address' => [
        'street' => 'Nr. Panama Sales, Dalmill Road',
        'city' => 'Surendranagar',
        'state' => 'Gujarat',
        'postal_code' => '363001',
        'country' => 'IN',
    ],

    'geo' => [
        'latitude' => 22.7284,
        'longitude' => 71.6370,
    ],

    'hours' => 'Mo-Fr 10:30-19:30',

    'areas_served' => ['India', 'Gujarat', 'Surendranagar', 'Nigeria', 'Australia', 'United States', 'United Kingdom'],

    'knows_about' => [
        'Web development',
        'Mobile app development',
        'Android app development',
        'iOS app development',
        'React Native',
        'Flutter',
        'Laravel development',
        'Custom software development',
        'CRM portal development',
        'ERP software',
        'Ecommerce website development',
        'UI/UX design',
        'IT consulting',
    ],

    'services' => [
        'Web application development',
        'Mobile application development',
        'Custom software development',
        'CRM portal development',
        'Ecommerce website development',
        'Laravel & PHP development',
        'UI/UX design',
        'Software maintenance & support',
    ],

    'social' => [
        'https://www.facebook.com/flipcodesolutions',
        'https://www.linkedin.com/company/flipcode-solutions-private-limited/',
        'https://www.instagram.com/flipcodesolutions',
    ],

    'ai_crawlers' => [
        'GPTBot',
        'ChatGPT-User',
        'ClaudeBot',
        'anthropic-ai',
        'Google-Extended',
        'PerplexityBot',
        'Applebot-Extended',
        'cohere-ai',
        'Bytespider',
    ],

];
