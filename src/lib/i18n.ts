import { locales, type Locale } from '@/proxy'

export { locales, type Locale }
export const defaultLocale: Locale = 'en'

const dictionaries = {
  en: () => import('@/dictionaries/en.json').then((m) => m.default),
  id: () => import('@/dictionaries/id.json').then((m) => m.default),
}

export type Dictionary = Awaited<ReturnType<(typeof dictionaries)['en']>>

export const isLocale = (value: string): value is Locale =>
  (locales as readonly string[]).includes(value)

export const getDictionary = async (locale: Locale): Promise<Dictionary> =>
  dictionaries[locale]()
