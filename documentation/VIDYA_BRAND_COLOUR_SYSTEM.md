# Modern Green Editorial colour system

The repository logo and the published logo have the same colour distribution. Sampling the PNGs every two pixels identified a pale blue ground **#D9EEFA**, a mid-tone ring **#78ACCA**, a blue wordmark **#2977A4**, and a soft highlight **#92BFD8**. The frequent dark contour colour was **#2B3D51**. The current logo and favicon use the original image.

The artwork’s dominant hues are blue and slate. The green interface follows the same light, mid-tone, saturated, and dark hierarchy, with the green values adjusted by role for legibility. The logo keeps its source colours. This is a green adaptation of the logo’s tonal structure.

| Role | Token | Value | Use |
| --- | --- | --- | --- |
| Primary | `--brand-primary` | `#286044` | Links, active navigation and primary buttons |
| Dark | `--brand-primary-dark` | `#183D2C` | Major headings, footer and hover states |
| Supporting | `--brand-supporting` | `#70987C` | Editorial rules, accents and borders |
| Light | `--brand-primary-light` | `#DCEEE0` | Soft highlights and footer links |
| Accent | `--brand-accent` | `#A6C4AE` | Quiet accent surfaces |
| Warm white | `--surface-primary` | `#FFFEFA` | Navigation, cards and forms |
| Pale green | `--surface-secondary` | `#EDF5ED` | Introductions and chapter backgrounds |
| Body | `--text-primary` | `#2B3D51` | Main copy |
| Secondary text | `--text-secondary` | `#475A51` | Introductions, supporting copy and metadata |
| Subtle border | `--border-subtle` | `#CEDED0` | Rules, cards and fields |
| Focus | `--focus-ring` | `#286044` | Keyboard focus on light surfaces |

White text on the primary button measures **7.38:1**. Primary green and secondary text on the pale green surface each measure **6.63:1**. Pale green text on the dark footer measures **9.96:1**.

The palette is centralized in `public/css/public-refresh.css`. Section motion uses short opacity and transform transitions. Reduced-motion settings disable the entrances and hover movement. A CMS-selected hero photo stays visible at its full aspect ratio. When no image is selected, the hero offers direct links to the published services.
