import { Link } from 'react-router-dom'
import {
  ArrowLeft,
  BookOpen,
  Camera,
  Cable,
  Network,
  ShieldCheck,
  Star,
} from 'lucide-react'
import { Seo } from '../components/Seo'
import { ProductGrid } from '../components/ProductCard'
import { ProductSkeletons } from '../components/States'
import { Hero } from '../components/home/Hero'
import { SeoContent } from '../components/home/SeoContent'
import { orderedParents, useCategoryTree } from '../lib/categories'
import {
  useFeaturedReviews,
  useFilters,
  usePage,
  usePosts,
  useProducts,
  useSettings,
  postImage,
} from '../lib/queries'
import { mediaUrl } from '../lib/api'
import { faNum, formatDate, stripHtml } from '../lib/format'

function SectionHead({
  eyebrow,
  title,
  sub,
  link,
}: {
  eyebrow: string
  title: string
  sub?: string
  link?: { to: string; label: string }
}) {
  return (
    <div className="section-head">
      <div>
        <span className="eyebrow">{eyebrow}</span>
        <h2 className="section-head__title" style={{ marginTop: 6 }}>{title}</h2>
        {sub && <p className="section-head__sub">{sub}</p>}
      </div>
      {link && (
        <Link className="section-head__link" to={link.to}>
          {link.label}
          <ArrowLeft size={14} />
        </Link>
      )}
    </div>
  )
}

