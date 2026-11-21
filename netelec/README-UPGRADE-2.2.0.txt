NETELEC theme - layout/carousel update 2.2.0

Changes:
- Homepage product sections are now horizontally scrollable carousels with next/previous controls and scroll-snap.
- Product card widths are fixed to 4 visible desktop / 3 tablet / 2 mobile, with a swipe-friendly mobile mode on narrow screens.
- Cards are flex columns to align card actions and prevent titles from breaking grid sizing.
- The section carousel controls use native buttons with labels and are dependency-free.

Install:
1. Backup the current website and theme.
2. Appearance > Themes > Add New Theme > Upload Theme, upload this ZIP, and install.
3. Activate only after verifying on staging/backup.

Important:
This package is syntax-checked but has not been tested in a live WordPress/WooCommerce installation.
Page content (About, Contact, Privacy, Terms, Returns, etc.) is edited through Pages > Edit in WordPress.


NETELEC theme - hotfix 2.2.1
- Fixed a PHP block-boundary error that caused raw carousel index/id statements to print in the front end.
- Added explicit grid sizing and responsive breakpoints for related/upsell product cards to prevent collapsing widths.
- Cache version bumped to 2.2.1.
- Note: This patch is source-level tested only; production performance depends on host, plugins, database, caching and media.
