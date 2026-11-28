/**
 * API layer.
 *
 * Everything the storefront knows about products, categories, stock, prices,
 * carts, orders and customers comes from the WordPress/WooCommerce install
 * behind these endpoints — there is no local copy of the catalog.
 *
 *   /wp-json/wc/store/v1/*   WooCommerce Store API (public catalog + cart + checkout)
 *   /wp-json/netelec/v1/*    NETELEC bridge (auth, customer orders, quotes, reviews)
 *   /wp-json/wp/v2/*         WordPress core REST (articles, pages)
 */

export const STORE = '/wp-json/wc/store/v1'
export const BRIDGE = '/wp-json/netelec/v1'
export const WP = '/wp-json/wp/v2'

const CART_TOKEN_KEY = 'netelec_cart_token'
const WP_NONCE_KEY = 'netelec_wp_nonce'

export class ApiError extends Error {
  status: number
  code?: string
  constructor(message: string, status: number, code?: string) {
    super(message)
    this.status = status
    this.code = code
  }
}

/* -------------------------------------------------------------- media helpers */

const MEDIA_PREFIXES = ['/wp-content/', '/wp-includes/']

/**
 * WordPress returns absolute media URLs built from its own site URL. The
 * storefront is served from a different origin, so absolute URLs would point at
 * the WordPress container. Keep the path and let the same-origin proxy resolve it.
 */
export function mediaUrl(url?: string | null): string {
  if (!url) return ''
  try {
    const parsed = new URL(url, window.location.origin)
    if (MEDIA_PREFIXES.some((prefix) => parsed.pathname.startsWith(prefix))) {
      return parsed.pathname + parsed.search
    }
    return parsed.toString()
  } catch {
    return url
  }
}

