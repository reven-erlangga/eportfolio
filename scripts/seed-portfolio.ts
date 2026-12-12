/* eslint-disable no-console */
/**
 * Portfolio seed script (idempotent).
 * Localized fields are written per-locale (locale: 'en' → create, locale: 'id' → update)
 * because passing { en, id } objects via the Local API without an explicit locale
 * gets stored double-encoded.
 * Run: ./node_modules/.bin/tsx scripts/seed-portfolio.ts
 */
import { getPayload, type File } from 'payload'
import 'dotenv/config'
import config from '@payload-config'

const ADMIN_EMAIL = process.env.ADMIN_EMAIL || 'admin@portfolio.test'
const ADMIN_PASSWORD = process.env.ADMIN_PASSWORD || 'changeme-12345'

const NO_REVALIDATE = { disableRevalidate: true }

// --- lexical helpers (match template seed node shape exactly) ------------------
const textNode = (text: string, format = 0) => ({
  type: 'text',
  detail: 0,
  format,
  mode: 'normal',
  style: '',
  text,
  version: 1,
})

const paragraph = (...texts: string[]) => ({
  type: 'paragraph',
  children: texts.map((t) => textNode(t)),
  direction: null,
  format: '',
  indent: 0,
  textFormat: 0,
  version: 1,
})

const heading = (text: string, tag: 'h1' | 'h2' | 'h3' = 'h2') => ({
  type: 'heading',
  children: [textNode(text)],
  direction: null,
  format: '',
  indent: 0,
  tag,
  version: 1,
})

const richText = (...blocks: unknown[]) => ({
  root: {
    type: 'root',
    children: blocks,
    direction: null,
    format: '',
    indent: 0,
    version: 1,
  },
})

// --- image fetch -----------------------------------------------------------------
async function fetchImage(seed: string, w = 1200, h = 800): Promise<File> {
  const url = `https://picsum.photos/seed/${seed}/${w}/${h}`
  const res = await fetch(url)
  if (!res.ok) throw new Error(`Failed to fetch ${url}: ${res.status}`)
  const data = await res.arrayBuffer()
  return {
    name: `${seed}.jpg`,
    data: Buffer.from(data),
    mimetype: 'image/jpeg',
    size: data.byteLength,
  }
}

