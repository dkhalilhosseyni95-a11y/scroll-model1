# NETELEC SHOP 2026

A Persian (RTL) storefront for **netelecshop.ir** — networking, fibre, CCTV and
installation-tool equipment — rebuilt as a modern React/TypeScript front end on
top of the store's existing **WordPress + WooCommerce** installation.

WordPress stays the system of record. The storefront owns presentation, the
integration layer and the customer-facing flows; it never keeps its own copy of
products, prices, stock, orders or customers.

```
┌──────────────────────────┐        ┌───────────────────────────────────────┐
│  web/  (React 19 + TS)   │        │  WordPress + WooCommerce (db + wordpress) │
│  Vite dev server :3000   │        │                                       │
│                          │        │  NETELEC theme   (delivered)          │
│  /wp-json/*  ────────────┼───────▶│  Shop Importer   (delivered)          │
│  (same-origin proxy)     │        │  NETELEC Bridge  (new, in this repo)  │
└──────────────────────────┘        └───────────────────────────────────────┘
        ▲                                          │
        └──────── WooCommerce Store API ───────────┘
              (catalogue, cart, checkout)
```

## Installable WordPress theme

The repository ships the storefront as a real, installable WordPress theme —
not an iframe around the SPA:

| file | what it is |
| --- | --- |
| `dist/netelec-theme.zip` | the complete NETELEC theme (`netelec/`, 103 files) |
| `dist/netelec-shop-importer.zip` | optional demo-catalogue importer (24 products, 18 categories, 42 images) |
| `wordpress/INSTALL-fa.md` | install guide, admin-settings map, test report and parity matrix (Persian) |

The theme's design system is **generated from the SPA**, so the two cannot drift:
`wordpress/netelec-theme/assets/css/theme-2026.css` is built from
`web/src/styles/{tokens,base,ui,layout,pages}.css`.

```bash
sh scripts/build-theme-css.sh    # regenerate the theme CSS from web/src/styles
sh scripts/build-theme-zips.sh   # rebuild dist/netelec-theme.zip + importer ZIP
```

Ported to the storefront design (markup rewritten in PHP): topbar, header,
search, actions, department nav, mega menu, mobile drawer, hero + trust strip,
all homepage sections, product cards, shop archive (breadcrumbs, filters,
toolbar, pagination) and the footer. The single product page, cart, checkout,
my-account, blog and static page templates still use the theme's previous
markup with the new tokens — the exact status is in `wordpress/INSTALL-fa.md`.

## Stack

- **Front end** — React 18, TypeScript, Vite 6, React Router 6, TanStack Query,
  Lucide icons, hand-written CSS design tokens (no UI framework).
- **Commerce** — WordPress 6.x + WooCommerce 11.x, driven entirely through the
  public **Store API** (`/wp-json/wc/store/v1`).
- **Integration** — a small WordPress plugin in `wordpress/netelec-bridge/`
  that adds customer authentication, order access, quote requests, reviews,
  payment-method discovery and nonce refresh.

## Run it

```bash
docker compose -f docker-compose.base44.yml up -d
```

The `wpcli` service provisions WordPress on first start: installs WooCommerce,
activates the NETELEC theme, the shop importer and the bridge, configures the
store (IRR, Iran, Yazd, Persian locale), imports the real 24-product catalogue
with its 18 categories, 42 images and attributes, creates the content pages and
seeds the three technical articles. That takes ~2–3 minutes; the storefront is
already serving while it finishes.

Preview: **http://localhost:3000** · WordPress admin:
`http://localhost:3000/wp-admin` (`netelec` / `netelec-dev-admin` — local
development credentials only, change them before any real deployment).

Reset everything: `docker compose -f docker-compose.base44.yml down -v`.

## Configuration

| where | variable | purpose |
| --- | --- | --- |
| `web` service | `VITE_WP_PROXY_TARGET` | WordPress origin the dev server proxies to |
| `web` service | `BASE44_PREVIEW_MODE`, `BASE44_PUBLIC_HOST_SUFFIX`, `BASE44_SANDBOX_HOST_DOMAIN`, `__VITE_ADDITIONAL_SERVER_ALLOWED_HOSTS` | passed through from the platform for the preview host/HMR |
| WordPress | `WORDPRESS_DB_*` | database connection |
| `wpcli` | `NETELEC_ADMIN_USER/PASSWORD/EMAIL`, `NETELEC_SITE_URL` | first install only |

