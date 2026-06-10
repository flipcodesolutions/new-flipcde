<div>
    <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $project->title }}</h3>
    <p class="text-sm text-gray-500 mb-5">Platform: {{ $project->platformLabel() }}</p>

    @if (!empty($project->detail))
        <div class="mb-5">
            <h4 class="text-lg font-semibold text-primary mb-2">Web Detail</h4>
            <div class="prose max-w-none text-gray-700">{!! $project->detail !!}</div>
        </div>
    @endif

    @if (!empty($project->detail_mobile))
        <div class="mb-5">
            <h4 class="text-lg font-semibold text-primary mb-2">Mobile Detail</h4>
            <div class="prose max-w-none text-gray-700">{!! $project->detail_mobile !!}</div>
        </div>
    @endif

    @if (!empty($project->detail_seo))
        <div class="mb-5">
            <h4 class="text-lg font-semibold text-primary mb-2">SEO Detail</h4>
            <div class="prose max-w-none text-gray-700">{!! $project->detail_seo !!}</div>
        </div>
    @endif

    @if (!empty($project->detail_social_media))
        <div>
            <h4 class="text-lg font-semibold text-primary mb-2">Social Media Detail</h4>
            <div class="prose max-w-none text-gray-700">{!! $project->detail_social_media !!}</div>
        </div>
    @endif
</div>
