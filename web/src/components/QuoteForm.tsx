import { useState } from 'react'
import { CheckCircle2, Send } from 'lucide-react'
import { bridge } from '../lib/api'
import { normalizePhone } from '../lib/format'

interface QuoteFormProps {
  productName: string
  defaultQuantity?: number
}

/** Price / stock inquiry for products that are quote-only in WooCommerce. */
export function QuoteForm({ productName, defaultQuantity = 1 }: QuoteFormProps) {
  const [form, setForm] = useState({ name: '', phone: '', email: '', message: '' })
  const [state, setState] = useState<'idle' | 'sending' | 'done'>('idle')
  const [error, setError] = useState('')

  const submit = async (event: React.FormEvent) => {
    event.preventDefault()
    setError('')
    if (!form.name.trim()) {
      setError('نام خود را وارد کنید.')
      return
    }
    if (!/^0?9\d{9}$/.test(normalizePhone(form.phone))) {
      setError('شماره موبایل معتبر وارد کنید.')
      return
    }
    setState('sending')
    try {
      await bridge('/quote', {
        method: 'POST',
        body: {
          name: form.name,
          phone: normalizePhone(form.phone),
          email: form.email,
          message: form.message,
          product: productName,
          quantity: defaultQuantity,
        },
      })
      setState('done')
    } catch (requestError) {
      setState('idle')
      setError(requestError instanceof Error ? requestError.message : 'ثبت درخواست ناموفق بود.')
    }
  }

  if (state === 'done') {
    return (
      <div className="alert alert--success" role="status">
        <CheckCircle2 size={18} />
        <span>
          درخواست استعلام ثبت شد. کارشناسان نت‌الک در اولین فرصت کاری با شما تماس می‌گیرند. برای پیگیری
          سریع‌تر می‌توانید با پشتیبانی تماس بگیرید.
        </span>
      </div>
    )
  }

  return (
    <form onSubmit={submit} style={{ display: 'grid', gap: 'var(--s-3)' }}>
      <div className="form-grid">
        <div className="field">
          <label className="field__label" htmlFor="quote-name">نام و نام خانوادگی</label>
          <input
            id="quote-name"
            className="input"
            value={form.name}
            onChange={(event) => setForm({ ...form, name: event.target.value })}
            required
          />
        </div>
        <div className="field">
          <label className="field__label" htmlFor="quote-phone">شماره موبایل</label>
          <input
            id="quote-phone"
            className="input"
            inputMode="tel"
            dir="ltr"
            placeholder="09xxxxxxxxx"
            value={form.phone}
            onChange={(event) => setForm({ ...form, phone: event.target.value })}
            required
          />
        </div>
        <div className="field field--full">
          <label className="field__label" htmlFor="quote-email">ایمیل (اختیاری)</label>
          <input
            id="quote-email"
            className="input"
            type="email"
            dir="ltr"
            value={form.email}
            onChange={(event) => setForm({ ...form, email: event.target.value })}
          />
        </div>
        <div className="field field--full">
          <label className="field__label" htmlFor="quote-message">توضیح درخواست (تعداد، زمان تحویل، مشخصات مورد نیاز)</label>
          <textarea
            id="quote-message"
            className="textarea"
            value={form.message}
            onChange={(event) => setForm({ ...form, message: event.target.value })}
          />
        </div>
      </div>
      {error && <p className="field-error" role="alert">{error}</p>}
      <button className="btn btn--primary" type="submit" disabled={state === 'sending'}>
        {state === 'sending' ? <span className="spinner" /> : <><Send size={15} /> ارسال درخواست استعلام</>}
      </button>
    </form>
  )
}
