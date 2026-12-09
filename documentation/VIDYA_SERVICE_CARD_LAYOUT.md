# Service card layout

The homepage, services index and related-services section use one Blade component. Desktop rows distribute cards evenly with a maximum of four per row.

| Count | Desktop rows |
| --- | --- |
| 1–4 | One row |
| 5 | 3 + 2 |
| 6 | 3 + 3 |
| 7 | 4 + 3 |
| 8 | 4 + 4 |
| 9 | 3 + 3 + 3 |

Larger counts use the fewest possible rows and keep their sizes within one card of each other. Tablet layouts use two columns and mobile uses one. Cards share an image slot when their collection contains images, align their links at the bottom, and display up to four lines of preview text. The preview uses a word-boundary cutoff near 280 characters. Stored descriptions remain available in full on their detail pages.

The homepage renders the full Services section once. A valid admin-configured hero portrait places it immediately before the footer. Without an available portrait it appears near the hero, after Social Initiatives when that slider is present.
