import { useState } from 'react'
import { Link } from 'react-router-dom'
import { Check, Clock, Mail, MapPin, Phone, Send, ShieldCheck, Truck, Wrench } from 'lucide-react'
import { bridge } from '../../lib/api'
import { useSettings } from '../../lib/queries'
import { useCategoryTree } from '../../lib/categories'

export function Footer() {
  const { data: settings } = useSettings()
  const tree = useCategoryTree()
  const [email, setEmail] = useState('')
  const [state, setState] = useState<'idle' | 'sending' | 'done' | 'error'>('idle')

  const subscribe = async (event: React.FormEvent) => {
    event.preventDefault()
    if (!email.trim()) return
    setState('sending')
    try {
      await bridge('/newsletter', { method: 'POST', body: { email: email.trim() } })
      setState('done')
      setEmail('')
    } catch {
      setState('error')
    }
  }

  const phone = settings?.phone || '09030283376'
  const mail = settings?.email || ''

  return (
    <footer className="footer">
      <div className="footer__grid-bg" aria-hidden="true" />
      <div className="container">
        <div className="footer__top">
          <div className="footer__brand">
            <Link className="brand" to="/">
              <span className="brand__mark" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                  <path d="M4 17V7l8 5 8-5v10" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
                  <circle cx="12" cy="17" r="2" fill="currentColor" />
                </svg>
              </span>
              <span className="brand__text">
                <span className="brand__name">نت‌الک شاپ</span>
                <span className="brand__tag">Network Infrastructure</span>
              </span>
            </Link>
            <p className="footer__about">
              نت‌الک شاپ تأمین‌کننده تجهیزات تخصصی شبکه و الکترونیک است: تجهیزات اکتیو و پسیو، فیبر نوری،
              دوربین مداربسته، امنیت شبکه و ابزار نصب و تست. محصولات با مشاوره فنی و ضمانت اصالت عرضه می‌شوند.
            </p>
            <div className="footer__contact">
              <a href={`tel:${phone.replace(/[^0-9+]/g, '')}`}>
                <Phone size={14} aria-hidden="true" />
                <span dir="ltr">{phone}</span>
              </a>
              {mail && (
                <a href={`mailto:${mail}`}>
                  <Mail size={14} aria-hidden="true" />
                  <span dir="ltr">{mail}</span>
                </a>
              )}
              <span>
                <MapPin size={14} aria-hidden="true" />
                {settings?.address || 'یزد'}
              </span>
              <span>
                <Clock size={14} aria-hidden="true" />
                {settings?.hours || 'شنبه تا پنجشنبه، ۹ صبح تا ۱۲ شب'}
              </span>
            </div>
          </div>

          <div className="footer__col">
            <h3>دپارتمان‌های فروشگاه</h3>
            <div className="footer__links">
              {tree.parents.slice(0, 6).map((parent) => (
                <Link key={parent.id} to={`/category/${parent.slug}`}>
                  {parent.name}
                </Link>
              ))}
            </div>
          </div>

          <div className="footer__col">
            <h3>راهنمای خرید</h3>
            <div className="footer__links">
              <Link to="/p/shopping-guide">راهنمای انتخاب تجهیزات</Link>
              <Link to="/p/shipping">شیوه‌های ارسال</Link>
              <Link to="/p/returns">شرایط بازگشت کالا</Link>
              <Link to="/p/warranty">گارانتی و خدمات پس از فروش</Link>
              <Link to="/faq">پرسش‌های متداول</Link>
              <Link to="/contact">پیگیری سفارش</Link>
            </div>
          </div>

          <div className="footer__col">
            <h3>دسترسی سریع</h3>
            <div className="footer__links">
              <Link to="/p/about">درباره ما</Link>
              <Link to="/blog">مقالات و راهنما</Link>
              <Link to="/account">حساب کاربری</Link>
              <Link to="/wishlist">علاقه‌مندی‌ها</Link>
              <Link to="/compare">مقایسه محصولات</Link>
              <Link to="/p/privacy">حریم خصوصی</Link>
              <Link to="/p/terms">قوانین و مقررات</Link>
            </div>
          </div>
        </div>

        <div className="footer__news">
          <div>
            <h3>خبرنامه فنی نت‌الک</h3>
            <p>راهنماهای انتخاب تجهیزات، نکات نصب و اطلاع از محصولات جدید — بدون ایمیل تبلیغاتی انبوه.</p>
          </div>
          <form onSubmit={subscribe}>
            <label className="sr-only" htmlFor="newsletter-email">ایمیل برای عضویت در خبرنامه</label>
            <input
              id="newsletter-email"
              type="email"
              required
              value={email}
              placeholder="ایمیل شما"
              onChange={(event) => setEmail(event.target.value)}
            />
            <button className="btn btn--primary" type="submit" disabled={state === 'sending'}>
              {state === 'sending' ? <span className="spinner" /> : <><Send size={15} /> عضویت</>}
            </button>
          </form>
          {state === 'done' && (
            <p style={{ color: '#6ee7a8', fontSize: 12, gridColumn: '1 / -1', display: 'flex', gap: 6, alignItems: 'center' }}>
              <Check size={14} /> ایمیل شما ثبت شد.
            </p>
          )}
          {state === 'error' && (
            <p style={{ color: '#ffc4c4', fontSize: 12, gridColumn: '1 / -1' }}>
              ثبت ایمیل ناموفق بود. لطفاً دوباره تلاش کنید.
            </p>
          )}
        </div>

        <div className="footer__bottom">
          <div className="footer__trust">
            <span><Truck size={14} /> ارسال به سراسر ایران</span>
            <span><ShieldCheck size={14} /> ضمانت اصالت کالا</span>
            <span><Wrench size={14} /> مشاوره فنی تخصصی</span>
          </div>
          <span>© {new Date().getFullYear()} نت‌الک شاپ — تمامی حقوق محفوظ است.</span>
        </div>
      </div>
    </footer>
  )
}
