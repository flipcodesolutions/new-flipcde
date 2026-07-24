@php
    use App\Helpers\CareerPresenter;
    $sections = CareerPresenter::sections($career->detail);
    $meta = CareerPresenter::meta($career);
    $perks = CareerPresenter::perks();
@endphp

<div class="cd-detail" data-career-id="{{ $career->id }}">
    @include('Visitor.partials.cp-hero', [
        'modifier' => 'cp-hero--compact',
        'eyebrow' => 'Open Position',
        'title' => $career->title,
        'lead' => Str::limit(strip_tags($career->detail), 160, '…'),
        'ctaHref' => '#cd-apply-' . $career->id,
        'ctaLabel' => 'Apply Now',
        'crumbs' => [
            ['url' => route('visitor.career'), 'label' => 'Careers'],
            ['label' => Str::limit($career->title, 42, '…')],
        ],
        'floats' => [
            ['icon' => 'fa-map-marker-alt', 'text' => 'Surendranagar, Gujarat'],
            ['icon' => 'fa-briefcase', 'text' => 'Full-time'],
            ['icon' => 'fa-calendar-alt', 'text' => $career->created_at?->format('M j, Y') ?? 'Open'],
        ],
    ])

    <div class="container cd-layout">
        <div class="cd-main">
            <div class="cd-card cd-overview cd-reveal">
                <h2 class="cd-card__title"><i class="fas fa-info-circle" aria-hidden="true"></i> Job overview</h2>
                <div class="cd-meta-grid">
                    @foreach ($meta as $item)
                        <div class="cd-meta-item">
                            <span class="cd-meta-item__icon"><i class="fas {{ $item['icon'] }}" aria-hidden="true"></i></span>
                            <div>
                                <span class="cd-meta-item__label">{{ $item['label'] }}</span>
                                <span class="cd-meta-item__value">{{ $item['value'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if (isset($sections['overview']) && is_string($sections['overview']))
                <div class="cd-card cd-reveal">
                    <h2 class="cd-card__title"><i class="fas fa-file-alt" aria-hidden="true"></i> Job description</h2>
                    <div class="bd-prose">{!! $sections['overview'] !!}</div>
                </div>
            @endif

            @foreach ($sections as $key => $section)
                @if ($key === 'overview' && is_string($section))
                    @continue
                @endif
                @php
                    $sectionTitle = is_array($section) ? ($section['title'] ?? 'Details') : 'Details';
                    $sectionBody = is_array($section) ? ($section['body'] ?? '') : $section;
                    $icon = match (true) {
                        Str::contains(Str::lower($sectionTitle), 'responsib') => 'fa-tasks',
                        Str::contains(Str::lower($sectionTitle), 'require') || Str::contains(Str::lower($sectionTitle), 'skill') => 'fa-check-circle',
                        Str::contains(Str::lower($sectionTitle), 'benefit') || Str::contains(Str::lower($sectionTitle), 'perk') => 'fa-gift',
                        default => 'fa-align-left',
                    };
                @endphp
                <div class="cd-card cd-reveal">
                    <h2 class="cd-card__title"><i class="fas {{ $icon }}" aria-hidden="true"></i> {{ $sectionTitle }}</h2>
                    <div class="bd-prose">{!! $sectionBody !!}</div>
                </div>
            @endforeach

            <div class="cd-card cd-reveal">
                <h2 class="cd-card__title"><i class="fas fa-gift" aria-hidden="true"></i> Benefits &amp; perks</h2>
                <div class="cd-perks-grid">
                    @foreach ($perks as $perk)
                        <article class="cd-perk">
                            <span class="cd-perk__icon"><i class="fas {{ $perk['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $perk['title'] }}</h3>
                            <p>{{ $perk['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="cd-cta cd-reveal" id="cd-apply-{{ $career->id }}">
                <h2>Ready to apply?</h2>
                <p>Join FlipCode and build impactful products with a passionate engineering team.</p>
                <button type="button" class="cp-hero__cta" data-career-apply data-position="{{ $career->title }}" data-lock-position="1">Apply for this role</button>
            </div>
        </div>

        <aside class="cd-sidebar cd-reveal" aria-label="Apply sidebar">
            <div class="cd-sticky-card">
                <h3>{{ $career->title }}</h3>
                <p>Send your application and our team will get back to you.</p>
                <button type="button" class="bl-btn bl-btn--primary bl-btn--block" data-career-apply data-position="{{ $career->title }}" data-lock-position="1">Apply Now</button>
                <a href="{{ route('visitor.contact') }}" class="cd-sidebar__link">Have questions? Contact us</a>
            </div>
        </aside>
    </div>
</div>
