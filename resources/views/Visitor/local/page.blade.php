@extends('Visitor.layouts.app')

@section('title', $page['title'])
@section('meta_description', $page['meta_description'])
@section('meta_keywords', $page['meta_keywords'] ?? '')
@section('og_title', $page['title'])
@section('og_description', $page['meta_description'])
@section('og_type', 'website')

@section('structured_data')
    @foreach ($structuredDataSchemas as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}</script>
    @endforeach
@endsection

@section('content')
<main>
    <nav aria-label="Breadcrumb" class="breadcrumb-nav container pt-24 pb-2">
        <a href="{{ route('visitor.home') }}">Home</a>
        <span aria-hidden="true"> / </span>
        <a href="{{ route('visitor.locations') }}">Locations</a>
        <span aria-hidden="true"> / </span>
        <span aria-current="page">{{ $page['city'] }}</span>
    </nav>
    <section class="page-banner section">
        <div class="container text-center">
            <h1 style="color: white; font-size: 2.5rem; margin-bottom: 1rem;">{{ $page['h1'] }}</h1>
            <p style="color: white; max-width: 700px; margin: 0 auto;">{{ $page['intro'] }}</p>
            <div class="mt-6 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('visitor.contact') }}" class="btn btn-primary">Get Free Consultation</a>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $page['company']['phone']) }}" class="btn btn-outline" style="color: white; border-color: white;">
                    Call {{ $page['company']['phone'] }}
                </a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container max-w-4xl">
            @foreach ($page['sections'] ?? [] as $section)
                <article class="mb-10">
                    <h2 class="section-title text-2xl mb-4">{{ $section['h2'] }}</h2>
                    <p class="text-gray-700 leading-relaxed text-lg">{{ $section['content'] }}</p>
                </article>
            @endforeach

            @if (!empty($page['service_slug']))
                <div class="mb-10 p-6 bg-primary/5 rounded-lg border border-primary/20">
                    <h2 class="text-xl font-bold mb-2">Explore Our {{ $page['service'] }} Services</h2>
                    <p class="mb-4 text-gray-700">Learn more about our full {{ strtolower($page['service']) }} capabilities, process, and pricing.</p>
                    <a href="{{ route('visitor.service', $page['service_slug']) }}" class="btn btn-primary">
                        View {{ $page['service'] }} Services
                    </a>
                </div>
            @endif

            <div class="grid md:grid-cols-2 gap-6 mb-10">
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-xl font-bold mb-3">Visit Us in Surendranagar</h2>
                        <address class="not-italic text-gray-700">
                            <p class="mb-2"><strong>{{ $page['company']['name'] }}</strong></p>
                            <p>{{ $page['company']['street'] }}</p>
                            <p>{{ $page['company']['city'] }}, {{ $page['company']['state'] }} {{ $page['company']['postal_code'] }}</p>
                            <p class="mt-2"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $page['company']['phone']) }}" class="text-primary">{{ $page['company']['phone'] }}</a></p>
                            <p><a href="mailto:{{ $page['company']['email'] }}" class="text-primary">{{ $page['company']['email'] }}</a></p>
                        </address>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-xl font-bold mb-3">Technologies We Use</h2>
                        <ul class="space-y-2 text-gray-700">
                            <li>Laravel, PHP, Node.js, Express.js</li>
                            <li>React.js, Next.js, JavaScript</li>
                            <li>React Native, Flutter</li>
                            <li>MySQL, MongoDB, PostgreSQL</li>
                            <li>AWS, DigitalOcean, Docker</li>
                        </ul>
                        <a href="{{ route('visitor.about') }}" class="inline-block mt-4 text-primary font-semibold hover:underline">About FlipCode Solutions →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (!empty($page['faqs']))
        <section class="section" style="background-color: #f9f9f9;">
            <div class="container max-w-4xl">
                <h2 class="section-title text-center mb-8">Frequently Asked Questions</h2>
                <div class="space-y-4">
                    @foreach ($page['faqs'] as $faq)
                        <details class="card">
                            <summary class="card-body cursor-pointer font-bold text-lg">{{ $faq['q'] }}</summary>
                            <div class="px-6 pb-4 text-gray-700">{{ $faq['a'] }}</div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (!empty($related))
        <section class="section">
            <div class="container">
                <h2 class="section-title text-center mb-8">Related Services in {{ $page['city'] }}</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($related as $slug => $relatedPage)
                        <a href="{{ route('visitor.local', $slug) }}" class="card hover:shadow-lg transition-shadow">
                            <div class="card-body">
                                <h3 class="font-bold text-primary">{{ $relatedPage['h1'] }}</h3>
                                <p class="text-sm text-gray-600 mt-2">{{ Str::limit($relatedPage['intro'], 100) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section cta-banner cta-banner--default">
        <div class="container text-center py-16">
            <h2>Ready to Start Your Project in {{ $page['city'] }}?</h2>
            <p>Contact FlipCode Solutions today for a free consultation. We respond within 24 hours.</p>
            <a href="{{ route('visitor.contact') }}" class="btn bg-white text-primary font-semibold px-6 py-3 rounded-full shadow hover:bg-gray-100 transition">
                Contact Us Today
            </a>
        </div>
    </section>
</main>
@endsection
