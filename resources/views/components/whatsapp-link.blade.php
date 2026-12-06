@props(['number'])
@php($digits = \App\Services\WebsiteSettings::whatsAppDigits($number))
@if($digits)
<a {{ $attributes }} href="https://wa.me/{{ $digits }}?text={{ rawurlencode('Hello Vidya Counseling Centre, I would like to know more about a consultation.') }}"
   target="_blank" rel="noopener noreferrer" aria-label="Contact Vidya on WhatsApp">
    <x-icon name="whatsapp" />
</a>
@endif
