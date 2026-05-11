@extends('Visitor.layouts.app')
@section('title', $blog->title . ' - FlipCode Solutions | Tech Insights & Updates')
@section('meta_description', Str::limit(strip_tags($blog->detail), 150, '...'))
@section('meta_keywords', 'FlipCode Solutions blog, ' . $blog->title . ', mobile application development, web application development, CRM portal development, custom software development, ecommerce website development')
@section('og_title', $blog->title . ' - FlipCode Solutions')
@section('og_description', Str::limit(strip_tags($blog->detail), 150, '...'))
@section('og_image', asset($blog->image))
@section('og_type', 'article')
@section('twitter_title', $blog->title . ' - FlipCode Solutions')
@section('twitter_description', Str::limit(strip_tags($blog->detail), 150, '...'))
@section('twitter_image', asset($blog->image))
@section('content')
    <main>

        <!-- Page Banner -->
        <section class="page-banner section"
            style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/blog-banner.jpg') center/cover no-repeat; padding: 100px 0;">
            <div class="container text-center">
                <h1 style="color: white; font-size: 3rem; margin-bottom: 1rem;">Blog Detail</h1>
                <p style="color: white; max-width: 650px; margin: 0 auto;">
                    Insights, stories, and updates from the world of technology and innovation.
                </p>
            </div>
        </section>



        <!-- Blog Detail Section -->
        <section class="container py-12 grid md:grid-cols-3 gap-12">
            <!-- Blog Content -->
            <article class="md:col-span-2">
                <img src="{{ asset($blog->image) }}" loading="lazy" alt="Blog Featured Image"
                    class="rounded-lg mb-6 w-full">
                <h2 class="text-3xl font-bold mb-4">
                    {{ $blog->title }}
                </h2>
                <p class="text-sm text-gray-500 mb-6">Published on Sep
                    {{ $blog->created_at->diffForHumans() }}
                    · By <span class="font-semibold">FlipCode
                        Team</span></p>

                <div class="prose max-w-none text-gray-700 leading-relaxed">

                    <hr>
                    <p>
                    </p>
                    <p>
                        <span style="font-size:11pt;font-family:Arial,sans-serif">
                            {!! $blog->detail !!}
                        </span>
                        </span>
                    </p>


                </div>
            </article>

            <!-- Sidebar -->
            <aside class="space-y-8">
                <!-- Recent Posts -->
                <div>
                    <h3 class="text-xl font-semibold mb-4">Recent Posts</h3>
                    <ul class="space-y-3">
                        @foreach ($titles as $title)
                            <li><a href="{{ route('visitor.blogdetail', $title->slug) }}"
                                    class="block hover:text-primary transition">
                                    {{ $title->title }}
                                </a>
                            </li>
                        @endforeach

                    </ul>
                </div>

                <!-- Categories -->
                {{-- <div>
                <h3 class="text-xl font-semibold mb-4">Categories</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-primary transition">Web Development</a></li>
                    <li><a href="#" class="hover:text-primary transition">Mobile Apps</a></li>
                    <li><a href="#" class="hover:text-primary transition">Cloud Services</a></li>
                    <li><a href="#" class="hover:text-primary transition">AI & ML</a></li>
                </ul>
            </div> --}}
            </aside>
        </section>

    </main>
@endsection
