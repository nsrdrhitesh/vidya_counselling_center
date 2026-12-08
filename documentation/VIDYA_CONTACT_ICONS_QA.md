# Public social and Email icons

## Locations and destinations

| Public location | Icons | Destination source |
| --- | --- | --- |
| Article sharing | Facebook, LinkedIn, Email | Existing share URLs and encoded article URL, title, and email query |
| Consultation contact details | Email | Existing verified CMS email address |
| Shared footer contact details | Email | Existing verified CMS email address |
| Shared footer social links | Instagram, Facebook, WhatsApp | Existing CMS social URLs, verification settings, and WhatsApp number |
| Floating WhatsApp | WhatsApp | Existing verified WhatsApp link and prefilled message. The sticky colour is `#25D366`. |

The shared link component accepts the existing destination and anchor attributes. It wraps the existing Blade SVG icon library, which now includes a LinkedIn mark and envelope. The new icon links have accessible names, 44px targets and the site’s existing keyboard focus styles. Existing social links retain their tab and security attributes.

The Privacy Policy email is an inline address in policy prose. Staff-only Email requester remains part of the existing admin UI. The standalone landing template and its WhatsApp retry script have no active Laravel public route. Those text links remain in their existing contexts. The ordinary phone links, form field labels and body copy also retain their text.

## Changed files

- New `resources/views/components/contact-icon-link.blade.php` for icon-only anchors.
- `resources/views/components/icon.blade.php` for the LinkedIn and Email SVGs.
- `resources/views/blog/show.blade.php`, `resources/views/public/contact.blade.php`, and `resources/views/public/footer.blade.php` for public rendering.
- `public/css/public-refresh.css` and `resources/views/layouts/public.blade.php` for icon styling and stylesheet cache version.
- This implementation report.

The changes reuse existing settings, routes, and media. No migration is required.

## Verification

- The before-and-after comparison found identical social link and `mailto:` destinations, query values, link counts, targets, and `rel` attributes across all 15 rendered HTML responses. The SEO/GEO baseline matched across 19 URLs.
- Edge passed 140 browser checks across 14 public routes at 320, 360, 375, 390, 430, 768, 1024, 1280, 1440, and 1920px. The checks covered SVG-only content, accessible labels, target size, footer icon counts, article and consultation icons, the green sticky shortcut, viewport overflow, loaded images and uncaught browser exceptions.
- PHPUnit passed **65 tests and 569 assertions**. The Laravel and local server error logs showed no new entries during the checks. External destinations were verified from the rendered links.
