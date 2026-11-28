import { Link } from 'react-router-dom'
import { Network } from 'lucide-react'
import { mediaUrl, type StoreCategory } from '../../lib/api'

/**
 * Compact department strip shown at the top of the shop listing, above the
 * filters. Categories come from WooCommerce in the order set in the theme
 * settings panel.
 */
export function MainCategories({ categories }: { categories: StoreCategory[] }) {
  if (categories.length === 0) return null

  return (
    <nav className="main-cats" aria-label="دسته‌بندی‌های اصلی فروشگاه">
      {categories.map((category) => (
        <Link className="main-cat" key={category.id} to={`/category/${category.slug}`}>
          <span className="main-cat__media">
            {category.image?.src ? (
              <img
                src={mediaUrl(category.image.src)}
                alt={category.name}
                loading="lazy"
                width={160}
                height={160}
              />
            ) : (
              <Network size={24} color="var(--c-primary)" aria-hidden="true" />
            )}
          </span>
          <span className="main-cat__name">{category.name}</span>
        </Link>
      ))}
    </nav>
  )
}
