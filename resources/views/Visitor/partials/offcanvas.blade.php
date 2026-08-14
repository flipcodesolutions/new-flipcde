<div id="{{ $id }}" class="offcanvas" aria-hidden="true">
    <div class="offcanvas__backdrop" data-offcanvas-close tabindex="-1" aria-hidden="true"></div>
    <aside class="offcanvas__panel cp-page bl-page {{ $panelModifier ?? '' }}" role="dialog" aria-modal="true" aria-labelledby="{{ $titleId }}">
        <header class="offcanvas__toolbar">
            <h2 id="{{ $titleId }}" class="offcanvas__title">{{ $title }}</h2>
            <button type="button" class="offcanvas__close {{ $closeClass }}" aria-label="Close">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </header>
        <div class="offcanvas__body" id="{{ $bodyId }}"></div>
    </aside>
</div>
