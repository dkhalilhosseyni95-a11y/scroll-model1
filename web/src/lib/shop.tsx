import {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useMemo,
  useRef,
  useState,
  type ReactNode,
} from 'react'
import { useQueryClient } from '@tanstack/react-query'
import { bridge } from './api'

/* ------------------------------------------------------------------ storage */

function readList(key: string): number[] {
  try {
    const raw = localStorage.getItem(key)
    const parsed = raw ? JSON.parse(raw) : []
    return Array.isArray(parsed) ? parsed.filter((id) => typeof id === 'number') : []
  } catch {
    return []
  }
}

function writeList(key: string, value: number[]) {
  localStorage.setItem(key, JSON.stringify(value))
}

/* ------------------------------------------------------------------- toasts */

export interface Toast {
  id: number
  message: string
  tone: 'success' | 'error' | 'info'
}

interface ShopContextValue {
  cartOpen: boolean
  setCartOpen: (open: boolean) => void
  wishlist: number[]
  toggleWishlist: (id: number) => void
  isWished: (id: number) => boolean
  compare: number[]
  toggleCompare: (id: number) => void
  isCompared: (id: number) => boolean
  clearCompare: () => void
  toasts: Toast[]
  toast: (message: string, tone?: Toast['tone']) => void
  dismissToast: (id: number) => void
}

const ShopContext = createContext<ShopContextValue | null>(null)

const WISHLIST_KEY = 'netelec_wishlist'
const COMPARE_KEY = 'netelec_compare'

export function ShopProvider({ children }: { children: ReactNode }) {
  const [cartOpen, setCartOpen] = useState(false)
  const [wishlist, setWishlist] = useState<number[]>(() => readList(WISHLIST_KEY))
  const [compare, setCompare] = useState<number[]>(() => readList(COMPARE_KEY))
  const [toasts, setToasts] = useState<Toast[]>([])
  const toastId = useRef(0)
  const queryClient = useQueryClient()

  const toast = useCallback((message: string, tone: Toast['tone'] = 'success') => {
    const id = ++toastId.current
    // keep the stack short so it never covers the page for long
    setToasts((current) => [...current.slice(-2), { id, message, tone }])
    window.setTimeout(() => {
      setToasts((current) => current.filter((item) => item.id !== id))
    }, 4200)
  }, [])

  const dismissToast = useCallback((id: number) => {
    setToasts((current) => current.filter((item) => item.id !== id))
  }, [])

  const toggleWishlist = useCallback(
    (id: number) => {
      setWishlist((current) => {
        const next = current.includes(id) ? current.filter((item) => item !== id) : [...current, id]
        writeList(WISHLIST_KEY, next)
        toast(current.includes(id) ? 'از علاقه‌مندی‌ها حذف شد.' : 'به علاقه‌مندی‌ها اضافه شد.')
        return next
      })
    },
    [toast],
  )

  const toggleCompare = useCallback(
    (id: number) => {
      setCompare((current) => {
        if (current.includes(id)) {
          const next = current.filter((item) => item !== id)
          writeList(COMPARE_KEY, next)
          toast('از لیست مقایسه حذف شد.')
          return next
        }
        if (current.length >= 4) {
          toast('حداکثر ۴ محصول را می‌توانید مقایسه کنید.', 'error')
          return current
        }
        const next = [...current, id]
        writeList(COMPARE_KEY, next)
        toast('به لیست مقایسه اضافه شد.')
        return next
      })
    },
    [toast],
  )

  const clearCompare = useCallback(() => {
    writeList(COMPARE_KEY, [])
    setCompare([])
  }, [])

  const isWished = useCallback((id: number) => wishlist.includes(id), [wishlist])
  const isCompared = useCallback((id: number) => compare.includes(id), [compare])

  // Keep the header cart badge honest when the customer signs in or out.
  useEffect(() => {
    let cancelled = false
    bridge('/auth/me')
      .then(() => {
        if (!cancelled) queryClient.invalidateQueries({ queryKey: ['cart'] })
      })
      .catch(() => undefined)
    return () => {
      cancelled = true
    }
  }, [queryClient])

  const value = useMemo<ShopContextValue>(
    () => ({
      cartOpen,
      setCartOpen,
      wishlist,
      toggleWishlist,
      isWished,
      compare,
      toggleCompare,
      isCompared,
      clearCompare,
      toasts,
      toast,
      dismissToast,
    }),
    [
      cartOpen,
      wishlist,
      toggleWishlist,
      isWished,
      compare,
      toggleCompare,
      isCompared,
      clearCompare,
      toasts,
      toast,
      dismissToast,
    ],
  )

  return <ShopContext.Provider value={value}>{children}</ShopContext.Provider>
}

export function useShop(): ShopContextValue {
  const context = useContext(ShopContext)
  if (!context) throw new Error('useShop must be used inside ShopProvider')
  return context
}
