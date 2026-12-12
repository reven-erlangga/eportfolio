/**
 * Production launcher for shared hosting (cPanel / Passenger).
 * The panel runs `node server.js` with cwd = application root.
 * Boots the Next.js + Payload app in production mode on the
 * port provided by the panel (falls back to 3000).
 *
 * NOTE: `next build` must be run on the server first
 * (native modules like sharp/swc are platform-specific,
 * so a build copied from macOS/Windows will NOT work).
 */
import next from 'next'
import { createServer } from 'http'

const port = parseInt(process.env.PORT || '', 10) || 3000
const app = next({ dev: false, dir: process.cwd() })
const handle = app.getRequestHandler()

await app.prepare()

createServer((req, res) => {
  handle(req, res).catch((err) => {
    // eslint-disable-next-line no-console
    console.error('Request handler error:', err)
    if (!res.headersSent) {
      res.statusCode = 500
      res.end('Internal Server Error')
    }
  })
}).listen(port, () => {
  // eslint-disable-next-line no-console
  console.log(`> Portfolio ready on port ${port}`)
})
