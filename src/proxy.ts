import { NextResponse } from 'next/server'
import type { NextRequest } from 'next/server'

export const locales = ['en', 'id'] as const
export type Locale = (typeof locales)[number]
export const defaultLocale: Locale = 'en'

function getLocale(request: NextRequest): Locale {
  const header = request.headers.get('accept-language') || ''
  const preferred = header.split(',')[0]?.split(';')[0]?.trim().toLowerCase() || ''
  if (preferred.startsWith('id')) return 'id'
  return defaultLocale
}

export function proxy(request: NextRequest) {
  const { pathname } = request.nextUrl
  const segments = pathname.split('/')
  const urlLocale = segments[1]

  if ((locales as readonly string[]).includes(urlLocale)) {
    // Forward the locale to layouts via request headers
    const requestHeaders = new Headers(request.headers)
    requestHeaders.set('x-locale', urlLocale)
    return NextResponse.next({ request: { headers: requestHeaders } })
  }

  // Redirect bare paths (/projects, /) to the localized version
  const locale = getLocale(request)
  const url = request.nextUrl.clone()
  url.pathname = `/${locale}${pathname}`
  return NextResponse.redirect(url)
}

export const config = {
  matcher: ['/((?!api|admin|next|_next|_vercel|.*\\..*|favicon.ico).*)'],
}
