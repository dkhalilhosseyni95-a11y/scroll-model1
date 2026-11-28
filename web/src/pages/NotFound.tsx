import { Link } from 'react-router-dom'
import { ArrowLeft, Home, Search, ShoppingBag } from 'lucide-react'
import { Seo } from '../components/Seo'

export default function NotFound() {
  return (
    <div className="page">
      <Seo title="صفحه پیدا نشد" noindex />
      <div className="container" style={{ maxWidth: 640 }}>
        <div className="panel" style={{ textAlign: 'center', padding: 'var(--s-8) var(--s-5)' }}>
          <span className="mono" style={{ fontSize: 56, fontWeight: 800, color: 'var(--c-primary-100)', letterSpacing: '-0.04em' }}>
            ۴۰۴
          </span>
          <h1 style={{ fontSize: 'var(--fs-xl)', marginTop: 8, marginBottom: 8 }}>این صفحه پیدا نشد</h1>
          <p className="muted" style={{ fontSize: 'var(--fs-sm)', marginBottom: 'var(--s-5)' }}>
            نشانی وارد‌شده وجود ندارد یا صفحه جابه‌جا شده است. از مسیرهای زیر ادامه دهید.
          </p>
          <div className="row gap-2" style={{ justifyContent: 'center', flexWrap: 'wrap' }}>
            <Link className="btn btn--primary" to="/">
              <Home size={15} />
              صفحه اصلی
            </Link>
            <Link className="btn btn--ghost" to="/shop">
              <ShoppingBag size={15} />
              فروشگاه
            </Link>
            <Link className="btn btn--ghost" to="/search">
              <Search size={15} />
              جستجو
            </Link>
          </div>
          <Link className="link" to="/contact" style={{ display: 'inline-flex', gap: 6, alignItems: 'center', marginTop: 'var(--s-5)', fontSize: 'var(--fs-xs)' }}>
            نیاز به کمک دارید؟ تماس با پشتیبانی
            <ArrowLeft size={13} />
          </Link>
        </div>
      </div>
    </div>
  )
}
