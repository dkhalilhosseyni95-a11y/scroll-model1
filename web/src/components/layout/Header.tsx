import { useEffect, useRef, useState } from 'react'
import { Link, NavLink, useLocation } from 'react-router-dom'
import { GitCompare, Heart, LayoutGrid, Menu, Phone, ShoppingCart, Truck, User } from 'lucide-react'
import { useCart, useMe, useSettings } from '../../lib/queries'
import { useCategoryTree } from '../../lib/categories'
import { useShop } from '../../lib/shop'
import { faNum } from '../../lib/format'
import { MegaMenu } from './MegaMenu'
import { MobileNav } from './MobileNav'
import { SearchBox } from './SearchBox'

export function Header() {
  const { data: settings } = useSettings()
  const { data: me } = useMe()
  const { data: cart } = useCart()
  const tree = useCategoryTree()
  const { setCartOpen, wishlist, compare } = useShop()
  const [megaOpen, setMegaOpen] = useState(false)
  const [mobileOpen, setMobileOpen] = useState(false)
  const [compact, setCompact] = useState(false)
  const location = useLocation()
  const closeTimer = useRef<number | null>(null)

  useEffect(() => {
    const onScroll = () => setCompact(window.scrollY > 110)
    onScroll()
    window.addEventListener('scroll', onScroll, { passive: true })
    return () => window.removeEventListener('scroll', onScroll)
  }, [])

  useEffect(() => {
    setMegaOpen(false)
    setMobileOpen(false)
  }, [location.pathname, location.search])

  useEffect(() => {
    const onKey = (event: KeyboardEvent) => {
      if (event.key === 'Escape') {
        setMegaOpen(false)
        setMobileOpen(false)
      }
    }
    document.addEventListener('keydown', onKey)
    return () => document.removeEventListener('keydown', onKey)
  }, [])

  const openMega = () => {
    if (closeTimer.current) window.clearTimeout(closeTimer.current)
    setMegaOpen(true)
  }
  const scheduleClose = () => {
    if (closeTimer.current) window.clearTimeout(closeTimer.current)
    closeTimer.current = window.setTimeout(() => setMegaOpen(false), 180)
  }

  const cartCount = cart?.items_count || 0
  const loggedIn = Boolean(me?.user)

  return (
    <>
      <div className="topbar">
        <div className="container topbar__inner">
          <p className="topbar__note">
            <Truck size={14} aria-hidden="true" />
            ارسال سریع به سراسر ایران · ضمانت اصالت کالا · مشاوره تخصصی خرید
          </p>
          <div className="topbar__links">
            <Link to="/p/about">درباره ما</Link>
            <Link to="/contact">تماس با ما</Link>
            <Link to="/account/orders">پیگیری سفارش</Link>
            {settings?.phone && (
              <a className="topbar__phone" href={`tel:${settings.phone.replace(/[^0-9+]/g, '')}`}>
                <Phone size={13} aria-hidden="true" />
                {settings.phone}
              </a>
            )}
          </div>
        </div>
      </div>

      <header className={`header${compact ? ' is-compact' : ''}`}>
        <div className="container header__inner">
          <Link className="brand" to="/" aria-label="نت‌الک شاپ، صفحه اصلی">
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

          <SearchBox />

          <div className="actions">
            <Link className="actions__item" to={loggedIn ? '/account' : '/login'}>
              <User size={20} aria-hidden="true" />
              <span className="actions__label">
                <span>{loggedIn ? 'خوش آمدید' : 'حساب کاربری'}</span>
                <span>{loggedIn ? me?.user?.firstName || me?.user?.name : 'ورود / ثبت‌نام'}</span>
              </span>
            </Link>

            <Link className="actions__icon" to="/wishlist" aria-label={`علاقه‌مندی‌ها (${wishlist.length})`}>
              <Heart size={19} />
              {wishlist.length > 0 && <span className="actions__count">{faNum(wishlist.length)}</span>}
            </Link>

            <Link className="actions__icon" to="/compare" aria-label={`مقایسه محصولات (${compare.length})`}>
              <GitCompare size={19} />
              {compare.length > 0 && <span className="actions__count actions__count--muted">{faNum(compare.length)}</span>}
            </Link>

            <button
              type="button"
              className="actions__icon"
              onClick={() => setCartOpen(true)}
              aria-label={`سبد خرید (${cartCount} کالا)`}
            >
              <ShoppingCart size={19} />
              {cartCount > 0 && <span className="actions__count">{faNum(cartCount)}</span>}
            </button>

            <button
              type="button"
              className="icon-btn header__burger"
              onClick={() => setMobileOpen(true)}
              aria-label="باز کردن منو"
              aria-controls="mobile-nav"
              aria-expanded={mobileOpen}
            >
              <Menu size={20} />
            </button>
          </div>
        </div>

        <div className="mobile-search-bar">
          <SearchBox compact />
        </div>

        <nav className="nav" aria-label="منوی اصلی">
          <div className="container nav__inner">
            <button
              type="button"
              className="nav__departments"
              aria-expanded={megaOpen}
              aria-controls="mega-menu"
              onMouseEnter={openMega}
              onClick={() => setMegaOpen((open) => !open)}
            >
              <LayoutGrid size={15} aria-hidden="true" />
              دسته‌بندی دپارتمان‌ها
            </button>

            <ul className="nav__links">
              <li>
                <NavLink className="nav__link" to="/shop" end>
                  فروشگاه
                </NavLink>
              </li>
              {tree.parents.slice(0, 4).map((parent) => (
                <li key={parent.id}>
                  <NavLink className="nav__link" to={`/category/${parent.slug}`}>
                    {parent.name}
                  </NavLink>
                </li>
              ))}
              <li>
                <NavLink className="nav__link nav__link--sale" to="/shop?on_sale=1">
                  تخفیف‌دار
                </NavLink>
              </li>
              <li>
                <NavLink className="nav__link" to="/blog">
                  وبلاگ
                </NavLink>
              </li>
              <li>
                <NavLink className="nav__link" to="/contact">
                  تماس با ما
                </NavLink>
              </li>
            </ul>

            <span className="nav__spacer" />

            <Link className="nav__cta" to="/contact">
              <Phone size={14} aria-hidden="true" />
              مشاوره تخصصی خرید
            </Link>
          </div>

          {megaOpen && (
            <MegaMenu
              parents={tree.parents}
              childrenByParent={tree.childrenByParent}
              onNavigate={() => setMegaOpen(false)}
              onMouseEnter={openMega}
              onMouseLeave={scheduleClose}
            />
          )}
        </nav>
      </header>

      <MobileNav
        open={mobileOpen}
        onClose={() => setMobileOpen(false)}
        parents={tree.parents}
        childrenByParent={tree.childrenByParent}
        loggedIn={loggedIn}
      />
    </>
  )
}
