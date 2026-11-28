import { useEffect, useState } from 'react'
import { Link, useNavigate, useParams } from 'react-router-dom'
import { useQueryClient } from '@tanstack/react-query'
import {
  ChevronLeft,
  Heart,
  Lock,
  LogOut,
  MapPin,
  Package,
  Receipt,
  ShoppingBag,
  User,
} from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { ProductGrid } from '../components/ProductCard'
import { EmptyState, ErrorState, Loading } from '../components/States'
import { useMe, useOrder, useOrders, useProductsByIds } from '../lib/queries'
import { bridge, type Customer, type CustomerAddress } from '../lib/api'
import { faNum, formatDate } from '../lib/format'
import { useShop } from '../lib/shop'

const TABS = [
  { id: 'dashboard', label: 'پیشخوان', icon: Package },
  { id: 'orders', label: 'سفارش‌های من', icon: Receipt },
  { id: 'addresses', label: 'نشانی‌ها', icon: MapPin },
  { id: 'details', label: 'اطلاعات حساب', icon: User },
  { id: 'password', label: 'تغییر رمز عبور', icon: Lock },
  { id: 'wishlist', label: 'علاقه‌مندی‌ها', icon: Heart },
]

export default function Account() {
  const { tab = 'dashboard' } = useParams()
  const navigate = useNavigate()
  const queryClient = useQueryClient()
  const { data: me, isLoading } = useMe()
  const user = me?.user
  const { wishlist } = useShop()
  const orders = useOrders(Boolean(user))
  const wishProducts = useProductsByIds(wishlist)

  const logout = async () => {
    await bridge('/auth/logout', { method: 'POST', anonymous: true })
    await queryClient.invalidateQueries()
    navigate('/')
  }

  if (isLoading) {
    return (
      <div className="page">
        <div className="container"><div className="skeleton" style={{ height: 240 }} /></div>
      </div>
    )
  }

  if (!user) {
    return (
      <div className="page">
        <Seo title="حساب کاربری" path="/account" noindex />
        <div className="container" style={{ maxWidth: 560 }}>
          <div className="panel" style={{ textAlign: 'center', padding: 'var(--s-7)' }}>
            <span className="empty__icon" style={{ margin: '0 auto var(--s-4)' }}><User size={26} /></span>
            <h1 style={{ fontSize: 'var(--fs-lg)', marginBottom: 8 }}>برای مشاهده حساب وارد شوید</h1>
            <p className="muted" style={{ fontSize: 'var(--fs-sm)', marginBottom: 'var(--s-4)' }}>
              سفارش‌ها، نشانی‌ها و اطلاعات حساب شما در حساب مشتری ووکامرس نگهداری می‌شود.
            </p>
            <div className="row gap-2" style={{ justifyContent: 'center', flexWrap: 'wrap' }}>
              <Link className="btn btn--primary" to="/login?next=/account">ورود</Link>
              <Link className="btn btn--ghost" to="/register">ثبت‌نام</Link>
            </div>
          </div>
        </div>
      </div>
    )
  }

  const orderList = orders.data?.orders || []
  const stats = {
    total: orderList.length,
    pending: orderList.filter((order) => order.status === 'pending').length,
    processing: orderList.filter((order) => order.status === 'processing' || order.status === 'on-hold').length,
    completed: orderList.filter((order) => order.status === 'completed').length,
  }
  const activeTab = TABS.find((item) => item.id === tab) || TABS[0]

  return (
    <div className="page">
      <Seo title="حساب کاربری" path={`/account/${tab}`} noindex />
      <div className="container">
        <Breadcrumbs items={[{ label: 'حساب کاربری', to: '/account' }, { label: activeTab.label }]} />

        <div className="account">
          <aside className="account__nav">
            <div className="account__user">
              <span className="account__avatar">{(user.firstName || user.name || 'ن').slice(0, 1)}</span>
              <span style={{ minWidth: 0 }}>
                <strong>{`${user.firstName || ''} ${user.lastName || ''}`.trim() || user.name}</strong>
                <span style={{ display: 'block', overflow: 'hidden', textOverflow: 'ellipsis' }}>{user.email}</span>
              </span>
            </div>
            {TABS.map((item) => {
              const Icon = item.icon
              return (
                <Link
                  key={item.id}
                  to={item.id === 'dashboard' ? '/account' : `/account/${item.id}`}
                  className={`account__link${activeTab.id === item.id ? ' is-active' : ''}`}
                >
                  <Icon size={16} />
                  {item.label}
                </Link>
              )
            })}
            <button type="button" className="account__link" onClick={logout} style={{ width: '100%' }}>
              <LogOut size={16} />
              خروج از حساب
            </button>
          </aside>

          <div className="account__content">
            {activeTab.id === 'dashboard' && (
              <>
                <div className="stat-grid">
                  <div className="stat stat--primary">
                    <span>کل سفارش‌ها</span>
                    <strong>{faNum(stats.total)}</strong>
                  </div>
                  <div className="stat">
                    <span>در انتظار پرداخت</span>
                    <strong>{faNum(stats.pending)}</strong>
                  </div>
                  <div className="stat">
                    <span>در حال انجام</span>
                    <strong>{faNum(stats.processing)}</strong>
                  </div>
                  <div className="stat">
                    <span>تکمیل‌شده</span>
                    <strong>{faNum(stats.completed)}</strong>
                  </div>
                </div>

                <section className="panel">
                  <h2 className="panel__title">
                    آخرین سفارش
                    <Link className="link" to="/account/orders" style={{ fontSize: 11 }}>همه سفارش‌ها</Link>
                  </h2>
                  {orders.isLoading && <div className="skeleton" style={{ height: 60 }} />}
                  {!orders.isLoading && orderList.length === 0 && (
                    <EmptyState
                      title="هنوز سفارشی ثبت نکرده‌اید"
                      text="پس از ثبت سفارش، وضعیت آن در همین بخش قابل پیگیری است."
                      action={<Link className="btn btn--primary btn--sm" to="/shop">شروع خرید</Link>}
                    />
                  )}
                  {orderList.slice(0, 1).map((order) => (
                    <div className="order-row" key={order.id}>
                      <span className="order-row__id">#{order.number}</span>
                      <span>{formatDate(order.date)}</span>
                      <span className={`status-pill status-pill--${order.status}`}>{order.statusLabel}</span>
                      <span className="strong">{faNum(order.total)} ریال</span>
                    </div>
                  ))}
                </section>

                <section className="panel">
                  <h2 className="panel__title">اطلاعات حساب</h2>
                  <div className="table-wrap">
                    <table className="table">
                      <tbody>
                        <tr><th scope="row">نام</th><td>{`${user.firstName} ${user.lastName}`.trim() || '—'}</td></tr>
                        <tr><th scope="row">ایمیل</th><td dir="ltr">{user.email}</td></tr>
                        <tr><th scope="row">موبایل</th><td dir="ltr">{user.phone || '—'}</td></tr>
                        <tr><th scope="row">تاریخ عضویت</th><td>{formatDate(user.registered)}</td></tr>
                      </tbody>
                    </table>
                  </div>
                </section>
              </>
            )}

            {activeTab.id === 'orders' && (
              <section className="panel">
                <h2 className="panel__title">سفارش‌های من</h2>
                {orders.isError && <ErrorState onRetry={() => orders.refetch()} />}
                {orders.isLoading && <Loading />}
                {!orders.isLoading && orderList.length === 0 && (
                  <EmptyState
                    title="سفارشی ثبت نشده است"
                    text="سابقه خرید شما پس از اولین سفارش اینجا نمایش داده می‌شود."
                    action={<Link className="btn btn--primary btn--sm" to="/shop">مشاهده محصولات</Link>}
                    icon={<ShoppingBag size={24} />}
                  />
                )}
                {orderList.length > 0 && <OrdersTable />}
              </section>
            )}

            {activeTab.id === 'addresses' && <AddressesPanel user={user} />}
            {activeTab.id === 'details' && <DetailsPanel user={user} />}
            {activeTab.id === 'password' && <PasswordPanel />}

            {activeTab.id === 'wishlist' && (
              <section className="panel">
                <h2 className="panel__title">علاقه‌مندی‌ها</h2>
                {wishlist.length === 0 ? (
                  <EmptyState
                    title="لیست علاقه‌مندی‌ها خالی است"
                    text="با زدن آیکن قلب روی هر محصول، آن را برای بعد ذخیره کنید."
                    icon={<Heart size={24} />}
                    action={<Link className="btn btn--primary btn--sm" to="/shop">مشاهده محصولات</Link>}
                  />
                ) : (
                  <ProductGrid products={wishProducts.data || []} />
                )}
              </section>
            )}
          </div>
        </div>
      </div>
    </div>
  )
}

