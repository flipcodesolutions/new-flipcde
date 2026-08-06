@extends('Visitor.layouts.app')
@section('title', 'About FlipCode Solutions | Mobile App, Web App & Custom Software Company')
@section('meta_description', 'Learn about FlipCode Solutions, a software company serving Gujarat, India, Nigeria, Australia, USA, and UK with web, mobile, and custom development services.')
@section('meta_keywords', 'about FlipCode Solutions, mobile application development company, web application company, CRM portal development, custom software development company, ecommerce site developers')
@section('og_title', 'About FlipCode Solutions | Software Company Since 2010')
@section('og_description', 'Discover FlipCode Solutions — Surendranagar-based IT company delivering web, mobile, and custom software worldwide since 2010.')
@section('og_image', asset('visitor/images/about.webp'))

@section('structured_data')
    @include('Visitor.partials.seo-schemas', ['schemas' => [
        \App\Helpers\SeoPresenter::webPageSchema(
            'About FlipCode Solutions',
            'Learn about FlipCode Solutions — IT and software development company in Surendranagar, Gujarat, India.',
            route('visitor.about'),
            'AboutPage'
        ),
        \App\Helpers\SeoPresenter::breadcrumbSchema([['label' => 'About']]),
    ]])
@endsection

@section('content')
    <main class="ab-page cp-page">
        {{-- 1. Hero (Contact page design) --}}
        @include('Visitor.partials.cp-hero', [
            'eyebrow' => 'FlipCode Solutions Pvt. Ltd.',
            'title' => 'Crafting digital excellence since 2010',
            'lead' => 'From a bold vision in Surendranagar to a trusted global technology partner — we design and deliver web, mobile, and custom software that helps businesses lead with confidence.',
            'ctaHref' => '#ab-story',
            'ctaLabel' => 'Discover Our Story',
            'crumbs' => [
                ['label' => 'About'],
            ],
            'floats' => [
                ['icon' => 'fa-rocket', 'text' => 'Since 2010'],
                ['icon' => 'fa-globe', 'text' => 'Global reach'],
                ['icon' => 'fa-award', 'text' => '15+ years'],
            ],
        ])

        {{-- 2. Our Story --}}
        <section id="ab-story" class="ab-story section" aria-labelledby="ab-story-title">
            <div class="container">
                <div class="ab-story__grid">
                    <div class="ab-story__content ab-reveal">
                        <p class="ab-kicker">Our Story</p>
                        <h2 id="ab-story-title" class="ab-heading">A legacy of innovation &amp; growth</h2>
                        <p class="ab-lead">
                            <strong>FlipCode Solutions Pvt. Ltd.</strong> is the evolved identity of Perfetto Solutions, founded in 2010 in Surendranagar, Gujarat, by Late Mr. Hemal Shukla. What began as a bold step into web development and software design has grown into a trusted technology partner for businesses worldwide.
                        </p>
                        <p class="ab-copy">
                            Born from the educational legacy of Shiv Computers — established in 1998 — our roots run deep in programming excellence. In 2023, we embraced a new chapter as FlipCode Solutions, reflecting our growth, vision, and commitment to impactful digital solutions.
                        </p>
                    </div>

                    <div class="ab-story__visual ab-reveal ab-reveal--delay">
                        <div class="ab-story__image-wrap">
                            <img src="{{ asset('visitor/images/about.webp') }}" alt="FlipCode Solutions team collaboration" loading="lazy" decoding="async" width="640" height="480">
                            <div class="ab-story__badge">
                                <span class="ab-story__badge-num">15+</span>
                                <span class="ab-story__badge-label">Years of excellence</span>
                            </div>
                        </div>
                    </div>
                </div>

                <ol class="ab-timeline ab-reveal" aria-label="Company history timeline">
                    <li class="ab-timeline__item">
                        <span class="ab-timeline__year">1998</span>
                        <div class="ab-timeline__body">
                            <h3>Shiv Computers founded</h3>
                            <p>Mr. Hemal Shukla establishes an institute where thousands learn C, Java, PHP, Android, Python, and more.</p>
                        </div>
                    </li>
                    <li class="ab-timeline__item">
                        <span class="ab-timeline__year">2010</span>
                        <div class="ab-timeline__body">
                            <h3>Perfetto Solutions begins</h3>
                            <p>A sister concern of Shiv Computers steps into the corporate world with web development and software design.</p>
                        </div>
                    </li>
                    <li class="ab-timeline__item">
                        <span class="ab-timeline__year">2010–2023</span>
                        <div class="ab-timeline__body">
                            <h3>100+ projects delivered</h3>
                            <p>Quality, reliability, and innovation earn trust from clients across industries and geographies.</p>
                        </div>
                    </li>
                    <li class="ab-timeline__item">
                        <span class="ab-timeline__year">2023</span>
                        <div class="ab-timeline__body">
                            <h3>FlipCode Solutions emerges</h3>
                            <p>Rebranded as a private limited company — positioned for smarter, scalable, future-ready IT services.</p>
                        </div>
                    </li>
                    <li class="ab-timeline__item ab-timeline__item--accent">
                        <span class="ab-timeline__year">Today</span>
                        <div class="ab-timeline__body">
                            <h3>Global technology partner</h3>
                            <p>We build partnerships — not just software — empowering businesses across India and worldwide.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        {{-- 3. Who We Are --}}
        <section id="ab-identity" class="ab-identity section" aria-labelledby="ab-identity-title">
            <div class="container">
                <header class="ab-section-head ab-reveal">
                    <p class="ab-kicker">Who We Are</p>
                    <h2 id="ab-identity-title" class="ab-heading">Mission, vision &amp; values</h2>
                    <p class="ab-lead ab-section-head__lead">We don't just build software — we build partnerships that drive lasting digital transformation.</p>
                </header>

                <div class="ab-mv-grid ab-reveal">
                    <article class="ab-glass-card ab-glass-card--mission">
                        <div class="ab-glass-card__icon"><i class="fas fa-bullseye" aria-hidden="true"></i></div>
                        <h3>Our Mission</h3>
                        <p>To empower businesses through innovative technology solutions that drive growth, enhance efficiency, and create competitive advantages in the digital marketplace.</p>
                    </article>
                    <article class="ab-glass-card ab-glass-card--vision">
                        <div class="ab-glass-card__icon"><i class="fas fa-eye" aria-hidden="true"></i></div>
                        <h3>Our Vision</h3>
                        <p>To be the leading provider of transformative IT solutions that shape the future of businesses worldwide, setting new standards for innovation, quality, and client satisfaction.</p>
                    </article>
                </div>

                <div class="ab-values-grid ab-reveal">
                    <article class="ab-value-card">
                        <div class="ab-value-card__icon"><i class="fas fa-check-circle" aria-hidden="true"></i></div>
                        <h4>Excellence</h4>
                        <p>We strive for excellence in everything — from code quality to client service.</p>
                    </article>
                    <article class="ab-value-card">
                        <div class="ab-value-card__icon"><i class="fas fa-lightbulb" aria-hidden="true"></i></div>
                        <h4>Innovation</h4>
                        <p>We explore new ideas and technologies to deliver cutting-edge solutions.</p>
                    </article>
                    <article class="ab-value-card">
                        <div class="ab-value-card__icon"><i class="fas fa-handshake" aria-hidden="true"></i></div>
                        <h4>Integrity</h4>
                        <p>Transparency, honesty, and ethical standards guide every engagement.</p>
                    </article>
                    <article class="ab-value-card">
                        <div class="ab-value-card__icon"><i class="fas fa-users" aria-hidden="true"></i></div>
                        <h4>Teamwork</h4>
                        <p>The best results come from passionate people working together.</p>
                    </article>
                    <article class="ab-value-card">
                        <div class="ab-value-card__icon"><i class="fas fa-heart" aria-hidden="true"></i></div>
                        <h4>Client Focus</h4>
                        <p>Understanding and meeting client needs is our highest priority.</p>
                    </article>
                    <article class="ab-value-card">
                        <div class="ab-value-card__icon"><i class="fas fa-rocket" aria-hidden="true"></i></div>
                        <h4>Growth Mindset</h4>
                        <p>We embrace challenges and learn from every experience.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- 4. Why Choose Us --}}
        <section id="ab-why" class="ab-why section" aria-labelledby="ab-why-title">
            <div class="container">
                <header class="ab-section-head ab-reveal">
                    <p class="ab-kicker">Why Choose Us</p>
                    <h2 id="ab-why-title" class="ab-heading">What makes FlipCode different</h2>
                </header>

                <div class="ab-features-grid">
                    <article class="ab-feature ab-reveal">
                        <div class="ab-feature__icon"><i class="fas fa-laptop-code" aria-hidden="true"></i></div>
                        <h3>Technical Expertise</h3>
                        <p>Deep experience across modern web, mobile, and cloud technologies.</p>
                    </article>
                    <article class="ab-feature ab-reveal ab-reveal--delay">
                        <div class="ab-feature__icon"><i class="fas fa-headset" aria-hidden="true"></i></div>
                        <h3>Dedicated Support</h3>
                        <p>Reliable, responsive support so your systems stay productive.</p>
                    </article>
                    <article class="ab-feature ab-reveal">
                        <div class="ab-feature__icon"><i class="fas fa-hand-holding-dollar" aria-hidden="true"></i></div>
                        <h3>Cost Effective</h3>
                        <p>High-value solutions designed for real business budgets.</p>
                    </article>
                    <article class="ab-feature ab-reveal ab-reveal--delay">
                        <div class="ab-feature__icon"><i class="fas fa-shield-halved" aria-hidden="true"></i></div>
                        <h3>Security First</h3>
                        <p>Strong protection practices for your data and applications.</p>
                    </article>
                    <article class="ab-feature ab-reveal">
                        <div class="ab-feature__icon"><i class="fas fa-gauge-high" aria-hidden="true"></i></div>
                        <h3>Agile Delivery</h3>
                        <p>Flexible sprints with clear communication at every milestone.</p>
                    </article>
                    <article class="ab-feature ab-reveal ab-reveal--delay">
                        <div class="ab-feature__icon"><i class="fas fa-arrows-to-circle" aria-hidden="true"></i></div>
                        <h3>Custom Solutions</h3>
                        <p>Tailored products built around your unique business goals.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- 5. Achievements --}}
        <section id="ab-stats" class="ab-stats section" aria-labelledby="ab-stats-title">
            <div class="container">
                <header class="ab-section-head ab-section-head--light ab-reveal">
                    <p class="ab-kicker ab-kicker--light">Our Achievements</p>
                    <h2 id="ab-stats-title" class="ab-heading ab-heading--light">Numbers that reflect our impact</h2>
                </header>

                <div class="ab-stats__grid ab-reveal">
                    <div class="ab-stats__item">
                        <div class="stat-number" data-count="15" aria-label="15 plus years of experience">0+</div>
                        <p class="ab-stats__label">Years of Experience</p>
                    </div>
                    <div class="ab-stats__item">
                        <div class="stat-number" data-count="100" aria-label="100 plus happy customers">0+</div>
                        <p class="ab-stats__label">Happy Customers</p>
                    </div>
                    <div class="ab-stats__item">
                        <div class="stat-number" data-count="100" aria-label="100 plus projects delivered">0+</div>
                        <p class="ab-stats__label">Projects Delivered</p>
                    </div>
                    <div class="ab-stats__item">
                        <div class="stat-number" data-count="6" aria-label="6 plus countries served">0+</div>
                        <p class="ab-stats__label">Countries Served</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 6. Team --}}
        <section id="ab-team" class="ab-team section" aria-labelledby="ab-team-title">
            <div class="container">
                <header class="ab-section-head ab-reveal">
                    <p class="ab-kicker">Meet Our Team</p>
                    <h2 id="ab-team-title" class="ab-heading">The people behind our success</h2>
                    <p class="ab-lead ab-section-head__lead">Passionate experts united by a shared commitment to quality and innovation.</p>
                </header>

                <div class="ab-team__grid">
                    <article class="ab-team-card ab-reveal">
                        <div class="ab-team-card__photo">
                            <img src="{{ asset('visitor/images/teams/ceo.jpg') }}" alt="Ravirajsinh Gohil, CEO and Founder" loading="lazy" decoding="async" width="400" height="400">
                            <div class="ab-team-card__overlay">
                                <div class="ab-team-card__social">
                                    <a href="https://www.linkedin.com/company/flipcode-solutions-private-limited/" target="_blank" rel="noopener noreferrer" aria-label="FlipCode on LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="ab-team-card__body">
                            <h3>Ravirajsinh Gohil</h3>
                            <p class="ab-team-card__role">CEO &amp; Founder</p>
                            <p class="ab-team-card__bio">Over a decade of IT leadership driving FlipCode toward future-ready products and long-term client partnerships.</p>
                        </div>
                    </article>

                    <article class="ab-team-card ab-reveal ab-reveal--delay">
                        <div class="ab-team-card__photo">
                            <img src="{{ asset('visitor/images/teams/cto.jpg') }}" alt="Jigar Parmar, CTO" loading="lazy" decoding="async" width="400" height="400">
                            <div class="ab-team-card__overlay">
                                <div class="ab-team-card__social">
                                    <a href="https://www.linkedin.com/company/flipcode-solutions-private-limited/" target="_blank" rel="noopener noreferrer" aria-label="FlipCode on LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="ab-team-card__body">
                            <h3>Jigar Parmar</h3>
                            <p class="ab-team-card__role">CTO</p>
                            <p class="ab-team-card__bio">Architect of our technical vision — software architecture, cloud solutions, and emerging technologies.</p>
                        </div>
                    </article>

                    <article class="ab-team-card ab-reveal">
                        <div class="ab-team-card__photo">
                            <img src="{{ asset('visitor/images/teams/rudrika.jpg') }}" alt="Rudrika Dave, Lead Full Stack Developer" loading="lazy" decoding="async" width="400" height="400">
                            <div class="ab-team-card__overlay">
                                <div class="ab-team-card__social">
                                    <a href="https://www.linkedin.com/company/flipcode-solutions-private-limited/" target="_blank" rel="noopener noreferrer" aria-label="FlipCode on LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="ab-team-card__body">
                            <h3>Rudrika Dave</h3>
                            <p class="ab-team-card__role">Lead Full Stack Developer</p>
                            <p class="ab-team-card__bio">Five years crafting seamless, user-friendly applications with clean code and innovative problem-solving.</p>
                        </div>
                    </article>

                    <article class="ab-team-card ab-reveal ab-reveal--delay">
                        <div class="ab-team-card__photo">
                            <img src="{{ asset('visitor/images/teams/praksahjpg.jpg') }}" alt="Prakash Kaliya, Lead Mobile App Developer" loading="lazy" decoding="async" width="400" height="400">
                            <div class="ab-team-card__overlay">
                                <div class="ab-team-card__social">
                                    <a href="https://www.linkedin.com/company/flipcode-solutions-private-limited/" target="_blank" rel="noopener noreferrer" aria-label="FlipCode on LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="ab-team-card__body">
                            <h3>Prakash Kaliya</h3>
                            <p class="ab-team-card__role">Lead Mobile App Developer</p>
                            <p class="ab-team-card__bio">Seven years building high-performing mobile apps with React Native, Flutter, and native technologies.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        {{-- 7. Process --}}
        <section id="ab-process" class="ab-process section" aria-labelledby="ab-process-title">
            <div class="container">
                <header class="ab-section-head ab-reveal">
                    <p class="ab-kicker">Our Process</p>
                    <h2 id="ab-process-title" class="ab-heading">From idea to launch</h2>
                    <p class="ab-lead ab-section-head__lead">A proven, transparent workflow that keeps quality and momentum at every stage.</p>
                </header>

                <ol class="ab-process__track ab-reveal">
                    <li class="ab-process__step">
                        <span class="ab-process__num" aria-hidden="true">01</span>
                        <div class="ab-process__icon"><i class="fas fa-lightbulb" aria-hidden="true"></i></div>
                        <h3>Discovery</h3>
                        <p>We understand your vision, goals, and requirements in depth.</p>
                    </li>
                    <li class="ab-process__step">
                        <span class="ab-process__num" aria-hidden="true">02</span>
                        <div class="ab-process__icon"><i class="fas fa-pencil-ruler" aria-hidden="true"></i></div>
                        <h3>Design</h3>
                        <p>Intuitive interfaces crafted for engagement and usability.</p>
                    </li>
                    <li class="ab-process__step">
                        <span class="ab-process__num" aria-hidden="true">03</span>
                        <div class="ab-process__icon"><i class="fas fa-code" aria-hidden="true"></i></div>
                        <h3>Development</h3>
                        <p>Skilled engineers bring your product to life with clean architecture.</p>
                    </li>
                    <li class="ab-process__step">
                        <span class="ab-process__num" aria-hidden="true">04</span>
                        <div class="ab-process__icon"><i class="fas fa-vial" aria-hidden="true"></i></div>
                        <h3>Testing</h3>
                        <p>Rigorous QA ensures performance, security, and reliability.</p>
                    </li>
                    <li class="ab-process__step">
                        <span class="ab-process__num" aria-hidden="true">05</span>
                        <div class="ab-process__icon"><i class="fas fa-rocket" aria-hidden="true"></i></div>
                        <h3>Launch</h3>
                        <p>Seamless deployment with ongoing support and maintenance.</p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- 8. Testimonials --}}
        <section id="ab-testimonials" class="ab-testimonials section" aria-labelledby="ab-testimonials-title">
            <div class="container">
                <header class="ab-section-head ab-reveal">
                    <p class="ab-kicker">Client Testimonials</p>
                    <h2 id="ab-testimonials-title" class="ab-heading">Trusted by businesses worldwide</h2>
                </header>

                <div class="ab-testimonials__wrap ab-reveal">
                    <button type="button" class="ab-testimonials__nav ab-testimonials__nav--prev" aria-label="Previous testimonial">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>

                    <div class="ab-testimonials__track" tabindex="0" aria-label="Client testimonials">
                        <article class="ab-testimonial">
                            <div class="ab-testimonial__header">
                                <div class="ab-testimonial__avatar" aria-hidden="true">KV</div>
                                <div>
                                    <cite>Kushal Varneshiya</cite>
                                    <p>Director at Argil Tile</p>
                                </div>
                            </div>
                            <div class="ab-testimonial__stars" aria-label="5 out of 5 stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <blockquote><p>"Professional team with excellent service quality. They delivered our project on time with modern design and outstanding performance."</p></blockquote>
                        </article>

                        <article class="ab-testimonial">
                            <div class="ab-testimonial__header">
                                <div class="ab-testimonial__avatar" aria-hidden="true">JP</div>
                                <div>
                                    <cite>Jaydeep Parekh</cite>
                                    <p>UBN Director</p>
                                </div>
                            </div>
                            <div class="ab-testimonial__stars" aria-label="5 out of 5 stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <blockquote><p>"Their development expertise and communication were exceptional. The final product exceeded our expectations in every aspect."</p></blockquote>
                        </article>

                        <article class="ab-testimonial">
                            <div class="ab-testimonial__header">
                                <div class="ab-testimonial__avatar" aria-hidden="true">HT</div>
                                <div>
                                    <cite>Himanshu Thakkar</cite>
                                    <p>Career &amp; Culture MD</p>
                                </div>
                            </div>
                            <div class="ab-testimonial__stars" aria-label="5 out of 5 stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <blockquote><p>"Very reliable and highly skilled team. They helped us build a scalable and user-friendly platform with great support."</p></blockquote>
                        </article>
                    </div>

                    <button type="button" class="ab-testimonials__nav ab-testimonials__nav--next" aria-label="Next testimonial">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </section>

        {{-- 9. Brand Values --}}
        <section id="ab-brand" class="ab-brand section" aria-labelledby="ab-brand-title">
            <div class="container">
                <header class="ab-section-head ab-reveal">
                    <p class="ab-kicker">Brand Values</p>
                    <h2 id="ab-brand-title" class="ab-heading">What we stand for</h2>
                </header>

                <div class="ab-brand__grid ab-reveal">
                    <article class="ab-brand-card">
                        <div class="ab-brand-card__icon"><i class="fas fa-gem" aria-hidden="true"></i></div>
                        <h3>Quality Craftsmanship</h3>
                        <p>Every line of code and pixel of design reflects our commitment to premium standards.</p>
                    </article>
                    <article class="ab-brand-card">
                        <div class="ab-brand-card__icon"><i class="fas fa-scale-balanced" aria-hidden="true"></i></div>
                        <h3>Transparency</h3>
                        <p>Honest communication, clear timelines, and no surprises — ever.</p>
                    </article>
                    <article class="ab-brand-card">
                        <div class="ab-brand-card__icon"><i class="fas fa-link" aria-hidden="true"></i></div>
                        <h3>Long-term Partnership</h3>
                        <p>We invest in relationships that grow alongside your business.</p>
                    </article>
                    <article class="ab-brand-card">
                        <div class="ab-brand-card__icon"><i class="fas fa-seedling" aria-hidden="true"></i></div>
                        <h3>Sustainable Growth</h3>
                        <p>Solutions designed to scale with you — today and tomorrow.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- 10. CTA --}}
        <section class="ab-stats ab-cta section" aria-labelledby="ab-cta-title">
            <div class="container">
                <header class="ab-section-head ab-section-head--light ab-reveal">
                    <p class="ab-kicker ab-kicker--light">Let's build together</p>
                    <h2 id="ab-cta-title" class="ab-heading ab-heading--light">Ready to transform your business?</h2>
                </header>

                <div class="ab-cta__body ab-reveal">
                    <p class="ab-cta__lead">Partner with FlipCode for cutting-edge technology solutions tailored to your unique goals. Let's build something remarkable together.</p>
                    <div class="ab-cta__actions">
                        <a href="{{ route('visitor.project') }}" class="ab-btn ab-btn--primary">Explore Our Work</a>
                        <a href="{{ route('visitor.contact') }}" class="ab-btn ab-btn--white">Contact Us Today</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
