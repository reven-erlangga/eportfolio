import Link from 'next/link'
import type { Locale } from '@/lib/i18n'

export function SiteFooter({
  lang: _lang,
  siteName,
  email,
  socials,
  rights,
  builtWith,
}: {
  lang: Locale
  siteName: string
  email?: string | null
  socials: { platform: string; url: string }[]
  rights: string
  builtWith: string
}) {
  void _lang
  return (
    <footer className="mt-24 border-t border-border">
      <div className="container flex flex-col gap-4 py-8 text-sm md:flex-row md:items-center md:justify-between">
        <p className="text-muted-foreground">
          © {new Date().getFullYear()} {siteName} — {rights}
        </p>
        <div className="flex flex-wrap items-center gap-x-5 gap-y-2">
          {socials.map((s) => (
            <Link
              key={`${s.platform}-${s.url}`}
              href={s.url}
              target="_blank"
              rel="noopener noreferrer"
              className="text-muted-foreground underline-offset-4 transition-colors hover:text-foreground hover:underline"
            >
              {s.platform}
            </Link>
          ))}
          {email && (
            <Link
              href={`mailto:${email}`}
              className="text-muted-foreground underline-offset-4 transition-colors hover:text-foreground hover:underline"
            >
              {email}
            </Link>
          )}
        </div>
      </div>
      <div className="border-t border-border">
        <p className="container py-4 text-xs text-muted-foreground">{builtWith}</p>
      </div>
    </footer>
  )
}
