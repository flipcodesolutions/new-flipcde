@extends('Visitor.layouts.app')
@section('title', 'Blog | Mobile App, Web App, CRM & Ecommerce Insights')
@section('meta_description', "Explore FlipCode Solutions' blog for insights on mobile application development, web application development, CRM portals, custom software development, and ecommerce website growth.")
@section('meta_keywords', 'mobile application blog, web application blog, CRM development insights, custom software development articles, ecommerce website tips, FlipCode Solutions blog')
@section('og_title', 'Our Blog - FlipCode Solutions | Tech Insights & Industry News')
@section('og_description', "Stay updated with FlipCode Solutions' latest blogs on technology, software development, and IT solutions.")
@section('og_image', asset('images/blog-banner.jpg'))
@section('twitter_title', 'Our Blog - FlipCode Solutions | Tech Insights & Updates')
@section('twitter_description', 'Discover tech blogs, tutorials, and insights from FlipCode Solutions - your trusted IT partner.')
@section('twitter_image', asset('images/blog-banner.jpg'))

@section('structured_data')
    @include('Visitor.partials.seo-schemas', ['schemas' => [
        \App\Helpers\SeoPresenter::webPageSchema(
            'FlipCode Solutions Blog',
            'Tech insights on mobile apps, web development, CRM, and custom software.',
            route('visitor.blog'),
            'CollectionPage'
        ),
        \App\Helpers\SeoPresenter::breadcrumbSchema([['label' => 'Blog']]),
    ]])
@endsection

