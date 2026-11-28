import { Link, useParams } from 'react-router-dom'
import { CheckCircle2, Package, Receipt } from 'lucide-react'
import { useQuery } from '@tanstack/react-query'
import { Seo } from '../components/Seo'
import { bridge, type CustomerOrder } from '../lib/api'
import { useMe } from '../lib/queries'
import { faNum, formatDate } from '../lib/format'

export default function OrderReceived() {
  const { id } = useParams()
  const { data: me } = useMe()
  const orderId = Number(id)

  const { data: order } = useQuery({
    queryKey: ['order', orderId],
    enabled: Boolean(orderId) && Boolean(me?.user),
    queryFn: () => bridge<CustomerOrder>(`/orders/${orderId}`),
    retry: false,
  })

  return (
    <div className="page">
      <Seo title="سفارش ثبت شد" path={`/order-received/${id}`} noindex />
      <div className="container" style={{ maxWidth: 760 }}>
        <div className="panel" style={{ textAlign: 'center', padding: 'var(--s-7)' }}>
          <span
            className="empty__icon"
            style={{ margin: '0 auto var(--s-4)', background: 'var(--c-success-bg)', color: 'var(--c-success)', width: 72, height: 72 }}
          >
            <CheckCircle2 size={34} />
          </span>
          <h1 style={{ fontSize: 'var(--fs-xl)', marginBottom: 8 }}>سفارش شما ثبت شد</h1>
          <p className="muted" style={{ fontSize: 'var(--fs-sm)', maxWidth: '48ch', margin: '0 auto' }}>
            سفارش با شماره <strong className="mono">{orderId ? faNum(orderId) : '—'}</strong> در ووکامرس ایجاد شد.
            وضعیت پرداخت و ارسال از طریق حساب کاربری و پشتیبانی قابل پیگیری است.
          </p>

          {order && (
            <div className="table-wrap" style={{ marginTop: 'var(--s-5)', textAlign: 'start' }}>
              <table className="table">
                <caption>جزئیات سفارش ثبت‌شده در ووکامرس</caption>
                <tbody>
                  <tr><th scope="row">شماره سفارش</th><td className="mono">{order.number}</td></tr>
                  <tr><th scope="row">تاریخ</th><td>{formatDate(order.date)}</td></tr>
                  <tr><th scope="row">وضعیت</th><td><span className={`status-pill status-pill--${order.status}`}>{order.statusLabel}</span></td></tr>
                  <tr><th scope="row">روش پرداخت</th><td>{order.paymentMethod || '—'}</td></tr>
                  <tr><th scope="row">مبلغ</th><td>{faNum(order.total)} ریال</td></tr>
                  {order.items.map((item) => (
                    <tr key={item.id}>
                      <th scope="row">{item.name}</th>
                      <td>{faNum(item.quantity)} عدد — {faNum(item.total)} ریال</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}

          <div className="row gap-3" style={{ justifyContent: 'center', marginTop: 'var(--s-5)', flexWrap: 'wrap' }}>
            <Link className="btn btn--primary" to="/account/orders">
              <Receipt size={16} />
              پیگیری سفارش‌ها
            </Link>
            <Link className="btn btn--ghost" to="/shop">
              <Package size={16} />
              ادامه خرید
            </Link>
          </div>

          {!me?.user && (
            <p className="field__hint" style={{ marginTop: 'var(--s-4)' }}>
              برای مشاهده سابقه سفارش در حساب کاربری، با همان ایمیلی که سفارش را ثبت کرده‌اید وارد شوید.
            </p>
          )}
        </div>
      </div>
    </div>
  )
}
