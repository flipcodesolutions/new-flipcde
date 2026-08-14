   @extends('Visitor.layouts.app')
   @section('title', 'IT Company in Surendranagar | Web & Mobile App Development | FlipCode Solutions')
   @section('meta_description', 'FlipCode Solutions is a leading IT company in Surendranagar, Gujarat offering web development, mobile apps, ERP, CRM & custom software since 2010. Call +91 9979 404044.')
   @section('meta_keywords', 'IT company in Surendranagar, software company Surendranagar, web development Surendranagar, mobile app development Surendranagar, FlipCode Solutions Gujarat')
   @section('og_title', 'FlipCode Solutions | IT Company in Surendranagar, Gujarat')
   @section('og_description', 'Web development, mobile apps, CRM, ERP & custom software by FlipCode Solutions — trusted IT partner in Surendranagar since 2010.')
   @section('og_image', asset('visitor/images/herosection.webp'))

   @section('structured_data')
       @include('Visitor.partials.seo-schemas', ['schemas' => [
           \App\Helpers\SeoPresenter::webPageSchema(
               'FlipCode Solutions — IT Company in Surendranagar',
               'Leading IT company in Surendranagar, Gujarat offering web development, mobile apps, and custom software.',
               route('visitor.home'),
               'WebPage'
           ),
       ]])
   @endsection

   @section('content')
       @php
           $stats = \App\Helpers\SeoPresenter::companyStats();
       @endphp
       <main>
           <!-- Hero Section -->
           <section class="hero-showcase" role="banner" aria-label="FlipCode Solutions hero" itemscope itemtype="https://schema.org/WebPageElement">
               <div class="hero-showcase__grid" aria-hidden="true"></div>
               <div class="hero-showcase__glow" aria-hidden="true"></div>
               <div class="hero-showcase__beam" aria-hidden="true"></div>
               <div class="hero-showcase__orb hero-showcase__orb--1" aria-hidden="true"></div>
               <div class="hero-showcase__orb hero-showcase__orb--2" aria-hidden="true"></div>

               <div class="hero-showcase__inner">
                   <p class="hero-showcase__badge hero-showcase__reveal" style="--reveal-delay: 0ms">
                       <span aria-hidden="true">★</span>
                       Expertise You Can Trust
                       <span aria-hidden="true">★</span>
                   </p>
                   <h1 class="hero-showcase__title">
                       <span class="hero-showcase__title-line hero-showcase__reveal" style="--reveal-delay: 80ms">Empowering Businesses</span>
                       <span class="hero-showcase__title-line hero-showcase__reveal" style="--reveal-delay: 160ms">
                           <span class="hero-showcase__title-accent">Through Tech</span> Excellence
                       </span>
                       <span class="hero-showcase__title-line hero-showcase__reveal hero-showcase__title-line--rotate" style="--reveal-delay: 240ms">
                           <span class="hero-showcase__rotate" aria-live="polite">
                               <span class="hero-showcase__rotate-word is-active">Discover.</span>
                               <span class="hero-showcase__rotate-word">Innovate.</span>
                               <span class="hero-showcase__rotate-word">Transform.</span>
                               <span class="hero-showcase__rotate-word">Scale.</span>
                           </span>
                       </span>
                   </h1>
                   <p class="hero-showcase__lead hero-showcase__reveal" style="--reveal-delay: 320ms">
                       FlipCode Solutions Pvt. Ltd. is a trusted
                       <a href="{{ route('visitor.local', 'it-company-in-surendranagar') }}">IT company in Surendranagar</a>,
                       Gujarat. We build
                       <a href="{{ route('visitor.local', 'web-development-company-in-surendranagar') }}">websites</a>,
                       <a href="{{ route('visitor.local', 'mobile-app-development-company-in-surendranagar') }}">mobile apps</a>,
                       ERP, CRM, and custom software for startups and enterprises across India and globally.
                   </p>

                   <div class="hero-showcase__actions hero-showcase__reveal" style="--reveal-delay: 400ms">
                       <a href="{{ route('visitor.contact') }}" class="hero-showcase__btn hero-showcase__btn--primary">Start Your Project</a>
                       <a href="{{ route('visitor.project') }}" class="hero-showcase__btn hero-showcase__btn--ghost">View Our Work</a>
                   </div>

                   <ul class="hero-showcase__stats hero-showcase__reveal" style="--reveal-delay: 480ms" aria-label="Company highlights">
                       <li><strong class="stat-number" data-count="{{ $stats['projects'] }}" aria-label="{{ $stats['projects'] }} plus projects delivered">0+</strong> Projects Delivered</li>
                       <li><strong class="stat-number" data-count="{{ $stats['years'] }}" aria-label="{{ $stats['years'] }} plus years experience">0+</strong> Years Experience</li>
                       <li><strong class="stat-number" data-count="{{ $stats['clients'] }}" aria-label="{{ $stats['clients'] }} plus clients">0+</strong> Client Reach</li>
                   </ul>
               </div>

               <a href="#about" class="hero-showcase__scroll hero-showcase__reveal" style="--reveal-delay: 560ms" aria-label="Scroll to about section">
                   <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                       <path d="M12 5v14M5 12l7 7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                   </svg>
               </a>

               <div class="hero-showcase__ticker" aria-hidden="true">
                   <div class="hero-showcase__ticker-track">
                       <span>Your Satisfaction Is Our Priority</span>
                       <i class="fas fa-star"></i>
                       <span>We Believe In The Power Of Collaboration</span>
                       <i class="fas fa-star"></i>
                       <span>We Invite You To Join Us On This Exciting Journey</span>
                       <i class="fas fa-star"></i>
                       <span>Innovation Driven Technology Solutions</span>
                       <i class="fas fa-star"></i>
                       <span>Your Satisfaction Is Our Priority</span>
                       <i class="fas fa-star"></i>
                       <span>We Believe In The Power Of Collaboration</span>
                       <i class="fas fa-star"></i>
                       <span>We Invite You To Join Us On This Exciting Journey</span>
                       <i class="fas fa-star"></i>
                       <span>Innovation Driven Technology Solutions</span>
                       <i class="fas fa-star"></i>
                   </div>
               </div>
           </section>

           <!-- About Section -->
           <section id="about" class="section home-about">
               <div class="container">
                   <div class="home-about__grid">
                       <div class="home-about__media">
                           <picture>
                               <source srcset="{{ asset('visitor/images/about.webp') }}" type="image/webp">
                               <img src="{{ asset('visitor/images/about.png') }}"
                                   alt="FlipCode team working on innovative IT solutions and digital transformation projects"
                                   width="640" height="480" loading="lazy" decoding="async" />
                           </picture>
                       </div>
                       <div class="home-about__content">
                           <p class="home-kicker">About FlipCode Solutions</p>
                           <h2 class="home-heading">Redefining what an IT company can be</h2>
                           <p class="home-copy">FlipCode Solutions isn't just about code—we're about creating impact. Since 2023, we've delivered cutting-edge <a href="{{ route('visitor.service', 'mobile-app-development') }}">IT solutions</a> that empower businesses to innovate, grow, and lead.</p>
                           <p class="home-copy">Our team consists of passionate technology experts committed to excellence in everything we do. Learn more about our <a href="{{ route('visitor.about') }}">company history and team</a>.</p>
                           <a href="{{ route('visitor.about') }}" class="btn btn-primary home-btn" aria-label="Learn more about FlipCode and our team">Learn More</a>
                       </div>
                   </div>
               </div>
           </section>

           <!-- Stats Section -->
           <section id="stats" class="section home-stats">
               <div class="container">
                   <header class="home-section-head">
                       <p class="home-kicker">Our Achievements</p>
                       <h2 class="home-heading">Numbers speak for themselves</h2>
                   </header>
                   <div class="home-stats__grid">
                       <div class="home-stats__item">
                           <div class="stat-number" data-count="{{ $stats['projects'] }}" aria-label="{{ $stats['projects'] }} plus projects completed">0+</div>
                           <div class="home-stats__label">Projects Done</div>
                       </div>
                       <div class="home-stats__item">
                           <div class="stat-number" data-count="{{ $stats['team_members'] }}" aria-label="{{ $stats['team_members'] }} plus team members">0+</div>
                           <div class="home-stats__label">Team Members</div>
                       </div>
                       <div class="home-stats__item">
                           <div class="stat-number" data-count="{{ $stats['clients'] }}" aria-label="{{ $stats['clients'] }} plus happy clients">0+</div>
                           <div class="home-stats__label">Happy Clients</div>
                       </div>
                   </div>
               </div>
           </section>

           <!-- Process Section -->
           <section id="process" class="section home-process">
               <div class="container">
                   <header class="home-section-head">
                       <p class="home-kicker">Our Process</p>
                       <h2 class="home-heading">Software development process</h2>
                       <p class="home-lead">A clear path from idea to launch — quality and speed at every step.</p>
                   </header>
                   <div class="home-process__grid">
                       <article class="home-process__step">
                           <span class="home-process__num" aria-hidden="true">01</span>
                           <div class="home-process__icon"><i class="fas fa-lightbulb" aria-hidden="true"></i></div>
                           <h3>Idea</h3>
                           <p>We start by understanding your vision and requirements</p>
                       </article>
                       <article class="home-process__step">
                           <span class="home-process__num" aria-hidden="true">02</span>
                           <div class="home-process__icon"><i class="fas fa-pencil-ruler" aria-hidden="true"></i></div>
                           <h3>Design</h3>
                           <p>Our designers create intuitive and engaging interfaces</p>
                       </article>
                       <article class="home-process__step">
                           <span class="home-process__num" aria-hidden="true">03</span>
                           <div class="home-process__icon"><i class="fas fa-code" aria-hidden="true"></i></div>
                           <h3>Development</h3>
                           <p>Skilled developers bring your project to life</p>
                       </article>
                       <article class="home-process__step">
                           <span class="home-process__num" aria-hidden="true">04</span>
                           <div class="home-process__icon"><i class="fas fa-vial" aria-hidden="true"></i></div>
                           <h3>Testing</h3>
                           <p>Rigorous testing ensures quality and performance</p>
                       </article>
                       <article class="home-process__step">
                           <span class="home-process__num" aria-hidden="true">05</span>
                           <div class="home-process__icon"><i class="fas fa-rocket" aria-hidden="true"></i></div>
                           <h3>Deployment</h3>
                           <p>Seamless launch and ongoing maintenance</p>
                       </article>
                   </div>
               </div>
           </section>

           <!-- Why Choose Us Section -->
           <section id="why-us" class="section home-why">
               <div class="container">
                   <header class="home-section-head">
                       <p class="home-kicker">Why Choose Us</p>
                       <h2 class="home-heading">What makes us different?</h2>
                   </header>
                   <div class="home-why__grid">
                       <article class="home-feature">
                           <div class="home-feature__icon"><i class="fas fa-laptop-code" aria-hidden="true"></i></div>
                           <h3>Technical Expertise</h3>
                           <p>Skilled professionals with deep experience in modern technologies.</p>
                       </article>
                       <article class="home-feature">
                           <div class="home-feature__icon"><i class="fas fa-headset" aria-hidden="true"></i></div>
                           <h3>Dedicated Support</h3>
                           <p>Reliable support so your systems stay stable and productive.</p>
                       </article>
                       <article class="home-feature">
                           <div class="home-feature__icon"><i class="fas fa-hand-holding-dollar" aria-hidden="true"></i></div>
                           <h3>Cost Effective</h3>
                           <p>High-value solutions designed to fit real business budgets.</p>
                       </article>
                       <article class="home-feature">
                           <div class="home-feature__icon"><i class="fas fa-shield-halved" aria-hidden="true"></i></div>
                           <h3>Security First</h3>
                           <p>Strong protection practices for your data and applications.</p>
                       </article>
                       <article class="home-feature">
                           <div class="home-feature__icon"><i class="fas fa-gauge-high" aria-hidden="true"></i></div>
                           <h3>Agile Methodology</h3>
                           <p>Flexible delivery with regular progress and clear communication.</p>
                       </article>
                       <article class="home-feature">
                           <div class="home-feature__icon"><i class="fas fa-arrows-to-circle" aria-hidden="true"></i></div>
                           <h3>Custom Solutions</h3>
                           <p>Tailored products built around your specific business needs.</p>
                       </article>
                   </div>
               </div>
           </section>

           <!-- Services Section -->
           <section id="services" class="section home-services">
               <div class="container">
                   <header class="home-section-head">
                       <p class="home-kicker">Our IT Services</p>
                       <h2 class="home-heading">Technology solutions for modern businesses</h2>
                       <p class="home-lead">End-to-end IT services that help you grow, scale, and compete.</p>
                   </header>
                   <div class="home-services__grid">
                       @foreach ($services as $service)
                           <article class="home-service">
                               <div class="home-service__media">
                                   <img src="{{ asset($service->image) }}"
                                       alt="{{ $service->title }} - FlipCode IT services"
                                       loading="lazy" />
                               </div>
                               <div class="home-service__body">
                                   <h3>{{ ucwords($service->title) }}</h3>
                                   <p>{!! Str::limit(strip_tags($service->detail), 90, '...') !!}</p>
                                   <a href="{{ route('visitor.service', $service->slug) }}" class="home-service__link"
                                       aria-label="Learn more about {{ $service->title }}">Learn More →</a>
                               </div>
                           </article>
                       @endforeach
                   </div>
               </div>
           </section>

           <!-- Testimonials Section -->
           <section id="testimonials" class="section home-testimonials">
               <div class="container">
                   <header class="home-section-head">
                       <p class="home-kicker">Client Testimonials</p>
                       <h2 class="home-heading">What our clients say</h2>
                       <p class="home-lead">Real feedback from teams who trusted FlipCode with their products.</p>
                   </header>

                   <div class="testimonials-track" aria-label="Client testimonials">
                       <div class="testimonial-card">
                           <blockquote class="home-quote">
                               <div class="home-quote__top">
                                   <div class="testimonial-avatar">KV</div>
                                   <div>
                                       <cite>Kushal Varneshiya</cite>
                                       <p>Director at Argil Tile</p>
                                   </div>
                               </div>
                               <div class="home-quote__stars" aria-label="5 out of 5 stars">
                                   <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                               </div>
                               <p>"Professional team with excellent service quality. They delivered our project on time with modern design and outstanding performance."</p>
                           </blockquote>
                       </div>

                       <div class="testimonial-card">
                           <blockquote class="home-quote">
                               <div class="home-quote__top">
                                   <div class="testimonial-avatar">JP</div>
                                   <div>
                                       <cite>Jaydeep Parekh</cite>
                                       <p>UBN Director</p>
                                   </div>
                               </div>
                               <div class="home-quote__stars" aria-label="5 out of 5 stars">
                                   <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                               </div>
                               <p>"Their development expertise and communication were exceptional. The final product exceeded our expectations in every aspect."</p>
                           </blockquote>
                       </div>

                       <div class="testimonial-card">
                           <blockquote class="home-quote">
                               <div class="home-quote__top">
                                   <div class="testimonial-avatar">HT</div>
                                   <div>
                                       <cite>Himanshu Thakkar</cite>
                                       <p>Career &amp; Culture MD</p>
                                   </div>
                               </div>
                               <div class="home-quote__stars" aria-label="5 out of 5 stars">
                                   <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                               </div>
                               <p>"Very reliable and highly skilled team. They helped us build a scalable and user-friendly platform with great support."</p>
                           </blockquote>
                       </div>

                       <div class="testimonial-card">
                           <blockquote class="home-quote">
                               <div class="home-quote__top">
                                   <div class="testimonial-avatar">HR</div>
                                   <div>
                                       <cite>Hitendra Raval</cite>
                                       <p>Vaidraj Ayurvedic</p>
                                   </div>
                               </div>
                               <div class="home-quote__stars" aria-label="5 out of 5 stars">
                                   <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                               </div>
                               <p>"Excellent service and smooth project execution. Their team understood our business needs perfectly and delivered beyond expectations."</p>
                           </blockquote>
                       </div>

                       <div class="testimonial-card">
                           <blockquote class="home-quote">
                               <div class="home-quote__top">
                                   <div class="testimonial-avatar">JV</div>
                                   <div>
                                       <cite>Jignesh Vaghela</cite>
                                       <p>Aadesh Patola House</p>
                                   </div>
                               </div>
                               <div class="home-quote__stars" aria-label="5 out of 5 stars">
                                   <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                               </div>
                               <p>"Creative design, fast delivery, and professional support throughout the project. Highly recommended for business websites and branding solutions."</p>
                           </blockquote>
                       </div>
                   </div>
               </div>
           </section>

           <!-- FAQ Section -->
           <section id="faq" class="section home-faq">
               <div class="container">
                   <header class="home-section-head">
                       <p class="home-kicker">Frequently Asked Questions</p>
                       <h2 class="home-heading">Common questions about our IT services</h2>
                       <p class="home-lead">Quick answers about delivery, support, and the technologies we use.</p>
                   </header>
                   <div class="home-faq__grid">
                       <article class="home-faq__item">
                           <h3>What IT services does FlipCode Solutions offer?</h3>
                           <p>We offer web development, mobile apps, cloud services, AI/ML, cybersecurity, and IT consulting to help businesses transform digitally.</p>
                       </article>
                       <article class="home-faq__item">
                           <h3>How long does a typical web development project take?</h3>
                           <p>Simple websites take 2–4 weeks; complex web apps may need 2–3 months. We share a clear timeline in the initial consultation.</p>
                       </article>
                       <article class="home-faq__item">
                           <h3>Do you provide ongoing support after project completion?</h3>
                           <p>Yes. We offer maintenance and support packages to keep your solutions secure, updated, and performing well.</p>
                       </article>
                       <article class="home-faq__item">
                           <h3>What technologies do you use for development?</h3>
                           <p>We work with React, Vue.js, Node.js, Python, PHP, AWS, Azure, and more — choosing the best stack for your project.</p>
                       </article>
                   </div>
               </div>
           </section>

           <!-- Technologies Section -->
           <section id="technologies" class="section home-tech">
               <div class="container">
                   <header class="home-section-head">
                       <p class="home-kicker">Our Tech Stack</p>
                       <h2 class="home-heading">Technologies we work with</h2>
                   </header>
                   <div class="home-tech__grid">
                       @foreach ($technology as $tech)
                           <div class="home-tech__item">
                               <img src="{{ asset($tech->image) }}"
                                   alt="{{ $tech->slug }} - Technology used by FlipCode Solutions"
                                   loading="lazy" />
                           </div>
                       @endforeach
                   </div>
               </div>
           </section>

           <!-- Local SEO — Surendranagar IT Services -->
           <section id="locations" class="section home-locations">
               <div class="container">
                   <header class="home-section-head">
                       <p class="home-kicker">Based in Surendranagar, Gujarat</p>
                       <h2 class="home-heading">IT &amp; software services near you</h2>
                       <p class="home-lead">Your local IT partner in Surendranagar. Explore services by category.</p>
                   </header>
                   <div class="home-locations__grid">
                       <a href="{{ route('visitor.local', 'it-company-in-surendranagar') }}" class="home-location">
                           <h3>IT Company in Surendranagar</h3>
                           <p>Full-service IT company offering web, mobile, ERP, CRM &amp; custom software development.</p>
                           <span>Explore →</span>
                       </a>
                       <a href="{{ route('visitor.local', 'web-development-company-in-surendranagar') }}" class="home-location">
                           <h3>Web Development Company</h3>
                           <p>Responsive websites, web apps &amp; e-commerce stores built with Laravel, React &amp; Node.js.</p>
                           <span>Explore →</span>
                       </a>
                       <a href="{{ route('visitor.local', 'mobile-app-development-company-in-surendranagar') }}" class="home-location">
                           <h3>Mobile App Development</h3>
                           <p>Android &amp; iOS apps with React Native and Flutter for Gujarat businesses.</p>
                           <span>Explore →</span>
                       </a>
                   </div>
                   <div class="home-locations__cta">
                       <a href="{{ route('visitor.locations') }}" class="btn btn-outline home-btn">View All Locations</a>
                   </div>
               </div>
           </section>

           <!-- Bottom CTA -->
           <section class="home-cta-band" aria-label="Get started with FlipCode">
               <div class="container home-cta-band__inner">
                   <div>
                       <h2>Ready to build something great?</h2>
                       <p>Tell us about your project — we'll help you move from idea to launch.</p>
                   </div>
                   <a href="{{ route('visitor.contact') }}" class="btn btn-primary home-btn">Start Your Project</a>
               </div>
           </section>
       </main>
   @endsection
