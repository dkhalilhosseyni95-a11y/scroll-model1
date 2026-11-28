import { useEffect } from 'react'

interface SeoProps {
  title?: string
  description?: string
  path?: string
  image?: string
  type?: string
  noindex?: boolean
  jsonLd?: Record<string, unknown> | Record<string, unknown>[]
}

const SITE_NAME = 'نت‌الک شاپ'

function upsertMeta(selector: string, attribute: 'name' | 'property', key: string, content: string) {
  let element = document.head.querySelector<HTMLMetaElement>(selector)
  if (!element) {
    element = document.createElement('meta')
    element.setAttribute(attribute, key)
    document.head.appendChild(element)
  }
  element.setAttribute('content', content)
}

function upsertLink(rel: string, href: string) {
  let element = document.head.querySelector<HTMLLinkElement>(`link[rel="${rel}"]`)
  if (!element) {
    element = document.createElement('link')
    element.setAttribute('rel', rel)
    document.head.appendChild(element)
  }
  element.setAttribute('href', href)
}

/**
 * Per-page metadata: title, description, canonical, Open Graph and JSON-LD.
 * Structured data is only ever built from the real product/article data the page
 * already renders — no invented ratings, prices or availability.
 */
export function Seo({ title, description, path, image, type = 'website', noindex, jsonLd }: SeoProps) {
  useEffect(() => {
    const fullTitle = title ? `${title} | ${SITE_NAME}` : `${SITE_NAME} | تجهیزات تخصصی شبکه و الکترونیک`
    document.title = fullTitle

    if (description) {
      upsertMeta('meta[name="description"]', 'name', 'description', description)
    }
    upsertMeta('meta[property="og:title"]', 'property', 'og:title', fullTitle)
    upsertMeta('meta[property="og:type"]', 'property', 'og:type', type)
    upsertMeta('meta[property="og:site_name"]', 'property', 'og:site_name', SITE_NAME)
    if (description) {
      upsertMeta('meta[property="og:description"]', 'property', 'og:description', description)
    }
    if (image) {
      upsertMeta('meta[property="og:image"]', 'property', 'og:image', image)
    }
    upsertMeta('meta[name="twitter:card"]', 'name', 'twitter:card', image ? 'summary_large_image' : 'summary')
    upsertMeta('meta[name="robots"]', 'name', 'robots', noindex ? 'noindex, follow' : 'index, follow')

    const canonical = `${window.location.origin}${path || window.location.pathname}`
    upsertLink('canonical', canonical)
    upsertMeta('meta[property="og:url"]', 'property', 'og:url', canonical)

    let script: HTMLScriptElement | null = null
    if (jsonLd) {
      script = document.createElement('script')
      script.type = 'application/ld+json'
      script.id = 'netelec-jsonld'
      script.textContent = JSON.stringify(jsonLd)
      document.head.appendChild(script)
    }
    return () => {
      if (script && script.parentNode) script.parentNode.removeChild(script)
    }
  }, [title, description, path, image, type, noindex, jsonLd])

  return null
}
