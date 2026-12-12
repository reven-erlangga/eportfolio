import { notFound } from 'next/navigation'
import { SiteHeader } from '@/components/portfolio/SiteHeader'
import { SiteFooter } from '@/components/portfolio/SiteFooter'
import { PageTransition } from '@/components/portfolio/PageTransition'
import { getDictionary, isLocale, locales, type Locale } from '@/lib/i18n'
import { getSiteSettings } from '@/lib/portfolio'

export const dynamic = 'force-dynamic'

export async function generateStaticParams() {
  return locales.map((lang) => ({ lang }))
}

export default async function LangLayout({
  children,
  params,
}: {
  children: React.ReactNode
  params: Promise<{ lang: string }>
}) {
  const { lang: raw } = await params
  if (!isLocale(raw)) notFound()
  const lang: Locale = raw

  const [dict, settings] = await Promise.all([getDictionary(lang), getSiteSettings(lang)])

  const nav = [
    { href: `/${lang}`, label: dict.nav.home },
    { href: `/${lang}/projects`, label: dict.nav.projects },
    { href: `/${lang}/about`, label: dict.nav.about },
    { href: `/${lang}/blog`, label: dict.nav.blog },
    { href: `/${lang}/contact`, label: dict.nav.contact },
  ]

  const socials = (settings.socials ?? [])
    .filter((s) => Boolean(s?.url))
    .map((s) => ({ platform: String(s.platform), url: String(s.url) }))

  return (
    <>
      <SiteHeader lang={lang} siteName={settings.siteName} nav={nav} />
      <main className="flex-1">
        <PageTransition>{children}</PageTransition>
      </main>
      <SiteFooter
        lang={lang}
        siteName={settings.siteName}
        email={settings.email}
        socials={socials}
        rights={dict.footer.rights}
        builtWith={dict.footer.builtWith}
      />
    </>
  )
}
