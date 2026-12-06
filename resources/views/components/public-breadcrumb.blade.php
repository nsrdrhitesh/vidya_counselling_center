@props(['items', 'current'])
<nav class="public-breadcrumbs" aria-label="Breadcrumb">
    @foreach($items as $label => $url)
        <a href="{{ $url }}">{{ $label }}</a><span aria-hidden="true">/</span>
    @endforeach
    <span aria-current="page">{{ $current }}</span>
</nav>
