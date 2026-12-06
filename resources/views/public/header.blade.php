<header class="site-header">
    <a class="centre-brand" href="{{ route('home') }}">
        <img src="{{ $brandLogo?->url ?? asset('images/vidya-logo.png') }}" alt="" width="52" height="52">
        <span>Vidya<small>COUNSELING CENTRE</small></span>
    </a>
    <button class="nav-toggle" aria-label="Toggle navigation" aria-controls="public-nav" aria-expanded="false" type="button"><x-icon name="menu" /></button>
    <nav id="public-nav" aria-label="Main navigation">
        <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
        <a href="{{ route('our-story') }}" @if(request()->routeIs('our-story')) aria-current="page" @endif>Our Story</a>
        <details class="service-menu">
            <summary @if(request()->routeIs('services','service')) class="section-current" @endif>Services</summary>
            <div class="service-menu-panel">
                <a href="{{ route('services') }}" @if(request()->routeIs('services')) aria-current="page" @endif>All services</a>
                @foreach($navigationServices as $item)
                    <a href="{{ $item->public_url }}" @if(request()->routeIs('service') && request()->route('slug') === $item->slug) aria-current="page" @endif>{{ $item->name }}</a>
                @endforeach
            </div>
        </details>
        <a href="{{ route('blog.index') }}" @if(request()->routeIs('blog.index')) aria-current="page" @elseif(request()->routeIs('blog.*')) class="section-current" @endif>Blog</a>
        <a href="{{ route('reviews') }}" @if(request()->routeIs('reviews')) aria-current="page" @endif>Reviews</a>
        <x-consultation-link class="btn-small" />
    </nav>
</header>
