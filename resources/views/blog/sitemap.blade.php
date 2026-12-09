{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ url('/') }}</loc></url>
    <url><loc>{{ url('/blog') }}</loc></url>
    @foreach(['our-story','services','reviews','contact','client-stories','privacy'] as $path)
        <url><loc>{{ url('/'.$path) }}</loc></url>
    @endforeach
    @foreach(\App\Models\Service::eligible()->where('noindex',false)->get() as $service)
        @if($service->canonical === $service->public_url)
            <url><loc>{{ $service->public_url }}</loc><lastmod>{{ $service->updated_at->toIso8601String() }}</lastmod></url>
        @endif
    @endforeach
    @foreach($posts as $post)
        <url><loc>{{ $post->public_url }}</loc>@if($post->content_updated_at)<lastmod>{{ $post->content_updated_at->toIso8601String() }}</lastmod>@endif</url>
    @endforeach
    @foreach($initiatives as $initiative)
        <url><loc>{{ $initiative->public_url }}</loc><lastmod>{{ $initiative->updated_at->toIso8601String() }}</lastmod></url>
    @endforeach
</urlset>
