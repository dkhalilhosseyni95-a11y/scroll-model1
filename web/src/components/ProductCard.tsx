import { Link } from 'react-router-dom'
import { ArrowLeft, Heart, ShoppingCart, Star } from 'lucide-react'
import {
  isQuoteOnly,
  mediaUrl,
  productAttribute,
  productBrand,
  type StoreProduct,
} from '../lib/api'
import { discountPercent, faNum, money, stripHtml } from '../lib/format'
import { useAddToCart } from '../lib/queries'
import { useShop } from '../lib/shop'

const SPEC_KEYS = ['pa_port-count', 'pa_wifi-standard', 'pa_poe', 'pa_cable-category', 'pa_camera-resolution', 'pa_rack-size', 'pa_tool-type']

export function Price({ product, size = 'md' }: { product: StoreProduct; size?: 'md' | 'lg' }) {
  if (isQuoteOnly(product)) {
    return <span className="price__quote">استعلام قیمت</span>
  }
  const current = money(product.prices)
  const regular = product.prices.regular_price
    ? Number(product.prices.regular_price) / Math.pow(10, product.prices.currency_minor_unit)
    : null
  const sale = Number(product.prices.price) / Math.pow(10, product.prices.currency_minor_unit)
  const hasDiscount = regular !== null && sale < regular
  return (
    <div className="price" style={size === 'lg' ? { gap: 2 } : undefined}>
      {hasDiscount && <span className="price__old">{faNum(regular!)} ریال</span>}
      <span className="price__now">{current}</span>
    </div>
  )
}

export function Rating({ average, count }: { average: number; count: number }) {
  if (!count) return <span className="rating__empty">بدون امتیاز</span>
  return (
    <span className="rating" aria-label={`امتیاز ${average} از ۵ بر اساس ${count} دیدگاه`}>
      <Star size={12} fill="currentColor" aria-hidden="true" />
      <span className="mono">{faNum(average)}</span>
      <span>({faNum(count)})</span>
    </span>
  )
}

export function ProductCard({ product }: { product: StoreProduct }) {
  const { isWished, toggleWishlist, isCompared, toggleCompare, setCartOpen, toast } = useShop()
  const addToCart = useAddToCart()
  const quoteOnly = isQuoteOnly(product)
  const discount = discountPercent(product.prices)
  const image = mediaUrl(product.images?.[0]?.src)
  const brand = productBrand(product)
  const specs = SPEC_KEYS.map((key) => productAttribute(product, key)).filter(Boolean).slice(0, 2)
  const outOfStock = !product.is_in_stock

  const handleAdd = async () => {
    if (quoteOnly || !product.is_purchasable || outOfStock) return
    try {
      await addToCart.mutateAsync({ id: product.id, quantity: product.add_to_cart?.minimum || 1 })
      toast(`«${product.name}» به سبد خرید اضافه شد.`)
      setCartOpen(true)
    } catch (error) {
      toast(error instanceof Error ? error.message : 'افزودن به سبد ناموفق بود.', 'error')
    }
  }

  return (
    <article className="pcard">
      <Link className="pcard__media" to={`/product/${product.slug}`} aria-label={product.name}>
        {image ? (
          <img src={image} alt={product.images?.[0]?.alt || product.name} loading="lazy" width={700} height={700} />
        ) : (
          <span className="skeleton" style={{ width: '100%', height: '100%' }} />
        )}
        <div className="pcard__badges">
          {discount ? <span className="badge badge--sale">{faNum(Math.round(discount))}٪ تخفیف</span> : null}
          {outOfStock && <span className="badge badge--out">ناموجود</span>}
          {quoteOnly && !outOfStock && <span className="badge badge--quote">استعلامی</span>}
        </div>
      </Link>

      <div className="pcard__tools">
        <button
          type="button"
          className="pcard__tool"
          aria-pressed={isWished(product.id)}
          aria-label={isWished(product.id) ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها'}
          onClick={() => toggleWishlist(product.id)}
        >
          <Heart size={15} fill={isWished(product.id) ? 'currentColor' : 'none'} />
        </button>
        <button
          type="button"
          className="pcard__tool"
          aria-pressed={isCompared(product.id)}
          aria-label={isCompared(product.id) ? 'حذف از مقایسه' : 'افزودن به مقایسه'}
          onClick={() => toggleCompare(product.id)}
        >
          <Star size={15} fill={isCompared(product.id) ? 'currentColor' : 'none'} />
        </button>
      </div>

      <div className="pcard__body">
        <div className="pcard__brand">
          {brand && <span>{brand}</span>}
          {product.sku && <span className="mono" dir="ltr" style={{ fontSize: 10, color: 'var(--c-faint)' }}>{product.sku}</span>}
        </div>

        <Link className="pcard__title" to={`/product/${product.slug}`}>
          {product.name}
        </Link>

        {specs.length > 0 && (
          <div className="pcard__specs">
            {specs.map((spec) => (
              <span className="chip" key={spec}>{spec}</span>
            ))}
          </div>
        )}

        <div className="pcard__foot">
          <Price product={product} />
          {quoteOnly ? (
            <Link className="pcard__add" to={`/product/${product.slug}#quote`} aria-label="استعلام قیمت">
              <ArrowLeft size={17} />
            </Link>
          ) : (
            <button
              type="button"
              className="pcard__add"
              onClick={handleAdd}
              disabled={addToCart.isPending || outOfStock}
              aria-label="افزودن به سبد خرید"
            >
              {addToCart.isPending ? <span className="spinner spinner--dark" /> : <ShoppingCart size={15} />}
              <span>افزودن به سبد</span>
            </button>
          )}
        </div>
      </div>
    </article>
  )
}

export function ProductGrid({ products }: { products: StoreProduct[] }) {
  return (
    <div className="grid grid--products">
      {products.map((product) => (
        <ProductCard key={product.id} product={product} />
      ))}
    </div>
  )
}

export function productSummary(product: StoreProduct): string {
  return stripHtml(product.short_description).slice(0, 140)
}
