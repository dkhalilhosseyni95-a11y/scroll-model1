import { useState } from 'react'
import { Link } from 'react-router-dom'
import { ArrowLeft, ShoppingBag, Tag, Trash2 } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { QuantityInput } from '../components/QuantityInput'
import { useApplyCoupon, useCart, useRemoveCartItem, useRemoveCoupon, useUpdateCartItem } from '../lib/queries'
import { mediaUrl, type Cart } from '../lib/api'
import { faNum, money } from '../lib/format'
import { useShop } from '../lib/shop'

type TotalKey = 'total_items' | 'total_discount' | 'total_shipping' | 'total_tax' | 'total_price'

export function cartLine(cart: Cart | undefined, key: TotalKey): string | null {
  if (!cart) return null
  return money({ price: cart.totals[key], currency_minor_unit: cart.totals.currency_minor_unit })
}

export default function CartPage() {
  const { data: cart, isLoading } = useCart()
  const updateItem = useUpdateCartItem()
  const removeItem = useRemoveCartItem()
  const applyCoupon = useApplyCoupon()
  const removeCoupon = useRemoveCoupon()
  const { toast } = useShop()
  const [code, setCode] = useState('')

  const items = cart?.items || []

  const change = async (key: string, quantity: number) => {
    try {
      await updateItem.mutateAsync({ key, quantity })
    } catch (error) {
      toast(error instanceof Error ? error.message : 'به‌روزرسانی تعداد ناموفق بود.', 'error')
    }
  }

  const remove = async (key: string) => {
    try {
      await removeItem.mutateAsync({ key })
      toast('کالا از سبد حذف شد.')
    } catch (error) {
      toast(error instanceof Error ? error.message : 'حذف کالا ناموفق بود.', 'error')
    }
  }

  const submitCoupon = async (event: React.FormEvent) => {
    event.preventDefault()
    if (!code.trim()) return
    try {
      const next = await applyCoupon.mutateAsync({ code: code.trim() })
      if (next.errors?.length) toast(next.errors[0].message, 'error')
      else toast('کد تخفیف اعمال شد.')
      setCode('')
    } catch (error) {
      toast(error instanceof Error ? error.message : 'کد تخفیف معتبر نیست.', 'error')
    }
  }

  return (
    <div className="page">
      <Seo title="سبد خرید" path="/cart" noindex />
      <div className="container">
        <Breadcrumbs items={[{ label: 'سبد خرید' }]} />
        <h1 style={{ fontSize: 'var(--fs-xl)', marginBottom: 'var(--s-4)' }}>سبد خرید</h1>

        {isLoading && <div className="skeleton" style={{ height: 180 }} />}

        {!isLoading && items.length === 0 && (
          <div className="empty">
            <div className="empty__icon"><ShoppingBag size={26} /></div>
            <p className="empty__title">سبد خرید شما خالی است</p>
            <p className="empty__text">محصولی انتخاب نکرده‌اید. از فروشگاه، تجهیزات مورد نیاز خود را اضافه کنید.</p>
            <Link className="btn btn--primary" to="/shop">
              مشاهده محصولات
              <ArrowLeft size={15} />
            </Link>
          </div>
        )}

        {items.length > 0 && (
          <div className="cart-layout">
            <div className="card">
              {items.map((item) => (
                <div className="cart-item" key={item.key}>
                  <Link to={`/product/${item.permalink?.split('/').filter(Boolean).pop() || ''}`} className="cart-item__media">
                    <img src={mediaUrl(item.images?.[0]?.src)} alt={item.name} loading="lazy" />
                  </Link>
                  <div>
                    <Link to={`/product/${item.permalink?.split('/').filter(Boolean).pop() || ''}`} className="cart-item__name">
                      {item.name}
                    </Link>
                    <p className="cart-item__meta">
                      {item.variation?.map((variation) => `${variation.attribute}: ${variation.value}`).join(' · ')}
                    </p>
                    <div className="cart-item__controls">
                      <QuantityInput value={item.quantity} onChange={(value) => change(item.key, value)} min={1} max={99} />
                      <button type="button" className="cart-item__remove" onClick={() => remove(item.key)}>
                        <Trash2 size={13} />
                        حذف
                      </button>
                    </div>
                  </div>
                  <div className="cart-item__price">
                    <span className="muted" style={{ fontSize: 10.5 }}>
                      واحد: {money(item.prices)}
                    </span>
                    <span className="cart-item__line">
                      {money({ ...item.prices, price: item.totals.line_total })}
                    </span>
                  </div>
                </div>
              ))}
            </div>

            <aside className="summary">
              <h2 className="panel__title" style={{ marginBottom: 0, paddingBottom: 12 }}>خلاصه سفارش</h2>

              <div className="summary__row">
                <span>جمع کالاها</span>
                <strong>{cartLine(cart, 'total_items')}</strong>
              </div>
              {Number(cart?.totals.total_discount || 0) > 0 && (
                <div className="summary__row">
                  <span>تخفیف</span>
                  <strong style={{ color: 'var(--c-success)' }}>{cartLine(cart, 'total_discount')}</strong>
                </div>
              )}
              <div className="summary__row">
                <span>هزینه ارسال</span>
                <strong>{Number(cart?.totals.total_shipping || 0) > 0 ? cartLine(cart, 'total_shipping') : 'در مرحله پرداخت'}</strong>
              </div>
              <div className="summary__row">
                <span>مالیات</span>
                <strong>{Number(cart?.totals.total_tax || 0) > 0 ? cartLine(cart, 'total_tax') : '—'}</strong>
              </div>

              <div className="summary__total">
                <span>مبلغ قابل پرداخت</span>
                <span>{cartLine(cart, 'total_price')}</span>
              </div>

              <form className="coupon-form" onSubmit={submitCoupon}>
                <label className="sr-only" htmlFor="coupon">کد تخفیف</label>
                <input
                  id="coupon"
                  className="input"
                  value={code}
                  onChange={(event) => setCode(event.target.value)}
                  placeholder="کد تخفیف"
                />
                <button className="btn btn--ghost" type="submit" disabled={applyCoupon.isPending}>
                  <Tag size={15} />
                  اعمال
                </button>
              </form>

              {cart?.coupons?.length ? (
                <div className="stack gap-2">
                  {cart.coupons.map((coupon) => (
                    <div className="row gap-2" key={coupon.code}>
                      <span className="badge badge--new">{coupon.code}</span>
                      <button
                        type="button"
                        className="link"
                        style={{ fontSize: 11, marginInlineStart: 'auto' }}
                        onClick={() => removeCoupon.mutate({ code: coupon.code })}
                      >
                        حذف کد
                      </button>
                    </div>
                  ))}
                </div>
              ) : null}

              <Link className="btn btn--primary btn--block" to="/checkout">
                ادامه فرآیند خرید
              </Link>
              <Link className="btn btn--ghost btn--block" to="/shop">
                ادامه خرید
              </Link>
              <p className="field__hint" style={{ textAlign: 'center' }}>
                قیمت‌ها و موجودی از ووکامرس خوانده می‌شوند؛ مبلغ نهایی در سرور محاسبه می‌شود.
              </p>
            </aside>
          </div>
        )}

        {items.length > 0 && (
          <p className="muted" style={{ fontSize: 'var(--fs-xs)', marginTop: 16 }}>
            تعداد اقلام: {faNum(cart?.items_count || 0)}
          </p>
        )}
      </div>
    </div>
  )
}
