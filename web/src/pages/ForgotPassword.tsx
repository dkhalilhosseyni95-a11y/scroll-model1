import { useState } from 'react'
import { Link } from 'react-router-dom'
import { MailCheck } from 'lucide-react'
import { Seo } from '../components/Seo'
import { AuthShell } from '../components/AuthShell'
import { bridge } from '../lib/api'

export default function ForgotPassword() {
  const [login, setLogin] = useState('')
  const [sent, setSent] = useState(false)
  const [loading, setLoading] = useState(false)

  const submit = async (event: React.FormEvent) => {
    event.preventDefault()
    if (!login.trim()) return
    setLoading(true)
    try {
      await bridge('/auth/lost-password', { method: 'POST', body: { login: login.trim() }, anonymous: true })
    } finally {
      setLoading(false)
      setSent(true)
    }
  }

  return (
    <>
      <Seo title="بازیابی رمز عبور" path="/forgot-password" noindex />
      <AuthShell>
        <div>
          <span className="eyebrow">بازیابی</span>
          <h1 style={{ marginTop: 6 }}>بازیابی رمز عبور</h1>
          <p style={{ marginTop: 6 }}>
            ایمیل یا نام کاربری خود را وارد کنید. اگر حسابی با این مشخصات وجود داشته باشد، پیوند تعیین رمز
            جدید ارسال می‌شود.
          </p>
        </div>

        {sent ? (
          <div className="alert alert--success" role="status">
            <MailCheck size={18} />
            <span>
              اگر حسابی با این ایمیل ثبت شده باشد، پیوند بازیابی رمز برای شما ارسال شد. صندوق ورودی و
              پوشه هرزنامه را بررسی کنید.
            </span>
          </div>
        ) : (
          <form onSubmit={submit} className="stack gap-3">
            <div className="field">
              <label className="field__label" htmlFor="login">ایمیل یا نام کاربری</label>
              <input
                id="login"
                className="input"
                dir="ltr"
                value={login}
                onChange={(event) => setLogin(event.target.value)}
                required
              />
            </div>
            <button className="btn btn--primary btn--block" type="submit" disabled={loading}>
              {loading ? <span className="spinner" /> : 'ارسال پیوند بازیابی'}
            </button>
          </form>
        )}

        <p className="auth__foot">
          <Link className="link" to="/login">بازگشت به صفحه ورود</Link>
        </p>
      </AuthShell>
    </>
  )
}
