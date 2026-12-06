@extends('layouts.blog')
@section('title',$taxonomy?($taxonomy->seo_title?:$taxonomy->name):'Stories & perspectives')
@section('description',$taxonomy?($taxonomy->seo_description?:$taxonomy->description?:'Articles from Vidya Counseling Centre.'):'A little space to reflect. Thoughtful stories and perspectives from Vidya Counseling Centre.')
@section('canonical',$taxonomy?route('blog.archive',[$kind,$taxonomy->slug]):url('/blog'))
@section('robots',request()->query()||($taxonomy&&$posts->total()<3)?'noindex,follow':'index,follow')
@section('content')
<section class="blog-intro">
    <x-public-breadcrumb :items="array_filter(['Home' => route('home'), 'Blog' => $taxonomy ? route('blog.index') : null])" :current="$taxonomy?->name ?? 'Blog'" />
    <p class="eyebrow">The Vidya journal</p>
    <h1>{{ $taxonomy?->name ?: 'Stories & perspectives.' }}</h1>
    <p>{{ $taxonomy?->description ?: 'Thoughtful reading for the questions, choices and moments that make us human.' }}</p>
    <form class="blog-search" method="get">
        <label class="sr-only" for="search">Search articles</label>
        <input id="search" name="q" value="{{ request('q') }}" placeholder="Search articles" maxlength="100">
        <button type="submit" class="button">Search</button>
        @if(request('q'))<a href="{{ url()->current() }}">Clear search</a>@endif
    </form>
    @if($categories->isNotEmpty())
        <nav class="article-tags" aria-label="Browse by category">
            @foreach($categories as $category)
                <a href="{{ route('blog.archive',['category',$category->slug]) }}" @if($taxonomy?->is($category)) aria-current="page" @endif>{{ $category->name }}</a>
            @endforeach
        </nav>
    @endif
</section>
<section class="blog-list" aria-label="Articles">
    <p class="listing-context">{{ $posts->total() }} {{ $posts->total() === 1 ? 'article' : 'articles' }}@if(request('q')) matching “{{ request('q') }}”@endif</p>
    <div class="article-grid">
        @forelse($posts as $post)
            <x-blog-card :post="$post" :featured="$loop->first && $posts->onFirstPage() && !$taxonomy && !request('q')" />
        @empty
            <div class="public-empty">
                <h2>{{ request('q') ? 'No matching articles' : 'No articles have been published yet' }}</h2>
                @if(request('q'))<a class="btn" href="{{ url()->current() }}">Clear search</a>@endif
            </div>
        @endforelse
    </div>
    {{ $posts->links() }}
</section>
@endsection
