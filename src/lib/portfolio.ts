import { getPayload } from 'payload'
import config from '@payload-config'
import type { Locale } from '@/lib/i18n'

export async function getSiteSettings(locale: Locale) {
  const payload = await getPayload({ config })
  return payload.findGlobal({ slug: 'site-settings', locale })
}

export async function getHomepage(locale: Locale) {
  const payload = await getPayload({ config })
  return payload.findGlobal({ slug: 'homepage', locale, depth: 2 })
}

export async function getProjects(locale: Locale) {
  const payload = await getPayload({ config })
  const { docs } = await payload.find({
    collection: 'projects',
    locale,
    depth: 1,
    limit: 100,
    sort: 'order',
  })
  return docs
}

export async function getProjectBySlug(slug: string, locale: Locale) {
  const payload = await getPayload({ config })
  const { docs } = await payload.find({
    collection: 'projects',
    locale,
    depth: 2,
    limit: 1,
    where: { slug: { equals: slug } },
  })
  return docs[0] ?? null
}

export async function getProjectSlugs() {
  const payload = await getPayload({ config })
  const { docs } = await payload.find({ collection: 'projects', limit: 100, select: { slug: true } })
  return docs.map((d) => d.slug).filter(Boolean) as string[]
}

export async function getSkills(locale: Locale) {
  const payload = await getPayload({ config })
  const { docs } = await payload.find({ collection: 'skills', locale, limit: 100, sort: 'order' })
  return docs
}

export async function getExperiences(locale: Locale) {
  const payload = await getPayload({ config })
  const { docs } = await payload.find({
    collection: 'experiences',
    locale,
    depth: 1,
    limit: 50,
    sort: 'order',
  })
  return docs
}

export async function getTestimonials(locale: Locale) {
  const payload = await getPayload({ config })
  const { docs } = await payload.find({
    collection: 'testimonials',
    locale,
    depth: 1,
    limit: 20,
    where: { featured: { equals: true } },
  })
  return docs
}

export async function getPosts(locale: Locale) {
  const payload = await getPayload({ config })
  const { docs } = await payload.find({
    collection: 'posts',
    locale,
    depth: 1,
    limit: 50,
    sort: '-publishedAt',
  })
  return docs
}

export async function getPostBySlug(slug: string, locale: Locale) {
  const payload = await getPayload({ config })
  const { docs } = await payload.find({
    collection: 'posts',
    locale,
    depth: 2,
    limit: 1,
    where: { slug: { equals: slug } },
  })
  return docs[0] ?? null
}

export async function getPostSlugs() {
  const payload = await getPayload({ config })
  const { docs } = await payload.find({ collection: 'posts', limit: 100, select: { slug: true } })
  return docs.map((d) => d.slug).filter(Boolean) as string[]
}
