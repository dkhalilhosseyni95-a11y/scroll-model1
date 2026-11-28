import { Link } from 'react-router-dom'
import { ArrowLeft, ChevronLeft } from 'lucide-react'
import { mediaUrl, type StoreCategory } from '../../lib/api'
import { faNum } from '../../lib/format'
import { CategoryGlyph } from '../icons'

interface MegaMenuProps {
  parents: StoreCategory[]
  childrenByParent: Map<number, StoreCategory[]>
  onNavigate: () => void
  onMouseEnter: () => void
  onMouseLeave: () => void
}

/**
 * Departments panel. Built entirely from the live WooCommerce category tree, so
 * a category added in WordPress shows up here without touching the code.
 */
export function MegaMenu({ parents, childrenByParent, onNavigate, onMouseEnter, onMouseLeave }: MegaMenuProps) {
  return (
    <div className="mega" onMouseEnter={onMouseEnter} onMouseLeave={onMouseLeave} id="mega-menu">
      <div className="container mega__inner">
        {parents.slice(0, 6).map((parent) => {
          const children = childrenByParent.get(parent.id) || []
          return (
            <div key={parent.id}>
              <Link className="mega__col-title" to={`/category/${parent.slug}`} onClick={onNavigate}>
                <CategoryGlyph slug={parent.slug} size={16} />
                {parent.name}
                <ChevronLeft size={14} style={{ marginInlineStart: 'auto', opacity: 0.5 }} />
              </Link>
              <div className="mega__children">
                {children.map((child) => (
                  <Link
                    className="mega__child"
                    key={child.id}
                    to={`/category/${child.slug}`}
                    onClick={onNavigate}
                  >
                    {child.image?.src ? (
                      <img src={mediaUrl(child.image.src)} alt="" loading="lazy" width={28} height={28} />
                    ) : null}
                    <span>{child.name}</span>
                    <span className="mono" style={{ marginInlineStart: 'auto', fontSize: 10, color: 'var(--c-faint)' }}>
                      {faNum(child.count)}
                    </span>
                  </Link>
                ))}
                {children.length === 0 && (
                  <Link className="mega__child" to={`/category/${parent.slug}`} onClick={onNavigate}>
                    <span>مشاهده همه محصولات</span>
                  </Link>
                )}
              </div>
            </div>
          )
        })}

        <div className="mega__rail">
          <h3>مشاوره فنی قبل از خرید</h3>
          <p>
            انتخاب تجهیزات شبکه به تعداد کاربران، پهنای باند و زیرساخت موجود بستگی دارد. کارشناسان
            نت‌الک در انتخاب مدل درست کنار شما هستند.
          </p>
          <div className="mega__rail-list">
            <Link to="/shop" onClick={onNavigate}>
              <span>فهرست کامل محصولات</span>
              <ArrowLeft size={13} />
            </Link>
            <Link to="/shop?on_sale=1" onClick={onNavigate}>
              <span>تخفیف‌دارهای فعال</span>
              <ArrowLeft size={13} />
            </Link>
            <Link to="/blog" onClick={onNavigate}>
              <span>راهنمای انتخاب تجهیزات</span>
              <ArrowLeft size={13} />
            </Link>
          </div>
          <Link className="btn btn--light btn--sm" to="/contact" onClick={onNavigate}>
            دریافت مشاوره
          </Link>
        </div>
      </div>
    </div>
  )
}
