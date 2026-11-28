import { CheckCircle2, Info, X, XCircle } from 'lucide-react'
import { useShop } from '../lib/shop'

export function Toaster() {
  const { toasts, dismissToast } = useShop()

  if (toasts.length === 0) return null

  return (
    <div className="toast-stack" role="status" aria-live="polite">
      {toasts.map((toast) => (
        <div key={toast.id} className={`toast toast--${toast.tone}`}>
          {toast.tone === 'success' && <CheckCircle2 size={17} aria-hidden="true" />}
          {toast.tone === 'error' && <XCircle size={17} aria-hidden="true" />}
          {toast.tone === 'info' && <Info size={17} aria-hidden="true" />}
          <span style={{ flex: 1 }}>{toast.message}</span>
          <button type="button" onClick={() => dismissToast(toast.id)} aria-label="بستن پیام">
            <X size={14} />
          </button>
        </div>
      ))}
    </div>
  )
}
