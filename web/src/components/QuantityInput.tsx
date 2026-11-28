import { Minus, Plus } from 'lucide-react'
import { faNum } from '../lib/format'

interface QuantityInputProps {
  value: number
  onChange: (value: number) => void
  min?: number
  max?: number
  disabled?: boolean
  label?: string
}

export function QuantityInput({ value, onChange, min = 1, max = 99, disabled, label = 'تعداد' }: QuantityInputProps) {
  const clamp = (next: number) => Math.max(min, Math.min(max, Number.isFinite(next) ? next : min))
  return (
    <div className="qty" role="group" aria-label={label}>
      <button
        type="button"
        onClick={() => onChange(clamp(value + 1))}
        disabled={disabled || value >= max}
        aria-label="افزایش تعداد"
      >
        <Plus size={15} />
      </button>
      <input
        type="number"
        inputMode="numeric"
        value={value}
        min={min}
        max={max}
        disabled={disabled}
        aria-label={label}
        onChange={(event) => onChange(clamp(Number(event.target.value)))}
      />
      <button
        type="button"
        onClick={() => onChange(clamp(value - 1))}
        disabled={disabled || value <= min}
        aria-label="کاهش تعداد"
      >
        <Minus size={15} />
      </button>
      <span className="sr-only">{faNum(value)}</span>
    </div>
  )
}