@section('content')
    @php use App\Helpers\BlogPresenter; @endphp

    <div id="flash-messages" class="hidden"
        @if(session('newsletter_success')) data-newsletter-success="{{ session('newsletter_success') }}" @endif
        @if(isset($errors) && $errors->hasBag('newsletter') && $errors->newsletter->has('email')) data-newsletter-error="{{ $errors->newsletter->first('email') }}" @endif
    ></div>

    <main class="bl-page cp-page" id="bl-page">
        {{-- Skeleton loaders --}}
        <div class="bl-skeleton-wrap" id="bl-skeleton" aria-hidden="true">
            <div class="bl-skeleton bl-skeleton--hero"></div>
            <div class="container bl-skeleton__toolbar"></div>
            <div class="container bl-skeleton__grid">
                <div class="bl-skeleton bl-skeleton--card"></div>
                <div class="bl-skeleton bl-skeleton--card"></div>
                <div class="bl-skeleton bl-skeleton--card"></div>
            </div>
        </div>

        <div class="bl-content" id="bl-content">
            {{-- Hero (same style as Contact page) --}}
            <section class="cp-hero" aria-labelledby="cp-hero-title">
                <div class="cp-hero__bg" aria-hidden="true">
                    <span class="cp-hero__orb cp-hero__orb--1"></span>
                    <span class="cp-hero__orb cp-hero__orb--2"></span>
                    <span class="cp-hero__grid"></span>
                </div>

                <div class="container cp-hero__inner">
                    <nav class="cp-hero__crumb" aria-label="Breadcrumb">
                        <a href="{{ route('visitor.home') }}">Home</a>
                        <span aria-hidden="true">›</span>
                        <span aria-current="page">Blog</span>
                    </nav>

                    <div class="cp-hero__content bl-reveal">
                        <p class="cp-hero__eyebrow">FlipCode Insights</p>
                        <h1 id="cp-hero-title" class="cp-hero__title">Ideas, guides &amp; tech perspectives</h1>
                        <p class="cp-hero__lead">
                            Stay ahead with expert articles on web development, mobile apps, CRM, ecommerce, and custom software — written for business leaders and builders.
                        </p>
                        <a href="#bl-toolbar" class="cp-hero__cta">Browse Articles</a>
                    </div>

                    <div class="cp-hero__floats" aria-hidden="true">
                        <div class="cp-float cp-float--1">
                            <i class="fas fa-newspaper"></i>
                            <span>Latest posts</span>
                        </div>
                        <div class="cp-float cp-float--2">
                            <i class="fas fa-lightbulb"></i>
                            <span>Expert tips</span>
                        </div>
                        <div class="cp-float cp-float--3">
                            <i class="fas fa-envelope-open-text"></i>
                            <span>Weekly insights</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Search & Filters --}}
            <div class="bl-toolbar-wrap" id="bl-toolbar">
                <div class="container">
                    <form class="bl-toolbar" method="GET" action="{{ route('visitor.blog') }}" role="search" aria-label="Filter blog articles">
                        <div class="bl-toolbar__search">
                            <label class="sr-only" for="bl-search">Search articles</label>
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input id="bl-search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Search articles…" autocomplete="off">
                        </div>

                        <!-- <div class="bl-toolbar__filters">
                            <label class="sr-only" for="bl-category">Category</label>
                            <select id="bl-category" name="category" aria-label="Filter by category">
                                <option value="">All categories</option>
                                @foreach (array_keys(BlogPresenter::CATEGORIES) as $cat)
                                    <option value="{{ $cat }}" @selected($filters['category'] === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>

                            <label class="sr-only" for="bl-tag">Tag</label>
                            <select id="bl-tag" name="tag" aria-label="Filter by tag">
                                <option value="">All tags</option>
                                @foreach ($tags as $tagOption)
                                    <option value="{{ $tagOption }}" @selected($filters['tag'] === $tagOption)>{{ $tagOption }}</option>
                                @endforeach
                            </select>

                            <label class="sr-only" for="bl-sort">Sort by</label>
                            <select id="bl-sort" name="sort" aria-label="Sort articles">
                                <option value="latest" @selected($filters['sort'] === 'latest')>Latest</option>
                                <option value="popular" @selected($filters['sort'] === 'popular')>Popular</option>
                                <option value="trending" @selected($filters['sort'] === 'trending')>Trending</option>
                            </select>
                        </div> -->

                        <div class="bl-toolbar__actions">
                            <button type="submit" class="bl-btn bl-btn--primary bl-btn--sm">SEARCH</button>
                            @if ($hasFilters)
                                <a href="{{ route('visitor.blog') }}" class="bl-btn bl-btn--ghost bl-btn--sm">Clear filters</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="container bl-layout">
                <div class="bl-main">
                    @if ($blogs->count())
                        {{-- Featured Articles --}}
                        @if (!$hasFilters && $featuredPosts->count())
                            <section class="bl-section" aria-labelledby="bl-featured-title">
                                <header class="cp-section-head bl-reveal">
                                    <p class="cp-kicker">Editor's Pick</p>
                                    <h2 id="bl-featured-title" class="cp-heading">Featured Articles</h2>
                                </header>
                                <div class="bl-featured-grid">
                                    @foreach ($featuredPosts as $index => $post)
                                        @include('Visitor.partials.blog.featured-card', ['blog' => $post, 'large' => $index === 0])
                                    @endforeach
                                </div>
                            </section>
                        @endif

                        {{-- Latest Articles --}}
                        <section class="bl-section" aria-labelledby="bl-latest-title">
                            <header class="cp-section-head bl-reveal">
                                <p class="cp-kicker">{{ $hasFilters ? 'Results' : 'Latest' }}</p>
                                <h2 id="bl-latest-title" class="cp-heading">
                                    {{ $hasFilters ? 'Matching articles' : 'Latest articles' }}
                                </h2>
                                @if ($hasFilters)
                                    <p class="bl-section-head__sub">{{ $blogs->total() }} {{ Str::plural('article', $blogs->total()) }} found</p>
                                @endif
                            </header>

                            <div class="bl-cards-grid" id="bl-cards-grid">
                                @php $featuredIds = (!$hasFilters && $blogs->currentPage() === 1) ? $featuredPosts->pluck('id')->all() : []; @endphp
                                @foreach ($blogs as $blog)
                                    @if (in_array($blog->id, $featuredIds, true))
                                        @continue
                                    @endif
                                    @include('Visitor.partials.blog.card', ['blog' => $blog])
                                @endforeach
                            </div>

                            @include('Visitor.partials.blog.pagination', ['paginator' => $blogs])

                            @if ($blogs->hasMorePages())
                                <div class="bl-load-more bl-reveal">
                                    <button type="button" class="bl-btn bl-btn--ghost" id="bl-load-more" data-next-url="{{ $blogs->nextPageUrl() }}">
                                        Load more articles
                                    </button>
                                </div>
                            @endif
                        </section>
                    @else
                        {{-- Empty state --}}
                        <section class="bl-empty bl-reveal" aria-labelledby="bl-empty-title">
                            <div class="bl-empty__illus" aria-hidden="true">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <h2 id="bl-empty-title">No articles found</h2>
                            <p>We couldn't find any posts matching your filters. Try adjusting your search or browse all articles.</p>
                            <a href="{{ route('visitor.blog') }}" class="bl-btn bl-btn--primary">Reset filters</a>
                        </section>
                    @endif
                </div>

                <div class="bl-sidebar-col">
                    @include('Visitor.partials.blog.sidebar')
                </div>
            </div>

            {{-- Newsletter --}}
            <section class="bl-newsletter section" aria-labelledby="bl-newsletter-title">
                <div class="container bl-newsletter__inner bl-reveal">
                    <div class="bl-newsletter__copy">
                        <p class="cp-kicker cp-kicker--light">Stay in the loop</p>
                        <h2 id="bl-newsletter-title" class="cp-heading cp-heading--light">Subscribe to our newsletter</h2>
                        <p>Get the latest articles, tech insights, and industry news delivered to your inbox every week.</p>
                        <p class="bl-newsletter__trust"><i class="fas fa-shield-halved" aria-hidden="true"></i> Join 500+ professionals. No spam, ever.</p>
                    </div>
                    <form id="newsletterForm" class="bl-newsletter__form" action="{{ route('visitor.newsletterSubscribe') }}" method="POST" data-newsletter-form>
                        @csrf
                        <label class="sr-only" for="newsletter-email">Email address</label>
                        <input id="newsletter-email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autocomplete="email">
                        <button type="submit" class="bl-btn bl-btn--white" data-newsletter-submit>
                            <span data-newsletter-btn-text>Subscribe</span>
                            <span data-newsletter-btn-loader class="hidden"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Subscribing…</span>
                        </button>
                    </form>
                </div>
            </section>

            {{-- Footer CTA --}}
            <section class="bl-cta" aria-labelledby="bl-cta-title">
                <div class="container bl-cta__inner bl-reveal">
                    <h2 id="bl-cta-title">Explore more insights</h2>
                    <p>Discover in-depth articles on software development, or get in touch to discuss your next project.</p>
                    <div class="bl-cta__actions">
                        <a href="{{ route('visitor.blog') }}" class="bl-btn bl-btn--primary">Browse All Articles</a>
                        <a href="{{ route('visitor.contact') }}" class="bl-btn bl-btn--ghost-light">Contact Our Team</a>
                    </div>
                </div>
            </section>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('visitor/js/forms.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/forms.js') }}" defer></script>
    <script src="{{ asset('visitor/js/blog.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/blog.js') }}" defer></script>
@endpush
