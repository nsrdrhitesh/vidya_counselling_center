
@extends('layouts.public')
@section('title',$service->seo_title?:$service->name)
@section('description',$service->seo_description?:$service->summary)
@section('canonical',$service->canonical)
@section('robots',$service->noindex?'noindex,follow':'index,follow')
@section('ogtitle',$service->og_title?:$service->name)
@section('ogdescription',$service->og_description?:$service->summary)
@section('ogimage',$service->og_image?:($service->media?->url?:asset('images/vidya-logo.png')))
@push('head')<script type="application/ld+json">{!! app(\App\Services\CentreSchema::class)->encode($schema['data']) !!}</script>
@endpush
@section('content')
<section class="service-stage">
    <div class="container">
        <x-public-breadcrumb :items="['Home' => route('home'), 'Services' => route('services')]" :current="$service->name" />
        <div @class(['service-hero', 'is-text-only' => !$service->media])>
            <div class="service-hero-copy">
                <p class="eyebrow"><a href="{{ route('services') }}">Counseling &amp; assessment services</a></p>
                <h1>{{ $service->name }}</h1>
                <p>{{ $service->summary }}</p>
            </div>
            @if($service->media)
                <x-service-visual :image="$service->media" :priority="true" />
            @endif
        </div>
    </div>
</section>
<section class="section container service-reading">
    <div class="prose">
        <x-article-content :html="$service->body_html" />
@foreach(['audience'=>'Who this is for','concerns'=>'What we can explore','expect'=>'What to expect','modes'=>'Ways to connect'] as $kind=>$heading)
@if($service->facts($kind)->isNotEmpty())<h2>{{ $heading }}</h2><ul>
@foreach($service->facts($kind) as $fact)<li>
@if($fact->heading)<strong>{{ $fact->heading }}</strong> 
@endif{{ $fact->content }}</li>
@endforeach</ul>
@endif 
@endforeach
    </div>
</section>
<section class="section container"><div class="section-heading"><p class="eyebrow">EXPLORE FURTHER</p><h2>Other ways we can support you.</h2></div>
@include('public.service-cards',['services'=>$services->where('id','!=',$service->id)])</section>
@endsection

@section('main-end')
<section class="container service-cta" aria-labelledby="service-cta-title">
    <div>
        <p class="eyebrow">YOUR NEXT STEP</p>
        <h2 id="service-cta-title">Start with a conversation.</h2>
        <p>Ask about suitability and availability.</p>
        <p>An inquiry does not confirm an appointment.</p>
        @if($service->offer_verified && ($service->fees || $service->duration))
            <dl>
                @if($service->duration)<dt>Session duration</dt><dd>{{ $service->duration }}</dd>@endif
                @if($service->fees)<dt>Fees</dt><dd>{{ $service->fees }}</dd>@endif
            </dl>
        @endif
    </div>
    <x-consultation-link :service="$service->id" :label="$service->cta_label ?: 'Request a Consultation'" />
</section>
@endsection
