# Full-width slider and Script Management QA

The local site returned HTTP 200 after applying the additive migration. The final full PHP suite completed with 75 tests and 827 assertions. New cases covered per-initiative schema validation, escaping and clearing, admin authorization, script CRUD, stable ID targeting across service slug changes, blog and initiative targeting, placement, deduplication, and preservation of the article CSP. A local POST without a CSRF token returned 419.

Edge checked the homepage slider and the admin list and form at 320, 360, 375, 390, 430, 768, 1024, 1280, 1440 and 1920px. The 30 checks covered viewport overflow, image loading and fit, overlap between the CTA and navigation, and the controls' touch height. The interaction run checked three-second autoplay, manual navigation, wraparound, focus and explicit pause, reduced motion and mobile swipe. Browser fixtures used an isolated in-memory database and an existing brand asset. No test initiatives or executable test scripts were added to the local content database.

| Screen | Desktop | Mobile |
| --- | --- | --- |
| Initiative slider fixture | [1440px](screenshots/showcase/portrait-1440.png) | [390px](screenshots/showcase/portrait-390.png) |
| Add script form | [1440px](screenshots/showcase/admin-1440.png) | [390px](screenshots/showcase/admin-390.png) |

## File inventory

- Updated initiative controller, admin form, homepage slider view, detail view, public CSS and initiative JavaScript.
- Updated web routes and the shared admin and public layouts.
- Added the WebsiteScript model, WebsiteScriptController, WebsiteIntegrations and WebsiteSnippet services, InitiativeSchema service, script admin form and list, and shared integration tag view.
- Added migration `2026_12_09_000001_add_website_scripts_and_initiative_schema.php`.
- Updated `SocialInitiativesTest.php` and added `WebsiteScriptTest.php`.
- Added the slider, schema, script management and security documentation and the four screenshots. Updated the SEO regression report.

External analytics providers were not activated or tested. Existing CSP can block execution on article pages. See the script security document for the policy considerations. No production deployment was performed.
