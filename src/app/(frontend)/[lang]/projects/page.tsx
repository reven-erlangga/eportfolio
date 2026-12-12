import { notFound } from 'next/navigation'
import { ProjectCard } from '@/components/portfolio/ProjectCard'
import { getDictionary, isLocale } from '@/lib/i18n'
import { getProjects } from '@/lib/portfolio'

export const dynamic = 'force-dynamic'

export default async function ProjectsPage({ params }: { params: Promise<{ lang: string }> }) {
  const { lang: raw } = await params
  if (!isLocale(raw)) notFound()
  const lang = raw
  const dict = await getDictionary(lang)
  const projects = await getProjects(lang)

  return (
    <div className="container max-w-4xl py-14 md:py-20">
      <p className="font-mono text-xs text-muted-foreground">
        {String(projects.length).padStart(2, '0')}
      </p>
      <h1 className="mt-2 text-3xl font-semibold tracking-tight md:text-4xl">{dict.projects.title}</h1>
      <p className="mt-2 text-muted-foreground">{dict.projects.subtitle}</p>

      {projects.length === 0 ? (
        <p className="mt-10 text-muted-foreground">{dict.projects.empty}</p>
      ) : (
        <div className="mt-10">
          {projects.map((p) => (
            <ProjectCard key={p.id} project={p} lang={lang} />
          ))}
        </div>
      )}
    </div>
  )
}
