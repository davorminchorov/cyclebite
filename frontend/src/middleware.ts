import { NextResponse } from 'next/server'
import type { NextRequest } from 'next/server'

/**
 * Public paths that don't require authentication
 */
const publicPaths = [
  '/',
  '/features',
  '/pricing',
  '/about',
  '/contact',
  '/docs',
  '/changelog',
  '/privacy',
  '/terms',
  '/login',
  '/register',
  '/forgot-password',
]

/**
 * Auth paths (login, register, etc.) - redirect to dashboard if authenticated
 */
const authPaths = ['/login', '/register', '/forgot-password']

/**
 * Customer portal paths - use different auth cookie
 */
const portalPrefix = '/portal'

/**
 * Check if path matches any public path
 */
function isPublicPath(pathname: string): boolean {
  return publicPaths.some((path) => pathname === path || pathname.startsWith(`${path}/`))
}

/**
 * Check if path is an auth page
 */
function isAuthPath(pathname: string): boolean {
  return authPaths.some((path) => pathname === path || pathname.startsWith(`${path}/`))
}

/**
 * Check if path is a portal path
 */
function isPortalPath(pathname: string): boolean {
  return pathname.startsWith(portalPrefix)
}

export function middleware(request: NextRequest) {
  const { pathname } = request.nextUrl
  const token = request.cookies.get('sanctum_token')

  // Skip middleware for static files and API routes
  if (
    pathname.startsWith('/_next') ||
    pathname.startsWith('/api') ||
    pathname.includes('.') // Static files
  ) {
    return NextResponse.next()
  }

  // Handle portal routes separately (they use customer auth)
  if (isPortalPath(pathname)) {
    const customerToken = request.cookies.get('customer_token')
    if (!customerToken) {
      const loginUrl = new URL('/portal/login', request.url)
      loginUrl.searchParams.set('redirect', pathname)
      return NextResponse.redirect(loginUrl)
    }
    return NextResponse.next()
  }

  // Redirect authenticated users away from auth pages
  if (token && isAuthPath(pathname)) {
    return NextResponse.redirect(new URL('/dashboard', request.url))
  }

  // Allow public paths without authentication
  if (isPublicPath(pathname)) {
    return NextResponse.next()
  }

  // Redirect unauthenticated users to login for protected pages
  if (!token) {
    const loginUrl = new URL('/login', request.url)
    loginUrl.searchParams.set('redirect', pathname)
    return NextResponse.redirect(loginUrl)
  }

  return NextResponse.next()
}

export const config = {
  matcher: [
    /*
     * Match all request paths except:
     * - _next/static (static files)
     * - _next/image (image optimization files)
     * - favicon.ico (favicon file)
     * - public folder files
     */
    '/((?!_next/static|_next/image|favicon.ico|.*\\.(?:svg|png|jpg|jpeg|gif|webp|ico)$).*)',
  ],
}