export default function Home() {
  const tree = useCategoryTree()
  const { data: settings } = useSettings()
  const featured = useProducts({ perPage: 6, featured: true })
  const bestsellers = useProducts({ perPage: 6, orderby: 'popularity' })
  const latest = useProducts({ perPage: 6, orderby: 'date', order: 'desc' })
  const onSale = useProducts({ perPage: 6, onSale: true })
  const { data: filters } = useFilters()
  const { data: posts } = usePosts(1, 3)
  const { data: guide } = usePage('shopping-guide')
  const { data: reviewData } = useFeaturedReviews(3)

  const parents = orderedParents(tree.parents, settings?.shopCategories)
  const reviews = reviewData?.reviews?.slice(0, 3) || []
  const collections = parents.slice(0, 3)
  const brandGroup = filters?.groups.find(
    (group) => group.taxonomy === 'product_brand' || group.taxonomy === 'pa_brand',
  )
  const heroProduct = featured.data?.items?.[0] || bestsellers.data?.items?.[0]

  // Brands come from the theme settings panel; until the owner adds any, the
  // live WooCommerce brand taxonomy keeps the section populated.
  const themeBrands = settings?.brands || []
  const brands =
    themeBrands.length > 0
      ? themeBrands
      : (brandGroup?.terms || []).map((brand) => ({
          name: brand.name,
          image: '',
          url: `/shop?attr=${brandGroup!.taxonomy}:${brand.id}`,
        }))

  const guideLinks = [
    ...parents.slice(0, 6).map((parent) => ({ label: parent.name, to: `/category/${parent.slug}` })),
    { label: 'همه محصولات فروشگاه', to: '/shop' },
    { label: 'مقالات آموزشی', to: '/blog' },
    { label: 'راهنمای خرید', to: '/p/shopping-guide' },
  ]

  const jsonLd = [
    {
      '@context': 'https://schema.org',
      '@type': 'Organization',
      name: 'نت‌الک شاپ',
      url: window.location.origin,
      description: settings?.description || 'تجهیزات تخصصی شبکه و الکترونیک',
      telephone: settings?.phone,
      email: settings?.email,
      address: { '@type': 'PostalAddress', addressCountry: 'IR', addressLocality: settings?.address },
    },
    {
      '@context': 'https://schema.org',
      '@type': 'WebSite',
      name: 'نت‌الک شاپ',
      url: window.location.origin,
      potentialAction: {
        '@type': 'SearchAction',
        target: `${window.location.origin}/search?q={search_term_string}`,
        'query-input': 'required name=search_term_string',
      },
    },
  ]

  return (
    <>
      <Seo
        title="خرید تجهیزات شبکه، فیبر نوری و دوربین مداربسته"
        description="فروشگاه تخصصی تجهیزات شبکه و الکترونیک: روتر، سوئیچ، اکسس‌پوینت، تجهیزات پسیو، فیبر نوری، دوربین مداربسته، امنیت شبکه و ابزار نصب و تست با مشاوره فنی و ضمانت اصالت کالا."
        path="/"
        jsonLd={jsonLd}
      />

      <Hero
        background={settings?.heroBg}
        backgroundPosition={settings?.heroBgPosition}
        overlay={settings?.heroBgOverlay}
        image={heroProduct?.images?.[0]?.src}
        categoryLinks={parents.slice(0, 6).map((parent) => ({ name: parent.name, slug: parent.slug }))}
      />

      {/* ------------------------------------------------ departments */}
      <section className="section" style={{ paddingTop: 'var(--s-6)' }}>
        <div className="container">
          <SectionHead
            eyebrow="دپارتمان‌ها"
            title="خرید بر اساس دسته‌بندی"
            sub="شش دپارتمان تخصصی، از تجهیزات اکتیو تا ابزار نصب و تست"
            link={{ to: '/shop', label: 'مشاهده همه' }}
          />
          <div className="cat-tiles">
            {tree.isLoading &&
              Array.from({ length: 6 }).map((_, index) => (
                <div className="skeleton" key={index} style={{ aspectRatio: '0.86' }} />
              ))}
            {parents.slice(0, 6).map((parent) => (
              <Link className="cat-tile" key={parent.id} to={`/category/${parent.slug}`}>
                <span className="cat-tile__media">
                  {parent.image?.src ? (
                    <img src={mediaUrl(parent.image.src)} alt={parent.name} loading="lazy" width={200} height={200} />
                  ) : (
                    <Network size={28} color="var(--c-primary)" />
                  )}
                </span>
                <span className="cat-tile__name">{parent.name}</span>
                <span className="cat-tile__count">{faNum(parent.count)} کالا</span>
              </Link>
            ))}
          </div>
        </div>
      </section>

      {/* ------------------------------------------------ featured */}
      {featured.data && featured.data.items.length > 0 && (
        <section className="section" style={{ paddingTop: 0 }}>
          <div className="container">
            <SectionHead
              eyebrow="انتخاب کارشناسان"
              title="پیشنهاد ویژه نت‌الک"
              sub="مدل‌هایی که بیشترین تناسب را با نیاز پروژه‌های شبکه دارند"
              link={{ to: '/shop', label: 'همه محصولات' }}
            />
            <ProductGrid products={featured.data.items} />
          </div>
        </section>
      )}

      {/* ------------------------------------------------ on sale (only when real discounts exist) */}
      {onSale.data && onSale.data.items.length > 0 && (
        <section className="section" style={{ paddingTop: 0 }}>
          <div className="container">
            <SectionHead
              eyebrow="تخفیف‌های فعال"
              title="محصولات تخفیف‌دار"
              link={{ to: '/shop?on_sale=1', label: 'همه تخفیف‌ها' }}
            />
            <ProductGrid products={onSale.data.items} />
          </div>
        </section>
      )}

      {/* ------------------------------------------------ bestsellers */}
      <section className="section" style={{ paddingTop: 0 }}>
        <div className="container">
          <SectionHead
            eyebrow="پرتقاضاترین‌ها"
            title="پرفروش‌ترین تجهیزات"
            link={{ to: '/shop?orderby=popularity', label: 'مشاهده همه' }}
          />
          {bestsellers.isLoading ? (
            <ProductSkeletons count={6} />
          ) : (
            <ProductGrid products={bestsellers.data?.items || []} />
          )}
        </div>
      </section>

      {/* ------------------------------------------------ brands */}
      {brands.length > 0 && (
        <section className="section" style={{ paddingTop: 0 }}>
          <div className="container">
            <SectionHead
              eyebrow="برندها"
              title="برندهای معتبر فروشگاه"
              sub="تجهیزاتی که در پروژه‌های واقعی پاسخ می‌دهند"
              link={{ to: '/shop', label: 'همه محصولات' }}
            />
            <div className="brands">
              {brands.map((brand) => (
                <BrandCard key={`${brand.name}-${brand.url}`} brand={brand} />
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ------------------------------------------------ collections */}
      {collections.map((parent) => {
        const children = tree.childrenByParent.get(parent.id) || []
        return (
          <CollectionRail
            key={parent.id}
            parentId={parent.id}
            slug={parent.slug}
            title={parent.name}
            children={children.map((child) => ({ name: child.name, slug: child.slug }))}
          />
        )
      })}

      {/* ------------------------------------------------ new arrivals */}
      <section className="section" style={{ paddingTop: 0 }}>
        <div className="container">
          <SectionHead
            eyebrow="تازه‌ها"
            title="جدیدترین محصولات"
            link={{ to: '/shop?orderby=date', label: 'مشاهده همه' }}
          />
          {latest.isLoading ? <ProductSkeletons count={6} /> : <ProductGrid products={latest.data?.items || []} />}
        </div>
      </section>

      {/* ------------------------------------------------ solutions */}
      <section className="section" style={{ paddingTop: 0 }}>
        <div className="container">
          <SectionHead
            eyebrow="راهکارها"
            title="تجهیزات شبکه را حرفه‌ای انتخاب کنید"
            sub="انتخاب درست، به نوع کاربری و زیرساخت موجود بستگی دارد"
          />
          <div className="solutions">
            <article className="solution">
              <span className="solution__icon"><Network size={20} /></span>
              <h3>شبکه سازمانی</h3>
              <p>طراحی لایه دسترسی و هسته با سوئیچ مدیریتی، اکسس‌پوینت مرکزی و مسیریابی پایدار.</p>
              <ul className="solution__list">
                <li><ShieldCheck size={13} /> تفکیک VLAN و مدیریت متمرکز</li>
                <li><ShieldCheck size={13} /> PoE برای دوربین و اکسس‌پوینت</li>
              </ul>
              <Link className="link" to="/category/network-equipment" style={{ fontSize: 'var(--fs-xs)' }}>
                تجهیزات اکتیو
              </Link>
            </article>
            <article className="solution">
              <span className="solution__icon"><Cable size={20} /></span>
              <h3>زیرساخت فیبر نوری</h3>
              <p>ماژول، مبدل، پچ‌کورد و اتصالات فیبر برای مسیرهای پرسرعت و فاصله‌های طولانی.</p>
              <ul className="solution__list">
                <li><ShieldCheck size={13} /> انتخاب درست Single Mode و Multi Mode</li>
                <li><ShieldCheck size={13} /> سازگاری کانکتور LC و SC</li>
              </ul>
              <Link className="link" to="/category/fiber" style={{ fontSize: 'var(--fs-xs)' }}>
                تجهیزات فیبر نوری
              </Link>
            </article>
            <article className="solution">
              <span className="solution__icon"><Camera size={20} /></span>
              <h3>دوربین مداربسته</h3>
              <p>دوربین تحت شبکه، دستگاه ضبط و ذخیره‌سازی متناسب با محیط و تعداد کانال.</p>
              <ul className="solution__list">
                <li><ShieldCheck size={13} /> محاسبه دقیق ظرفیت ضبط</li>
                <li><ShieldCheck size={13} /> تغذیه PoE و کاهش کابل‌کشی</li>
              </ul>
              <Link className="link" to="/category/cctv" style={{ fontSize: 'var(--fs-xs)' }}>
                دوربین و ضبط
              </Link>
            </article>
          </div>
        </div>
      </section>

      {/* ------------------------------------------------ reviews (real, approved WooCommerce reviews) */}
      <section className="section" style={{ paddingTop: 0 }}>
        <div className="container">
          <SectionHead
            eyebrow="تجربه خریداران"
            title="نظرات مشتریان"
            sub="دیدگاه‌های ثبت‌شده مشتریان نت‌الک شاپ برای محصولات خریداری‌شده"
          />
          <div className="review-strip">
            {reviews.map((review) => (
              <article className="review-card" key={review.id}>
                <div className="review-card__head">
                  <span className="review-card__avatar">{review.author.trim().charAt(0)}</span>
                  <span className="review-card__who">
                    <strong>{review.author}</strong>
                    <span>{formatDate(review.date)}</span>
                  </span>
                  <span className="review-card__stars" aria-label={`امتیاز ${review.rating} از ۵`}>
                    {Array.from({ length: review.rating }).map((_, index) => (
                      <Star key={index} size={12} fill="currentColor" aria-hidden="true" />
                    ))}
                  </span>
                </div>
                <p className="review-card__text">«{review.content}»</p>
                {review.productSlug && (
                  <Link className="review-card__meta" to={`/product/${review.productSlug}`}>
                    محصول: {review.productName}
                  </Link>
                )}
              </article>
            ))}
            {reviews.length < 3 && (
              <article className="review-card review-card--cta">
                <div className="review-card__head">
                  <span className="review-card__avatar"><Star size={17} aria-hidden="true" /></span>
                  <span className="review-card__who">
                    <strong>تجربه خود را ثبت کنید</strong>
                    <span>مخصوص خریداران محصولات</span>
                  </span>
                </div>
                <p className="review-card__text">
                  محصول خریداری‌شده را باز کنید و دیدگاه و امتیاز خود را ثبت کنید؛ پس از تأیید در
                  همین بخش نمایش داده می‌شود.
                </p>
                <Link className="btn btn--primary btn--sm" to="/account/orders">
                  مشاهده سفارش‌های من
                </Link>
              </article>
            )}
          </div>
        </div>
      </section>

      {/* ------------------------------------------------ blog */}
      {posts && posts.items.length > 0 && (
        <section className="section" style={{ paddingTop: 0 }}>
          <div className="container">
            <SectionHead
              eyebrow="دانش فنی"
              title="مقالات و راهنمای شبکه"
              link={{ to: '/blog', label: 'همه مقالات' }}
            />
            <div className="post-grid">
              {posts.items.map((post) => (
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
                      <span>{formatDate(post.date)}</span>
                    </span>
                    <span className="post-card__title" dangerouslySetInnerHTML={{ __html: post.title.rendered }} />
                    <span className="post-card__excerpt" dangerouslySetInnerHTML={{ __html: post.excerpt.rendered }} />
                    <span className="post-card__more">
                      ادامه مطلب
                      <ArrowLeft size={13} />
                    </span>
                  </span>
                </Link>
              ))}
            </div>
          </div>
        </section>
      )}

      <SeoContent
        title={guide?.title?.rendered || 'راهنمای خرید تجهیزات شبکه از نت‌الک شاپ'}
        html={guide?.content?.rendered}
        links={guideLinks}
      />
    </>
  )
}

function BrandCard({ brand }: { brand: { name: string; image: string; url: string } }) {
  const content = (
    <>
      <span className="brand-card__logo">
        {brand.image ? (
          <img src={mediaUrl(brand.image)} alt={brand.name} loading="lazy" />
        ) : (
          <span>{brand.name}</span>
        )}
      </span>
      {brand.image && <span className="brand-card__name">{brand.name}</span>}
    </>
  )

  if (!brand.url) return <div className="brand-card">{content}</div>
  if (/^https?:\/\//i.test(brand.url)) {
    return (
      <a className="brand-card" href={brand.url} target="_blank" rel="noreferrer noopener">
        {content}
      </a>
    )
  }
  return (
    <Link className="brand-card" to={brand.url}>
      {content}
    </Link>
  )
}

function CollectionRail({
  parentId,
  slug,
  title,
  children,
}: {
  parentId: number
  slug: string
  title: string
  children: { name: string; slug: string }[]
}) {
  const { data, isLoading } = useProducts({ category: parentId, perPage: 6, orderby: 'menu_order' })
  if (!isLoading && (!data || data.items.length === 0)) return null

  return (
    <section className="section" style={{ paddingTop: 0 }}>
      <div className="container">
        <SectionHead
          eyebrow="مجموعه محصولات"
          title={title}
          sub={children.map((child) => child.name).join(' · ')}
          link={{ to: `/category/${slug}`, label: 'مشاهده مجموعه' }}
        />
        {isLoading ? <ProductSkeletons count={6} /> : <ProductGrid products={data!.items} />}
      </div>
    </section>
  )
}
