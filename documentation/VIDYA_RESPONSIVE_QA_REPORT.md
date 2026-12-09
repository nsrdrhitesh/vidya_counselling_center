# Responsive quality assurance

Requested viewport widths are 320, 360, 375, 390, 430, 768, 1024, 1280, 1440, and 1920 CSS pixels. The browser matrix includes core public pages, every service, the journal listing and an individual article. The repository CI browser suite also exercises the staff layouts and editorial workflow against disposable data.

Edge completed 140 checks across 14 page routes and all ten widths. Each route rendered one main heading. The sweep found no page or article horizontal overflow, broken loaded images, or uncaught runtime exceptions. The highest count of visible **Request a Consultation** calls to action was two.

The focused Edge checks verified the menu and Escape behavior at 320 and 390px, and the Back and Continue controls at 320, 390, and 1440px. At those three widths, a long URL wrapped in the article and a 12-column fixture table scrolled inside its own region without widening the article or the document.

## Screenshot comparisons

Before captures replay the downloaded production HTML and assets. After captures show the corresponding local Laravel pages.

| Page | Before | After |
| --- | --- | --- |
| Home, desktop | [1440px](screenshots/before-home-1440.png) | [1440px](screenshots/after-home-1440.png) |
| Home, mobile | [390px](screenshots/before-home-390.png) | [390px](screenshots/after-home-390.png) |
| Services | [1440px](screenshots/before-services-1440.png) | [1440px](screenshots/after-services-1440.png) |
| IQ service | [1440px](screenshots/before-iq-service-1440.png) | [1440px](screenshots/after-iq-service-1440.png) |
| Journal | [1440px](screenshots/before-blog-1440.png) | [1440px](screenshots/after-blog-1440.png) |
| IQ article | [1440px](screenshots/before-article-1440.png) | [1440px](screenshots/after-article-1440.png) |
| IQ article body, desktop | [1440px](screenshots/before-article-body-1440.png) | [1440px](screenshots/after-article-body-1440.png) |
| IQ article body, mobile | [390px](screenshots/before-article-body-390.png) | [390px](screenshots/after-article-body-390.png) |
| Consultation | [1440px](screenshots/before-contact-1440.png) | [1440px](screenshots/after-contact-1440.png) |

## Service cards and Social Initiatives

Headless Edge checked 320, 360, 375, 390, 430, 768, 1024, 1280, 1440 and 1920px. The four isolated page states covered the homepage with and without a hero portrait, a service detail and a Social Initiatives detail. All 40 checks passed for page overflow, image integrity, console errors and the page-specific layout assertions. The interaction check passed for autoplay, hover and keyboard-focus pauses, manual pause, Next, reduced motion and mobile touch swipe.

PHPUnit passed all 72 tests and 754 assertions. The feature tests cover one through nine services, full detail content, related-service exclusion, all hero placement branches, and the initiative admin and public route lifecycle. The local content database was left without sample initiatives.

### Screenshots

| Page | Mobile | Desktop |
| --- | --- | --- |
| Homepage Services | [390px](screenshots/service-initiatives/home-services-390.png) | [1440px](screenshots/service-initiatives/home-services-1440.png) |
| IQ service detail | [390px](screenshots/service-initiatives/iq-service-390.png) | [1440px](screenshots/service-initiatives/iq-service-1440.png) |

### Implementation files

- Existing application files updated. `app/Http/Controllers/BlogController.php`, `CentreController.php` and `MediaController.php` in the same directory, `app/Services/HeroMedia.php` and `routes/web.php`.
- Existing presentation files updated. `public/css/public-refresh.css`, `resources/views/blog/sitemap.blade.php`, `resources/views/layouts/admin.blade.php` and `public.blade.php` in the same directory, plus `resources/views/public/home.blade.php` and `service-cards.blade.php`.
- New backend files. `app/Http/Controllers/SocialInitiativeController.php`, `app/Models/SocialInitiative.php` and `database/migrations/2026_12_08_000001_create_social_initiatives.php`.
- New presentation files. `public/js/initiatives.js`, `resources/views/centre/initiatives.blade.php` and `initiative-form.blade.php` in the same directory, plus `resources/views/public/home-services.blade.php`, `initiative-slider.blade.php` and `initiative.blade.php`.
- Tests. Updated `tests/Feature/HomepageRefinementsTest.php` and added `tests/Feature/ServiceCardLayoutTest.php` and `tests/Feature/SocialInitiativesTest.php`.
- Documentation. Added the service card and detail notes, Social Initiatives module and admin guides, SEO and GEO report, and four screenshots. Updated this responsive QA report.
