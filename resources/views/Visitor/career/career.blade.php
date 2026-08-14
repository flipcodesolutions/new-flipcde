@extends('Visitor.layouts.app')
@section('title', 'Careers | Mobile App, Web App & CRM Software Jobs at FlipCode')
@section('meta_description', 'Join FlipCode Solutions and work on mobile applications, web applications, CRM portals, custom software development, and ecommerce site projects with a growing engineering team.')
@section('meta_keywords', 'IT jobs Gujarat, mobile app developer jobs, web application developer jobs, CRM developer jobs, custom software developer careers, ecommerce developer jobs')

@section('content')
    <main class="cp-page bl-page cd-page">
        @include('Visitor.partials.cp-hero', [
            'eyebrow' => 'Join our team',
            'title' => 'Build your career at FlipCode',
            'lead' => 'Join our team of innovators and problem-solvers. Grow your career while shaping the future of web, mobile, and custom software.',
            'ctaHref' => '#cd-positions',
            'ctaLabel' => 'View Open Roles',
            'crumbs' => [['label' => 'Careers']],
            'floats' => [
                ['icon' => 'fa-laptop-code', 'text' => 'Modern projects'],
                ['icon' => 'fa-users', 'text' => 'Great culture'],
                ['icon' => 'fa-chart-line', 'text' => 'Career growth'],
            ],
        ])

        @if (session('success'))
            <div class="container pt-6">
                <div class="cd-alert cd-alert--success" role="status">{{ session('success') }}</div>
            </div>
        @endif

        <section id="cd-positions" class="section cd-listing">
            <div class="container">
                <header class="cp-section-head">
                    <p class="cp-kicker">Open positions</p>
                    <h2 class="cp-heading">Current opportunities</h2>
                </header>

                <div class="cd-jobs-grid">
                    @foreach ($careers as $career)
                        <article class="cd-job-card cd-reveal">
                            <div class="cd-job-card__head">
                                <span class="bl-chip">Full-time</span>
                                <time datetime="{{ $career->created_at?->toIso8601String() }}">{{ $career->created_at?->format('M j, Y') }}</time>
                            </div>
                            <h3 class="cd-job-card__title">{{ $career->title }}</h3>
                            <p class="cd-job-card__excerpt">{!! Str::limit(strip_tags($career->detail), 120, '…') !!}</p>
                            <div class="cd-job-card__actions">
                                <button type="button" class="bl-btn bl-btn--ghost bl-btn--sm" data-career-detail data-career-id="{{ $career->id }}">View Details</button>
                                <button type="button" class="bl-btn bl-btn--primary bl-btn--sm" data-career-apply data-position="{{ $career->title }}" data-lock-position="1">Apply Now</button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section cd-why">
            <div class="container">
                <header class="cp-section-head">
                    <p class="cp-kicker">Why FlipCode</p>
                    <h2 class="cp-heading">Why join our team?</h2>
                </header>
                <div class="cd-perks-grid">
                    @foreach (\App\Helpers\CareerPresenter::perks() as $perk)
                        <article class="cd-perk cd-reveal">
                            <span class="cd-perk__icon"><i class="fas {{ $perk['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $perk['title'] }}</h3>
                            <p>{{ $perk['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="cd-cta-band">
            <div class="container cd-cta-band__inner cd-reveal">
                <h2>Ready to start your journey?</h2>
                <p>We're always looking for talented individuals. Send us your CV today.</p>
                <button type="button" class="cp-hero__cta" data-career-apply data-position="" data-lock-position="0">Apply Now</button>
            </div>
        </section>
    </main>

    @foreach ($careers as $career)
        <template id="career-detail-{{ $career->id }}">
            @include('Visitor.career._detail_content', ['career' => $career])
        </template>
    @endforeach

    @include('Visitor.partials.offcanvas', [
        'id' => 'careerDetailOffcanvas',
        'titleId' => 'careerDetailTitle',
        'title' => 'Career Details',
        'bodyId' => 'careerDetailBody',
        'closeClass' => 'career-offcanvas-close',
        'panelModifier' => 'offcanvas__panel--wide',
    ])

    <div id="careerApplyOffcanvas" class="offcanvas" aria-hidden="true">
        <div class="offcanvas__backdrop" data-offcanvas-close tabindex="-1" aria-hidden="true"></div>
        <aside class="offcanvas__panel offcanvas__panel--narrow cp-page bl-page" role="dialog" aria-modal="true" aria-labelledby="careerApplyTitle">
            <header class="offcanvas__toolbar">
                <h2 id="careerApplyTitle" class="offcanvas__title">Apply for a position</h2>
                <button type="button" class="offcanvas__close career-apply-close" aria-label="Close">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </header>
            <div class="offcanvas__body offcanvas__body--form">
                <form action="{{ route('visitor.careerApply') }}" method="POST" enctype="multipart/form-data" class="cd-apply-form" id="careerApplyForm">
                    @csrf
                    <input type="hidden" name="_form" value="career">
                    <input type="hidden" name="position_locked" id="position_locked_input" value="{{ old('position_locked', '0') }}">

                    <div class="cd-apply-form__field">
                        <label for="career_fullname">Full name *</label>
                        <input type="text" id="career_fullname" name="fullname" value="{{ old('fullname') }}" class="cd-apply-form__input @error('fullname') is-invalid @enderror" required autocomplete="name">
                        @error('fullname')<span class="cd-apply-form__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="cd-apply-form__field">
                        <label for="career_email">Email *</label>
                        <input type="email" id="career_email" name="email" value="{{ old('email') }}" class="cd-apply-form__input @error('email') is-invalid @enderror" required autocomplete="email">
                        @error('email')<span class="cd-apply-form__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="cd-apply-form__field">
                        <label for="career_phone">Phone *</label>
                        <input type="tel" id="career_phone" name="phone" value="{{ old('phone') }}" class="cd-apply-form__input @error('phone') is-invalid @enderror" required autocomplete="tel">
                        @error('phone')<span class="cd-apply-form__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="cd-apply-form__field">
                        <label for="career_city">City *</label>
                        <input type="text" id="career_city" name="city" value="{{ old('city') }}" class="cd-apply-form__input @error('city') is-invalid @enderror" required autocomplete="address-level2">
                        @error('city')<span class="cd-apply-form__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="cd-apply-form__field">
                        <label for="career_position">Position *</label>
                        <input type="text" id="career_position" name="position" value="{{ old('position') }}" class="cd-apply-form__input @error('position') is-invalid @enderror" required placeholder="Role you are applying for">
                        @error('position')<span class="cd-apply-form__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="cd-apply-form__field">
                        <label for="career_cv">CV (PDF, DOC, DOCX) *</label>
                        <input type="file" id="career_cv" name="cv" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="cd-apply-form__file @error('cv') is-invalid @enderror">
                        @error('cv')<span class="cd-apply-form__error">{{ $message }}</span>@enderror
                    </div>
                    <div class="cd-apply-form__actions">
                        <button type="submit" class="bl-btn bl-btn--primary">Submit application</button>
                        <button type="button" class="bl-btn bl-btn--ghost career-apply-close">Cancel</button>
                    </div>
                </form>
            </div>
        </aside>
    </div>
    <div id="career-page-data" hidden
        data-reopen-apply="{{ ($errors->any() && old('_form') === 'career') ? '1' : '0' }}"
        data-position-locked="{{ old('position_locked', '0') }}"></div>
@endsection

@push('scripts')
    <script src="{{ asset('visitor/js/career.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/career.js') }}" defer></script>
@endpush
