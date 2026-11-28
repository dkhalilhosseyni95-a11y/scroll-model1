import { useSearchParams } from 'react-router-dom'
import { Search as SearchIcon } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { ProductGrid } from '../components/ProductCard'
import { ProductSkeletons, ShopEmpty } from '../components/States'
import { useProducts } from '../lib/queries'
import { faNum } from '../lib/format'

export default function SearchPage() {
  const [params] = useSearchParams()
  const term = params.get('q') || ''
  const { data, isLoading } = useProducts({ search: term, perPage: 24, orderby: 'relevance' })

  return (
    <div className="page">
      <Seo title={term ? `جستجو: ${term}` : 'جستجو'} path={`/search?q=${encodeURIComponent(term)}`} noindex />
      <div className="container">
        <Breadcrumbs items={[{ label: 'جستجو' }]} />

        <div className="page-hero">
          <span className="eyebrow" style={{ color: '#66b8ff' }}>جستجو</span>
          <h1 style={{ marginTop: 8 }}>
            {term ? <>نتایج برای «{term}»</> : 'جستجوی محصولات'}
          </h1>
          <p>
            {term
              ? `${faNum(data?.total || 0)} کالا با این عبارت در کاتالوگ ووکامرس پیدا شد.`
              : 'نام محصول، برند یا کد کالا را از نوار جستجوی بالای صفحه وارد کنید.'}
          </p>
        </div>

        {!term && (
          <div className="empty">
            <div className="empty__icon"><SearchIcon size={24} /></div>
            <p className="empty__title">عبارتی برای جستجو وارد نشده است</p>
            <p className="empty__text">از نوار جستجوی بالای صفحه استفاده کنید.</p>
          </div>
        )}

        {term && isLoading && <ProductSkeletons count={8} />}
        {term && data && data.items.length === 0 && <ShopEmpty term={term} />}
        {term && data && data.items.length > 0 && <ProductGrid products={data.items} />}
      </div>
    </div>
  )
}
