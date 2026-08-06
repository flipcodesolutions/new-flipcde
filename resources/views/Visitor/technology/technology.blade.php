@extends('Visitor.layouts.app')

@section('title', ucfirst($technology->title) . ' Development Services | FlipCode Solutions')
@section('meta_description', 'Build scalable products with ' . ucfirst($technology->title) . ' at FlipCode Solutions for mobile applications, web applications, CRM portals, custom software development, and ecommerce websites.')
@section('meta_keywords', ucfirst($technology->title) . ' development, mobile application development, web application development, CRM portal software, custom software development, ecommerce site development')
@section('og_title', ucfirst($technology->title) . ' Development | FlipCode Solutions')
@section('og_description', 'Expert ' . ucfirst($technology->title) . ' development services from FlipCode Solutions in Surendranagar, Gujarat.')

@section('structured_data')
    @include('Visitor.partials.seo-schemas', ['schemas' => \App\Helpers\SeoPresenter::technologyPageSchemas($technology)])
@endsection

@section('content')
    <main>
        @include('Visitor.partials.inner-hero', [
            'eyebrow' => 'Technology',
            'title' => ucfirst($technology->title),
            'text' => 'Discover cutting-edge technology solutions that drive innovation and success for your business.',
            'current' => ucfirst($technology->title),
        ])

        <!-- Technology Overview -->
        <section class="section">
            <div class="container">
                <div class="text-center mb-8">
                    <h3 class="section-subtitle text-primary">Our Technology</h3>
                    <h2 class="section-title text-3xl font-bold text-gray-900">Comprehensive
                        {{ ucfirst($technology->title) }} Solutions</h2>
                    <p class="mb-8 max-w-2xl mx-auto text-gray-700">
                        At FlipCode Solutions, we leverage modern frameworks and innovative tools to deliver reliable and
                        scalable digital experiences.
                    </p>
                </div>

                @php
                    // Split the detail text into sections
                    $detail = $technology->detail ?? '';
                    $parts = preg_split('/\r\n|\r|\n/', trim($detail));
                    $headings = ['Full Description', 'Key Features', 'Technologies Used'];

                    $content = [];
                    $current = 'intro';

                    foreach ($parts as $line) {
                        $line = trim($line);
                        if (in_array($line, $headings)) {
                            $current = $line;
                            continue;
                        }
                        $content[$current][] = $line;
                    }
                @endphp

                <div class="grid md:grid-cols-2 gap-8 mb-12 items-center">
                    <!-- Image -->
                    <div>
                        <img src="{{ asset($technology->image) }}" alt="{{ $technology->slug }} - FlipCode Solutions"
                            class="w-full rounded-lg shadow-lg object-cover">
                    </div>

                    <!-- Content -->
                    <div>
                        <h4 class="text-2xl font-bold mb-4">{{ ucfirst($technology->title) }}</h4>

                        @if (!empty($content['intro']))
                            <div class="mb-4 text-gray-700 leading-relaxed space-y-3">
                                @foreach ($content['intro'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Details Sections -->
                <div class="mb-8 text-gray-700 leading-relaxed space-y-8">

                    @if (!empty($content['Full Description']))
                        <div>
                            <h3 class="text-xl font-semibold text-primary mb-3">Full Description</h3>
                            <p>{{ implode(' ', $content['Full Description']) }}</p>
                        </div>
                    @endif

                    @if (!empty($content['Key Features']))
                        <div>
                            <h3 class="text-xl font-semibold text-primary mb-3">Key Features</h3>
                            <ul class="grid sm:grid-cols-2 gap-3">
                                @foreach ($content['Key Features'] as $feature)
                                    @if ($feature)
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-check-circle text-primary mt-1"></i>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (!empty($content['Technologies Used']))
                        <div>
                            <h3 class="text-xl font-semibold text-primary mb-3">Technologies Used</h3>
                            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
                                @foreach ($content['Technologies Used'] as $tech)
                                    @if ($tech)
                                        <div class="p-3 border border-gray-200 rounded-lg shadow-sm bg-white">
                                            <i class="fas fa-code text-primary mr-2"></i>{{ $tech }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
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
                    @php
                        $steps = [
                            [
                                'Discovery',
                                'We begin by understanding your business needs, goals, and challenges through in-depth consultations.',
                            ],
                            [
                                'Planning',
                                'Our team creates a detailed project plan with timelines, milestones, and resource allocation.',
                            ],
                            [
                                'Execution',
                                'We implement the solution using agile methodologies, keeping you updated throughout the process.',
                            ],
                            [
                                'Support',
                                'We provide ongoing maintenance and support to ensure your solution remains effective and up-to-date.',
                            ],
                        ];
                    @endphp

                    @foreach ($steps as $i => [$title, $desc])
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-3 mb-3">
                                <div
                                    class="flex items-center justify-center w-12 h-12 rounded-full text-black font-bold text-xl bg-primary">
                                    {{ $i + 1 }}
                                </div>
                                <h4 class="text-xl font-bold">{{ $title }}</h4>
                            </div>
                            <p class="text-secondary">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="section">
            <div class="container">
                <div class="text-center mb-8">
                    <h2 class="section-title">Frequently Asked Questions</h2>
                </div>

                @php
                    $faqs = [
                        [
                            'How long does it take to develop a website?',
                            'It depends on project complexity. Simple websites take 2–4 weeks; larger ones may take 2–3 months.',
                        ],
                        [
                            'Do you provide ongoing support after completion?',
                            'Yes, we offer maintenance packages to keep your app updated and secure.',
                        ],
                        [
                            'What technologies do you use?',
                            'We use React, Node.js, PHP, Laravel, Flutter, and more depending on your project.',
                        ],
                        [
                            'How do you ensure security?',
                            'We follow secure coding practices and conduct regular vulnerability tests.',
                        ],
                        [
                            'Can you improve existing projects?',
                            'Absolutely! We enhance, debug, and expand existing systems.',
                        ],
                        [
                            'What is your payment structure?',
                            'Usually 50% upfront, 50% after completion — or milestone-based for large projects.',
                        ],
                    ];
                @endphp

                <div class="grid md:grid-cols-2 gap-8">
                    @foreach ($faqs as [$q, $a])
                        <div class="card p-5">
                            <h4 class="text-xl font-bold mb-2">{{ $q }}</h4>
                            <p>{{ $a }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="section"
            style="background: linear-gradient(rgba(255,102,0,0.9), rgba(255,102,0,0.7)), url('{{ asset('images/cta-bg.jpg') }}') center/cover no-repeat;">
            <div class="container text-center py-16">
                <h2 class="text-white text-3xl font-bold mb-4">Ready to Start Your Project?</h2>
                <p class="text-white mb-6 max-w-2xl mx-auto">
                    Get in touch with our experts today to discuss your project requirements and goals.
                </p>
                <a href="{{ route('visitor.contact') }}"
                    class="btn bg-white text-primary font-semibold px-6 py-3 rounded-full shadow hover:bg-gray-100 transition">
                    Contact Us Today
                </a>
            </div>
        </section>
    </main>
@endsection
