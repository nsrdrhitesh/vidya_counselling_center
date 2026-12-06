
@php
    $mediaName = $mediaName ?? 'media_id';
@endphp
@if($mediaName === 'hero_media_id')
    @php
        $media = $media->filter(fn($item) => $item->isAvailable());
        $selected = $media->first(fn($item) => (string) $item->id === (string) old($mediaName, $mediaValue));
        $previews = $media->mapWithKeys(fn($item) => [$item->id => ['url' => $item->url, 'alt' => $item->alt]]);
    @endphp
    <figure class="hero-media-preview" data-media-preview="{{ $previews->toJson() }}" @unless($selected) hidden @endunless>
        <img @if($selected) src="{{ $selected->url }}" alt="{{ $selected->alt }}" @else alt="" @endif>
        <figcaption>Selected hero person image</figcaption>
    </figure>
@endif
<x-centre-field :name="$mediaName" :label="$mediaLabel??'Image'" type="select" :value="$mediaValue??''" :options="[''=>'No image']+$media->mapWithKeys(fn($m)=>[$m->id=>$m->alt.' (#'.$m->id.')'])->all()" hint="Only approved, appropriately consented images. Alternative text is required on upload."/>
<div class="centre-media-upload" data-media-upload data-target="{{ $mediaName }}"><label>Upload image<input type="file" accept="image/jpeg,image/png,image/webp"></label><label>Alternative text<input data-media-alt maxlength="255" placeholder="Describe the image meaningfully"></label><button class="button" type="button">Upload and select</button><p class="hint" role="status">JPEG, PNG or WebP; maximum 5 MB and 12 megapixels. Images are re-encoded and metadata removed.</p></div>
