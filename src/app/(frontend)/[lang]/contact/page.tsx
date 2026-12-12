import Link from 'next/link'
import { notFound } from 'next/navigation'
import { ContactForm } from '@/components/portfolio/ContactForm'
import { getDictionary, isLocale } from '@/lib/i18n'
import { getSiteSettings } from '@/lib/portfolio'

export const dynamic = 'force-dynamic'

export default async function ContactPage({ params }: { params: Promise<{ lang: string }> }) {
  const { lang: raw } = await params
  if (!isLocale(raw)) notFound()
  const lang = raw
  const dict = await getDictionary(lang)
  const settings = await getSiteSettings(lang)

  return (
    <div className="container max-w-3xl py-14 md:py-20">
      <h1 className="text-3xl font-semibold tracking-tight md:text-4xl">{dict.contact.title}</h1>
      <p className="mt-2 text-muted-foreground">{dict.contact.subtitle}</p>

      <div className="mt-10 grid gap-10 md:grid-cols-[1fr_200px]">
        <ContactForm dict={dict.contact} />
        <aside className="flex flex-col gap-5 text-sm">
          {settings.email && (
            <div>
              <p className="font-mono text-xs uppercase tracking-widest text-muted-foreground">Email</p>
              <Link href={`mailto:${settings.email}`} className="mt-1.5 block font-medium hover:underline">
                {settings.email}
              </Link>
            </div>
          )}
          {settings.location && (
            <div>
              <p className="font-mono text-xs uppercase tracking-widest text-muted-foreground">Location</p>
              <p className="mt-1.5 text-muted-foreground">{settings.location}</p>
            </div>
          )}
        </aside>
      </div>
    </div>
  )
}
