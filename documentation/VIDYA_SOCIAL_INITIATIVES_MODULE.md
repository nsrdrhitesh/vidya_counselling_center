# Social Initiatives module

The additive migration creates `social_initiatives` and `social_initiative_slugs`. Initiatives store title, unique slug, nullable media reference, short description, optional plain-text detailed content, publication state and display order. Deletion archives the initiative. Historical URLs remain reserved and redirect to the current URL while the initiative qualifies for a public detail page.

The homepage displays published initiatives with available images in display order, breaking ties by ID. It omits the section when there are no eligible entries. Overflowing cards scroll continuously and support previous and next controls, native horizontal swiping, a pause button and automatic pauses during hover or focus. Reduced motion disables autoplay. A clone used for the loop is hidden from assistive technology and excluded from keyboard navigation.

The public route is `/social-initiatives/{slug}`. Only published entries with available images and detailed content receive an Explore More link, a public detail page and a sitemap entry. Detail pages use canonical URLs and Open Graph metadata. Draft, archived and preview-only initiative routes return 404. The media library retains shared assets on replacement and archive.

The migration was applied to the local database. Tests exercised publishing and media handling in an isolated database.
