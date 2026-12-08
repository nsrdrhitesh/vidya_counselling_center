# Sticky WhatsApp and service consultation QA

The floating WhatsApp button uses `#25D366` with the existing white icon, `#128C7E` on hover, and a navy keyboard-focus outline. A subtle navy edge helps distinguish the white icon against the required bright green. The button retains its existing fixed dimensions, placement and verified WhatsApp destination. Footer social icons retain the blue brand styling.

The shared service detail template uses a single reading column. The existing service-specific consultation link now appears once in a blue card after the related services and FAQs, immediately before the footer. The card retains the previous wording, verified fees and duration where applicable, and the CMS-controlled button label and destination. The card leaves space for the fixed WhatsApp button at narrow widths.

## Services tested

- IQ and Aptitude Testing
- Career & Education Counseling
- Mental Health Counseling
- Marriage & Family Counseling, including its alternate URL redirect

## Verification

- Edge completed 140 checks across 14 routes at 320, 360, 375, 390, 430, 768, 1024, 1280, 1440, and 1920px. All four service pages passed checks for a single service-specific CTA, footer adjacency, absence of the old sidebar, image containment, and no overlap between the CTA card and the sticky button. The sweep also checked horizontal overflow, loaded images, and uncaught browser exceptions.
- A focused browser check verified the WhatsApp hover and keyboard-focus colours. The CTA destination was verified in the rendered link and existing feature tests exercise the consultation flow.
- PHPUnit passed **65 tests and 569 assertions**. The 19-URL SEO/GEO comparison matched the baseline. The Laravel logs show no new entries during verification.
- The 390px consultation form has the previously documented floating-button overlap with **Continue**. The service CTA has separate clearance.

## Changed files

- `public/css/public-refresh.css` for the sticky button and service layout.
- `resources/views/public/service.blade.php` for the shared service content and CTA placement.
- `resources/views/layouts/public.blade.php` for the stylesheet cache version.

## Screenshots

| View | Before | After |
| --- | --- | --- |
| Service detail, desktop | [1440px](screenshots/service-cta/before-service-1440.png) | [1440px](screenshots/service-cta/after-service-1440.png) |
| Service detail, mobile | [390px](screenshots/service-cta/before-service-390.png) | [390px](screenshots/service-cta/after-service-390.png) |
| Sticky WhatsApp | [Blue](screenshots/service-cta/before-whatsapp.png) | [Green](screenshots/service-cta/after-whatsapp.png) |
| Bottom CTA | Original CTA appears in the service hero | [Desktop](screenshots/service-cta/after-cta-1440.png) and [mobile](screenshots/service-cta/after-cta-390.png) |
