# Plan Portfolio Programmer — PayloadCMS + PostgreSQL (Tanpa Docker)

> Stack: PayloadCMS v3 (Next.js App Router) + PostgreSQL lokal saat dev, PostgreSQL gratisan saat prod (Neon/Supabase).
> Tanpa Docker sama sekali.

---

## 1. Ringkasan & Asumsi

**Tujuan:** Website portfolio programmer yang semua kontennya bisa diedit dari admin CMS (projects, experience, skills, blog, testimoni, CV, kontak), bukan hardcode di kode.

**Asumsi sesuai request kamu:**
1.  Tidak pakai Docker (dev maupun prod).
2.  Database dev = PostgreSQL lokal (install native via Homebrew / Postgres.app / installer EDB).
3.  Database prod = PostgreSQL gratisan (rekomendasi utama: **Neon Free Tier**, alternatif: **Supabase Free**).
4.  Deploy frontend+CMS sebagai **satu app Next.js** (cara native Payload v3) ke **Vercel Hobby (gratis)**.

**Catatan penting yang sering ke-skip:**
Vercel filesystem-nya ephemeral → upload gambar via `Media` collection **tidak boleh simpan di disk lokal** saat prod. Harus pakai object storage eksternal gratisan. Rencana ini sudah mencakup itu (lihat Bagian 6).

---

## 2. Tech Stack Final (Recommended)

| Layer | Pilihan | Alasan |
|---|---|---|
| CMS + Frontend | **PayloadCMS 3.x + Next.js 15 (App Router)** | Payload v3 = Next.js native, ada route `/admin` built-in. Satu deploy saja. |
| Bahasa | TypeScript | Default Payload, type-safe untuk collections |
| Database ORM | `@payloadcms/db-postgres` (dev & prod) | Drizzle + node-postgres di belakangnya. Alternatif Vercel-only: `@payloadcms/db-vercel-postgres`, tapi `db-postgres` lebih fleksibel untuk lokal + Neon + Supabase. |
| Rich Text | `@payloadcms/richtext-lexical` | Default, bagus untuk blog/case-study |
| Styling | Tailwind CSS + shadcn/ui | Cepat, rapi, gampang custom tema portfolio |
| Animasi | framer-motion (opsional, hanya di hero/list) | Jangan overuse, jaga performance |
| Form | React Hook Form (contact form) + Payload collection `messages` | Simpan pesan kontak ke DB |
| Media storage prod | **Cloudflare R2 (Free 10GB) + plugin `@payloadcms/storage-s3`** atau **Vercel Blob** | R2 gratis paling longgar. Vercel Blob paling gampang tapi free tier kecil (cek kuota terbaru). Alternatif termudah: Cloudinary (tapi URL eksternal, kurang native). |
| Email kontak | Resend (Free 100 email/hari) + fallback simpan ke DB saja | Untuk notifikasi "ada pesan baru" |
| Auth admin | Built-in Payload Users | Tanpa NextAuth, jangan ditambah kecuali butuh login publik |
| SEO | `next/metadata` + Payload SEO fields + `@payloadcms/plugin-seo` (opsional) | Sitemap, OG image, robots |
| Analytics | Vercel Analytics atau Umami/Plausible (opsional) | Jangan Google Analytics kalau mau ringan |

**Versi tool yang dibutuhkan (tanpa Docker):**
- Node.js 20+ (rekomendasi 20 LTS / 22), pnpm atau npm
- PostgreSQL 15/16 lokal (via `brew install postgresql@16` di Mac, atau Postgres.app)
- Git

---

## 3. Arsitektur Aplikasi

Satu repo, satu app Next.js. Tidak perlu pisah backend/frontend.

