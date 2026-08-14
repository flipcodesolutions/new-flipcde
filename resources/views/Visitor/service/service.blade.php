@extends('Visitor.layouts.app')
@section('title', ucfirst($service->title) . ' Services | FlipCode Solutions')
@section('meta_description', 'Get expert ' . ucfirst($service->title) . ' services from FlipCode Solutions, including mobile application development, web application development, CRM portals, custom software development, and ecommerce websites.')
@section('meta_keywords', strtolower($service->title) . ', mobile application development, web application development, CRM portal development, custom software development, ecommerce website development')
@section('og_title', ucfirst($service->title) . ' Services | FlipCode Solutions')
@section('og_description', 'Expert ' . ucfirst($service->title) . ' by FlipCode Solutions — Surendranagar, Gujarat. Free consultation.')
@section('og_image', asset($service->image ?? 'images/logo.webp'))

@section('structured_data')
    @include('Visitor.partials.seo-schemas', ['schemas' => \App\Helpers\SeoPresenter::servicePageSchemas($service)])
@endsection

@section('content')
    @php
        use App\Helpers\ServicePresenter;
        $parsed = ServicePresenter::parsedDetail($service);
        $features = ServicePresenter::features($service);
        $benefits = ServicePresenter::benefits();
        $processSteps = ServicePresenter::processSteps();
        $whyChoose = ServicePresenter::whyChoose();
        $serviceTitle = ucfirst($service->title);
    @endphp

    <main class="cp-page bl-page sv-page">
        {{-- 1. Hero --}}
        @include('Visitor.partials.cp-hero', [
            'eyebrow' => 'Our services',
            'title' => $serviceTitle,
            'lead' => ServicePresenter::introExcerpt($service),
            'ctaHref' => '#sv-cta',
            'ctaLabel' => 'Get Free Consultation',
            'crumbs' => [
                ['url' => route('visitor.home') . '#services', 'label' => 'Services'],
                ['label' => $serviceTitle],
            ],
            'floats' => [
                ['icon' => 'fa-check-circle', 'text' => 'Proven delivery'],
                ['icon' => 'fa-users', 'text' => 'Expert team'],
                ['icon' => 'fa-rocket', 'text' => 'Scalable solutions'],
            ],
        ])

        {{-- 2. Service overview --}}
        <section id="sv-overview" class="section sv-overview">
            <div class="container">
                <div class="sv-overview__grid sv-reveal">
                    <figure class="sv-overview__media">
                        <img src="{{ asset($service->image) }}" alt="{{ $serviceTitle }} — FlipCode IT services" loading="eager" decoding="async" width="800" height="520">
                    </figure>
                    <div class="sv-overview__content">
                        <p class="cp-kicker">Service overview</p>
                        <h2 class="cp-heading">{{ $serviceTitle }}</h2>
                        @if ($parsed['intro'])
                            <div class="bd-prose sv-overview__intro">{!! $parsed['intro'] !!}</div>
                        @endif
                    </div>
                </div>

                @if ($parsed['expertise'])
                    <div class="sv-card sv-reveal">
                        <h2 class="sv-card__title"><i class="fas fa-align-left" aria-hidden="true"></i> Detailed overview</h2>
                        <div class="bd-prose">{!! $parsed['expertise'] !!}</div>
                    </div>
                @elseif (! $parsed['intro'] && $service->detail)
                    <div class="sv-card sv-reveal">
                        <h2 class="sv-card__title"><i class="fas fa-align-left" aria-hidden="true"></i> Detailed overview</h2>
                        <div class="bd-prose">{!! $service->detail !!}</div>
                    </div>
                @endif
            </div>
        </section>

        {{-- 3. Key features --}}
        <!-- <section id="sv-features" class="section sv-features">
            <div class="container">
                <header class="cp-section-head sv-reveal">
                    <p class="cp-kicker">Key features</p>
                    <h2 class="cp-heading">What our {{ strtolower($serviceTitle) }} includes</h2>
                </header>
                <div class="sv-features__grid">
                    @foreach ($features as $feature)
                        <article class="sv-feature-card sv-reveal">
                            <span class="sv-feature-card__icon"><i class="fas {{ $feature['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $feature['title'] }}</h3>
                            <p>{{ $feature['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section> -->

        {{-- 4. Benefits --}}
        <section id="sv-benefits" class="section sv-benefits">
            <div class="container">
                <header class="cp-section-head sv-reveal">
                    <p class="cp-kicker">Benefits</p>
                    <h2 class="cp-heading">Why businesses choose this service</h2>
                </header>
                <div class="sv-benefits__grid">
                    @foreach ($benefits as $benefit)
                        <article class="sv-benefit sv-reveal">
                            <span class="sv-benefit__icon"><i class="fas {{ $benefit['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $benefit['title'] }}</h3>
                            <p>{{ $benefit['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 5. Process --}}
        <section id="sv-process" class="section sv-process">
            <div class="container">
                <header class="cp-section-head sv-reveal">
                    <p class="cp-kicker">How we work</p>
                    <h2 class="cp-heading">Our proven process</h2>
                    <p class="sv-section-lead">A clear, collaborative workflow from discovery through ongoing support.</p>
                </header>
                <ol class="sv-process__track sv-reveal">
                    @foreach ($processSteps as $index => $step)
                        <li class="sv-process__step">
                            <span class="sv-process__num" aria-hidden="true">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="sv-process__icon"><i class="fas {{ $step['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- 6. Why choose us --}}
        <section id="sv-why" class="section sv-why">
            <div class="container">
                <header class="cp-section-head sv-reveal">
                    <p class="cp-kicker">Why FlipCode</p>
                    <h2 class="cp-heading">Why choose us</h2>
                </header>
                <div class="sv-why__grid">
                    @foreach ($whyChoose as $item)
                        <article class="sv-why-card sv-reveal">
                            <span class="sv-why-card__icon"><i class="fas {{ $item['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 7. CTA --}}
        <section id="sv-cta" class="sv-cta sv-reveal" aria-labelledby="sv-cta-title">
            <div class="container sv-cta__inner">
                <h2 id="sv-cta-title">Ready to start your {{ strtolower($serviceTitle) }} project?</h2>
                <p>Talk to our team about your requirements and get a tailored plan for success.</p>
                <div class="sv-cta__actions">
                    <a href="{{ route('visitor.contact') }}" class="cp-hero__cta">Get Free Consultation</a>
                    <a href="{{ route('visitor.contact') }}" class="bl-btn bl-btn--ghost-light">Contact Us</a>
                </div>
            </div>
        </section>
    </main>
@endsection
