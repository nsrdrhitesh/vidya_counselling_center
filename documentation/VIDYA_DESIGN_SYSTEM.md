# Vidya design system

The public design pairs editorial serif headings with system sans-serif body text. Warm-white and pale-green surfaces use the original logo’s tonal hierarchy. The public stylesheet defines reusable colour, spacing, radius, container, and sticky-offset tokens. [Brand colour system](VIDYA_BRAND_COLOUR_SYSTEM.md)

| Role | Implementation |
| --- | --- |
| Navigation | Sticky header, current-page highlighting, a native Services disclosure, and a compact mobile menu |
| Footer | Brand introduction, site links, published service links, verified contact details, and social links |
| Calls to action | The shared consultation-link component is used in the header and on service pages. The homepage leads with service exploration. A separate icon-only WhatsApp shortcut remains available when verified. |
| Content | CMS-managed hero images, service visuals and links, shared breadcrumb, editorial article card, and reusable rich-text body |
| Forms | Shared labels, input and button styles, visible focus states, consent, validation feedback, and step status |
| Editorial pages | Featured journal card, reading column, contents navigation, responsive table regions, and author details |
| Responsive layouts | Fluid container and heading sizes, content-driven card heights, flexible grids, and mobile stacking |

Motion uses CSS transitions, short enter animations, an intersection observer for below-fold sections, and progressive enhancement for document transitions. Motion-sensitive visitors get the static layout. The site uses system fonts and its existing assets.