```
/portfolio
├── src/
│   ├── app/
│   │   ├── (frontend)/          # public site
│   │   │   ├── page.tsx         # Home
│   │   │   ├── projects/
│   │   │   ├── blog/
│   │   │   ├── about/
│   │   │   └── contact/
│   │   ├── (payload)/admin/     # auto dari Payload
│   │   └── sitemap.ts, robots.ts
│   ├── collections/             # definisi CMS
│   │   ├── Users.ts
│   │   ├── Media.ts
│   │   ├── Projects.ts
│   │   ├── Skills.ts
│   │   ├── Experiences.ts
│   │   ├── Testimonials.ts
│   │   ├── Posts.ts (blog)
│   │   ├── Categories.ts
│   │   └── Messages.ts (inbox kontak)
│   ├── globals/                 # setting sekali-pakai
│   │   ├── SiteSettings.ts      # nama, role, CV file, socials, analytics
│   │   ├── Homepage.ts          # hero headline, featured projects
│   │   └── Navigation.ts + Footer.ts (atau gabung ke SiteSettings)
│   ├── components/              # UI frontend (Hero, ProjectCard, Timeline, dll)
│   ├── lib/payload.ts           # getPayload client, fetch helpers (cached)
│   ├── migrations/              # auto-generate via payload migrate:create
│   └── payload.config.ts
├── .env / .env.example
└── next.config.js
```

Route admin: `localhost:3000/admin` (dev), `domainkamu.com/admin` (prod).

---

## 4. Data Model CMS (yang harus dibuat)

### 4.1 Collections

**1. Users (bawaan)**
- email, password, name, role (`admin` only untuk v1)

**2. Media**
- upload: gambar, pdf CV, favicon, OG image
- fields: `alt` (wajib untuk a11y/SEO), `caption` (opsional)
- Prod: storage adapter ke R2/Vercel Blob. Lokal: disk `./public/media` atau `./uploads` (tapi gitignore).

**3. Projects (inti portfolio)**
- `title` (text, required)
- `slug` (auto dari title, unique)
- `summary` (textarea, 150-160 char untuk card & SEO)
- `description` (Lexical rich text — case study lengkap)
- `cover` (relation → Media, required)
- `gallery` (array relation → Media, opsional)
- `techStack` (relationship many → Skills, atau array text kalau mau simpel — **rekomendasi: relationship** biar filter bisa diklik)
- `role` (text: "Fullstack Dev", dll)
- `year` / `dateRange`
- `status`: `draft | published | archived`
- `featured` (checkbox — tampil di homepage)
- `links`: `demoUrl`, `githubUrl`, `caseStudyUrl`
- `highlights` (array text — 3-5 bullet achievement, contoh: "naikkan PageSpeed 42→95")
- `seoTitle`, `seoDescription`, `seoImage` (atau pakai plugin SEO)

**4. Skills / Technologies**
- `name` (ex: "Next.js"), `slug`, `category` (`frontend | backend | database | devops | tools | language`), `level` (1-5 atau `beginner/intermediate/advanced`), `icon` (relation Media atau text nama lucide icon), `color` (opsional untuk badge)

**5. Experiences (kerja)**
- `company`, `role`, `type` (`fulltime | freelance | contract`), `location`, `startDate`, `endDate` (null = present), `current` (checkbox), `description` (Lexical/richtext singkat), `techStack` (relation → Skills), `companyLogo` (Media opsional), `order` (number untuk sorting)

**6. Testimonials**
- `name`, `role`, `company`, `avatar` (Media), `message` (textarea), `rating` (1-5 opsional), `featured` (checkbox)

**7. Posts (blog — opsional tapi sangat disarankan untuk SEO & kredibilitas programmer)**
- `title`, `slug`, `excerpt`, `content` (Lexical), `cover` (Media), `categories` (relation), `tags` (array text), `status`, `publishedAt`

**8. Categories**
- `name`, `slug`, `description`

**9. Messages (inbox form kontak)**
- `name`, `email`, `subject`, `message`, `read` (checkbox default false), `createdAt` auto
- Access: `create: anyone`, `read/update/delete: admin only`

### 4.2 Globals (setting sekali, edit di admin)

