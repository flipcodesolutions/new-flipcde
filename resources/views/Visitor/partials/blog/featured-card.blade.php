@php
    use App\Helpers\BlogPresenter;
    $category = BlogPresenter::category($blog);
    $author = BlogPresenter::author();
    $readingTime = BlogPresenter::readingTime($blog);
    $excerpt = BlogPresenter::excerpt($blog, $large ? 140 : 100);
@endphp

<article class="bl-featured-card {{ $large ? 'bl-featured-card--large' : '' }} bl-reveal">
    <a href="{{ route('visitor.blogdetail', $blog->slug) }}" class="bl-featured-card__media">
        <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" loading="lazy" decoding="async" width="800" height="500">
        <span class="bl-featured-card__overlay"></span>
    </a>
    <div class="bl-featured-card__body">
        <span class="bl-chip">{{ $category }}</span>
        <h3 class="bl-featured-card__title">
            <a href="{{ route('visitor.blogdetail', $blog->slug) }}">{{ $blog->title }}</a>
        </h3>
        <p class="bl-featured-card__excerpt">{{ $excerpt }}</p>
        <div class="bl-featured-card__meta">
            <span class="bl-avatar bl-avatar--sm" aria-hidden="true">{{ $author['initials'] }}</span>
            <span>{{ $author['name'] }}</span>
            <span aria-hidden="true">·</span>
            <time datetime="{{ $blog->created_at->toIso8601String() }}">{{ $blog->created_at->format('M j, Y') }}</time>
            <span aria-hidden="true">·</span>
            <span>{{ $readingTime }} min read</span>
        </div>
        <a href="{{ route('visitor.blogdetail', $blog->slug) }}" class="bl-btn bl-btn--primary bl-btn--sm">Read Article</a>
    </div>
</article>
