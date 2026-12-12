import Link from 'next/link'
import { notFound } from 'next/navigation'
import { ArrowUpRight } from 'lucide-react'
import { getDictionary, isLocale } from '@/lib/i18n'
import { getPosts } from '@/lib/portfolio'

export const dynamic = 'force-dynamic'

export default async function BlogPage({ params }: { params: Promise<{ lang: string }> }) {
  const { lang: raw } = await params
  if (!isLocale(raw)) notFound()
  const lang = raw
  const dict = await getDictionary(lang)
  const posts = await getPosts(lang)

  return (
    <div className="container max-w-4xl py-14 md:py-20">
      <h1 className="text-3xl font-semibold tracking-tight md:text-4xl">{dict.blog.title}</h1>
      <p className="mt-2 text-muted-foreground">{dict.blog.subtitle}</p>

      {posts.length === 0 ? (
        <p className="mt-10 text-muted-foreground">{dict.blog.empty}</p>
      ) : (
        <div className="mt-10">
          {posts.map((post) => (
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
      )}
    </div>
  )
}
