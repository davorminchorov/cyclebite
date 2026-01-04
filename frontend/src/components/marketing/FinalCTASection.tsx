import Link from 'next/link'

interface FinalCTASectionProps {
  title?: string
  description?: string
  ctaText?: string
  ctaHref?: string
}

export function FinalCTASection({
  title = 'Ready to ditch the spreadsheets?',
  description = 'Start your 30-day free trial today. Full access, no credit card required.',
  ctaText = 'Start Free Trial',
  ctaHref = '/register',
}: FinalCTASectionProps) {
  return (
    <section className="bg-primary-600 dark:bg-primary-700">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div className="text-center">
          <h2 className="text-3xl font-bold text-white sm:text-4xl">{title}</h2>
          <p className="mt-4 text-lg text-primary-100">{description}</p>
          <div className="mt-8">
            <Link
              href={ctaHref}
              className="inline-flex items-center justify-center rounded-md bg-white px-6 py-3 text-base font-medium text-primary-600 transition-colors hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-primary-600"
            >
              {ctaText}
            </Link>
          </div>
        </div>
      </div>
    </section>
  )
}
