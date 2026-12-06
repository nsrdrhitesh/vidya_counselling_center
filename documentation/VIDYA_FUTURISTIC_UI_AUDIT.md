# Vidya public website audit

## Application

The application uses PHP 8.3, Laravel 13, Blade, MariaDB locally, and Symfony HTML Sanitizer. Public pages use plain CSS and JavaScript. The repository has no Tailwind, Alpine, Vite, or npm build. Staff publish articles with self-hosted Quill 2, a sanitized semantic HTML field, and a Delta editing representation. The same media library serves website assets, service images, and article images.

The existing routes, controllers, models, page registry, authorization middleware, service slug aliases, editorial revisions, approval workflows, schema generators, and contact submission services remain the application entry points.

## Published content

The live sitemap listed 13 URLs. The audit retrieved the homepage, Our Story, Services, each of the four service detail pages, journal listing, the published IQ article, Reviews, Contact, Privacy, and Client Stories. The IQ Testing category archive was linked from the article. Public pages were inspected through their HTML, headings, images, links, structured metadata, and form markup.

| Area | Finding and local treatment |
| --- | --- |
| Home | The live headline and introduction differed from local seed values. The local import updated untouched seed copy. The production hero displayed CSS artwork. The homepage can use an administrator-selected image from the media library when one is available. |
| Our Story | The published portrait slot contains a byte-identical copy of the published logo. The logo is available through the media library. The portrait slot stays empty until a genuine image is selected. The founder narrative remains CMS content and the timeline uses the existing account of the centre’s history. |
| Services | The local records contained starter summaries and brief body copy. The four corresponding live pages provided fuller descriptions, media, and search metadata. The import updates seed-only records by slug and preserves associations and the Marriage & Family redirect. |
| Journal | The local listing lacked the published IQ article. The local import created it with its published byline, date, category, image and available tags. It uses a local inactive attribution record if the matching author does not exist. |
| Reviews and stories | The public flows retain their approval and consent gates. Consultation data, review submissions, client records, staff credentials and other private production data were excluded from import. |
| Contact and privacy | Public address and contact details match the existing verified configuration. The private inquiry flow, WhatsApp verification setting, and privacy policy remain in use. |

## Import procedure

The content synchronization used downloaded public HTML and media files in `storage/app/vidya-live-audit`. The recorded public data includes the three published FAQ assignments discovered on the story, journal, and career service pages. The browser previews use the local content and storage.

Run `php tools/sync-published-content.php` to show planned changes and add `--apply` to run the transaction after reviewing them. The script requires the local Vidya database, skips existing edited service records and existing article slugs, and passes images through the existing validator and re-encoding process. It uses public snapshots and requires no production credentials.

Production reference: [published sitemap](https://www.vidyacounselling.com/sitemap.xml) and [IQ article](https://www.vidyacounselling.com/blog/iq-testing-in-children).
