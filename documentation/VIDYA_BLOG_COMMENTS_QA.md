# Dynamic blog comments

In **Admin → Blog → Posts**, edit the article. Under **Publishing**, check or clear **Allow moderated comments**, then select **Update post**. The setting applies to that article.

With comments off, the public page renders no comment heading, empty state, list, pagination, or form. With comments on, the page shows approved comments and dates, or an empty-state message, followed by the existing moderated submission form. Staff previews remain read-only.

The public POST route, comment table, staff moderation, rate limit, and CSRF middleware are reused. Submissions store as pending. Only approved comments are selected for public output, with no email field selected. Name and comment text render escaped. Validation returns to the comment form without flashing the visitor email. Identical pending submissions from the same email within one minute are treated as retries.

## Changed files

- `app/Http/Controllers/BlogController.php` and `CommentController.php`
- `resources/views/blog/show.blade.php`
- `public/css/public-refresh.css` and `resources/views/layouts/public.blade.php`
- `tests/Feature/EditorialReleaseTest.php` and this report

No migration is required.

## Verification

- PHPUnit passed **68 tests and 620 assertions**. Coverage includes the admin toggle, independent article settings, closed POST rejection, valid submission and retry, moderation, pending and email privacy, required fields, invalid email, length limits, HTML, honeypot, throttling and CSRF. The CSRF test explicitly exercises the route with middleware enforcement active.
- Edge passed **40 viewport checks** across 320, 360, 375, 390, 430, 768, 1024, 1280, 1440, and 1920px. Isolated Laravel-rendered fixtures covered closed, open-empty, open-approved and validation-error states, long author names and comments, the 44px submit target, overflow and uncaught browser exceptions.
- The SEO/GEO comparison matched the preceding baseline across 19 URLs. Local Laravel logs showed no new errors during verification.
