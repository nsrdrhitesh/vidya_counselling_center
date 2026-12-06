# Modern Green Editorial SEO and GEO baseline

The local baseline was captured before the redesign on 6 December 2026. It contains 19 URL responses, including every known public page, a journal category and search state, the service spelling alias, and crawler endpoints. The refreshed production sitemap returned HTTP 200 with the same 13 URLs as the earlier production content audit.

| Area | Baseline |
| --- | --- |
| Page metadata | Rendered titles, descriptions, robots directives, canonical URLs, favicons, Open Graph and Twitter Card properties on 15 HTML responses |
| Structured data | Organization on public pages. Service and BreadcrumbList on service details. BlogPosting, BreadcrumbList, author and publisher data on the published article. Existing FAQ schema is an opt-in. |
| Entity information | Organization data uses verified contact, address, service area and social settings. Service schema retains available channels, audiences and provider information where set. |
| CMS controls | Dynamic article and service SEO titles, descriptions, social overrides, canonical URLs, indexing settings and permitted schema overrides. Website settings supply brand, local entity, social and FAQ information. |
| Sitemap | `/sitemap.xml` returns a URL set with 13 entries. The application uses this single sitemap. The probed `/sitemap_index.xml` returned 404 before the redesign. |
| Robots | `/robots.txt` remains a public static file with the existing crawler policy. |
| Redirects | The alternate Marriage & Family service spelling returns 301 to the existing local canonical URL. Editorial and service slug history remain part of the backend. |
| Internal links | Captured the existing destinations on each public HTML response, including breadcrumbs, service and article links, and footer navigation. |

The full pre-change metadata, JSON-LD payloads, URL status, redirects and links are recorded in `storage/app/vidya-green-before/seo.json`. The published content and URL review used the live site and its refreshed sitemap. [Production sitemap](https://www.vidyacounselling.com/sitemap.xml)
