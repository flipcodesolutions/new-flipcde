@php use App\Helpers\BlogPresenter; @endphp

<aside class="bl-sidebar bd-sidebar" aria-label="Blog sidebar">
    <div class="bl-widget bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-search" aria-hidden="true"></i> Search</h2>
        <form action="{{ route('visitor.blog') }}" method="GET" role="search">
            <label class="sr-only" for="bd-sidebar-search">Search articles</label>
            <input id="bd-sidebar-search" type="search" name="search" placeholder="Search articles…" autocomplete="off">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- <div class="bl-widget bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-folder-open" aria-hidden="true"></i> Categories</h2>
        <ul class="bl-category-list">
            @foreach ($categoryCounts as $name => $count)
                @if ($count > 0)
                    <li>
                        <a href="{{ route('visitor.blog', ['category' => $name]) }}" class="bl-category-list__link">
                            <span>{{ $name }}</span>
                            <span class="bl-category-list__count">{{ $count }}</span>
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </div> -->

    <div class="bl-widget bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-clock" aria-hidden="true"></i> Recent Posts</h2>
        <ul class="bl-recent-list">
            @foreach ($recent as $post)
                <li>
                    <a href="{{ route('visitor.blogdetail', $post->slug) }}" class="bl-recent-list__item {{ ($blog->slug ?? '') === $post->slug ? 'is-current' : '' }}">
                        <img src="{{ asset($post->image) }}" alt="" loading="lazy" decoding="async" width="64" height="64">
                        <span>
                            <strong>{{ Str::limit($post->title, 48) }}</strong>
                            <time datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->format('M j, Y') }}</time>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="bl-widget bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-chart-line" aria-hidden="true"></i> Popular Posts</h2>
        <ol class="bl-sidebar-list">
            @foreach ($popular as $index => $post)
                <li>
                    <span class="bl-sidebar-list__num" aria-hidden="true">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div>
                        <a href="{{ route('visitor.blogdetail', $post->slug) }}">{{ Str::limit($post->title, 52) }}</a>
                        <time datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->format('M j, Y') }}</time>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>

    <!-- <div class="bl-widget bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-tags" aria-hidden="true"></i> Tags</h2>
        <div class="bd-tag-cloud">
            @foreach ($tags as $tag)
                <a href="{{ route('visitor.blog', ['tag' => $tag]) }}" class="bd-tag">{{ $tag }}</a>
            @endforeach
        </div>
    </div> -->

    <div class="bl-widget bl-widget--newsletter bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-envelope" aria-hidden="true"></i> Newsletter</h2>
        <p>Get fresh articles delivered to your inbox.</p>
        <form action="{{ route('visitor.newsletterSubscribe') }}" method="POST" data-newsletter-form>
            @csrf
            <label class="sr-only" for="bd-sidebar-email">Email address</label>
            <input id="bd-sidebar-email" type="email" name="email" placeholder="you@company.com" required autocomplete="email">
            <button type="submit" data-newsletter-submit>
                <span data-newsletter-btn-text>Subscribe</span>
                <span data-newsletter-btn-loader class="hidden"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i></span>
            </button>
        </form>
        <p class="bl-widget__trust"><i class="fas fa-lock" aria-hidden="true"></i> No spam. Unsubscribe anytime.</p>
    </div>

    <div class="bl-widget bd-widget-cta bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-comments" aria-hidden="true"></i> Need help?</h2>
        <p>Talk to our team about your web, mobile, or software project.</p>
        <a href="{{ route('visitor.contact') }}" class="bl-btn bl-btn--primary bl-btn--sm">Contact Us</a>
    </div>
</aside>
