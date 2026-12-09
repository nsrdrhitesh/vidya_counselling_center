@extends('layouts.admin')
@section('title', 'Script Management')
@section('actions')
<a class="button primary" href="{{ route('website-scripts.create') }}">Add script</a>
@endsection
@section('content')
@php($labels = \Illuminate\Support\Arr::collapse($targets))
<form method="get" class="card field-grid">
    <x-centre-field name="q" label="Search by name" :value="$filters['q'] ?? ''" />
    <label>Placement
        <select name="placement">
            <option value="">All placements</option>
            @foreach(\App\Services\WebsiteIntegrations::PLACEMENTS as $value => $label)
                <option value="{{ $value }}" @selected(($filters['placement'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>Status
        <select name="status">
            <option value="">All statuses</option>
            @foreach(['enabled', 'disabled'] as $status)
                <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </label>
    <label>Sort by
        <select name="sort">
            @foreach(['priority' => 'Priority', 'name' => 'Name', 'updated_at' => 'Recently updated'] as $value => $label)
                <option value="{{ $value }}" @selected(($filters['sort'] ?? 'priority') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <div class="actions"><button class="button" type="submit">Filter scripts</button></div>
</form>
<div class="card"><div class="table-scroll" tabindex="0" aria-label="Configured website scripts">
    <table>
        <thead><tr><th>Name</th><th>Placement</th><th>Scope</th><th>Page targets</th><th>Status</th><th>Priority</th><th>Last updated</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td><a href="{{ route('website-scripts.edit', $item) }}">{{ $item->name }}</a></td>
                    <td>{{ \App\Services\WebsiteIntegrations::PLACEMENTS[$item->placement] }}</td>
                    <td>{{ $item->scope === 'global' ? 'Global' : 'Selected pages' }}</td>
                    <td>{{ collect($item->targets)->map(fn ($target) => $labels[$target] ?? $target)->join(', ') ?: 'All public pages' }}</td>
                    <td>{{ $item->enabled ? 'Enabled' : 'Disabled' }}</td>
                    <td>{{ $item->priority }}</td>
                    <td>{{ $item->updated_at->format('d M Y H:i') }}</td>
                    <td>
                        <div class="actions">
                            <a class="button" href="{{ route('website-scripts.edit', $item) }}">Edit</a>
                            <form method="post" action="{{ route('website-scripts.status', $item) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="enabled" value="{{ (int) !$item->enabled }}">
                                <button class="button">{{ $item->enabled ? 'Disable' : 'Enable' }}</button>
                            </form>
                            <form method="post" action="{{ route('website-scripts.destroy', $item) }}" data-confirm="Delete this website script?">
                                @csrf @method('DELETE')
                                <button class="button danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No website scripts found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
{{ $items->links() }}
@endsection
