import { useEffect, useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { useQuery } from '@tanstack/react-query'
import { CreditCard, Lock, ShieldCheck, ShoppingBag } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { useCart, useMe, usePaymentMethods } from '../lib/queries'
import { bridge, store } from '../lib/api'
import { cartLine } from './Cart'
import { faNum, normalizePhone } from '../lib/format'

interface LocationData {
  country: string
  countryName: string
  states: { code: string; name: string }[]
  postcodeRequired: boolean
}

interface FormState {
  firstName: string
  lastName: string
  phone: string
  email: string
  company: string
  address1: string
  city: string
  state: string
  postcode: string
  note: string
}

/** WooCommerce returns "Tehran (تهران)" — prefer the localized part. */
function persianRegion(name: string): string {
  const match = name.match(/\(([^)]+)\)/)
  return match ? match[1] : name
}

const EMPTY: FormState = {
  firstName: '',
  lastName: '',
  phone: '',
  email: '',
  company: '',
  address1: '',
  city: '',
  state: '',
  postcode: '',
  note: '',
}

export default function Checkout() {
  const navigate = useNavigate()
  const { data: cart, isLoading } = useCart()
  const { data: me } = useMe()
  const { data: paymentMethods } = usePaymentMethods()
  const { data: locations } = useQuery({
    queryKey: ['locations'],
    queryFn: () => bridge<LocationData>('/locations'),
    staleTime: 10 * 60_000,
  })

  const [form, setForm] = useState<FormState>(EMPTY)
  const [payment, setPayment] = useState('')
  const [error, setError] = useState('')
  const [submitting, setSubmitting] = useState(false)

  useEffect(() => {
    const billing = me?.user?.billing
    if (!billing) return
    setForm((current) => ({
      ...current,
      firstName: current.firstName || billing.firstName || me?.user?.firstName || '',
      lastName: current.lastName || billing.lastName || me?.user?.lastName || '',
      phone: current.phone || billing.phone || me?.user?.phone || '',
      email: current.email || billing.email || me?.user?.email || '',
      company: current.company || billing.company || '',
      address1: current.address1 || billing.address1 || '',
      city: current.city || billing.city || '',
      state: current.state || billing.state || '',
      postcode: current.postcode || billing.postcode || '',
    }))
  }, [me])

  useEffect(() => {
    if (!payment && paymentMethods?.gateways?.length) {
      setPayment(paymentMethods.gateways[0].id)
    }
  }, [paymentMethods, payment])

  const items = cart?.items || []

  const set = (key: keyof FormState, value: string) => setForm((current) => ({ ...current, [key]: value }))

  const validate = (): string => {
    if (!form.firstName.trim() || !form.lastName.trim()) return 'نام و نام خانوادگی را وارد کنید.'
    if (!/^0?9\d{9}$/.test(normalizePhone(form.phone))) return 'شماره موبایل معتبر وارد کنید.'
    if (!form.email.trim() || !/^\S+@\S+\.\S+$/.test(form.email)) return 'ایمیل معتبر وارد کنید.'
    if (!form.address1.trim()) return 'نشانی را وارد کنید.'
    if (!form.city.trim()) return 'شهر را وارد کنید.'
    if (!form.state) return 'استان را انتخاب کنید.'
    if (locations?.postcodeRequired && !/^\d{5,10}$/.test(form.postcode.replace(/\D/g, ''))) {
      return 'کد پستی معتبر وارد کنید (فقط اعداد انگلیسی، بدون فاصله).'
    }
    if (!payment) return 'روش پرداخت را انتخاب کنید.'
    return ''
  }

  const submit = async (event: React.FormEvent) => {
    event.preventDefault()
    const validationError = validate()
    if (validationError) {
      setError(validationError)
      return
    }
    setError('')
    setSubmitting(true)
    try {
      const address = {
        first_name: form.firstName,
        last_name: form.lastName,
        company: form.company,
        address_1: form.address1,
        address_2: '',
        city: form.city,
        state: form.state,
        postcode: form.postcode,
        country: locations?.country || 'IR',
        email: form.email,
        phone: normalizePhone(form.phone),
      }

      // 1. Push the address to the WooCommerce cart so shipping can be rated.
      let current = await store<typeof cart>('/cart/update-customer', {
        method: 'POST',
        body: { billing_address: address, shipping_address: address },
      })

      // 2. Select the first shipping rate WooCommerce offers for this address.
      const pkg = current?.shipping_rates?.[0]
      const rate = pkg?.shipping_rates?.[0]
      if (current?.needs_shipping && pkg && rate) {
        current = await store<typeof cart>('/cart/select-shipping-rate', {
          method: 'POST',
          body: { package_id: pkg.package_id, rate_id: rate.rate_id },
        })
      }

      // 3. Create the real WooCommerce order through the Store API.
      const result = await store<{ order_id: number; order_key: string; status: string }>('/checkout', {
        method: 'POST',
        body: {
          billing_address: address,
          shipping_address: address,
          customer_note: form.note,
          payment_method: payment,
          payment_data: [],
        },
      })

      navigate(`/order-received/${result.order_id}?key=${result.order_key}`, { replace: true })
    } catch (requestError) {
      setError(requestError instanceof Error ? requestError.message : 'ثبت سفارش ناموفق بود.')
    } finally {
      setSubmitting(false)
    }
  }

  if (isLoading) {
    return (
      <div className="page">
        <div className="container"><div className="skeleton" style={{ height: 240 }} /></div>
      </div>
    )
  }

  if (items.length === 0) {
    return (
      <div className="page">
        <Seo title="تسویه حساب" path="/checkout" noindex />
        <div className="container">
          <div className="empty">
            <div className="empty__icon"><ShoppingBag size={26} /></div>
            <p className="empty__title">سبد خرید خالی است</p>
            <p className="empty__text">برای تسویه حساب ابتدا محصولی به سبد اضافه کنید.</p>
            <Link className="btn btn--primary" to="/shop">مشاهده محصولات</Link>
          </div>
        </div>
      </div>
    )
  }

  const gateways = paymentMethods?.gateways || []

  return (
    <div className="page">
      <Seo title="تسویه حساب" path="/checkout" noindex />
      <div className="container">
        <Breadcrumbs items={[{ label: 'سبد خرید', to: '/cart' }, { label: 'تسویه حساب' }]} />
        <h1 style={{ fontSize: 'var(--fs-xl)', marginBottom: 'var(--s-4)' }}>تسویه حساب</h1>

        <form className="checkout" onSubmit={submit} noValidate>
          <div className="checkout__form">
            <section className="panel">
              <h2 className="panel__title">اطلاعات خریدار و نشانی</h2>
              <div className="form-grid">
                <div className="field">
                  <label className="field__label" htmlFor="firstName">نام</label>
                  <input id="firstName" className="input" value={form.firstName} onChange={(event) => set('firstName', event.target.value)} autoComplete="given-name" />
                </div>
                <div className="field">
                  <label className="field__label" htmlFor="lastName">نام خانوادگی</label>
                  <input id="lastName" className="input" value={form.lastName} onChange={(event) => set('lastName', event.target.value)} autoComplete="family-name" />
                </div>
                <div className="field">
                  <label className="field__label" htmlFor="phone">شماره موبایل</label>
                  <input id="phone" className="input" dir="ltr" inputMode="tel" value={form.phone} onChange={(event) => set('phone', event.target.value)} autoComplete="tel" />
                </div>
                <div className="field">
                  <label className="field__label" htmlFor="email">ایمیل</label>
                  <input id="email" className="input" dir="ltr" type="email" value={form.email} onChange={(event) => set('email', event.target.value)} autoComplete="email" />
                </div>
                <div className="field field--full">
                  <label className="field__label" htmlFor="company">نام شرکت (اختیاری)</label>
                  <input id="company" className="input" value={form.company} onChange={(event) => set('company', event.target.value)} autoComplete="organization" />
                </div>
                <div className="field field--full">
                  <label className="field__label" htmlFor="address1">نشانی کامل</label>
                  <input id="address1" className="input" value={form.address1} onChange={(event) => set('address1', event.target.value)} autoComplete="street-address" />
                </div>
                <div className="field">
                  <label className="field__label" htmlFor="state">استان</label>
                  <select id="state" className="select" value={form.state} onChange={(event) => set('state', event.target.value)}>
                    <option value="">انتخاب استان</option>
                    {(locations?.states || []).map((state) => (
                      <option key={state.code} value={state.code}>{persianRegion(state.name)}</option>
                    ))}
                  </select>
                </div>
                <div className="field">
                  <label className="field__label" htmlFor="city">شهر</label>
                  <input id="city" className="input" value={form.city} onChange={(event) => set('city', event.target.value)} autoComplete="address-level2" />
                </div>
                <div className="field">
                  <label className="field__label" htmlFor="postcode">
                    کد پستی {locations?.postcodeRequired ? '' : '(اختیاری)'}
                  </label>
                  <input
                    id="postcode"
                    className="input"
                    dir="ltr"
                    inputMode="numeric"
                    required={Boolean(locations?.postcodeRequired)}
                    aria-required={Boolean(locations?.postcodeRequired)}
                    value={form.postcode}
                    onChange={(event) => set('postcode', event.target.value)}
                    autoComplete="postal-code"
                  />
                  {locations?.postcodeRequired && <span className="field__hint">کد پستی ۱۰ رقمی، بدون فاصله و با اعداد انگلیسی.</span>}
                </div>
                <div className="field">
                  <label className="field__label" htmlFor="country">کشور</label>
                  <input id="country" className="input" value={locations?.country === 'IR' ? 'ایران' : locations?.countryName || 'ایران'} readOnly />
                </div>
                <div className="field field--full">
                  <label className="field__label" htmlFor="note">یادداشت سفارش (اختیاری)</label>
                  <textarea id="note" className="textarea" value={form.note} onChange={(event) => set('note', event.target.value)} />
                </div>
              </div>
            </section>

            <section className="panel">
              <h2 className="panel__title">روش پرداخت</h2>
              {gateways.length === 0 ? (
                <div className="alert alert--warning">
                  <CreditCard size={18} />
                  <span>
                    هنوز درگاه پرداخت آنلاین در ووکامرس فعال نشده است. تا زمان اتصال درگاه، سفارش‌های
                    استعلامی از طریق فرم تماس و پشتیبانی پیگیری می‌شوند.
                  </span>
                </div>
              ) : (
                <div className="stack gap-2">
                  {gateways.map((gateway) => (
                    <label className={`pay-option${payment === gateway.id ? ' is-selected' : ''}`} key={gateway.id}>
                      <input
                        type="radio"
                        name="payment"
                        value={gateway.id}
                        checked={payment === gateway.id}
                        onChange={() => setPayment(gateway.id)}
                      />
                      <span>
                        <strong>{gateway.title}</strong>
                        {gateway.description && <p>{gateway.description}</p>}
                      </span>
                    </label>
                  ))}
                </div>
              )}
              <p className="field__hint" style={{ marginTop: 12, display: 'flex', gap: 6, alignItems: 'center' }}>
                <Lock size={13} /> اطلاعات کارت بانکی هرگز در این فروشگاه ذخیره نمی‌شود؛ پرداخت در درگاه بانکی انجام می‌گیرد.
              </p>
            </section>
          </div>

          <aside className="summary">
            <h2 className="panel__title" style={{ marginBottom: 0, paddingBottom: 12 }}>سفارش شما</h2>
            <div className="stack gap-2" style={{ maxHeight: 240, overflowY: 'auto' }}>
              {items.map((item) => (
                <div className="summary__row" key={item.key}>
                  <span style={{ flex: 1, paddingInlineEnd: 8 }}>
                    {item.name} <span className="mono muted">×{faNum(item.quantity)}</span>
                  </span>
                  <strong>{cartLine(cart, 'total_items') && item.totals.line_total ? (Number(item.totals.line_total) / Math.pow(10, item.totals.currency_minor_unit)).toLocaleString('fa-IR') : ''}</strong>
                </div>
              ))}
            </div>
            <hr className="divider" />
            <div className="summary__row">
              <span>جمع کالاها</span>
              <strong>{cartLine(cart, 'total_items')}</strong>
            </div>
            <div className="summary__row">
              <span>هزینه ارسال</span>
              <strong>{Number(cart?.totals.total_shipping || 0) > 0 ? cartLine(cart, 'total_shipping') : 'رایگان / بر اساس روش ارسال'}</strong>
            </div>
            <div className="summary__total">
              <span>مبلغ قابل پرداخت</span>
              <span>{cartLine(cart, 'total_price')}</span>
            </div>

            {error && <div className="alert alert--error" role="alert">{error}</div>}

            <button className="btn btn--primary btn--block" type="submit" disabled={submitting || gateways.length === 0}>
              {submitting ? <span className="spinner" /> : <>ثبت سفارش و پرداخت</>}
            </button>
            <p className="field__hint" style={{ display: 'flex', gap: 6, alignItems: 'center', justifyContent: 'center' }}>
              <ShieldCheck size={13} /> سفارش در ووکامرس ثبت و وضعیت آن در حساب کاربری قابل پیگیری است.
            </p>
          </aside>
        </form>
      </div>
    </div>
  )
}
