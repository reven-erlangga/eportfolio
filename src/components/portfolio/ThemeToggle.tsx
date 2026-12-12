'use client'

import { useEffect, useState } from 'react'
import { useTheme } from '@/providers/Theme'
import { Moon, Sun } from 'lucide-react'

export function ThemeToggle() {
  const { theme, setTheme } = useTheme()
  const [mounted, setMounted] = useState(false)

  useEffect(() => setMounted(true), [])

  const className =
    'inline-flex h-9 w-9 items-center justify-center text-muted-foreground transition-colors hover:text-foreground'

  // Render a static icon until mounted so server HTML matches hydration.
  if (!mounted) {
    return (
      <button type="button" aria-label="Toggle theme" className={className}>
        <Moon size={17} />
      </button>
    )
  }

  const isDark = theme === 'dark'
  return (
    <button
      type="button"
      onClick={() => setTheme(isDark ? 'light' : 'dark')}
      aria-label={isDark ? 'Switch to light mode' : 'Switch to dark mode'}
      className={className}
    >
      {isDark ? <Sun size={17} /> : <Moon size={17} />}
    </button>
  )
}
