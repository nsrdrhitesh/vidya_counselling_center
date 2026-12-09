# Website script management

**Admin > Script Management** provides create, edit, enable, disable, delete, search, filters and sorting. Each record stores a name, internal notes, snippet, placement, scope, optional targets, strategy, enabled state, priority and creator/updater. New configurations default to disabled.

- **Head** appears after the existing page metadata and schema.
- **Body start** immediately follows the opening body tag.
- **Footer** follows the site footer, before the sticky shortcuts.
- **Body end** sits just before the closing body tag.

Select Global or choose any combination of public routes, dynamic page families, and individual services, blog posts or initiatives. Individual targets use stable record IDs. The renderer merges overlapping matches, orders by ascending priority then ID, and emits identical normalized tags once per page. As supplied retains provider loading attributes. Async and Defer replace both attributes on external scripts only.

The public layout fetches enabled configuration once per eligible page request. It uses no application-level configuration cache, so subsequent origin requests see changes immediately. Existing deployment-level HTML caches must be considered separately.

For Google Tag Manager use one Head record for the script and a second Body start record for its noscript iframe. Set matching scopes and targets. Use the provider-supplied container once. [Google web container installation](https://support.google.com/tagmanager/answer/14847097?hl=en-GB)

For Meta Pixel, use the base script once in Head and put any noscript image in a body placement. Keep the separate record disabled if the same Pixel is already configured through Tag Manager. Check activation and page scope in the provider's test tools.
