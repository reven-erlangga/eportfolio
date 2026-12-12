import React from 'react'

/**
 * Minimal text logo for the admin panel (sidebar + login screen).
 */
export const AdminLogo: React.FC<{ className?: string }> = ({ className }) => {
  return (
    <span
      className={className}
      style={{ fontWeight: 700, letterSpacing: '-0.02em', fontSize: '1.05rem' }}
    >
      Alex Pratama<span style={{ color: '#eab308' }}>.</span>
      <span style={{ fontWeight: 400, opacity: 0.55, fontSize: '0.8rem' }}> cms</span>
    </span>
  )
}
