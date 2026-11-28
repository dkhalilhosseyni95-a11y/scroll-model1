import { useEffect, useRef, useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { Search } from 'lucide-react'
import { mediaUrl, isQuoteOnly } from '../../lib/api'
import { money } from '../../lib/format'
import { useSearchProducts } from '../../lib/queries'

export function SearchBox({ compact = false }: { compact?: boolean }) {
  const [term, setTerm] = useState('')
  const [debounced, setDebounced] = useState('')
  const [open, setOpen] = useState(false)
  const navigate = useNavigate()
  const boxRef = useRef<HTMLDivElement>(null)
  const { data: results, isFetching } = useSearchProducts(debounced)

  useEffect(() => {
    const timer = window.setTimeout(() => setDebounced(term.trim()), 260)
    return () => window.clearTimeout(timer)
  }, [term])

  useEffect(() => {
    const onDocClick = (event: MouseEvent) => {
      if (boxRef.current && !boxRef.current.contains(event.target as Node)) setOpen(false)
    }
    document.addEventListener('mousedown', onDocClick)
    return () => document.removeEventListener('mousedown', onDocClick)
  }, [])

  const submit = (event: React.FormEvent) => {
    event.preventDefault()
    if (!term.trim()) return
    setOpen(false)
    navigate(`/search?q=${encodeURIComponent(term.trim())}`)
  }

  return (
    <div className="searchbox" ref={boxRef}>
      <form className="searchbox__field" role="search" onSubmit={submit}>
        <Search size={17} aria-hidden="true" />
        <input
          className="searchbox__input"
          type="search"
          value={term}
          placeholder={compact ? 'جستجوی محصول…' : 'جستجوی محصول، برند یا کد کالا…'}
          aria-label="جستجوی محصولات"
          aria-expanded={open}
          aria-controls="live-search"
          autoComplete="off"
          onChange={(event) => {
            setTerm(event.target.value)
            setOpen(true)
          }}
          onFocus={() => setOpen(true)}
          onKeyDown={(event) => {
            if (event.key === 'Escape') setOpen(false)
          }}
        />
        {!compact && (
          <button className="searchbox__submit" type="submit">
            جستجو
          </button>
        )}
      </form>

      {open && debounced.length >= 2 && (
        <div className="searchbox__panel" id="live-search" role="listbox">
          {isFetching && !results && <p className="searchbox__meta" style={{ padding: 12 }}>در حال جستجو…</p>}
          {results?.length === 0 && (
            <p className="searchbox__meta" style={{ padding: 12 }}>
              برای «{debounced}» محصولی پیدا نشد.
            </p>
          )}
          {results?.map((product) => (
            <Link
              key={product.id}
              className="searchbox__item"
              to={`/product/${product.slug}`}
              onClick={() => setOpen(false)}
            >
              <img className="searchbox__thumb" src={mediaUrl(product.images?.[0]?.src)} alt="" loading="lazy" />
              <span style={{ flex: 1, minWidth: 0 }}>
                <span className="searchbox__name">{product.name}</span>
                <span className="searchbox__meta">
                  {isQuoteOnly(product) ? 'استعلام قیمت' : money(product.prices)}
                </span>
              </span>
            </Link>
          ))}
          <Link className="searchbox__all" to={`/search?q=${encodeURIComponent(debounced)}`} onClick={() => setOpen(false)}>
            مشاهده همه نتایج
          </Link>
        </div>
      )}
    </div>
  )
}
