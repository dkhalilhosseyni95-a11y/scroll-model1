import { Link } from 'react-router-dom'
import { GitCompare, Trash2, X } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { EmptyState, Loading } from '../components/States'
import { Price } from '../components/ProductCard'
import { useProductsByIds } from '../lib/queries'
import { isQuoteOnly, mediaUrl, productBrand } from '../lib/api'
import { useShop } from '../lib/shop'

export default function Compare() {
  const { compare, toggleCompare, clearCompare } = useShop()
  const { data, isLoading } = useProductsByIds(compare)
  const products = data || []

  const attributeLabels: { key: string; label: string }[] = []
  products.forEach((product) => {
    product.attributes?.forEach((attribute) => {
      if (attributeLabels.some((item) => item.key === attribute.taxonomy || item.key === attribute.name)) return
      attributeLabels.push({ key: attribute.taxonomy || attribute.name, label: attribute.name })
    })
  })

  const valueOf = (product: (typeof products)[number], key: string) => {
    const attribute = product.attributes?.find((item) => item.taxonomy === key || item.name === key)
    return attribute?.terms.map((term) => term.name).join(' / ') || '—'
  }

  return (
    <div className="page">
      <Seo title="مقایسه محصولات" path="/compare" noindex />
      <div className="container">
        <Breadcrumbs items={[{ label: 'مقایسه محصولات' }]} />
        <div className="row" style={{ justifyContent: 'space-between', marginBottom: 'var(--s-4)', flexWrap: 'wrap', gap: 12 }}>
          <h1 style={{ fontSize: 'var(--fs-xl)' }}>مقایسه محصولات</h1>
          {compare.length > 0 && (
            <button type="button" className="btn btn--ghost btn--sm" onClick={clearCompare}>
              <Trash2 size={14} />
              پاک کردن لیست
            </button>
          )}
        </div>

        {compare.length === 0 && (
          <EmptyState
            icon={<GitCompare size={24} />}
            title="لیست مقایسه خالی است"
            text="حداکثر ۴ محصول را از صفحات محصول یا کارت محصولات به این لیست اضافه کنید."
            action={<Link className="btn btn--primary btn--sm" to="/shop">مشاهده محصولات</Link>}
          />
        )}

        {compare.length > 0 && isLoading && <Loading />}

        {products.length > 0 && (
          <div className="table-wrap">
            <table className="compare-table">
              <thead>
                <tr>
                  <th scope="col">مشخصات</th>
                  {products.map((product) => (
                    <th scope="col" key={product.id} style={{ minWidth: 220 }}>
                      <div className="stack gap-2">
                        <Link to={`/product/${product.slug}`}>
                          <img
                            src={mediaUrl(product.images?.[0]?.src)}
                            alt={product.name}
                            style={{ width: 92, height: 92, objectFit: 'contain', marginInline: 'auto' }}
                          />
                        </Link>
                        <Link to={`/product/${product.slug}`} style={{ fontWeight: 700, fontSize: 'var(--fs-xs)' }}>
                          {product.name}
                        </Link>
                        <button
                          type="button"
                          className="link"
                          style={{ fontSize: 11, color: 'var(--c-error)', display: 'inline-flex', gap: 4, alignItems: 'center' }}
                          onClick={() => toggleCompare(product.id)}
                        >
                          <X size={11} /> حذف
                        </button>
                      </div>
                    </th>
                  ))}
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th scope="row">برند</th>
                  {products.map((product) => (
                    <td key={product.id}>{productBrand(product) || '—'}</td>
                  ))}
                </tr>
                <tr>
                  <th scope="row">قیمت</th>
                  {products.map((product) => (
                    <td key={product.id}>
                      {isQuoteOnly(product) ? 'استعلام قیمت' : <Price product={product} />}
                    </td>
                  ))}
                </tr>
                <tr>
                  <th scope="row">موجودی</th>
                  {products.map((product) => (
                    <td key={product.id}>{product.is_in_stock ? 'موجود' : 'ناموجود'}</td>
                  ))}
                </tr>
                {attributeLabels.map((label) => (
                  <tr key={label.key}>
                    <th scope="row">{label.label}</th>
                    {products.map((product) => (
                      <td key={product.id}>{valueOf(product, label.key)}</td>
                    ))}
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  )
}
