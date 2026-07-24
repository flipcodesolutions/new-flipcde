<section class="inner-hero {{ $modifier ?? '' }}" @if(!empty($ariaLabel)) aria-label="{{ $ariaLabel }}" @endif>
    <div class="container">
        <div class="inner-hero__content">
            <nav class="inner-hero__crumb" aria-label="Breadcrumb">
                <a href="{{ route('visitor.home') }}">Home</a>
                @if(!empty($crumbs))
                    @foreach($crumbs as $crumb)
                        <span aria-hidden="true">›</span>
                        @if(!empty($crumb['url']))
                            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                        @else
                            <span aria-current="page">{{ $crumb['label'] }}</span>
                        @endif
                    @endforeach
                @else
                    <span aria-hidden="true">›</span>
                    <span aria-current="page">{{ $current ?? $title }}</span>
                @endif
            </nav>
            @if(!empty($eyebrow))
                <p class="inner-hero__eyebrow">{{ $eyebrow }}</p>
            @endif
            <h1 class="inner-hero__title">{{ $title }}</h1>
            @if(!empty($text))
                <p class="inner-hero__text">{{ $text }}</p>
            @endif
        </div>
    </div>
</section>