No secret is required to boot the stack. Nothing sensitive is stored in the
repository: the database lives in a Docker volume and the storefront holds no
credentials at all.

### Connecting the real store

The public catalogue needs **no credentials** — point `VITE_WP_PROXY_TARGET` at
`https://netelecshop.ir` and the Store API answers. Two things must be handled
on the live site before switching over:

1. **Same-origin.** Keep the storefront behind a reverse proxy on the store's
   own domain (or a sub-domain with CORS + `credentials: 'include'`), otherwise
   the cart token and the auth cookies are treated as third-party.
2. **The bridge plugin.** Copy `wordpress/netelec-bridge/` to
   `wp-content/plugins/` and activate it. It uses the current user's session
   only; it needs no API keys, and it deliberately exposes no administrative
   WooCommerce operations.

For administrative automation (stock sync, bulk edits) use the WooCommerce REST
API v3 with a **read/write key scoped to a dedicated user**, stored as a secret —
never in the browser, never with administrator credentials.

## What is implemented

### Storefront (`web/src`)

| area | route | notes |
| --- | --- | --- |
| Home | `/` | hero, six department tiles, featured, real discounts (only when they exist), bestsellers, brands, three category collections, solutions, benefits, reviews, latest articles, WP-driven SEO block |
| Shop / category | `/shop`, `/category/:slug` | server-side filtering by brand, price, availability and every WooCommerce attribute; sorting; pagination; breadcrumbs; category description and sub-categories |
| Product | `/product/:slug` | gallery, live stock/price, quantity, add-to-cart or quote request, specification table built from real WooCommerce attributes, description, verified-purchase reviews, related products, Product JSON-LD |
| Cart | `/cart` | quantities, remove, coupons, totals — every number computed by WooCommerce |
| Checkout | `/checkout` | address → shipping rate → payment method → real order via Store API |
| Order confirmation | `/order-received/:id` | order number, status, lines (details when signed in) |
| Auth | `/login`, `/register`, `/forgot-password` | WooCommerce customer identity, password reset through WordPress |
| Account | `/account/:tab` | overview, orders + detail, addresses, details, password, wishlist |
| Articles | `/blog`, `/blog/:slug` | WordPress posts, reading time, related articles, Article JSON-LD |
| Pages | `/p/:slug` | about, shopping guide, shipping, returns, warranty, privacy, terms — edited in wp-admin |
| Support | `/contact`, `/faq` | real contact details, quote/contact request stored in WordPress |
| Utility | `/search`, `/wishlist`, `/compare`, `404` | wishlist and comparison persist per browser |

### Design system

Tokens live in `web/src/styles/tokens.css`: signal blue `#0757B7`, deep navy
`#10233F`, cool slate canvas `#F5F8FC`, 8-px spacing octet, Vazirmatn with a
monospace voice for SKUs and technical values, 44 px minimum touch targets,
2 px focus rings, `prefers-reduced-motion` support and logical (RTL-safe)
properties throughout.

### WordPress bridge (`wordpress/netelec-bridge/netelec-bridge.php`)

| route | method | purpose |
| --- | --- | --- |
| `/netelec/v1/settings` | GET | store name, phone, email, address, hours, currency |
| `/netelec/v1/store-nonce` | GET | Store API + `wp_rest` nonce |
| `/netelec/v1/filters` | GET | brand + attribute facets with live counts, price range |
| `/netelec/v1/locations` | GET | WooCommerce country/province list, postcode requirement |
| `/netelec/v1/payment-methods` | GET | gateways actually enabled in WooCommerce |
| `/netelec/v1/auth/login` · `register` · `logout` · `me` · `lost-password` | POST/GET | customer session |
| `/netelec/v1/account` · `/account/password` | POST | profile, addresses, password |
| `/netelec/v1/orders` · `/orders/{id}` | GET | **scoped to the signed-in customer**, ownership re-checked |
| `/netelec/v1/quote` | POST | price/stock inquiry → stored as `netelec_quote` + emailed to the store |
| `/netelec/v1/reviews` | GET/POST | approved reviews; submissions are held for moderation |
| `/netelec/v1/newsletter` | POST | newsletter opt-in stored in WordPress |
| `/wp-admin/admin-ajax.php?action=netelec_nonce` | GET | refreshes an expired REST nonce for the current cookie |

