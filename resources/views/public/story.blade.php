
@extends('layouts.public')
@section('title','Our Story')
@section('content')
<section class="page-intro container">
    <p class="eyebrow">Our story</p><h1>A purpose rooted in understanding.</h1>
    <p>{{ $website['founder_intro'] }}</p>
</section>
<section class="section container detail-grid founder-story">
    <article class="prose">
        <p class="eyebrow">Founder</p><h2>{{ $website['founder_name'] }}</h2>
        <x-article-content :html="$website['story_html']" />
    </article>
    <aside>
        @if($portrait)
            <figure class="founder-visual">
                <img src="{{ $portrait->url }}" srcset="{{ $portrait->srcset }}" sizes="(max-width: 600px) 90vw, 36vw"
                     alt="{{ $portrait->alt }}" width="{{ $portrait->width }}" height="{{ $portrait->height }}" loading="lazy">
                <figcaption>{{ $website['founder_name'] }}</figcaption>
            </figure>
        @endif
        <section class="info-card" aria-labelledby="story-timeline-heading">
            <h2 id="story-timeline-heading">Vidya through the years</h2>
            <ol class="story-timeline">
                <li><strong>Before 2011</strong><br>Trupti’s work with NGOs shaped her approach to listening and support.</li>
                <li><strong>2011</strong><br>She founded the centre and named it in gratitude to her mother, Vidya.</li>
                <li><strong>Today</strong><br>The centre offers counseling and assessment in Dombivli.</li>
            </ol>
        </section>
    </aside>
</section>
@endsection
