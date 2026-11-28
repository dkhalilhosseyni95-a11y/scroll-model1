import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { useQueryClient } from '@tanstack/react-query'
import { Eye, EyeOff, UserPlus } from 'lucide-react'
import { Seo } from '../components/Seo'
import { AuthShell } from '../components/AuthShell'
import { bridge, rememberNonce } from '../lib/api'
import { normalizePhone } from '../lib/format'

export default function Register() {
  const navigate = useNavigate()
  const queryClient = useQueryClient()
  const [form, setForm] = useState({
    firstName: '',
    lastName: '',
    phone: '',
    email: '',
    password: '',
    confirm: '',
    terms: false,
  })
  const [showPassword, setShowPassword] = useState(false)
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)

  const submit = async (event: React.FormEvent) => {
    event.preventDefault()
    setError('')

    if (!form.firstName.trim() || !form.lastName.trim()) return setError('نام و نام خانوادگی را کامل وارد کنید.')
    if (!/^0?9\d{9}$/.test(normalizePhone(form.phone))) return setError('شماره موبایل معتبر وارد کنید.')
    if (!/^\S+@\S+\.\S+$/.test(form.email)) return setError('ایمیل معتبر وارد کنید.')
    if (form.password.length < 8) return setError('رمز عبور باید حداقل ۸ کاراکتر باشد.')
    if (form.password !== form.confirm) return setError('رمز عبور و تکرار آن یکسان نیست.')
    if (!form.terms) return setError('برای ثبت‌نام باید قوانین و حریم خصوصی را بپذیرید.')

    setLoading(true)
    try {
      const data = await bridge<{ wpNonce: string }>('/auth/register', {
        method: 'POST',
        body: {
          firstName: form.firstName.trim(),
          lastName: form.lastName.trim(),
          phone: normalizePhone(form.phone),
          email: form.email.trim(),
          password: form.password,
        },
        anonymous: true,
      })
      rememberNonce(data.wpNonce)
      await queryClient.invalidateQueries({ queryKey: ['me'] })
      queryClient.invalidateQueries({ queryKey: ['cart'] })
      navigate('/account', { replace: true })
    } catch (requestError) {
      setError(requestError instanceof Error ? requestError.message : 'ثبت‌نام ناموفق بود.')
    } finally {
      setLoading(false)
    }
  }

  return (
    <>
      <Seo title="ثبت‌نام" path="/register" noindex />
      <AuthShell>
        <div>
          <span className="eyebrow">ثبت‌نام</span>
          <h1 style={{ marginTop: 6 }}>ساخت حساب کاربری</h1>
          <p style={{ marginTop: 6 }}>حساب شما همان حساب مشتری ووکامرس است.</p>
        </div>

        <form onSubmit={submit} className="stack gap-3" noValidate>
          <div className="form-grid">
            <div className="field">
              <label className="field__label" htmlFor="firstName">نام</label>
              <input id="firstName" className="input" autoComplete="given-name" value={form.firstName} onChange={(event) => setForm({ ...form, firstName: event.target.value })} />
            </div>
            <div className="field">
              <label className="field__label" htmlFor="lastName">نام خانوادگی</label>
              <input id="lastName" className="input" autoComplete="family-name" value={form.lastName} onChange={(event) => setForm({ ...form, lastName: event.target.value })} />
            </div>
            <div className="field field--full">
              <label className="field__label" htmlFor="phone">شماره موبایل</label>
              <input id="phone" className="input" dir="ltr" inputMode="tel" placeholder="09xxxxxxxxx" autoComplete="tel" value={form.phone} onChange={(event) => setForm({ ...form, phone: event.target.value })} />
            </div>
            <div className="field field--full">
              <label className="field__label" htmlFor="email">ایمیل</label>
              <input id="email" className="input" dir="ltr" type="email" autoComplete="email" value={form.email} onChange={(event) => setForm({ ...form, email: event.target.value })} />
            </div>
            <div className="field">
              <label className="field__label" htmlFor="password">رمز عبور</label>
              <div style={{ position: 'relative' }}>
                <input
                  id="password"
                  className="input"
                  dir="ltr"
                  type={showPassword ? 'text' : 'password'}
                  autoComplete="new-password"
                  value={form.password}
                  onChange={(event) => setForm({ ...form, password: event.target.value })}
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
            <div className="field">
              <label className="field__label" htmlFor="confirm">تکرار رمز عبور</label>
              <input
                id="confirm"
                className="input"
                dir="ltr"
                type={showPassword ? 'text' : 'password'}
                autoComplete="new-password"
                value={form.confirm}
                onChange={(event) => setForm({ ...form, confirm: event.target.value })}
              />
            </div>
          </div>

          <label className="checkbox">
            <input type="checkbox" checked={form.terms} onChange={(event) => setForm({ ...form, terms: event.target.checked })} />
            <span>
              <Link className="link" to="/p/terms">قوانین و مقررات</Link> و{' '}
              <Link className="link" to="/p/privacy">حریم خصوصی</Link> فروشگاه را می‌پذیرم.
            </span>
          </label>

          {error && <div className="alert alert--error" role="alert">{error}</div>}

          <button className="btn btn--primary btn--block" type="submit" disabled={loading}>
            {loading ? <span className="spinner" /> : <><UserPlus size={16} /> ثبت‌نام</>}
          </button>
        </form>

        <p className="auth__foot">
          قبلاً ثبت‌نام کرده‌اید؟ <Link className="link" to="/login">ورود</Link>
        </p>
      </AuthShell>
    </>
  )
}
