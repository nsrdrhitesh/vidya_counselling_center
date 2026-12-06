@props(['post', 'featured' => false])
<article {{ $attributes->class(['article-card', 'featured' => $featured]) }}>
    @if($post->media)
        <div class="blog-card-media">
            <img class="card-image" src="{{ $post->media->url }}" srcset="{{ $post->media->srcset }}"
                 sizes="{{ $featured ? '(max-width: 600px) 92vw, 54vw' : '(max-width: 600px) 92vw, 32vw' }}"
                 alt="{{ $post->media->alt }}" width="{{ $post->media->width }}" height="{{ $post->media->height }}"
                 @if($featured) fetchpriority="high" @else loading="lazy" @endif>
        </div>
    @endif
    <div class="article-card-content">
        @if($post->category)
            <a class="category-label" href="{{ route('blog.archive',['category',$post->category->slug]) }}">{{ $post->category->name }}</a>
        @endif
        <h2><a href="{{ $post->public_url }}">{{ $post->title }}</a></h2>
        <p>{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body_html ?? ''),150) }}</p>
        <small>{{ $post->author->name }} · <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->timezone('Asia/Kolkata')->format('d M Y') }}</time> · {{ $post->reading_minutes }} min read</small>
        <a class="read-link" href="{{ $post->public_url }}" aria-label="Read {{ $post->title }}">Read article</a>
    </div>
</article>
