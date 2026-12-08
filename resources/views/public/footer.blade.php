<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-identity">
            <a class="centre-brand" href="{{ route('home') }}">
                <img src="{{ $brandLogo?->url ?? asset('images/vidya-logo.png') }}" alt="" width="52" height="52" loading="lazy">
                <span>Vidya<small>COUNSELING CENTRE</small></span>
            </a>
            <p>A space to be heard, understood and supported.</p>
            <small>Established in 2011</small>
        </div>
        <nav aria-label="Explore Vidya">
            <h2>Explore</h2>
            @foreach(['our-story'=>'Our Story','blog.index'=>'Blog','client-stories'=>'Client Stories','reviews'=>'Reviews','privacy'=>'Privacy Policy'] as $name=>$label)
                <a href="{{ route($name) }}">{{ $label }}</a>
            @endforeach
        </nav>
        <nav aria-label="Services">
            <h2><a href="{{ route('services') }}">Services</a></h2>
            @foreach($navigationServices as $item)
                <a href="{{ $item->public_url }}">{{ $item->name }}</a>
            @endforeach
        </nav>
        <div class="footer-contact">
            <h2><a href="{{ route('contact') }}">Get in touch</a></h2>
            @if(($website['contact_verified']??'0')==='1')
                <a href="tel:{{ $website['phone'] }}">{{ $website['phone'] }}</a>
                <x-contact-icon-link icon="email" :href="'mailto:'.$website['email']" :label="'Email '.$website['email']" />
                <address>
                    @if(!empty($website['map_url']))
                        <a href="{{ $website['map_url'] }}" target="_blank" rel="noopener noreferrer">{{ $website['address'] }}</a>
                    @else
                        {{ $website['address'] }}
                    @endif
                </address>
            @endif
            @if(!empty($website['opening_hours']))<p>{{ $website['opening_hours'] }}</p>@endif
            <div class="footer-social">
                @foreach(['instagram'=>'Instagram','facebook'=>'Facebook'] as $key=>$label)
                    @if(\App\Services\WebsiteSettings::isSocialUrl($key, $website[$key] ?? ''))
                        <x-contact-icon-link :icon="$key" :href="$website[$key]" :label="$label" target="_blank" rel="noopener noreferrer" />
                    @endif
                @endforeach
                @if(($website['whatsapp_verified']??'0')==='1' && !empty($website['whatsapp']))
                    <x-whatsapp-link :number="$website['whatsapp']" />
                @endif
            </div>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>© {{ now()->year }}. All Rights Reserved by Vidya Counseling Center</p>
        <p>Design, Development &amp; Maintained by <a href="https://hiteshahire.in" target="_blank" rel="noopener noreferrer">Hitesh Ahire</a></p>
    </div>
</footer>
