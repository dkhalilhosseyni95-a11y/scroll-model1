import { useState } from 'react'
import { ChevronDown, ChevronUp } from 'lucide-react'
import { fixHtml } from '../../lib/api'

/** Store introduction rendered from a WordPress page so the owner edits it in wp-admin. */
export function SeoContent({ title, html }: { title: string; html?: string }) {
  const [open, setOpen] = useState(false)
  if (!html) return null

  return (
    <section className="section">
      <div className="container">
        <div className="seo-block">
          <div className="section-head" style={{ marginBottom: 'var(--s-4)' }}>
            <div>
              <span className="eyebrow">راهنمای خرید</span>
              <h2 className="section-head__title" style={{ marginTop: 8 }}>{title}</h2>
            </div>
          </div>
          <div
            className={`seo-block__body prose${open ? ' is-open' : ''}`}
            dangerouslySetInnerHTML={{ __html: fixHtml(html) }}
          />
          <button
            type="button"
            className="seo-block__toggle"
            aria-expanded={open}
            onClick={() => setOpen((value) => !value)}
          >
            {open ? 'بستن متن' : 'ادامه مطلب'}
            {open ? <ChevronUp size={15} /> : <ChevronDown size={15} />}
          </button>
        </div>
      </div>
    </section>
  )
}