async function main() {
  const payload = await getPayload({ config })
  payload.logger.info('Seeding portfolio...')

  // --- admin user ------------------------------------------------------------------
  const { docs: existingUsers } = await payload.find({ collection: 'users', limit: 1 })
  let admin = existingUsers[0]
  if (!admin) {
    admin = await payload.create({
      collection: 'users',
      data: { name: 'Admin', email: ADMIN_EMAIL, password: ADMIN_PASSWORD },
    })
    console.log(`\n  Admin created → ${ADMIN_EMAIL} / ${ADMIN_PASSWORD}  (change it in /admin!)\n`)
  } else {
    console.log(`\n  Using existing user → ${admin.email}\n`)
  }

  /** Create a doc in English, then fill the Indonesian locale via update. */
  const createLocalized = async (
    collection: 'skills' | 'experiences' | 'testimonials' | 'projects' | 'posts' | 'categories',
    shared: Record<string, unknown>,
    en: Record<string, unknown>,
    id: Record<string, unknown>,
  ) => {
    const doc = await payload.create({
      collection,
      locale: 'en',
      context: NO_REVALIDATE,
      data: { ...shared, ...en } as never,
    })
    await payload.update({
      collection,
      id: doc.id,
      locale: 'id',
      context: NO_REVALIDATE,
      data: id as never,
    })
    return doc
  }

  // --- clear portfolio collections (idempotent) ---------------------------------------
  for (const collection of [
    'messages',
    'projects',
    'testimonials',
    'experiences',
    'skills',
    'posts',
    'categories',
  ] as const) {
    await payload.db.deleteMany({ collection: collection as 'posts', where: {} })
  }
  for (const collection of ['projects', 'posts'] as const) {
    await payload.db.deleteVersions({ collection, where: {} })
  }

  // --- media ---------------------------------------------------------------------------
  payload.logger.info('— Uploading images...')
  const [cover1, cover2, cover3, avatar1, avatar2, blog1, blog2] = await Promise.all([
    payload.create({ collection: 'media', data: { alt: 'SaaS analytics dashboard' }, file: await fetchImage('pf-cover1') }),
    payload.create({ collection: 'media', data: { alt: 'Company profile website' }, file: await fetchImage('pf-cover2') }),
    payload.create({ collection: 'media', data: { alt: 'E-commerce storefront' }, file: await fetchImage('pf-cover3') }),
    payload.create({ collection: 'media', data: { alt: 'Sarah Wijaya' }, file: await fetchImage('pf-avatar1', 400, 400) }),
    payload.create({ collection: 'media', data: { alt: 'Michael Chen' }, file: await fetchImage('pf-avatar2', 400, 400) }),
    payload.create({ collection: 'media', data: { alt: 'Clean code editor' }, file: await fetchImage('pf-blog1') }),
    payload.create({ collection: 'media', data: { alt: 'Server racks' }, file: await fetchImage('pf-blog2') }),
  ])

  // --- skills ----------------------------------------------------------------------------
  payload.logger.info('— Seeding skills...')
  const skillDefs: { name: string; category: string; level: string; icon: string; color: string; order: number }[] = [
    { name: 'TypeScript', category: 'language', level: 'advanced', icon: 'Braces', color: '#3178C6', order: 1 },
    { name: 'Next.js', category: 'frontend', level: 'advanced', icon: 'Triangle', color: '#000000', order: 2 },
    { name: 'React', category: 'frontend', level: 'expert', icon: 'Atom', color: '#61DAFB', order: 3 },
    { name: 'Node.js', category: 'backend', level: 'advanced', icon: 'Server', color: '#339933', order: 4 },
    { name: 'PostgreSQL', category: 'database', level: 'intermediate', icon: 'Database', color: '#4169E1', order: 5 },
    { name: 'Tailwind CSS', category: 'frontend', level: 'advanced', icon: 'Paintbrush', color: '#06B6D4', order: 6 },
    { name: 'Payload CMS', category: 'backend', level: 'intermediate', icon: 'Layers', color: '#000000', order: 7 },
    { name: 'Git', category: 'tools', level: 'advanced', icon: 'GitBranch', color: '#F05032', order: 8 },
  ]
  const skills: Record<string, { id: string | number }> = {}
  for (const def of skillDefs) {
    const doc = await createLocalized('skills', { ...def, slug: def.name.toLowerCase().replace(/[^a-z0-9]+/g, '-') }, { name: def.name }, { name: def.name })
    skills[def.name] = doc
  }

  // --- experiences ---------------------------------------------------------------------------
  payload.logger.info('— Seeding experiences...')
  await createLocalized(
    'experiences',
    {
      company: 'Nusatech Studio',
      type: 'fulltime',
      location: 'Jakarta, Indonesia',
      startDate: '2022-01-01',
      current: true,
      techStack: [skills['Next.js'].id, skills['TypeScript'].id, skills['Tailwind CSS'].id],
      order: 1,
    },
    {
      role: 'Senior Frontend Developer',
      description: 'Leading frontend development for client projects. Built design systems, improved Core Web Vitals across 10+ sites, and mentored junior developers.',
    },
    {
      role: 'Senior Frontend Developer',
      description: 'Memimpin pengembangan frontend untuk proyek klien. Membangun design system, meningkatkan Core Web Vitals di 10+ situs, dan membimbing developer junior.',
    },
  )
  await createLocalized(
    'experiences',
    {
      company: 'Freelance',
      type: 'freelance',
      location: 'Remote',
      startDate: '2020-06-01',
      endDate: '2021-12-31',
      current: false,
      techStack: [skills['React'].id, skills['Node.js'].id],
      order: 2,
    },
    {
      role: 'Web Developer',
      description: 'Delivered 15+ landing pages and company profiles for small businesses. From design slicing to deployment and basic SEO.',
    },
    {
      role: 'Pengembang Web',
      description: 'Menyelesaikan 15+ landing page dan company profile untuk UMKM. Dari slicing desain sampai deployment dan SEO dasar.',
    },
  )

  // --- testimonials ------------------------------------------------------------------------------
  payload.logger.info('— Seeding testimonials...')
  const t1 = await createLocalized(
    'testimonials',
    { name: 'Sarah Wijaya', company: 'KreatifLab', avatar: avatar1.id, rating: 5, featured: true },
    {
      role: 'Product Manager',
      message: 'Alex rebuilt our marketing site and conversions went up 38% in two months. Fast, communicative, and the code is clean.',
    },
    {
      role: 'Manajer Produk',
      message: 'Alex membangun ulang situs marketing kami dan konversi naik 38% dalam dua bulan. Cepat, komunikatif, dan kodenya rapi.',
    },
  )
  const t2 = await createLocalized(
    'testimonials',
    { name: 'Michael Chen', company: 'StartupXYZ', avatar: avatar2.id, rating: 5, featured: true },
    {
      role: 'CTO',
      message: 'Rare mix of engineering rigor and design taste. Our dashboard finally feels fast and the team can ship content without us.',
    },
    {
      role: 'CTO',
      message: 'Perpaduan langka antara ketelitian engineering dan selera desain. Dasbor kami akhirnya terasa cepat dan tim bisa update konten sendiri.',
    },
  )

  // --- projects -----------------------------------------------------------------------------------
  payload.logger.info('— Seeding projects...')
  const p1 = await createLocalized(
    'projects',
    {
      slug: 'saas-analytics-dashboard',
      _status: 'published',
      cover: cover1.id,
      techStack: [skills['Next.js'].id, skills['TypeScript'].id, skills['PostgreSQL'].id, skills['Tailwind CSS'].id],
      year: 2024,
      demoUrl: 'https://example.com',
      githubUrl: 'https://github.com',
      featured: true,
      order: 1,
    },
    {
      title: 'SaaS Analytics Dashboard',
      summary: 'Multi-tenant analytics dashboard with real-time charts, role-based access, and sub-second page loads.',
      description: richText(
        heading('Overview'),
        paragraph('A B2B analytics product serving 40+ teams. I owned the frontend architecture: Next.js App Router, streaming SSR for charts, and a shared component library.'),
        heading('Results', 'h3'),
        paragraph('LCP improved from 4.2s to 1.1s. Support tickets about slow loads dropped to near zero.'),
      ),
      highlights: [
        { highlight: 'LCP 4.2s → 1.1s' },
        { highlight: '40+ teams onboarded' },
        { highlight: '100% TypeScript, zero any in app code' },
      ],
      role: 'Frontend Lead',
    },
    {
      title: 'Dasbor Analitik SaaS',
      summary: 'Dasbor analitik multi-tenant dengan grafik real-time, akses berbasis peran, dan load di bawah satu detik.',
      description: richText(
        heading('Ringkasan'),
        paragraph('Produk analitik B2B untuk 40+ tim. Saya memegang arsitektur frontend: Next.js App Router, streaming SSR untuk grafik, dan component library bersama.'),
        heading('Hasil', 'h3'),
        paragraph('LCP membaik dari 4,2 dtk ke 1,1 dtk. Tiket support soal loading lambat hampir nol.'),
      ),
      highlights: [
        { highlight: 'LCP 4,2 dtk → 1,1 dtk' },
        { highlight: '40+ tim onboard' },
        { highlight: '100% TypeScript, tanpa any di kode aplikasi' },
      ],
      role: 'Frontend Lead',
    },
  )
  const p2 = await createLocalized(
    'projects',
    {
      slug: 'company-profile-cms',
      _status: 'published',
      cover: cover2.id,
      techStack: [skills['Next.js'].id, skills['Payload CMS'].id, skills['PostgreSQL'].id],
      year: 2023,
      featured: true,
      order: 2,
    },
    {
      title: 'Company Profile with Headless CMS',
      summary: 'Marketing site + blog fully editable via Payload CMS. Editors publish without developers.',
      description: richText(
        heading('Overview'),
        paragraph('Corporate site with 30+ pages, two languages, and a blog. The content team manages everything from the admin panel with live preview.'),
      ),
      highlights: [{ highlight: 'Lighthouse SEO 100' }, { highlight: 'Bilingual EN/ID content' }],
      role: 'Fullstack Developer',
    },
    {
      title: 'Company Profile dengan Headless CMS',
      summary: 'Situs marketing + blog yang sepenuhnya bisa diedit via Payload CMS. Editor publish tanpa developer.',
      description: richText(
        heading('Ringkasan'),
        paragraph('Situs korporat 30+ halaman, dua bahasa, plus blog. Tim konten mengelola semuanya dari panel admin dengan live preview.'),
      ),
      highlights: [{ highlight: 'Lighthouse SEO 100' }, { highlight: 'Konten bilingual EN/ID' }],
      role: 'Pengembang Fullstack',
    },
  )
  const p3 = await createLocalized(
    'projects',
    {
      slug: 'ecommerce-storefront',
      _status: 'published',
      cover: cover3.id,
      techStack: [skills['React'].id, skills['Node.js'].id, skills['Tailwind CSS'].id],
      year: 2022,
      featured: true,
      order: 3,
    },
    {
      title: 'E-commerce Storefront',
      summary: 'Headless storefront with cart, checkout, and 99+ PageSpeed on product pages.',
      description: richText(
        paragraph('Fast, accessible storefront with faceted search, optimistic cart updates, and edge-cached product pages.'),
      ),
      highlights: [{ highlight: 'PageSpeed 99+ on product pages' }, { highlight: '+22% checkout completion' }],
      role: 'Frontend Developer',
    },
    {
      title: 'Toko Online E-commerce',
      summary: 'Storefront headless dengan keranjang, checkout, dan PageSpeed 99+ di halaman produk.',
      description: richText(
        paragraph('Storefront yang cepat dan aksesibel dengan pencarian faset, update keranjang optimistis, dan halaman produk edge-cached.'),
      ),
      highlights: [{ highlight: 'PageSpeed 99+ di halaman produk' }, { highlight: '+22% penyelesaian checkout' }],
      role: 'Pengembang Frontend',
    },
  )

  // --- categories + posts (minimal blog) ---------------------------------------------------------------
  payload.logger.info('— Seeding blog...')
  const cat1 = await createLocalized('categories', { slug: 'engineering' }, { title: 'Engineering' }, { title: 'Teknik' })
  const cat2 = await createLocalized('categories', { slug: 'tutorial' }, { title: 'Tutorial' }, { title: 'Tutorial' })
  await createLocalized(
    'posts',
    {
      slug: 'nextjs-lcp-under-1-2s',
      _status: 'published',
      heroImage: blog1.id,
      authors: [admin.id],
      categories: [cat1.id],
    },
    {
      title: 'How I got LCP under 1.2s on Next.js',
      content: richText(
        heading('The short version'),
        paragraph('Serve less JavaScript, stream your charts, and cache aggressively at the edge. The rest is measurement.'),
        heading('What actually moved the needle', 'h3'),
        paragraph('1) next/image with correct sizes. 2) Dynamic imports for heavy chart libs. 3) Edge caching for semi-static pages.'),
      ),
    },
    {
      title: 'Cara saya menekan LCP di bawah 1,2 dtk di Next.js',
      content: richText(
        heading('Versi singkat'),
        paragraph('Kirim JavaScript lebih sedikit, streaming grafik, dan cache agresif di edge. Sisanya tinggal ukur.'),
        heading('Yang paling berpengaruh', 'h3'),
        paragraph('1) next/image dengan sizes yang benar. 2) Dynamic import untuk library grafik berat. 3) Edge caching untuk halaman semi-statis.'),
      ),
    },
  )
  await createLocalized(
    'posts',
    {
      slug: 'payload-postgres-no-docker',
      _status: 'published',
      heroImage: blog2.id,
      authors: [admin.id],
      categories: [cat2.id],
    },
    {
      title: 'Payload CMS + PostgreSQL without Docker',
      content: richText(
        heading('Why local Postgres?'),
        paragraph('Docker is great until it is not. A native Postgres install plus Payload migrations is all you need for local development.'),
      ),
    },
    {
      title: 'Payload CMS + PostgreSQL tanpa Docker',
      content: richText(
        heading('Kenapa Postgres lokal?'),
        paragraph('Docker itu enak sampai jadi ribet. Instalasi Postgres native plus migrasi Payload sudah cukup untuk development lokal.'),
      ),
    },
  )

  // --- globals ----------------------------------------------------------------------------------------------
  payload.logger.info('— Seeding globals...')
  const updateGlobalLocalized = async (
    slug: 'site-settings' | 'homepage',
    shared: Record<string, unknown>,
    en: Record<string, unknown>,
    id: Record<string, unknown>,
  ) => {
    await payload.updateGlobal({ slug, locale: 'en', data: { ...shared, ...en } })
    await payload.updateGlobal({ slug, locale: 'id', data: id })
  }

  await updateGlobalLocalized(
    'site-settings',
    {
      siteName: 'Alex Pratama',
      email: 'halo@alexpratama.dev',
      availableForWork: true,
      socials: [
        { platform: 'github', url: 'https://github.com' },
        { platform: 'linkedin', url: 'https://linkedin.com' },
        { platform: 'twitter', url: 'https://x.com' },
      ],
    },
    {
      role: 'Fullstack Developer',
      tagline: 'I build fast websites and dashboards with Next.js, TypeScript, and PostgreSQL.',
      location: 'Jakarta, Indonesia',
      availableText: 'Open for freelance',
    },
    {
      role: 'Pengembang Fullstack',
      tagline: 'Saya membangun website dan dasbor yang cepat dengan Next.js, TypeScript, dan PostgreSQL.',
      location: 'Jakarta, Indonesia',
      availableText: 'Terbuka untuk freelance',
    },
  )
  await updateGlobalLocalized(
    'homepage',
    {
      stats: [
        { value: '5+', label: 'Years experience' },
        { value: '30+', label: 'Projects shipped' },
        { value: '99', label: 'Avg. PageSpeed' },
      ],
      featuredProjects: [p1.id, p2.id, p3.id],
      featuredTestimonials: [t1.id, t2.id],
    },
    {
      heroBadge: 'Available for new projects',
      heroTitle: 'Hi, I’m Alex — I build fast web apps.',
      heroSubtitle: 'Fullstack developer focused on Next.js, TypeScript, and PostgreSQL. I care about speed, clean code, and content teams who can ship without me.',
      primaryCTA: { label: 'View projects', url: '/projects' },
      secondaryCTA: { label: 'Contact me', url: '/contact' },
      stats: [
        { value: '5+', label: 'Years experience' },
        { value: '30+', label: 'Projects shipped' },
        { value: '99', label: 'Avg. PageSpeed' },
      ],
    },
    {
      heroBadge: 'Siap untuk proyek baru',
      heroTitle: 'Halo, saya Alex — saya membangun aplikasi web yang cepat.',
      heroSubtitle: 'Pengembang fullstack yang fokus di Next.js, TypeScript, dan PostgreSQL. Saya peduli kecepatan, kode bersih, dan tim konten yang bisa publish mandiri.',
      primaryCTA: { label: 'Lihat proyek', url: '/projects' },
      secondaryCTA: { label: 'Hubungi saya', url: '/contact' },
      stats: [
        { value: '5+', label: 'Tahun pengalaman' },
        { value: '30+', label: 'Proyek selesai' },
        { value: '99', label: 'Rata-rata PageSpeed' },
      ],
    },
  )

  payload.logger.info('Portfolio seeded successfully!')
  await (payload.db.destroy as () => Promise<void>)()
}

main().catch((err) => {
  // eslint-disable-next-line no-console
  console.error(err)
  process.exit(1)
})
