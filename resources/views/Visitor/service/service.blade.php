@extends('Visitor.layouts.app')
@section('title', ucfirst($service->title) . ' Services | FlipCode Solutions')
@section('meta_description', 'Get expert ' . ucfirst($service->title) . ' services from FlipCode Solutions, including mobile application development, web application development, CRM portals, custom software development, and ecommerce websites.')
@section('meta_keywords', strtolower($service->title) . ', mobile application development, web application development, CRM portal development, custom software development, ecommerce website development')

@section('content')
<main>


    <!-- Breadcrumb Navigation -->

    <!-- Page Banner -->
    <section class="page-banner section"
        style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/service-banner.jpg') center/cover no-repeat; padding: 100px 0;">
        <div class="container text-center">
            <h1 style="color: white; font-size: 3rem; margin-bottom: 1rem;">Our IT Services & Solutions</h1>
            <p style="color: white; max-width: 600px; margin: 0 auto;">
                Comprehensive IT solutions to drive innovation and growth for your business.
            </p>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="section">
        <div class="container">
            <div class="text-center mb-8">
                <h3 class="section-subtitle">What We Offer</h3>
                <h2 class="section-title">Our IT Services</h2>
                <p class="mb-8 max-w-2xl mx-auto">
                    We provide end-to-end IT solutions tailored to meet the unique needs of your business.
                    From web development to cybersecurity, our services are designed to help you succeed
                    in the digital landscape.
                </p>
            </div>

            <!-- First Row (2 columns) -->
            <div class="grid md:grid-cols-2 gap-8 mb-12 items-center">
                <!-- Service 1 (Image) -->
                <div>
                    <img src="{{ asset($service->image) }}" alt="{{ $service->slug }} - FlipCode IT services "
                        class="w-full rounded-lg shadow-lg object-cover">
                </div>

                <!-- Service 2 (Content) -->
                <div>
                    <h4 class="text-2xl font-bold mb-4">{{ ucfirst($service->title) }}</h4>
                    @php
                        $detail = $service->detail;
                        $parts = explode('Our Expertise Includes:', $detail);

                        $intro = trim($parts[0] ?? '');
                        $expertise = trim($parts[1] ?? '');
                    @endphp

                    @if ($intro)
                        <div class="mb-4 text-gray-700 leading-relaxed">
                            {!! $intro !!}
                        </div>
                    @endif



                </div>
            </div>

            <!-- Second Row (Full Width Content) -->
            <div class="mb-8">

                @if ($expertise)
                    <h3 class="text-xl font-semibold text-primary mb-2">Our Expertise Includes:</h3>
                    <div class="text-gray-700 leading-relaxed">
                        {!! $expertise !!}
                    </div>
                @endif
                <!-- Expertise List -->

            </div>
        </div>
    </section>


    <!-- How We Work -->
    <section class="section bg-[#f9f9f9] py-12">
        <div class="container mx-auto">
            <div class="text-center mb-12">
                <h3 class="section-subtitle text-secondary">Our Process</h3>
                <h2 class="section-title text-3xl font-bold">How We Work</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-12">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="flex items-center justify-center gap-3 mb-3">
                        <div
                            class="flex items-center justify-center w-12 h-12 rounded-full text-black font-bold text-xl  bg-primary">
                            1
                        </div>
                        <h4 class="text-xl font-bold">Discovery</h4>
                    </div>
                    <p class="text-secondary">We begin by understanding your business needs, goals, and challenges
                        through in-depth consultations.</p>
                </div>

                <!-- Step 2 -->
                <div class="text-center">
                    <div class="flex items-center justify-center gap-3 mb-3">
                        <div
                            class="flex items-center justify-center w-12 h-12 rounded-full text-black font-bold text-xl  bg-primary">
                            2
                        </div>
                        <h4 class="text-xl font-bold">Planning</h4>
                    </div>
                    <p class="text-secondary">Our team creates a detailed project plan with timelines, milestones,
                        and resource allocation.</p>
                </div>

                <!-- Step 3 -->
                <div class="text-center">
                    <div class="flex items-center justify-center gap-3 mb-3">
                        <div
                            class="flex items-center justify-center w-12 h-12 rounded-full text-black font-bold text-xl  bg-primary">
                            3
                        </div>
                        <h4 class="text-xl font-bold">Execution</h4>
                    </div>
                    <p class="text-secondary">We implement the solution using agile methodologies, keeping you
                        updated throughout the process.</p>
                </div>

                <!-- Step 4 -->
                <div class="text-center">
                    <div class="flex items-center justify-center gap-3 mb-3">
                        <div
                            class="flex items-center justify-center w-12 h-12 rounded-full text-black font-bold text-xl  bg-primary">
                            4
                        </div>
                        <h4 class="text-xl font-bold">Support</h4>
                    </div>
                    <p class="text-secondary">We provide ongoing maintenance and support to ensure your solution
                        remains effective and up-to-date.</p>
                </div>
            </div>
        </div>
    </section>



    <!-- Pricing Section -->
    {{-- <section class="section">
        <div class="container">
            <div class="text-center mb-8">
                <h3 class="section-subtitle">Pricing Plans</h3>
                <h2 class="section-title">Choose Your Package</h2>
                <p class="mb-8 max-w-2xl mx-auto">We offer flexible pricing plans to meet your business needs and
                    budget. All plans include expert support and maintenance.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Basic Plan -->
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-xl font-bold mb-2 text-center">Basic</h3>
                        <div class="text-center mb-4">
                            <span class="text-4xl font-bold">$999</span>
                            <span class="text-gray-500">/project</span>
                        </div>
                        <ul class="mb-8">
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Simple Website Design</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i> 5
                                Pages</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Basic SEO</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Mobile Responsive</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-times mr-2" style="color: red;"></i>
                                E-commerce Features</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-times mr-2" style="color: red;"></i>
                                Custom Functionality</li>
                        </ul>
                        <div class="text-center">
                            <a href="contact.html" class="btn btn-outline">Get Started</a>
                        </div>
                    </div>
                </div>

                <!-- Standard Plan -->
                <div class="card" class="border-2 border-primary transform scale-105">
                    <div class="card-body">
                        <div class="text-center py-2 mb-4 bg-primary text-white -mx-6 -mt-6 mb-6">
                            <span class="font-bold">Most Popular</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-center">Standard</h3>
                        <div class="text-center mb-4">
                            <span class="text-4xl font-bold">$2,499</span>
                            <span class="text-gray-500">/project</span>
                        </div>
                        <ul class="mb-8">
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Custom Website Design</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Up to 10 Pages</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Advanced SEO</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Mobile Responsive</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Basic E-commerce</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-times mr-2" style="color: red;"></i>
                                Custom Functionality</li>
                        </ul>
                        <div class="text-center">
                            <a href="contact.html" class="btn btn-primary">Get Started</a>
                        </div>
                    </div>
                </div>

                <!-- Premium Plan -->
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-xl font-bold mb-2 text-center">Premium</h3>
                        <div class="text-center mb-4">
                            <span class="text-4xl font-bold">$4,999</span>
                            <span class="text-gray-500">/project</span>
                        </div>
                        <ul class="mb-8">
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Premium Website Design</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Unlimited Pages</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Comprehensive SEO</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Mobile Responsive</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Full E-commerce Suite</li>
                            <li class="mb-2 flex items-center"><i class="fas fa-check mr-2" class="text-primary"></i>
                                Custom Functionality</li>
                        </ul>
                        <div class="text-center">
                            <a href="contact.html" class="btn btn-outline">Get Started</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-8">
                <p class="mb-4">Need a custom solution? We offer tailored services to meet your specific
                    requirements.</p>
                <a href="contact.html" class="btn btn-primary">Contact For Custom Quote</a>
            </div>
        </div>
    </section> --}}

    <!-- FAQ Section -->
    {{-- <section class="section" style="background-color: #f9f9f9;"> --}}
    <section class="section">
        <div class="container">
            <div class="text-center mb-8">
                <h2 class="section-title">Frequently Asked Questions</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- FAQ Item 1 -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="text-xl font-bold mb-2">How long does it take to develop a website?</h4>
                        <p>The timeline depends on the complexity of the project. A simple website can be completed
                            in 2-4 weeks, while more complex projects may take 2-3 months or longer.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="text-xl font-bold mb-2">Do you provide ongoing support after project completion?
                        </h4>
                        <p>Yes, we offer various support and maintenance packages to ensure your solution remains
                            up-to-date, secure, and optimized for performance.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="text-xl font-bold mb-2">What technologies do you use for development?</h4>
                        <p>We use a wide range of technologies based on project requirements, including HTML/CSS,
                            JavaScript, React, Vue, Node.js, PHP, Python, and more.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="text-xl font-bold mb-2">How do you ensure the security of applications?</h4>
                        <p>We implement industry best practices for security, including secure coding standards,
                            regular security audits, and vulnerability testing.</p>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="text-xl font-bold mb-2">Can you help with existing projects or only new ones?
                        </h4>
                        <p>We can help with both new projects and existing ones. We offer services for improvements,
                            bug fixes, and feature additions to existing applications.</p>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="text-xl font-bold mb-2">What is your payment structure?</h4>
                        <p>We typically work with a 50% upfront payment and the remaining 50% upon completion. For
                            larger projects, we can establish milestone-based payment schedules.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->


    <!-- CTA Section -->
    <section class="section"
        style="background: linear-gradient(rgba(255,102,0,0.9), rgba(255,102,0,0.7)), url('images/cta-bg.jpg') center/cover no-repeat;">
        <div class="container text-center py-16">
            <h2 style="color: white; font-size: 2.5rem; margin-bottom: 1.5rem;">Ready to Start Your Project?</h2>
            <p style="color: white; margin-bottom: 2rem; max-width: 800px; margin-left: auto; margin-right: auto;">
                Get in touch with our team today to discuss your project requirements and how we can help you
                achieve your goals.
            </p>
            <a href="{{ route('visitor.contact') }}"
                class="btn bg-white text-primary font-semibold px-6 py-3 rounded-full shadow hover:bg-gray-100 transition">
                Contact Us Today
            </a>
        </div>
    </section>

</main>
@endsection