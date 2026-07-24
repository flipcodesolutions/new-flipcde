<!DOCTYPE html>
<html lang="en">

<head>

    <title>@yield('title', 'FlipCode Solutions | Mobile App, Web App, CRM & Custom Software')</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="format-detection" content="telephone=no">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="FlipCode Solutions">
    <meta name="application-name" content="FlipCode Solutions">
    <meta name="msapplication-TileColor" content="#ff6600">
    <meta name="msapplication-config" content="browserconfig.xml">
    <meta name="theme-color" content="#ff6600">
    <meta name="description"
        content="{{ \Illuminate\Support\Str::limit(strip_tags(trim($__env->yieldContent('meta_description', 'FlipCode Solutions delivers web and mobile app development, CRM, and custom software services for businesses in India and global markets.'))), 155, '') }}">
    <meta name="keywords"
        content="@yield('meta_keywords', 'FlipCode Solutions, mobile application development, web application development, CRM portal development, custom software development, ecommerce website development, Gujarat, India, Nigeria, Australia, USA, UK')">
    <meta name="author" content="FlipCode Solutions Private Limited">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <meta name="language" content="English">
    <meta name="content-language" content="en">
    <meta name="revisit-after" content="7 days">
    <meta name="geo.region" content="IN-GJ">
    <meta name="geo.placename" content="Surendranagar, Gujarat, India">
    <meta name="geo.position" content="22.7284;71.6370">
    <meta name="ICBM" content="22.7284, 71.6370">
    <meta name="distribution" content="global">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', 'FlipCode Solutions | Web, Mobile & IT Services')))">
    <meta property="og:description" content="@yield('og_description', $__env->yieldContent('meta_description', 'Leading IT solutions provider offering web, mobile, cloud, AI/ML, and cybersecurity services.'))">
    <meta property="og:image" content="@yield('og_image', asset('images/logo.webp'))">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'FlipCode Solutions - web and mobile app development services')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="FlipCode Solutions">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', trim($__env->yieldContent('title', 'FlipCode Solutions | Web, Mobile & IT Services')))">
    <meta name="twitter:description" content="@yield('twitter_description', $__env->yieldContent('meta_description', 'Leading IT solutions provider offering web development, mobile app development, cloud services, AI/ML, cybersecurity, and IT consulting.'))">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/logo.webp'))">
    <meta name="twitter:image:alt" content="@yield('twitter_image_alt', 'FlipCode Solutions - web and mobile app development services')">

    <!-- Canonical URL -->
    <link rel="canonical" href="@yield('canonical_url', request()->url())">
    <link rel="alternate" hreflang="x-default" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-IN" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-US" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-GB" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-AU" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-NG" href="{{ request()->url() }}">

    @verbatim
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "Organization",
                "name": "FlipCode Solutions Private Limited",
                "url": "https://flipcodesolutions.com",
                "logo": "https://flipcodesolutions.com/images/logo.webp",
                "description": "IT company in Surendranagar, Gujarat offering web development, mobile app development, custom software, ERP, CRM, and SaaS solutions since 2010.",
                "foundingDate": "2010",
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "Nr. Panama Sales, Dalmill Road",
                    "addressLocality": "Surendranagar",
                    "addressRegion": "Gujarat",
                    "postalCode": "363001",
                    "addressCountry": "IN"
                },
                "geo": {
                    "@type": "GeoCoordinates",
                    "latitude": 22.7284,
                    "longitude": 71.6370
                },
                "contactPoint": [{
                    "@type": "ContactPoint",
                    "telephone": "+91-9979404044",
                    "contactType": "customer service",
                    "areaServed": ["IN", "NG", "AU", "US", "GB"],
                    "availableLanguage": ["en"]
                }],
                "areaServed": [
                    {"@type": "AdministrativeArea", "name": "Gujarat"},
                    {"@type": "Country", "name": "India"},
                    {"@type": "Country", "name": "Nigeria"},
                    {"@type": "Country", "name": "Australia"},
                    {"@type": "Country", "name": "United States"},
                    {"@type": "Country", "name": "United Kingdom"}
                ],
                "sameAs": [
                    "https://www.facebook.com/flipcodesolutions",
                    "https://www.linkedin.com/company/flipcode-solutions-private-limited/",
                    "https://www.instagram.com/flipcodesolutions"
                ]
            }
        </script>
    @endverbatim
    @verbatim
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "LocalBusiness",
                "@id": "https://flipcodesolutions.com/#localbusiness",
                "name": "FlipCode Solutions Pvt. Ltd.",
                "image": "https://flipcodesolutions.com/images/logo.webp",
                "url": "https://flipcodesolutions.com",
                "telephone": "+91-9979404044",
                "email": "contact@flipcodesolutions.com",
                "priceRange": "$$",
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "Nr. Panama Sales, Dalmill Road",
                    "addressLocality": "Surendranagar",
                    "addressRegion": "Gujarat",
                    "postalCode": "363001",
                    "addressCountry": "IN"
                },
                "geo": {
                    "@type": "GeoCoordinates",
                    "latitude": 22.7284,
                    "longitude": 71.6370
                },
                "openingHoursSpecification": [{
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"],
                    "opens": "10:30",
                    "closes": "19:30"
                }],
                "sameAs": [
                    "https://www.facebook.com/flipcodesolutions",
                    "https://www.linkedin.com/company/flipcode-solutions-private-limited/",
                    "https://www.instagram.com/flipcodesolutions"
                ]
            }
        </script>
    @endverbatim
    @verbatim
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "WebSite",
                "name": "FlipCode Solutions",
                "url": "https://flipcodesolutions.com",
                "inLanguage": "en",
                "publisher": {"@type": "Organization", "name": "FlipCode Solutions Private Limited"},
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "https://flipcodesolutions.com/blogs?search={search_term_string}",
                    "query-input": "required name=search_term_string"
                }
            }
        </script>
    @endverbatim
    @yield('structured_data')

    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    @stack('preload')

    @php $assetV = \App\Helpers\Util::assetVersion('visitor/css/style.css'); @endphp
    <style>
        *,:after,:before{box-sizing:border-box}html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Inter,sans-serif;color:#5c5c5c;line-height:1.5}
        .container{width:100%;max-width:80rem;margin:0 auto;padding:0 1rem}header[role=banner]{position:fixed;top:0;left:0;width:100%;z-index:50}
