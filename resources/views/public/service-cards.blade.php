@if($services->isEmpty())
    <p>Contact the centre to discuss the support you’re looking for.</p>
@else
    @php
        $rows = $services->split((int) ceil($services->count() / 4));
        $showImageSlot = $services->contains(fn ($service) => $service->media !== null);
    @endphp
    <div class="service-cards" @if($services->count() % 2) data-odd @endif>
        @foreach($rows as $row)
            <div class="service-card-row" data-columns="{{ $row->count() }}">
                @foreach($row as $item)
                    <article @class(['service-card', 'service-card-last' => $loop->last && $loop->parent->last])>
                        @if($item->media)
                            <x-service-visual :image="$item->media" />
                        @elseif($showImageSlot)
                            <div class="service-visual" aria-hidden="true"></div>
                        @endif
                        <div class="service-card-copy">
                            <h3>{{ $item->name }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($item->summary ?? '', 280, '…', true) }}</p>
                            <a class="text-link" href="{{ $item->public_url }}" aria-label="Explore service: {{ $item->name }}">Explore service</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endforeach
    </div>
@endif
