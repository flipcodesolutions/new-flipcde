   @extends('Visitor.layouts.app')
   @section('title', 'IT Company in Surendranagar | Web & Mobile App Development | FlipCode Solutions')
   @section('meta_description', 'FlipCode Solutions is a leading IT company in Surendranagar, Gujarat offering web development, mobile apps, ERP, CRM & custom software since 2010. Call +91 9979 404044.')
   @section('meta_keywords', 'IT company in Surendranagar, software company Surendranagar, web development Surendranagar, mobile app development Surendranagar, FlipCode Solutions Gujarat')

   @push('preload')
       <link rel="preload" as="image" href="{{ asset('visitor/images/herosection.png') }}" fetchpriority="high">
   @endpush

   @section('content')
       <main>
           <!-- Hero Section -->
           <section class="hero section pt-24" role="banner" itemscope itemtype="https://schema.org/WebPageElement">
               <div class="container">
                   <div class="grid md:grid-cols-2 items-center gap-8">
                       <header class="hero-content">
                           <h1 class="section-title">IT Company in Surendranagar — Web, Mobile & Custom Software Development</h1>
                           <p class="mb-8 text-lg text-gray-600">FlipCode Solutions Pvt. Ltd. is a trusted <a href="{{ route('visitor.local', 'it-company-in-surendranagar') }}" class="text-primary hover:underline">IT company in Surendranagar</a>, Gujarat. We build <a href="{{ route('visitor.local', 'web-development-company-in-surendranagar') }}" class="text-primary hover:underline">websites</a>, <a href="{{ route('visitor.local', 'mobile-app-development-company-in-surendranagar') }}" class="text-primary hover:underline">mobile apps</a>, ERP, CRM, and custom software for startups and enterprises across India and globally.</p>
                           <div class="flex flex-col sm:flex-row gap-4">
                               <a href="{{ route('visitor.contact') }}" class="btn btn-primary"
                                   aria-label="Get started with FlipCode services">Get Started</a>
                               <a href="{{ route('visitor.service', 'mobile-app-development') }}" class="btn btn-outline"
                                   aria-label="View our comprehensive IT services">Our Services</a>
                           </div>
                       </header>
                       <div class="hero-image">
                           <picture>
                               <source srcset="{{ asset('visitor/images/herosection.webp') }}" type="image/webp">
                               <img src="{{ asset('visitor/images/herosection.png') }}"
                                   alt="Modern IT solutions and digital transformation services illustration"
                                   class="w-full" width="640" height="480" fetchpriority="high" decoding="async" />
                           </picture>
                       </div>
                   </div>
               </div>
           </section>

           <!-- About Section -->
           <section id="about" class="section bg-section-alt">
               <div class="container">
                   <div class="grid md:grid-cols-2 items-center gap-8">
                       <div class="about-image">
                           <picture>
                               <source srcset="{{ asset('visitor/images/about.webp') }}" type="image/webp">
                               <img src="{{ asset('visitor/images/about.png') }}"
                                   alt="FlipCode team working on innovative IT solutions and digital transformation projects"
                                   class="w-full" width="640" height="480" loading="lazy" decoding="async" />
                           </picture>
                       </div>
                       <div class="about-content">
                           <h2 class="section-subtitle">About FlipCode Solutions</h2>
                           <h3 class="section-title">Redefining What an IT Company Can Be - Leading Technology Solutions
                               Provider</h3>
                           <p class="mb-4 text-lg text-gray-600">flipcodesolutions isn't just about code—we're about
                               creating impact. Since 2015, we've delivered cutting-edge <a
                                   href="{{ route('visitor.service', 'mobile-app-development') }}"
                                   class="text-primary hover:underline">IT solutions</a> that empower businesses to
                               innovate, grow, and lead.</p>
                           <p class="mb-8 text-lg text-gray-600">Our team consists of passionate technology experts who are
                               committed to excellence and innovation in everything we do. Learn more about our <a
                                   href="{{ route('visitor.about') }}" class="text-primary hover:underline">company history
                                   and
                                   team</a>.</p>
                           <a href="{{ route('visitor.about') }}" class="btn btn-primary"
                               aria-label="Learn more about FlipCode and our team">Learn More</a>
                       </div>
                   </div>
               </div>
           </section>

           <!-- Stats Section -->
           <section id="stats" class="section">
               <div class="container">
                   <header class="text-center mb-12">
                       <h2 class="section-subtitle">Our Achievements</h2>
                       <h3 class="section-title">Numbers Speak For Themselves</h3>
                   </header>
                   <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">
                       <div class="stat-item text-center">
                           <div class="stat-number" data-count="50" aria-label="50 plus projects completed">0+</div>
                           <div class="stat-label">Projects Done</div>
                       </div>
                       <div class="stat-item text-center">
                           <div class="stat-number" data-count="20" aria-label="20 plus team members">0+</div>
                           <div class="stat-label">Team Members</div>
                       </div>
                       <div class="stat-item text-center">
                           <div class="stat-number" data-count="50" aria-label="50 plus happy clients">0+</div>
                           <div class="stat-label">Happy Clients</div>
                       </div>
                   </div>
               </div>
           </section>

           <!-- Process Section -->
           <section id="process" class="section" style="background-color: #f9f9f9;">
               <div class="container">
                   <header class="text-center mb-12">
                       <h2 class="section-subtitle">Our Process</h2>
                       <h3 class="section-title">Software Development Process</h3>
                       <p class="text-lg text-gray-600 max-w-2xl mx-auto">Our systematic approach ensures quality and
                           efficiency at every step</p>
                   </header>
                   <div class="grid md:grid-cols-5 gap-6">
                       <article class="process-step text-center">
                           <div class="process-icon mb-4">
                               <i class="fas fa-lightbulb fa-3x" class="text-primary" aria-hidden="true"></i>
                           </div>
                           <h4 class="mb-2 font-bold text-lg">Idea</h4>
                           <p class="text-gray-600">We start by understanding your vision and requirements</p>
                       </article>
                       <article class="process-step text-center">
                           <div class="process-icon mb-4">
                               <i class="fas fa-pencil-ruler fa-3x" class="text-primary" aria-hidden="true"></i>
                           </div>
                           <h4 class="mb-2 font-bold text-lg">Design</h4>
                           <p class="text-gray-600">Our designers create intuitive and engaging interfaces</p>
                       </article>
                       <article class="process-step text-center">
                           <div class="process-icon mb-4">
                               <i class="fas fa-code fa-3x" class="text-primary" aria-hidden="true"></i>
                           </div>
                           <h4 class="mb-2 font-bold text-lg">Development</h4>
                           <p class="text-gray-600">Skilled developers bring your project to life</p>
                       </article>
                       <article class="process-step text-center">
                           <div class="process-icon mb-4">
                               <i class="fas fa-vial fa-3x" class="text-primary" aria-hidden="true"></i>
                           </div>
                           <h4 class="mb-2 font-bold text-lg">Testing</h4>
                           <p class="text-gray-600">Rigorous testing ensures quality and performance</p>
                       </article>
                       <article class="process-step text-center">
                           <div class="process-icon mb-4">
                               <i class="fas fa-rocket fa-3x" class="text-primary" aria-hidden="true"></i>
                           </div>
                           <h4 class="mb-2 font-bold text-lg">Deployment</h4>
                           <p class="text-gray-600">Seamless launch and ongoing maintenance</p>
                       </article>
                   </div>
               </div>
           </section>

           <!-- Why Choose Us Section -->
           <section id="why-us" class="section">
               <div class="container">
                   <header class="text-center mb-12">
                       <h2 class="section-subtitle">Why Choose Us</h2>
                       <h3 class="section-title">What Makes Us Different?</h3>
                   </header>
                   <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                       <article class="card">
                           <div class="card-body">
                               <div class="mb-4">
                                   <i class="fas fa-laptop-code fa-3x" class="text-primary" aria-hidden="true"></i>
                               </div>
                               <h4 class="mb-2 text-xl font-bold">Technical Expertise</h4>
                               <p class="text-gray-600">Our team consists of skilled professionals with extensive
                                   experience in the latest technologies.</p>
                           </div>
                       </article>
                       <article class="card">
                           <div class="card-body">
                               <div class="mb-4">
                                   <i class="fas fa-headset fa-3x" class="text-primary" aria-hidden="true"></i>
                               </div>
                               <h4 class="mb-2 text-xl font-bold">Dedicated Support</h4>
                               <p class="text-gray-600">We provide 24/7 support to ensure your systems run smoothly at all
                                   times.</p>
                           </div>
                       </article>
                       <article class="card">
                           <div class="card-body">
                               <div class="mb-4">
                                   <i class="fas fa-hand-holding-dollar fa-3x" class="text-primary"
                                       aria-hidden="true"></i>
                               </div>
                               <h4 class="mb-2 text-xl font-bold">Cost Effective</h4>
                               <p class="text-gray-600">Our solutions are designed to provide maximum value while being
                                   budget-friendly.</p>
                           </div>
                       </article>
                       <article class="card">
                           <div class="card-body">
                               <div class="mb-4">
                                   <i class="fas fa-shield-halved fa-3x" class="text-primary" aria-hidden="true"></i>
                               </div>
                               <h4 class="mb-2 text-xl font-bold">Security First</h4>
                               <p class="text-gray-600">We prioritize the security of your data and systems with robust
                                   protection measures.</p>
                           </div>
                       </article>
                       <article class="card">
                           <div class="card-body">
                               <div class="mb-4">
                                   <i class="fas fa-gauge-high fa-3x" class="text-primary" aria-hidden="true"></i>
                               </div>
                               <h4 class="mb-2 text-xl font-bold">Agile Methodology</h4>
                               <p class="text-gray-600">Our agile approach ensures adaptability, efficiency, and regular
                                   delivery of value.</p>
                           </div>
                       </article>
                       <article class="card">
                           <div class="card-body">
                               <div class="mb-4">
                                   <i class="fas fa-arrows-to-circle fa-3x" class="text-primary" aria-hidden="true"></i>
                               </div>
                               <h4 class="mb-2 text-xl font-bold">Custom Solutions</h4>
                               <p class="text-gray-600">We create tailored solutions to address your specific business
                                   challenges.</p>
                           </div>
                       </article>
                   </div>
               </div>
           </section>

           <!-- Services Section -->
           <section id="services" class="section" style="background-color: #f9f9f9;">
               <div class="container">
                   <header class="text-center mb-12">
                       <h2 class="section-subtitle">Our IT Services</h2>
                       <h3 class="section-title">Comprehensive Technology Solutions for Modern Businesses</h3>
                       <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                           Comprehensive IT solutions to drive your business forward
                       </p>
                   </header>

                   <!-- Updated Grid -->
                   <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 lg:gap-8">

                       <!-- Web Development -->
                       @foreach ($services as $services)
                           <article
                               class="card overflow-hidden rounded-lg shadow-md transform transition-transform duration-300 hover:scale-105">
                               <div class="relative aspect-w-16 aspect-h-9">
                                   <img src="{{ asset($services->image) }}"
                                       alt="{{ $services->slug }} - FlipCode IT services "
                                       class="w-full h-48 object-cover" loading="lazy" />
                               </div>
                               <div class="card-body p-6">
                                   <h3 class="mb-2 text-xl font-bold text-primary " style="font-size: 16px">
                                       {{ ucwords($services->title) }}

                                   </h3>
                                   <p class="mb-4 text-gray-700 text-justify">
                                       {!! Str::limit($services->detail, 75, '...') !!}

                                   </p>
                                   <div class="mt-auto">

                                       <a href="{{ route('visitor.service', $services->slug) }}"
                                           class="btn btn-outline inline-block"
                                           aria-label="Learn more about our web development services">Learn More</a>
                                   </div>
                               </div>
                           </article>
                       @endforeach
                       <!-- Mobile Development -->

                   </div>
               </div>
           </section>


           <!-- Testimonials Section -->
           <section id="testimonials" class="section bg-gray-50 py-16">
               <div class="container mx-auto px-4">

                   <!-- Section Heading -->
                   <div class="text-center mb-12">
                       <h3 class="section-subtitle text-primary mb-4">Client Testimonials</h3>

                       <h2 class="section-title text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                           What Our Clients Say
                       </h2>

                       <p class="text-gray-600 max-w-2xl mx-auto">
                           Don't just take our word for it. Here's what our satisfied clients have to say about our
                           services.
                       </p>
                   </div>

                   <div class="testimonials-track" aria-label="Client testimonials">

                           <!-- Testimonial 1 -->
                           <div class="testimonial-card">
                               <div class="bg-white rounded-2xl shadow-lg p-8 mx-4">

                                   <div class="flex items-center mb-6">

                                       <div class="testimonial-avatar">KV</div>

                                       <div>
                                           <h4 class="text-xl font-bold text-gray-900">Kushal Varneshiya</h4>
                                           <p class="text-primary font-medium">Director at Argil Tile</p>
                                       </div>

                                   </div>

                                   <div class="flex mb-4">
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                   </div>

                                   <p class="text-gray-600 leading-relaxed">
                                       "Professional team with excellent service quality. They delivered our project on time
                                       with
                                       modern design and outstanding performance."
                                   </p>

                               </div>
                           </div>

                           <!-- Testimonial 2 -->
                           <div class="testimonial-card">
                               <div class="bg-white rounded-2xl shadow-lg p-8 mx-4">

                                   <div class="flex items-center mb-6">

                                       <div class="testimonial-avatar">JP</div>

                                       <div>
                                           <h4 class="text-xl font-bold text-gray-900">Jaydeep Parekh</h4>
                                           <p class="text-primary font-medium">UBN Director</p>
                                       </div>

                                   </div>

                                   <div class="flex mb-4">
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                   </div>

                                   <p class="text-gray-600 leading-relaxed">
                                       "Their development expertise and communication were exceptional. The final product
                                       exceeded
                                       our expectations in every aspect."
                                   </p>

                               </div>
                           </div>

                           <!-- Testimonial 3 -->
                           <div class="testimonial-card">
                               <div class="bg-white rounded-2xl shadow-lg p-8 mx-4">

                                   <div class="flex items-center mb-6">

                                       <div class="testimonial-avatar">HT</div>

                                       <div>
                                           <h4 class="text-xl font-bold text-gray-900">Himanshu Thakkar</h4>
                                           <p class="text-primary font-medium">Career & Culture MD</p>
                                       </div>

                                   </div>

                                   <div class="flex mb-4">
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                   </div>

                                   <p class="text-gray-600 leading-relaxed">
                                       "Very reliable and highly skilled team. They helped us build a scalable and
                                       user-friendly
                                       platform with great support."
                                   </p>

                               </div>
                           </div>

                           <!-- Testimonial 4 -->
                           <div class="testimonial-card">
                               <div class="bg-white rounded-2xl shadow-lg p-8 mx-4">

                                   <div class="flex items-center mb-6">

                                       <div class="testimonial-avatar">HR</div>

                                       <div>
                                           <h4 class="text-xl font-bold text-gray-900">Hitendra Raval</h4>
                                           <p class="text-primary font-medium">Vaidraj Ayurvedic</p>
                                       </div>

                                   </div>

                                   <div class="flex mb-4">
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                   </div>

                                   <p class="text-gray-600 leading-relaxed">
                                       "Excellent service and smooth project execution. Their team understood our business
                                       needs
                                       perfectly and delivered beyond expectations."
                                   </p>

                               </div>
                           </div>

                           <!-- Testimonial 5 -->
                           <div class="testimonial-card">
                               <div class="bg-white rounded-2xl shadow-lg p-8 mx-4">

                                   <div class="flex items-center mb-6">

                                       <div class="testimonial-avatar">JV</div>

                                       <div>
                                           <h4 class="text-xl font-bold text-gray-900">Jignesh Vaghela</h4>
                                           <p class="text-primary font-medium">Aadesh Patola House</p>
                                       </div>

                                   </div>

                                   <div class="flex mb-4">
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                       <i class="fas fa-star text-yellow-400 text-lg"></i>
                                   </div>

                                   <p class="text-gray-600 leading-relaxed">
                                       "Creative design, fast delivery, and professional support throughout the project.
                                       Highly
                                       recommended for business websites and branding solutions."
                                   </p>

                               </div>
                           </div>

                   </div>
               </div>
           </section>

           <!-- FAQ Section with Schema Markup -->
           <section id="faq" class="section">
               <div class="container">
                   <header class="text-center mb-12">
                       <h2 class="section-subtitle">Frequently Asked Questions</h2>
                       <h3 class="section-title">Common Questions About Our IT Services</h3>
                       <p class="text-lg text-gray-600 max-w-2xl mx-auto">Find answers to the most commonly asked questions
                           about our technology solutions and services.</p>
                   </header>
                   <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                       <article class="card">
                           <div class="card-body">
                               <h4 class="text-xl font-bold mb-3">What IT services does FlipCode Solutions offer?</h4>
                               <p class="text-gray-600">We offer comprehensive IT services including web development,
                                   mobile app development, cloud services, AI & machine learning solutions, cybersecurity,
                                   and IT consulting to help businesses transform digitally.</p>
                           </div>
                       </article>
                       <article class="card">
                           <div class="card-body">
                               <h4 class="text-xl font-bold mb-3">How long does a typical web development project take?
                               </h4>
                               <p class="text-gray-600">Project timelines vary based on complexity. Simple websites take
                                   2-4 weeks, while complex web applications may require 2-3 months. We provide detailed
                                   timelines during our initial consultation.</p>
                           </div>
                       </article>
                       <article class="card">
                           <div class="card-body">
                               <h4 class="text-xl font-bold mb-3">Do you provide ongoing support after project completion?
                               </h4>
                               <p class="text-gray-600">Yes, we offer comprehensive maintenance and support packages to
                                   ensure your solutions remain secure, updated, and optimized for peak performance.</p>
                           </div>
                       </article>
                       <article class="card">
                           <div class="card-body">
                               <h4 class="text-xl font-bold mb-3">What technologies do you use for development?</h4>
                               <p class="text-gray-600">We use modern technologies including React, Vue.js, Node.js,
                                   Python, PHP, AWS, Azure, and more, selecting the best stack based on your project
                                   requirements.</p>
                           </div>
                       </article>
                   </div>
               </div>
           </section>

           <!-- Technologies Section -->
           <section id="technologies" class="section" style="background-color: #f9f9f9;">
               <div class="container">
                   <header class="text-center mb-12">
                       <h2 class="section-subtitle">Our Tech Stack</h2>
                       <h3 class="section-title">Technologies We Work With</h3>
                   </header>
                   <div class="grid grid-cols-3 md:grid-cols-6 gap-8 items-center">
                       @foreach ($technology as $tech)
                           <div class="tech-item text-center">
                               <img src="{{ asset($tech->image) }}"
                                   alt="{{ $tech->slug }} - Technology used by FlipCode Solutions"
                                   class="mx-auto h-20 w-auto" loading="lazy" />
                           </div>
                       @endforeach


                   </div>
               </div>
           </section>

           <!-- Local SEO — Surendranagar IT Services -->
           <section id="locations" class="section">
               <div class="container">
                   <header class="text-center mb-12">
                       <h2 class="section-subtitle">Based in Surendranagar, Gujarat</h2>
                       <h3 class="section-title">IT & Software Services Near You</h3>
                       <p class="text-lg text-gray-600 max-w-2xl mx-auto">FlipCode Solutions is your local IT partner in Surendranagar. Explore our services by category.</p>
                   </header>
                   <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                       <a href="{{ route('visitor.local', 'it-company-in-surendranagar') }}" class="card hover:shadow-lg transition-shadow">
                           <div class="card-body">
                               <h4 class="font-bold text-primary mb-2">IT Company in Surendranagar</h4>
                               <p class="text-gray-600 text-sm">Full-service IT company offering web, mobile, ERP, CRM & custom software development.</p>
                           </div>
                       </a>
                       <a href="{{ route('visitor.local', 'web-development-company-in-surendranagar') }}" class="card hover:shadow-lg transition-shadow">
                           <div class="card-body">
                               <h4 class="font-bold text-primary mb-2">Web Development Company</h4>
                               <p class="text-gray-600 text-sm">Responsive websites, web apps & e-commerce stores built with Laravel, React & Node.js.</p>
                           </div>
                       </a>
                       <a href="{{ route('visitor.local', 'mobile-app-development-company-in-surendranagar') }}" class="card hover:shadow-lg transition-shadow">
                           <div class="card-body">
                               <h4 class="font-bold text-primary mb-2">Mobile App Development</h4>
                               <p class="text-gray-600 text-sm">Android & iOS apps with React Native and Flutter for Gujarat businesses.</p>
                           </div>
                       </a>
                   </div>
                   <div class="text-center mt-8">
                       <a href="{{ route('visitor.locations') }}" class="btn btn-outline">View All Locations</a>
                   </div>
               </div>
           </section>
       </main>
   @endsection
