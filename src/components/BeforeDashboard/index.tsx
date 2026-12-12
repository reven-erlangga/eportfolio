import { getPayload } from 'payload'
import React from 'react'
import config from '@payload-config'

const baseClass = 'before-dashboard'

const links = [
  { href: '/admin/collections/projects', label: 'Projects' },
  { href: '/admin/collections/posts', label: 'Blog posts' },
  { href: '/admin/collections/messages', label: 'Inbox' },
  { href: '/admin/globals/site-settings', label: 'Site settings' },
  { href: '/admin/globals/homepage', label: 'Homepage' },
]

async function getUnreadCount(): Promise<number | null> {
  try {
    const payload = await getPayload({ config })
    const { totalDocs } = await payload.count({
      collection: 'messages',
      where: { read: { equals: false } },
    })
    return totalDocs
  } catch {
    return null
  }
}

const BeforeDashboard: React.FC = async () => {
  const unread = await getUnreadCount()

  return (
    <div className={baseClass} style={{ maxWidth: '42rem' }}>
      <h2 style={{ margin: '0 0 0.25rem', fontSize: '1.25rem' }}>Portfolio CMS</h2>
      <p style={{ marginTop: 0, opacity: 0.7 }}>
        Everything on the public site is edited here. Publish, and it goes live.
        {typeof unread === 'number' && unread > 0 && (
          <>
            {' '}
            You have{' '}
            <a href="/admin/collections/messages">
              {unread} unread message{unread === 1 ? '' : 's'}
            </a>
            .
          </>
        )}
      </p>
      <ul style={{ display: 'flex', flexWrap: 'wrap', gap: '0.5rem', padding: 0, listStyle: 'none' }}>
        {links.map((l) => (
          <li key={l.href}>
            <a
              href={l.href}
              style={{
                display: 'inline-block',
                border: '1px solid var(--theme-elevation-200)',
                borderRadius: '999px',
                padding: '0.4rem 0.9rem',
                textDecoration: 'none',
              }}
            >
              {l.label}
            </a>
          </li>
        ))}
      </ul>
    </div>
  )
}

export default BeforeDashboard
