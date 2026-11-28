import { Link } from 'react-router-dom'
import { HelpCircle } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { Loading } from '../components/States'
import { fixHtml } from '../lib/api'
import { usePage } from '../lib/queries'

export default function Faq() {
  const { data: page, isLoading } = usePage('faq')

  return (
    <div className="page">
      <Seo title="پرسش‌های متداول" description="پاسخ پرسش‌های رایج درباره خرید، ارسال، گارانتی و انتخاب تجهیزات شبکه." path="/faq" />
      <div className="container" style={{ maxWidth: 900 }}>
        <Breadcrumbs items={[{ label: 'پرسش‌های متداول' }]} />
        <div className="page-hero">
          <span className="eyebrow" style={{ color: '#66b8ff' }}>پشتیبانی</span>
          <h1 style={{ marginTop: 8 }}>پرسش‌های متداول</h1>
          <p>پاسخ کوتاه به پرسش‌هایی که بیشتر از ما پرسیده می‌شود.</p>
        </div>

        {isLoading && <Loading />}

        {!isLoading && !page && (
          <div className="panel" style={{ textAlign: 'center' }}>
            <span className="empty__icon" style={{ margin: '0 auto var(--s-3)' }}><HelpCircle size={24} /></span>
            <p className="empty__title">این صفحه هنوز منتشر نشده است</p>
            <p className="empty__text" style={{ marginBottom: 'var(--s-4)' }}>
              پرسش‌های متداول از پنل وردپرس مدیریت می‌شود. برای پاسخ سریع با پشتیبانی تماس بگیرید.
            </p>
            <Link className="btn btn--primary btn--sm" to="/contact">تماس با پشتیبانی</Link>
          </div>
        )}

        {page && (
          <div className="panel">
            <div className="prose" dangerouslySetInnerHTML={{ __html: fixHtml(page.content.rendered) }} />
            <hr className="divider" />
            <div className="row gap-3" style={{ justifyContent: 'space-between', flexWrap: 'wrap' }}>
              <p className="muted" style={{ fontSize: 'var(--fs-xs)' }}>پاسخ پرسش خود را پیدا نکردید؟</p>
              <Link className="btn btn--primary btn--sm" to="/contact">پرسیدن سوال</Link>
            </div>
          </div>
        )}
      </div>
    </div>
  )
}
