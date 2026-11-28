import { useState } from 'react'
import { Link } from 'react-router-dom'
import { ArrowLeft, BookOpen, ChevronDown, ChevronUp } from 'lucide-react'
import { fixHtml } from '../../lib/api'

/** Store introduction rendered from a WordPress page so the owner edits it in wp-admin. */
export function SeoContent({
  title,
  html,
  links = [],
}: {
  title: string
  html?: string
  links?: { label: string; to: string }[]
}) {
  const [open, setOpen] = useState(false)
  if (!html && links.length === 0) return null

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
          {html && (
            <>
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
                {open ? 'بستن متن' : 'بیشتر بخوانید'}
                {open ? <ChevronUp size={15} /> : <ChevronDown size={15} />}
              </button>
            </>
          )}

          {links.length > 0 && (
            <div className="guide-box">
              <div className="guide-box__head">
                <span className="guide-box__icon">
                  <BookOpen size={17} aria-hidden="true" />
                </span>
                <div>
                  <strong>راهنمای خرید سریع</strong>
                  <span>از دسته‌بندی مناسب شروع کنید یا راهنمای تخصصی را بخوانید.</span>
                </div>
              </div>
              <div className="guide-box__links">
                {links.map((link) => (
                  <Link key={link.to} to={link.to}>
                    {link.label}
                    <ArrowLeft size={13} aria-hidden="true" />
                  </Link>
                ))}
              </div>
            </div>
          )}
        </div>
      </div>
    </section>
  )
}
