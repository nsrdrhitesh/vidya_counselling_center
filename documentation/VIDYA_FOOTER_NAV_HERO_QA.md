# Footer, mobile navigation, and hero person image

## Admin workflow

Open **Admin → Website & Our Story**.

- Under **Contact & social links**, enter the Instagram and Facebook HTTPS URLs and the WhatsApp number with country code. Set WhatsApp verification to **Confirmed with centre** to display its icon. Clear an unused destination and save.
- Under **Homepage → Homepage Hero Person Image**, choose an approved JPG, PNG, or WebP of one individual. Add meaningful alternative text, choose **Upload and select**, review the preview, and select **Save changes**. To replace it, follow the same steps with the new image or select a suitable existing image. To remove it, select **No image** and save.

The homepage uses the same service directory in both states. It stays in the hero when no usable file is selected. With a usable image, it appears after the homepage content and FAQs, immediately before the footer.

Uploads from the hero picker are identified in the existing media library. An obsolete hero upload is cleaned up after the new setting commits when it has no other recorded references. Shared and pre-existing library assets are retained. A failed upload or save retains the current selection.

## Changed files

| Area | Files |
| --- | --- |
| Public templates | `resources/views/public/footer.blade.php`, `header.blade.php`, `home.blade.php`, `resources/views/layouts/public.blade.php`, `resources/views/components/icon.blade.php`, `whatsapp-link.blade.php` |
| New shared directory | `resources/views/public/hero-directory.blade.php` |
| Administration | `resources/views/centre/website.blade.php`, `media-picker.blade.php`, `editor-assets.blade.php`, `resources/views/layouts/admin.blade.php`, `public/js/centre-admin.js` |
| Styles | `public/css/public-refresh.css`, `public/css/admin.css` |
| Laravel settings and media | `app/Http/Controllers/CentreController.php`, `WebsiteController.php`, `MediaController.php`, `app/Models/Media.php`, `app/Services/WebsiteSettings.php`, `ArticleContent.php` |
| New hero lifecycle service | `app/Services/HeroMedia.php` |
| Verification | `tests/Feature/CentreReleaseTest.php`, new `tests/Feature/HomepageRefinementsTest.php`, and this report |

The changes reuse the current media table and website settings keys. No migration is required.

## Verification

- Headless Edge passed 20 checks across both Laravel-rendered homepage states at 320, 360, 375, 390, 430, 768, 1024, 1280, 1440, and 1920px. The sweep covered the icon-only footer, hamburger open and Escape behavior, touch target, directory placement, loaded image aspect ratio, document width, and uncaught runtime errors. The image-present browser state used an isolated fixture.
- The exact SEO/GEO comparison matched the prior local baseline across 19 URLs, including metadata, structured data, canonicals, sitemap, robots, redirects, and existing internal link destinations.
- The full PHPUnit suite passed **65 tests and 569 assertions**. Feature tests cover upload and preview, saved public media, replacement cleanup, shared media, missing files, removal, bad types and excessive size, failed save, admin authorization, and configured or invalid social destinations.
