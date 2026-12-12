import Link from 'next/link'
import { notFound } from 'next/navigation'
import { ArrowUpRight } from 'lucide-react'
import type { Media as MediaType, Skill } from '@/payload-types'
import { SectionHeading } from '@/components/portfolio/SectionHeading'
import { getDictionary, isLocale } from '@/lib/i18n'
import { getExperiences, getSiteSettings, getSkills } from '@/lib/portfolio'

export const dynamic = 'force-dynamic'

export default async function AboutPage({ params }: { params: Promise<{ lang: string }> }) {
  const { lang: raw } = await params
  if (!isLocale(raw)) notFound()
  const lang = raw
  const dict = await getDictionary(lang)

  const [settings, skills, experiences] = await Promise.all([
    getSiteSettings(lang),
    getSkills(lang),
    getExperiences(lang),
  ])

  const cv = typeof settings.cvFile === 'object' ? (settings.cvFile as MediaType | null) : null

  const grouped = skills.reduce<Record<string, Skill[]>>((acc, s) => {
    acc[s.category] = acc[s.category] ?? []
    acc[s.category].push(s)
    return acc
  }, {})

  return (
    <div className="container max-w-4xl py-14 md:py-20">
      <h1 className="text-3xl font-semibold tracking-tight md:text-4xl">{dict.about.title}</h1>

      <div className="mt-6 max-w-2xl">
        <p className="text-lg font-medium">{settings.role}</p>
        {settings.tagline && (
          <p className="mt-3 leading-relaxed text-muted-foreground">{settings.tagline}</p>
        )}
        <div className="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
          {settings.email && (
            <Link
              href={`mailto:${settings.email}`}
              className="font-medium underline decoration-brandink decoration-2 underline-offset-4"
            >
              {settings.email}
            </Link>
          )}
          {settings.location && <span className="text-muted-foreground">{settings.location}</span>}
          {cv?.url && (
            <Link
              href={cv.url}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 font-medium underline decoration-brandink decoration-2 underline-offset-4"
            >
              {dict.about.downloadCV}
              <ArrowUpRight size={14} />
            </Link>
          )}
        </div>
      </div>

      {experiences.length > 0 && (
        <section className="mt-14">
          <SectionHeading no="01" title={dict.about.experience} />
          <div>
            {experiences.map((e) => {
              const stack = (e.techStack ?? []).filter(
                (s): s is Skill => typeof s === 'object' && s !== null,
              )
              return (
                <div key={e.id} className="border-t border-border py-5 last:border-b">
                  <div className="flex flex-col gap-1 sm:flex-row sm:items-baseline sm:justify-between">
                    <p className="font-semibold tracking-tight">
                      {e.role} <span className="font-normal text-muted-foreground">@ {e.company}</span>
                    </p>
                    <p className="shrink-0 font-mono text-xs text-muted-foreground">
                      {e.startDate?.slice(0, 7)} —{' '}
                      {e.current ? dict.about.present : (e.endDate?.slice(0, 7) ?? '')}
                    </p>
                  </div>
                  {e.location && <p className="mt-0.5 text-sm text-muted-foreground">{e.location} · {e.type}</p>}
                  {e.description && (
                    <p className="mt-2 max-w-2xl text-[15px] leading-relaxed text-muted-foreground">
                      {e.description}
                    </p>
                  )}
                  {stack.length > 0 && (
                    <p className="mt-2 text-sm text-muted-foreground">
                      {stack.map((s) => s.name).join(',  ')}
                    </p>
                  )}
                </div>
              )
            })}
          </div>
        </section>
      )}

      {skills.length > 0 && (
        <section className="mt-14">
          <SectionHeading no="02" title={dict.about.skills} />
          <div>
            {Object.entries(grouped).map(([category, list]) => (
              <div
                key={category}
                className="flex flex-col gap-1 border-t border-border py-4 last:border-b sm:flex-row sm:gap-6"
              >
                <p className="w-32 shrink-0 text-sm capitalize text-muted-foreground">{category}</p>
                <p className="text-[15px]">
                  {list.map((s) => `${s.name} (${s.level})`).join(',  ')}
                </p>
              </div>
            ))}
          </div>
        </section>
      )}
    </div>
  )
}
