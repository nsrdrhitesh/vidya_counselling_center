@extends('layouts.admin')
@section('title', $initiative->exists ? 'Edit social initiative' : 'Add social initiative')
@include('centre.editor-assets')
@section('content')
<form method="post" action="{{ $initiative->exists ? route('initiatives-admin.update', $initiative) : route('initiatives-admin.store') }}" class="card" data-dirty>
    @csrf
    @if($initiative->exists) @method('PUT') @endif
    <x-centre-field name="title" label="Title" :value="$initiative->title" required />
    <x-centre-field name="slug" label="Slug" :value="$initiative->slug" hint="Leave blank on creation to generate the URL from the title." />
    @if($initiative->media?->isAvailable())
        <p><img src="{{ $initiative->media->url }}" alt="{{ $initiative->media->alt }}" width="220"></p>
    @endif
    @include('centre.media-picker', ['mediaLabel' => 'Initiative image', 'mediaValue' => $initiative->media_id])
    <x-centre-field name="short_description" label="Short description" type="textarea" :value="$initiative->short_description" hint="Maximum 500 words. The homepage shows a short preview." required />
    <x-centre-field name="detailed_content" label="Detailed content" type="textarea" :value="$initiative->detailed_content" hint="Optional. Published initiatives with detailed content get an Explore More link and a public detail page." />
    <x-centre-field name="manual_schema" label="Structured Data / Schema Markup (JSON-LD)" type="textarea" :value="$initiative->manual_schema" hint="Optional. Use a JSON-LD object with the https://schema.org context, without script tags." />
    <x-centre-field name="display_order" label="Display order" type="number" :value="$initiative->display_order ?? 0" />
    <input type="hidden" name="is_published" value="0">
    <p><label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $initiative->is_published))> Publish initiative</label></p>
    <button class="button primary">Save initiative</button>
</form>
@if($initiative->exists)
    <form method="post" action="{{ route('initiatives-admin.destroy', $initiative) }}" class="card" data-confirm="Remove this initiative from the website?">
        @csrf @method('DELETE')
        <button class="button danger">Delete initiative</button>
    </form>
@endif
@endsection
