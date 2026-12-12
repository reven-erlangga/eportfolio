import Link from 'next/link'

export function SectionHeading({
  no,
  title,
  link,
}: {
  no: string
  title: string
  link?: { href: string; label: string }
}) {
  return (
    <div className="mb-2 border-t border-border pt-4">
      <div className="flex items-baseline justify-between gap-4">
        <div className="flex items-baseline gap-3">
          <span className="font-mono text-xs text-muted-foreground">{no}</span>
          <h2 className="text-lg font-semibold tracking-tight">{title}</h2>
        </div>
        {link && (
          <Link
            href={link.href}
            className="shrink-0 text-sm text-muted-foreground underline-offset-4 transition-colors hover:text-foreground hover:underline"
          >
            {link.label}
          </Link>
        )}
      </div>
    </div>
  )
}