`        .site-header--solid,.site-header--hero{background:hsla(0,0%,100%,.92);backdrop-filter:blur(4px)}.site-header--solid{box-shadow:0 1px 2px rgba(0,0,0,.05)}
        .text-primary{color:#ff6600}.bg-primary{background-color:#ff6600}.btn{display:inline-flex;align-items:center;justify-content:center;border-radius:.375rem;padding:.75rem 1.5rem;font-weight:500;text-decoration:none}
        .btn-primary{background:#ff6600;color:#fff}.hidden{display:none}
    </style>
    <link rel="preload" href="{{ asset('visitor/css/style.css') }}?v={{ $assetV }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('visitor/css/style.css') }}?v={{ $assetV }}"></noscript>
    <link rel="preload" href="{{ asset('visitor/css/extras.css') }}?v={{ \App\Helpers\Util::assetVersion('visitor/css/extras.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('visitor/css/extras.css') }}?v={{ \App\Helpers\Util::assetVersion('visitor/css/extras.css') }}"></noscript>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    @stack('styles')
</head>

<body @if(config('services.recaptcha.site_key')) data-recaptcha-key="{{ config('services.recaptcha.site_key') }}" @endif>
    @include('Visitor.menu.menu')
    @yield('content')

    <footer class="site-footer" role="contentinfo">
        <div class="container">
            <div class="site-footer__top">
                <section class="site-footer__brand">
                    <a href="{{ url('/') }}" class="site-footer__logo">
                        <img src="{{ asset('visitor/images/logo.webp') }}" alt="FlipCode Solutions" width="160" height="40" loading="lazy" decoding="async">
                    </a>
                    <p class="site-footer__about">
                        Premier IT solutions for web, mobile, cloud, and custom software — helping businesses grow and scale worldwide.
                    </p>
                    <div class="site-footer__social" role="list" aria-label="Social media links">
                        <a href="https://www.facebook.com/flipcodesolutions" aria-label="Follow us on Facebook"
                            target="_blank" rel="noopener noreferrer" role="listitem">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a href="https://www.linkedin.com/company/flipcode-solutions-private-limited/"
                            aria-label="Connect with us on LinkedIn" target="_blank" rel="noopener noreferrer" role="listitem">
                            <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                        </a>
                        <a href="https://www.instagram.com/flipcodesolutions" aria-label="Follow us on Instagram"
                            target="_blank" rel="noopener noreferrer" role="listitem">
                            <i class="fab fa-instagram" aria-hidden="true"></i>
                        </a>
                    </div>
                </section>

                <nav class="site-footer__col" aria-label="Quick navigation">
                    <h2 class="site-footer__heading">Company</h2>
                    <ul>
                        <li><a href="{{ route('visitor.home') }}">Home</a></li>
                        <li><a href="{{ route('visitor.about') }}">About</a></li>
                        <li><a href="{{ route('visitor.project') }}">Projects</a></li>
                        <li><a href="{{ route('visitor.blog') }}">Blog</a></li>
                        <li><a href="{{ route('visitor.career') }}">Careers</a></li>
                        <li><a href="{{ route('visitor.contact') }}">Contact</a></li>
                    </ul>
                </nav>

                <nav class="site-footer__col" aria-label="Local IT services">
                    <h2 class="site-footer__heading">Services</h2>
                    <ul>
                        <li><a href="{{ route('visitor.local', 'it-company-in-surendranagar') }}">IT Company Surendranagar</a></li>
                        <li><a href="{{ route('visitor.local', 'web-development-company-in-surendranagar') }}">Web Development</a></li>
                        <li><a href="{{ route('visitor.local', 'mobile-app-development-company-in-surendranagar') }}">Mobile App Development</a></li>
                        <li><a href="{{ route('visitor.local', 'software-company-in-surendranagar') }}">Software Company</a></li>
                        <li><a href="{{ route('visitor.locations') }}">All Locations</a></li>
                    </ul>
                </nav>

                <section class="site-footer__col site-footer__contact">
                    <h2 class="site-footer__heading">Get in Touch</h2>
                    <ul>
                        <li>
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <span>Nr. Panama Sales, Dalmill Road<br>Surendranagar, Gujarat 363001</span>
                        </li>
                        <li>
                            <i class="fas fa-phone" aria-hidden="true"></i>
                            <a href="tel:+919979404044">+91 9979 404044</a>
                        </li>
                        <li>
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                            <a href="mailto:contact@flipcodesolutions.com">contact@flipcodesolutions.com</a>
                        </li>
                        <li>
                            <i class="fas fa-clock" aria-hidden="true"></i>
                            <span>Mon–Fri: 10:30 AM – 7:30 PM</span>
                        </li>
                    </ul>
                    <a href="{{ route('visitor.contact') }}" class="site-footer__cta">Talk to Us →</a>
                </section>
            </div>

            <div class="site-footer__bottom">
                <p>&copy; {{ date('Y') }} FlipCode Solutions Private Limited. All rights reserved.</p>
                <div class="site-footer__bottom-links">
                    <a href="{{ url('/sitemap.xml') }}">Sitemap</a>
                    <a href="{{ route('visitor.contact') }}">Support</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('visitor/js/main.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/main.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
