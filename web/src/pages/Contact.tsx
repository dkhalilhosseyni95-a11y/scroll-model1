import { useState } from 'react'
import { CheckCircle2, Clock, Mail, MapPin, Phone, Send } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { bridge } from '../lib/api'
import { useSettings } from '../lib/queries'
import { normalizePhone } from '../lib/format'

export default function Contact() {
  const { data: settings } = useSettings()
  const [form, setForm] = useState({ name: '', phone: '', email: '', subject: '', message: '' })
  const [state, setState] = useState<'idle' | 'sending' | 'done'>('idle')
  const [error, setError] = useState('')

  const submit = async (event: React.FormEvent) => {
    event.preventDefault()
    setError('')
    if (!form.name.trim()) return setError('نام خود را وارد کنید.')
    if (!/^0?9\d{9}$/.test(normalizePhone(form.phone))) return setError('شماره موبایل معتبر وارد کنید.')
    if (form.message.trim().length < 10) return setError('متن پیام را کامل‌تر بنویسید.')
    setState('sending')
    try {
      await bridge('/quote', {
        method: 'POST',
        body: {
          name: form.name,
          phone: normalizePhone(form.phone),
          email: form.email,
          product: form.subject ? `تماس با ما — ${form.subject}` : 'تماس با ما',
          message: form.message,
          quantity: 1,
        },
      })
      setState('done')
      setForm({ name: '', phone: '', email: '', subject: '', message: '' })
    } catch (requestError) {
      setState('idle')
      setError(requestError instanceof Error ? requestError.message : 'ارسال پیام ناموفق بود.')
    }
  }

  return (
    <div className="page">
      <Seo
        title="تماس با ما"
        description="راه‌های ارتباط با نت‌الک شاپ برای مشاوره خرید، استعلام قیمت و پیگیری سفارش."
        path="/contact"
      />
      <div className="container">
        <Breadcrumbs items={[{ label: 'تماس با ما' }]} />
        <div className="page-hero">
          <span className="eyebrow" style={{ color: '#66b8ff' }}>پشتیبانی</span>
          <h1 style={{ marginTop: 8 }}>تماس با ما</h1>
          <p>برای مشاوره خرید، استعلام قیمت و پیگیری سفارش با ما در تماس باشید.</p>
        </div>

        <div className="contact-grid">
          <div className="stack gap-3">
            <div className="contact-card">
              <span className="contact-card__icon"><Phone size={18} /></span>
              <div>
                <strong>تلفن</strong>
                <a href={`tel:${(settings?.phone || '09030283376').replace(/[^0-9+]/g, '')}`} dir="ltr">
                  {settings?.phone || '09030283376'}
                </a>
              </div>
            </div>
            <div className="contact-card">
              <span className="contact-card__icon"><Mail size={18} /></span>
              <div>
                <strong>ایمیل</strong>
                <a href={`mailto:${settings?.email || ''}`} dir="ltr">{settings?.email || '—'}</a>
              </div>
            </div>
            <div className="contact-card">
              <span className="contact-card__icon"><MapPin size={18} /></span>
              <div>
                <strong>نشانی</strong>
                <span>{settings?.address || 'یزد'}</span>
              </div>
            </div>
            <div className="contact-card">
              <span className="contact-card__icon"><Clock size={18} /></span>
              <div>
                <strong>ساعات پاسخ‌گویی</strong>
                <span>{settings?.hours || 'شنبه تا پنجشنبه، ۹ صبح تا ۱۲ شب'}</span>
              </div>
            </div>
          </div>

          <div className="panel">
            <h2 className="panel__title">پیام خود را بنویسید</h2>
            {state === 'done' ? (
              <div className="alert alert--success" role="status">
                <CheckCircle2 size={18} />
                <span>پیام شما ثبت شد. کارشناسان ما در اولین فرصت کاری پاسخ می‌دهند.</span>
              </div>
            ) : (
              <form onSubmit={submit} className="stack gap-3">
                <div className="form-grid">
                  <div className="field">
                    <label className="field__label" htmlFor="c-name">نام و نام خانوادگی</label>
                    <input id="c-name" className="input" value={form.name} onChange={(event) => setForm({ ...form, name: event.target.value })} required />
                  </div>
                  <div className="field">
                    <label className="field__label" htmlFor="c-phone">شماره تماس</label>
                    <input id="c-phone" className="input" dir="ltr" inputMode="tel" placeholder="09xxxxxxxxx" value={form.phone} onChange={(event) => setForm({ ...form, phone: event.target.value })} required />
                  </div>
                  <div className="field">
                    <label className="field__label" htmlFor="c-email">ایمیل</label>
                    <input id="c-email" className="input" dir="ltr" type="email" value={form.email} onChange={(event) => setForm({ ...form, email: event.target.value })} />
                  </div>
                  <div className="field">
                    <label className="field__label" htmlFor="c-subject">موضوع</label>
                    <input id="c-subject" className="input" value={form.subject} onChange={(event) => setForm({ ...form, subject: event.target.value })} />
                  </div>
                  <div className="field field--full">
                    <label className="field__label" htmlFor="c-message">متن پیام</label>
                    <textarea id="c-message" className="textarea" value={form.message} onChange={(event) => setForm({ ...form, message: event.target.value })} required />
                  </div>
                </div>
                {error && <p className="field-error" role="alert">{error}</p>}
                <button className="btn btn--primary" type="submit" disabled={state === 'sending'}>
                  {state === 'sending' ? <span className="spinner" /> : <><Send size={15} /> ارسال پیام</>}
                </button>
              </form>
            )}
          </div>
        </div>
      </div>
    </div>
  )
}
