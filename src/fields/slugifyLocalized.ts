/**
 * Slugify that also accepts localized values (`{ en: '...', id: '...' }`).
 * Used with `slugField()` when the source field (`title`/`name`) is localized,
 * otherwise the default slugify crashes on the object value.
 */
export const slugifyLocalized = ({
  valueToSlugify,
}: {
  valueToSlugify?: unknown
}): string | undefined => {
  let raw: unknown = valueToSlugify

  if (raw && typeof raw === 'object' && !Array.isArray(raw)) {
    const values = Object.values(raw as Record<string, unknown>)
    raw =
      (raw as Record<string, unknown>).en ??
      values.find((v) => typeof v === 'string' && v.length > 0)
  }

  if (typeof raw !== 'string' || raw.length === 0) return undefined

  return raw
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9\s-]/g, '')
    .replace(/[\s_]+/g, '-')
    .replace(/-+/g, '-')
}
