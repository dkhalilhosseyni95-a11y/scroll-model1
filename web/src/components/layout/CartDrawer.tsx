import { Link } from 'react-router-dom'
import { Minus, Plus, ShoppingBag, Trash2, X } from 'lucide-react'
import { mediaUrl } from '../../lib/api'
import { faNum, money } from '../../lib/format'
import { useCart, useRemoveCartItem, useUpdateCartItem } from '../../lib/queries'
import { useShop } from '../../lib/shop'

export function CartDrawer() {
  const { cartOpen, setCartOpen, toast } = useShop()
  const { data: cart, isLoading } = useCart()
  const updateItem = useUpdateCartItem()
  const removeItem = useRemoveCartItem()

  if (!cartOpen) return null

  const items = cart?.items || []
  const total = cart ? money({ ...cart.totals, price: cart.totals.total_price }) : null

  const change = async (key: string, quantity: number) => {
    try {
      await updateItem.mutateAsync({ key, quantity })
    } catch (error) {
      toast(error instanceof Error ? error.message : 'به‌روزرسانی سبد ناموفق بود.', 'error')
    }
  }

  const remove = async (key: string) => {
    try {
      await removeItem.mutateAsync({ key })
    } catch (error) {
      toast(error instanceof Error ? error.message : 'حذف کالا ناموفق بود.', 'error')
    }
  }

  return (
    <div className="drawer-root" role="dialog" aria-modal="true" aria-label="سبد خرید">
      <div className="drawer-scrim" onClick={() => setCartOpen(false)} />
      <aside className="drawer">
        <header className="drawer__head">
          <span className="drawer__title">
            سبد خرید {items.length > 0 && <span className="muted mono">({faNum(cart?.items_count || 0)})</span>}
          </span>
          <button type="button" className="icon-btn" onClick={() => setCartOpen(false)} aria-label="بستن سبد خرید">
            <X size={18} />
          </button>
        </header>

        <div className="drawer__body">
          {isLoading && <div className="skeleton" style={{ height: 90 }} />}

          {!isLoading && items.length === 0 && (
            <div className="empty" style={{ border: 0, padding: '48px 16px' }}>
              <div className="empty__icon"><ShoppingBag size={26} /></div>
              <p className="empty__title">سبد خرید خالی است</p>
              <p className="empty__text">از میان تجهیزات شبکه انتخاب کنید و به سبد اضافه کنید.</p>
              <Link className="btn btn--primary btn--sm" to="/shop" onClick={() => setCartOpen(false)}>
                مشاهده محصولات
              </Link>
            </div>
          )}

          {items.map((item) => (
            <div key={item.key} style={{ display: 'flex', gap: 12, paddingBlock: 12, borderBottom: '1px solid var(--c-border)' }}>
              <Link
                to={`/product/${item.permalink?.split('/').filter(Boolean).pop() || ''}`}
                style={{ width: 64, height: 64, flex: 'none', background: 'var(--c-surface-3)', borderRadius: 8, padding: 6 }}
              >
                <img
                  src={mediaUrl(item.images?.[0]?.src)}
                  alt={item.name}
                  style={{ width: '100%', height: '100%', objectFit: 'contain' }}
                />
              </Link>
              <div style={{ flex: 1, minWidth: 0 }}>
                <p style={{ fontSize: 'var(--fs-xs)', fontWeight: 700, lineHeight: 1.7 }}>{item.name}</p>
                <div style={{ display: 'flex', alignItems: 'center', gap: 8, marginTop: 8 }}>
                  <div className="qty" style={{ transform: 'scale(.86)', transformOrigin: 'right center' }}>
                    <button type="button" onClick={() => change(item.key, item.quantity + 1)} aria-label="افزایش تعداد">
                      <Plus size={14} />
                    </button>
                    <input readOnly value={item.quantity} aria-label="تعداد" />
                    <button
                      type="button"
                      onClick={() => change(item.key, item.quantity - 1)}
                      disabled={item.quantity <= 1}
                      aria-label="کاهش تعداد"
                    >
                      <Minus size={14} />
                    </button>
                  </div>
                  <button
                    type="button"
                    className="cart-item__remove"
                    onClick={() => remove(item.key)}
                    aria-label={`حذف ${item.name}`}
                  >
                    <Trash2 size={13} /> حذف
                  </button>
                </div>
              </div>
              <div style={{ textAlign: 'end', fontSize: 'var(--fs-xs)', fontWeight: 800 }}>
                {money({ ...item.prices, price: item.totals.line_total })}
              </div>
            </div>
          ))}
        </div>

        {items.length > 0 && (
          <footer className="drawer__foot">
            <div className="summary__total" style={{ paddingTop: 0, borderTop: 0, marginBottom: 12 }}>
              <span>جمع سبد</span>
              <span>{total}</span>
            </div>
            <Link className="btn btn--primary btn--block" to="/checkout" onClick={() => setCartOpen(false)}>
              ادامه و پرداخت
            </Link>
            <Link
              className="btn btn--ghost btn--block"
              to="/cart"
              onClick={() => setCartOpen(false)}
              style={{ marginTop: 8 }}
            >
              مشاهده سبد خرید
            </Link>
          </footer>
        )}
      </aside>
    </div>
  )
}
