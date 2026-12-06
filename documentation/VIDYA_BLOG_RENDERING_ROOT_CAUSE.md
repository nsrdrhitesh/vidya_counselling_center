# Blog rendering root cause

The [published IQ article](https://www.vidyacounselling.com/blog/iq-testing-in-children) contains U+00A0 non-breaking spaces between most words, including across inline formatting. An ordinary paragraph becomes a sequence with very few valid line breaks. The original body style set font size and line height and had no fallback for an oversized token. On a narrow reading column, the browser could lay out text outside the intended column.

The editorial flow uses Quill semantic HTML, Symfony sanitization, the stored `body_html` value, and Blade output. Quill’s whitespace representation can carry into stored and published HTML. The older article template rendered the stored string directly. The publication issue is observable in the actual public markup.

## Correction

- Normalize U+00A0 and U+202F in HTML text nodes during sanitization and public rendering. Code and preformatted content keep their whitespace.
- Render stored rich text through a reusable Blade component without rewriting existing records. The existing sanitizer still controls elements, URLs and attributes when saving.
- Give prose normal word boundaries and allow unusually long tokens to wrap. Contain tables in labeled, focusable scroll regions. Keep images within the reading width.
- Keep semantic lists, emphasis, links, headings, quotations, tables, captions and other supported markup. The editor carries existing table markup through its clipboard and save pipeline.

The feature regression covers legacy spacing, body markup, contents links, table regions, and sanitizer behavior. The fixture verifies that rendering leaves the stored body intact.

The live IQ article body contained 1,659 non-breaking spaces. The rendered local copy contains zero. That public article has no table, so table and long-token behavior is verified separately with representative fixtures.
