import { useState } from 'react'
import { Link } from 'react-router-dom'
import { ChevronDown, LogIn, X } from 'lucide-react'
import { mediaUrl, type StoreCategory } from '../../lib/api'
import { faNum } from '../../lib/format'

interface MobileNavProps {
  open: boolean
  onClose: () => void
  parents: StoreCategory[]
  childrenByParent: Map<number, StoreCategory[]>
  loggedIn: boolean
}

export function MobileNav({ open, onClose, parents, childrenByParent, loggedIn }: MobileNavProps) {
  const [expanded, setExpanded] = useState<number | null>(null)

  if (!open) return null

  return (
    <div className="mobile-drawer" role="dialog" aria-modal="true" aria-label="منوی سایت">
      <div className="mobile-drawer__scrim" onClick={onClose} />
      <div className="mobile-drawer__panel">
        <div className="mobile-drawer__head">
          <strong style={{ fontSize: 'var(--fs-sm)' }}>منوی نت‌الک</strong>
          <button type="button" className="icon-btn" onClick={onClose} aria-label="بستن منو">
            <X size={18} />
          </button>
        </div>
        <div className="mobile-drawer__body">
          <nav aria-label="دسته‌بندی محصولات">
            {parents.map((parent) => {
              const children = childrenByParent.get(parent.id) || []
              const isOpen = expanded === parent.id
              return (
                <div key={parent.id}>
                  <button
                    type="button"
                    className="mnav__toggle"
                    aria-expanded={isOpen}
                    aria-controls={`mnav-${parent.id}`}
                    onClick={() => setExpanded(isOpen ? null : parent.id)}
                  >
                    <span>{parent.name}</span>
                    <ChevronDown
                      size={16}
                      style={{ transform: isOpen ? 'rotate(180deg)' : 'none', transition: 'transform .18s' }}
                    />
                  </button>
                  {isOpen && (
                    <div className="mnav__children" id={`mnav-${parent.id}`}>
                      <Link className="mnav__child" to={`/category/${parent.slug}`} onClick={onClose}>
                        همه محصولات {parent.name}
                        <span className="mono" style={{ marginInlineStart: 'auto', fontSize: 10 }}>
                          {faNum(parent.count)}
                        </span>
                      </Link>
                      {children.map((child) => (
                        <Link className="mnav__child" key={child.id} to={`/category/${child.slug}`} onClick={onClose}>
                          {child.image?.src ? <img src={mediaUrl(child.image.src)} alt="" loading="lazy" /> : null}
                          {child.name}
                        </Link>
                      ))}
                    </div>
                  )}
                </div>
              )
            })}
          </nav>

          <div className="mnav__section">
            <Link className="mnav__link" to="/shop" onClick={onClose}>فروشگاه</Link>
            <Link className="mnav__link" to="/shop?on_sale=1" onClick={onClose}>محصولات تخفیف‌دار</Link>
            <Link className="mnav__link" to="/blog" onClick={onClose}>مقالات و راهنما</Link>
            <Link className="mnav__link" to="/contact" onClick={onClose}>تماس با ما</Link>
          </div>

          <div className="mnav__section">
            <Link className="mnav__link" to="/wishlist" onClick={onClose}>علاقه‌مندی‌ها</Link>
            <Link className="mnav__link" to="/compare" onClick={onClose}>مقایسه محصولات</Link>
            {loggedIn ? (
              <Link className="mnav__link" to="/account" onClick={onClose}>حساب کاربری</Link>
            ) : (
              <Link className="mnav__link" to="/login" onClick={onClose}>
                <span style={{ display: 'inline-flex', alignItems: 'center', gap: 8 }}>
                  <LogIn size={16} /> ورود / ثبت‌نام
                </span>
              </Link>
            )}
          </div>
        </div>
      </div>
    </div>
  )
}
