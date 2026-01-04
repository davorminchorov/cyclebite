import type { Metadata } from 'next'

import {
  FAQStructuredData,
  FinalCTASection,
  PricingCard,
  PricingFAQ,
  pricingFaqs,
} from '@/components/marketing'

export const metadata: Metadata = {
  title: 'Pricing',
  description:
    'Simple, transparent pricing. All features included. Pay only for what you use. Start your 30-day free trial today.',
  openGraph: {
    title: 'Pricing - CycleBite',
    description:
      'Simple, transparent pricing. All features included. Pay only for what you use.',
  },
}

export default function PricingPage() {
  return (
    <>
      <FAQStructuredData faqs={pricingFaqs} />

      {/* Header */}
      <section className="bg-gray-50 dark:bg-gray-900">
        <div className="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
          <h1 className="text-4xl font-bold text-gray-900 dark:text-white sm:text-5xl">
            Simple, transparent pricing
          </h1>
          <p className="mx-auto mt-4 max-w-2xl text-lg text-gray-600 dark:text-gray-300">
            All features included at every level. Pay only for what you use. No
            surprises, no hidden fees.
          </p>
        </div>
      </section>

      <PricingCard />
      <PricingFAQ />
      <FinalCTASection
        title="Ready to get started?"
        description="Try CycleBite free for 30 days. No credit card required."
      />
    </>
  )
}
