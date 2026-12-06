@props(['service' => null, 'label' => 'Request a Consultation'])
<a {{ $attributes->class('btn') }} href="{{ route('contact', $service ? ['service' => $service] : []) }}">{{ $label }}</a>
