import { useEffect, useMemo, useState } from 'react'
import { Link, useParams } from 'react-router-dom'
import {
  BadgeCheck,
  CheckCircle2,
  GitCompare,
  Heart,
  Package,
  ShieldCheck,
  ShoppingCart,
  Star,
  Truck,
} from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { Price, ProductGrid, Rating } from '../components/ProductCard'
import { QuantityInput } from '../components/QuantityInput'
import { QuoteForm } from '../components/QuoteForm'
import { ErrorState, Loading, ProductSkeletons } from '../components/States'
import { useCategoryTree } from '../lib/categories'
import { useAddToCart, useMe, useProduct, useRelatedProducts, useReviews } from '../lib/queries'
import { bridge, fixHtml, isQuoteOnly, mediaUrl, productBrand, type StoreProduct } from '../lib/api'
import { faNum, formatDate, money } from '../lib/format'
import { useShop } from '../lib/shop'

const TABS = [
  { id: 'description', label: 'توضیحات' },
  { id: 'specs', label: 'مشخصات فنی' },
  { id: 'reviews', label: 'دیدگاه‌ها' },
] as const

export default function ProductPage() {
  const { slug } = useParams()
  const { data: product, isLoading, isError, refetch } = useProduct(slug)
  const { data: related } = useRelatedProducts(product)
  const { data: me } = useMe()
  const { data: reviewData, refetch: refetchReviews } = useReviews(product?.id)
  const tree = useCategoryTree()
  const { isWished, toggleWishlist, isCompared, toggleCompare, setCartOpen, toast } = useShop()
  const addToCart = useAddToCart()

  const [quantity, setQuantity] = useState(1)
  const [activeImage, setActiveImage] = useState(0)
  const [tab, setTab] = useState<(typeof TABS)[number]['id']>('description')

  useEffect(() => {
    setQuantity(product?.add_to_cart?.minimum || 1)
    setActiveImage(0)
  }, [product?.id])

  const category = product?.categories?.[0]
  const categoryTerm = category ? tree.byId.get(category.id) : undefined
  const parentTerm = categoryTerm?.parent ? tree.byId.get(categoryTerm.parent) : undefined
  const quoteOnly = product ? isQuoteOnly(product) : false
  const brand = product ? productBrand(product) : ''

  const breadcrumbs = useMemo(() => {
    const items: { label: string; to?: string }[] = [{ label: 'فروشگاه', to: '/shop' }]
    if (parentTerm) items.push({ label: parentTerm.name, to: `/category/${parentTerm.slug}` })
    if (category) items.push({ label: category.name, to: `/category/${category.slug}` })
    if (product) items.push({ label: product.name })
    return items
  }, [parentTerm, category, product])

  const jsonLd = useMemo(() => {
    if (!product) return undefined
    const price = product.prices?.price
    const schema: Record<string, unknown> = {
      '@context': 'https://schema.org',
      '@type': 'Product',
      name: product.name,
      description: product.short_description?.replace(/<[^>]+>/g, ' ').trim(),
      sku: product.sku,
      brand: brand ? { '@type': 'Brand', name: brand } : undefined,
      image: product.images?.map((image) => new URL(mediaUrl(image.src), window.location.origin).toString()),
      url: window.location.href,
    }
    if (price) {
      schema.offers = {
        '@type': 'Offer',
        price: Number(price) / Math.pow(10, product.prices.currency_minor_unit),
        priceCurrency: 'IRR',
        availability: product.is_in_stock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        url: window.location.href,
      }
    }
    if (product.review_count > 0 && Number(product.average_rating) > 0) {
      schema.aggregateRating = {
        '@type': 'AggregateRating',
        ratingValue: Number(product.average_rating),
        reviewCount: product.review_count,
      }
    }
    return schema
  }, [product, brand])

  if (isLoading) {
    return (
      <div className="page">
        <div className="container">
          <div className="grid" style={{ gridTemplateColumns: '1fr 1fr', gap: 'var(--s-6)' }}>
            <div className="skeleton" style={{ aspectRatio: '1' }} />
            <div className="stack gap-3">
              <div className="skeleton" style={{ height: 20, width: '40%' }} />
              <div className="skeleton" style={{ height: 32, width: '85%' }} />
              <div className="skeleton" style={{ height: 90 }} />
              <div className="skeleton" style={{ height: 60 }} />
            </div>
          </div>
        </div>
      </div>
    )
  }

  if (isError || !product) {
    return (
      <div className="page">
        <div className="container">
          <ErrorState
            message="این محصول در کاتالوگ فروشگاه پیدا نشد. ممکن است حذف یا غیرفعال شده باشد."
            onRetry={() => refetch()}
          />
          <div style={{ textAlign: 'center', marginTop: 16 }}>
            <Link className="btn btn--primary btn--sm" to="/shop">بازگشت به فروشگاه</Link>
          </div>
        </div>
      </div>
    )
  }

  const images = product.images?.length ? product.images : []
  const mainImage = mediaUrl(images[activeImage]?.src) || ''
  const attributeRows = (product.attributes || []).filter((attribute) => attribute.terms?.length)
  const outOfStock = !product.is_in_stock

  const handleAdd = async () => {
    try {
      await addToCart.mutateAsync({ id: product.id, quantity })
      toast(`«${product.name}» به سبد خرید اضافه شد.`)
      setCartOpen(true)
    } catch (error) {
      toast(error instanceof Error ? error.message : 'افزودن به سبد ناموفق بود.', 'error')
    }
  }

  return (
    <div className="page">
      <Seo
        title={product.name}
        description={product.short_description?.replace(/<[^>]+>/g, ' ').slice(0, 160)}
        path={`/product/${product.slug}`}
        image={mainImage ? new URL(mainImage, window.location.origin).toString() : undefined}
        type="product"
        jsonLd={jsonLd}
      />

      <div className="container">
        <Breadcrumbs items={breadcrumbs} />

        <div className="pdp">
          <div className="pdp__gallery">
            <div className="pdp__stage">
              {mainImage ? (
                <img src={mainImage} alt={images[activeImage]?.alt || product.name} width={700} height={700} />
              ) : (
                <Package size={64} color="var(--c-faint)" />
              )}
            </div>
            {images.length > 1 && (
              <div className="pdp__thumbs">
                {images.map((image, index) => (
                  <button
                    key={image.id || index}
                    type="button"
                    className="pdp__thumb"
                    aria-current={index === activeImage}
                    aria-label={`تصویر ${index + 1}`}
                    onClick={() => setActiveImage(index)}
                  >
                    <img src={mediaUrl(image.thumbnail || image.src)} alt="" loading="lazy" />
                  </button>
                ))}
              </div>
            )}
          </div>

          <div className="pdp__info">
            <div className="pdp__brandline">
              {brand && <strong>{brand}</strong>}
              {product.sku && <span className="mono">کد کالا: <span dir="ltr">{product.sku}</span></span>}
              {product.review_count > 0 && (
                <Rating average={Number(product.average_rating)} count={product.review_count} />
              )}
            </div>

            <h1 className="pdp__title">{product.name}</h1>

            {product.short_description && (
              <p className="pdp__short" dangerouslySetInnerHTML={{ __html: fixHtml(product.short_description) }} />
            )}

            {attributeRows.length > 0 && (
              <div className="pdp__specs-quick">
                {attributeRows.slice(0, 6).map((attribute) => (
                  <div className="pdp__spec" key={attribute.id || attribute.name}>
                    <span>{attribute.name}</span>
                    <strong>{attribute.terms.map((term) => term.name).join(' / ')}</strong>
                  </div>
                ))}
              </div>
            )}

            <div className="pdp__buy">
              <div className="pdp__price-row">
                <div className="pdp__price">
                  {!quoteOnly && <span className="field__hint">قیمت</span>}
                  <Price product={product} size="lg" />
                </div>
                <span className={`badge ${outOfStock ? 'badge--out' : 'badge--stock'}`}>
                  {outOfStock ? 'ناموجود' : 'موجود در انبار'}
                </span>
              </div>

              {!quoteOnly && !outOfStock && (
                <div className="pdp__actions">
                  <QuantityInput value={quantity} onChange={setQuantity} min={product.add_to_cart?.minimum || 1} />
                  <button
                    type="button"
                    className="btn btn--primary"
                    onClick={handleAdd}
                    disabled={addToCart.isPending || !product.is_purchasable}
                  >
                    {addToCart.isPending ? <span className="spinner" /> : <ShoppingCart size={17} />}
                    افزودن به سبد خرید
                  </button>
                </div>
              )}

              {quoteOnly && (
                <div className="alert alert--info">
                  <BadgeCheck size={18} />
                  <span>
                    قیمت و موجودی این کالا با استعلام اعلام می‌شود. فرم زیر را تکمیل کنید تا کارشناسان
                    نت‌الک قیمت نهایی و زمان تحویل را برای شما ارسال کنند.
                  </span>
                </div>
              )}

              {!quoteOnly && outOfStock && (
                <div className="alert alert--warning">
                  <Package size={18} />
                  <span>این کالا در حال حاضر موجود نیست. برای اطلاع از زمان شارژ موجودی با پشتیبانی تماس بگیرید.</span>
                </div>
              )}

              <div className="pdp__tools">
                <button
                  type="button"
                  className="btn btn--ghost btn--sm"
                  aria-pressed={isWished(product.id)}
                  onClick={() => toggleWishlist(product.id)}
                >
                  <Heart size={15} fill={isWished(product.id) ? 'currentColor' : 'none'} />
                  {isWished(product.id) ? 'در علاقه‌مندی‌ها' : 'علاقه‌مندی'}
                </button>
                <button
                  type="button"
                  className="btn btn--ghost btn--sm"
                  aria-pressed={isCompared(product.id)}
                  onClick={() => toggleCompare(product.id)}
                >
                  <GitCompare size={15} />
                  {isCompared(product.id) ? 'در لیست مقایسه' : 'مقایسه'}
                </button>
                {category && (
                  <Link className="btn btn--ghost btn--sm" to={`/category/${category.slug}`}>
                    {category.name}
                  </Link>
                )}
              </div>

              <div className="pdp__meta">
                <div><Truck size={15} /> ارسال به سراسر ایران؛ زمان تحویل بر اساس روش ارسال انتخابی.</div>
                <div><ShieldCheck size={15} /> اصالت کالا تضمین‌شده؛ شرایط گارانتی هر کالا در فاکتور فروش درج می‌شود.</div>
                <div><CheckCircle2 size={15} /> امکان مشاوره فنی پیش از خرید برای انتخاب مدل درست.</div>
              </div>
            </div>

            {quoteOnly && (
              <section className="panel" id="quote">
                <h2 className="panel__title">استعلام قیمت و موجودی</h2>
                <QuoteForm productName={product.name} defaultQuantity={quantity} />
              </section>
            )}
          </div>
        </div>

        <div className="pdp__sections">
          <div className="panel">
            <div className="tabs" role="tablist">
              {TABS.map((item) => (
                <button
                  key={item.id}
                  type="button"
                  role="tab"
                  className="tabs__item"
                  aria-selected={tab === item.id}
                  onClick={() => setTab(item.id)}
                >
                  {item.label}
                  {item.id === 'reviews' && reviewData?.count ? ` (${faNum(reviewData.count)})` : ''}
                </button>
              ))}
            </div>

            <div style={{ paddingTop: 'var(--s-4)' }} role="tabpanel">
              {tab === 'description' && (
                <div className="prose" dangerouslySetInnerHTML={{ __html: fixHtml(product.description) || '<p>توضیحاتی برای این کالا ثبت نشده است.</p>' }} />
              )}

              {tab === 'specs' && (
                <>
                  {attributeRows.length === 0 ? (
                    <p className="muted">مشخصات فنی برای این کالا در ووکامرس ثبت نشده است.</p>
                  ) : (
                    <div className="table-wrap">
                      <table className="table table--specs">
                        <caption>مشخصات فنی ثبت‌شده در ووکامرس</caption>
                        <tbody>
                          {product.sku && (
                            <tr><th scope="row">کد کالا (SKU)</th><td className="mono" dir="ltr">{product.sku}</td></tr>
                          )}
                          {brand && (
                            <tr><th scope="row">برند</th><td>{brand}</td></tr>
                          )}
                          {attributeRows.map((attribute) => (
                            <tr key={attribute.id || attribute.name}>
                              <th scope="row">{attribute.name}</th>
                              <td>{attribute.terms.map((term) => term.name).join(' / ')}</td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  )}
                </>
              )}

              {tab === 'reviews' && (
                <ReviewsPanel
                  productId={product.id}
                  data={reviewData}
                  loggedIn={Boolean(me?.user)}
                  onSubmitted={() => {
                    refetchReviews()
                    toast('دیدگاه شما ثبت شد و پس از تأیید نمایش داده می‌شود.')
                  }}
                />
              )}
            </div>
          </div>

          {related && related.length > 0 && (
            <section>
              <div className="section-head">
                <div>
                  <span className="eyebrow">پیشنهاد مرتبط</span>
                  <h2 className="section-head__title" style={{ marginTop: 6 }}>محصولات مرتبط</h2>
                </div>
              </div>
              <ProductGrid products={related.filter((item) => item.id !== product.id).slice(0, 4)} />
            </section>
          )}
        </div>
      </div>
    </div>
  )
}

function ReviewsPanel({
  productId,
  data,
  loggedIn,
  onSubmitted,
}: {
  productId: number
  data?: { reviews: { id: number; author: string; date: string; content: string; rating: number }[]; count: number; average: number }
  loggedIn: boolean
  onSubmitted: () => void
}) {
  const [rating, setRating] = useState(5)
  const [content, setContent] = useState('')
  const [state, setState] = useState<'idle' | 'sending' | 'done'>('idle')
  const [error, setError] = useState('')

  const submit = async (event: React.FormEvent) => {
    event.preventDefault()
    setError('')
    if (content.trim().length < 10) {
      setError('متن دیدگاه را کامل‌تر بنویسید.')
      return
    }
    setState('sending')
    try {
      await bridge('/reviews', { method: 'POST', body: { product_id: productId, rating, content } })
      setState('done')
      setContent('')
      onSubmitted()
    } catch (requestError) {
      setState('idle')
      setError(requestError instanceof Error ? requestError.message : 'ثبت دیدگاه ناموفق بود.')
    }
  }

  return (
    <div className="stack gap-4">
      {data && data.count > 0 ? (
        <div className="stack gap-3">
          <div className="row gap-2">
            <Rating average={data.average} count={data.count} />
            <span className="muted" style={{ fontSize: 'var(--fs-xs)' }}>از {faNum(data.count)} دیدگاه تأییدشده</span>
          </div>
          {data.reviews.map((review) => (
            <article className="review-card" key={review.id}>
              <div className="review-card__head">
                <span className="review-card__avatar">{review.author.slice(0, 1)}</span>
                <div>
                  <strong style={{ fontSize: 'var(--fs-xs)' }}>{review.author}</strong>
                  <p className="muted" style={{ fontSize: 10.5 }}>{formatDate(review.date)}</p>
                </div>
                <span style={{ marginInlineStart: 'auto', display: 'inline-flex', gap: 2 }}>
                  {Array.from({ length: review.rating }).map((_, index) => (
                    <Star key={index} size={12} fill="currentColor" style={{ color: 'var(--c-warning)' }} />
                  ))}
                </span>
              </div>
              <p className="review-card__text">{review.content}</p>
            </article>
          ))}
        </div>
      ) : (
        <div className="alert alert--info">
          <Star size={17} />
          <span>هنوز دیدگاهی برای این کالا ثبت و تأیید نشده است. اولین دیدگاه را شما بنویسید.</span>
        </div>
      )}

      {loggedIn ? (
        state === 'done' ? (
          <div className="alert alert--success"><CheckCircle2 size={17} /> دیدگاه شما ثبت شد و پس از تأیید نمایش داده می‌شود.</div>
        ) : (
          <form onSubmit={submit} className="stack gap-3" style={{ borderTop: '1px solid var(--c-border)', paddingTop: 'var(--s-4)' }}>
            <h3 style={{ fontSize: 'var(--fs-sm)' }}>ثبت دیدگاه</h3>
            <div className="field">
              <span className="field__label">امتیاز شما</span>
              <div className="row gap-1">
                {[1, 2, 3, 4, 5].map((value) => (
                  <button
                    key={value}
                    type="button"
                    onClick={() => setRating(value)}
                    aria-label={`${value} ستاره`}
                    aria-pressed={rating === value}
                    style={{ color: value <= rating ? 'var(--c-warning)' : 'var(--c-faint)' }}
                  >
                    <Star size={20} fill={value <= rating ? 'currentColor' : 'none'} />
                  </button>
                ))}
              </div>
            </div>
            <div className="field">
              <label className="field__label" htmlFor="review-content">متن دیدگاه</label>
              <textarea
                id="review-content"
                className="textarea"
                value={content}
                onChange={(event) => setContent(event.target.value)}
              />
            </div>
            {error && <p className="field-error" role="alert">{error}</p>}
            <button className="btn btn--primary btn--sm" type="submit" disabled={state === 'sending'} style={{ alignSelf: 'flex-start' }}>
              {state === 'sending' ? <span className="spinner" /> : 'ارسال دیدگاه'}
            </button>
          </form>
        )
      ) : (
        <div className="alert alert--warning">
          <ShieldCheck size={17} />
          <span>
            برای ثبت دیدگاه باید وارد حساب کاربری شوید. <Link className="link" to="/login">ورود به حساب</Link>
          </span>
        </div>
      )}
    </div>
  )
}
