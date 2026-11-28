import { Outlet, useLocation } from 'react-router-dom'
import { useEffect } from 'react'
import { Header } from './Header'
import { Footer } from './Footer'
import { TrustCard } from './TrustCard'
import { CartDrawer } from './CartDrawer'
import { Toaster } from '../Toaster'

export function Layout() {
  const location = useLocation()

  useEffect(() => {
    window.scrollTo({ top: 0, behavior: 'instant' as ScrollBehavior })
  }, [location.pathname])

  return (
    <>
      <a className="skip-link" href="#main">رفتن به محتوای اصلی</a>
      <Header />
      <main id="main">
        <Outlet />
      </main>
      <TrustCard />
      <Footer />
      <CartDrawer />
      <Toaster />
    </>
  )
}
