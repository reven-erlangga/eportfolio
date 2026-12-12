'use client'

import { usePathname } from 'next/navigation'

/**
 * Replays a subtle enter animation every time the route changes.
 * Header/footer stay put — only the page content transitions.
 */
export function PageTransition({ children }: { children: React.ReactNode }) {
  const pathname = usePathname()
  return (
    <div key={pathname} className="page-enter">
      {children}
    </div>
  )
}
