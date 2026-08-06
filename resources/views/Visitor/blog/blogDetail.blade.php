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

@section('structured_data')
    @include('Visitor.partials.seo-schemas', ['schemas' => \App\Helpers\SeoPresenter::blogPostingSchemas($blog)])
@endsection

@section('content')
    @php
        use App\Helpers\BlogPresenter;
        $author = BlogPresenter::author();
        $category = BlogPresenter::category($blog);
        $readingTime = BlogPresenter::readingTime($blog);
        $shareUrl = route('visitor.blogdetail', $blog->slug);
    @endphp

    <div id="flash-messages" class="hidden"
        @if(session('newsletter_success')) data-newsletter-success="{{ session('newsletter_success') }}" @endif
        @if(isset($errors) && $errors->hasBag('newsletter') && $errors->newsletter->has('email')) data-newsletter-error="{{ $errors->newsletter->first('email') }}" @endif
    ></div>

    <main class="bd-page cp-page bl-page" id="bd-page">
        {{-- Hero (same as Contact page) --}}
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
                    <a href="{{ route('visitor.blog') }}">Blog</a>
                    <span aria-hidden="true">›</span>
                    <span aria-current="page">{{ Str::limit($blog->title, 42, '…') }}</span>
                </nav>

                <div class="cp-hero__content bl-reveal">
                    <p class="cp-hero__eyebrow">{{ $category }}</p>
                    <h1 id="cp-hero-title" class="cp-hero__title">{{ $blog->title }}</h1>
                    <p class="cp-hero__lead">{{ BlogPresenter::excerpt($blog, 160) }}</p>
                    <a href="#bd-article" class="cp-hero__cta">Read Article</a>
                </div>

                <div class="cp-hero__floats" aria-hidden="true">
                    <div class="cp-float cp-float--1">
                        <i class="fas fa-clock"></i>
                        <span>{{ $readingTime }} min read</span>
                    </div>
                    <div class="cp-float cp-float--2">
                        <i class="fas fa-user-edit"></i>
                        <span>{{ $author['name'] }}</span>
                    </div>
                    <div class="cp-float cp-float--3">
                        <i class="fas fa-calendar-alt"></i>
                        <span>{{ $blog->created_at->format('M j, Y') }}</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="container bd-layout">
            <div class="bd-main">
                <article id="bd-article" class="bd-article bl-reveal" itemscope itemtype="https://schema.org/BlogPosting">
                    <meta itemprop="headline" content="{{ $blog->title }}">
                    <meta itemprop="datePublished" content="{{ $blog->created_at->toIso8601String() }}">
                    <meta itemprop="image" content="{{ asset($blog->image) }}">

                    <figure class="bd-article__figure">
                        <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" fetchpriority="high" decoding="async" width="1200" height="675" itemprop="image">
                    </figure>

                    <header class="bd-article__head">
                        <div class="bd-article__meta">
                            <span class="bl-chip">{{ $category }}</span>
                            <time datetime="{{ $blog->created_at->toIso8601String() }}" itemprop="datePublished">{{ $blog->created_at->format('F j, Y') }}</time>
                            <span>{{ $readingTime }} min read</span>
                        </div>

                        <h2 class="bd-article__title">{{ $blog->title }}</h2>

                        <div class="bd-article__author-row">
                            <span class="bl-avatar" aria-hidden="true">{{ $author['initials'] }}</span>
                            <div>
                                <span class="bd-article__author-name" itemprop="author">{{ $author['name'] }}</span>
                                <span class="bd-article__author-role">{{ $author['role'] }}</span>
                            </div>
                        </div>

                        @if (count($blogTags))
                            <div class="bd-tag-cloud bd-tag-cloud--inline">
                                @foreach ($blogTags as $tag)
                                    <a href="{{ route('visitor.blog', ['tag' => $tag]) }}" class="bd-tag">{{ $tag }}</a>
                                @endforeach
                            </div>
                        @endif

                        <div class="bd-share" aria-label="Share this article">
                            <span class="bd-share__label">Share</span>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" class="bd-share__btn" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" class="bd-share__btn" aria-label="Share on Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($blog->title) }}" target="_blank" rel="noopener noreferrer" class="bd-share__btn" aria-label="Share on X"><i class="fab fa-x-twitter" aria-hidden="true"></i></a>
                            <button type="button" class="bd-share__btn" data-share-copy data-url="{{ $shareUrl }}" aria-label="Copy link"><i class="fas fa-link" aria-hidden="true"></i></button>
                        </div>
                    </header>

                    @if (count($toc))
                        <nav class="bd-toc bd-toc--mobile bl-reveal" aria-label="Table of contents">
                            <h3 class="bd-toc__title"><i class="fas fa-list-ul" aria-hidden="true"></i> Table of contents</h3>
                            <ol class="bd-toc__list">
                                @foreach ($toc as $item)
                                    <li class="bd-toc__item bd-toc__item--h{{ $item['level'] }}">
                                        <a href="#{{ $item['id'] }}">{{ $item['text'] }}</a>
                                    </li>
                                @endforeach
                            </ol>
                        </nav>
                    @endif

                    <div class="bd-article__body">
                        @if (count($toc))
                            <nav class="bd-toc bd-toc--sticky bl-reveal" aria-label="Table of contents">
                                <h3 class="bd-toc__title"><i class="fas fa-list-ul" aria-hidden="true"></i> On this page</h3>
                                <ol class="bd-toc__list" data-toc-list>
                                    @foreach ($toc as $item)
                                        <li class="bd-toc__item bd-toc__item--h{{ $item['level'] }}">
                                            <a href="#{{ $item['id'] }}" data-toc-link>{{ $item['text'] }}</a>
                                        </li>
                                    @endforeach
                                </ol>
                            </nav>
                        @endif

                        <div class="bd-prose" itemprop="articleBody">
                            {!! $content !!}
                        </div>
                    </div>
                </article>

                {{-- Author --}}
                <section class="bd-author bl-reveal" aria-labelledby="bd-author-title">
                    <div class="bd-author__avatar" aria-hidden="true">{{ $author['initials'] }}</div>
                    <div class="bd-author__body">
                        <p class="cp-kicker">Written by</p>
                        <h2 id="bd-author-title" class="bd-author__name">{{ $author['name'] }}</h2>
                        <p class="bd-author__role">{{ $author['role'] }}</p>
                        <p class="bd-author__bio">{{ BlogPresenter::authorBio() }}</p>
                        <div class="bd-author__social">
                            <a href="https://www.linkedin.com/company/flipcode-solutions-private-limited/" target="_blank" rel="noopener noreferrer" aria-label="FlipCode on LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                            <a href="https://www.facebook.com/flipcodesolutions" target="_blank" rel="noopener noreferrer" aria-label="FlipCode on Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                            <a href="https://www.instagram.com/flipcodesolutions" target="_blank" rel="noopener noreferrer" aria-label="FlipCode on Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </section>

                {{-- Prev / Next --}}
                @if ($prev || $next)
                    <nav class="bd-post-nav bl-reveal" aria-label="Article navigation">
                        @if ($prev)
                            <a href="{{ route('visitor.blogdetail', $prev->slug) }}" class="bd-post-nav__link bd-post-nav__link--prev">
                                <span class="bd-post-nav__label"><i class="fas fa-arrow-left" aria-hidden="true"></i> Previous</span>
                                <span class="bd-post-nav__title">{{ Str::limit($prev->title, 56) }}</span>
                            </a>
                        @else
                            <span class="bd-post-nav__spacer"></span>
                        @endif

                        @if ($next)
                            <a href="{{ route('visitor.blogdetail', $next->slug) }}" class="bd-post-nav__link bd-post-nav__link--next">
                                <span class="bd-post-nav__label">Next <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                                <span class="bd-post-nav__title">{{ Str::limit($next->title, 56) }}</span>
                            </a>
                        @endif
                    </nav>
                @endif

                {{-- Comments --}}
                <!-- <section class="bd-comments bl-reveal" aria-labelledby="bd-comments-title">
                    <header class="bd-comments__head">
                        <h2 id="bd-comments-title" class="cp-heading">Comments</h2>
                        <p>Share your thoughts on this article.</p>
                    </header>

                    <form class="bd-comment-form" id="bd-comment-form" novalidate>
                        <div class="bd-comment-form__grid">
                            <div class="bd-field">
                                <label for="comment-name">Name</label>
                                <input id="comment-name" type="text" name="name" required autocomplete="name" placeholder="Your name">
                            </div>
                            <div class="bd-field">
                                <label for="comment-email">Email</label>
                                <input id="comment-email" type="email" name="email" required autocomplete="email" placeholder="you@company.com">
                            </div>
                        </div>
                        <div class="bd-field">
                            <label for="comment-message">Comment</label>
                            <textarea id="comment-message" name="message" rows="5" required placeholder="Write your comment…"></textarea>
                        </div>
                        <button type="submit" class="bl-btn bl-btn--primary">Post Comment</button>
                        <p class="bd-comment-form__note" id="bd-comment-note" role="status" aria-live="polite"></p>
                    </form>

                    <div class="bd-comments__empty">
                        <i class="far fa-comments" aria-hidden="true"></i>
                        <p>No comments yet. Be the first to share your perspective.</p>
                    </div>
                </section> -->

                {{-- Related --}}
                @if ($related->count())
                    <section class="bd-related bl-reveal" aria-labelledby="bd-related-title">
                        <header class="cp-section-head">
                            <p class="cp-kicker">Keep reading</p>
                            <h2 id="bd-related-title" class="cp-heading">Related articles</h2>
                        </header>
                        <div class="bd-related__grid">
                            @foreach ($related as $relatedBlog)
                                @include('Visitor.partials.blog.card', ['blog' => $relatedBlog, 'excerptLimit' => 90])
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <div class="bd-sidebar-col bl-sidebar-col">
                @include('Visitor.partials.blog.detail-sidebar')
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('visitor/js/forms.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/forms.js') }}" defer></script>
    <script src="{{ asset('visitor/js/blog.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/blog.js') }}" defer></script>
    <script src="{{ asset('visitor/js/blog-detail.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/blog-detail.js') }}" defer></script>
@endpush
