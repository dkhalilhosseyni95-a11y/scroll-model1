import { Link } from 'react-router-dom'
import { Headphones, ShieldCheck, Truck, Wrench } from 'lucide-react'

const ITEMS = [
  {
    icon: Truck,
    title: 'ارسال به سراسر ایران',
    desc: 'ارسال سفارش‌ها به شهرهای مختلف ایران با بسته‌بندی مناسب و امکان پیگیری مرسوله.',
  },
  {
    icon: ShieldCheck,
    title: 'ضمانت اصالت کالا',
    desc: 'عرضه کالا با مشخصات و شرایط ضمانت اعلام‌شده برای هر محصول.',
  },
  {
    icon: Wrench,
    title: 'مشاوره فنی تخصصی',
    desc: 'راهنمایی تخصصی برای انتخاب تجهیزات مناسب پروژه، زیرساخت و نیاز شبکه.',
  },
  {
    icon: Headphones,
    title: 'پشتیبانی پیش و پس از خرید',
    desc: 'همراهی مشتری برای پاسخ به پرسش‌های فنی و پیگیری سفارش.',
  },
]

/** Store-wide trust card, rendered in the layout directly above the footer. */
export function TrustCard() {
  return (
    <section className="trust-card-wrap" aria-label="مزایای خرید از نت‌الک شاپ">
      <div className="container">
        <div className="trust-card">
          <div className="trust-card__head">
            <div>
              <span className="eyebrow">خرید مطمئن</span>
              <h2 className="trust-card__title">چرا خرید از نت‌الک شاپ؟</h2>
            </div>
            <p>
              از انتخاب مدل تا تحویل کالا، یک تیم فنی همراه شماست. برای مشاوره خرید هم می‌توانید
              مستقیم با کارشناسان تماس بگیرید.
            </p>
          </div>
          <div className="trust-card__grid">
            {ITEMS.map((item) => (
              <div className="trust-card__item" key={item.title}>
                <span className="trust-card__icon">
                  <item.icon size={23} aria-hidden="true" />
                </span>
                <strong>{item.title}</strong>
                <p>{item.desc}</p>
              </div>
            ))}
          </div>
          <Link className="trust-card__cta" to="/contact">
            دریافت مشاوره تخصصی
          </Link>
        </div>
      </div>
    </section>
  )
}
