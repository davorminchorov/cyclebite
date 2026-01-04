import Link from 'next/link'

import { Logo } from './Logo'

export function MarketingFooter() {
  const currentYear = new Date().getFullYear()

  return (
    <footer className="border-t border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-900">
      <div className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div className="flex flex-col items-center justify-between gap-4 sm:flex-row">
          <div className="flex items-center gap-4">
            <Logo />
            <span className="text-sm text-gray-500 dark:text-gray-400">
              &copy; {currentYear} CycleBite. All rights reserved.
            </span>
          </div>
          <nav className="flex items-center gap-6" aria-label="Footer">
            <Link
              href="/privacy"
              className="text-sm text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
            >
              Privacy
            </Link>
            <Link
              href="/terms"
              className="text-sm text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
            >
              Terms
            </Link>
          </nav>
        </div>
      </div>
    </footer>
  )
}
