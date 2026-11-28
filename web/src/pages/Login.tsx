import { useState } from 'react'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import { useQueryClient } from '@tanstack/react-query'
import { Eye, EyeOff, LogIn } from 'lucide-react'
import { Seo } from '../components/Seo'
import { AuthShell } from '../components/AuthShell'
import { bridge, rememberNonce } from '../lib/api'

export default function Login() {
  const navigate = useNavigate()
  const queryClient = useQueryClient()
  const [params] = useSearchParams()
  const next = params.get('next') || '/account'
  const [form, setForm] = useState({ login: '', password: '', remember: true })
  const [showPassword, setShowPassword] = useState(false)
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)

  const submit = async (event: React.FormEvent) => {
    event.preventDefault()
    setError('')
    setLoading(true)
    try {
      const data = await bridge<{ wpNonce: string }>('/auth/login', {
        method: 'POST',
        body: { login: form.login.trim(), password: form.password, remember: form.remember },
        anonymous: true,
      })
      rememberNonce(data.wpNonce)
      await queryClient.invalidateQueries({ queryKey: ['me'] })
      queryClient.invalidateQueries({ queryKey: ['cart'] })
      navigate(next, { replace: true })
    } catch (requestError) {
      setError(requestError instanceof Error ? requestError.message : 'ورود ناموفق بود.')
    } finally {
      setLoading(false)
    }
  }

  return (
    <>
      <Seo title="ورود به حساب کاربری" path="/login" noindex />
      <AuthShell>
        <div>
          <span className="eyebrow">ورود</span>
          <h1 style={{ marginTop: 6 }}>ورود به حساب کاربری</h1>
          <p style={{ marginTop: 6 }}>برای پیگیری سفارش و مدیریت اطلاعات حساب وارد شوید.</p>
        </div>

        <form onSubmit={submit} className="stack gap-3">
          <div className="field">
            <label className="field__label" htmlFor="login">ایمیل یا نام کاربری</label>
            <input
              id="login"
              className="input"
              dir="ltr"
              autoComplete="username"
              value={form.login}
              onChange={(event) => setForm({ ...form, login: event.target.value })}
              required
            />
          </div>

          <div className="field">
            <label className="field__label" htmlFor="password">رمز عبور</label>
            <div style={{ position: 'relative' }}>
              <input
                id="password"
                className="input"
                dir="ltr"
                type={showPassword ? 'text' : 'password'}
                autoComplete="current-password"
                value={form.password}
                onChange={(event) => setForm({ ...form, password: event.target.value })}
                required
                style={{ paddingInlineEnd: 44 }}
              />
              <button
                type="button"
                onClick={() => setShowPassword((value) => !value)}
                aria-label={showPassword ? 'پنهان کردن رمز عبور' : 'نمایش رمز عبور'}
                style={{ position: 'absolute', insetInlineEnd: 6, top: 6, width: 34, height: 34, display: 'grid', placeItems: 'center', color: 'var(--c-muted)' }}
              >
                {showPassword ? <EyeOff size={17} /> : <Eye size={17} />}
              </button>
            </div>
          </div>

          <div className="row" style={{ justifyContent: 'space-between', gap: 12 }}>
            <label className="checkbox">
              <input
                type="checkbox"
                checked={form.remember}
                onChange={(event) => setForm({ ...form, remember: event.target.checked })}
              />
              مرا به خاطر بسپار
            </label>
            <Link className="link" to="/forgot-password" style={{ fontSize: 'var(--fs-xs)' }}>
              رمز عبور را فراموش کرده‌اید؟
            </Link>
          </div>

          {error && <div className="alert alert--error" role="alert">{error}</div>}

          <button className="btn btn--primary btn--block" type="submit" disabled={loading}>
            {loading ? <span className="spinner" /> : <><LogIn size={16} /> ورود</>}
          </button>
        </form>

        <p className="auth__foot">
          حساب کاربری ندارید؟ <Link className="link" to="/register">ثبت‌نام کنید</Link>
        </p>
      </AuthShell>
    </>
  )
}
