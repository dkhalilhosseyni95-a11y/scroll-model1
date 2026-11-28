import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import {
  bridge,
  buildQuery,
  store,
  wp,
  type Cart,
  type Customer,
  type CustomerOrder,
  type FeaturedReview,
  type FiltersResponse,
  type Review,
  type StoreCategory,
  type StoreProduct,
  type StoreSettings,
  type WpPage,
  type WpPost,
} from './api'

/* ------------------------------------------------------------------ settings */

export function useSettings() {
  return useQuery({
    queryKey: ['settings'],
    queryFn: () => bridge<StoreSettings>('/settings'),
    staleTime: 5 * 60_000,
  })
}

/* ---------------------------------------------------------------- categories */

export function useCategories() {
  return useQuery({
    queryKey: ['categories'],
    queryFn: () =>
      store<StoreCategory[]>(`/products/categories${buildQuery({ per_page: 100, hide_empty: false })}`),
    staleTime: 5 * 60_000,
  })
}

/* ------------------------------------------------------------------ products */

export interface ProductQuery {
  page?: number
  perPage?: number
  search?: string
  category?: number
  orderby?: string
  order?: string
  minPrice?: number
  maxPrice?: number
  onSale?: boolean
  inStock?: boolean
  featured?: boolean
  /** Brand term id — the Store API exposes brands through its own `brand` param. */
  brand?: number
  attributes?: { taxonomy: string; termId: number }[]
  include?: number[]
}

function productParams(query: ProductQuery): Record<string, string | number | boolean | undefined> {
  const params: Record<string, string | number | boolean | undefined> = {
    page: query.page || 1,
    per_page: query.perPage || 12,
    search: query.search,
    category: query.category,
    orderby: query.orderby || 'menu_order',
    order: query.order,
    min_price: query.minPrice,
    max_price: query.maxPrice,
    on_sale: query.onSale,
    featured: query.featured,
    brand: query.brand,
    stock_status: query.inStock ? 'instock' : undefined,
  }
  if (query.include?.length) params.include = query.include.join(',')
  query.attributes?.forEach((attribute, index) => {
    params[`attributes[${index}][attribute]`] = attribute.taxonomy
    params[`attributes[${index}][term_id]`] = attribute.termId
  })
  return params
}

export function useProducts(query: ProductQuery) {
  return useQuery({
    queryKey: ['products', query],
    queryFn: async () => {
      const params = productParams(query)
      const res = await fetch(
        `/wp-json/wc/store/v1/products${buildQuery(params as Record<string, string | number>)}`,
        { credentials: 'include' },
      )
      if (!res.ok) throw new Error('دریافت محصولات ناموفق بود.')
      const items = (await res.json()) as StoreProduct[]
      return {
        items,
        total: Number(res.headers.get('X-WP-Total') || items.length),
        totalPages: Number(res.headers.get('X-WP-TotalPages') || 1),
      }
    },
    placeholderData: (previous) => previous,
    staleTime: 60_000,
  })
}

export function useProduct(slug?: string) {
  return useQuery({
    queryKey: ['product', slug],
    enabled: Boolean(slug),
    queryFn: async () => {
      const items = await store<StoreProduct[]>(`/products${buildQuery({ slug })}`)
      return items[0] || null
    },
    staleTime: 60_000,
  })
}

export function useProductsByIds(ids: number[]) {
  return useQuery({
    queryKey: ['products-by-id', ids.slice().sort().join(',')],
    enabled: ids.length > 0,
    queryFn: () =>
      store<StoreProduct[]>(`/products${buildQuery({ include: ids.join(','), per_page: 50 })}`),
    staleTime: 60_000,
  })
}

export function useRelatedProducts(product?: StoreProduct | null) {
  const category = product?.categories?.[0]?.id
  return useQuery({
    queryKey: ['related', product?.id, category],
    enabled: Boolean(product?.id),
    queryFn: () =>
      store<StoreProduct[]>(
        `/products${buildQuery({ category, exclude: product?.id, per_page: 8, orderby: 'popularity' })}`,
      ),
    staleTime: 60_000,
  })
}

export function useSearchProducts(term: string) {
  return useQuery({
    queryKey: ['search', term],
    enabled: term.trim().length >= 2,
    queryFn: () =>
      store<StoreProduct[]>(`/products${buildQuery({ search: term, per_page: 6, orderby: 'relevance' })}`),
    staleTime: 30_000,
  })
}

/* ------------------------------------------------------------------- filters */

export function useFilters() {
  return useQuery({
    queryKey: ['filters'],
    queryFn: () => bridge<FiltersResponse>('/filters'),
    staleTime: 5 * 60_000,
  })
}

/* ---------------------------------------------------------------------- cart */

export function useCart() {
  return useQuery({
    queryKey: ['cart'],
    queryFn: () => store<Cart>('/cart'),
    staleTime: 0,
    refetchOnWindowFocus: true,
  })
}

function useCartMutation<TArgs>(mutationFn: (args: TArgs) => Promise<Cart>) {
  const queryClient = useQueryClient()
  return useMutation({
    mutationFn,
    onSuccess: (cart) => {
      queryClient.setQueryData(['cart'], cart)
    },
  })
}

export function useAddToCart() {
  return useCartMutation(async ({ id, quantity }: { id: number; quantity: number }) =>
    store<Cart>('/cart/add-item', { method: 'POST', body: { id, quantity } }),
  )
}

