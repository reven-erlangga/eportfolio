import Link from 'next/link'
import { notFound } from 'next/navigation'
import { ArrowUpRight } from 'lucide-react'
import type { Media as MediaType, Project, Skill, Testimonial } from '@/payload-types'
import { Media } from '@/components/Media'
import { ProjectCard } from '@/components/portfolio/ProjectCard'
import { SectionHeading } from '@/components/portfolio/SectionHeading'
import { getDictionary, isLocale } from '@/lib/i18n'
import { getExperiences, getHomepage, getPosts, getProjects, getSiteSettings, getSkills, getTestimonials } from '@/lib/portfolio'

export default async function HomePage({ params }: { params: Promise<{ lang: string }> }) {
  const { lang: raw } = await params
  if (!isLocale(raw)) notFound()
  const lang = raw
  const dict = await getDictionary(lang)

  const [homepage, settings, skills, experiences, posts] = await Promise.all([
    getHomepage(lang),
    getSiteSettings(lang),
    getSkills(lang),
    getExperiences(lang),
    getPosts(lang),
  ])

  let featured = (homepage.featuredProjects ?? []).filter(
    (p): p is Project => typeof p === 'object' && p !== null,
  )
  if (featured.length === 0) {
    featured = (await getProjects(lang)).slice(0, 5)
  }
  let testimonials = (homepage.featuredTestimonials ?? []).filter(
    (t): t is Testimonial => typeof t === 'object' && t !== null,
  )
  if (testimonials.length === 0) {
    testimonials = await getTestimonials(lang)
  }

  const grouped = skills.reduce<Record<string, Skill[]>>((acc, s) => {
    const key = s.category
    acc[key] = acc[key] ?? []
    acc[key].push(s)
    return acc
  }, {})

  const socials = (settings.socials ?? []).filter((s) => Boolean(s?.url))

  return (
    <div>
      {/* HERO */}
      <section className="container pb-14 pt-16 md:pb-20 md:pt-24">
        <p className="text-sm text-muted-foreground">
          {settings.role}
          {settings.location ? ` — ${settings.location}` : ''}
        </p>
        <h1 className="mt-4 max-w-4xl text-balance text-4xl font-semibold leading-[1.05] tracking-tight md:text-6xl">
          {homepage.heroTitle}
        </h1>
        {homepage.heroSubtitle && (
          <p className="mt-5 max-w-xl text-[17px] leading-relaxed text-muted-foreground">
            {homepage.heroSubtitle}
          </p>
        )}
        <div className="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">
          {homepage.primaryCTA?.label && (
            <Link
              href={homepage.primaryCTA.url ? `/${lang}${homepage.primaryCTA.url}` : `/${lang}/projects`}
              className="rounded-full bg-foreground px-6 py-2.5 text-sm font-medium text-background transition-opacity hover:opacity-85"
            >
              {homepage.primaryCTA.label}
            </Link>
          )}
          {settings.email && (
            <Link
              href={`mailto:${settings.email}`}
              className="text-sm font-medium underline decoration-brandink decoration-2 underline-offset-4"
            >
              {settings.email}
            </Link>
          )}
          {settings.availableForWork && (
            <span className="inline-flex items-center gap-2 text-sm text-muted-foreground">
              <span className="h-1.5 w-1.5 rounded-full bg-brand" />
              {settings.availableText ?? dict.common.availableForWork}
            </span>
          )}
        </div>
        {homepage.stats && homepage.stats.length > 0 && (
          <p className="mt-10 text-sm text-muted-foreground">
            {homepage.stats.map((s) => `${s.value} ${s.label}`).join('  ·  ')}
          </p>
        )}
      </section>

      {/* WORK */}
      {featured.length > 0 && (
        <section className="container py-10">
          <SectionHeading
            no="01"
            title={dict.home.featuredProjects}
            link={{ href: `/${lang}/projects`, label: dict.home.viewAllProjects }}
          />
          <div>
            {featured.map((p) => (
              <ProjectCard key={p.id} project={p} lang={lang} />
            ))}
          </div>
        </section>
      )}

      {/* EXPERIENCE */}
      {experiences.length > 0 && (
        <section className="container py-10">
          <SectionHeading no="02" title={dict.home.experience} />
          <div>
            {experiences.slice(0, 4).map((e) => (
              <div key={e.id} className="border-t border-border py-4 last:border-b sm:px-2">
                <div className="flex flex-col gap-1 sm:flex-row sm:items-baseline sm:justify-between">
                  <p className="font-semibold tracking-tight">
                    {e.role} <span className="font-normal text-muted-foreground">@ {e.company}</span>
                  </p>
                  <p className="shrink-0 font-mono text-xs text-muted-foreground">
                    {e.startDate?.slice(0, 7)} — {e.current ? dict.about.present : (e.endDate?.slice(0, 7) ?? '')}
                  </p>
                </div>
                {e.description && (
                  <p className="mt-1 max-w-2xl text-sm leading-relaxed text-muted-foreground">
                    {e.description}
                  </p>
                )}
              </div>
            ))}
          </div>
        </section>
      )}

      {/* SKILLS */}
      {skills.length > 0 && (
        <section className="container py-10">
          <SectionHeading no="03" title={dict.home.skills} />
          <div>
            {Object.entries(grouped).map(([category, list]) => (
              <div
                key={category}
                className="flex flex-col gap-1 border-t border-border py-4 last:border-b sm:flex-row sm:gap-6 sm:px-2"
              >
                <p className="w-32 shrink-0 text-sm capitalize text-muted-foreground">{category}</p>
                <p className="text-[15px]">{list.map((s) => s.name).join(',  ')}</p>
              </div>
            ))}
          </div>
        </section>
      )}

      {/* TESTIMONIALS */}
      {testimonials.length > 0 && (
        <section className="container py-10">
          <SectionHeading no="04" title={dict.home.testimonials} />
          <div>
            {testimonials.map((t) => {
              const avatar = typeof t.avatar === 'object' ? (t.avatar as MediaType | null) : null
              return (
                <figure key={t.id} className="border-t border-border py-6 last:border-b sm:px-2">
                  <blockquote className="max-w-3xl text-[17px] leading-relaxed">
                    “{t.message}”
                  </blockquote>
                  <figcaption className="mt-3 flex items-center gap-3 text-sm text-muted-foreground">
                    {avatar && (
                      <Media resource={avatar} imgClassName="h-8 w-8 rounded-full object-cover" />
                    )}
                    <span>
                      <span className="font-medium text-foreground">{t.name}</span>
                      {[t.role, t.company].filter(Boolean).length > 0 &&
                        ` — ${[t.role, t.company].filter(Boolean).join(', ')}`}
                    </span>
                  </figcaption>
                </figure>
              )
            })}
          </div>
        </section>
      )}

      {/* WRITING */}
      {posts.length > 0 && (
        <section className="container py-10">
          <SectionHeading
            no="05"
            title={dict.home.latestPosts}
            link={{ href: `/${lang}/blog`, label: dict.home.viewAllPosts }}
          />
          <div>
            {posts.slice(0, 5).map((post) => (
              <Link
                key={post.id}
                href={`/${lang}/blog/${post.slug}`}
                className="group flex items-baseline gap-4 border-t border-border py-4 last:border-b sm:gap-6 sm:px-2"
              >
                {post.publishedAt && (
                  <span className="w-24 shrink-0 font-mono text-xs text-muted-foreground">
                    {new Date(post.publishedAt).toLocaleDateString(lang === 'id' ? 'id-ID' : 'en-US', {
                      year: 'numeric',
                      month: 'short',
                    })}
                  </span>
                )}
                <span className="min-w-0 flex-1 truncate text-[15px] font-medium decoration-brandink decoration-2 underline-offset-4 group-hover:underline">
                  {post.title}
                </span>
                <ArrowUpRight
                  size={16}
                  className="shrink-0 text-muted-foreground transition-colors group-hover:text-foreground"
                />
              </Link>
            ))}
          </div>
        </section>
      )}

      {/* CLOSING */}
      <section className="container py-10">
        <div className="border-t border-border pt-10">
          <h2 className="max-w-2xl text-2xl font-semibold tracking-tight md:text-3xl">
            {dict.home.ctaTitle}
          </h2>
          <p className="mt-2 text-muted-foreground">{dict.home.ctaSubtitle}</p>
          <Link
            href={`/${lang}/contact`}
            className="mt-5 inline-block rounded-full bg-foreground px-6 py-2.5 text-sm font-medium text-background transition-opacity hover:opacity-85"
          >
            {dict.home.ctaButton}
          </Link>
          {socials.length > 0 && (
            <div className="mt-6 flex flex-wrap gap-x-5 gap-y-2">
              {socials.map((s) => (
                <Link
                  key={`${s.platform}-${s.url}`}
                  href={s.url as string}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="text-sm capitalize text-muted-foreground underline-offset-4 hover:text-foreground hover:underline"
                >
                  {s.platform}
                </Link>
              ))}
            </div>
          )}
        </div>
      </section>
    </div>
  )
}
