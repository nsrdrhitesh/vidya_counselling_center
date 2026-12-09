<section id="social-initiatives" class="section container initiatives" data-initiative-slider aria-label="Social initiatives" aria-roledescription="carousel">
    <div class="initiative-stage">
        @foreach($initiatives as $initiative)
            <article class="initiative-slide" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ count($initiatives) }}" @unless($loop->first) hidden inert @endunless>
                <x-service-visual :image="$initiative->media" :priority="$loop->first" />
                <div class="initiative-slide-copy">
                    <h2>{{ $initiative->title }}</h2>
                    <p>{{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($initiative->short_description), 220, '…', true) }}</p>
                    @if($initiative->hasDetails())
                        <a class="btn btn-light" href="{{ $initiative->public_url }}" aria-label="Explore more about {{ $initiative->title }}">Explore More</a>
                    @endif
                </div>
            </article>
        @endforeach
        @if(count($initiatives) > 1)
            <div class="initiative-controls" hidden>
                <button class="btn btn-light" type="button" data-initiative-back aria-label="Previous initiative">‹</button>
                <button class="btn btn-light" type="button" data-initiative-next aria-label="Next initiative">›</button>
                <button class="btn btn-light" type="button" data-initiative-pause>Pause</button>
                <span data-initiative-position aria-live="off">1 / {{ count($initiatives) }}</span>
            </div>
        @endif
    </div>
</section>
@if(count($initiatives) > 1)
    @push('head')
        <script defer src="{{ asset('js/initiatives.js') }}?v=20261209b"></script>
    @endpush
@endif
