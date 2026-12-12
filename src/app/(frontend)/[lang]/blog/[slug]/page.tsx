import Link from 'next/link'
import { notFound } from 'next/navigation'
import { ArrowLeft } from 'lucide-react'
import type { Media as MediaType } from '@/payload-types'
import { Media } from '@/components/Media'
import RichText from '@/components/RichText'
import { getDictionary, isLocale } from '@/lib/i18n'
import { getPostBySlug, getPosts } from '@/lib/portfolio'

export const dynamic = 'force-dynamic'

export default async function BlogDetailPage({
  params,
}: {
  params: Promise<{ lang: string; slug: string }>
}) {
  const { lang: raw, slug } = await params
  if (!isLocale(raw)) notFound()
  const lang = raw
  const dict = await getDictionary(lang)

  const post = await getPostBySlug(slug, lang)
  if (!post) notFound()

  const cover = typeof post.heroImage === 'object' ? (post.heroImage as MediaType | null) : null
  const related = (await getPosts(lang)).filter((p) => p.slug !== slug).slice(0, 3)

  return (
    <article className="container max-w-3xl py-14">
      <Link
        href={`/${lang}/blog`}
        className="inline-flex items-center gap-2 text-sm font-medium text-muted-foreground transition-colors hover:text-brandink"
      >
        <ArrowLeft size={16} />
        {dict.blog.back}
      </Link>

      <h1 className="mt-6 text-balance text-3xl font-semibold tracking-tight md:text-4xl">{post.title}</h1>
      {post.publishedAt && (
        <p className="mt-3 text-sm text-muted-foreground">
          {new Date(post.publishedAt).toLocaleDateString(lang === 'id' ? 'id-ID' : 'en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
          })}
        </p>
      )}

      {cover && (
        <div className="mt-8 overflow-hidden rounded-lg border border-border">
          <Media resource={cover} imgClassName="w-full object-cover" />
        </div>
      )}

      {post.content && (
        <div className="prose mt-8 max-w-none dark:prose-invert">
          <RichText data={post.content} />
        </div>
      )}

      {related.length > 0 && (
        <section className="mt-16 border-t border-border pt-8">
          <h2 className="mb-2 font-mono text-xs uppercase tracking-widest text-muted-foreground">
            {dict.blog.related}
          </h2>
          <div>
            {related.map((r) => (
              <Link
                key={r.id}
                href={`/${lang}/blog/${r.slug}`}
                className="block truncate border-b border-border py-3 text-[15px] font-medium decoration-brandink decoration-2 underline-offset-4 last:border-0 hover:underline"
              >
                {r.title}
              </Link>
            ))}
          </div>
        </section>
      )}
    </article>
  )
}
