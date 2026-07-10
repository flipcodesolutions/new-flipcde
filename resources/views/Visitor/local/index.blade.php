@extends('Visitor.layouts.app')

@section('title', 'IT Company Locations | FlipCode Solutions - Surendranagar & Gujarat')
@section('meta_description', 'FlipCode Solutions serves businesses across Surendranagar and Gujarat with web development, mobile apps, and custom software. Find our local IT services by city.')
@section('meta_keywords', 'IT company Surendranagar, software company Gujarat, FlipCode locations, web development Surendranagar')

@section('content')
<main>
    <section class="page-banner section">
        <div class="container text-center">
            <h1 style="color: white; font-size: 2.5rem; margin-bottom: 1rem;">FlipCode Solutions — IT Services by Location</h1>
            <p style="color: white; max-width: 700px; margin: 0 auto;">
                Find FlipCode Solutions IT and software development services in Surendranagar, Gujarat, and across India.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title text-center mb-4">Surendranagar — Our Headquarters</h2>
            <p class="text-center text-gray-600 mb-8 max-w-2xl mx-auto">
                FlipCode Solutions Pvt. Ltd. is headquartered in Surendranagar, Gujarat. Explore our local IT services below.
            </p>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($pages as $slug => $page)
                    @if (($page['city'] ?? '') === 'Surendranagar')
                        <a href="{{ route('visitor.local', $slug) }}" class="card hover:shadow-lg transition-shadow">
                            <div class="card-body">
                                <h3 class="font-bold text-lg text-primary mb-2">{{ $page['h1'] }}</h3>
                                <p class="text-gray-600 text-sm">{{ Str::limit($page['intro'], 120) }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" style="background-color: #f9f9f9;">
        <div class="container">
            <h2 class="section-title text-center mb-8">Gujarat & Pan-India Services</h2>
            <div class="grid md:grid-cols-2 gap-6 max-w-3xl mx-auto">
                @foreach ($pages as $slug => $page)
                    @if (($page['city'] ?? '') === 'Gujarat')
                        <a href="{{ route('visitor.local', $slug) }}" class="card hover:shadow-lg transition-shadow">
                            <div class="card-body">
                                <h3 class="font-bold text-lg text-primary mb-2">{{ $page['h1'] }}</h3>
                                <p class="text-gray-600 text-sm">{{ Str::limit($page['intro'], 120) }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <section class="section cta-banner cta-banner--default">
        <div class="container text-center py-16">
            <h2>Can't Find Your City? We Serve Clients Globally</h2>
            <p>FlipCode Solutions works with businesses across India, USA, UK, Australia, and Nigeria.</p>
            <a href="{{ route('visitor.contact') }}" class="btn bg-white text-primary font-semibold px-6 py-3 rounded-full shadow hover:bg-gray-100 transition">
                Get in Touch
            </a>
        </div>
    </section>
</main>
@endsection
