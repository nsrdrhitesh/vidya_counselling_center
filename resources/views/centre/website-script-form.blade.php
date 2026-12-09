@extends('layouts.admin')
@section('title', $item->exists ? 'Edit website script' : 'Add website script')
@section('actions')
<a class="button" href="{{ route('website-scripts.index') }}">All scripts</a>
@endsection
@section('content')
<form class="card" method="post" action="{{ $item->exists ? route('website-scripts.update', $item) : route('website-scripts.store') }}" data-dirty>
    @csrf
    @if($item->exists) @method('PUT') @endif
    <h2>Basic information</h2>
    <x-centre-field name="name" label="Script name" :value="$item->name" required />
    <x-centre-field name="description" label="Internal notes" type="textarea" :value="$item->description" />
    <h2>Script content</h2>
    <div class="field">
        <label for="integration-content">Approved integration snippet</label>
        <textarea id="integration-content" name="content" rows="12" spellcheck="false" aria-describedby="integration-hint" required>{{ old('content', $item->content) }}</textarea>
        <p class="hint" id="integration-hint">Executable on matching public pages when enabled. Use HTTPS URLs and test the integration before activation.</p>
        @error('content')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <h2>Placement and execution</h2>
    <div class="field-grid">
        <label>Placement
            <select name="placement">
                @foreach(\App\Services\WebsiteIntegrations::PLACEMENTS as $value => $label)
                    <option value="{{ $value }}" @selected(old('placement', $item->placement) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Load strategy
            <select name="strategy">
                @foreach(['normal' => 'As supplied', 'async' => 'Async external scripts', 'defer' => 'Defer external scripts'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('strategy', $item->strategy) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    </div>
    <h2>Page targeting</h2>
    <label>Scope
        <select name="scope">
            <option value="selected" @selected(old('scope', $item->scope) === 'selected')>Selected pages</option>
            <option value="global" @selected(old('scope', $item->scope) === 'global')>All public pages</option>
        </select>
    </label>
    <label for="targets">Page targets for selected scope</label>
    <select id="targets" name="targets[]" multiple size="9">
        @foreach($targets as $group => $choices)
            @if($choices)
                <optgroup label="{{ $group }}">
                    @foreach($choices as $value => $label)
                        <option value="{{ $value }}" @selected(in_array($value, (array) old('targets', $item->targets ?? []), true))>{{ $label }}</option>
                    @endforeach
                </optgroup>
            @endif
        @endforeach
    </select>
    <h2>Status and order</h2>
    <x-centre-field name="priority" label="Priority" type="number" :value="$item->priority" hint="Lower values render first within the placement." required />
    <input type="hidden" name="enabled" value="0">
    <p><label><input name="enabled" type="checkbox" value="1" @checked(old('enabled', $item->enabled))> Enable on matching pages</label></p>
    <button class="button primary">Save script</button>
</form>
@endsection
