# AGENTS.md — NETELEC SHOP

Operational notes for anyone (human or agent) working in this repository. Only the
non-obvious things live here; manifests already describe the obvious.

## What runs where

`docker-compose.base44.yml` starts three services:

| service | role |
| --- | --- |
| `db` | MariaDB 11, the WooCommerce database |
| `wordpress` | WordPress 6.x + WooCommerce + the NETELEC theme, host port **3000** |
| `wpcli` | one-shot provisioner (`scripts/wp-setup.sh`), exits when done |

The site is plain WordPress: every page (homepage, shop, product, cart,
checkout, account, blog, contact) is rendered by the theme's PHP templates.
`./web` is **not** served any more — it is kept only as the design source that
`scripts/build-theme-css.sh` compiles into the theme stylesheet, and the
`netelec-bridge` plugin is a leftover for that old headless client. Nothing in
the live site calls it.

`scripts/mu-plugins/netelec-preview-urls.php` is mounted into
`wp-content/mu-plugins` for the sandbox only: the preview proxy replaces the
`Host` header, so the plugin rewrites generated URLs to root-relative paths.
It is never shipped in `dist/*.zip`.

## Setup order (and why)

1. `wordpress` writes `wp-config.php` on first boot; `wpcli` waits for that file
   and for the database, then installs core, WooCommerce, activates the theme,
   the shop importer and the bridge, configures the store, and finally runs the
   catalog import.
2. The import only runs when fewer than 24 products are published — it is
   idempotent and never deletes anything, so re-running the provisioner is safe.
3. **Tools → ایمپورت نت‌الک** (the `netelec-shop-importer` plugin) is the
   one-click site builder for a real host: it imports the catalogue, creates
   every page, both menus, the static front page, the blog posts and the store
   settings (currency, country, reviews, bank-transfer gateway, Iran shipping
   zone) and installs the Persian language packs. Its "جایگزینی کامل" checkbox
   deletes only records carrying the importer's own meta keys and rebuilds them;
   products created by hand are never touched. `netelec_create_pages()`,
   `netelec_seed_demo_posts()` and `netelec_catalog_guides()` come from the
   theme, so the theme must be active first.
3. `wpcli` runs as root (it must write uploads) and chowns
   `wp-content/uploads` to `www-data` at the end. WordPress itself runs as
   `www-data`.

## Gotchas that cost time

- **Compose interpolates `$` inside `WORDPRESS_CONFIG_EXTRA`.** Writing
  `$_SERVER['HTTPS']` there becomes `['HTTPS']` and fatals. The official image
  already derives HTTPS from `X-Forwarded-Proto`, so do not re-add it. Use `$$`
  if a PHP `$` is ever needed.
- **Store API brand filtering is not an attribute filter.** Brands are the
  native `product_brand` taxonomy and must be filtered with `brand=<term_id>`;
  `attributes[0][attribute]=product_brand` is silently ignored. Every other
  facet uses `attributes[i][attribute]=pa_*&attributes[i][term_id]=…`.
- **Quote-only products report `price: "0"`, not `""`.** They are detected by
  the store's own price HTML (`netelec-quote-price`) or `is_purchasable=false`.
  Do not treat a `0` price as free — see `isQuoteOnly()` in `web/src/lib/api.ts`.
- **WordPress REST cookie auth requires a nonce.** With an auth cookie but a
  stale `X-WP-Nonce`, WordPress answers 403 *"Cookie check failed"*; with no
  nonce at all it forces the user to `0`. Sign-in and registration therefore
  call the bridge with `anonymous: true`, and every other bridge call retries
  once after refreshing the nonce from
  `/wp-admin/admin-ajax.php?action=netelec_nonce` (registered by the bridge
  plugin, outside the REST cookie check).
- **Media URLs are absolute to WordPress' own site URL** (`http://localhost:3000`).
  The storefront strips that origin in `mediaUrl()`/`fixHtml()` so images load
  through the same-origin proxy. Never hardcode a sandbox host anywhere.
- **Iran requires a postcode at checkout.** The checkout reads
  `postcodeRequired` from `/netelec/v1/locations`, which asks WooCommerce's own
  address fields, instead of assuming.
- The store currency is **IRR**; the UI prints "ریال" and Persian digits.
- WooCommerce screens (login, cart, checkout, account) are translated by the
  `fa_IR` language packs, not by theme templates. `wp language core install
  fa_IR --activate` plus `wp language plugin install woocommerce fa_IR` in the
  sandbox; the importer attempts the same on a real host. Without them those
  screens fall back to English.
- The account area is a two-column flex layout (260px nav + content). It was a
  CSS grid and the nav/content columns collapsed; keep it flexbox.

## The WordPress theme mirrors the SPA design

- `wordpress/netelec-theme/assets/css/theme-2026.css` is **generated** — never
  edit it. It is the concatenation of `web/src/styles/{tokens,base,ui,layout,pages}.css`
  (font URLs rewritten to `../fonts/`). After changing any SPA stylesheet run
  `sh scripts/build-theme-css.sh`; `assets/css/compat.css` holds the
  WordPress-only bridge rules and is edited by hand.
- Theme markup for the ported surfaces copies the React DOM class for class, so
  a design change belongs in the SPA CSS and flows into the theme.
- The theme prints `dir="rtl"` itself (`header.php`): WordPress only emits it
  when the `fa_IR` language pack is installed, and without it the whole layout
  renders mirrored. The provisioner installs the pack, but the theme must not
  depend on that.
- Homepage sections are ordered by the `home_order`/`home_enabled` options.
  `inc/setup.php` migrates the old default order to the storefront order once
  (`netelec_home_sections_version`); a layout the owner arranged by hand is left
  alone. Bump `NETELEC_VERSION` when changing the default order again.
- `dist/*.zip` are build outputs of `scripts/build-theme-zips.sh`; rebuild them
  after any theme change (`unzip` is not installed — the script uses Python).

## Verifying a change

```bash
# API smoke checks (no browser needed)
curl -s "http://localhost:3000/wp-json/wc/store/v1/products?per_page=1" | head -c 200
curl -s http://localhost:3000/wp-json/netelec/v1/settings
curl -s http://localhost:3000/wp-json/netelec/v1/filters | head -c 200

# typecheck the storefront
docker compose -f docker-compose.base44.yml exec -T web npx tsc --noEmit

# provisioner log / idempotency check
docker compose -f docker-compose.base44.yml run --rm wpcli
```

To test cart and checkout you need a product with a real price. Create a
throwaway one, run the flow, then delete it again — the shipped catalogue is
quote-only and must stay that way:

```bash
docker compose -f docker-compose.base44.yml run --rm --entrypoint sh wpcli -c \
  "wp --allow-root eval '\$p=new WC_Product_Simple();\$p->set_name(\"QA\");\$p->set_sku(\"QA-1\");\$p->set_regular_price(\"1000000\");\$p->set_status(\"publish\");echo \$p->save();'"
```

## Resetting

`docker compose -f docker-compose.base44.yml down -v` drops the database and
WordPress volumes; the next `up` re-provisions and re-imports from scratch
(about 2–3 minutes, mostly the WooCommerce download).
