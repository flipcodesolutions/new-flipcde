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
    @php
        use App\Helpers\LocalSeoPresenter;
        $serviceCards = LocalSeoPresenter::serviceCards($page);
        $techStack = LocalSeoPresenter::techStack($page);
        $whyChoose = LocalSeoPresenter::whyChoose();
        $processSteps = LocalSeoPresenter::processSteps($page);
        $industries = LocalSeoPresenter::industries($page);
        $projects = LocalSeoPresenter::projects($page);
        $stats = LocalSeoPresenter::stats();
        $testimonials = LocalSeoPresenter::testimonials();
        $phoneTel = preg_replace('/[^0-9+]/', '', $page['company']['phone']);
    @endphp

    <main class="cp-page bl-page ls-page">
        {{-- Hero --}}
        @include('Visitor.partials.cp-hero', [
            'eyebrow' => LocalSeoPresenter::heroEyebrow($page),
            'title' => $page['h1'],
            'lead' => $page['intro'],
            'ctaHref' => '#ls-cta',
            'ctaLabel' => 'Get Free Consultation',
            'crumbs' => [
                ['url' => route('visitor.home') . '#services', 'label' => 'Services'],
                ['label' => $page['h1']],
            ],
            'floats' => [
                ['icon' => 'fa-bolt', 'text' => '24h response'],
                ['icon' => 'fa-star', 'text' => 'Trusted locally'],
                ['icon' => 'fa-rocket', 'text' => 'Proven delivery'],
            ],
        ])

        {{-- 1. Service overview --}}
        <section id="ls-overview" class="section ls-overview">
            <div class="container">
                <div class="ls-overview__grid ls-reveal">
                    <figure class="ls-overview__media">
                        <span class="ls-overview__glow" aria-hidden="true"></span>
                        <img src="{{ LocalSeoPresenter::featuredImage($page) }}" alt="{{ $page['h1'] }}" loading="eager" decoding="async" width="800" height="520">
                    </figure>
                    <div class="ls-overview__content">
                        <p class="cp-kicker">Service overview</p>
                        <h2 class="cp-heading">{{ $page['h1'] }}</h2>
                        <p class="ls-overview__lead">{{ $page['intro'] }}</p>

                        @foreach ($page['sections'] ?? [] as $section)
                            <div class="ls-overview__block">
                                <h3>{{ $section['h2'] }}</h3>
                                <p>{{ $section['content'] }}</p>
                            </div>
                        @endforeach

                        @if (! empty($page['service_slug']))
                            <a href="{{ route('visitor.service', $page['service_slug']) }}" class="bl-btn bl-btn--primary ls-overview__link">
                                View full {{ $page['service'] }} services
                            </a>
                        @endif
                    </div>
                </div>

                <div class="ls-contact-strip ls-reveal">
                    <div class="ls-contact-strip__item">
                        <span class="ls-contact-strip__icon"><i class="fas fa-location-dot" aria-hidden="true"></i></span>
                        <div>
                            <strong>Visit us</strong>
                            <address class="not-italic">
                                {{ $page['company']['street'] }}, {{ $page['company']['city'] }}, {{ $page['company']['state'] }} {{ $page['company']['postal_code'] }}
                            </address>
                        </div>
                    </div>
                    <div class="ls-contact-strip__item">
                        <span class="ls-contact-strip__icon"><i class="fas fa-phone" aria-hidden="true"></i></span>
                        <div>
                            <strong>Call us</strong>
                            <a href="tel:{{ $phoneTel }}">{{ $page['company']['phone'] }}</a>
                        </div>
                    </div>
                    <div class="ls-contact-strip__item">
                        <span class="ls-contact-strip__icon"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                        <div>
                            <strong>Email</strong>
                            <a href="mailto:{{ $page['company']['email'] }}">{{ $page['company']['email'] }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Technology stack --}}
        <section id="ls-tech" class="section ls-tech">
            <div class="container">
                <header class="cp-section-head ls-reveal">
                    <p class="cp-kicker">Technology stack</p>
                    <h2 class="cp-heading">Tools we build with</h2>
                    <p class="ls-section-lead">Modern, battle-tested technologies for reliable, scalable digital products.</p>
                </header>
                <div class="ls-tech__grid">
                    @foreach ($techStack as $tech)
                        <article class="ls-tech-card ls-reveal">
                            <span class="ls-tech-card__icon">
                                <i class="{{ $tech['brand'] ? 'fa-brands' : 'fas' }} {{ $tech['icon'] }}" aria-hidden="true"></i>
                            </span>
                            <span class="ls-tech-card__name">{{ $tech['name'] }}</span>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 3. App development services --}}
        <section id="ls-services" class="section ls-services">
            <div class="container">
                <header class="cp-section-head ls-reveal">
                    <p class="cp-kicker">Our services</p>
                    <h2 class="cp-heading">
                        @if (! empty($page['service']))
                            {{ $page['service'] }} services
                        @else
                            What we deliver
                        @endif
                    </h2>
                </header>
                <div class="ls-services__grid">
                    @foreach ($serviceCards as $card)
                        <article class="ls-service-card ls-reveal">
                            <span class="ls-service-card__icon"><i class="fas {{ $card['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 4. Why choose us --}}
        <section id="ls-why" class="section ls-why">
            <div class="container">
                <header class="cp-section-head ls-reveal">
                    <p class="cp-kicker">Why FlipCode</p>
                    <h2 class="cp-heading">Why choose us</h2>
                </header>
                <div class="ls-why__grid">
                    @foreach ($whyChoose as $item)
                        <article class="ls-why-card ls-reveal">
                            <span class="ls-why-card__icon"><i class="fas {{ $item['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 5. Development process --}}
        <section id="ls-process" class="section ls-process">
            <div class="container">
                <header class="cp-section-head ls-reveal">
                    <p class="cp-kicker">How we work</p>
                    <h2 class="cp-heading">Our development process</h2>
                    <p class="ls-section-lead">A proven workflow from first conversation to launch and beyond.</p>
                </header>
                <ol class="ls-process__track ls-reveal">
                    @foreach ($processSteps as $index => $step)
                        <li class="ls-process__step">
                            <span class="ls-process__num" aria-hidden="true">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="ls-process__icon"><i class="fas {{ $step['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- 6. Industries --}}
        <section id="ls-industries" class="section ls-industries">
            <div class="container">
                <header class="cp-section-head ls-reveal">
                    <p class="cp-kicker">Industries</p>
                    <h2 class="cp-heading">Industries we serve</h2>
                </header>
                <div class="ls-industries__grid">
                    @foreach ($industries as $industry)
                        <article class="ls-industry ls-reveal">
                            <span class="ls-industry__icon"><i class="fas {{ $industry['icon'] }}" aria-hidden="true"></i></span>
                            <span>{{ $industry['name'] }}</span>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 7. Project showcase --}}
        @if ($projects->isNotEmpty())
            <section id="ls-projects" class="section ls-projects">
                <div class="container">
                    <header class="cp-section-head ls-reveal">
                        <p class="cp-kicker">Portfolio</p>
                        <h2 class="cp-heading">Project showcase</h2>
                        <p class="ls-section-lead">Recent work delivered for clients across industries.</p>
                    </header>
                    <div class="ls-projects__grid" id="project-grid" data-project-detail-url="{{ route('visitor.project.detail', ['id' => '__ID__']) }}">
                        @foreach ($projects as $project)
                            <article class="ls-project-card project-card ls-reveal" data-project-id="{{ $project->id }}" data-project-title="{{ $project->title }}">
                                <div class="ls-project-card__media">
                                    @if ($img = LocalSeoPresenter::projectImage($project, $page))
                                        <img src="{{ $img }}" alt="{{ $project->title }}" loading="lazy" decoding="async" width="480" height="300">
                                    @else
                                        <div class="ls-project-card__placeholder">No image</div>
                                    @endif
                                    <div class="ls-project-card__badges">
                                        @foreach (LocalSeoPresenter::projectBadges($project) as $badge)
                                            <span class="bl-chip">{{ $badge }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="ls-project-card__body">
                                    <h3>{{ $project->title }}</h3>
                                    <p>{{ LocalSeoPresenter::projectExcerpt($project) }}</p>
                                    <button type="button" class="bl-btn bl-btn--primary bl-btn--sm" data-project-detail data-project-id="{{ $project->id }}">View project</button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="ls-projects__more ls-reveal">
                        <a href="{{ route('visitor.project') }}" class="bl-btn bl-btn--ghost">View all projects</a>
                    </div>
                </div>
            </section>
        @endif

        {{-- 8. Statistics --}}
        <section id="ls-stats" class="section ls-stats" aria-label="Company statistics">
            <div class="container">
                <div class="ls-stats__grid">
                    @foreach ($stats as $stat)
                        <article class="ls-stat ls-reveal">
                            <span class="ls-stat__value"><span class="stat-number" data-count="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}">0{{ $stat['suffix'] }}</span></span>
                            <span class="ls-stat__label">{{ $stat['label'] }}</span>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 9. Testimonials --}}
        <section id="ls-testimonials" class="section ls-testimonials" aria-labelledby="ls-testimonials-title">
            <div class="container">
                <header class="cp-section-head ls-reveal">
                    <p class="cp-kicker">Testimonials</p>
                    <h2 id="ls-testimonials-title" class="cp-heading">What our clients say</h2>
                </header>
                <div class="ab-testimonials__wrap ls-reveal">
                    <button type="button" class="ab-testimonials__nav ab-testimonials__nav--prev" aria-label="Previous testimonial">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <div class="ab-testimonials__track" tabindex="0" aria-label="Client testimonials">
                        @foreach ($testimonials as $item)
                            <article class="ab-testimonial ls-testimonial">
                                <div class="ab-testimonial__header">
                                    <div class="ab-testimonial__avatar" aria-hidden="true">{{ $item['initials'] }}</div>
                                    <div>
                                        <cite>{{ $item['name'] }}</cite>
                                        <p>{{ $item['role'] }}</p>
                                    </div>
                                </div>
                                <div class="ab-testimonial__stars" aria-label="5 out of 5 stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <blockquote><p>"{{ $item['quote'] }}"</p></blockquote>
                            </article>
                        @endforeach
                    </div>
                    <button type="button" class="ab-testimonials__nav ab-testimonials__nav--next" aria-label="Next testimonial">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </section>

        {{-- 10. FAQ --}}
        @if (! empty($page['faqs']))
            <section id="ls-faq" class="cp-faq section" aria-labelledby="ls-faq-title">
                <div class="container">
                    <header class="cp-section-head ls-reveal">
                        <p class="cp-kicker">FAQ</p>
                        <h2 id="ls-faq-title" class="cp-heading">Frequently asked questions</h2>
                    </header>
                    <div class="cp-accordion ls-reveal">
                        @foreach ($page['faqs'] as $index => $faq)
                            <details class="cp-accordion__item" @if ($index === 0) open @endif>
                                <summary>{{ $faq['q'] }}</summary>
                                <p>{{ $faq['a'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Related services --}}
        @if (! empty($related))
            <section id="ls-related" class="section ls-related">
                <div class="container">
                    <header class="cp-section-head ls-reveal">
                        <p class="cp-kicker">Explore more</p>
                        <h2 class="cp-heading">Related services in {{ $page['city'] }}</h2>
                    </header>
                    <div class="ls-related__grid">
                        @foreach ($related as $slug => $relatedPage)
                            <a href="{{ route('visitor.local', $slug) }}" class="ls-related-card ls-reveal">
                                <h3>{{ $relatedPage['h1'] }}</h3>
                                <p>{{ Str::limit($relatedPage['intro'], 100) }}</p>
                                <span class="ls-related-card__link">Learn more <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- 11. Final CTA --}}
        <section id="ls-cta" class="ls-cta ls-reveal" aria-labelledby="ls-cta-title">
            <div class="container ls-cta__inner">
                <h2 id="ls-cta-title">Ready to start your project in {{ $page['city'] }}?</h2>
                <p>Book a free consultation with our team. We respond within 24 hours on working days.</p>
                <div class="ls-cta__actions">
                    <a href="{{ route('visitor.contact') }}" class="cp-hero__cta">Get Free Consultation</a>
                    <a href="tel:{{ $phoneTel }}" class="bl-btn bl-btn--ghost-light"><i class="fas fa-phone" aria-hidden="true"></i> Call Now</a>
                </div>
            </div>
        </section>
    </main>

    <div id="projectDetailModal" class="detail-modal cp-page bl-page" aria-labelledby="projectDetailTitle" role="dialog" aria-modal="true" hidden>
        <div class="detail-modal__toolbar">
            <h2 id="projectDetailTitle" class="detail-modal__title">Project Details</h2>
            <button type="button" class="detail-modal__close project-modal-close" aria-label="Close"><i class="fas fa-times" aria-hidden="true"></i></button>
        </div>
        <div class="detail-modal__body" id="projectDetailBody"></div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('visitor/js/projects.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/projects.js') }}" defer></script>
@endpush
