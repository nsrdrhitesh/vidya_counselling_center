<nav class="hero-directory" aria-label="Explore by service">
    <h2>How we can help</h2>
    <ul>
        @foreach($services as $item)
            <li><a href="{{ $item->public_url }}">{{ $item->name }}</a></li>
        @endforeach
    </ul>
</nav>
