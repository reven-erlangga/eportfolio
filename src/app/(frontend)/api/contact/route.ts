import { getPayload } from 'payload'
import config from '@payload-config'

export async function POST(req: Request) {
  let body: Record<string, unknown> = {}
  try {
    body = await req.json()
  } catch {
    return Response.json({ error: 'Invalid JSON' }, { status: 400 })
  }

  const name = String(body.name ?? '').trim()
  const email = String(body.email ?? '').trim()
  const subject = String(body.subject ?? '').trim()
  const message = String(body.message ?? '').trim()
  const honeypot = String(body.website ?? '').trim()

  // Honeypot: bots fill it, humans don't
  if (honeypot) return Response.json({ ok: true })

  if (!name || !email || !message || !/^\S+@\S+\.\S+$/.test(email)) {
    return Response.json({ error: 'Invalid input' }, { status: 400 })
  }

  const payload = await getPayload({ config })
  await payload.create({
    collection: 'messages',
    data: {
      name: name.slice(0, 120),
      email: email.slice(0, 320),
      subject: subject.slice(0, 200),
      message: message.slice(0, 5000),
    },
  })

  return Response.json({ ok: true })
}
