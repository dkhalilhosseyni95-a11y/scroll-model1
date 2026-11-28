import { Link } from 'react-router-dom'
import { ArrowLeft, ShieldCheck, Sparkles } from 'lucide-react'
import { mediaUrl } from '../../lib/api'
import { faNum } from '../../lib/format'

interface HeroProps {
  image?: string
  productCount: number
  categoryCount: number
  brandCount: number
  categoryLinks: { name: string; slug: string }[]
}

export function Hero({ image, productCount, categoryCount, brandCount, categoryLinks }: HeroProps) {
  return (
    <section className="hero">
      <div className="container">
        <div className="hero__panel">
          <div className="hero__content">
            <span className="hero__eyebrow">
              <Sparkles size={13} aria-hidden="true" />
              تجهیزات تخصصی شبکه و الکترونیک
            </span>
            <h1 className="hero__title">
              زیرساخت شبکه‌ای مطمئن،
              <br />
              از <em>کابل</em> تا <em>سوئیچ</em>
            </h1>
            <p className="hero__lead">
              تجهیزات اکتیو و پسیو، فیبر نوری، دوربین مداربسته و ابزار نصب و تست — با مشخصات فنی
              دقیق، مشاوره تخصصی و ضمانت اصالت کالا.
            </p>
            <div className="hero__actions">
              <Link className="btn btn--primary" to="/shop">
                مشاهده محصولات
                <ArrowLeft size={16} aria-hidden="true" />
              </Link>
              <Link className="btn btn--light" to="/contact">
                مشاوره خرید
              </Link>
            </div>
            <div className="hero__stats">
              <div className="hero__stat">
                <strong>{faNum(productCount)}</strong>
                <span>کالای تخصصی</span>
              </div>
              <div className="hero__stat">
                <strong>{faNum(categoryCount)}</strong>
                <span>دپارتمان و زیردسته</span>
              </div>
              <div className="hero__stat">
                <strong>{faNum(brandCount)}</strong>
                <span>برند معتبر</span>
              </div>
            </div>
          </div>

          <div className="hero__visual" aria-hidden="true">
            {image && (
              <div className="hero__orb">
                <img src={mediaUrl(image)} alt="" width={700} height={700} />
              </div>
            )}
            <span className="hero__chip hero__chip--a">
              <ShieldCheck size={14} />
              ضمانت اصالت کالا
            </span>
            <span className="hero__chip hero__chip--b">
              <Sparkles size={14} />
              مشاوره فنی رایگان
            </span>
          </div>
        </div>

        {categoryLinks.length > 0 && (
          <div className="trust-strip">
            {categoryLinks.slice(0, 4).map((category) => (
              <Link className="trust-strip__item" key={category.slug} to={`/category/${category.slug}`}>
                <span className="trust-strip__icon">
                  <ArrowLeft size={16} />
                </span>
                <span>
                  <strong>{category.name}</strong>
                  <span>مشاهده محصولات دپارتمان</span>
                </span>
              </Link>
            ))}
          </div>
        )}
      </div>
    </section>
  )
}