**Security model.** Customer identity is the WordPress/WooCommerce account;
every customer-scoped route resolves the user from the auth cookie and never
from a request parameter. Cookie-authenticated writes rely on WordPress' REST
nonce check (CSRF), which is never disabled. Credential endpoints are
IP-throttled, registration validates and de-duplicates accounts, password reset
always answers the same way (no account enumeration), review submissions are
moderated, and no endpoint returns another customer's data. Card data never
touches this application — payment happens in the gateway.

## Test report

Executed in this environment against the running stack (WordPress + WooCommerce
with the real 24-product catalogue). "Verified" means the flow was driven in a
browser against the live services, not inferred from code.

| # | Check | Result |
| --- | --- | --- |
| 1 | Home renders live catalogue: 6 department tiles, 24 products, 18 categories, 5 brands | **pass** |
| 2 | Brand facet changes results server-side (25 → 5 products) and the URL/filter chips follow | **pass** |
| 3 | Product page shows live price, stock, attributes and the quote flow for quote-only items | **pass** |
| 4 | Add to cart → drawer → header badge, quantity change recalculates totals on the server | **pass** |
| 5 | Checkout: address → province list from WooCommerce → shipping rate → order created (status `on-hold`, BACS, 2 × item, correct total) | **pass** |
| 6 | Order confirmation page shows the real order number and status | **pass** |
| 7 | Registration creates a WooCommerce customer, dashboard loads, orders list is empty and scoped, logout and login work | **pass** |
| 8 | Unauthenticated request to `/orders` returns 401 | **pass** |
| 9 | Articles archive + single article render WordPress content with featured images and Persian dates | **pass** |
| 10 | WordPress page (shopping guide) renders | **pass** |
| 11 | Wishlist and comparison work from the product cards; comparison table lists real attributes | **pass** |
| 12 | Mobile drawer opens, department accordion expands with child links, drawer closes | **pass** |
| 13 | Responsive: no horizontal overflow at 375 / 768 / 1280 px (the only measured difference is the RTL scrollbar gutter) | **pass** |
| 14 | No console errors or failed requests during the flows above | **pass** |

Not automatically verified: real online payment (no gateway credentials in this
environment — only direct bank transfer is configured), SMS/OTP login, and
signed-in review submission (requires a purchase, so it was left to the owner).

## Known limitations

- **SEO is client-rendered.** Titles, descriptions, canonicals, Open Graph and
  JSON-LD are all produced per route, but this is a SPA: for guaranteed
  crawlability of product and article pages, either deploy the storefront behind
  a prerenderer (Vite SSR / a static prerender step) or keep the SEO-critical
  routes on WordPress. This is a deployment decision, not something to assume
  away.
- **Catalogue size.** The owner's importer ships 24 curated products (4 per
  department). The brief's target of 36 needs 12 more products with verified
  models, prices and stock — deliberately not invented here.
- **Quote-only catalogue.** Most products have no published price, so add-to-cart
  and checkout are only exercised by products the owner prices in WooCommerce.
  The quote-request flow is the primary conversion path for the rest.
- **No online payment gateway** is configured; checkout uses WooCommerce's bank
  transfer gateway. Connect the store's real gateway in WooCommerce → Settings →
  Payments; the storefront reads the available methods automatically.
- **No customer reviews yet** — none are fabricated. The UI shows an honest empty
  state until real, approved reviews exist.
- **Policies** (returns, warranty, shipping terms) are placeholders the owner
  must replace with approved text in wp-admin; contact details come from the
  store's published information (phone `09030283376`, email, Yazd).
- **Home page makes ~14 API calls** (several product rails). Fine locally; for
  production, collapse them into one aggregated endpoint or cache at the edge.
- Wishlist and comparison are per-browser (localStorage), not per-account.
- `docker-compose.base44.yml`, `.base44/environment.json` and `AGENTS.md` were
  written into this repository because the environment tooling was not available
  in this session; move them to the environment repository when it is.

## Repository layout

```
docker-compose.base44.yml     dev stack (db, wordpress, wpcli, web)
scripts/wp-setup.sh           idempotent WordPress/WooCommerce provisioner
wordpress/netelec-theme/      the store's existing theme (as delivered)
wordpress/netelec-shop-importer/  the store's importer + 24 product images
wordpress/netelec-bridge/     new integration plugin (auth, orders, quotes…)
web/                          React/TypeScript storefront
```