function OrdersTable() {
  const { data } = useOrders(true)
  const [openId, setOpenId] = useState<number | null>(null)
  const orders = data?.orders || []

  return (
    <div className="stack gap-2">
      {orders.map((order) => (
        <div key={order.id}>
          <button
            type="button"
            className="order-row"
            onClick={() => setOpenId(openId === order.id ? null : order.id)}
            aria-expanded={openId === order.id}
            style={{ width: '100%', textAlign: 'start', background: openId === order.id ? 'var(--c-surface-2)' : 'none' }}
          >
            <span className="order-row__id">#{order.number}</span>
            <span>{formatDate(order.date)}</span>
            <span className={`status-pill status-pill--${order.status}`}>{order.statusLabel}</span>
            <span className="row gap-2" style={{ justifyContent: 'flex-end' }}>
              <span className="strong">{faNum(order.total)} ریال</span>
              <ChevronLeft size={14} style={{ transform: openId === order.id ? 'rotate(-90deg)' : 'none', transition: 'transform .18s' }} />
            </span>
          </button>
          {openId === order.id && <OrderDetail id={order.id} />}
        </div>
      ))}
    </div>
  )
}

function OrderDetail({ id }: { id: number }) {
  const { data: order, isLoading } = useOrder(id)
  if (isLoading) return <div className="skeleton" style={{ height: 120, margin: 12 }} />
  if (!order) return null

  return (
    <div className="table-wrap" style={{ margin: '0 0 12px' }}>
      <table className="table">
        <caption>جزئیات سفارش #{order.number}</caption>
        <thead>
          <tr>
            <th scope="col">کالا</th>
            <th scope="col">تعداد</th>
            <th scope="col">مبلغ</th>
          </tr>
        </thead>
        <tbody>
          {order.items.map((item) => (
            <tr key={item.id}>
              <td>
                {item.slug ? <Link className="link" to={`/product/${item.slug}`}>{item.name}</Link> : item.name}
              </td>
              <td>{faNum(item.quantity)}</td>
              <td>{faNum(item.total)} ریال</td>
            </tr>
          ))}
          <tr>
            <th scope="row">روش پرداخت</th>
            <td colSpan={2}>{order.paymentMethod || '—'}</td>
          </tr>
          {order.customerNote && (
            <tr>
              <th scope="row">یادداشت</th>
              <td colSpan={2}>{order.customerNote}</td>
            </tr>
          )}
          <tr>
            <th scope="row">مبلغ کل</th>
            <td colSpan={2} className="strong">{faNum(order.total)} ریال</td>
          </tr>
        </tbody>
      </table>
    </div>
  )
}

