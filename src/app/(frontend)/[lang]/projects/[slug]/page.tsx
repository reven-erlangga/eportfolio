import Link from 'next/link'
import { notFound } from 'next/navigation'
import { ArrowLeft, ArrowUpRight } from 'lucide-react'
import type { Media as MediaType, Skill } from '@/payload-types'
import { Media } from '@/components/Media'
import RichText from '@/components/RichText'
import { getDictionary, isLocale } from '@/lib/i18n'
import { getProjectBySlug } from '@/lib/portfolio'

export const dynamic = 'force-dynamic'

export default async function ProjectDetailPage({
  params,
}: {
  params: Promise<{ lang: string; slug: string }>
}) {
  const { lang: raw, slug } = await params
  if (!isLocale(raw)) notFound()
  const lang = raw
  const dict = await getDictionary(lang)

  const project = await getProjectBySlug(slug, lang)
  if (!project) notFound()

  const cover = typeof project.cover === 'object' ? (project.cover as MediaType | null) : null
  const stack = (project.techStack ?? []).filter(
    (s): s is Skill => typeof s === 'object' && s !== null,
  )
  const gallery = (project.gallery ?? [])
    .map((g) => (typeof g?.image === 'object' ? (g.image as MediaType | null) : null))
    .filter((m): m is MediaType => m !== null)

  const meta: [string, string][] = [
    ...(project.year ? [[dict.projects.year, String(project.year)]] as [string, string][] : []),
    ...(project.role ? [[dict.projects.role, project.role]] as [string, string][] : []),
    ...(stack.length > 0
      ? [[dict.projects.stack, stack.map((s) => s.name).join(',  ')]] as [string, string][]
      : []),
  ]

  return (
    <article className="container max-w-4xl py-14 md:py-20">
      <Link
        href={`/${lang}/projects`}
        className="inline-flex items-center gap-1.5 text-sm text-muted-foreground transition-colors hover:text-foreground"
      >
        <ArrowLeft size={15} />
        {dict.projects.back}
      </Link>

      <header className="mt-8">
        <h1 className="max-w-3xl text-balance text-3xl font-semibold leading-tight tracking-tight md:text-5xl">
          {project.title}
        </h1>
        <p className="mt-4 max-w-2xl text-[17px] leading-relaxed text-muted-foreground">
          {project.summary}
        </p>
        <div className="mt-6 flex flex-wrap gap-x-6 gap-y-2">
          {project.demoUrl && (
            <Link
              href={project.demoUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1 text-sm font-medium underline decoration-brandink decoration-2 underline-offset-4"
            >
              {dict.projects.demo}
              <ArrowUpRight size={14} />
            </Link>
          )}
          {project.githubUrl && (
            <Link
              href={project.githubUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1 text-sm font-medium underline decoration-brandink decoration-2 underline-offset-4"
            >
              {dict.projects.code}
              <ArrowUpRight size={14} />
            </Link>
          )}
        </div>
      </header>

      {cover && (
        <div className="mt-10 overflow-hidden rounded-lg border border-border">
          <Media resource={cover} imgClassName="w-full object-cover" />
        </div>
      )}

      {meta.length > 0 && (
        <dl className="mt-10">
          {meta.map(([label, value]) => (
            <div
              key={label}
              className="flex flex-col gap-0.5 border-t border-border py-3 last:border-b sm:flex-row sm:gap-6"
            >
              <dt className="w-28 shrink-0 text-sm text-muted-foreground">{label}</dt>
              <dd className="text-[15px]">{value}</dd>
            </div>
          ))}
        </dl>
      )}

      {project.highlights && project.highlights.length > 0 && (
        <section className="mt-10">
          <h2 className="font-mono text-xs uppercase tracking-widest text-muted-foreground">
            {dict.projects.highlights}
          </h2>
          <ul className="mt-3 flex flex-col gap-2.5">
            {project.highlights.map((h, i) => (
              <li key={i} className="flex items-start gap-3 text-[15px]">
                <span aria-hidden className="mt-[7px] h-1.5 w-1.5 shrink-0 bg-brand" />
                {h.highlight}
              </li>
            ))}
          </ul>
        </section>
      )}

      {project.description && (
        <div className="prose mt-10 max-w-none dark:prose-invert">
          <RichText data={project.description} />
        </div>
      )}

      {gallery.length > 0 && (
        <div className="mt-10 grid gap-4 sm:grid-cols-2">
          {gallery.map((img) => (
            <div key={img.id} className="overflow-hidden rounded-lg border border-border">
              <Media resource={img} imgClassName="w-full object-cover" />
            </div>
          ))}
        </div>
      )}
    </article>
  )
}
