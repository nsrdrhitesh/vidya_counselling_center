
@extends('layouts.public')
@section('title','A space to be heard')
@section('content')
<section class="home-stage">
    <div class="hero container">
        <div class="hero-copy">
            <p class="eyebrow">Counseling, with care</p>
            <h1>{{ $website['hero_title'] }}</h1>
            <p class="hero-description">{{ $website['hero_description'] }}</p>
            <div class="hero-actions">
                <a class="btn" href="{{ route('services') }}">Explore our services</a>
                <a class="text-link" href="{{ route('our-story') }}">Visit our story</a>
            </div>
            <p class="hero-note">Supporting meaningful change since 2011.</p>
        </div>
        @if($heroImage)
            <x-service-visual :image="$heroImage" :priority="true" />
        @elseif($services->isNotEmpty())
            @include('public.hero-directory')
        @endif
    </div>
</section>
<section class="section container"><div class="section-heading split"><div><p class="eyebrow">HOW WE CAN HELP</p><h2>Support for where<br>you are right now.</h2></div><p>Life rarely follows a straight line. Explore a space for understanding, connection and thoughtful choices.</p></div>
@include('public.service-cards')</section>
<section class="story-band">
    <div class="container story-grid">
        @if($founderImage)
            <figure class="home-founder">
                <img src="{{ $founderImage->url }}" srcset="{{ $founderImage->srcset }}" sizes="(max-width: 600px) 90vw, 36vw"
                     alt="{{ $founderImage->alt }}" width="{{ $founderImage->width }}" height="{{ $founderImage->height }}" loading="lazy">
                <figcaption>{{ $website['founder_name'] }}</figcaption>
            </figure>
        @else
            <div class="story-mark"><span>2011</span><p>Vidya was founded in Dombivli.</p></div>
        @endif
        <div>
            <p class="eyebrow">The heart behind Vidya</p>
            <h2>Built on a belief that being heard matters.</h2>
            <p>{{ $website['founder_intro'] }}</p>
            <a class="text-link" href="{{ route('our-story') }}">Meet {{ $website['founder_name'] }}</a>
        </div>
    </div>
</section>
@if($stories->isNotEmpty()||$reviews->isNotEmpty())<section class="section container"><div class="section-heading"><p class="eyebrow">IN THEIR WORDS</p><h2>Stories shared with care.</h2><p>Personal experiences, shared with permission. Individual experiences vary.</p></div><div class="cards">
@foreach($stories as $story)
@include('public.story-card')
@endforeach 
@foreach($reviews as $review)
@include('public.review-card')
@endforeach</div></section>
@endif
@if($posts->isNotEmpty())<section class="section container"><div class="section-heading split"><div><p class="eyebrow">THOUGHTS TO TAKE WITH YOU</p><h2>A moment of perspective.</h2></div><a class="text-link" href="{{ route('blog.index') }}">Visit the journal</a></div><div class="cards">
@foreach($posts as $post)<article class="journal-card">
@if($post->media)<a href="{{ $post->public_url }}"><img loading="lazy" src="{{ $post->media->url }}" alt="{{ $post->media->alt }}"></a>
@endif<small>{{ $post->published_at->format('d M Y') }}</small><h3><a href="{{ $post->public_url }}">{{ $post->title }}</a></h3><p>{{ $post->description }}</p></article>
@endforeach</div></section>
@endif
@endsection

@if($heroImage && $services->isNotEmpty())
    @section('main-end')
        <div class="container hero-directory-bottom">
            @include('public.hero-directory')
        </div>
    @endsection
@endif