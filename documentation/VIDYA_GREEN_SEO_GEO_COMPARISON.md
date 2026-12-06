# Modern Green Editorial verification

## SEO and GEO before and after

The before-and-after check passed for all 19 local URLs. It compared HTTP status, redirect destinations, rendered titles and metadata, favicon, canonical, heading count, full parsed JSON-LD payloads, and crawler response content. Every previously captured internal link destination remains available in the corresponding after page.

| Check | Result |
| --- | --- |
| Titles, descriptions, robots, canonical, social metadata | Exact match across all 15 rendered HTML pages |
| Structured data | Organization, BreadcrumbList, Service and BlogPosting payloads matched exactly where present. Existing FAQ opt-in and manual schema controls remain in place. |
| Sitemap and crawler policy | Existing 13-URL sitemap and robots response matched. The pre-existing 404 for the sitemap-index probe matched. |
| Redirect | The Marriage & Family spelling alias retained the same 301 destination. |
| Internal link destinations | Zero losses across the checked routes, category and search state |
| Indexing directives | Existing rules, including search and small-archive noindex behavior, matched. |

The intentionally changed content is presentational. The homepage now leads with exploration and shows a service directory when the administrator leaves the hero image unselected. The consultation form remains available through the header and contact links, with one contextual CTA on a service page. The footer uses informational contact links.

See the [pre-change baseline](VIDYA_GREEN_SEO_GEO_BASELINE.md) and the full local after capture in `storage/app/vidya-green-after/seo.json`. This checks the application’s rendered SEO surface and URL behavior. Search engine ranking and indexing are external outcomes.

## Responsive and functional QA

- Edge passed **140 checks** across 14 page routes at **320, 360, 375, 390, 430, 768, 1024, 1280, 1440, and 1920 CSS pixels**. Checks covered one main heading per page, document and article width, loaded images, uncaught runtime exceptions, and the exact-text consultation CTA limit. The maximum was **two**.
- Focused browser checks passed for mobile menu focus and Escape, reduced motion, and consultation Back and Continue. The published IQ article wraps at phone and desktop widths. A 12-column table fixture scrolls inside its labeled region.
- The local PHPUnit suite passed **62 tests and 498 assertions**. All **11 distinct public asset URLs** extracted from the page markup returned successful responses.

These are local application measurements. The design uses the existing CSS and JavaScript runtime and system fonts.

## Visual evidence

- Homepage [previous local design](screenshots/after-home-1440.png) and [Modern Green Editorial](screenshots/modern-green/after-home-1440.png)
- [Mobile homepage](screenshots/modern-green/after-home-390.png) and [services listing](screenshots/modern-green/after-services-1440.png)
- [Service detail](screenshots/modern-green/after-iq-service-1440.png) and [journal](screenshots/modern-green/after-blog-1440.png)
- [Mobile text wrapping in the published IQ article](screenshots/modern-green/article-body-390.png)
- [Mobile consultation form](screenshots/modern-green/after-contact-390.png)
