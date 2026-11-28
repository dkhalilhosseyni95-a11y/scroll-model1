/** Persian formatting helpers. Numbers, money and dates are presented in fa-IR. */

const faNumber = new Intl.NumberFormat('fa-IR')

export function faNum(value: number | string): string {
  const num = typeof value === 'string' ? Number(value) : value
  if (!Number.isFinite(num)) return '۰'
  return faNumber.format(num)
}

export function faPercent(value: number): string {
  return `${faNum(Math.round(value))}٪`
}

type PriceLike = {
  price: string
  regular_price?: string
  sale_price?: string
  currency_minor_unit: number
  currency_symbol?: string
  price_range?: { min_amount: string; max_amount: string } | null
} | null | undefined

function toMajor(amount: string | undefined, minorUnit: number): number | null {
  if (amount === undefined || amount === null || amount === '') return null
  const raw = Number(amount)
  if (!Number.isFinite(raw)) return null
  return raw / Math.pow(10, minorUnit || 0)
}

/** Unit label follows the store currency configured in WooCommerce (IRR → ریال). */
export const CURRENCY_UNIT = 'ریال'

export function money(prices: PriceLike): string | null {
  if (!prices) return null
  const minorUnit = prices.currency_minor_unit ?? 0
  const range = prices.price_range
  if (range?.min_amount && range?.max_amount) {
    const min = toMajor(range.min_amount, minorUnit)
    const max = toMajor(range.max_amount, minorUnit)
    if (min !== null && max !== null) return `${faNum(min)} تا ${faNum(max)} ${CURRENCY_UNIT}`
  }
  const value = toMajor(prices.price, minorUnit)
  if (value === null) return null
  return `${faNum(value)} ${CURRENCY_UNIT}`
}

export function amount(prices: PriceLike): number | null {
  if (!prices) return null
  return toMajor(prices.price, prices.currency_minor_unit ?? 0)
}

/** Discount percentage when a sale price is genuinely lower than the regular one. */
export function discountPercent(prices: PriceLike): number | null {
  if (!prices) return null
  const minorUnit = prices.currency_minor_unit ?? 0
  const regular = toMajor(prices.regular_price, minorUnit)
  const sale = toMajor(prices.sale_price || prices.price, minorUnit)
  if (!regular || !sale || sale >= regular) return null
  return ((regular - sale) / regular) * 100
}

export function formatDate(iso?: string): string {
  if (!iso) return ''
  const date = new Date(iso)
  if (Number.isNaN(date.getTime())) return ''
  return new Intl.DateTimeFormat('fa-IR', { year: 'numeric', month: 'long', day: 'numeric' }).format(date)
}

export function readingTime(html: string): string {
  const text = html.replace(/<[^>]+>/g, ' ')
  const words = text.trim().split(/\s+/).filter(Boolean).length
  const minutes = Math.max(1, Math.round(words / 200))
  return `${faNum(minutes)} دقیقه مطالعه`
}

export function stripHtml(html?: string | null): string {
  if (!html) return ''
  return html
    .replace(/<[^>]+>/g, ' ')
    .replace(/&nbsp;/g, ' ')
    .replace(/&amp;/g, '&')
    .replace(/&quot;/g, '"')
    .replace(/&#8217;/g, '’')
    .replace(/\s+/g, ' ')
    .trim()
}

export function excerpt(html: string | undefined, length = 160): string {
  const text = stripHtml(html)
  return text.length > length ? `${text.slice(0, length).trim()}…` : text
}

export function normalizePhone(phone: string): string {
  const digits = phone.replace(/\D/g, '')
  return digits.startsWith('0') ? digits : `0${digits}`
}