const ADDRESS_FIELDS: { key: keyof CustomerAddress; label: string }[] = [
  { key: 'firstName', label: 'نام' },
  { key: 'lastName', label: 'نام خانوادگی' },
  { key: 'company', label: 'شرکت' },
  { key: 'address1', label: 'نشانی' },
  { key: 'address2', label: 'پلاک / واحد' },
  { key: 'city', label: 'شهر' },
  { key: 'postcode', label: 'کد پستی' },
  { key: 'phone', label: 'تلفن' },
]

function AddressForm({ type, initial }: { type: 'billing' | 'shipping'; initial: CustomerAddress }) {
  const queryClient = useQueryClient()
  const { toast } = useShop()
  const [values, setValues] = useState<CustomerAddress>(initial)
  const [saving, setSaving] = useState(false)

  useEffect(() => setValues(initial), [initial])

  const save = async (event: React.FormEvent) => {
    event.preventDefault()
    setSaving(true)
    try {
      await bridge('/account', { method: 'POST', body: { [type]: values } })
      await queryClient.invalidateQueries({ queryKey: ['me'] })
      toast('نشانی ذخیره شد.')
    } catch (error) {
      toast(error instanceof Error ? error.message : 'ذخیره نشانی ناموفق بود.', 'error')
    } finally {
      setSaving(false)
    }
  }

  return (
    <form className="panel" onSubmit={save}>
      <h2 className="panel__title">{type === 'billing' ? 'نشانی صورتحساب' : 'نشانی ارسال'}</h2>
      <div className="form-grid">
        {ADDRESS_FIELDS.map((field) => (
          <div className="field" key={field.key}>
            <label className="field__label" htmlFor={`${type}-${field.key}`}>{field.label}</label>
            <input
              id={`${type}-${field.key}`}
              className="input"
              value={String(values[field.key] || '')}
              onChange={(event) => setValues({ ...values, [field.key]: event.target.value })}
            />
          </div>
        ))}
      </div>
      <button className="btn btn--primary btn--sm" type="submit" disabled={saving} style={{ marginTop: 'var(--s-4)' }}>
        {saving ? <span className="spinner" /> : 'ذخیره نشانی'}
      </button>
    </form>
  )
}

function AddressesPanel({ user }: { user: Customer }) {
  if (!user) return null
  return (
    <div className="stack gap-4">
      <AddressForm type="billing" initial={user.billing} />
      <AddressForm type="shipping" initial={user.shipping} />
    </div>
  )
}

