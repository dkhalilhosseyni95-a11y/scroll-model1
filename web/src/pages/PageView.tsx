import { Link, useParams } from 'react-router-dom'
import { FileText } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { EmptyState, Loading } from '../components/States'
import { fixHtml } from '../lib/api'
import { usePage } from '../lib/queries'
import { stripHtml } from '../lib/format'

/**
 * Any WordPress page (about, shopping guide, shipping, returns, warranty,
 * privacy, terms …). The content lives in wp-admin and is edited there.
 */
export default function PageView() {
  const { slug } = useParams()
  const { data: page, isLoading } = usePage(slug)

  const title = page ? stripHtml(page.title.rendered) : ''

  return (
    <div className="page">
      <Seo title={title || 'صفحه'} description={page ? stripHtml(page.excerpt.rendered).slice(0, 160) : undefined} path={`/p/${slug}`} />
      <div className="container">
        <Breadcrumbs items={[{ label: title || 'صفحه' }]} />

        {isLoading && <Loading />}

        {!isLoading && !page && (
          <EmptyState
            icon={<FileText size={24} />}
            title="این صفحه منتشر نشده است"
            text="محتوای این صفحه هنوز در وردپرس ایجاد نشده است. برای دریافت اطلاعات، با پشتیبانی فروشگاه تماس بگیرید."
            action={<Link className="btn btn--primary btn--sm" to="/contact">تماس با پشتیبانی</Link>}
          />
        )}

        {page && (
          <div className="panel" style={{ maxWidth: 900, marginInline: 'auto' }}>
            <h1 style={{ fontSize: 'clamp(1.3rem, 1.1rem + 1vw, 1.9rem)', marginBottom: 'var(--s-4)', paddingBottom: 'var(--s-3)', borderBottom: '1px solid var(--c-border)' }}>
              {title}
            </h1>
            <div className="prose" dangerouslySetInnerHTML={{ __html: fixHtml(page.content.rendered) }} />
          </div>
        )}
      </div>
    </div>
  )
}
