import { SlidersHorizontal, X } from 'lucide-react'
import type { FiltersResponse } from '../../lib/api'
import { faNum } from '../../lib/format'

export interface FilterState {
  terms: string[] // "taxonomy:termId"
  minPrice?: string
  maxPrice?: string
  inStock: boolean
}

interface FiltersProps {
  filters?: FiltersResponse
  state: FilterState
  onToggleTerm: (taxonomy: string, termId: number) => void
  onPrice: (min?: string, max?: string) => void
  onStock: (value: boolean) => void
  onReset: () => void
  activeCount: number
}

const PRIORITY = ['product_brand', 'pa_brand', 'pa_port-count', 'pa_wifi-standard', 'pa_poe', 'pa_cable-category', 'pa_camera-resolution', 'pa_rack-size', 'pa_tool-type']

export function Filters({ filters, state, onToggleTerm, onPrice, onStock, onReset, activeCount }: FiltersProps) {
  const groups = [...(filters?.groups || [])].sort((a, b) => {
    const aIndex = PRIORITY.indexOf(a.taxonomy)
    const bIndex = PRIORITY.indexOf(b.taxonomy)
    return (aIndex === -1 ? 99 : aIndex) - (bIndex === -1 ? 99 : bIndex)
  })

  const isChecked = (taxonomy: string, termId: number) => state.terms.includes(`${taxonomy}:${termId}`)

  return (
    <div className="filters">
      <div className="filters__head">
        <span style={{ display: 'inline-flex', alignItems: 'center', gap: 7 }}>
          <SlidersHorizontal size={15} />
          فیلترها
        </span>
        {activeCount > 0 && (
          <button type="button" className="link" style={{ fontSize: 11, display: 'inline-flex', alignItems: 'center', gap: 4 }} onClick={onReset}>
            <X size={12} /> پاک کردن ({faNum(activeCount)})
          </button>
        )}
      </div>

      <details className="filters__group" open>
        <summary>موجودی</summary>
        <label className="filters__option">
          <input type="checkbox" checked={state.inStock} onChange={(event) => onStock(event.target.checked)} />
          فقط کالاهای موجود
        </label>
      </details>

      <details className="filters__group" open>
        <summary>محدوده قیمت (ریال)</summary>
        <div className="price-range">
          <input
            className="input"
            type="number"
            inputMode="numeric"
            placeholder="از"
            value={state.minPrice || ''}
            onChange={(event) => onPrice(event.target.value, state.maxPrice)}
            aria-label="حداقل قیمت"
          />
          <span className="muted">—</span>
          <input
            className="input"
            type="number"
            inputMode="numeric"
            placeholder="تا"
            value={state.maxPrice || ''}
            onChange={(event) => onPrice(state.minPrice, event.target.value)}
            aria-label="حداکثر قیمت"
          />
        </div>
        {filters?.price.max ? (
          <p className="field__hint" style={{ marginTop: 6 }}>
            بازه کاتالوگ: {faNum(filters.price.min)} تا {faNum(filters.price.max)} ریال
          </p>
        ) : null}
      </details>

      {groups.map((group) => (
        <details className="filters__group" key={group.taxonomy} open={group.taxonomy === 'pa_brand'}>
          <summary>
            {group.label}
            <span className="mono" style={{ fontSize: 10, color: 'var(--c-faint)' }}>{faNum(group.terms.length)}</span>
          </summary>
          <div className="filters__options">
            {group.terms.map((term) => (
              <label className="filters__option" key={term.id}>
                <input
                  type="checkbox"
                  checked={isChecked(group.taxonomy, term.id)}
                  onChange={() => onToggleTerm(group.taxonomy, term.id)}
                />
                <span>{term.name}</span>
                <span className="filters__option-count">{faNum(term.count)}</span>
              </label>
            ))}
          </div>
        </details>
      ))}
    </div>
  )
}
