@extends('layouts.admin')
@section('title', 'Social Initiatives')
@section('actions')
    <a class="button primary" href="{{ route('initiatives-admin.create') }}">Add initiative</a>
@endsection
@section('content')
<section class="card table-card">
    <div class="table-scroll">
        <table>
            <thead><tr><th scope="col">Title</th><th scope="col">Status</th><th scope="col">Order</th><th scope="col">Actions</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->is_published ? 'Published' : 'Draft' }}</td>
                        <td>{{ $item->display_order }}</td>
                        <td><a href="{{ route('initiatives-admin.edit', $item) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4">No initiatives yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</section>
@endsection
