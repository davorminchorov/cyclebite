import type { Metadata } from 'next'
import Link from 'next/link'

import { FinalCTASection } from '@/components/marketing'

export const metadata: Metadata = {
  title: 'About',
  description:
    'The story behind CycleBite. We built the menu management tool we wished existed for food service teams.',
  openGraph: {
    title: 'About - CycleBite',
    description:
      'The story behind CycleBite. We built the menu management tool we wished existed.',
  },
}

export default function AboutPage() {
  return (
    <>
      <section className="bg-white dark:bg-gray-950">
        <div className="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
          <h1 className="text-4xl font-bold text-gray-900 dark:text-white">
            The story behind CycleBite
          </h1>

          <div className="prose prose-lg mt-8 dark:prose-invert">
            <p>
              We spent years watching food service teams struggle with the same
              problem: cycle menu management spread across dozens of
              spreadsheets, email threads, and sticky notes.
            </p>

            <p>
              Menu managers drowning in copy-paste. Kitchen staff deciphering
              handwritten changes. Customers calling to ask what&apos;s on the
              menu tomorrow. Sound familiar?
            </p>

            <p>We knew there had to be a better way. So we built it.</p>

            <h2>The spreadsheet problem</h2>

            <p>
              Every food service operation we talked to had the same story.
              They&apos;d start with a simple spreadsheet to track their weekly
              menu. Then they&apos;d add another sheet for customer preferences.
              Then another for pricing. Before long, they had a tangled web of
              files that nobody fully understood.
            </p>

            <p>
              Version control was a nightmare. &quot;Which file is the real
              one?&quot; became a daily question. Menu changes got lost. Orders
              got confused. And the team spent more time wrestling with
              spreadsheets than actually making great food.
            </p>

            <h2>What we believe</h2>

            <p>
              Food service teams shouldn&apos;t need IT degrees to manage their
              menus. The tools should be simple enough that anyone can use them,
              yet powerful enough to handle the complexity of real operations.
            </p>

            <p>
              We believe in transparent pricing, responsive support, and
              software that actually solves problems instead of creating new
              ones.
            </p>

            <p>
              Most importantly, we believe your time is better spent on what you
              do best: creating great food for your customers.
            </p>

            <h2>Our approach</h2>

            <p>
              CycleBite brings everything together in one place. Your menus,
              your customers, your orders &mdash; all connected and always in
              sync. No more hunting through email threads or deciphering
              spreadsheet formulas.
            </p>

            <p>
              We&apos;ve designed every feature with food service teams in mind.
              Real workflows, real problems, real solutions. Not generic
              software adapted for your industry, but purpose-built tools for
              cycle menu management.
            </p>

            <h2>Get in touch</h2>

            <p>
              Have questions? Want to see if CycleBite is right for your
              operation? We&apos;d love to hear from you.
            </p>

            <p>
              <Link
                href="/contact"
                className="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300"
              >
                Contact us &rarr;
              </Link>
            </p>
          </div>
        </div>
      </section>

      <FinalCTASection
        title="Ready to simplify your menu management?"
        description="Join food service teams who've ditched the spreadsheets."
      />
    </>
  )
}
