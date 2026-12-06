@props(['image', 'priority' => false])
<div class="service-visual">
    <img src="{{ $image->url }}" srcset="{{ $image->srcset }}"
         sizes="{{ $priority ? '(max-width: 760px) 92vw, 48vw' : '(max-width: 600px) 90vw, (max-width: 900px) 44vw, 23vw' }}"
         alt="{{ $image->alt }}" width="{{ $image->width }}" height="{{ $image->height }}"
         @if($priority) fetchpriority="high" @else loading="lazy" @endif>
</div>
