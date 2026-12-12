'use client'

import { useState } from 'react'

type Dict = {
  name: string
  email: string
  subject: string
  message: string
  send: string
  sending: string
  success: string
  error: string
  namePlaceholder: string
  emailPlaceholder: string
  subjectPlaceholder: string
  messagePlaceholder: string
}

export function ContactForm({ dict }: { dict: Dict }) {
  const [status, setStatus] = useState<'idle' | 'sending' | 'success' | 'error'>('idle')

  async function onSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault()
    if (status === 'sending') return
    setStatus('sending')

    const form = new FormData(e.currentTarget)
    const payload = {
      name: String(form.get('name') || ''),
      email: String(form.get('email') || ''),
      subject: String(form.get('subject') || ''),
      message: String(form.get('message') || ''),
      website: String(form.get('website') || ''), // honeypot
    }

    try {
      const res = await fetch('/api/contact', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      })
      if (!res.ok) throw new Error('failed')
      setStatus('success')
      e.currentTarget.reset()
    } catch {
      setStatus('error')
    }
  }

  const input =
    'w-full border-0 border-b border-border bg-transparent px-0 py-3 text-[15px] outline-none transition-colors placeholder:text-muted-foreground/70 focus:border-foreground'

  return (
    <form onSubmit={onSubmit} className="flex flex-col gap-6">
      {/* honeypot — invisible to humans */}
      <input type="text" name="website" tabIndex={-1} autoComplete="off" className="hidden" />
      <div className="grid gap-6 sm:grid-cols-2 sm:gap-8">
        <label className="flex flex-col gap-1 text-sm">
          <span className="text-muted-foreground">{dict.name}</span>
          <input name="name" required placeholder={dict.namePlaceholder} className={input} />
        </label>
        <label className="flex flex-col gap-1 text-sm">
          <span className="text-muted-foreground">{dict.email}</span>
          <input
            name="email"
            type="email"
            required
            placeholder={dict.emailPlaceholder}
            className={input}
          />
        </label>
      </div>
      <label className="flex flex-col gap-1 text-sm">
        <span className="text-muted-foreground">{dict.subject}</span>
        <input name="subject" placeholder={dict.subjectPlaceholder} className={input} />
      </label>
      <label className="flex flex-col gap-1 text-sm">
        <span className="text-muted-foreground">{dict.message}</span>
        <textarea
          name="message"
          required
          rows={5}
          placeholder={dict.messagePlaceholder}
          className={`${input} resize-y`}
        />
      </label>
      <div className="flex items-center gap-4">
        <button
          type="submit"
          disabled={status === 'sending'}
          className="rounded-full bg-foreground px-7 py-2.5 text-sm font-medium text-background transition-opacity hover:opacity-85 disabled:opacity-60"
        >
          {status === 'sending' ? dict.sending : dict.send}
        </button>
        {status === 'success' && <p className="text-sm">{dict.success}</p>}
        {status === 'error' && <p className="text-sm text-destructive">{dict.error}</p>}
      </div>
    </form>
  )
}
