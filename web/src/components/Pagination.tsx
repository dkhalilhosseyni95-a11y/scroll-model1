import { ChevronRight, ChevronLeft } from 'lucide-react'
import { faNum } from '../lib/format'

interface PaginationProps {
  page: number
  totalPages: number
  onChange: (page: number) => void
}

export function Pagination({ page, totalPages, onChange }: PaginationProps) {
  if (totalPages <= 1) return null

  const pages: (number | 'dots')[] = []
  const push = (value: number | 'dots') => pages.push(value)
  const windowStart = Math.max(1, page - 1)
  const windowEnd = Math.min(totalPages, page + 1)

  if (windowStart > 1) {
    push(1)
    if (windowStart > 2) push('dots')
  }
  for (let i = windowStart; i <= windowEnd; i += 1) push(i)
  if (windowEnd < totalPages) {
    if (windowEnd < totalPages - 1) push('dots')
    push(totalPages)
  }

  return (
    <nav className="pagination" aria-label="صفحه‌بندی">
      <button
        type="button"
        className="pagination__btn"
        onClick={() => onChange(page - 1)}
        disabled={page <= 1}
        aria-label="صفحه قبل"
      >
        <ChevronRight size={16} />
      </button>
      {pages.map((item, index) =>
        item === 'dots' ? (
          <span key={`dots-${index}`} className="pagination__btn" style={{ border: 0, background: 'none' }}>
            …
          </span>
        ) : (
          <button
            key={item}
            type="button"
            className="pagination__btn"
            aria-current={item === page ? 'page' : undefined}
            onClick={() => onChange(item)}
          >
            {faNum(item)}
          </button>
        ),
      )}
      <button
        type="button"
        className="pagination__btn"
        onClick={() => onChange(page + 1)}
        disabled={page >= totalPages}
        aria-label="صفحه بعد"
      >
        <ChevronLeft size={16} />
      </button>
    </nav>
  )
}
