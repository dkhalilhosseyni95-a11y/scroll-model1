import { Link } from 'react-router-dom'
import { Headphones, ShieldCheck, Truck, Wrench } from 'lucide-react'

const ITEMS = [
  {
    icon: Truck,
    title: 'ارسال به سراسر ایران',
    desc: 'بسته‌بندی ایمن و ارسال سریع به همه شهرها، با پیگیری آنلاین مرسوله.',
  },
  {
    icon: ShieldCheck,
    title: 'ضمانت اصالت کالا',
    desc: 'تأمین از منابع معتبر، فاکتور رسمی و گارانتی مطابق شرایط هر محصول.',
  },
  {
    icon: Wrench,
    title: 'مشاوره فنی تخصصی',
    desc: 'انتخاب مدل درست بر اساس نوع پروژه، تعداد کاربران و زیرساخت موجود.',
  },
  {
    icon: Headphones,
    title: 'پشتیبانی پیش و پس از خرید',
    desc: 'همراهی کارشناسان برای نصب، تنظیمات و پیگیری سفارش تا تحویل نهایی.',
  },
]

/** Store-wide trust card, rendered directly above the footer. */
export function TrustCard() {
  return (
    <section className="trust-card-wrap" aria-label="مزایای خرید از نت‌الک شاپ">
      <div className="container">
        <div className="trust-card">
          <div className="trust-card__head">
            <div>
              <span className="eyebrow">خرید مطمئن</span>
              <h2 className="trust-card__title">چرا از نت‌الک شاپ خرید کنیم؟</h2>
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
                  <item.icon size={21} aria-hidden="true" />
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
