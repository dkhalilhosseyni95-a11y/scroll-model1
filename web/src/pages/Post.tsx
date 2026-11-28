import { Link, useParams } from 'react-router-dom'
import { ArrowLeft, ArrowRight, BookOpen, CalendarDays, Clock, User } from 'lucide-react'
import { Seo } from '../components/Seo'
import { Breadcrumbs } from '../components/Breadcrumbs'
import { ErrorState } from '../components/States'
import { fixHtml } from '../lib/api'
import { postImage, postTerms, usePost, usePosts } from '../lib/queries'
import { formatDate, readingTime, stripHtml } from '../lib/format'

export default function PostPage() {
  const { slug } = useParams()
  const { data: post, isLoading, isError, refetch } = usePost(slug)
  const { data: latest } = usePosts(1, 3)

  if (isLoading) {
    return (
      <div className="page">
        <div className="container article"><div className="skeleton" style={{ height: 380 }} /></div>
      </div>
    )
  }

  if (isError || !post) {
    return (
      <div className="page">
        <div className="container article">
          <ErrorState message="این مقاله پیدا نشد." onRetry={() => refetch()} />
          <div style={{ textAlign: 'center', marginTop: 16 }}>
            <Link className="btn btn--primary btn--sm" to="/blog">بازگشت به مقالات</Link>
          </div>
        </div>
      </div>
    )
  }

  const image = postImage(post)
  const author = post._embedded?.author?.[0]?.name || 'تیم نت‌الک'
  const related = (latest?.items || []).filter((item) => item.id !== post.id).slice(0, 2)

  const jsonLd = {
    '@context': 'https://schema.org',
    '@type': 'Article',
    headline: stripHtml(post.title.rendered),
    datePublished: post.date,
    dateModified: post.modified,
    author: { '@type': 'Person', name: author },
    publisher: { '@type': 'Organization', name: 'نت‌الک شاپ' },
    image: image ? new URL(image, window.location.origin).toString() : undefined,
    mainEntityOfPage: window.location.href,
  }

  return (
    <div className="page">
      <Seo
        title={stripHtml(post.title.rendered)}
        description={stripHtml(post.excerpt.rendered).slice(0, 160)}
        path={`/blog/${post.slug}`}
        image={image || undefined}
        type="article"
        jsonLd={jsonLd}
      />

      <div className="container">
        <Breadcrumbs items={[{ label: 'مقالات', to: '/blog' }, { label: stripHtml(post.title.rendered).slice(0, 40) }]} />

        <article className="article">
          <header className="article__head">
            {postTerms(post)[0] && <span className="badge badge--new" style={{ width: 'fit-content' }}>{postTerms(post)[0]}</span>}
            <h1 dangerouslySetInnerHTML={{ __html: post.title.rendered }} />
            <div className="article__meta">
              <span><User size={14} /> {author}</span>
              <span><CalendarDays size={14} /> {formatDate(post.date)}</span>
              <span><Clock size={14} /> {readingTime(post.content.rendered)}</span>
            </div>
          </header>

          {image && (
            <div className="article__hero">
              <img src={image} alt="" width={1200} height={600} />
            </div>
          )}

          <div className="prose" dangerouslySetInnerHTML={{ __html: fixHtml(post.content.rendered) }} />

          <hr className="divider" />

          <div className="row gap-2" style={{ justifyContent: 'space-between', flexWrap: 'wrap' }}>
            <Link className="btn btn--ghost btn--sm" to="/blog">
              <ArrowRight size={15} />
              همه مقالات
            </Link>
            <Link className="btn btn--primary btn--sm" to="/contact">
              مشاوره فنی
              <ArrowLeft size={15} />
            </Link>
          </div>

          {related.length > 0 && (
            <section style={{ marginTop: 'var(--s-7)' }}>
              <div className="section-head">
                <h2 className="section-head__title">مقالات مرتبط</h2>
                <Link className="section-head__link" to="/blog">همه مقالات</Link>
              </div>
              <div className="post-grid">
                {related.map((item) => (
                  <Link className="post-card" key={item.id} to={`/blog/${item.slug}`}>
                    <span className="post-card__media">
                      {postImage(item) ? (
                        <img src={postImage(item)} alt="" loading="lazy" />
                      ) : (
                        <span style={{ display: 'grid', placeItems: 'center', height: '100%', color: 'var(--c-faint)' }}>
                          <BookOpen size={24} />
                        </span>
                      )}
                    </span>
                    <span className="post-card__body">
                      <span className="post-card__meta"><span>{formatDate(item.date)}</span></span>
                      <span className="post-card__title" dangerouslySetInnerHTML={{ __html: item.title.rendered }} />
                    </span>
                  </Link>
                ))}
              </div>
            </section>
          )}
        </article>
      </div>
    </div>
  )
}
