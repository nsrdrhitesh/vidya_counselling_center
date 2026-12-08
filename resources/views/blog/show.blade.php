@extends('layouts.blog')
@section('language',$post->language)
@section('title',$post->seo_title ?: $post->title)
@section('description',$post->description)
@section('canonical',$post->canonical)
@section('robots',$preview?'noindex,nofollow,noarchive':(($post->noindex?'noindex':'index').','.($post->nofollow?'nofollow':'follow')))
@section('ogtype','article')
@section('ogtitle',$post->og_title ?: $post->title)
@section('ogdescription',$post->og_description ?: $post->description)
@section('ogimage',$post->og_image ?: ($post->media?->url ?: asset('images/vidya-logo.png')))
@push('head')@if($schema)<script type="application/ld+json">{!! $schema !!}</script>@endif @endpush
@section('content')
@if($preview)<div class="preview-banner">Private staff preview · not indexed · marketing scripts disabled. <a href="{{ route('blogs.edit',$post) }}">Return to editor</a></div>@endif
<article class="public-article"><x-public-breadcrumb :items="['Home' => route('home'), 'Blog' => route('blog.index')]" :current="$post->title" /><header class="article-header">@if($post->category)<a class="category-label" href="{{ route('blog.archive',['category',$post->category->slug]) }}">{{ $post->category->name }}</a>@endif<h1>{{ $post->title ?: 'Untitled draft' }}</h1><p class="article-excerpt">{{ $post->excerpt }}</p><div class="byline"><span class="author-initial">{{ mb_substr($post->author->name,0,1) }}</span><div><strong>{{ $post->author->name }}</strong><small>@if($post->published_at)Published {{ $post->published_at->timezone('Asia/Kolkata')->format('d M Y') }}@else Draft @endif @if($post->content_updated_at && $post->published_at && $post->content_updated_at->gt($post->published_at)) · Updated {{ $post->content_updated_at->timezone('Asia/Kolkata')->format('d M Y') }}@endif · {{ $post->reading_minutes }} min read</small></div></div></header>
@if($post->media)<figure class="article-feature"><img src="{{ $post->media->url }}" srcset="{{ $post->media->srcset }}" sizes="(max-width: 600px) 100vw, 1100px" alt="{{ $post->media->alt }}" width="{{ $post->media->width }}" height="{{ $post->media->height }}" fetchpriority="high">@if($post->media->caption||$post->media->credit)<figcaption>{{ $post->media->caption }} {{ $post->media->credit }}</figcaption>@endif</figure>@endif
<div class="reading-layout">@if(count($toc)>0)<aside class="toc"><strong>In this article</strong><nav aria-label="Article contents">@foreach($toc as $heading)<a href="#{{ $heading['id'] }}">{{ $heading['text'] }}</a>@endforeach</nav></aside>@endif<div class="reading-column"><x-article-content :html="$post->body_html" />@if($post->sources)<section class="article-sources"><h2>References & sources</h2><ul>@foreach(preg_split('/\R/u',$post->sources) as $source)@if(trim($source))<li>@if(filter_var(trim($source),FILTER_VALIDATE_URL)&&in_array(parse_url(trim($source),PHP_URL_SCHEME),['https','http']))<a href="{{ trim($source) }}" rel="noopener noreferrer nofollow">{{ trim($source) }}</a>@else{{ $source }}@endif</li>@endif @endforeach</ul></section>@endif
@if($post->reviewer_name && $post->reviewed_at)<p class="review-note">Reviewed by {{ $post->reviewer_name }}@if($post->reviewer_credentials), {{ $post->reviewer_credentials }}@endif · {{ $post->reviewed_at->timezone('Asia/Kolkata')->format('d M Y') }}</p>@endif
<div class="article-tags">@foreach($post->tags as $tag)<a href="{{ route('blog.archive',['tag',$tag->slug]) }}">{{ $tag->name }}</a>@endforeach</div><section class="author-card"><p class="eyebrow">ABOUT THE AUTHOR</p><h2>{{ $post->author->name }}</h2>@if($post->author->credentials)<p>{{ $post->author->credentials }}</p>@endif @if($post->author->bio)<p>{{ $post->author->bio }}</p>@endif</section><aside class="article-service-link" aria-label="Counseling and assessment services">
    @forelse($relatedServices as $relatedService)
        <p><a class="text-link" href="{{ $relatedService->public_url }}">{{ $relatedService->name }}</a></p>
    @empty
        <p><a class="text-link" href="{{ route('services') }}">Explore counseling and assessment services</a></p>
    @endforelse
</aside><div class="share-links">
    <strong>Share this article</strong>
    <x-contact-icon-link icon="facebook" :href="'https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($post->public_url)" label="Share on Facebook" rel="noopener noreferrer" target="_blank" />
    <x-contact-icon-link icon="linkedin" :href="'https://www.linkedin.com/sharing/share-offsite/?url='.rawurlencode($post->public_url)" label="Share on LinkedIn" rel="noopener noreferrer" target="_blank" />
    <x-contact-icon-link icon="email" :href="'mailto:?subject='.rawurlencode($post->title).'&body='.rawurlencode($post->public_url)" label="Share by email" />
</div>
@if($comments !== null)
<section id="comments" class="public-comments" aria-labelledby="comments-heading">
    <h2 id="comments-heading">A Space for Conversation</h2>
    @if(session('comment_success'))
        <p class="notice success" role="status">{{ session('comment_success') }}</p>
    @endif
    <x-feedback />
    @forelse($comments as $comment)
        <article>
            <strong>{{ $comment->name }}</strong>
            <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->timezone('Asia/Kolkata')->format('d M Y') }}</time>
            <p>{{ $comment->body }}</p>
        </article>
    @empty
        <p>No approved comments yet.</p>
    @endforelse
    {{ $comments->links() }}
    @unless($preview)
        <form method="post" action="{{ route('blog.comment', $post->slug) }}">
            @csrf
            <h3>Leave a comment</h3>
            <p class="comment-notice">Please do not post sensitive personal or clinical details. Comments are reviewed before appearing. Your email stays private.</p>
            <div class="field-grid">
                <label>Your name<input name="name" required maxlength="100" autocomplete="name" value="{{ old('name') }}" @error('name') aria-invalid="true" @enderror></label>
                <label>Email (not published)<input name="email" type="email" required maxlength="254" autocomplete="email" @error('email') aria-invalid="true" @enderror></label>
            </div>
            <label>Comment<textarea name="body" required minlength="5" maxlength="3000" rows="5" @error('body') aria-invalid="true" @enderror>{{ old('body') }}</textarea></label>
            <div class="honeypot" aria-hidden="true"><label>Leave this empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
            <button class="button" type="submit">Submit Comment</button>
        </form>
    @endunless
</section>
@endif
</div></div></article>
@if($related->isNotEmpty())<section class="related"><p class="eyebrow">CONTINUE EXPLORING</p><h2>A little more to reflect on.</h2><div class="related-grid">@foreach($related as $p)<a href="{{ $p->public_url }}"><h3>{{ $p->title }}</h3><p>{{ $p->author->name }} · {{ $p->published_at->timezone('Asia/Kolkata')->format('d M Y') }}</p><span>Read article ↗</span></a>@endforeach</div></section>@endif
@endsection