**SiteSettings**
- `siteName`, `tagline`, `role` (ex: "Fullstack Developer")
- `email`, `location`, `availableForWork` (checkbox + teks "Open for freelance")
- `socials`: array `{ platform: github/linkedin/twitter/instagram/youtube, url }`
- `cvFile` (relation → Media PDF)
- `favicon`, `ogImageDefault`
- `googleAnalyticsId` / `umamiId` (opsional)

**Homepage**
- `heroBadge`, `heroTitle`, `heroSubtitle`, `heroCTAs`
- `featuredProjects` (relation many → Projects, max 3-6)
- `featuredTestimonials`

**Navigation / Footer** (bisa gabung ke SiteSettings kalau mau minimalis)
- header links, footer text, copyright

---

## 5. Halaman & Komponen Frontend (yang harus dibuat)

| Route | Konten | Sumber data |
|---|---|---|
| `/` Home | Hero (nama, role, CTA Hire Me + Download CV), logo marquee tech, Featured Projects (3-6), Experience singkat, Skills grid, Testimonials, Blog terbaru (3), CTA kontak | Globals Homepage + SiteSettings + query Payload |
| `/projects` | Grid + filter by tech/category + search | Projects (published only) |
| `/projects/[slug]` | Case study: cover, tech badges, links demo/github, highlights, rich text, prev/next project | Projects |
| `/about` | Bio panjang, timeline experience, education (bisa gabung ke Experiences), CV download | SiteSettings + Experiences |
| `/blog` | List + filter kategori | Posts |
| `/blog/[slug]` | Artikel + share + related posts | Posts |
| `/contact` | Form (nama/email/pesan) → simpan ke Messages + kirim email Resend, info kontak + socials | Messages.create + SiteSettings |
| `/api/contact` (route handler) | Validasi + simpan, anti-spam honeypot/basic rate-limit | — |
| `sitemap.ts`, `robots.ts`, `not-found.tsx`, `loading.tsx` | SEO & UX standar | — |

**Komponen UI (minimal):** Navbar, Footer, Hero, SectionHeading, ProjectCard, TechBadge, Timeline (experience), SkillGrid, TestimonialCarousel, BlogCard, ContactForm, ThemeToggle (dark/light), BackToTop.

**Aturan render:**
- Semua halaman publik = Server Components + `fetch` Payload via local API (`getPayload`) dengan `cache` + ISR (`revalidate = 3600` atau on-demand revalidate via webhook Payload `afterChange`).
- Jangan expose `DATABASE_URL` ke client. Semua query di server.

---

## 6. Media Storage — Keputusan Wajib Sebelum Prod

**Keputusan final (11 Des 2026):** DB prod **ditunda** — pakai PostgreSQL lokal via EnvKit dulu. Media storage prod/lokal: **Cloudinary** (via community adapter `payload-cloudinary`, fallback ke local disk saat dev tanpa kredensial). Blog **ikut v1 (minimalis)**. UI **bilingual EN+ID**. Gaya **minimalis**.

| Opsi gratisan | Free tier | Kesulitan | Rekomendasi |
|---|---|---|---|
| **Cloudflare R2** | ~10GB storage, egress gratis | Sedang (buat bucket + S3 API token + plugin storage-s3) | ⭐ Terbaik untuk portfolio bergambar banyak |
| Vercel Blob | Kuota kecil, integrasi 1-klik | Mudah | Cocok kalau gambarmu < puluhan MB |
| Supabase Storage | 1GB (cek terbaru) | Sedang | Enak kalau DB prod juga Supabase |
| Cloudinary free | 25GB credit/bulan (cek terbaru) | Mudah tapi URL terpisah | ✅ Dipilih — gampang, cocok untuk portfolio |

> Prod ditunda — fokus lokal dulu (Postgres EnvKit + Cloudinary). Bagian R2/Neon di bawah jadi referensi nanti.

---

## 7. Setup Lokal Tanpa Docker (step-by-step)

