import type { ReactNode } from 'react'
import { CheckCircle2 } from 'lucide-react'

export function AuthShell({ children }: { children: ReactNode }) {
  return (
    <div className="page">
      <div className="container">
        <div className="auth">
          <div className="auth__visual">
            <span className="eyebrow" style={{ color: '#66b8ff' }}>حساب کاربری نت‌الک</span>
            <h2>پیگیری سفارش، آدرس‌ها و لیست خرید شما در یک‌جا</h2>
            <p>
              حساب کاربری شما همان حساب مشتری ووکامرس است؛ سفارش‌ها، نشانی‌ها و اطلاعات تماس از فروشگاه
              خوانده می‌شوند و در جای دیگری نگهداری نمی‌شوند.
            </p>
            <ul className="auth__list">
              <li><CheckCircle2 size={15} /> مشاهده و پیگیری سفارش‌ها</li>
              <li><CheckCircle2 size={15} /> ذخیره نشانی صورتحساب و ارسال</li>
              <li><CheckCircle2 size={15} /> ثبت دیدگاه برای کالاهای خریداری‌شده</li>
              <li><CheckCircle2 size={15} /> لیست علاقه‌مندی‌ها و مقایسه محصولات</li>
            </ul>
          </div>
          <div className="auth__form">{children}</div>
        </div>
      </div>
    </div>
  )
}
