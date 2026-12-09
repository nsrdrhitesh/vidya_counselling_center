@php
    $recordId = match (request()->route()?->getName()) {
        'service' => isset($service) ? $service->id : null,
        'blog.show' => $post->id ?? null,
        'initiative' => $initiative->id ?? null,
        default => null,
    };
    $integrations = app(\App\Services\WebsiteIntegrations::class)->forPage(request()->route()?->getName(), $recordId);
@endphp
<!doctype html><html lang="@yield('language','en')"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title','A space to be heard') · Vidya Counseling Centre</title><meta name="description" content="@yield('description',$website['default_description']??'A space to be heard, understood and supported.')"><meta name="robots" content="@yield('robots','index,follow')"><link rel="canonical" href="@yield('canonical',url()->current())"><meta property="og:type" content="@yield('ogtype','website')"><meta property="og:title" content="@yield('ogtitle','Vidya Counseling Centre')"><meta property="og:description" content="@yield('ogdescription',$website['default_description']??'A space to be heard.')"><meta property="og:url" content="@yield('canonical',url()->current())"><meta property="og:image" content="@yield('ogimage',$socialImage?->url??($brandLogo?->url??asset('images/vidya-logo.png')))"><meta name="twitter:card" content="summary_large_image"><link rel="icon" href="{{ ($brandLogo?->url??asset('images/vidya-logo.png')) }}"><link rel="stylesheet" href="{{ asset('css/blog.css') }}?v=20261208"><link rel="stylesheet" href="{{ asset('css/public.css') }}?v=20261208"><link rel="stylesheet" href="{{ asset('css/public-refresh.css') }}?v=20261209c"><script defer src="{{ asset('js/public.js') }}?v=20261206"></script>@stack('head')<script type="application/ld+json">{!! app(\App\Services\CentreSchema::class)->encode(app(\App\Services\CentreSchema::class)->organization()) !!}</script>@include('public.integration-tags', ['placement' => 'head'])</head>
<body class="centre-public">@include('public.integration-tags', ['placement' => 'body_start'])
<a class="skip" href="#main">Skip to content</a>
@php($navigationServices = $services ?? \App\Models\Service::eligible()->orderBy('display_order')->get(['id', 'name', 'slug']))
@include('public.header')
<main id="main" tabindex="-1">
    @if(session('success'))
        <div class="notice container" role="status">{{ session('success') }}</div>
    @endif
    @yield('content')
    @include('public.faqs')
    @yield('main-end')
</main>
@include('public.footer')
@include('public.integration-tags', ['placement' => 'footer'])
@if(($website['whatsapp_verified']??'0')==='1' && !empty($website['whatsapp']))
    <div class="contact-shortcuts"><x-whatsapp-link :number="$website['whatsapp']" class="whatsapp-shortcut" /></div>
@endif
<script defer src="{{ asset('js/blog.js') }}"></script>@include('public.integration-tags', ['placement' => 'body_end'])</body></html>