/** Rewrite absolute WordPress media URLs inside rendered HTML. */
export function fixHtml(html?: string | null): string {
  if (!html) return ''
  return html.replace(
    /https?:\/\/[^\s"'<>]+\/(wp-content\/[^\s"'<>]+)/g,
    (_match, path: string) => '/' + path,
  )
}

/* ---------------------------------------------------------------- nonce state */

let storeNonce: string | null = null
let wpNonce: string | null = localStorage.getItem(WP_NONCE_KEY)
let nonceRequest: Promise<void> | null = null

function setWpNonce(nonce?: string | null) {
  if (!nonce) return
  wpNonce = nonce
  localStorage.setItem(WP_NONCE_KEY, nonce)
}

export function getWpNonce(): string | null {
  return wpNonce
}

export function getCartToken(): string | null {
  return localStorage.getItem(CART_TOKEN_KEY)
}

function setCartToken(token: string | null) {
  if (!token) return
  localStorage.setItem(CART_TOKEN_KEY, token)
}

async function loadNonce(force = false): Promise<void> {
  if (storeNonce && !force) return
  if (nonceRequest) return nonceRequest
  nonceRequest = (async () => {
    const res = await fetch(`${BRIDGE}/store-nonce`, { credentials: 'include' })
    if (!res.ok) throw new ApiError('اتصال به فروشگاه برقرار نشد.', res.status)
    const data = (await res.json()) as { nonce: string; wpNonce: string }
    storeNonce = data.nonce
    setWpNonce(data.wpNonce)
  })().finally(() => {
    nonceRequest = null
  })
  return nonceRequest
}

/* -------------------------------------------------------------------- fetching */

type RequestOptions = {
  method?: string
  body?: unknown
  signal?: AbortSignal
  headers?: Record<string, string>
}

async function parse(res: Response) {
  const text = await res.text()
  if (!text) return null
  try {
    return JSON.parse(text)
  } catch {
    return text
  }
}

/** WooCommerce Store API request (cart nonce + cart token handled here). */
export async function store<T>(path: string, options: RequestOptions = {}): Promise<T> {
  await loadNonce()

  const send = async (): Promise<Response> => {
    const headers: Record<string, string> = { ...(options.headers || {}) }
    headers['Nonce'] = storeNonce || ''
    headers['X-WC-Store-API-Nonce'] = storeNonce || ''
    const token = getCartToken()
    if (token) headers['Cart-Token'] = token
    if (options.body !== undefined) headers['Content-Type'] = 'application/json'
    return fetch(STORE + path, {
      method: options.method || 'GET',
      credentials: 'include',
      headers,
      body: options.body !== undefined ? JSON.stringify(options.body) : undefined,
      signal: options.signal,
    })
  }

  let res = await send()
  if (res.status === 403) {
    // Nonces expire; refresh once and replay the request.
    storeNonce = null
    await loadNonce(true)
    res = await send()
  }

  setCartToken(res.headers.get('Cart-Token') || res.headers.get('cart-token'))

  const data = await parse(res)
  if (!res.ok) {
    const message =
      (data && typeof data === 'object' && (data as any).message) || 'درخواست به فروشگاه ناموفق بود.'
    throw new ApiError(message, res.status, (data as any)?.code)
  }
  return data as T
}

/**
 * Refresh the `wp_rest` nonce from a plain admin-ajax endpoint. This runs outside
 * the REST cookie check, so it can read the session cookie that REST would have
 * rejected when the nonce went stale.
 */
async function refreshWpNonce(): Promise<string | null> {
  try {
    const res = await fetch('/wp-admin/admin-ajax.php?action=netelec_nonce', {
      credentials: 'include',
    })
    if (!res.ok) return null
    const data = (await res.json()) as { nonce?: string }
    if (data?.nonce) {
      setWpNonce(data.nonce)
      return data.nonce
    }
  } catch {
    /* offline — leave the session as it is */
  }
  return null
}

/**
 * NETELEC bridge request (cookie auth + wp_rest nonce).
 *
 * `anonymous` skips the nonce entirely: sign-in/registration must not be blocked
 * by a stale nonce left over from a previous session.
 */
export async function bridge<T>(
  path: string,
  options: RequestOptions & { anonymous?: boolean } = {},
): Promise<T> {
  const send = (nonce: string | null) => {
    const headers: Record<string, string> = { ...(options.headers || {}) }
    if (nonce) headers['X-WP-Nonce'] = nonce
    if (options.body !== undefined) headers['Content-Type'] = 'application/json'
    return fetch(BRIDGE + path, {
      method: options.method || 'GET',
      credentials: 'include',
      headers,
      body: options.body !== undefined ? JSON.stringify(options.body) : undefined,
      signal: options.signal,
    })
  }

  let res = await send(options.anonymous ? null : wpNonce)

  if (!res.ok && res.status === 403 && !options.anonymous) {
    // Stale nonce: fetch a fresh one for the current cookie and replay once.
    const fresh = await refreshWpNonce()
    if (fresh) res = await send(fresh)
  }

  const data = await parse(res)
  if (!res.ok) {
    const message =
      (data && typeof data === 'object' && (data as any).message) || 'درخواست ناموفق بود.'
    throw new ApiError(message, res.status, (data as any)?.code)
  }
  return data as T
}

export function rememberNonce(nonce?: string | null) {
  setWpNonce(nonce)
}

/** WordPress core REST request (posts, pages, media). */
export async function wp<T>(path: string, signal?: AbortSignal): Promise<T> {
  const res = await fetch(WP + path, { credentials: 'include', signal })
  const data = await parse(res)
  if (!res.ok) throw new ApiError('دریافت محتوا ناموفق بود.', res.status)
  return data as T
}

/* ---------------------------------------------------------------------- types */

export interface StoreImage {
  id: number
  src: string
  thumbnail: string
  srcset: string
  sizes: string
  name: string
  alt: string
}

export interface StorePrices {
  price: string
  regular_price: string
  sale_price: string
  currency_code: string
  currency_symbol: string
  currency_minor_unit: number
  currency_prefix?: string
  currency_suffix?: string
  price_range?: { min_amount: string; max_amount: string } | null
}

export interface StoreAttribute {
  id: number
  name: string
  taxonomy: string | null
  has_variations: boolean
  terms: { id: number; name: string; slug: string }[]
}

export interface StoreProduct {
  id: number
  name: string
  slug: string
  type: string
  permalink: string
  sku: string
  short_description: string
  description: string
  on_sale: boolean
  prices: StorePrices
  price_html: string
  average_rating: string
  review_count: number
  images: StoreImage[]
  categories: { id: number; name: string; slug: string }[]
  brands?: { id: number; name: string; slug: string; link: string }[]
  attributes: StoreAttribute[]
  is_in_stock: boolean
  is_purchasable: boolean
  stock_availability: { text: string; class: string }
  add_to_cart: { text: string; description: string; minimum: number; maximum: number; multiple_of: number }
  has_options?: boolean
  meta_data?: { id: number; key: string; value: string }[]
}

export interface StoreCategory {
  id: number
  name: string
  slug: string
  parent: number
  description: string
  count: number
  image: StoreImage | null
  menu_order: number
}

export interface CartItem {
  key: string
  id: number
  name: string
  quantity: number
  permalink?: string
  images: StoreImage[]
  prices: StorePrices
  totals: {
    line_subtotal: string
    line_total: string
    currency_minor_unit: number
    currency_symbol: string
  }
  variation: { attribute: string; value: string }[]
}

export interface CartTotals {
  total_items: string
  total_items_tax: string
  total_fees: string
  total_discount: string
  total_shipping: string
  total_shipping_tax: string
  total_tax: string
  total_price: string
  currency_code: string
  currency_symbol: string
  currency_minor_unit: number
}

export interface ShippingRate {
  rate_id: string
  name: string
  description: string
  delivery_time: string
  price: string
  currency_minor_unit: number
}

export interface ShippingPackage {
  package_id: number
  name: string
  shipping_rates: ShippingRate[]
}

export interface Cart {
  items: CartItem[]
  coupons: { code: string; totals: { total_discount: string } }[]
  totals: CartTotals
  shipping_rates: ShippingPackage[]
  needs_shipping: boolean
  items_count: number
  errors: { code: string; message: string }[]
  billing_address: Address
  shipping_address: Address
}

export interface Address {
  first_name: string
  last_name: string
  company: string
  address_1: string
  address_2: string
  city: string
  state: string
  postcode: string
  country: string
  email?: string
  phone: string
}

export interface StoreBrand {
  name: string
  image: string
  url: string
}

export interface StoreSettings {
  name: string
  description: string
  phone: string
  email: string
  address: string
  hours: string
  currency: string
  currencySymbol: string
  postsPerPage: number
  paymentGatewaysConfigured: boolean
  /** Hero background image managed in the theme settings panel. */
  heroBg?: string
  /** Background position chosen in the theme settings panel. */
  heroBgPosition?: 'center' | 'top' | 'bottom' | 'left' | 'right'
  /** Dark overlay strength (0–95) over the hero image. */
  heroBgOverlay?: number
  /** Main shop categories, in the order set in the theme settings panel. */
  shopCategories?: string[]
  /** Brand tiles managed in the theme settings panel. */
  brands?: StoreBrand[]
}

/** Address shape returned by the NETELEC bridge (camelCase). */
export interface CustomerAddress {
  firstName: string
  lastName: string
  company: string
  address1: string
  address2: string
  city: string
  state: string
  postcode: string
  country: string
  phone: string
  email?: string
}

export interface Customer {
  id: number
  name: string
  firstName: string
  lastName: string
  email: string
  phone: string
  registered: string
  billing: CustomerAddress
  shipping: CustomerAddress
}

export interface CustomerOrderItem {
  id: number
  productId: number
  name: string
  quantity: number
  total: number
  slug: string
  image: string
}

export interface CustomerOrder {
  id: number
  number: string
  status: string
  statusLabel: string
  date: string
  total: number
  subtotal: number
  shippingTotal: number
  currency: string
  paymentMethod: string
  customerNote: string
  items: CustomerOrderItem[]
  billing: string
  shipping: string
  trackingNote?: string
}

export interface FilterGroup {
  taxonomy: string
  label: string
  terms: { id: number; slug: string; name: string; count: number }[]
}

export interface FiltersResponse {
  groups: FilterGroup[]
  price: { min: number; max: number }
}

export interface Review {
  id: number
  author: string
  date: string
  content: string
  rating: number
}

/** Approved product review with its product, for the homepage testimonial strip. */
export interface FeaturedReview extends Review {
  productId: number
  productName: string
  productSlug: string
}

export interface WpPost {
  id: number
  slug: string
  date: string
  modified: string
  title: { rendered: string }
  excerpt: { rendered: string }
  content: { rendered: string }
  _embedded?: Record<string, any>
}

export interface WpPage {
  id: number
  slug: string
  title: { rendered: string }
  content: { rendered: string }
  excerpt: { rendered: string }
}

/* -------------------------------------------------------------- query helpers */

export function buildQuery(params: Record<string, string | number | boolean | undefined | null>): string {
  const search = new URLSearchParams()
  Object.entries(params).forEach(([key, value]) => {
    if (value === undefined || value === null || value === '' || value === false) return
    search.set(key, String(value))
  })
  const query = search.toString()
  return query ? `?${query}` : ''
}

export function productBrand(product: StoreProduct): string {
  if (product.brands?.length) return product.brands[0].name
  const attribute = product.attributes?.find((item) => item.taxonomy === 'pa_brand')
  if (attribute?.terms?.length) return attribute.terms[0].name
  return ''
}

export function productAttribute(product: StoreProduct, taxonomy: string): string {
  const attribute = product.attributes?.find((item) => item.taxonomy === taxonomy)
  return attribute?.terms?.map((term) => term.name).join(' / ') || ''
}

/**
 * A product is "quote only" when the store has not published a price for it.
 * WooCommerce still reports a `0` price for those records, but its price HTML is
 * replaced by the store's own quote notice, so that is the reliable signal.
 */
export function isQuoteOnly(product: StoreProduct): boolean {
  if (!product.prices) return true
  if (product.price_html?.includes('netelec-quote-price')) return true
  if (!product.prices.price || product.prices.price === '0') return true
  return !product.is_purchasable
}

export function productImage(product: StoreProduct): string {
  return mediaUrl(product.images?.[0]?.src) || ''
}
