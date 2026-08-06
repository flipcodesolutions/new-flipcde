@extends('Visitor.layouts.app')
@section('title', 'Projects | Mobile App, Web App, CRM & Ecommerce Case Studies')
@section('meta_description', 'Explore FlipCode Solutions project portfolio across mobile application development, web application platforms, CRM portals, custom software systems, and ecommerce site implementations.')
@section('meta_keywords', 'mobile application projects, web application case studies, CRM portal projects, custom software projects, ecommerce website portfolio, FlipCode work')
@section('og_title', 'Our Work | FlipCode Solutions Portfolio')
@section('og_description', 'Explore mobile apps, web platforms, CRM solutions, and custom software delivered by FlipCode Solutions.')

@section('structured_data')
    @include('Visitor.partials.seo-schemas', ['schemas' => [
        \App\Helpers\SeoPresenter::webPageSchema(
            'FlipCode Solutions Portfolio',
            'Project portfolio — mobile apps, web applications, CRM, and custom software.',
            route('visitor.project'),
            'CollectionPage'
        ),
        \App\Helpers\SeoPresenter::breadcrumbSchema([['label' => 'Projects']]),
    ]])
@endsection

@section('content')
    <main class="cp-page bl-page pd-page">
        @include('Visitor.partials.cp-hero', [
            'eyebrow' => 'Portfolio',
            'title' => 'Our work',
            'lead' => 'Explore our portfolio of mobile apps, web platforms, CRM solutions, and custom software delivered for clients across industries.',
            'ctaHref' => '#pd-grid',
            'ctaLabel' => 'Browse Projects',
            'crumbs' => [['label' => 'Projects']],
            'floats' => [
                ['icon' => 'fa-globe', 'text' => 'Web platforms'],
                ['icon' => 'fa-mobile-alt', 'text' => 'Mobile apps'],
                ['icon' => 'fa-rocket', 'text' => 'Delivered projects'],
            ],
        ])

        <section class="section pd-listing" id="pd-grid">
            <div class="container">
                <div class="pd-filters" role="tablist" aria-label="Filter projects">
                    <button type="button" class="pd-filter is-active" data-filter="all">All</button>
                    <button type="button" class="pd-filter" data-filter="web">Web Development</button>
                    <button type="button" class="pd-filter" data-filter="mobile">Mobile Apps</button>
                </div>

                <div id="project-grid" class="pd-projects-grid" data-active-filter="all"
                    data-project-detail-url="{{ route('visitor.project.detail', ['id' => '__ID__']) }}">
                    @foreach ($projects as $project)
                        @php
                            $cat = $project->visitorPlatformFilter();
                            $webDetailText = strip_tags($project->detail ?? '');
                            $mobileDetailRaw = $project->detail_mobile ?? '';
                            $mobileDetailText = $mobileDetailRaw !== '' && $mobileDetailRaw !== null ? strip_tags($mobileDetailRaw) : $webDetailText;
                            $mobileImg = $project->image_mobile ?: $project->image;
                        @endphp
                        <article class="pd-project-card cd-reveal project-card" data-category="{{ $cat }}" data-project-id="{{ $project->id }}" data-project-title="{{ $project->title }}">
                            @if ($cat === 'web' || $cat === 'both')
                                <div class="project-segment project-segment-web" data-segment="web">
                                    <div class="pd-project-card__media">
                                        @if ($project->image)
                                            <img src="{{ asset($project->image) }}" alt="{{ $project->title }} — web" loading="lazy" decoding="async" width="400" height="240">
                                        @else
                                            <div class="pd-project-card__placeholder">No image</div>
                                        @endif
                                        <span class="bl-chip bl-chip--overlay">Web</span>
                                    </div>
                                    <div class="pd-project-card__body">
                                        <h3>{{ $project->title }}</h3>
                                        <p>{!! Str::limit($webDetailText, 100, '…') !!}</p>
                                        <button type="button" class="bl-btn bl-btn--primary bl-btn--sm" data-project-detail data-project-id="{{ $project->id }}">View Details</button>
                                    </div>
                                </div>
                            @endif
                            @if ($cat === 'mobile' || $cat === 'both')
                                <div class="project-segment project-segment-mobile" data-segment="mobile">
                                    <div class="pd-project-card__media">
                                        @if ($mobileImg)
                                            <img src="{{ asset($mobileImg) }}" alt="{{ $project->title }} — mobile" loading="lazy" decoding="async" width="400" height="240">
                                        @else
                                            <div class="pd-project-card__placeholder">No image</div>
                                        @endif
                                        <span class="bl-chip bl-chip--overlay">Mobile</span>
                                    </div>
                                    <div class="pd-project-card__body">
                                        <h3>{{ $project->title }}</h3>
                                        <p>{!! Str::limit($mobileDetailText, 100, '…') !!}</p>
                                        <button type="button" class="bl-btn bl-btn--primary bl-btn--sm" data-project-detail data-project-id="{{ $project->id }}">View Details</button>
                                    </div>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <div id="projectDetailModal" class="detail-modal cp-page bl-page" aria-labelledby="projectDetailTitle" role="dialog" aria-modal="true" hidden>
        <div class="detail-modal__toolbar">
            <h2 id="projectDetailTitle" class="detail-modal__title">Project Details</h2>
            <button type="button" class="detail-modal__close project-modal-close" aria-label="Close"><i class="fas fa-times" aria-hidden="true"></i></button>
        </div>
        <div class="detail-modal__body" id="projectDetailBody"></div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('visitor/js/projects.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/projects.js') }}" defer></script>
@endpush
