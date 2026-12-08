<section class="section container initiatives" data-initiative-slider aria-labelledby="initiatives-heading">
    <div class="section-heading split">
        <div>
            <h2 id="initiatives-heading">Our Social Initiatives</h2>
            <p>Explore our community activities and outreach programmes.</p>
        </div>
        <div class="initiative-controls" hidden>
            <button class="btn btn-light" type="button" data-initiative-back>Previous</button>
            <button class="btn btn-light" type="button" data-initiative-next>Next</button>
            <button class="btn btn-light" type="button" data-initiative-pause hidden>Pause motion</button>
        </div>
    </div>
    <div class="initiative-viewport" tabindex="0" aria-label="Social initiative cards">
        <div class="initiative-track">
            <ul class="initiative-list">
                @foreach($initiatives as $initiative)
                    <li class="initiative-card">
                        <x-service-visual :image="$initiative->media" />
                        <div class="initiative-card-copy">
                            <h3 title="{{ $initiative->title }}">{{ $initiative->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($initiative->short_description), 220, '…', true) }}</p>
                            @if($initiative->hasDetails())
                                <a class="text-link" href="{{ $initiative->public_url }}" aria-label="Explore more about {{ $initiative->title }}">Explore More</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
@push('head')
    <script defer src="{{ asset('js/initiatives.js') }}?v=20261209"></script>
@endpush
