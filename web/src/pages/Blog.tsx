import { useState } from 'react'
import { Link } from 'react-router-dom'
import { ArrowLeft, BookOpen } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { Pagination } from '../components/Pagination'
import { EmptyState, ErrorState } from '../components/States'
import { postImage, postTerms, usePosts } from '../lib/queries'
import { formatDate, readingTime, stripHtml } from '../lib/format'

export default function Blog() {
  const [page, setPage] = useState(1)
  const { data, isLoading, isError, refetch } = usePosts(page, 9)

  return (
    <div className="page">
      <Seo
        title="مقالات و راهنمای شبکه"
        description="راهنمای انتخاب تجهیزات شبکه، نصب، فیبر نوری، PoE و چیدمان رک — مقالات فنی نت‌الک شاپ."
        path="/blog"
      />
      <div className="container">
        <Breadcrumbs items={[{ label: 'مقالات' }]} />
        <div className="page-hero">
          <span className="eyebrow" style={{ color: '#66b8ff' }}>دانش فنی</span>
          <h1 style={{ marginTop: 8 }}>مقالات و راهنمای شبکه</h1>
          <p>راهنمای انتخاب، نصب و نگهداری تجهیزات شبکه؛ نوشته‌شده برای انتخاب درست و اجرای اصولی.</p>
        </div>

        {isError && <ErrorState onRetry={() => refetch()} />}
        {isLoading && (
          <div className="post-grid">
            {Array.from({ length: 6 }).map((_, index) => (
              <div className="skeleton" key={index} style={{ height: 320 }} />
            ))}
          </div>
        )}

        {data && data.items.length === 0 && (
          <EmptyState title="هنوز مقاله‌ای منتشر نشده است" text="مقالات فنی به‌زودی از پنل وردپرس منتشر می‌شوند." icon={<BookOpen size={24} />} />
        )}

        {data && data.items.length > 0 && (
          <>
            <div className="post-grid">
              {data.items.map((post) => (
                <Link className="post-card" key={post.id} to={`/blog/${post.slug}`}>
                  <span className="post-card__media">
                    {postImage(post) ? (
                      <img src={postImage(post)} alt="" loading="lazy" />
                    ) : (
                      <span style={{ display: 'grid', placeItems: 'center', height: '100%', color: 'var(--c-faint)' }}>
                        <BookOpen size={26} />
                      </span>
                    )}
                  </span>
                  <span className="post-card__body">
                    <span className="post-card__meta">
                      {postTerms(post)[0] && <span className="badge badge--new">{postTerms(post)[0]}</span>}
                      <span>{formatDate(post.date)}</span>
                      <span>{readingTime(post.content.rendered)}</span>
                    </span>
                    <span className="post-card__title" dangerouslySetInnerHTML={{ __html: post.title.rendered }} />
                    <span className="post-card__excerpt">{stripHtml(post.excerpt.rendered).slice(0, 140)}</span>
                    <span className="post-card__more">
                      ادامه مطلب
                      <ArrowLeft size={13} />
                    </span>
                  </span>
                </Link>
              ))}
            </div>
            <Pagination
              page={page}
              totalPages={data.totalPages}
              onChange={(next) => {
                setPage(next)
                window.scrollTo({ top: 0, behavior: 'smooth' })
              }}
            />
          </>
        )}
      </div>
    </div>
  )
}