export function useUpdateCartItem() {
  return useCartMutation(async ({ key, quantity }: { key: string; quantity: number }) =>
    store<Cart>('/cart/update-item', { method: 'POST', body: { key, quantity } }),
  )
}

export function useRemoveCartItem() {
  return useCartMutation(async ({ key }: { key: string }) =>
    store<Cart>('/cart/remove-item', { method: 'POST', body: { key } }),
  )
}

export function useApplyCoupon() {
  return useCartMutation(async ({ code }: { code: string }) =>
    store<Cart>('/cart/apply-coupon', { method: 'POST', body: { code } }),
  )
}

export function useRemoveCoupon() {
  return useCartMutation(async ({ code }: { code: string }) =>
    store<Cart>('/cart/remove-coupon', { method: 'POST', body: { code } }),
  )
}

export function useSelectShippingRate() {
  return useCartMutation(async ({ packageId, rateId }: { packageId: number; rateId: string }) =>
    store<Cart>('/cart/select-shipping-rate', {
      method: 'POST',
      body: { package_id: packageId, rate_id: rateId },
    }),
  )
}

export function useUpdateCustomer() {
  return useCartMutation(async (addresses: Record<string, unknown>) =>
    store<Cart>('/cart/update-customer', { method: 'POST', body: addresses }),
  )
}

/* --------------------------------------------------------------- auth / user */

export function useMe() {
  return useQuery({
    queryKey: ['me'],
    queryFn: () => bridge<{ user: Customer | null; wpNonce: string }>('/auth/me'),
    staleTime: 30_000,
  })
}

export function useOrders(enabled: boolean) {
  return useQuery({
    queryKey: ['orders'],
    enabled,
    queryFn: () => bridge<{ orders: CustomerOrder[] }>('/orders'),
  })
}

export function useOrder(id?: number) {
  return useQuery({
    queryKey: ['order', id],
    enabled: Boolean(id),
    queryFn: () => bridge<CustomerOrder>(`/orders/${id}`),
  })
}

export function usePaymentMethods() {
  return useQuery({
    queryKey: ['payment-methods'],
    queryFn: () => bridge<{ gateways: { id: string; title: string; description: string }[] }>('/payment-methods'),
    staleTime: 60_000,
  })
}

/* ------------------------------------------------------------------ reviews */

export function useReviews(productId?: number) {
  return useQuery({
    queryKey: ['reviews', productId],
    enabled: Boolean(productId),
    queryFn: () =>
      bridge<{ reviews: Review[]; count: number; average: number }>(`/reviews?product_id=${productId}`),
  })
}

/** Approved WooCommerce reviews across the catalog, for the homepage. */
export function useFeaturedReviews(limit = 3) {
  return useQuery({
    queryKey: ['featured-reviews', limit],
    queryFn: () =>
      bridge<{ reviews: FeaturedReview[]; count: number }>(`/featured-reviews?per_page=${limit}`),
    staleTime: 60_000,
  })
}

/* -------------------------------------------------------------------- posts */

export function usePosts(page = 1, perPage = 9) {
  return useQuery({
    queryKey: ['posts', page, perPage],
    queryFn: async () => {
      const res = await fetch(
        `/wp-json/wp/v2/posts${buildQuery({
          page,
          per_page: perPage,
          _embed: 'wp:featuredmedia,wp:term,author',
        })}`,
        { credentials: 'include' },
      )
      if (!res.ok) throw new Error('دریافت مقالات ناموفق بود.')
      return {
        items: (await res.json()) as WpPost[],
        totalPages: Number(res.headers.get('X-WP-TotalPages') || 1),
        total: Number(res.headers.get('X-WP-Total') || 0),
      }
    },
    staleTime: 5 * 60_000,
  })
}

export function usePost(slug?: string) {
  return useQuery({
    queryKey: ['post', slug],
    enabled: Boolean(slug),
    queryFn: async () => {
      const items = await wp<WpPost[]>(
        `/posts${buildQuery({ slug, _embed: 'wp:featuredmedia,wp:term,author' })}`,
      )
      return items[0] || null
    },
    staleTime: 5 * 60_000,
  })
}

export function usePage(slug?: string) {
  return useQuery({
    queryKey: ['page', slug],
    enabled: Boolean(slug),
    queryFn: async () => {
      const items = await wp<WpPage[]>(`/pages${buildQuery({ slug })}`)
      return items[0] || null
    },
    staleTime: 5 * 60_000,
  })
}

export function usePageList() {
  return useQuery({
    queryKey: ['page-list'],
    queryFn: () => wp<WpPage[]>(`/pages${buildQuery({ per_page: 50 })}`),
    staleTime: 10 * 60_000,
  })
}

/* ---------------------------------------------------------------- utilities */

export function postImage(post?: WpPost | null): string {
  const media = post?._embedded?.['wp:featuredmedia']?.[0]
  return media?.source_url ? String(media.source_url).replace(/^https?:\/\/[^/]+\//, '/') : ''
}

export function postTerms(post?: WpPost | null): string[] {
  const groups = post?._embedded?.['wp:term']
  if (!Array.isArray(groups)) return []
  return groups.flat().map((term: any) => term?.name).filter(Boolean)
}
