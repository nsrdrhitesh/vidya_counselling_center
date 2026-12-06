# Final public website QA

Work was performed in the existing Laravel checkout. The browser preview uses the local MariaDB application and publicly sourced content. The deployment schema baseline remains subject to the repository’s production release review.

The local PHPUnit suite passed 62 tests with 498 assertions. The final targeted centre and editorial run passed 21 tests with 282 assertions after the last application changes. The suite covers authorization, login, staff and blog operations, publication rules, media controls, form validation, confidentiality, and SEO. Added regressions cover rich article rendering and consultation CTA count.

All 14 checked public responses include the expected title, description, robots, canonical, Open Graph, Twitter Card, and JSON-LD markup. The local sitemap exposes 13 public URLs. The supplied Marriage & Family URL redirects to the existing canonical service URL.

Browser layout and interaction evidence is available in the [responsive QA report](VIDYA_RESPONSIVE_QA_REPORT.md). The browser sweep checks layout and runtime behavior. It does not measure production Core Web Vitals or replace the repository’s remote release checks.

## Source changes

| Area | Modified files |
| --- | --- |
| Application | `BlogController.php`, `CentreController.php`, `MediaController.php`, `WebsiteController.php`, `InquiryRequest.php`, `Inquiry.php`, `Post.php`, `AppServiceProvider.php`, `ArticleContent.php`, `WebsiteSettings.php` |
| Styles and interaction | `public/js/public.js`, `public/js/editor.js` |
| Existing views | `blog/index.blade.php`, `blog/show.blade.php`, `centre/inquiries.blade.php`, `centre/website.blade.php`, `components/icon.blade.php`, `landing.blade.php`, `layouts/public.blade.php`, `posts/form.blade.php`, `public/faqs.blade.php`, `public/home.blade.php`, `public/inquiry-form.blade.php`, `public/service-cards.blade.php`, `public/service.blade.php`, `public/story.blade.php` |
| Existing verification | `tests/Feature/CentreReleaseTest.php`, `tools/ci-browser.py`, `tools/ci-browser-fixtures.php`, `tools/ci-upgrade.php` |

New files include the IQ service migration, `public/css/public-refresh.css`, the article-content, blog-card, consultation-link, public-breadcrumb, service-visual, and WhatsApp Blade components, the public header and footer partials, the editorial regression test, the public content synchronization tool, and these QA reports and screenshots.
