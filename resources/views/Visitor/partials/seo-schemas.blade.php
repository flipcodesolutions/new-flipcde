@foreach ($schemas as $schema)
    <script type="application/ld+json">{!! \App\Helpers\SeoPresenter::encodeJson($schema) !!}</script>
@endforeach
