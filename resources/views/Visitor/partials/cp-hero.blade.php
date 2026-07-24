@php
    $crumbs = $crumbs ?? [];
    $eyebrow = $eyebrow ?? '';
    $title = $title ?? '';
    $lead = $lead ?? '';
    $ctaHref = $ctaHref ?? null;
    $ctaLabel = $ctaLabel ?? 'Learn More';
    $floats = $floats ?? [];
@endphp

<section class="cp-hero {{ $modifier ?? '' }}" aria-labelledby="cp-hero-title">
    <div class="cp-hero__bg" aria-hidden="true">
        <span class="cp-hero__orb cp-hero__orb--1"></span>
        <span class="cp-hero__orb cp-hero__orb--2"></span>
        <span class="cp-hero__grid"></span>
    </div>

    <div class="container cp-hero__inner">
        @if (count($crumbs))
            <nav class="cp-hero__crumb" aria-label="Breadcrumb">
                <a href="{{ route('visitor.home') }}">Home</a>
                @foreach ($crumbs as $crumb)
                    <span aria-hidden="true">›</span>
                    @if (! empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                    @else
                        <span aria-current="page">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="cp-hero__content">
            @if ($eyebrow)
                <p class="cp-hero__eyebrow">{{ $eyebrow }}</p>
            @endif
            <h1 id="cp-hero-title" class="cp-hero__title">{{ $title }}</h1>
            @if ($lead)
                <p class="cp-hero__lead">{{ $lead }}</p>
            @endif
            @if ($ctaHref)
                <a href="{{ $ctaHref }}" class="cp-hero__cta">{{ $ctaLabel }}</a>
            @endif
        </div>

        @if (count($floats))
            <div class="cp-hero__floats" aria-hidden="true">
                @foreach ($floats as $index => $float)
                    <div class="cp-float cp-float--{{ ($index % 3) + 1 }}">
                        @if (! empty($float['icon']))
                            <i class="fas {{ $float['icon'] }}" aria-hidden="true"></i>
                        @endif
                        <span>{{ $float['text'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
