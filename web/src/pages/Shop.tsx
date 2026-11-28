import { useMemo, useState } from 'react'
import { Link, useParams, useSearchParams } from 'react-router-dom'
import { LayoutGrid, Network, SlidersHorizontal, X } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { Pagination } from '../components/Pagination'
import { ProductGrid } from '../components/ProductCard'
import { ErrorState, ProductSkeletons, ShopEmpty } from '../components/States'
import { Filters, type FilterState } from '../components/shop/Filters'
import { MainCategories } from '../components/shop/MainCategories'
import { orderedParents, useCategoryTree } from '../lib/categories'
import { useFilters, useProducts, useSettings } from '../lib/queries'
import { mediaUrl, type StoreCategory } from '../lib/api'
import { faNum, stripHtml } from '../lib/format'

const SORTS: { value: string; label: string; orderby: string; order?: string }[] = [
  { value: 'menu_order', label: 'پیش‌فرض فروشگاه', orderby: 'menu_order' },
  { value: 'popularity', label: 'محبوب‌ترین', orderby: 'popularity' },
  { value: 'rating', label: 'بیشترین امتیاز', orderby: 'rating' },
  { value: 'date', label: 'جدیدترین', orderby: 'date', order: 'desc' },
  { value: 'price-asc', label: 'ارزان‌ترین', orderby: 'price', order: 'asc' },
  { value: 'price-desc', label: 'گران‌ترین', orderby: 'price', order: 'desc' },
]

