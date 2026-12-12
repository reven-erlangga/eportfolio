'use client'

import { useState } from 'react'
import Link from 'next/link'
import { usePathname } from 'next/navigation'
import { Menu, X } from 'lucide-react'
import { cn } from '@/utilities/ui'
import { locales, type Locale } from '@/lib/i18n'
import { ThemeToggle } from './ThemeToggle'

type NavItem = { href: string; label: string }

export function SiteHeader({ lang, siteName, nav }: { lang: Locale; siteName: string; nav: NavItem[] }) {
  const [open, setOpen] = useState(false)
  const pathname = usePathname()

  const switchLocale = (target: Locale) => {
    const segments = pathname.split('/')
    segments[1] = target
    return segments.join('/') || '/'
  }

  return (
    <header className="sticky top-0 z-40 border-b border-border bg-background/90 backdrop-blur">
      <div className="container flex h-14 items-center justify-between gap-4">
        <Link href={`/${lang}`} className="text-[15px] font-semibold tracking-tight">
          {siteName}
        </Link>

        <nav className="hidden items-center gap-6 md:flex">
          {nav.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className={cn(
                'text-sm text-muted-foreground transition-colors hover:text-foreground',
                pathname === item.href && 'text-foreground',
              )}
            >
              {item.label}
            </Link>
          ))}
        </nav>

        <div className="hidden items-center gap-4 md:flex">
          <div className="flex items-center gap-1.5 text-[13px] text-muted-foreground">
            {locales.map((l, i) => (
              <span key={l} className="flex items-center gap-1.5">
                {i > 0 && <span aria-hidden>/</span>}
                <Link
                  href={switchLocale(l)}
                  className={cn(
                    'uppercase transition-colors hover:text-foreground',
                    l === lang ? 'font-semibold text-foreground' : '',
                  )}
                >
                  {l}
                </Link>
              </span>
            ))}
          </div>
          <ThemeToggle />
        </div>

        <div className="flex items-center gap-1 md:hidden">
          <ThemeToggle />
          <button
            type="button"
            onClick={() => setOpen((v) => !v)}
            aria-label="Toggle menu"
            className="inline-flex h-9 w-9 items-center justify-center text-foreground"
          >
            {open ? <X size={18} /> : <Menu size={18} />}
          </button>
        </div>
      </div>

      {open && (
        <nav className="border-t border-border px-4 py-2 md:hidden">
          {nav.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              onClick={() => setOpen(false)}
              className={cn(
                'block border-b border-border py-3 text-[15px] last:border-0',
                pathname === item.href ? 'text-foreground' : 'text-muted-foreground',
              )}
            >
              {item.label}
            </Link>
          ))}
          <div className="flex items-center gap-3 py-3 text-sm text-muted-foreground">
            {locales.map((l) => (
              <Link
                key={l}
                href={switchLocale(l)}
                className={cn('uppercase', l === lang && 'font-semibold text-foreground')}
              >
                {l}
              </Link>
            ))}
          </div>
        </nav>
      )}
    </header>
  )
}