1.  Install Postgres native:
    - Mac: `brew install postgresql@16 && brew services start postgresql@16`
    - Windows: installer EDB PostgreSQL / Linux: `apt install postgresql`
2.  Buat DB + user:
    ```sql
    CREATE DATABASE portfolio;
    CREATE USER portfolio_user WITH PASSWORD 'ganti-ini';
    GRANT ALL PRIVILEGES ON DATABASE portfolio TO portfolio_user;
    ```
3.  Scaffold Payload (tanpa template docker):
    ```bash
    npx create-payload-app@latest portfolio -- --db postgres
    # pilih: template "blank" atau "website", db adapter postgres
    cd portfolio
    ```
4.  `.env` lokal:
    ```
    DATABASE_URL=postgres://portfolio_user:ganti-ini@localhost:5432/portfolio
    PAYLOAD_SECRET=random-min-32-char
    NEXT_PUBLIC_SITE_URL=http://localhost:3000
    ```
5.  Jalankan + buat admin pertama:
    ```bash
    pnpm dev
    # buka http://localhost:3000/admin → create first user
    ```
6.  Workflow migrasi (wajib Postgres, jangan pakai `push` sembarangan di prod):
    ```bash
    pnpm payload migrate:create   # tiap ubah collections/globals
    pnpm payload migrate          # jalanin lokal
    # commit folder migrations/ ke git
    ```

---

## 8. Deploy Prod Gratisan (step-by-step)

**8a. Database — Neon (rekomendasi):**
1.  Daftar neon.tech (free) → New Project → region terdekat (Singapore) → copy `DATABASE_URL` (pooled) + `DATABASE_URL_UNPOOLED` (untuk migrasi).
2.  Alternatif: supabase.com → New Project → Settings → Database → copy connection string (gunakan mode pooled + `?pgbouncer=true` bila perlu).

**8b. Storage — R2:**
1.  Cloudflare → R2 → buat bucket `portfolio-media` → buat S3 API token → catat endpoint + keys.
2.  Install `@payloadcms/storage-s3`, set di `payload.config.ts` hanya aktif saat `process.env.R2_*` ada.

**8c. Deploy — Vercel:**
1.  Push repo ke GitHub.
2.  Vercel → New Project → import repo.
3.  Env vars di Vercel: `DATABASE_URL` (pooled Neon), `PAYLOAD_SECRET`, `NEXT_PUBLIC_SITE_URL=https://domainmu.vercel.app`, `R2_*`, `RESEND_API_KEY`.
4.  Build command default `next build`. Pastikan `payload migrate` jalan saat build/deploy (tambahkan ke build script: `payload migrate && next build`, dengan URL unpooled).
5.  Deploy → buka `/admin` → create first user → isi konten → cek frontend.

**Batasan gratisan yang harus sadar:**
- Neon free: ada batas storage (~0.5-3GB tergantung periode) + auto-suspend saat idle (cold start beberapa detik — wajar).
- Vercel Hobby: bandwidth 100GB/bulan (lebih dari cukup untuk portfolio), build minutes terbatas.
- R2 free: 10GB (sangat cukup).
- Mitigasi: aktifkan ISR + image optimization Next.js, jangan upload video besar ke CMS (embed YouTube saja).

---

## 9. SEO / Performance / Security Checklist ( definisi selesai )

- [ ] Setiap Project & Post punya slug unik, meta title/desc, OG image
- [ ] Sitemap + robots + canonical URL benar
- [ ] Image pakai `next/image` (width/height, alt dari field Media)
- [ ] Lighthouse: Performance ≥90, A11y ≥95 di Home + 1 detail page
- [ ] Contact form: validasi server-side, honeypot field, rate-limit sederhana
- [ ] Collection `Messages`: hanya admin bisa baca
- [ ] `PAYLOAD_SECRET` & `DATABASE_URL` tidak bocor ke client / git (pakai `.env.example` tanpa isi)
- [ ] Backup: aktifkan auto-backup/branch di Neon + export media R2 berkala (atau versioning)

