# Vidya official brand colour system

The supplied palette matches the logo’s sampled blue ground, ring, wordmark, highlight and dark contour. The application uses the original logo and existing imagery. The official tokens are defined in `public/css/brand.css`.

| Official colour | Token | Hex | UI role |
| --- | --- | --- | --- |
| Primary blue | `--brand-primary` | `#2977A4` | Primary buttons, navigation accents, focus and selected controls |
| Secondary blue | `--brand-secondary` | `#78ACCA` | Supporting rules, divider accents and decorative borders |
| Light accent | `--brand-accent` | `#92BFD8` | Highlights and quiet editorial accents |
| Sky blue | `--brand-sky` | `#D9EEFA` | Alternating section backgrounds, callouts and text on dark navy |
| Dark navy | `--brand-navy` | `#2B3D51` | Main headings, primary text and footer |
| White | `--surface-primary` | `#FFFFFF` | Main backgrounds, cards, forms and primary button text |

Derived values are `--brand-primary-dark` and `--link` at **#205F86** for hover and links on tinted surfaces, `--text-secondary` at **#4C6073** for supporting text and placeholders, `--control-border` at **#667E92** for visible control boundaries, `--border-subtle` at **#C6D8E5** for decorative dividers, and `--surface-muted` at **#F4F8FB** for subtle background separation. Shadows use the logo navy channels with their existing transparency. `--surface-secondary`, `--text-primary`, `--focus-ring`, `--on-brand` and `--on-dark` alias the official tokens.

## Contrast checks

| Pair | WCAG contrast |
| --- | ---: |
| White on primary blue | 4.92:1 |
| White on dark blue hover | 6.90:1 |
| Dark blue link on sky blue | 5.77:1 |
| Navy on secondary blue | 4.53:1 |
| Navy on light accent blue | 5.65:1 |
| Navy and sky blue | 9.30:1 |
| Secondary text on sky blue | 5.44:1 |
| Input boundary against white and sky blue | 4.23:1 and 3.54:1 |
| Primary blue focus ring against sky blue | 4.11:1 |

The primary blue remains exact. Its 4.11:1 contrast on sky blue is suitable for a focus indicator. Normal link text on sky blue uses the darker derived blue. Disabled controls retain their existing treatment. Red errors and amber pending or preview messages retain their distinct status colours.

## Implementation scope

- `public/css/brand.css` is new. The public, editorial, login, legacy landing and admin styles consume its tokens via `public.css`, `public-refresh.css`, `blog.css`, `account.css`, `landing.css` and `admin.css`.
- The public, account and admin Blade layouts update stylesheet cache versions. Their rendered content, metadata and structure remain the same.
- The palette covers the header and dropdown, hero and callouts, service and journal cards, reading views, review details, footer and social controls, forms, focus states, admin badges, notices and login.
- The first-party UI stylesheet audit found no old green brand tokens or green UI colour literals. Historical colour reports and screenshots record the previous design. The logo, photographs, published content and bundled third-party editor retain their own colours.
- The six existing stylesheet files were compared against their pre-change copies. Their non-colour layout, spacing, typography and animation declarations matched.

## Screenshot comparisons

| Page | Before | Official blue |
| --- | --- | --- |
| Home desktop | [1440px](screenshots/official-blue/before-home-1440.png) | [1440px](screenshots/official-blue/after-home-1440.png) |
| Home mobile | [390px](screenshots/official-blue/before-home-390.png) | [390px](screenshots/official-blue/after-home-390.png) |
| IQ article desktop | [1440px](screenshots/official-blue/before-article-1440.png) | [1440px](screenshots/official-blue/after-article-1440.png) |
| IQ article mobile | [390px](screenshots/official-blue/before-article-390.png) | [390px](screenshots/official-blue/after-article-390.png) |
| Consultation desktop | [1440px](screenshots/official-blue/before-contact-1440.png) | [1440px](screenshots/official-blue/after-contact-1440.png) |
| Consultation mobile | [390px](screenshots/official-blue/before-contact-390.png) | [390px](screenshots/official-blue/after-contact-390.png) |

## Verification results

- Edge passed 140 public checks across 14 routes at 320, 360, 375, 390, 430, 768, 1024, 1280, 1440 and 1920px. The checks included the exact primary and footer colours, document and article width, loaded images and uncaught browser exceptions.
- Four browser checks covered login and isolated [website administration](screenshots/official-blue/after-admin-1440.png) at 390 and 1440px. Four more checked primary and secondary button colours and consultation focus states at those widths.
- PHPUnit passed 65 tests and 569 assertions. The SEO/GEO capture matched the previous baseline across 19 URLs.
- The 390px consultation comparisons show the pre-existing WhatsApp button overlap with **Continue**. The Laravel log captured one 120-second timeout while rendering the FAQ partial. Direct page checks and the full regression suite passed afterward.
