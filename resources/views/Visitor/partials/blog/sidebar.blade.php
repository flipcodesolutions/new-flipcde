@php use App\Helpers\BlogPresenter; @endphp

<aside class="bl-sidebar" aria-label="Blog sidebar">
    <div class="bl-widget bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-fire" aria-hidden="true"></i> Trending Posts</h2>
        <ol class="bl-sidebar-list">
            @foreach ($trending as $index => $post)
                <li>
                    <span class="bl-sidebar-list__num" aria-hidden="true">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div>
                        <a href="{{ route('visitor.blogdetail', $post->slug) }}">{{ Str::limit($post->title, 52) }}</a>
                        <span>{{ BlogPresenter::readingTime($post) }} min · {{ number_format(BlogPresenter::viewCount($post)) }} views</span>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>

    <div class="bl-widget bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-folder-open" aria-hidden="true"></i> Popular Categories</h2>
        <ul class="bl-category-list">
            @foreach ($categoryCounts as $name => $count)
                @if ($count > 0)
                    <li>
                        <a href="{{ route('visitor.blog', array_merge($filters, ['category' => $name, 'page' => null])) }}" class="bl-category-list__link {{ ($filters['category'] ?? '') === $name ? 'is-active' : '' }}">
                            <span>{{ $name }}</span>
                            <span class="bl-category-list__count">{{ $count }}</span>
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </div>

    <div class="bl-widget bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-clock" aria-hidden="true"></i> Recent Posts</h2>
        <ul class="bl-recent-list">
            @foreach ($recent as $post)
                <li>
                    <a href="{{ route('visitor.blogdetail', $post->slug) }}" class="bl-recent-list__item">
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

    <div class="bl-widget bl-widget--newsletter bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-envelope" aria-hidden="true"></i> Newsletter</h2>
        <p>Weekly insights on web, mobile, and software development.</p>
        <form action="{{ route('visitor.newsletterSubscribe') }}" method="POST" data-newsletter-form>
            @csrf
            <label class="sr-only" for="sidebar-email">Email address</label>
            <input id="sidebar-email" type="email" name="email" placeholder="you@company.com" required autocomplete="email">
            <button type="submit" data-newsletter-submit>
                <span data-newsletter-btn-text>Subscribe</span>
                <span data-newsletter-btn-loader class="hidden"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i></span>
            </button>
        </form>
        <p class="bl-widget__trust"><i class="fas fa-lock" aria-hidden="true"></i> No spam. Unsubscribe anytime.</p>
    </div>

    <div class="bl-widget bl-reveal">
        <h2 class="bl-widget__title"><i class="fas fa-share-nodes" aria-hidden="true"></i> Follow Us</h2>
        <div class="bl-social">
            <a href="https://www.linkedin.com/company/flipcode-solutions-private-limited/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
            <a href="https://www.facebook.com/flipcodesolutions" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
            <a href="https://www.instagram.com/flipcodesolutions" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
            <a href="https://www.youtube.com/@flipcodesolutions" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
        </div>
    </div>

    <div class="bl-widget bl-widget--ad bl-reveal" aria-label="Advertisement placeholder">
        <span class="bl-ad-label">Sponsored</span>
        <div class="bl-ad-placeholder">
            <i class="fas fa-rectangle-ad" aria-hidden="true"></i>
            <p>Advertisement space</p>
            <span>300 × 250</span>
        </div>
    </div>
</aside>
