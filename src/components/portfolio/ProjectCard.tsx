import Link from 'next/link'
import { ArrowUpRight } from 'lucide-react'
import type { Project, Skill } from '@/payload-types'
import type { Locale } from '@/lib/i18n'

export function ProjectCard({ project, lang }: { project: Project; lang: Locale }) {
  const stack = (project.techStack ?? []).filter(
    (s): s is Skill => typeof s === 'object' && s !== null,
  )

  return (
    <Link
      href={`/${lang}/projects/${project.slug}`}
      className="group flex items-start gap-4 border-t border-border py-5 transition-colors last:border-b hover:bg-card sm:items-center sm:gap-6 sm:px-2"
    >
      <span className="w-10 shrink-0 pt-1 font-mono text-xs text-muted-foreground sm:pt-0">
        {project.year ?? '——'}
      </span>
      <span className="min-w-0 flex-1">
        <span className="block truncate text-[17px] font-semibold tracking-tight decoration-brandink decoration-2 underline-offset-4 group-hover:underline">
          {project.title}
        </span>
        <span className="mt-1 line-clamp-1 block text-sm text-muted-foreground">
          {project.summary}
        </span>
        {stack.length > 0 && (
          <span className="mt-1.5 block truncate text-xs text-muted-foreground">
            {stack.map((s) => s.name).join(' · ')}
          </span>
        )}
      </span>
      <ArrowUpRight
        size={18}
        className="mt-1 shrink-0 text-muted-foreground transition-all group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-foreground sm:mt-0"
      />
    </Link>
  )
}
