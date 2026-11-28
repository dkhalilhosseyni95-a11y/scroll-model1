import { Link } from 'react-router-dom'
import { Heart } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { ProductGrid } from '../components/ProductCard'
import { EmptyState } from '../components/States'
import { useProductsByIds } from '../lib/queries'
import { useShop } from '../lib/shop'

export default function Wishlist() {
  const { wishlist } = useShop()
  const { data, isLoading } = useProductsByIds(wishlist)

  return (
    <div className="page">
      <Seo title="علاقه‌مندی‌ها" path="/wishlist" noindex />
      <div className="container">
        <Breadcrumbs items={[{ label: 'علاقه‌مندی‌ها' }]} />
        <h1 style={{ fontSize: 'var(--fs-xl)', marginBottom: 'var(--s-4)' }}>علاقه‌مندی‌ها</h1>

        {wishlist.length === 0 && (
          <EmptyState
            icon={<Heart size={24} />}
            title="لیست علاقه‌مندی‌ها خالی است"
            text="با زدن آیکن قلب روی هر محصول، آن را برای بررسی بعدی ذخیره کنید."
            action={<Link className="btn btn--primary btn--sm" to="/shop">مشاهده محصولات</Link>}
          />
        )}

        {wishlist.length > 0 && isLoading && <div className="skeleton" style={{ height: 260 }} />}
        {wishlist.length > 0 && data && <ProductGrid products={data} />}
        {wishlist.length > 0 && data && data.length === 0 && (
          <EmptyState
            title="کالاهای ذخیره‌شده در دسترس نیستند"
            text="ممکن است این محصولات از کاتالوگ فروشگاه حذف شده باشند."
            action={<Link className="btn btn--primary btn--sm" to="/shop">مشاهده محصولات</Link>}
          />
        )}
      </div>
    </div>
  )
}
