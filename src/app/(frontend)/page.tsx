import { redirect } from 'next/navigation'

// The proxy normally redirects `/` to `/<locale>` before this renders.
// This is only a fallback.
export default function RootPage() {
  redirect('/en')
}
