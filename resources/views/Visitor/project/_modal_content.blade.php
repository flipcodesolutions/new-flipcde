@php
    use App\Helpers\ProjectPresenter;
    $sections = ProjectPresenter::sections($project->detail ?? '');
    $technologies = ProjectPresenter::technologies($project);
    $gallery = ProjectPresenter::gallery($project);
    $timeline = ProjectPresenter::timeline();

    if (isset($sections['overview'])) {
        $overviewHtml = is_array($sections['overview']) ? ($sections['overview']['body'] ?? '') : $sections['overview'];
        unset($sections['overview']);
    } else {
        $overviewHtml = count($sections) === 0 ? ($project->detail ?? '') : '';
    }
@endphp

<div class="pd-detail" data-project-id="{{ $project->id }}" data-project-title="{{ $project->title }}">
    @include('Visitor.partials.cp-hero', [
        'modifier' => 'cp-hero--compact',
        'eyebrow' => $project->platformLabel(),
        'title' => $project->title,
        'lead' => Str::limit(strip_tags($overviewHtml), 160, '…'),
        'crumbs' => [
            ['url' => route('visitor.project'), 'label' => 'Projects'],
            ['label' => Str::limit($project->title, 42, '…')],
        ],
        'floats' => [
            ['icon' => 'fa-layer-group', 'text' => $project->platformLabel()],
            ['icon' => 'fa-code', 'text' => count($technologies) . ' technologies'],
            ['icon' => 'fa-check-circle', 'text' => ucfirst($project->status ?? 'active')],
        ],
    ])

    <div class="container pd-layout">
        <div class="pd-main">
            @if (count($gallery))
                <div class="pd-gallery cd-reveal">
                    @if (count($gallery) === 1)
                        <figure class="pd-gallery__hero">
                            <img src="{{ asset($gallery[0]['src']) }}" alt="{{ $project->title }}" loading="lazy" decoding="async" width="1200" height="675">
                        </figure>
                    @else
                        <div class="pd-gallery__grid">
                            @foreach ($gallery as $image)
                                <figure class="pd-gallery__item">
                                    <img src="{{ asset($image['src']) }}" alt="{{ $project->title }} — {{ $image['label'] }}" loading="lazy" decoding="async" width="600" height="400">
                                    <figcaption>{{ $image['label'] }}</figcaption>
                                </figure>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if ($overviewHtml !== '')
                <div class="pd-card pd-reveal">
                    <h2 class="pd-card__title"><i class="fas fa-info-circle" aria-hidden="true"></i> Project overview</h2>
                    <div class="bd-prose">{!! $overviewHtml !!}</div>
                </div>
            @endif

            <div class="pd-card pd-reveal">
                <h2 class="pd-card__title"><i class="fas fa-user-tie" aria-hidden="true"></i> Client information</h2>
                <p class="pd-muted">Delivered for a business partner through FlipCode Solutions — focused on scalable, user-centered digital products.</p>
            </div>

            @if (count($technologies))
                <div class="pd-card pd-reveal">
                    <h2 class="pd-card__title"><i class="fas fa-microchip" aria-hidden="true"></i> Technologies used</h2>
                    <div class="pd-badges">
                        @foreach ($technologies as $tech)
                            <span class="pd-badge">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @foreach ($sections as $section)
                @php
                    $title = is_array($section) ? ($section['title'] ?? 'Details') : 'Details';
                    $body = is_array($section) ? ($section['body'] ?? '') : $section;
                    $icon = match (true) {
                        Str::contains(Str::lower($title), 'feature') => 'fa-star',
                        Str::contains(Str::lower($title), 'challenge') || Str::contains(Str::lower($title), 'solution') => 'fa-lightbulb',
                        Str::contains(Str::lower($title), 'result') || Str::contains(Str::lower($title), 'achievement') => 'fa-trophy',
                        default => 'fa-align-left',
                    };
                @endphp
                <div class="pd-card pd-reveal">
                    <h2 class="pd-card__title"><i class="fas {{ $icon }}" aria-hidden="true"></i> {{ $title }}</h2>
                    <div class="bd-prose">{!! $body !!}</div>
                </div>
            @endforeach

            @if (! empty($project->detail_mobile))
                <div class="pd-card pd-reveal">
                    <h2 class="pd-card__title"><i class="fas fa-mobile-alt" aria-hidden="true"></i> Mobile detail</h2>
                    <div class="bd-prose">{!! $project->detail_mobile !!}</div>
                </div>
            @endif

            @if (! empty($project->detail_seo))
                <div class="pd-card pd-reveal">
                    <h2 class="pd-card__title"><i class="fas fa-search" aria-hidden="true"></i> SEO detail</h2>
                    <div class="bd-prose">{!! $project->detail_seo !!}</div>
                </div>
            @endif

            @if (! empty($project->detail_social_media))
                <div class="pd-card pd-reveal">
                    <h2 class="pd-card__title"><i class="fas fa-share-alt" aria-hidden="true"></i> Social media detail</h2>
                    <div class="bd-prose">{!! $project->detail_social_media !!}</div>
                </div>
            @endif

            <div class="pd-card pd-reveal">
                <h2 class="pd-card__title"><i class="fas fa-route" aria-hidden="true"></i> Project timeline</h2>
                <ol class="pd-timeline">
                    @foreach ($timeline as $index => $step)
                        <li class="pd-timeline__step">
                            <span class="pd-timeline__num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3>{{ $step['step'] }}</h3>
                                <p>{{ $step['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="pd-card pd-reveal">
                <h2 class="pd-card__title"><i class="fas fa-trophy" aria-hidden="true"></i> Results &amp; achievements</h2>
                <ul class="pd-results">
                    <li><i class="fas fa-check" aria-hidden="true"></i> Delivered on scope with modern, scalable architecture</li>
                    <li><i class="fas fa-check" aria-hidden="true"></i> Improved user experience and platform performance</li>
                    <li><i class="fas fa-check" aria-hidden="true"></i> Enabled business growth through reliable digital infrastructure</li>
                </ul>
            </div>

            <div class="pd-nav pd-reveal" data-project-nav>
                <button type="button" class="pd-nav__btn pd-nav__btn--prev" data-project-prev hidden>
                    <span class="pd-nav__label"><i class="fas fa-arrow-left" aria-hidden="true"></i> Previous</span>
                    <span class="pd-nav__title" data-project-prev-title></span>
                </button>
                <button type="button" class="pd-nav__btn pd-nav__btn--next" data-project-next hidden>
                    <span class="pd-nav__label">Next <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                    <span class="pd-nav__title" data-project-next-title></span>
                </button>
            </div>

            <div class="pd-related pd-reveal" data-project-related hidden>
                <header class="cp-section-head">
                    <p class="cp-kicker">Portfolio</p>
                    <h2 class="cp-heading">Related projects</h2>
                </header>
                <div class="pd-related__grid" data-project-related-grid></div>
            </div>

            <div class="pd-cta pd-reveal">
                <h2>Have a similar project in mind?</h2>
                <p>Let's discuss how FlipCode can design and build your next web or mobile solution.</p>
                <a href="{{ route('visitor.contact') }}" class="cp-hero__cta">Start a Project</a>
            </div>
        </div>
    </div>
</div>