---

## 10. Fase Pengerjaan (checklist eksekusi)

**Fase 0 — Setup (0.5 hari)**
- [x] Install Postgres lokal + buat DB (`portfolio` di 127.0.0.1:5432, via EnvKit Postgres)
- [x] Scaffold Payload 3.96 + Next 16 + jalan di localhost:3000/admin
- [x] Git init + `.env.example` + hapus file Docker bawaan template

**Fase 1 — CMS Schema (1-2 hari)**
- [x] Collections: Media, Skills, Projects, Experiences, Testimonials, Categories, Posts, Messages (+ Users, Pages bawaan)
- [x] Globals: SiteSettings, Homepage (+ Header/Footer bawaan)
- [x] Localization `en` (default) + `id` di semua field teks; fix `slugField()` crash untuk field localized (`slugifyLocalized`)
- [x] Cloudinary adapter kondisional (aktif kalau kredensial ada, fallback local disk)
- [x] Seed bilingual EN/ID: 8 skills, 2 experiences, 2 testimonials, 3 projects, 2 posts, globals (script `scripts/seed-portfolio.ts`)
- [x] Ditemukan & didokumentasikan: Local API + localized field harus pakai param `locale` eksplisit (objek `{en,id}` tanpa locale ke-double-encode)

**Fase 2 — Frontend Publik (2-4 hari)**
- [x] Routing `proxy.ts` + segmen `[lang]` (`/en`, `/id`), dictionaries EN/ID, redirect otomatis dari Accept-Language
- [x] Layout: SiteHeader (nav, locale switcher, theme toggle, mobile menu) + SiteFooter (socials, email)
- [x] Home (hero, stats, featured projects, skills, timeline, testimoni, blog terbaru, CTA) + Projects + detail + About + Blog + detail + Contact + API `/api/contact` (honeypot, validasi)
- [x] Minimalis + aksen kuning (`--color-brand`), light/dark via Theme provider
- [x] `tsc --noEmit` bersih; semua route 200 EN+ID

**Fase 3 — Polish (1 hari)**
- [x] Tema sticky-note: base kuning (`--background` light), kartu warm-white, aksen teks `brandink` (amber tua di light / kuning terang di dark), dark mode tetap gelap
- [x] Responsive: header + hamburger menu, grid stack di mobile, stats mengecil di HP (`text-2xl md:text-3xl`)
- [ ] Lighthouse pass di HP + desktop
- [ ] Ganti konten dummy (nama, foto, proyek asli) dari `/admin`
- [ ] Upload CV PDF ke Media + pasang di Site Settings (tombol Download CV)
- [ ] next-sitemap config masih bawaan template (sitemap `pages/posts` lama) — sesuaikan ke route `[lang]`

**Fase 4 — Prod (ditunda sesuai request)**
- [ ] Neon/Supabase + R2/Blob/Vercel + env vars + migrate + isi konten

**Total estimasi kasar: 5-8 hari kerja santai (1 orang).**

---

## 11. Keputusan (FINAL — sudah diputuskan, tinggal eksekusi)

- [x] **DB:** lokal EnvKit (`postgres://postgres@127.0.0.1:5432/portfolio`), prod ditunda
- [x] **Media storage:** Cloudinary (`payload-cloudinary` adapter; dev fallback local disk)
- [x] **Blog:** ikut v1, minimalis (list + detail + kategori)
- [x] **Bahasa UI:** bilingual EN + ID (Payload localization `en` default + `id`, frontend route `/en` & `/id`)
- [x] **Gaya desain:** minimalis (Tailwind + shadcn, light/dark mode)
- [x] **Seed data:** placeholder generik (nama "Alex Pratama", 3 sample projects) — gampang diganti dari admin

Scaffold berjalan: template `website` + `--db postgres`, pnpm, di folder ini (background job).
