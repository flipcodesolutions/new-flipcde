@extends('Visitor.layouts.app')
@section('title', 'About FlipCode Solutions | Mobile App, Web App & Custom Software Company')
@section('meta_description', 'Learn about FlipCode Solutions — founded in September 2023 in Surendranagar, Gujarat. We deliver web, mobile, and custom software for clients in India, Nigeria, Australia, USA, and UK.')
@section('meta_keywords', 'about FlipCode Solutions, mobile application development company, web application company, CRM portal development, custom software development company, ecommerce site developers')
@section('og_title', 'About FlipCode Solutions | Software Company Since September 2023')
@section('og_description', 'Discover FlipCode Solutions — Surendranagar-based IT company founded in September 2023, delivering web, mobile, and custom software worldwide.')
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
    @php
        $stats = \App\Helpers\SeoPresenter::companyStats();
    @endphp
    <main class="ab-page cp-page">
        {{-- 1. Hero (Contact page design) --}}
        @include('Visitor.partials.cp-hero', [
            'eyebrow' => 'FlipCode Solutions Pvt. Ltd.',
            'title' => 'Crafting digital excellence since September 2023',
            'lead' => 'Founded in September 2023 in Surendranagar, Gujarat — we help businesses embrace digital transformation through innovative, reliable, and scalable technology solutions.',
            'ctaHref' => '#ab-story',
            'ctaLabel' => 'Discover Our Story',
            'crumbs' => [
                ['label' => 'About'],
            ],
            'floats' => [
                ['icon' => 'fa-rocket', 'text' => 'Since Sep 2023'],
                ['icon' => 'fa-globe', 'text' => 'Global reach'],
                ['icon' => 'fa-award', 'text' => $stats['projects'] . '+ projects'],
            ],
        ])

        {{-- 2. Who We Are & How We Began --}}
        <section id="ab-story" class="ab-story section" aria-labelledby="ab-story-title">
            <div class="container">
                <header class="ab-section-head ab-reveal">
                    <p class="ab-kicker">About FlipCode</p>
                    <h2 id="ab-story-title" class="ab-heading">Who we are &amp; how we began</h2>
                    <p class="ab-lead ab-section-head__lead">
                        FlipCode Solutions Pvt. Ltd. was founded in <strong>September 2023</strong> in <strong>Surendranagar, Gujarat</strong>, with a vision to help businesses embrace digital transformation through innovative technology solutions.
                    </p>
                </header>

                <div class="ab-story__pillars ab-reveal">
                    <article class="ab-story__pillar">
                        <div class="ab-story__pillar-icon" aria-hidden="true"><i class="fas fa-code"></i></div>
                        <h3>What we build</h3>
                        <p>Custom web development, mobile applications, eCommerce platforms, UI/UX design, cloud-based applications, and digital transformation services for startups, SMEs, and enterprises.</p>
                    </article>
                    <article class="ab-story__pillar">
                        <div class="ab-story__pillar-icon" aria-hidden="true"><i class="fas fa-bullseye"></i></div>
                        <h3>How we work</h3>
                        <p>From day one, our mission has been simple — deliver reliable, scalable, and high-quality software. Every project is built with a client-first approach focused on quality, performance, and long-term value.</p>
                    </article>
                    <article class="ab-story__pillar">
                        <div class="ab-story__pillar-icon" aria-hidden="true"><i class="fas fa-globe"></i></div>
                        <h3>Where we serve</h3>
                        <p>We believe technology should solve real business challenges. Today, we proudly serve clients across India and around the world through partnerships built on trust, innovation, and measurable results.</p>
                    </article>
                </div>

                <div class="ab-story__highlight ab-reveal">
                    <div class="ab-story__highlight-badge" aria-hidden="true">
                        <span>Sep</span>
                        <small>2023</small>
                    </div>
                    <blockquote>
                        <p>Secure, user-friendly, and future-ready digital products — crafted by a team that combines technical expertise with a relentless focus on solving real business problems.</p>
                    </blockquote>
                </div>

                <header class="ab-section-head ab-reveal">
                    <p class="ab-kicker">Our Journey</p>
                    <h2 class="ab-heading">Building trust, one milestone at a time</h2>
                </header>

                <div class="ab-story__journey ab-reveal" aria-label="Company journey timeline">
                    <article class="ab-story__milestone ab-story__milestone--accent">
                        <span class="ab-story__milestone-year">Sep 2023</span>
                        <h3>FlipCode Solutions founded</h3>
                        <p>Officially established in Surendranagar, Gujarat, with the goal of delivering innovative software and digital solutions to businesses worldwide.</p>
                    </article>
                    <article class="ab-story__milestone">
                        <span class="ab-story__milestone-year">2024</span>
                        <h3>Expanding our services</h3>
                        <p>Broadened expertise across web, mobile, eCommerce, UI/UX, cloud solutions, and business automation for clients across multiple industries.</p>
                    </article>
                    <article class="ab-story__milestone">
                        <span class="ab-story__milestone-year">2025</span>
                        <h3>Growing with our clients</h3>
                        <p>Partnered with startups, SMEs, and enterprises — delivering scalable, secure, and high-performing digital solutions tailored to business goals.</p>
                    </article>
                    <article class="ab-story__milestone">
                        <span class="ab-story__milestone-year">Today</span>
                        <h3>Your trusted technology partner</h3>
                        <p>Helping businesses across India and globally accelerate digital growth through innovative technology, reliable support, and long-term partnerships.</p>
                    </article>
                </div>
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
                        <div class="stat-number" data-count="{{ $stats['years'] }}" aria-label="{{ $stats['years'] }} plus years as FlipCode Solutions">0+</div>
                        <p class="ab-stats__label">Years as FlipCode</p>
                    </div>
                    <div class="ab-stats__item">
                        <div class="stat-number" data-count="{{ $stats['clients'] }}" aria-label="{{ $stats['clients'] }} plus happy customers">0+</div>
                        <p class="ab-stats__label">Happy Customers</p>
                    </div>
                    <div class="ab-stats__item">
                        <div class="stat-number" data-count="{{ $stats['projects'] }}" aria-label="{{ $stats['projects'] }} plus projects delivered">0+</div>
                        <p class="ab-stats__label">Projects Delivered</p>
                    </div>
                    <div class="ab-stats__item">
                        <div class="stat-number" data-count="{{ $stats['countries'] }}" aria-label="{{ $stats['countries'] }} plus countries served">0+</div>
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
                        <div class="ab-process__icon"><i class="fas fa-magnifying-glass" aria-hidden="true"></i></div>
                        <h3>Discovery</h3>
                        <p>We understand your vision, goals, and requirements in depth.</p>
                    </li>
                    <li class="ab-process__step">
                        <span class="ab-process__num" aria-hidden="true">02</span>
                        <div class="ab-process__icon"><i class="fas fa-pen-ruler" aria-hidden="true"></i></div>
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
                        <div class="ab-process__icon"><i class="fas fa-clipboard-check" aria-hidden="true"></i></div>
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

                        <article class="ab-testimonial">
                            <div class="ab-testimonial__header">
                                <div class="ab-testimonial__avatar" aria-hidden="true">HR</div>
                                <div>
                                    <cite>Hitendra Raval</cite>
                                    <p>Vaidraj Ayurvedic</p>
                                </div>
                            </div>
                            <div class="ab-testimonial__stars" aria-label="5 out of 5 stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <blockquote><p>"Excellent service and smooth project execution. Their team understood our business needs perfectly and delivered beyond expectations."</p></blockquote>
                        </article>

                        <article class="ab-testimonial">
                            <div class="ab-testimonial__header">
                                <div class="ab-testimonial__avatar" aria-hidden="true">JV</div>
                                <div>
                                    <cite>Jignesh Vaghela</cite>
                                    <p>Aadesh Patola House</p>
                                </div>
                            </div>
                            <div class="ab-testimonial__stars" aria-label="5 out of 5 stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <blockquote><p>"Creative design, fast delivery, and professional support throughout the project. Highly recommended for business websites and branding solutions."</p></blockquote>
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
