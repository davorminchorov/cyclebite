import Image from 'next/image'
import Link from 'next/link'

export function HeroSection() {
  return (
    <section className="relative overflow-hidden bg-white dark:bg-surface-dark">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8 lg:py-32">
        <div className="grid gap-12 lg:grid-cols-2 lg:gap-16 items-center">
          {/* Content */}
          <div className="max-w-xl">
            <h1 className="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl lg:text-6xl dark:text-white">
              Stop wrestling with{' '}
              <span className="text-primary-600 dark:text-primary-400">
                spreadsheet menus
              </span>
            </h1>
            <p className="mt-6 text-lg text-gray-600 dark:text-gray-300">
              CycleBite gives food service teams a single place to build cycle menus,
              manage customers, and handle orders. Spend less time on spreadsheets,
              more time on great food.
            </p>
            <div className="mt-8 flex flex-col gap-4 sm:flex-row">
              <Link
                href="/register"
                className="inline-flex items-center justify-center rounded-md bg-primary-600 px-6 py-3 text-base font-medium text-white transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:bg-primary-500 dark:hover:bg-primary-400"
              >
                Start Free Trial
              </Link>
              <Link
                href="/features"
                className="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-6 py-3 text-base font-medium text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
              >
                See How It Works
              </Link>
            </div>
            <p className="mt-4 text-sm text-gray-500 dark:text-gray-400">
              30-day free trial. Full access. No credit card required.
            </p>
          </div>

          {/* Product Screenshot */}
          <div className="relative">
            <div className="relative rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
              <Image
                src="/images/product-screenshot.svg"
                alt="CycleBite menu builder interface showing a weekly cycle menu calendar"
                width={1200}
                height={800}
                className="w-full"
                priority
              />
            </div>
            {/* Decorative gradient blur */}
            <div className="absolute -inset-4 -z-10 bg-gradient-to-tr from-primary-100 to-secondary-100 opacity-20 blur-3xl dark:from-primary-900 dark:to-secondary-900" />
          </div>
        </div>
      </div>
    </section>
  )
}