export default function Shop() {
  const { slug } = useParams()
  const [params, setParams] = useSearchParams()
  const [filtersOpen, setFiltersOpen] = useState(false)
  const tree = useCategoryTree()
  const { data: filters } = useFilters()
  const { data: settings } = useSettings()

  const category: StoreCategory | undefined = slug ? tree.bySlug.get(slug) : undefined
  const children = category ? tree.childrenByParent.get(category.id) || [] : []
  const mainCategories = orderedParents(tree.parents, settings?.shopCategories).slice(0, 6)

  const page = Number(params.get('page') || 1)
  const sort = params.get('sort') || 'menu_order'
  const sortConfig = SORTS.find((item) => item.value === sort) || SORTS[0]
  const state: FilterState = {
    terms: params.getAll('attr'),
    minPrice: params.get('min_price') || undefined,
    maxPrice: params.get('max_price') || undefined,
    inStock: params.get('stock') === '1',
  }

  // Brands are a taxonomy of their own in WooCommerce and the Store API filters
  // them with a dedicated `brand` parameter; every other facet goes through
  // `attributes[...]`.
  const BRAND_TAXONOMIES = ['product_brand', 'pa_brand']
  const brandTermId = useMemo(() => {
    const entry = state.terms.map((value) => value.split(':')).find(([tax]) => BRAND_TAXONOMIES.includes(tax))
    return entry ? Number(entry[1]) : undefined
  }, [state.terms])

  const attributes = useMemo(
    () =>
      state.terms
        .filter((entry) => !BRAND_TAXONOMIES.includes(entry.split(':')[0]))
        .map((entry) => {
          const [taxonomy, termId] = entry.split(':')
          return { taxonomy, termId: Number(termId) }
        })
        .filter((item) => item.taxonomy && Number.isFinite(item.termId)),
    [state.terms],
  )

  const query = {
    page,
    perPage: 12,
    category: category?.id,
    orderby: sortConfig.orderby,
    order: sortConfig.order,
    minPrice: state.minPrice ? Number(state.minPrice) : undefined,
    maxPrice: state.maxPrice ? Number(state.maxPrice) : undefined,
    inStock: state.inStock,
    onSale: params.get('on_sale') === '1',
    search: params.get('q') || undefined,
    brand: brandTermId,
    attributes,
  }

  const products = useProducts(query)

  const setParam = (key: string, value: string | null, resetPage = true) => {
    const next = new URLSearchParams(params)
    if (value === null || value === '') next.delete(key)
    else next.set(key, value)
    if (resetPage) next.delete('page')
    setParams(next, { replace: true })
  }

  const toggleTerm = (taxonomy: string, termId: number) => {
    const next = new URLSearchParams(params)
    const values = next.getAll('attr')
    const token = `${taxonomy}:${termId}`
    next.delete('attr')
    const updated = values.includes(token) ? values.filter((value) => value !== token) : [...values, token]
    updated.forEach((value) => next.append('attr', value))
    next.delete('page')
    setParams(next, { replace: true })
  }

  const setPrice = (min?: string, max?: string) => {
    const next = new URLSearchParams(params)
    if (min) next.set('min_price', min)
    else next.delete('min_price')
    if (max) next.set('max_price', max)
    else next.delete('max_price')
    next.delete('page')
    setParams(next, { replace: true })
  }

  const reset = () => {
    const next = new URLSearchParams()
    if (params.get('q')) next.set('q', params.get('q')!)
    setParams(next, { replace: true })
  }

  const activeCount =
    state.terms.length + (state.minPrice ? 1 : 0) + (state.maxPrice ? 1 : 0) + (state.inStock ? 1 : 0)

  const activeLabels = state.terms
    .map((entry) => {
      const [taxonomy, termId] = entry.split(':')
      const group = filters?.groups.find((item) => item.taxonomy === taxonomy)
      const term = group?.terms.find((item) => item.id === Number(termId))
      return term ? { label: term.name, token: entry } : null
    })
    .filter(Boolean) as { label: string; token: string }[]

  const title = category?.name || (params.get('on_sale') ? 'محصولات تخفیف‌دار' : 'فروشگاه')
  const description = category?.description ? stripHtml(category.description) : ''

  const breadcrumbs = category
    ? [
        { label: 'فروشگاه', to: '/shop' },
        ...(category.parent && tree.byId.get(category.parent)
          ? [{ label: tree.byId.get(category.parent)!.name, to: `/category/${tree.byId.get(category.parent)!.slug}` }]
          : []),
        { label: category.name },
      ]
    : [{ label: 'فروشگاه' }]

  const filterPanel = (
    <Filters
      filters={filters}
      state={state}
      onToggleTerm={toggleTerm}
      onPrice={setPrice}
      onStock={(value) => setParam('stock', value ? '1' : null)}
      onReset={reset}
      activeCount={activeCount}
    />
  )

  return (
    <div className="page">
      <Seo
        title={category ? `خرید ${category.name}` : 'فروشگاه تجهیزات شبکه'}
        description={
          description ||
          'فهرست کامل تجهیزات شبکه و الکترونیک نت‌الک شاپ با امکان فیلتر بر اساس برند، قیمت، موجودی و مشخصات فنی.'
        }
        path={category ? `/category/${category.slug}` : '/shop'}
        jsonLd={{
          '@context': 'https://schema.org',
          '@type': 'BreadcrumbList',
          itemListElement: breadcrumbs.map((crumb, index) => ({
            '@type': 'ListItem',
            position: index + 1,
            name: crumb.label,
            item: crumb.to ? `${window.location.origin}${crumb.to}` : undefined,
          })),
        }}
      />

      <div className="container">
        <Breadcrumbs items={breadcrumbs} />

        {category && (
          <header className="cat-head">
            <div className="cat-head__media">
              {category.image?.src ? (
                <img src={mediaUrl(category.image.src)} alt={category.name} width={200} height={200} />
              ) : (
                <Network size={30} color="var(--c-primary)" />
              )}
            </div>
            <div>
              <h1>{category.name}</h1>
              {description && <p>{description}</p>}
              {children.length > 0 && (
                <div className="cat-head__subs">
                  {children.map((child) => (
                    <Link className="chip" key={child.id} to={`/category/${child.slug}`}>
                      {child.name}
                      <span className="mono" style={{ fontSize: 10, color: 'var(--c-faint)' }}>{faNum(child.count)}</span>
                    </Link>
                  ))}
                </div>
              )}
            </div>
          </header>
        )}

        {!category && (
          <div className="page-hero">
            <span className="eyebrow" style={{ color: '#66b8ff' }}>کاتالوگ</span>
            <h1 style={{ marginTop: 8 }}>
              {params.get('q') ? `نتایج جستجو برای «${params.get('q')}»` : 'فروشگاه تجهیزات شبکه'}
            </h1>
            <p>
              همه محصولات با قیمت و موجودی به‌روز از ووکامرس نمایش داده می‌شوند. با فیلتر برند،
              مشخصات فنی و موجودی، مدل مناسب پروژه خود را پیدا کنید.
            </p>
          </div>
        )}

        {!category && mainCategories.length > 0 && <MainCategories categories={mainCategories} />}

        <div className="shop">
          <aside className="shop__aside" aria-label="فیلتر محصولات">
            {filterPanel}
          </aside>

          <div>
            <div className="shop__toolbar">
              <button
                type="button"
                className="btn btn--ghost btn--sm shop__mobile-filters"
                onClick={() => setFiltersOpen(true)}
              >
                <SlidersHorizontal size={15} />
                فیلترها
                {activeCount > 0 && <span className="badge badge--new">{faNum(activeCount)}</span>}
              </button>
              <span className="shop__count">
                <strong>{faNum(products.data?.total || 0)}</strong> کالا
              </span>
              <label className="shop__sort">
                مرتب‌سازی:
                <select
                  className="select"
                  value={sort}
                  onChange={(event) => setParam('sort', event.target.value)}
                  aria-label="مرتب‌سازی محصولات"
                >
                  {SORTS.map((option) => (
                    <option key={option.value} value={option.value}>{option.label}</option>
                  ))}
                </select>
              </label>
            </div>

            {activeLabels.length > 0 && (
              <div className="active-filters">
                {activeLabels.map((item) => (
                  <span className="active-filter" key={item.token}>
                    {item.label}
                    <button type="button" onClick={() => {
                      const [taxonomy, termId] = item.token.split(':')
                      toggleTerm(taxonomy, Number(termId))
                    }} aria-label={`حذف فیلتر ${item.label}`}>
                      <X size={10} />
                    </button>
                  </span>
                ))}
                {state.inStock && (
                  <span className="active-filter">
                    فقط موجود
                    <button type="button" onClick={() => setParam('stock', null)} aria-label="حذف فیلتر موجودی">
                      <X size={10} />
                    </button>
                  </span>
                )}
              </div>
            )}

            {products.isError && <ErrorState onRetry={() => products.refetch()} />}
            {products.isLoading && <ProductSkeletons count={9} />}
            {products.data && products.data.items.length === 0 && <ShopEmpty term={params.get('q') || undefined} />}
            {products.data && products.data.items.length > 0 && (
              <>
                <ProductGrid products={products.data.items} />
                <Pagination
                  page={page}
                  totalPages={products.data.totalPages}
                  onChange={(next) => {
                    setParam('page', String(next), false)
                    window.scrollTo({ top: 0, behavior: 'smooth' })
                  }}
                />
              </>
            )}
          </div>
        </div>
      </div>

      {filtersOpen && (
        <div className="drawer-root" role="dialog" aria-modal="true" aria-label="فیلتر محصولات">
          <div className="drawer-scrim" onClick={() => setFiltersOpen(false)} />
          <aside className="drawer" style={{ width: 'min(380px, 100vw)' }}>
            <header className="drawer__head">
              <span className="drawer__title">
                <LayoutGrid size={16} style={{ display: 'inline', marginInlineEnd: 6 }} />
                فیلتر محصولات
              </span>
              <button type="button" className="icon-btn" onClick={() => setFiltersOpen(false)} aria-label="بستن فیلترها">
                <X size={18} />
              </button>
            </header>
            <div className="drawer__body">{filterPanel}</div>
            <footer className="drawer__foot">
              <button type="button" className="btn btn--primary btn--block" onClick={() => setFiltersOpen(false)}>
                نمایش {faNum(products.data?.total || 0)} کالا
              </button>
            </footer>
          </aside>
        </div>
      )}
    </div>
  )
}
