import { useMemo } from 'react'
import { useCategories } from './queries'
import type { StoreCategory } from './api'

export interface CategoryTree {
  categories: StoreCategory[]
  parents: StoreCategory[]
  childrenByParent: Map<number, StoreCategory[]>
  bySlug: Map<string, StoreCategory>
  byId: Map<number, StoreCategory>
  isLoading: boolean
}

/** The live WooCommerce category tree, as delivered by the Store API. */
export function useCategoryTree(): CategoryTree {
  const { data, isLoading } = useCategories()

  return useMemo(() => {
    const categories = (data || []).filter((category) => category.slug !== 'uncategorized')
    const byId = new Map(categories.map((category) => [category.id, category]))
    const bySlug = new Map(categories.map((category) => [category.slug, category]))
    const childrenByParent = new Map<number, StoreCategory[]>()
    categories.forEach((category) => {
      if (!category.parent) return
      const list = childrenByParent.get(category.parent) || []
      list.push(category)
      childrenByParent.set(category.parent, list)
    })
    const parents = categories
      .filter((category) => category.parent === 0)
      .sort((a, b) => a.name.localeCompare(b.name, 'fa'))

    return { categories, parents, childrenByParent, bySlug, byId, isLoading }
  }, [data, isLoading])
}

/** Ids of a category and all of its descendants. */
export function categoryBranch(tree: CategoryTree, category?: StoreCategory): number[] {
  if (!category) return []
  const ids = [category.id]
  const children = tree.childrenByParent.get(category.id) || []
  children.forEach((child) => ids.push(child.id))
  return ids
}