function DetailsPanel({ user }: { user: Customer }) {
  const queryClient = useQueryClient()
  const { toast } = useShop()
  const [values, setValues] = useState({
    firstName: user?.firstName || '',
    lastName: user?.lastName || '',
    name: user?.name || '',
    phone: user?.phone || '',
  })
  const [saving, setSaving] = useState(false)

  const save = async (event: React.FormEvent) => {
    event.preventDefault()
    setSaving(true)
    try {
      await bridge('/account', { method: 'POST', body: { ...values, billing: { phone: values.phone } } })
      await queryClient.invalidateQueries({ queryKey: ['me'] })
      toast('اطلاعات حساب ذخیره شد.')
    } catch (error) {
      toast(error instanceof Error ? error.message : 'ذخیره اطلاعات ناموفق بود.', 'error')
    } finally {
      setSaving(false)
    }
  }

  return (
    <form className="panel" onSubmit={save}>
      <h2 className="panel__title">اطلاعات حساب</h2>
      <div className="form-grid">
        <div className="field">
          <label className="field__label" htmlFor="acc-first">نام</label>
          <input id="acc-first" className="input" value={values.firstName} onChange={(event) => setValues({ ...values, firstName: event.target.value })} />
        </div>
        <div className="field">
          <label className="field__label" htmlFor="acc-last">نام خانوادگی</label>
          <input id="acc-last" className="input" value={values.lastName} onChange={(event) => setValues({ ...values, lastName: event.target.value })} />
        </div>
        <div className="field">
          <label className="field__label" htmlFor="acc-name">نام نمایشی</label>
          <input id="acc-name" className="input" value={values.name} onChange={(event) => setValues({ ...values, name: event.target.value })} />
        </div>
        <div className="field">
          <label className="field__label" htmlFor="acc-phone">شماره موبایل</label>
          <input id="acc-phone" className="input" dir="ltr" value={values.phone} onChange={(event) => setValues({ ...values, phone: event.target.value })} />
        </div>
        <div className="field field--full">
          <label className="field__label" htmlFor="acc-email">ایمیل</label>
          <input id="acc-email" className="input" dir="ltr" value={user?.email || ''} readOnly />
          <span className="field__hint">تغییر ایمیل حساب باید از طریق پشتیبانی فروشگاه انجام شود.</span>
        </div>
      </div>
      <button className="btn btn--primary btn--sm" type="submit" disabled={saving} style={{ marginTop: 'var(--s-4)' }}>
        {saving ? <span className="spinner" /> : 'ذخیره تغییرات'}
      </button>
    </form>
  )
}

function PasswordPanel() {
  const { toast } = useShop()
  const [values, setValues] = useState({ currentPassword: '', newPassword: '', confirm: '' })
  const [saving, setSaving] = useState(false)
  const [error, setError] = useState('')

  const save = async (event: React.FormEvent) => {
    event.preventDefault()
    setError('')
    if (values.newPassword.length < 8) return setError('رمز عبور جدید باید حداقل ۸ کاراکتر باشد.')
    if (values.newPassword !== values.confirm) return setError('رمز جدید و تکرار آن یکسان نیست.')
    setSaving(true)
    try {
      await bridge('/account/password', { method: 'POST', body: values })
      toast('رمز عبور تغییر کرد.')
      setValues({ currentPassword: '', newPassword: '', confirm: '' })
    } catch (requestError) {
      setError(requestError instanceof Error ? requestError.message : 'تغییر رمز ناموفق بود.')
    } finally {
      setSaving(false)
    }
  }

  return (
    <form className="panel" onSubmit={save}>
      <h2 className="panel__title">تغییر رمز عبور</h2>
      <div className="form-grid">
        <div className="field field--full">
          <label className="field__label" htmlFor="pw-current">رمز عبور فعلی</label>
          <input id="pw-current" className="input" dir="ltr" type="password" autoComplete="current-password" value={values.currentPassword} onChange={(event) => setValues({ ...values, currentPassword: event.target.value })} />
        </div>
        <div className="field">
          <label className="field__label" htmlFor="pw-new">رمز عبور جدید</label>
          <input id="pw-new" className="input" dir="ltr" type="password" autoComplete="new-password" value={values.newPassword} onChange={(event) => setValues({ ...values, newPassword: event.target.value })} />
        </div>
        <div className="field">
          <label className="field__label" htmlFor="pw-confirm">تکرار رمز جدید</label>
          <input id="pw-confirm" className="input" dir="ltr" type="password" autoComplete="new-password" value={values.confirm} onChange={(event) => setValues({ ...values, confirm: event.target.value })} />
        </div>
      </div>
      {error && <p className="field-error" role="alert" style={{ marginTop: 8 }}>{error}</p>}
      <button className="btn btn--primary btn--sm" type="submit" disabled={saving} style={{ marginTop: 'var(--s-4)' }}>
        {saving ? <span className="spinner" /> : 'تغییر رمز عبور'}
      </button>
    </form>
  )
}
