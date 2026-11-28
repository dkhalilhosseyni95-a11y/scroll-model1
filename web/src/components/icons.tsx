import { Cable, Camera, Network, ShieldCheck, Wifi, Wrench, type LucideIcon } from 'lucide-react'

const MAP: Record<string, LucideIcon> = {
  'network-equipment': Wifi,
  'passive-network': Cable,
  fiber: Network,
  'fiber-optic': Network,
  cctv: Camera,
  'network-security': ShieldCheck,
  tools: Wrench,
  'installation-tools': Wrench,
}

export function categoryIcon(slug: string): LucideIcon {
  return MAP[slug] || Wifi
}

export function CategoryGlyph({ slug, size = 18 }: { slug: string; size?: number }) {
  const Icon = categoryIcon(slug)
  return <Icon size={size} aria-hidden="true" />
}
