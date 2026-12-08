@props(['icon', 'href', 'label'])

<a href="{{ $href }}" {{ $attributes->class('contact-icon-link') }} aria-label="{{ $label }}"><x-icon :name="$icon" /></a>
