import { Link } from 'react-router-dom'
import { ArrowLeft, ShieldCheck, Sparkles } from 'lucide-react'
import { mediaUrl } from '../../lib/api'

interface HeroProps {
  background?: string
  backgroundPosition?: string
  overlay?: number
  image?: string
  categoryLinks: { name: string; slug: string }[]
}

const POSITIONS = ['center', 'top', 'bottom', 'left', 'right']

export function Hero({ background, backgroundPosition, overlay = 65, image, categoryLinks }: HeroProps) {
  const bg = mediaUrl(background)
  const alpha = Math.max(0, Math.min(95, overlay)) / 100
  const position = backgroundPosition && POSITIONS.includes(backgroundPosition) ? backgroundPosition : 'center'

  return (
    <section className="hero">
      <div className="container">
        <div
          className={`hero__panel${bg ? ' hero__panel--image' : ''}`}
          style={
            bg
              ? {
                  backgroundImage: `linear-gradient(100deg, rgba(6, 17, 33, ${alpha}) 0%, rgba(6, 17, 33, ${
                    alpha * 0.86
                  }) 52%, rgba(6, 17, 33, ${alpha * 0.6}) 100%), url("${bg}")`,
                  backgroundPosition: position,
                }
              : undefined
          }
        >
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
            {categoryLinks.slice(0, 6).map((category) => (
              <Link className="trust-strip__item" key={category.slug} to={`/category/${category.slug}`}>
                <span className="trust-strip__icon">
                  <ArrowLeft size={16} />
                </span>
                <span>
                  <strong>{category.name}</strong>
                  <span>مشاهده محصولات</span>
                </span>
              </Link>
            ))}
          </div>
        )}
      </div>
    </section>
  )
}
