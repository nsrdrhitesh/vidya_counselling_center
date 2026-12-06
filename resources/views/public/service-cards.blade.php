<div class="cards service-cards">
    @forelse($services as $s)
        <article class="service-card">
            @if($s->media)
                <x-service-visual :image="$s->media" />
            @endif
            <div class="service-card-copy">
                <h3><a href="{{ $s->public_url }}">{{ $s->name }}</a></h3>
                <p>{{ $s->summary }}</p>
                <span class="text-link" aria-hidden="true">Explore service</span>
            </div>
        </article>
    @empty
        <p>Contact the centre to discuss the support you’re looking for.</p>
    @endforelse
</div>
