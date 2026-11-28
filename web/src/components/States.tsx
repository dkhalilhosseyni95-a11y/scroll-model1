import type { ReactNode } from 'react'
import { Link } from 'react-router-dom'
import { AlertCircle, Loader2, PackageOpen } from 'lucide-react'

export function Loading({ label = 'در حال بارگذاری…' }: { label?: string }) {
  return (
    <div className="empty" role="status" aria-live="polite">
      <Loader2 size={26} className="spin" style={{ animation: 'spin .9s linear infinite', color: 'var(--c-primary)' }} />
      <p className="empty__text">{label}</p>
    </div>
  )
}

export function ErrorState({ message, onRetry }: { message?: string; onRetry?: () => void }) {
  return (
    <div className="empty" role="alert">
      <div className="empty__icon" style={{ background: 'var(--c-error-bg)', color: 'var(--c-error)' }}>
        <AlertCircle size={26} />
      </div>
      <p className="empty__title">مشکلی پیش آمد</p>
      <p className="empty__text">{message || 'ارتباط با فروشگاه برقرار نشد. لطفاً دوباره تلاش کنید.'}</p>
      {onRetry && (
        <button type="button" className="btn btn--ghost btn--sm" onClick={onRetry}>
          تلاش دوباره
        </button>
      )}
    </div>
  )
}

export function EmptyState({
  title,
  text,
  action,
  icon,
}: {
  title: string
  text?: string
  action?: ReactNode
  icon?: ReactNode
}) {
  return (
    <div className="empty">
      <div className="empty__icon">{icon || <PackageOpen size={26} />}</div>
      <p className="empty__title">{title}</p>
      {text && <p className="empty__text">{text}</p>}
      {action}
    </div>
  )
}

export function ProductSkeletons({ count = 8 }: { count?: number }) {
  return (
    <div className="grid grid--products" aria-hidden="true">
      {Array.from({ length: count }).map((_, index) => (
        <div key={index} className="card" style={{ overflow: 'hidden' }}>
          <div className="skeleton" style={{ aspectRatio: '1 / 1', borderRadius: 0 }} />
          <div style={{ padding: 14, display: 'grid', gap: 8 }}>
            <div className="skeleton" style={{ height: 10, width: '40%' }} />
            <div className="skeleton" style={{ height: 14, width: '90%' }} />
            <div className="skeleton" style={{ height: 14, width: '60%' }} />
            <div className="skeleton" style={{ height: 20, width: '45%', marginTop: 6 }} />
          </div>
        </div>
      ))}
    </div>
  )
}

export function ShopEmpty({ term }: { term?: string }) {
  return (
    <EmptyState
      title="محصولی پیدا نشد"
      text={
        term
          ? `برای «${term}» نتیجه‌ای در کاتالوگ نبود. عبارت دیگری را امتحان کنید یا از دسته‌بندی‌ها کمک بگیرید.`
          : 'با فیلترهای انتخاب‌شده محصولی مطابقت ندارد. یکی از فیلترها را بردارید.'
      }
      action={
        <Link className="btn btn--primary btn--sm" to="/shop">
          مشاهده همه محصولات
        </Link>
      }
    />
  )
}
