@php
    use App\Helpers\BlogPresenter;
    $category = BlogPresenter::category($blog);
    $author = BlogPresenter::author();
    $readingTime = BlogPresenter::readingTime($blog);
    $views = BlogPresenter::viewCount($blog);
    $excerpt = BlogPresenter::excerpt($blog, $excerptLimit ?? 110);
@endphp

<article class="bl-card bl-reveal" data-blog-id="{{ $blog->id }}" data-category="{{ $category }}">
    <a href="{{ route('visitor.blogdetail', $blog->slug) }}" class="bl-card__media" tabindex="-1" aria-hidden="true">
        <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" loading="lazy" decoding="async" width="640" height="360">
        <span class="bl-chip bl-chip--overlay">{{ $category }}</span>
    </a>

    <div class="bl-card__body">
        <div class="bl-card__meta">
            <span class="bl-chip bl-chip--soft">{{ $category }}</span>
            <time datetime="{{ $blog->created_at->toIso8601String() }}">{{ $blog->created_at->format('M j, Y') }}</time>
        </div>

        <h3 class="bl-card__title">
            <a href="{{ route('visitor.blogdetail', $blog->slug) }}">{{ $blog->title }}</a>
        </h3>

        <p class="bl-card__excerpt">{{ $excerpt }}</p>

        <div class="bl-card__author">
            <span class="bl-avatar" aria-hidden="true">{{ $author['initials'] }}</span>
            <div>
                <span class="bl-card__author-name">{{ $author['name'] }}</span>
                <span class="bl-card__author-meta">{{ $readingTime }} min read</span>
            </div>
        </div>

        <div class="bl-card__stats" aria-label="Article engagement">
            <span><i class="far fa-eye" aria-hidden="true"></i> <span data-view-count>{{ number_format($views) }}</span></span>
            <span><i class="far fa-heart" aria-hidden="true"></i> <span data-like-count>0</span></span>
        </div>

        <div class="bl-card__actions">
            <button type="button" class="bl-icon-btn" data-share-blog data-url="{{ route('visitor.blogdetail', $blog->slug) }}" data-title="{{ $blog->title }}" aria-label="Share {{ $blog->title }}">
                <i class="fas fa-share-alt" aria-hidden="true"></i>
            </button>
            <button type="button" class="bl-icon-btn" data-bookmark-blog data-id="{{ $blog->id }}" aria-label="Bookmark {{ $blog->title }}">
                <i class="far fa-bookmark" aria-hidden="true"></i>
            </button>
            <a href="{{ route('visitor.blogdetail', $blog->slug) }}" class="bl-card__read">Read More <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
</article>
